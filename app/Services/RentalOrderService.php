<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Support\Tx;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RentalOrderService
{
    /**
     * Membuat pesanan rental mandiri.
     * Harga dihitung per hari x jumlah barang.
     */
    public function create(
        User $customer,
        array $data,
        UploadedFile $proof
    ): Order {
        $startDate = $data['rental_start_date'] ?? null;
        $endDate = $data['rental_end_date'] ?? null;

        // Validasi format tanggal YYYY-MM-DD.
        foreach ([$startDate, $endDate] as $date) {
            if (
                !is_string($date) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
            ) {
                throw new DomainException(
                    'Format tanggal rental tidak valid.'
                );
            }

            [$year, $month, $day] = array_map(
                'intval',
                explode('-', $date)
            );

            if (!checkdate($month, $day, $year)) {
                throw new DomainException(
                    'Tanggal rental tidak valid.'
                );
            }
        }

        if ($endDate < $startDate) {
            throw new DomainException(
                'Tanggal selesai rental tidak boleh sebelum tanggal mulai.'
            );
        }

        $start = new \DateTimeImmutable($startDate);
        $end = new \DateTimeImmutable($endDate);

        $days = $start->diff($end)->days + 1;

        $rentals = $data['rentals'] ?? [];

        if (!is_array($rentals) || empty($rentals)) {
            throw new DomainException(
                'Pilih minimal satu barang untuk disewa.'
            );
        }

        // Gabungkan barang yang sama agar stok tidak dihitung terpisah.
        $quantities = [];

        foreach ($rentals as $rental) {
            if (!is_array($rental)) {
                throw new DomainException(
                    'Data barang rental tidak valid.'
                );
            }

            $itemId = filter_var(
                $rental['inventory_item_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $rental['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($itemId === false || $itemId < 1) {
                throw new DomainException(
                    'Barang rental tidak valid.'
                );
            }

            if ($quantity === false || $quantity < 1) {
                throw new DomainException(
                    'Jumlah barang rental minimal 1.'
                );
            }

            $quantities[$itemId] = (
                $quantities[$itemId] ?? 0
            ) + $quantity;
        }

        $path = $proof->store('proofs/dp', 'public');

        try {
            return Tx::run($customer, function () use (
                $customer,
                $data,
                $quantities,
                $startDate,
                $endDate,
                $days,
                $path
            ) {
                $rentalRows = [];
                $rentalsTotal = 0;

                $itemIds = array_keys($quantities);

                // Mengunci barang agar transaksi rental bersamaan
                // tidak menggunakan stok yang sama.
                $items = DB::table('inventory_items')
                    ->whereIn('id', $itemIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($items->count() !== count($itemIds)) {
                    throw new DomainException(
                        'Ada barang rental yang tidak ditemukan.'
                    );
                }

                foreach ($quantities as $itemId => $quantity) {
                    $item = $items->get($itemId);

                    if ($item->status !== 'tersedia') {
                        throw new DomainException(
                            "Barang {$item->name} tidak tersedia untuk disewa."
                        );
                    }



// Ambil seluruh rental aktif yang mulai sebelum atau pada akhir
// periode rental yang sedang diminta.
$bookings = DB::table('order_rentals as r')
    ->join('orders as o', 'o.id', '=', 'r.order_id')
    ->where('r.item_id', $itemId)
    ->whereIn('o.status', [
        'pending_verification',
        'approved',
    ])
    ->where('r.start_date', '<=', $endDate)
    ->select(
        'r.id',
        'r.start_date',
        'r.quantity'
    )
    ->get();

$bookingIds = $bookings->pluck('id')->all();

// Ambil riwayat pengembalian berdasarkan tanggal.
$returnRows = empty($bookingIds)
    ? collect()
    : DB::table('rental_returns')
        ->whereIn('order_rental_id', $bookingIds)
        ->select('order_rental_id')
        ->selectRaw('returned_at::date AS return_date')
        ->selectRaw('SUM(quantity) AS returned_quantity')
        ->groupByRaw('order_rental_id, returned_at::date')
        ->orderBy('return_date')
        ->get()
        ->groupBy('order_rental_id');

// Hitung unit yang masih digunakan setiap hari.
$events = [];

foreach ($bookings as $booking) {
    $bookingStart = (string) $booking->start_date;

    $effectiveStart = max(
        $startDate,
        $bookingStart
    );

    $bookingReturns = $returnRows->get(
        $booking->id,
        collect()
    );

    // Pengembalian sebelum tanggal mulai sudah tidak
    // dihitung sebagai barang yang sedang disewa.
    $returnedBeforeStart = (int) $bookingReturns
        ->filter(fn ($row) =>
            (string) $row->return_date < $startDate
        )
        ->sum('returned_quantity');

    $outstanding = max(
        (int) $booking->quantity - $returnedBeforeStart,
        0
    );

    if ($outstanding === 0) {
        continue;
    }

    // Barang mulai dihitung sebagai stok terpakai
    // sejak tanggal mulai rental.
    $events[$effectiveStart] = (
        $events[$effectiveStart] ?? 0
    ) + $outstanding;

    // Pengembalian membebaskan stok mulai hari berikutnya.
    foreach ($bookingReturns as $returnRow) {
        $returnDate = (string) $returnRow->return_date;

        if (
            $returnDate < $startDate ||
            $returnDate > $endDate
        ) {
            continue;
        }

        $releaseDate = (new \DateTimeImmutable($returnDate))
            ->modify('+1 day')
            ->format('Y-m-d');

        $events[$releaseDate] = (
            $events[$releaseDate] ?? 0
        ) - (int) $returnRow->returned_quantity;
    }
}

// Cari jumlah stok terpakai terbanyak dalam periode tersebut.
ksort($events);

$currentBooked = 0;
$booked = 0;

foreach ($events as $change) {
    $currentBooked += $change;
    $booked = max($booked, $currentBooked);
}

$available = (int) $item->stock_quantity - $booked;

                    if ($quantity > $available) {
                        throw new DomainException(
                            "Stok {$item->name} tidak mencukupi. " .
                            'Stok tersedia: ' .
                            max($available, 0)
                        );
                    }

                    $price = (float) $item->rental_price;
                    $subtotal = $price * $quantity * $days;

                    $rentalsTotal += $subtotal;

                    $rentalRows[] = [
                        'item_id' => $itemId,
                        'item_name_snapshot' => $item->name,
                        'price_at_order' => $price,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                        'order_id' => null,
                    ];
                }

                if ($rentalsTotal <= 0) {
                    throw new DomainException(
                        'Total rental harus lebih dari Rp0.'
                    );
                }

                $dpPercent = (float) \App\Models\AppSetting::read(
                    'dp_percent',
                    '30'
                );

                if ($dpPercent <= 0 || $dpPercent > 100) {
                    throw new DomainException(
                        'Pengaturan persentase DP tidak valid.'
                    );
                }

                $minDp = ceil($rentalsTotal * $dpPercent / 100);

                $dpAmount = (float) (
                    $data['dp_amount'] ?? $minDp
                );

                if ($dpAmount < $minDp || $dpAmount > $rentalsTotal) {
                    throw new DomainException(
                        'Nominal DP tidak sesuai. Minimal DP: Rp' .
                        number_format($minDp, 0, ',', '.')
                    );
                }

                // Pesanan rental tidak memiliki paket atau tanggal acara.
                $order = Order::create([
                    'customer_id' => $customer->id,
                    'package_id' => null,
                    'event_date' => null,
                    'event_time' => null,
                    'event_location' => null,
                    'notes' => $data['notes'] ?? null,
                    'package_price' => 0,
                    'addons_total' => 0,
                    'rentals_total' => $rentalsTotal,
                    'total_amount' => $rentalsTotal,
                    'min_dp_amount' => $minDp,
                ]);

                foreach ($rentalRows as &$row) {
                    $row['order_id'] = $order->id;
                }
                unset($row);

                DB::table('order_rentals')->insert($rentalRows);

                Payment::create([
                    'order_id' => $order->id,
                    'type' => 'dp',
                    'method' => $data['payment_method'],
                    'amount' => $dpAmount,
                    'proof_path' => $path,
                ]);

                return $order->refresh();
            }, 'Pelanggan membuat pesanan rental');

        } catch (Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }
    }
}
