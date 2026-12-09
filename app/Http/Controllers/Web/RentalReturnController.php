<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RentalReturnService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RentalReturnController extends Controller
{
    public function store(
        Request $request,
        Order $order,
        RentalReturnService $service
    ): RedirectResponse {
        $data = $request->validate([
            'returns' => ['required', 'array', 'min:1'],
            'returns.*.order_rental_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'returns.*.quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'returns.*.condition' => [
                'nullable',
                'in:baik,rusak,hilang',
            ],
            'returns.*.notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $returns = [];

        foreach ($data['returns'] as $entry) {
            // Baris tanpa jumlah pengembalian dilewati.
            if (
                !isset($entry['quantity']) ||
                $entry['quantity'] === ''
            ) {
                continue;
            }

            if (empty($entry['condition'])) {
                throw ValidationException::withMessages([
                    'returns' => 'Pilih kondisi untuk setiap barang yang dikembalikan.',
                ]);
            }

            $returns[] = [
                'order_rental_id' => $entry['order_rental_id'],
                'quantity' => $entry['quantity'],
                'condition' => $entry['condition'],
                'notes' => $entry['notes'] ?? null,
            ];
        }

        if (empty($returns)) {
            throw ValidationException::withMessages([
                'returns' => 'Isi minimal satu jumlah barang yang dikembalikan.',
            ]);
        }

        try {
            $updatedOrder = $service->record(
                $order,
                $request->user(),
                $returns
            );

            $message = $updatedOrder->status === 'completed'
                ? 'Seluruh barang rental sudah direkonsiliasi. Pesanan selesai.'
                : 'Pengembalian barang rental berhasil dicatat.';

            return back()->with('success', $message);

        } catch (DomainException $e) {
            throw ValidationException::withMessages([
                'returns' => $e->getMessage(),
            ]);
        }
    }
}
