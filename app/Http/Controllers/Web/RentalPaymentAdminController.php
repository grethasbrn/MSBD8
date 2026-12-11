<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\RentalOrderService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Verifikasi pembayaran rental oleh Owner:
 *   /dashboard/rental/pembayaran   : daftar bukti DP/pelunasan rental pending
 *   .../{payment}/verifikasi       : setujui
 *   .../{payment}/tolak            : tolak beserta alasan
 */
class RentalPaymentAdminController extends Controller
{
    public function __construct(private RentalOrderService $rental) {}

    public function showOrderPayments(Order $order)
    {
        // Modal hanya boleh mengambil pembayaran rental milik pesanan ini.
        abort_unless($order->package_id === null && $order->rentals()->exists(), 404);

        $payments = $order->payments()
            ->whereIn('type', ['rental_dp', 'rental_pelunasan'])
            ->orderBy('id')
            ->get();

        return response()->json([
            'order' => [
                'id' => $order->id,
                'code' => $order->code,
                'status' => $order->status,
                'total' => (float) $order->rentals_total,
            ],
            'payments' => $payments->map(fn (Payment $payment) => [
                'id' => $payment->id,
                'type' => $payment->type,
                'method' => $payment->method,
                'amount' => (float) $payment->amount,
                'status' => $payment->status,
                'proof_url' => $payment->proof_url,
                'reject_reason' => $payment->reject_reason,
                'created_at' => $payment->created_at?->format('d/m/Y H:i'),
                'verify_url' => route('rental.admin.verifikasi', $payment),
                'reject_url' => route('rental.admin.tolak', $payment),
            ])->values(),
        ]);
    }

    public function index()
    {
        $pending = Payment::query()
            ->whereIn('type', ['rental_dp', 'rental_pelunasan'])
            ->where('status', 'pending')
            ->orderBy('id')
            ->with('order:id,code,customer_id,status,rentals_total,event_date')
            ->get();

        $riwayat = Payment::query()
            ->whereIn('type', ['rental_dp', 'rental_pelunasan'])
            ->whereIn('status', ['verified', 'rejected'])
            ->orderByDesc('id')
            ->limit(15)
            ->with('order:id,code,status,rentals_total')
            ->get();

        $ringkasanPesanan = $pending
            ->pluck('order')
            ->filter()
            ->unique('id')
            ->mapWithKeys(function (Order $order) {
                $total = round((float) $order->rentals_total, 2);
                $dibayar = round($this->rental->rentalPaid($order), 2);

                return [
                    $order->id => [
                        'total'   => $total,
                        'dibayar' => $dibayar,
                        'sisa'    => max(round($total - $dibayar, 2), 0),
                    ],
                ];
            })
            ->all();

        return view('rental.admin-pembayaran', [
            'pending'   => $pending,
            'ringkasanPesanan' => $ringkasanPesanan,
            'riwayat'   => $riwayat,
            'ringkasan' => [
                'menunggu' => $pending->count(),
                'total_pending' => $pending->sum('amount'),
            ],
        ]);
    }

    public function verifikasi(Request $request, Payment $payment)
    {
        $this->pastikanRental($payment);

        $this->terjemahkan(fn () => $this->rental->verifyPayment($payment, $request->user()));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pembayaran rental berhasil diverifikasi.',
                'order_status' => $payment->order()->value('status'),
            ]);
        }

        return back()->with('status', 'Pembayaran rental berhasil diverifikasi.');
    }

    public function tolak(Request $request, Payment $payment)
    {
        $this->pastikanRental($payment);

        $d = $request->validate(['reason' => 'required|string|min:5|max:500']);

        $this->terjemahkan(fn () => $this->rental->rejectPayment($payment, $request->user(), $d['reason']));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Bukti pembayaran rental ditolak.',
            ]);
        }

        return back()->with('status', 'Bukti pembayaran rental ditolak.');
    }

    private function pastikanRental(Payment $payment): void
    {
        abort_unless(in_array($payment->type, ['rental_dp', 'rental_pelunasan'], true), 404);
    }

    private function terjemahkan(callable $aksi): void
    {
        try {
            $aksi();
        } catch (\DomainException $e) {
            throw ValidationException::withMessages(['umum' => $e->getMessage()]);
        } catch (QueryException $e) {
            throw ValidationException::withMessages([
                'umum' => \App\Support\DbErrors::message($e) ?? 'Terjadi kesalahan pada database.',
            ]);
        } catch (Throwable $e) {
            report($e);   // detail teknis hanya masuk log, tidak ditampilkan ke pengguna
            throw ValidationException::withMessages(['umum' => 'Terjadi kesalahan. Coba beberapa saat lagi.']);
        }
    }
}
