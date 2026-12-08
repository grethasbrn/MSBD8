<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventAssignment;
use App\Models\InventoryItem;
use App\Models\ItemLoan;
use App\Models\Order;
use App\Services\Notifier;
use App\Support\Tx;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LogisticsController extends Controller
{
    /**
     * Daftar acara yang ditangani Helper atau Korlap.
     */
    public function orders(Request $r): JsonResponse
    {
        return response()->json(
            Order::whereHas('assignments', function ($q) use ($r) {
                $q->where('user_id', $r->user()->id)
                    ->whereIn('role', ['helper', 'korlap'])
                    ->where('status', 'diterima');
            })
                ->whereIn('status', ['approved', 'completed'])
                ->with('package:id,name')
                ->orderBy('event_date')
                ->get([
                    'id',
                    'code',
                    'status',
                    'event_date',
                    'event_time',
                    'event_location',
                    'notes',
                    'package_id'
                ])
        );
    }

    /**
     * Melihat riwayat peminjaman suatu acara.
     */
    public function loans(Request $r, Order $order): JsonResponse
    {
        $this->onTeam($r, $order);

        return response()->json(
            $order->loans()
                ->with('item:id,code,name,category,status')
                ->orderBy('id')
                ->get()
        );
    }

    /**
     * Mencatat barang keluar.
     *
     * Aturan:
     * - Hanya acara Approved.
     * - Peminjaman dimulai H-1 acara.
     * - Barang harus tersedia.
     * - Barang tidak boleh memiliki peminjaman aktif lain.
     */
    public function borrow(Request $r, Order $order): JsonResponse
    {
        $d = $r->validate([
            'item_ids' => 'required|array|min:1',
            'item_ids.*' => 'required|integer|distinct|exists:inventory_items,id',
        ]);

        try {
            $loans = Tx::run($r->user(), function () use ($d, $order, $r) {

                // Kunci pesanan agar status tidak berubah selama proses.
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->onTeam($r, $lockedOrder);

                if ($lockedOrder->status !== 'approved') {
                    throw new DomainException(
                        'Peminjaman hanya dapat dilakukan untuk acara berstatus Approved.'
                    );
                }

                if (!$lockedOrder->event_date) {
                    throw new DomainException(
                        'Tanggal acara tidak tersedia.'
                    );
                }

                // Peminjaman hanya dimulai H-1.
                $tanggalAcara = Carbon::parse(
                    $lockedOrder->event_date,
                    'Asia/Jakarta'
                )->startOfDay();

                $mulaiPinjam = $tanggalAcara->copy()->subDay();

                if (Carbon::now('Asia/Jakarta')->lt($mulaiPinjam)) {
                    throw new DomainException(
                        'Peminjaman perlengkapan baru dapat dilakukan mulai H-1 acara.'
                    );
                }

                // Kunci inventaris berdasarkan ID untuk mencegah
                // dua pengguna meminjam barang yang sama bersamaan.
                $items = InventoryItem::whereIn('id', $d['item_ids'])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($items->count() !== count($d['item_ids'])) {
                    throw new DomainException(
                        'Sebagian barang tidak ditemukan.'
                    );
                }

                foreach ($items as $item) {
                    if ($item->status !== 'tersedia') {
                        throw new DomainException(
                            "Barang {$item->name} tidak tersedia. Status: {$item->status}."
                        );
                    }

                    $sedangDipinjam = ItemLoan::where('item_id', $item->id)
                        ->whereNull('returned_at')
                        ->exists();

                    if ($sedangDipinjam) {
                        throw new DomainException(
                            "Barang {$item->name} masih memiliki peminjaman aktif."
                        );
                    }
                }

                foreach ($items as $item) {
                    ItemLoan::create([
                        'item_id' => $item->id,
                        'order_id' => $lockedOrder->id,
                        'borrowed_by' => $r->user()->id,
                    ]);
                }

                return $lockedOrder->loans()
                    ->with('item:id,code,name,status')
                    ->whereNull('returned_at')
                    ->get();
            });

            return response()->json([
                'message' => 'Barang berhasil dicatat keluar.',
                'loans' => $loans,
            ], 201);

        } catch (DomainException $e) {
            throw ValidationException::withMessages([
                'item_ids' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Mencatat pengembalian barang beserta kondisinya.
     */
    public function returnItems(Request $r, Order $order): JsonResponse
    {
        $d = $r->validate([
            'returns' => 'required|array|min:1',
            'returns.*.loan_id' => 'required|integer|distinct',
            'returns.*.condition' => 'required|in:baik,rusak,hilang',
            'returns.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            Tx::run($r->user(), function () use ($d, $order, $r) {

                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->onTeam($r, $lockedOrder);

                if (!$lockedOrder->event_date) {
                    throw new DomainException(
                        'Tanggal acara tidak tersedia.'
                    );
                }

                // Pengembalian hanya boleh pada tanggal acara atau setelahnya.
                $tanggalAcara = Carbon::parse(
                    $lockedOrder->event_date,
                    'Asia/Jakarta'
                )->startOfDay();

                if (Carbon::now('Asia/Jakarta')->startOfDay()->lt($tanggalAcara)) {
                    throw new DomainException(
                        'Pengembalian perlengkapan baru dapat dilakukan pada tanggal acara atau setelahnya.'
                    );
                }

                $problems = [];

                // Urutkan ID untuk mengurangi risiko deadlock.
                $returns = collect($d['returns'])
                    ->sortBy('loan_id')
                    ->values();

                foreach ($returns as $row) {

                    $loan = ItemLoan::where('order_id', $lockedOrder->id)
                        ->whereNull('returned_at')
                        ->lockForUpdate()
                        ->find($row['loan_id']);

                    if (!$loan) {
                        throw new DomainException(
                            "Peminjaman #{$row['loan_id']} tidak ditemukan, bukan milik acara ini, atau sudah dikembalikan."
                        );
                    }

                    $loan->loadMissing('item');

                    if (!$loan->item) {
                        throw new DomainException(
                            'Data inventaris barang tidak ditemukan.'
                        );
                    }

                    $loan->update([
                        'returned_at' => DB::raw('CURRENT_TIMESTAMP'),
                        'returned_by' => $r->user()->id,
                        'return_condition' => $row['condition'],
                        'notes' => $row['notes'] ?? null,
                    ]);

                    if ($row['condition'] !== 'baik') {
                        $problems[] = $loan->item->name
                            . " ({$row['condition']})";
                    }
                }

                // Kirim notifikasi jika ada barang rusak atau hilang.
                if (!empty($problems)) {

                    $korlapIds = EventAssignment::where('order_id', $lockedOrder->id)
                        ->where('role', 'korlap')
                        ->where('status', 'diterima')
                        ->pluck('user_id')
                        ->all();

                    $text = "Acara {$lockedOrder->code}: "
                        . implode(', ', $problems)
                        . ' dilaporkan bermasalah.';

                    Notifier::toRole(
                        'owner',
                        'Barang rusak/hilang',
                        $text,
                        'item_problem',
                        $lockedOrder->id
                    );

                    Notifier::to(
                        $korlapIds,
                        'Barang rusak/hilang',
                        $text,
                        'item_problem',
                        $lockedOrder->id
                    );
                }
            });

            return response()->json([
                'message' => 'Pengembalian barang berhasil dicatat.',
                'loans' => $order->loans()
                    ->with('item:id,code,name,status')
                    ->orderBy('id')
                    ->get(),
            ]);

        } catch (DomainException $e) {
            throw ValidationException::withMessages([
                'returns' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Memastikan pengguna merupakan Helper atau Korlap
     * yang benar-benar ditugaskan pada acara tersebut.
     */
    private function onTeam(Request $r, Order $order): void
    {
        $ok = EventAssignment::where('order_id', $order->id)
            ->where('user_id', $r->user()->id)
            ->whereIn('role', ['helper', 'korlap'])
            ->where('status', 'diterima')
            ->exists();

        abort_unless(
            $ok,
            403,
            'Anda tidak memiliki akses logistik untuk acara ini.'
        );
    }
}
