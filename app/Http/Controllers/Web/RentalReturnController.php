<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RentalReturnService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Pencatatan pengembalian barang rental.
 *
 * Pengganti drop-in versi lama dengan signature yang sama — route yang sudah
 * ada tidak perlu diubah. Tambahan: pemeriksaan hak akses (Owner, atau
 * Korlap/Helper yang ditugaskan pada acara tersebut).
 */
class RentalReturnController extends Controller
{
    public function store(
        Request $request,
        Order $order,
        RentalReturnService $service
    ): RedirectResponse {
        abort_unless(
            $this->bolehMerekam($request->user(), $order),
            404,
            'Anda tidak berwenang merekam pengembalian untuk pesanan ini.'
        );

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

    /** Owner, atau Korlap/Helper yang ditugaskan pada acara ini. */
    private function bolehMerekam($user, Order $order): bool
    {
        if ($user->role === 'owner') {
            return true;
        }

        return $order->assignments()
            ->where('user_id', $user->id)
            ->whereIn('role', ['korlap', 'helper'])
            ->where('status', 'diterima')
            ->exists();
    }
}
