<?php

namespace App\Services;

use App\Models\Order;
use App\Models\RentalReturn;
use App\Models\User;
use App\Support\Tx;
use DomainException;
use Illuminate\Support\Facades\DB;

class RentalReturnService
{
    public function record(
        Order $order,
        User $owner,
        array $returns
    ): Order {
        if ($owner->role !== 'owner') {
            throw new DomainException(
                'Hanya Owner yang boleh mencatat pengembalian rental.'
            );
        }

        if (empty($returns)) {
            throw new DomainException(
                'Data pengembalian belum diisi.'
            );
        }

        return Tx::run($owner, function () use (
            $order,
            $returns,
            $owner
        ) {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'approved') {
                throw new DomainException(
                    'Pengembalian hanya dapat dicatat untuk pesanan yang disetujui.'
                );
            }

            if ($lockedOrder->package_id !== null) {
                throw new DomainException(
                    'Pesanan ini bukan pesanan rental mandiri.'
                );
            }

            $rentals = DB::table('order_rentals')
                ->where('order_id', $lockedOrder->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($rentals->isEmpty()) {
                throw new DomainException(
                    'Detail barang rental tidak ditemukan.'
                );
            }

            $processed = [];

            foreach ($returns as $entry) {
                if (!is_array($entry)) {
                    throw new DomainException(
                        'Data pengembalian tidak valid.'
                    );
                }

                $rentalId = filter_var(
                    $entry['order_rental_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $entry['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $condition = $entry['condition'] ?? null;
                $notes = $entry['notes'] ?? null;

                if (
                    $rentalId === false ||
                    $rentalId < 1 ||
                    !$rentals->has($rentalId)
                ) {
                    throw new DomainException(
                        'Detail barang rental tidak valid.'
                    );
                }

                if ($quantity === false || $quantity < 1) {
                    throw new DomainException(
                        'Jumlah pengembalian minimal 1.'
                    );
                }

                if (!in_array(
                    $condition,
                    ['baik', 'rusak', 'hilang'],
                    true
                )) {
                    throw new DomainException(
                        'Kondisi barang pengembalian tidak valid.'
                    );
                }

                if (
                    $notes !== null &&
                    (!is_string($notes) || mb_strlen($notes) > 1000)
                ) {
                    throw new DomainException(
                        'Catatan maksimal 1000 karakter.'
                    );
                }

                $key = $rentalId . ':' . $condition;

                if (!isset($processed[$key])) {
                    $processed[$key] = [
                        'order_rental_id' => $rentalId,
                        'quantity' => 0,
                        'condition' => $condition,
                        'notes' => $notes,
                    ];
                }

                $processed[$key]['quantity'] += $quantity;
            }

            // Validasi jumlah pengembalian setiap detail rental.
            $newQuantities = [];

            foreach ($processed as $entry) {
                $rentalId = $entry['order_rental_id'];

                $newQuantities[$rentalId] = (
                    $newQuantities[$rentalId] ?? 0
                ) + $entry['quantity'];
            }

            foreach ($newQuantities as $rentalId => $newQuantity) {
                $rental = $rentals->get($rentalId);

                $alreadyRecorded = (int) RentalReturn::query()
                    ->where('order_rental_id', $rentalId)
                    ->sum('quantity');

                if (
                    $alreadyRecorded + $newQuantity >
                    (int) $rental->quantity
                ) {
                    throw new DomainException(
                        "Jumlah pengembalian {$rental->item_name_snapshot} " .
                        'melebihi jumlah yang disewa.'
                    );
                }
            }

            // Hitung stok yang harus dikurangi: rusak + hilang.
            $stockReductions = [];

            foreach ($processed as $entry) {
                if ($entry['condition'] === 'baik') {
                    continue;
                }

                $rental = $rentals->get(
                    $entry['order_rental_id']
                );

                $itemId = $rental->item_id;

                $stockReductions[$itemId] = (
                    $stockReductions[$itemId] ?? 0
                ) + $entry['quantity'];
            }

            // Kunci seluruh barang inventaris secara berurutan.
            if (!empty($stockReductions)) {
                $itemIds = array_keys($stockReductions);

                $items = DB::table('inventory_items')
                    ->whereIn('id', $itemIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($stockReductions as $itemId => $quantity) {
                    $item = $items->get($itemId);

                    if (!$item) {
                        throw new DomainException(
                            'Data inventaris tidak ditemukan.'
                        );
                    }

                    if ((int) $item->stock_quantity < $quantity) {
                        throw new DomainException(
                            "Stok {$item->name} tidak mencukupi untuk penyesuaian."
                        );
                    }
                }

                foreach ($stockReductions as $itemId => $quantity) {
                    DB::table('inventory_items')
                        ->where('id', $itemId)
                        ->decrement(
                            'stock_quantity',
                            $quantity,
                            ['updated_at' => now()]
                        );
                }
            }

            // Simpan seluruh riwayat pengembalian.
            foreach ($processed as $entry) {
                RentalReturn::create([
                    'order_rental_id' => $entry['order_rental_id'],
                    'quantity' => $entry['quantity'],
                    'condition' => $entry['condition'],
                    'notes' => $entry['notes'],
                    'returned_by' => $owner->id,
                ]);
            }

            // Selesaikan pesanan setelah seluruh unit direkonsiliasi.
            $allReturned = $rentals->every(function ($rental) {
                $recorded = (int) RentalReturn::query()
                    ->where('order_rental_id', $rental->id)
                    ->sum('quantity');

                return $recorded === (int) $rental->quantity;
            });

            if ($allReturned) {
                $lockedOrder->update([
                    'status' => 'completed',
                ]);
            }

            return $lockedOrder->refresh();
        }, 'Owner mencatat pengembalian rental');
    }
}