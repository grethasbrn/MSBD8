<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Concerns\MenerjemahkanGalat;
use App\Models\AppNotification;
use App\Models\EventAssignment;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Peminjaman;
use App\Services\AssignmentService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use MenerjemahkanGalat;

    public function __construct(
        private OrderService $orders,
        private AssignmentService $assignments
    ) {}

    public function dashboard(string $peran)
    {
        if ($peran === 'owner') {
            $hariIni = now('Asia/Jakarta')->toDateString();
            $notifikasi = AppNotification::where('user_id', auth()->id())
                ->orderByDesc('id')
                ->limit(10)
                ->get();
            $ringkasan = [
                'total_pesanan' => Order::count(),
                'menunggu_dp' => Payment::where('type', 'dp')->where('status', 'pending')->count(),
                'pesanan_aktif' => Order::whereIn('status', ['pending_verification', 'approved'])->count(),
                'acara_mendatang' => Order::where('status', 'approved')->whereDate('event_date', '>=', $hariIni)->count(),
            ];
            $pembayaranMenunggu = DB::table('payments as p')
                ->join('orders as o', 'o.id', '=', 'p.order_id')
                ->join('users as u', 'u.id', '=', 'o.customer_id')
                ->where('p.status', 'pending')->orderBy('p.id')->limit(10)
                ->select('p.id as payment_id', 'p.type', 'p.amount', 'p.method', 'p.proof_path', 'o.id as order_id', 'o.code', 'o.event_date', 'u.name as customer_name')->get();
            $acaraMendatang = DB::table('orders as o')
                ->join('users as u', 'u.id', '=', 'o.customer_id')
                ->join('packages as pk', 'pk.id', '=', 'o.package_id')
                ->where('o.status', 'approved')->whereDate('o.event_date', '>=', $hariIni)
                ->orderByDesc('o.id')->limit(8)
                ->select('o.id', 'o.code', 'o.event_date', 'o.event_time', 'o.event_location', 'u.name as customer_name', 'pk.name as package_name')->get();
            return view('dashboard.owner', compact(
                'ringkasan',
                'pembayaranMenunggu',
                'acaraMendatang',
                'notifikasi'
            ));
        }

        if ($peran === 'korlap') {
            $acara = Order::whereHas('assignments', fn ($q) => $q->where('user_id', auth()->id())->where('role', 'korlap')->where('status', 'diterima'))
                ->with(['customer:id,name', 'package:id,name'])
                ->orderByDesc('id')->get();
            return view('dashboard.korlap', compact('acara'));
        }

        if (in_array($peran, ['penari', 'pemusik', 'helper'])) {
            $tawaran = EventAssignment::with(['order.customer', 'order.package'])
                ->where('user_id', auth()->id())
                ->where('role', $peran)
                ->where('status', 'ditawarkan')
                ->orderByDesc('id')
                ->get();

            $tugasSaya = EventAssignment::with(['order.customer', 'order.package', 'honorarium'])
                ->where('user_id', auth()->id())
                ->where('role', $peran)
                ->whereIn('status', ['diterima', 'ditolak', 'dibatalkan'])
                ->orderByDesc('id')
                ->get();

            $jadwalMendatang = EventAssignment::with(['order.customer', 'order.package'])
                ->where('user_id', auth()->id())
                ->where('role', $peran)
                ->where('status', 'diterima')
                ->whereHas('order', fn ($q) => $q->where('status', 'approved')->whereDate('event_date', '>=', now('Asia/Jakarta')->toDateString()))
                ->whereDate('event_date', '>=', now('Asia/Jakarta')->toDateString())
                ->orderByDesc('order_id')
                ->get();

            $totalHonorDiterima = $tugasSaya->sum(fn ($t) => (float) ($t->honorarium?->amount ?? 0));
            $jumlahHadir = $tugasSaya->whereNotNull('attended_at')->count();
            $jumlahBelumPresensi = $tugasSaya->where('status', 'diterima')->whereNull('attended_at')->count();

            $namaPeran = match ($peran) {
                'penari' => 'Penari',
                'pemusik' => 'Pemusik',
                'helper' => 'Helper',
            };

            // Ringkasan peminjaman barang (hanya dipakai untuk Helper)
            $peminjamanRingkas = null;
            if ($peran === 'helper') {
                $statusPeminjaman = Peminjaman::where('user_id', auth()->id())
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status');

                $peminjamanRingkas = [
                    'menunggu'  => (int) ($statusPeminjaman['menunggu'] ?? 0),
                    'disetujui' => (int) ($statusPeminjaman['disetujui'] ?? 0),
                    'dipinjam'  => (int) ($statusPeminjaman['diserahkan'] ?? 0),
                ];
            }

            return view('dashboard.anggota', compact(
                'tawaran',
                'tugasSaya',
                'namaPeran',
                'jadwalMendatang',
                'totalHonorDiterima',
                'jumlahHadir',
                'jumlahBelumPresensi',
                'peminjamanRingkas'
            ));
}
    }

    /**
     * Alasan acara tidak lagi dapat diubah, atau null jika masih bisa.
     * Terkunci jika acara sudah selesai, dibatalkan, atau tanggalnya sudah lewat.
     * Untuk presensi, tanggal lewat masih diizinkan sampai acara diselesaikan.
     */
    private function alasanTerkunci(Order $order, bool $izinkanSetelahLewat = false): ?string
    {
        if ($order->status === 'completed') {
            return 'Acara ini sudah selesai, jadi datanya tidak dapat diubah lagi.';
        }

        if ($order->status === 'cancelled') {
            return 'Pesanan ini sudah dibatalkan, jadi datanya tidak dapat diubah.';
        }

        if (!$izinkanSetelahLewat
            && $order->event_date
            && $order->event_date->toDateString() < now('Asia/Jakarta')->toDateString()) {
            return 'Tanggal acara sudah lewat, jadi pembagian tim tidak dapat diubah lagi.';
        }

        return null;
    }

    public function ownerPesanan()
    {
        $pesanan = Order::with([
            'customer:id,name,phone',
            'package:id,name',
            'addons',
            'payments' => fn ($q) => $q->orderByDesc('id'),
        ])->orderByDesc('id')->paginate(15);

        return view('dashboard.owner-pesanan', compact('pesanan'));
    }



public function ownerDetail(Order $order)
{
    $order->load([
        'customer',
        'package',
        'addons',
        'payments' => fn ($q) => $q->orderByDesc('id'),
        'assignments.user',
        'rentals.inventoryItem',
        'rentals.returns.returnedBy',
    ]);

    $korlapTersedia = $order->event_date
        ? $this->assignments->availableStaff(
            'korlap',
            $order->event_date->toDateString()
        )
        : collect();

    return view('dashboard.owner-detail', [
        'order' => $order,
        'dibayar' => (float) $order->payments
            ->where('status', 'verified')
            ->sum('amount'),
        'sisa' => $this->orders->remaining($order),
        'korlapTersedia' => $korlapTersedia,
    ]);
}


    public function setujuiDp(Request $request, Order $order)
    {
        $this->terjemahkan(fn () => $this->orders->approveDp($order, $request->user()));
        return back()->with('status', 'DP berhasil diverifikasi. Pesanan sekarang disetujui.');
    }

    public function tolakDp(Request $request, Order $order)
    {
        $d = $request->validate(['reason' => 'required|string|max:500']);
        $this->terjemahkan(fn () => $this->orders->rejectDp($order, $request->user(), $d['reason']));
        return back()->with('status', 'Bukti DP ditolak.');
    }

    public function tolakPesanan(Request $request, Order $order)
    {
        $d = $request->validate([
            'reason' => 'required|string|min:5|max:500',
        ]);

        $this->terjemahkan(fn () =>
            $this->orders->cancel($order, $request->user(), $d['reason'])
        );

        return back()->with('status', 'Pesanan berhasil dibatalkan.');
    }

    public function verifikasiPelunasan(Request $request, Payment $payment)
    {
        $this->terjemahkan(fn () => $this->orders->verifyPelunasan($payment, $request->user()));
        return back()->with('status', 'Pelunasan berhasil diverifikasi.');
    }

    public function tolakPelunasan(Request $request, Payment $payment)
    {
        $d = $request->validate(['reason' => 'required|string|max:500']);
        $this->terjemahkan(fn () => $this->orders->rejectPelunasan($payment, $request->user(), $d['reason']));
        return back()->with('status', 'Bukti pelunasan ditolak.');
    }

    public function tugaskanKorlap(Request $request, Order $order)
    {
        if ($pesan = $this->alasanTerkunci($order)) {
            return back()->withErrors(['acara' => $pesan]);
        }

        $d = $request->validate(['korlap_id' => 'required|integer|exists:users,id']);
        $this->terjemahkan(fn () => $this->assignments->assignKorlap($order, $request->user(), (int) $d['korlap_id']));
        return back()->with('status', 'Korlap berhasil ditugaskan.');
    }

    public function detailKorlap(Order $order)
{
    abort_unless(
        $order->assignments()
            ->where('user_id', auth()->id())
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->exists(),
        404
    );

    $order->load([
        'customer',
        'package',
        'addons',
        'assignments.user',
    ]);

    $kebutuhan = $this->orders->staffingSummary($order);

    $staf = collect(['penari', 'pemusik', 'helper'])
        ->mapWithKeys(fn ($role) => [
            $role => $this->assignments->availableStaff(
                $role,
                $order->event_date->toDateString()
            ),
        ]);

    // Sisa tagihan yang belum diverifikasi sebagai pembayaran.
    $sisaPelunasan = $this->orders->remaining($order);

    // Cek apakah ada pelunasan yang masih menunggu verifikasi Owner.
    $pelunasanMenunggu = Payment::where('order_id', $order->id)
        ->where('type', 'pelunasan')
        ->where('status', 'pending')
        ->exists();

    $hariAcara = $order->event_date
        && $order->event_date->toDateString() === now('Asia/Jakarta')->toDateString();

    return view('dashboard.korlap-detail', compact(
        'order',
        'kebutuhan',
        'staf',
        'sisaPelunasan',
        'pelunasanMenunggu',
        'hariAcara'
    ));
}

    public function tugaskanTim(Request $request, Order $order)
    {
        abort_unless($order->assignments()->where('user_id', $request->user()->id)->where('role', 'korlap')->where('status', 'diterima')->exists(), 404);
        if ($pesan = $this->alasanTerkunci($order)) {
            return back()->withErrors(['acara' => $pesan]);
        }

        $d = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'role' => 'required|in:penari,pemusik,helper',
            'instrument' => 'nullable|string|max:100',
        ]);
        $this->terjemahkan(fn () => $this->assignments->offer($order, $request->user(), (int) $d['user_id'], $d['role'], $d['instrument'] ?? null));
        return back()->with('status', 'Tawaran tugas berhasil dikirim kepada anggota tim.');
    }

    public function batalTugas(Request $request, EventAssignment $assignment)
    {
        $order = Order::findOrFail($assignment->order_id);
        abort_unless($order->assignments()->where('user_id', $request->user()->id)->where('role', 'korlap')->where('status', 'diterima')->exists(), 404);
        if ($pesan = $this->alasanTerkunci($order)) {
            return back()->withErrors(['acara' => $pesan]);
        }

        $this->terjemahkan(fn () => $this->assignments->cancel($assignment, $request->user()));
        return back()->with('status', 'Tawaran tugas dibatalkan.');
    }

    public function responsTugas(Request $request, EventAssignment $assignment)
    {
        $data = $request->validate([
            'action' => 'required|in:accept,reject',
        ]);

        $orderTugas = Order::find($assignment->order_id);

        if ($orderTugas && $pesan = $this->alasanTerkunci($orderTugas)) {
            return back()->withErrors(['acara' => $pesan]);
        }

        $this->terjemahkan(fn () =>
            $this->assignments->respond(
                $assignment,
                $request->user(),
                $data['action']
            )
        );

        $pesan = $data['action'] === 'accept'
            ? 'Tawaran tugas berhasil diterima.'
            : 'Tawaran tugas berhasil ditolak.';

        return back()->with('status', $pesan);
    }
public function catatPelunasanTunai(Request $request, Order $order)
{
    abort_unless(
        $order->assignments()
            ->where('user_id', $request->user()->id)
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->exists(),
        404
    );

    $data = $request->validate([
        'amount' => 'nullable|numeric|min:1',
    ]);

    $this->terjemahkan(fn () =>
        $this->orders->recordCashPelunasan(
            $order,
            $request->user(),
            isset($data['amount']) ? (float) $data['amount'] : null
        )
    );

    return back()->with(
        'status',
        'Pelunasan tunai berhasil dicatat dan menunggu verifikasi Owner.'
    );
}

public function simpanLaporanAcara(Request $request, Order $order)
{
    abort_unless(
        $order->assignments()
            ->where('user_id', $request->user()->id)
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->exists(),
        404
    );

    $data = $request->validate([
        'field_report' => 'required|string|min:20|max:10000',
    ]);

    $this->terjemahkan(fn () =>
        $this->orders->complete(
            $order,
            $request->user(),
            $data['field_report']
        )
    );

    return back()->with(
        'status',
        'Laporan acara berhasil disimpan dan status acara telah diselesaikan.'
    );
}


    public function simpanPresensi(Request $request, Order $order)
    {
        // Pastikan yang mengakses adalah Korlap acara ini
        abort_unless(
            $order->assignments()
                ->where('user_id', $request->user()->id)
                ->where('role', 'korlap')
                ->where('status', 'diterima')
                ->exists(),
            404
        );

        if ($pesan = $this->alasanTerkunci($order, true)) {
            return back()->withErrors(['acara' => $pesan]);
        }

        $data = $request->validate([
            'assignment_ids' => 'required|array|min:1',
            'assignment_ids.*' => 'required|integer|distinct',
        ]);

        $jumlah = $this->terjemahkan(fn () =>
            $this->assignments->markAttendance(
                $order,
                $request->user(),
                $data['assignment_ids']
            )
        );

        return back()->with(
            'status',
            "{$jumlah} anggota berhasil dicatat kehadirannya."
        );
    }
}
