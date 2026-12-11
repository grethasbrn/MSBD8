<?php

namespace App\Services;

use App\Models\EventAssignment;
use App\Models\Order;
use App\Models\User;
use App\Support\Tx;
use DomainException;
use Illuminate\Support\Facades\DB;

class AssignmentService
{
    /**
     * Memastikan pengguna adalah Owner.
     */
    private function assertOwner(User $user): void
    {
        if ($user->role !== 'owner') {
            throw new DomainException('Hanya Owner yang dapat menunjuk Korlap.');
        }
    }

    /**
     * Memastikan Korlap merupakan penanggung jawab acara.
     */
    private function assertResponsibleKorlap(Order $order, User $korlap): void
    {
        if ($korlap->role !== 'korlap' || !$korlap->is_active) {
            throw new DomainException('Akun Anda bukan Korlap aktif.');
        }

        $isResponsible = EventAssignment::where('order_id', $order->id)
            ->where('user_id', $korlap->id)
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->exists();

        if (!$isResponsible) {
            throw new DomainException(
                'Anda bukan Korlap yang bertanggung jawab atas acara ini.'
            );
        }
    }

    /**
     * Memastikan acara masih dapat menerima perubahan penugasan.
     */
    private function assertOrderCanReceiveAssignments(Order $order): void
    {
        if ($order->status !== 'approved' || !$order->event_date) {
            throw new DomainException(
                'Penugasan hanya dapat dilakukan pada acara yang sudah disetujui.'
            );
        }

        if ($order->package_id === null) {
            throw new DomainException(
                'Pesanan rental tidak membutuhkan penugasan tim lapangan.'
            );
        }

        if ($order->event_date->toDateString() < now()->toDateString()) {
            throw new DomainException(
                'Penugasan tidak dapat diubah karena tanggal acara sudah lewat.'
            );
        }
    }

    /**
     * Tawaran/penugasan aktif tidak boleh melebihi kebutuhan paket + add-on.
     */
    private function assertWithinStaffingNeed(Order $order, string $role): void
    {
        $order->loadMissing(['package', 'addons']);

        $needed = match ($role) {
            'penari'  => (int) $order->package->dancers_needed + (int) $order->addons->sum('extra_dancers'),
            'pemusik' => (int) $order->package->musicians_needed + (int) $order->addons->sum('extra_musicians'),
            'helper'  => (int) $order->package->helpers_needed,
            default   => 0,
        };

        $active = EventAssignment::where('order_id', $order->id)
            ->where('role', $role)
            ->whereIn('status', ['ditawarkan', 'diterima'])
            ->count();

        if ($active >= $needed) {
            throw new DomainException(
                "Kebutuhan {$role} untuk acara ini sudah terpenuhi ({$active} dari {$needed}). " .
                'Batalkan salah satu penugasan jika ingin menggantinya.'
            );
        }
    }

    /**
     * Owner menunjuk atau mengganti Korlap.
     */
    public function assignKorlap(
        Order $order,
        User $owner,
        int $korlapId
    ): EventAssignment {
        $this->assertOwner($owner);

        return Tx::run($owner, function () use ($order, $owner, $korlapId) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->assertOrderCanReceiveAssignments($order);

            $korlap = User::whereKey($korlapId)
                ->where('role', 'korlap')
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$korlap) {
                throw new DomainException('Akun yang dipilih bukan Korlap aktif.');
            }

            $old = EventAssignment::where('order_id', $order->id)
                ->where('role', 'korlap')
                ->whereIn('status', ['ditawarkan', 'diterima'])
                ->lockForUpdate()
                ->first();

            if ($old) {
                if ((int) $old->user_id === (int) $korlapId) {
                    throw new DomainException(
                        'Korlap tersebut sudah ditugaskan pada pesanan ini.'
                    );
                }

                if ($old->attended_at) {
                    throw new DomainException(
                        'Korlap yang sudah dipresensi tidak dapat diganti.'
                    );
                }

                $old->update(['status' => 'dibatalkan']);

                Notifier::to(
                    $old->user_id,
                    'Penugasan Korlap dicabut',
                    "Anda tidak lagi menjadi Korlap untuk acara {$order->code}.",
                    'assignment_cancelled',
                    $order->id
                );
            }

            $assignment = EventAssignment::create([
                'order_id' => $order->id,
                'user_id' => $korlap->id,
                'role' => 'korlap',
                'event_date' => $order->event_date->toDateString(),
                'status' => 'diterima',
                'assigned_by' => $owner->id,
            ]);

            Notifier::to(
                $korlap->id,
                'Mandat acara baru',
                "Anda ditunjuk menjadi Korlap acara {$order->code} pada {$order->event_date->format('d-m-Y')}.",
                'korlap_assigned',
                $order->id
            );

            return $assignment->refresh();
        });
    }

    /**
     * Korlap menawarkan tugas kepada Penari, Pemusik, atau Helper.
     */
    public function offer(
        Order $order,
        User $korlap,
        int $userId,
        string $role,
        ?string $instrument
    ): EventAssignment {
        if (!in_array($role, ['penari', 'pemusik', 'helper'], true)) {
            throw new DomainException('Role penugasan tidak valid.');
        }

        return Tx::run($korlap, function () use (
            $order,
            $korlap,
            $userId,
            $role,
            $instrument
        ) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->assertOrderCanReceiveAssignments($order);
            $this->assertResponsibleKorlap($order, $korlap);

            // Kunci akun agar dua Korlap tidak menawarkan tugas
            // kepada anggota yang sama secara bersamaan.
            $staff = User::whereKey($userId)
                ->where('role', $role)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$staff) {
                throw new DomainException(
                    'Anggota yang dipilih tidak aktif atau role tidak sesuai.'
                );
            }

            $this->assertWithinStaffingNeed($order, $role);

            $alreadyAssigned = EventAssignment::where('user_id', $staff->id)
                ->where('event_date', $order->event_date->toDateString())
                ->whereIn('status', ['ditawarkan', 'diterima'])
                ->exists();

            if ($alreadyAssigned) {
                throw new DomainException(
                    'Anggota tersebut sudah memiliki penugasan pada tanggal acara ini.'
                );
            }

            $assignment = EventAssignment::create([
                'order_id' => $order->id,
                'user_id' => $staff->id,
                'role' => $role,
                'instrument' => $instrument,
                'event_date' => $order->event_date->toDateString(),
                'status' => 'ditawarkan',
                'assigned_by' => $korlap->id,
            ]);

            Notifier::to(
                $staff->id,
                'Tawaran penugasan baru',
                "Anda ditawari tugas sebagai {$role} pada {$order->event_date->format('d-m-Y')} di {$order->event_location}. Silakan Terima atau Tolak.",
                'assignment_offer',
                $order->id
            );

            return $assignment->refresh();
        });
    }

    /**
     * Anggota tim menerima atau menolak tawaran.
     */

public function respond(
    EventAssignment $a,
    User $user,
    string $action
): EventAssignment {
    if (!in_array($action, ['accept', 'reject'], true)) {
        throw new DomainException('Respons penugasan tidak valid.');
    }

    return Tx::run($user, function () use ($a, $user, $action) {
        // Kunci pesanan terlebih dahulu.
        $order = Order::whereKey($a->order_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Setelah itu, kunci penugasan.
        $assignment = EventAssignment::whereKey($a->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ((int) $assignment->order_id !== (int) $order->id) {
            throw new DomainException('Penugasan tidak sesuai dengan pesanan.');
        }

        if ((int) $assignment->user_id !== (int) $user->id) {
            throw new DomainException('Penugasan ini bukan untuk Anda.');
        }

        if (!in_array($assignment->role, ['penari', 'pemusik', 'helper'], true)) {
            throw new DomainException(
                'Respons hanya berlaku untuk tawaran anggota tim.'
            );
        }

        if ($user->role !== $assignment->role || !$user->is_active) {
            throw new DomainException(
                'Akun Anda tidak sesuai dengan penugasan ini.'
            );
        }

        if ($assignment->status !== 'ditawarkan') {
            throw new DomainException(
                'Tawaran ini sudah direspons atau dibatalkan.'
            );
        }

        $this->assertOrderCanReceiveAssignments($order);

        $assignment->update([
            'status' => $action === 'accept' ? 'diterima' : 'ditolak',
        ]);

        $korlapId = EventAssignment::where('order_id', $order->id)
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->value('user_id');

        if ($korlapId) {
            $verb = $action === 'accept' ? 'menerima' : 'menolak';
            $hint = $action === 'accept'
                ? ''
                : ' Silakan cari pengganti.';

            Notifier::to(
                $korlapId,
                "Tugas {$verb}",
                "{$user->name} {$verb} tugas {$assignment->role} untuk acara {$order->code}.{$hint}",
                'assignment_response',
                $order->id
            );
        }

        return $assignment->refresh();
    });
}


    /**
     * Korlap membatalkan tawaran atau penugasan anggota tim.
     */

public function cancel(
    EventAssignment $a,
    User $korlap
): EventAssignment {
    return Tx::run($korlap, function () use ($a, $korlap) {
        // Kunci pesanan terlebih dahulu.
        $order = Order::whereKey($a->order_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Setelah itu, kunci penugasan.
        $assignment = EventAssignment::whereKey($a->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ((int) $assignment->order_id !== (int) $order->id) {
            throw new DomainException('Penugasan tidak sesuai dengan pesanan.');
        }

        if (!in_array($assignment->role, ['penari', 'pemusik', 'helper'], true)) {
            throw new DomainException(
                'Jenis penugasan tidak dapat dibatalkan.'
            );
        }

        if (!in_array($assignment->status, ['ditawarkan', 'diterima'], true)) {
            throw new DomainException(
                'Penugasan ini sudah tidak aktif atau sudah dibatalkan.'
            );
        }

        $this->assertOrderCanReceiveAssignments($order);
        $this->assertResponsibleKorlap($order, $korlap);

        if ($assignment->attended_at) {
            throw new DomainException(
                'Penugasan yang sudah dipresensi tidak bisa dibatalkan.'
            );
        }

        $assignment->update(['status' => 'dibatalkan']);

        Notifier::to(
            $assignment->user_id,
            'Penugasan dibatalkan',
            "Penugasan Anda pada acara {$order->code} dibatalkan oleh Korlap.",
            'assignment_cancelled',
            $order->id
        );

        return $assignment->refresh();
    });
}

    /**
     * Korlap mencatat presensi anggota tim dan dirinya sendiri.
     */
    public function markAttendance(
        Order $order,
        User $korlap,
        array $assignmentIds
    ): int {
        if (empty($assignmentIds)) {
            throw new DomainException(
                'Pilih minimal satu penugasan untuk dicatat presensinya.'
            );
        }

        // Pastikan semua ID berupa bilangan bulat positif dan tidak duplikat.
        $ids = [];

        foreach ($assignmentIds as $id) {
            if (
                !(is_int($id) || (is_string($id) && ctype_digit($id)))
                || (int) $id < 1
            ) {
                throw new DomainException('ID penugasan tidak valid.');
            }

            $ids[] = (int) $id;
        }

        if (count($ids) !== count(array_unique($ids))) {
            throw new DomainException(
                'Daftar penugasan mengandung ID yang duplikat.'
            );
        }

        return Tx::run($korlap, function () use ($order, $korlap, $ids) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedOrder->status !== 'approved'
                || !$lockedOrder->event_date
            ) {
                throw new DomainException(
                    'Presensi hanya dapat dicatat untuk acara yang disetujui.'
                );
            }

            if ($lockedOrder->event_date->toDateString() > now()->toDateString()) {
                throw new DomainException(
                    'Presensi belum dapat dicatat sebelum tanggal acara.'
                );
            }

            $this->assertResponsibleKorlap($lockedOrder, $korlap);

            $rows = EventAssignment::where('order_id', $lockedOrder->id)
                ->whereIn('id', $ids)
                ->whereIn('role', ['korlap', 'penari', 'pemusik', 'helper'])
                ->where('status', 'diterima')
                ->whereNull('attended_at')
                ->lockForUpdate()
                ->get();

            if ($rows->count() !== count($ids)) {
                throw new DomainException(
                    'Sebagian penugasan tidak valid, belum diterima, atau presensinya sudah dicatat.'
                );
            }

            foreach ($rows as $row) {
                EventAssignment::whereKey($row->id)->update([
                    'attended_at' => DB::raw('CURRENT_TIMESTAMP'),
                    'attendance_by' => $korlap->id,
                ]);
            }

            return $rows->count();
        });
    }

    /**
     * SDM aktif yang belum memiliki penugasan aktif pada tanggal tertentu.
     */
    public function availableStaff(
        string $role,
        string $date,
        ?string $specialization = null
    ) {
        if (!in_array($role, ['korlap', 'penari', 'pemusik', 'helper'], true)) {
            throw new DomainException('Role pencarian anggota tidak valid.');
        }
        return User::where('role', $role)
            ->where('is_active', true)
            ->when(
                $specialization,
                fn ($q, $s) => $q->where(
                    'specialization',
                    'ilike',
                    "%{$s}%"
                )
            )
            ->whereNotExists(function ($q) use ($date) {
                $q->select(DB::raw(1))
                    ->from('event_assignments as ea')
                    ->whereColumn('ea.user_id', 'users.id')
                    ->where('ea.event_date', $date)
                    ->whereIn('ea.status', ['ditawarkan', 'diterima']);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'specialization']);
    }
}
