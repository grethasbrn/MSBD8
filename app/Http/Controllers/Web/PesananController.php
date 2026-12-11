<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Concerns\MenerjemahkanGalat;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\Validasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Riwayat dan detail pesanan milik pelanggan, termasuk unggah ulang DP dan pelunasan. */
class PesananController extends Controller
{
    use MenerjemahkanGalat;

    public function __construct(private OrderService $orders) {}

    public function index(Request $request)
    {
        return view('pesanan.index', [
            'pesanan' => DB::table('v_order_ringkas')
                ->select('v_order_ringkas.*')
                ->selectSub(
                    DB::table('payments')
                        ->select('status')
                        ->whereColumn('order_id', 'v_order_ringkas.id')
                        ->where('type', 'dp')
                        ->orderByDesc('id')
                        ->limit(1),
                    'dp_status'
                )
                ->selectSub(
                    DB::table('payments')
                        ->select('reject_reason')
                        ->whereColumn('order_id', 'v_order_ringkas.id')
                        ->where('type', 'dp')
                        ->orderByDesc('id')
                        ->limit(1),
                    'dp_reject_reason'
                )
                ->where('customer_id', $request->user()->id)
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        $this->milik($request, $order);

        $order->load([
            'package',
            'addons',
            'rentals.inventoryItem',
            'payments' => function ($query) {
                $query->orderBy('id', 'asc');
            },
        ]);

        // Pastikan URL bukti pembayaran tersedia untuk setiap pembayaran.
        $order->payments->each(function ($payment) {
            $payment->append('proof_url');
        });

        $menunggu = fn (string $jenis) =>
            $order->payments
                ->where('type', $jenis)
                ->where('status', 'pending')
                ->isNotEmpty();

        return view('pesanan.show', [
            'order'     => $order,
            'dibayar'   => (float) $order->payments
                ->where('status', 'verified')
                ->sum('amount'),
            'sisa'      => $this->orders->remaining($order),
            'waUrl'     => $this->orders->whatsappUrl($order),
            'info'      => $this->orders->paymentInfo(),
            'bisaDp'    => $order->status === 'pending_verification'
                && !$menunggu('dp'),
            'bisaLunas' => in_array($order->status, ['approved', 'completed'], true)
                && $order->lunas_at === null
                && !$menunggu('pelunasan'),
        ]);
    }

    /** Unggah ulang bukti DP setelah ditolak Owner. */
    public function unggahDp(Request $request, Order $order)
    {
        $this->milik($request, $order);

        $d = $this->validasiBukti($request);

        $this->terjemahkan(fn () =>
            $this->orders->uploadDpProof(
                $order,
                $request->user(),
                $request->file('proof'),
                $d['payment_method'],
                isset($d['amount']) ? (float) $d['amount'] : null
            )
        );

        return redirect()
            ->route('pesanan.show', ['order' => $order->code])
            ->with('status', 'Bukti DP terkirim dan menunggu verifikasi Owner.');
    }

    /** Unggah bukti pelunasan sisa tagihan. */
    public function unggahPelunasan(Request $request, Order $order)
    {
        $this->milik($request, $order);

        $d = $this->validasiBukti($request);

        $this->terjemahkan(fn () =>
            $this->orders->uploadPelunasan(
                $order,
                $request->user(),
                $request->file('proof'),
                $d['payment_method'],
                isset($d['amount']) ? (float) $d['amount'] : null
            )
        );

        return redirect()
            ->route('pesanan.show', ['order' => $order->code])
            ->with('status', 'Bukti pelunasan terkirim dan menunggu verifikasi Owner.');
    }

    /** Pelanggan hanya dapat membatalkan pesanan yang masih menunggu verifikasi DP. */
    public function batalkan(Request $request, Order $order)
    {
        $this->milik($request, $order);

        $data = $request->validate([
            'reason' => 'required|string|min:5|max:500',
        ]);

        if ($order->status !== 'pending_verification') {
            return back()->withErrors([
                'cancel' => 'Pesanan hanya dapat dibatalkan sendiri selama masih menunggu verifikasi DP. Hubungi Owner untuk bantuan lebih lanjut.',
            ]);
        }

        $this->terjemahkan(fn () =>
            $this->orders->cancel(
                $order,
                $request->user(),
                $data['reason']
            )
        );

        return redirect()
            ->route('pesanan.show', ['order' => $order->code])
            ->with('status', 'Pesanan berhasil dibatalkan.');
    }

    private function validasiBukti(Request $request): array
    {
        return $request->validate([
            'payment_method' => 'required|in:transfer,qris,ewallet',
            'amount'         => 'nullable|numeric|min:1',
            'proof'          => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], Validasi::pesan(), Validasi::nama());
    }

    private function milik(Request $request, Order $order): void
    {
        abort_unless($order->customer_id === $request->user()->id, 404);
    }
}
