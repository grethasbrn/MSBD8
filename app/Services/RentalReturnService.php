<?php

namespace App\Services;

use App\Models\Order;
use App\Models\RentalReturn;
use App\Models\User;
use App\Support\Tx;
use Carbon\Carbon;
use DomainException;

/**
 * Pencatatan pengembalian barang rental dan penyelesaian pesanan.
 *
 * Aturan (dijaga ganda oleh trigger trg_rental_returns_guard):
 *  - hanya pada pesanan approved/completed,
 *  - jumlah kumulatif pengembalian tidak boleh melebihi jumlah sewa,
 *  - unit dengan kondisi rusak/hilang mengurangi stok fisik inventory_items.
 *
 * Pesanan otomatis diselesaikan (completed) bila seluruh barang telah
 * dikembalikan dan aturan tanggal di trigger orders terpenuhi.
 */
class RentalReturnService
{
    /** Sisa unit yang belum dikembalikan untuk satu baris sewa. */
    public function sisa($rental): int
    {
        return max((int) $rental->quantity - (int) $rental->returns()->sum('quantity'), 0);
    }

    /**
     * Catat pengembalian sekaligus rekonsiliasi.
     *
     * @param array $returns [["order_rental_id" => int, "quantity" => int,
     *                        "condition" => baik|rusak|hilang, "notes" => ?string], ...]
     */
    public function record(Order $order, User $actor, array $returns): Order
    {
        return Tx::run($actor, function () use ($order, $actor, $returns) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (!in_array($locked->status, ['approved', 'completed'], true)) {
                throw new DomainException(
                    'Pengembalian hanya bisa dicatat untuk pesanan yang sudah disetujui.'
                );
            }

            foreach ($returns as $row) {
                $qty = (int) ($row['quantity'] ?? 0);
                if ($qty <= 0) {
                    continue; // baris tanpa jumlah dilewati
                }

                $rental = $locked->rentals()
                    ->whereKey((int) $row['order_rental_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$rental) {
                    throw new DomainException(
                        'Barang sewa tidak ditemukan pada pesanan ini atau sudah tidak berlaku.'
                    );
                }

                $sudah = (int) $rental->returns()->sum('quantity');
                if ($sudah + $qty > (int) $rental->quantity) {
                    throw new DomainException(sprintf(
                        'Jumlah pengembalian %s melebihi jumlah sewa (sisa %d unit).',
                        $rental->item_name_snapshot,
                        (int) $rental->quantity - $sudah,
                    ));
                }

                RentalReturn::create([
                    'order_rental_id' => $rental->id,
                    'quantity'        => $qty,
                    'condition'       => $row['condition'],
                    'notes'           => $row['notes'] ?? null,
                    'returned_by'     => $actor->id,
                    'returned_at'     => now(),
                ]);
            }

            $locked->refresh();

            $lengkap = $locked->rentals
                ->every(fn ($r) => (int) $r->returns()->sum('quantity') >= (int) $r->quantity);

            if ($lengkap && $locked->status === 'approved') {
                // Pesanan acara menunggu tanggal acara lewat (dijaga trigger);
                // pesanan rental murni boleh selesai saat rekonsiliasi.
                $boleh = $locked->package_id === null
                    || optional($locked->event_date)->toDateString() <= Carbon::now('Asia/Jakarta')->toDateString();

                if ($boleh) {
                    $locked->update(['status' => 'completed']);
                }
            }

            // Trigger database mengisi completed_at; segarkan agar terbaca.
            $locked->refresh();

            (new RentalNotifier)->pengembalianDicatat($locked, $lengkap);

            return $locked;
        }, 'Pencatatan pengembalian barang rental');
    }
}
