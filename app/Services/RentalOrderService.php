<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Support\Tx;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh logika pemesanan dan pembayaran RENTAL (Sanggar Tri Arga).
 *
 * Prinsip yang dipakai:
 *  - Validasi ganda: PHP untuk pesan yang ramah, trigger PostgreSQL untuk
 *    integritas (stok, kuota, nominal). Trigger adalah sumber kebenaran.
 *  - Harga ditetapkan ulang oleh database (fn/trg_rentals_guard), input klien
 *    untuk harga/subtotal diabaikan sehingga tidak bisa dimanipulasi.
 *  - Kuota rental (rental_quota + max_rental_units_per_day) terpisah penuh
 *    dari kuota acara (daily_quota + max_events_per_day).
 */
class RentalOrderService
{
    /* --------------------------------------------------------- Katalog */

    /** Daftar barang yang dapat disewa + sedia untuk rentang tanggal tertentu. */
    public function katalog(string $mulai, string $selesai): array
    {
        $unit = DB::table('inventory_items as i')
            ->select(
                'i.id', 'i.code', 'i.name', 'i.category', 'i.description',
                'i.image_url', 'i.rental_price', 'i.stock_quantity', 'i.subcategory',
            )
            ->selectRaw(
                'fn_rental_item_available(i.id, ?::date, ?::date) as tersedia',
                [$mulai, $selesai]
            )
            ->whereNotIn('i.status', ['rusak', 'hilang'])
            ->orderBy('i.category')
            ->orderBy('i.id')
            ->get();

        // Dikelompokkan sama seperti katalog publik: sub-kelompok + nama barang.
        return $unit
            ->groupBy(fn ($b) => $b->category . '|' . mb_strtolower(trim((string) $b->subcategory)) . '|' . mb_strtolower(trim($b->name)))
            ->map(function ($grup) {
                $contoh = $grup->first();
                $idsTersedia = $grup
                    ->filter(fn ($b) => (int) $b->tersedia > 0)
                    ->pluck('id')
                    ->values()
                    ->all();

                return [
                    'id' => $contoh->id,
                    'code' => $contoh->code,
                    'name' => $contoh->name,
                    'category' => $contoh->category,
                    'description' => $contoh->description,
                    'image_url' => $contoh->image_url,
                    'subcategory' => $contoh->subcategory,
                    'rental_price' => $contoh->rental_price,
                    'stock_quantity' => count($idsTersedia),
                    'tersedia' => count($idsTersedia),
                    'ids' => $idsTersedia,
                ];
            })
            ->values()
            ->all();
    }

    /** Kalender kuota rental (per hari) untuk rentang tanggal. */
    public function kalenderKuota(string $dari, string $sampai): array
    {
        return array_map(
            fn ($r) => (array) $r,
            DB::select('select * from fn_rental_kalender(?::date, ?::date)', [$dari, $sampai]),
        );
    }

    /* ---------------------------------------------------------- Kutipan */

    /**
     * Kutipan harga rental: item, hari, subtotal per barang, total, dan
     * minimal DP. Melempar DomainException bila ada barang tidak tersedia.
     */
    public function quote(array $items, string $mulai, string $selesai): array
    {
        $payload = json_encode(array_values(array_map(
            fn ($item) => [
                'item_id'  => (int) ($item['item_id'] ?? 0),
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
            ],
            $items,
        )));

        $hasil = DB::selectOne(
            'select fn_rental_quote(?::jsonb, ?::date, ?::date) as q',
            [$payload, $mulai, $selesai],
        );

        $quote = json_decode($hasil->q, true);

        if (($quote['is_available'] ?? false) !== true) {
            $gagal = collect($quote['items'] ?? [])->firstWhere('ok', false);
            throw new DomainException(
                $gagal['message'] ?? 'Barang rental tidak tersedia untuk tanggal yang dipilih.'
            );
        }

        return $quote;
    }

    /* --------------------------------------------------------- Pemesanan */

    /**
     * Buat pesanan rental murni (tanpa paket acara) beserta barang-barangnya.
     * Status awal pending_verification; total tagihan rental diisi trigger.
     */
    public function create(User $customer, array $data): Order
    {
        return Tx::run($customer, function () use ($customer, $data) {
            // Validasi ulang DI DALAM transaksi (harga & stok bisa berubah).
            $quote = $this->quote($data['items'], $data['start_date'], $data['end_date']);

            $order = Order::create([
                'customer_id'    => $customer->id,
                'package_id'     => null,               // rental murni tanpa paket
                'event_date'     => $data['end_date'],  // acuan aturan status di database
                'event_location' => $data['event_location'] ?? 'Penyewaan barang — Sanggar Tri Arga',
                'notes'          => $data['notes'] ?? null,
                'package_price'  => 0,
                'addons_total'   => 0,
                'total_amount'   => 0,
                'min_dp_amount'  => 0,
                'rentals_total'  => 0,                  // diisi ulang oleh trigger
            ]);

            foreach ($quote['items'] as $item) {
                $order->rentals()->create([
                    'item_id'            => $item['item_id'],
                    'quantity'           => $item['quantity'],
                    'item_name_snapshot' => $item['name'],
                    'price_at_order'     => $item['unit_price'],
                    'start_date'         => $data['start_date'],
                    'end_date'           => $data['end_date'],
                    'subtotal'           => $item['subtotal'],
                ]);
            }

            $order->refresh();

            (new RentalNotifier)->rentalBaru($order);

            return $order;
        }, 'Pesanan rental baru');
    }

    /* --------------------------------------------------------- Pembayaran */

    public function minDp(Order $order): float
    {
        return (float) DB::selectOne('select fn_rental_min_dp(?) as v', [$order->id])->v;
    }

    public function rentalPaid(Order $order): float
    {
        return (float) DB::selectOne('select fn_rental_paid(?) as v', [$order->id])->v;
    }

    /** Sisa tagihan rental yang belum terverifikasi. */
    public function remaining(Order $order): float
    {
        return round(max((float) $order->rentals_total - $this->rentalPaid($order), 0), 2);
    }

    public function pendingPayment(Order $order, string $type): ?Payment
    {
        return $order->payments()
            ->where('type', $type)
            ->where('status', 'pending')
            ->first();
    }

    /** Unggah bukti DP rental (menunggu verifikasi Owner). */
    public function uploadDpProof(
        Order $order,
        User $actor,
        ?UploadedFile $proof,
        string $method,
        ?float $amount = null
    ): Payment {
        return $this->simpanPembayaran(
            $order, $actor, $proof, $method, 'rental_dp',
            $amount ?? $this->minDp($order),
        );
    }

    /** Unggah bukti pelunasan rental (sisa tagihan). */
    public function uploadPelunasan(
        Order $order,
        User $actor,
        ?UploadedFile $proof,
        string $method,
        ?float $amount = null
    ): Payment {
        return $this->simpanPembayaran(
            $order, $actor, $proof, $method, 'rental_pelunasan',
            $amount ?? $this->remaining($order),
        );
    }

    private function simpanPembayaran(
        Order $order,
        User $actor,
        ?UploadedFile $proof,
        string $method,
        string $type,
        float $amount
    ): Payment {
        return Tx::run($actor, function () use ($order, $actor, $proof, $method, $type, $amount) {
            // Kunci pesanan agar pembayaran bersamaan tidak memakai sisa tagihan lama.
            $order = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'cancelled') {
                throw new DomainException('Pesanan sudah dibatalkan, pembayaran tidak dapat dicatat.');
            }

            if ((float) $order->rentals_total <= 0) {
                throw new DomainException('Pesanan ini tidak memiliki barang rental.');
            }

            if ($amount <= 0) {
                throw new DomainException('Nominal pembayaran harus lebih dari Rp0.');
            }

            if ($proof === null && $method !== 'tunai') {
                throw new DomainException('Bukti pembayaran wajib diunggah untuk metode selain tunai.');
            }

            if ($this->pendingPayment($order, 'rental_dp') || $this->pendingPayment($order, 'rental_pelunasan')) {
                throw new DomainException('Masih ada pembayaran rental lain menunggu verifikasi untuk pesanan ini.');
            }

            $total = round((float) $order->rentals_total, 2);
            $amount = round($amount, 2);

            if ($type === 'rental_dp') {
                if ($order->status !== 'pending_verification') {
                    throw new DomainException('DP rental hanya bisa diunggah saat pesanan masih menunggu verifikasi.');
                }

                $minimum = round($this->minDp($order), 2);

                if ($amount < $minimum) {
                    throw new DomainException(
                        'Nominal DP rental minimal Rp' . number_format($minimum, 0, ',', '.') . '.'
                    );
                }

                if ($amount > $total) {
                    throw new DomainException(
                        'Nominal DP rental tidak boleh melebihi total tagihan Rp' .
                        number_format($total, 0, ',', '.') . '.'
                    );
                }
            } else {
                if (!in_array($order->status, ['approved', 'completed'], true)) {
                    throw new DomainException('Pelunasan rental hanya bisa dilakukan untuk pesanan yang sudah disetujui.');
                }

                $sisa = round($this->remaining($order), 2);

                if ($sisa <= 0) {
                    throw new DomainException('Tagihan rental sudah lunas.');
                }

                if ($amount < $sisa) {
                    throw new DomainException(
                        'Nominal pelunasan harus sebesar sisa tagihan Rp' .
                        number_format($sisa, 0, ',', '.') . '.'
                    );
                }

                if ($amount > $sisa) {
                    throw new DomainException(
                        'Nominal pelunasan tidak boleh melebihi sisa tagihan Rp' .
                        number_format($sisa, 0, ',', '.') . '.'
                    );
                }
            }

            $payment = Payment::create([
                'order_id'    => $order->id,
                'type'        => $type,
                'method'      => $method,
                'amount'      => $amount,
                'proof_path'  => $proof?->store('payments', 'public'),
                'received_by' => $actor->id,
            ]);

            (new RentalNotifier)->pembayaranMenunggu($payment);

            return $payment;
        }, 'Unggah bukti ' . ($type === 'rental_dp' ? 'DP rental' : 'pelunasan rental'));
    }

    /** Owner memverifikasi pembayaran rental. */
    public function verifyPayment(Payment $payment, User $owner): void
    {
        Tx::run($owner, function () use ($payment, $owner) {
            // Kunci pesanan terlebih dahulu agar statusnya tidak berubah
            // bersamaan dengan proses verifikasi pembayaran.
            $order = Order::query()
                ->whereKey($payment->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPayment = Payment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw new DomainException('Pembayaran ini sudah diproses sebelumnya.');
            }

            $lockedPayment->update([
                'status'      => 'verified',
                'verified_by' => $owner->id,
                'verified_at' => now(),
            ]);

            // DP rental untuk Rental Mandiri sekaligus menyetujui pesanan.
            // Pesanan paket/campuran tetap mengikuti verifikasi DP acara.
            if (
                $lockedPayment->type === 'rental_dp'
                && $order->package_id === null
                && $order->status === 'pending_verification'
            ) {
                $order->update(['status' => 'approved']);
                $order->refresh();
            }

            $lockedPayment->setRelation('order', $order);

            (new RentalNotifier)->pembayaranTerverifikasi($lockedPayment);
        }, 'Verifikasi pembayaran rental');
    }

    /** Owner menolak pembayaran rental. */
    public function rejectPayment(Payment $payment, User $owner, string $reason): void
    {
        Tx::run($owner, function () use ($payment, $owner, $reason) {
            $payment->refresh();

            if ($payment->status !== 'pending') {
                throw new DomainException('Pembayaran ini sudah diproses sebelumnya.');
            }

            $payment->update([
                'status'        => 'rejected',
                'reject_reason' => $reason,
            ]);

            (new RentalNotifier)->pembayaranDitolak($payment, $reason);
        }, 'Tolak pembayaran rental');
    }

    /* -------------------------------------------------------- Pembatalan */

    /**
     * Batalkan pesanan rental. Trigger database yang:
     *  - melepas kuota rental setiap baris sewa,
     *  - menolak seluruh pembayaran pending,
     *  - mengubah DP yang telah diverifikasi menjadi kompensasi (non-refundable).
     */
    public function cancel(Order $order, User $actor, string $reason): Order
    {
        return Tx::run($actor, function () use ($order, $actor, $reason) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, ['cancelled', 'completed'], true)) {
                throw new DomainException(
                    $locked->status === 'cancelled'
                        ? 'Pesanan sudah dibatalkan sebelumnya.'
                        : 'Pesanan yang sudah selesai tidak dapat dibatalkan.'
                );
            }

            if ($actor->id === $locked->customer_id && $actor->role !== 'owner') {
                if ($locked->status !== 'pending_verification') {
                    throw new DomainException(
                        'Pelanggan hanya dapat membatalkan pesanan yang masih menunggu verifikasi.'
                    );
                }
            }

            $locked->update([
                'status'        => 'cancelled',
                'cancel_reason' => $reason,
            ]);

            // Trigger database mengisi kompensasi & menolak pembayaran pending;
            // segarkan model agar nilai hasil trigger ikut terbaca.
            $locked->refresh();

            (new RentalNotifier)->rentalDibatalkan($locked);

            return $locked;
        }, 'Pembatalan pesanan rental: ' . $reason);
    }
}