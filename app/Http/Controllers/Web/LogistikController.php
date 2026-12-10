<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\InventoryItem;
use App\Models\ItemLoan;
use App\Models\EventAssignment;
use App\Services\Notifier;
use App\Support\Tx;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LogistikController extends Controller
{
    /**
     * Daftar acara yang ditangani Helper atau Korlap.
     */
    public function index()
    {
        $user = auth()->user();

        $orders = Order::whereHas('assignments', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->whereIn('role', ['helper', 'korlap'])
                ->where('status', 'diterima');
        })
            ->whereIn('status', ['approved', 'completed'])
            ->with('package:id,name')
            ->orderBy('event_date')
            ->get();

        $items = InventoryItem::orderBy('name')->get();

        return view('dashboard.logistik', compact('orders', 'items'));
    }

    /**
     * Detail logistik suatu acara.
     */
    public function show(Order $order)
    {
        $this->checkTeam($order, auth()->id());

        $loans = $order->loans()
            ->with('item')
            ->orderBy('id')
            ->get();

        $items = InventoryItem::orderBy('name')->get();

        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $activeLoanItemIds = ItemLoan::whereNull('returned_at')
            ->pluck('item_id')
            ->all();

        $reservedRentalItemIds = DB::table('order_rentals as r')
            ->join('orders as o', 'o.id', '=', 'r.order_id')
            ->whereIn('o.status', ['pending_verification', 'approved'])
            ->whereDate('r.end_date', '>=', $tanggalHariIni)
            ->distinct()
            ->pluck('r.item_id')
            ->all();

        $items->each(function ($item) use (
            $activeLoanItemIds,
            $reservedRentalItemIds
        ) {
            $item->can_borrow =
                $item->status === 'tersedia'
                && (int) $item->stock_quantity > 0
                && !in_array($item->id, $activeLoanItemIds)
                && !in_array($item->id, $reservedRentalItemIds);
        });

        return view(
            'dashboard.logistik-detail',
            compact('order', 'loans', 'items')
        );
    }

    /**
     * Meminjam perlengkapan.
     *
     * Aturan:
     * - Hanya Helper atau Korlap yang ditugaskan.
     * - Pesanan harus berstatus approved.
     * - Peminjaman dimulai H-1 acara.
     * - Barang harus tersedia.
     * - Barang tidak boleh memiliki peminjaman aktif lain.
     */
    public function borrow(Request $request, Order $order)
    {
        $data = $request->validate([
            'item_ids' => 'required|array|min:1',
            'item_ids.*' => 'required|integer|distinct|exists:inventory_items,id',
        ]);

        try {
            Tx::run($request->user(), function () use ($data, $order, $request) {

                // Kunci pesanan agar status tidak berubah selama transaksi.
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->checkTeam(
                    $lockedOrder,
                    $request->user()->id
                );

                if ($lockedOrder->status !== 'approved') {
                    throw new DomainException(
                        'Peminjaman hanya dapat dilakukan untuk acara berstatus approved.'
                    );
                }

                if (!$lockedOrder->event_date) {
                    throw new DomainException(
                        'Tanggal acara belum tersedia.'
                    );
                }

                // Peminjaman baru boleh dimulai H-1 acara.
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

                // Kunci seluruh barang untuk mencegah peminjaman bersamaan.
                $items = InventoryItem::whereIn('id', $data['item_ids'])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($items->count() !== count($data['item_ids'])) {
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

                    if ((int) $item->stock_quantity <= 0) {
                        throw new DomainException(
                            "Stok barang {$item->name} habis dan tidak dapat dipinjam."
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

                    $adaRentalAktif = DB::table('order_rentals as r')
                        ->join('orders as o', 'o.id', '=', 'r.order_id')
                        ->where('r.item_id', $item->id)
                        ->whereIn('o.status', ['pending_verification', 'approved'])
                        ->whereDate(
                            'r.end_date',
                            '>=',
                            Carbon::now('Asia/Jakarta')->toDateString()
                        )
                        ->exists();

                    if ($adaRentalAktif) {
                        throw new DomainException(
                            "Barang {$item->name} sudah dipesan untuk rental dan tidak dapat dipinjam."
                        );
                    }
                }

                // Simpan peminjaman setelah semua barang lolos validasi.
                foreach ($items as $item) {
                    ItemLoan::create([
                        'item_id' => $item->id,
                        'order_id' => $lockedOrder->id,
                        'borrowed_by' => $request->user()->id,
                    ]);
                }
            });

        } catch (DomainException $e) {
            throw ValidationException::withMessages([
                'item_ids' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route($request->user()->role . '.logistik.show', $order->id)
            ->with('success', 'Peminjaman barang berhasil dicatat.');
    }

    /**
     * Mengembalikan perlengkapan beserta kondisinya.
     */
    public function returnItems(Request $request, Order $order)
    {
        $data = $request->validate([
            'returns' => 'required|array|min:1',
            'returns.*.loan_id' => 'required|integer|distinct',
            'returns.*.condition' => 'required|in:baik,rusak,hilang',
            'returns.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            Tx::run($request->user(), function () use ($data, $order, $request) {

                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->checkTeam(
                    $lockedOrder,
                    $request->user()->id
                );

                if (!$lockedOrder->event_date) {
                    throw new DomainException(
                        'Tanggal acara belum tersedia.'
                    );
                }

                // Pengembalian hanya boleh pada tanggal acara atau setelahnya.
                $tanggalAcara = Carbon::parse(
                    $lockedOrder->event_date,
                    'Asia/Jakarta'
                )->startOfDay();

                if (
                    Carbon::now('Asia/Jakarta')
                        ->startOfDay()
                        ->lt($tanggalAcara)
                ) {
                    throw new DomainException(
                        'Pengembalian perlengkapan baru dapat dilakukan pada tanggal acara atau setelahnya.'
                    );
                }

                $problems = [];

                // Urutkan ID untuk mengurangi risiko deadlock.
                $returns = collect($data['returns'])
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
                        'returned_by' => $request->user()->id,
                        'return_condition' => $row['condition'],
                        'notes' => $row['notes'] ?? null,
                    ]);

                    if ($row['condition'] !== 'baik') {
                        $problems[] = $loan->item->name
                            . " ({$row['condition']})";
                    }
                }

                // Notifikasi untuk barang rusak atau hilang.
                if (!empty($problems)) {

                    $korlapIds = EventAssignment::where(
                        'order_id',
                        $lockedOrder->id
                    )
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

        } catch (DomainException $e) {
            throw ValidationException::withMessages([
                'returns' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route($request->user()->role . '.logistik.show', $order->id)
            ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    /**
     * Memastikan pengguna adalah Helper atau Korlap
     * yang memiliki penugasan diterima pada acara tersebut.
     */
    private function checkTeam(Order $order, int $userId): void
    {
        $ok = EventAssignment::where('order_id', $order->id)
            ->where('user_id', $userId)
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
