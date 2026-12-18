<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Honorarium;
use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /* Pembagian margin (sama seperti rekap manual mitra) */
    private const PERSEN_SANGGAR  = 60;
    private const PERSEN_INDIVIDU = 40;
    private const PENERIMA_INDIVIDU = ['Aie', 'Zaki'];

    private const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    private const URUTAN_PERAN = ['korlap', 'penari', 'pemusik', 'helper'];

    /* =========================================================
       HALAMAN LAPORAN
    ========================================================= */

    public function index()
{
    $totalPesanan = Order::count();

    // Hanya pembayaran verified dari pesanan yang tidak dibatalkan.
    $pembayaranTerverifikasi = Payment::where('status', 'verified')
        ->whereHas('order', function ($query) {
            $query->where('status', '<>', 'cancelled');
        });

    // Pendapatan acara: DP dan pelunasan acara.
    $totalPendapatanAcara = (clone $pembayaranTerverifikasi)
        ->whereIn('type', ['dp', 'pelunasan'])
        ->sum('amount');

    // Pendapatan rental: DP dan pelunasan rental.
    $totalPendapatanRental = (clone $pembayaranTerverifikasi)
        ->whereIn('type', ['rental_dp', 'rental_pelunasan'])
        ->sum('amount');

    $totalPemasukan = $totalPendapatanAcara + $totalPendapatanRental;

    $totalHonorarium = Honorarium::sum('amount');

    $saldoBersih = $totalPemasukan - $totalHonorarium;

    $pemasukanPerJenis = (clone $pembayaranTerverifikasi)
        ->selectRaw('type, SUM(amount) as total, COUNT(*) as jumlah')
        ->groupBy('type')
        ->orderBy('type')
        ->get();

    $statusPembayaran = Payment::selectRaw('status, COUNT(*) as jumlah')
        ->groupBy('status')
        ->orderBy('status')
        ->get();

    $pembayaranTerbaru = Payment::with([
        'order.customer',
        'order.package',
    ])
        ->orderByDesc('created_at')
        ->limit(20)
        ->get();

    $honorariumTerbaru = Honorarium::with([
        'assignment.user',
        'assignment.order.customer',
        'assignment.order.package',
    ])
        ->orderByDesc('paid_at')
        ->limit(20)
        ->get();

    $daftarBulan = $this->daftarBulan(12);
    $bulanIni = now()->format('Y-m');

    return view('dashboard.laporan', compact(
        'totalPesanan',
        'totalPendapatanAcara',
        'totalPendapatanRental',
        'totalPemasukan',
        'totalHonorarium',
        'saldoBersih',
        'pemasukanPerJenis',
        'statusPembayaran',
        'pembayaranTerbaru',
        'honorariumTerbaru',
        'daftarBulan',
        'bulanIni'
    ));
}

    /* =========================================================
       EXPORT PDF: REKAP JOB PER PESANAN
    ========================================================= */

    public function exportPesanan(Order $order)
    {
        $order->load(['customer', 'package', 'addons', 'payments']);

        $honorarium = Honorarium::with('assignment.user')
            ->whereHas('assignment', fn ($q) => $q->where('order_id', $order->id))
            ->get();

        // Kelompokkan per peran (korlap, penari, pemusik, helper)
        $honorPerPeran = $honorarium
            ->groupBy(fn ($h) => $h->assignment->role ?? 'lainnya')
            ->sortBy(function ($grup, $peran) {
                $urutan = array_search($peran, self::URUTAN_PERAN, true);
                return $urutan === false ? 99 : $urutan;
            });

        $totalPemasukan = (float) $order->payments
            ->where('status', 'verified')
            ->sum('amount');

        $totalHonorarium = (float) $honorarium->sum('amount');

        $margin = $this->hitungMargin($totalPemasukan, $totalHonorarium);

        $pdf = Pdf::loadView('dashboard.pdf.rekap-pesanan', [
            'order'           => $order,
            'namaPemesan'     => $this->namaPemesan($order),
            'logo'            => $this->logoDataUri(),
            'tanggalCetak'    => now()->format('d/m/Y H:i'),
            'honorPerPeran'   => $honorPerPeran,
            'totalPemasukan'  => $totalPemasukan,
            'totalHonorarium' => $totalHonorarium,
            'margin'          => $margin,
            'persenSanggar'   => self::PERSEN_SANGGAR,
            'persenIndividu'  => self::PERSEN_INDIVIDU,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Rekap-Job-' . $order->code . '.pdf');
    }

    /* =========================================================
       EXPORT PDF: LAPORAN ACARA UNTUK KORLAP
    ========================================================= */

    public function exportPesananKorlap(Order $order)
    {
        // Korlap hanya boleh membuka laporan acara yang ditugaskan kepadanya
        abort_unless(
            $order->assignments()
                ->where('user_id', auth()->id())
                ->where('role', 'korlap')
                ->where('status', 'diterima')
                ->exists(),
            404
        );

        $order->load(['customer', 'package', 'addons']);

        $tim = $order->assignments()
            ->with(['user', 'honorarium'])
            ->where('status', 'diterima')
            ->get();

        // Kelompokkan per peran (korlap, penari, pemusik, helper)
        $timPerPeran = $tim
            ->groupBy(fn ($a) => $a->role ?? 'lainnya')
            ->sortBy(function ($grup, $peran) {
                $urutan = array_search($peran, self::URUTAN_PERAN, true);
                return $urutan === false ? 99 : $urutan;
            });

        $subtotalPerPeran = $timPerPeran->map(
            fn ($grup) => (float) $grup->sum(fn ($a) => (float) ($a->honorarium?->amount ?? 0))
        );

        $pdf = Pdf::loadView('dashboard.pdf.rekap-korlap', [
            'order'            => $order,
            'namaPemesan'      => $this->namaPemesan($order),
            'namaKorlap'       => auth()->user()->name,
            'logo'             => $this->logoDataUri(),
            'tanggalCetak'     => now('Asia/Jakarta')->format('d/m/Y H:i'),
            'timPerPeran'      => $timPerPeran,
            'subtotalPerPeran' => $subtotalPerPeran,
            'totalHonorarium'  => (float) $subtotalPerPeran->sum(),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan-Acara-' . $order->code . '.pdf');
    }

    /* =========================================================
       EXPORT PDF: LAPORAN BULANAN
    ========================================================= */

    public function exportBulanan(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $bulan = $request->input('bulan', now()->format('Y-m'));
        $awal  = Carbon::createFromFormat('!Y-m', $bulan)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        // Pesanan masuk bulan ini berdasarkan tanggal acara.
        // Pesanan tanpa tanggal acara (rental mandiri) memakai tanggal dibuat.
        $orders = Order::with(['customer', 'package', 'payments'])
            ->where(function ($q) use ($awal, $akhir) {
                $q->whereBetween('event_date', [$awal->toDateString(), $akhir->toDateString()])
                  ->orWhere(function ($q2) use ($awal, $akhir) {
                      $q2->whereNull('event_date')
                         ->whereBetween('created_at', [$awal, $akhir]);
                  });
            })
            ->orderByRaw('COALESCE(event_date, created_at)')
            ->get();

        $ids = $orders->pluck('id');

        $honorPerOrder = $ids->isEmpty()
            ? collect()
            : Honorarium::with('assignment')
                ->whereHas('assignment', fn ($q) => $q->whereIn('order_id', $ids))
                ->get()
                ->groupBy(fn ($h) => $h->assignment->order_id)
                ->map(fn ($grup) => (float) $grup->sum('amount'));

        $baris = $orders->map(function ($o) use ($honorPerOrder) {
            $pemasukan = (float) $o->payments->where('status', 'verified')->sum('amount');
            $honor     = (float) ($honorPerOrder[$o->id] ?? 0);

            return (object) [
                'tanggal'    => $o->event_date ?? $o->created_at,
                'kode'       => $o->code,
                'pemesan'    => $this->namaPemesan($o),
                'jenis'      => $o->package_id ? ($o->package->name ?? 'Acara') : 'Rental',
                'status'     => $o->status,
                'pemasukan'  => $pemasukan,
                'honorarium' => $honor,
                'margin'     => $pemasukan - $honor,
            ];
        });

        $totalPemasukan  = (float) $baris->sum('pemasukan');
        $totalHonorarium = (float) $baris->sum('honorarium');

        $pemasukanPerJenis = $orders
            ->flatMap(fn ($o) => $o->payments)
            ->where('status', 'verified')
            ->groupBy('type')
            ->map(fn ($grup) => (object) [
                'total'  => (float) $grup->sum('amount'),
                'jumlah' => $grup->count(),
            ]);

        $pdf = Pdf::loadView('dashboard.pdf.laporan-bulanan', [
            'periode'           => $this->namaBulan($awal),
            'logo'              => $this->logoDataUri(),
            'tanggalCetak'      => now()->format('d/m/Y H:i'),
            'baris'             => $baris,
            'totalPesanan'      => $baris->count(),
            'totalPemasukan'    => $totalPemasukan,
            'totalHonorarium'   => $totalHonorarium,
            'pemasukanPerJenis' => $pemasukanPerJenis,
            'margin'            => $this->hitungMargin($totalPemasukan, $totalHonorarium),
            'persenSanggar'     => self::PERSEN_SANGGAR,
            'persenIndividu'    => self::PERSEN_INDIVIDU,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Bulanan-' . $bulan . '.pdf');
    }

    /* =========================================================
       HELPER
    ========================================================= */

    /**
     * Margin kotor = pendapatan terverifikasi - honorarium.
     * Bagian sanggar 60%, bagian individu 40% dibagi rata ke Aie dan Zaki.
     * Jika margin <= 0, semua bagian bernilai 0.
     */
    private function hitungMargin(float $pendapatan, float $biaya): array
    {
        $margin = $pendapatan - $biaya;
        $dasar  = max($margin, 0);

        $jumlahPenerima = count(self::PENERIMA_INDIVIDU);
        $perOrang       = (int) round(($dasar * self::PERSEN_INDIVIDU / 100) / $jumlahPenerima);
        $totalIndividu  = $perOrang * $jumlahPenerima;
        $sanggar        = $dasar - $totalIndividu;

        $individu = [];
        foreach (self::PENERIMA_INDIVIDU as $nama) {
            $individu[$nama] = $perOrang;
        }

        return [
            'pendapatan'     => $pendapatan,
            'biaya'          => $biaya,
            'margin'         => $margin,
            'sanggar'        => $sanggar,
            'individu_total' => $totalIndividu,
            'individu'       => $individu,
        ];
    }

    private function namaPemesan(Order $order): string
    {
        return $order->contact_name ?: ($order->customer->name ?? '-');
    }

    private function namaBulan(Carbon $tanggal): string
    {
        return self::NAMA_BULAN[$tanggal->month] . ' ' . $tanggal->year;
    }

    private function daftarBulan(int $jumlah): array
    {
        $sekarang = now()->startOfMonth();
        $daftar   = [];

        for ($i = 0; $i < $jumlah; $i++) {
            $bulan = $sekarang->copy()->subMonthsNoOverflow($i);
            $daftar[$bulan->format('Y-m')] = $this->namaBulan($bulan);
        }

        return $daftar;
    }

    private function logoDataUri(): ?string
    {
        $path = public_path('images/logo.png');

        if (! is_file($path)) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode(file_get_contents($path));
    }
}