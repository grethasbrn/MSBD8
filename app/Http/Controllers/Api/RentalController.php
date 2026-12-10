<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\RentalOrderService;
use App\Services\RentalReturnService;
use App\Support\DbErrors;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * API RENTAL (Sanctum) — seluruh siklus sewa:
 *
 *   GET    /api/rental/items?start_date=&end_date=   daftar barang + ketersediaan
 *   GET    /api/rental/kuota?from=&to=               kalender kuota rental per hari
 *   POST   /api/rental/kutipan                       kutipan harga & validasi stok
 *   GET    /api/rental/pesanan                       daftar pesanan rental milik pemanggil
 *   POST   /api/rental/pesanan                       buat pesanan rental (opsional bukti DP)
 *   GET    /api/rental/pesanan/{code}                detail pesanan rental
 *   POST   /api/rental/pesanan/{code}/pembayaran     unggah bukti DP/pelunasan rental
 *   POST   /api/rental/pesanan/{code}/pengembalian   catat pengembalian barang (Owner/Korlap/Helper)
 *   POST   /api/rental/pesanan/{code}/batalkan       batalkan pesanan rental
 *   POST   /api/rental/pembayaran/{id}/verifikasi    verifikasi pembayaran (Owner)
 *   POST   /api/rental/pembayaran/{id}/tolak         tolak pembayaran (Owner)
 */
class RentalController extends Controller
{
    public function __construct(
        private RentalOrderService $rental,
        private RentalReturnService $returns,
    ) {}

    /* -------------------------------------------------------------- Katalog */

    public function items(Request $request): JsonResponse
    {
        [$mulai, $selesai] = $this->rentang(
            $request->query('start_date'),
            $request->query('end_date'),
        );

        return response()->json([
            'ok'   => true,
            'data' => [
                'items'      => $this->rental->katalog($mulai, $selesai),
                'start_date' => $mulai,
                'end_date'   => $selesai,
            ],
        ]);
    }

    public function quota(Request $request): JsonResponse
    {
        $dari   = $request->query('from', now('Asia/Jakarta')->toDateString());
        $sampai = $request->query('to', now('Asia/Jakarta')->copy()->addDays(13)->toDateString());

        return response()->json([
            'ok'   => true,
            'data' => $this->rental->kalenderKuota($dari, $sampai),
        ]);
    }

    public function quote(Request $request): JsonResponse
    {
        $d = $request->validate([
            'items'      => 'required|array|min:1',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date'   => 'required|date_format:Y-m-d',
        ]);

        try {
            return response()->json([
                'ok'   => true,
                'data' => $this->rental->quote($d['items'], $d['start_date'], $d['end_date']),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => $this->pesanGalat($e),
            ], 422);
        }
    }

    /* ------------------------------------------------------------- Pesanan */

    public function index(Request $request): JsonResponse
    {
        $user   = $request->user();
        $status = $request->query('status');

        $query = Order::query()
            ->whereHas('rentals')
            ->with(['rentals.inventoryItem:id,name,code', 'payments'])
            ->orderByDesc('id');

        if ($user->role !== 'owner') {
            $query->where('customer_id', $user->id);
        }
        if ($status) {
            $query->where('status', $status);
        }

        return response()->json([
            'ok'   => true,
            'data' => $query->limit(100)->get()->map(fn ($o) => [
                'code'          => $o->code,
                'status'        => $o->status,
                'rentals_total' => (float) $o->rentals_total,
                'rental_dibayar' => $this->rental->rentalPaid($o),
                'rental_sisa'   => $this->rental->remaining($o),
                'start_date'    => optional($o->rentals->min('start_date'))->format('Y-m-d'),
                'end_date'      => optional($o->rentals->max('end_date'))->format('Y-m-d'),
                'barang'        => $o->rentals->map(fn ($r) => [
                    'id'          => $r->id,
                    'item_id'     => $r->item_id,
                    'nama'        => $r->item_name_snapshot,
                    'quantity'    => (int) $r->quantity,
                    'price_at_order' => (float) $r->price_at_order,
                    'subtotal'    => (float) $r->subtotal,
                    'terkembalikan' => (int) $r->returns()->sum('quantity'),
                ]),
                'pembayaran'    => $o->payments->map(fn ($p) => [
                    'id'     => $p->id,
                    'type'   => $p->type,
                    'status' => $p->status,
                    'amount' => (float) $p->amount,
                ]),
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $d = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.item_id'  => 'required|integer|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'start_date'       => 'required|date_format:Y-m-d',
            'end_date'         => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'notes'            => 'nullable|string|max:1000',
            'payment_method'   => 'nullable|in:transfer,qris,ewallet',
            'dp_amount'        => 'nullable|numeric|min:1',
            'proof'            => 'nullable|file|mimes:jpg,jpeg,png,webp,heic,heif,pdf|max:10240',
        ]);

        if ($d['start_date'] < now('Asia/Jakarta')->toDateString()) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal mulai sewa tidak boleh di masa lalu.',
            ]);
        }

        $order = $this->terjemahkan(function () use ($request, $d) {
            $order = $this->rental->create($request->user(), $d);

            if ($request->hasFile('proof')) {
                $this->rental->uploadDpProof(
                    $order,
                    $request->user(),
                    $request->file('proof'),
                    $d['payment_method'] ?? 'transfer',
                    isset($d['dp_amount']) ? (float) $d['dp_amount'] : null,
                );
            }

            return $order;
        });

        return response()->json([
            'ok'      => true,
            'message' => 'Pesanan rental dibuat. Menunggu verifikasi DP rental oleh Owner.',
            'data'    => [
                'code'          => $order->code,
                'status'        => $order->status,
                'rentals_total' => (float) $order->rentals_total,
                'min_dp_amount' => $this->rental->minDp($order),
            ],
        ], 201);
    }

    public function show(Request $request, string $code): JsonResponse
    {
        $order = $this->temukan($request, $code);
        $order->load(['rentals.inventoryItem:id,name,code', 'rentals.returns', 'payments']);

        return response()->json([
            'ok'   => true,
            'data' => [
                'code'          => $order->code,
                'status'        => $order->status,
                'customer'      => optional($order->customer)->only(['id', 'name', 'phone']),
                'rentals_total' => (float) $order->rentals_total,
                'rental_dibayar' => $this->rental->rentalPaid($order),
                'rental_sisa'   => $this->rental->remaining($order),
                'min_dp_amount' => $this->rental->minDp($order),
                'lunas_at'      => optional($order->lunas_at)->toIso8601String(),
                'cancelled_at'  => optional($order->cancelled_at)->toIso8601String(),
                'completed_at'  => optional($order->completed_at)->toIso8601String(),
                'cancel_reason' => $order->cancel_reason,
                'barang'        => $order->rentals->map(fn ($r) => [
                    'id'            => $r->id,
                    'nama'          => $r->item_name_snapshot,
                    'quantity'      => (int) $r->quantity,
                    'price_at_order' => (float) $r->price_at_order,
                    'subtotal'      => (float) $r->subtotal,
                    'start_date'    => optional($r->start_date)->format('Y-m-d'),
                    'end_date'      => optional($r->end_date)->format('Y-m-d'),
                    'terkembalikan' => (int) $r->returns->sum('quantity'),
                ]),
                'pembayaran'    => $order->payments->map(fn ($p) => [
                    'id'     => $p->id,
                    'type'   => $p->type,
                    'method' => $p->method,
                    'status' => $p->status,
                    'amount' => (float) $p->amount,
                    'reject_reason' => $p->reject_reason,
                ]),
            ],
        ]);
    }

    /* ----------------------------------------------------------- Pembayaran */

    public function uploadPayment(Request $request, string $code): JsonResponse
    {
        $order = $this->temukan($request, $code);

        $d = $request->validate([
            'type'           => 'required|in:rental_dp,rental_pelunasan',
            'payment_method' => 'required|in:transfer,qris,ewallet',
            'amount'         => 'nullable|numeric|min:1',
            'proof'          => 'required|file|mimes:jpg,jpeg,png,webp,heic,heif,pdf|max:10240',
        ]);

        $payment = $this->terjemahkan(fn () => $d['type'] === 'rental_dp'
            ? $this->rental->uploadDpProof($order, $request->user(), $request->file('proof'), $d['payment_method'], isset($d['amount']) ? (float) $d['amount'] : null)
            : $this->rental->uploadPelunasan($order, $request->user(), $request->file('proof'), $d['payment_method'], isset($d['amount']) ? (float) $d['amount'] : null));

        return response()->json([
            'ok'      => true,
            'message' => 'Bukti pembayaran rental terkirim, menunggu verifikasi Owner.',
            'data'    => ['payment_id' => $payment->id, 'status' => $payment->status],
        ], 201);
    }

    public function verifyPayment(Request $request, int $paymentId): JsonResponse
    {
        $payment = Payment::query()->findOrFail($paymentId);
        $this->terjemahkan(fn () => $this->rental->verifyPayment($payment, $request->user()));

        return response()->json(['ok' => true, 'message' => 'Pembayaran rental diverifikasi.']);
    }

    public function rejectPayment(Request $request, int $paymentId): JsonResponse
    {
        $d = $request->validate(['reason' => 'required|string|min:5|max:500']);
        $payment = Payment::query()->findOrFail($paymentId);
        $this->terjemahkan(fn () => $this->rental->rejectPayment($payment, $request->user(), $d['reason']));

        return response()->json(['ok' => true, 'message' => 'Pembayaran rental ditolak.']);
    }

    /* -------------------------------------------------------- Pengembalian */

    public function recordReturns(Request $request, string $code): JsonResponse
    {
        $order = $this->temukan($request, $code);

        $d = $request->validate([
            'returns'                   => 'required|array|min:1',
            'returns.*.order_rental_id' => 'required|integer|min:1',
            'returns.*.quantity'        => 'required|integer|min:1',
            'returns.*.condition'       => 'required|in:baik,rusak,hilang',
            'returns.*.notes'           => 'nullable|string|max:1000',
        ]);

        $order = $this->terjemahkan(fn () => $this->returns->record($order, $request->user(), $d['returns']));

        return response()->json([
            'ok'      => true,
            'message' => $order->status === 'completed'
                ? 'Seluruh barang rental sudah direkonsiliasi. Pesanan selesai.'
                : 'Pengembalian barang rental berhasil dicatat.',
            'data'    => ['status' => $order->status],
        ]);
    }

    /* ----------------------------------------------------------- Pembatalan */

    public function cancel(Request $request, string $code): JsonResponse
    {
        $order = $this->temukan($request, $code);

        $d = $request->validate(['reason' => 'required|string|min:5|max:500']);

        $order = $this->terjemahkan(fn () => $this->rental->cancel($order, $request->user(), $d['reason']));

        return response()->json([
            'ok'      => true,
            'message' => 'Pesanan rental dibatalkan. Kuota rental telah dilepas.',
            'data'    => ['status' => $order->status, 'compensation_amount' => (float) $order->compensation_amount],
        ]);
    }

    /* --------------------------------------------------------------- Bantu */

    private function temukan(Request $request, string $code): Order
    {
        $user  = $request->user();
        $query = Order::query()->where('code', $code)->whereHas('rentals');

        if ($user->role !== 'owner' && !$this->stafPegang($user, $code)) {
            $query->where('customer_id', $user->id);
        }

        return $query->firstOrFail();
    }

    private function stafPegang($user, string $code): bool
    {
        return Order::query()
            ->where('code', $code)
            ->whereHas('assignments', fn ($q) => $q
                ->where('user_id', $user->id)
                ->whereIn('role', ['korlap', 'helper'])
                ->where('status', 'diterima'))
            ->exists();
    }

    private function rentang(?string $mulai, ?string $selesai): array
    {
        $mulai   = $mulai   ?? now('Asia/Jakarta')->copy()->addDay()->toDateString();
        $selesai = $selesai ?? now('Asia/Jakarta')->copy()->addDays(3)->toDateString();

        if ($selesai < $mulai) {
            [$mulai, $selesai] = [$selesai, $mulai];
        }

        return [$mulai, $selesai];
    }

    private function terjemahkan(callable $aksi): mixed
    {
        try {
            return $aksi();
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw ValidationException::withMessages(['umum' => $this->pesanGalat($e)]);
        }
    }

    private function pesanGalat(Throwable $e): string
    {
        if ($e instanceof QueryException) {
            return DbErrors::message($e) ?? 'Terjadi kesalahan pada database.';
        }

        return $e->getMessage() ?: 'Terjadi kesalahan. Coba beberapa saat lagi.';
    }
}
