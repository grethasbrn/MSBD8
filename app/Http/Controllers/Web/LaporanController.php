<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Honorarium;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPesanan = Order::count();

        $totalPemasukan = Payment::where('status', 'verified')
            ->sum('amount');

        $totalHonorarium = Honorarium::sum('amount');

        $saldoBersih = $totalPemasukan - $totalHonorarium;

        $pemasukanPerJenis = Payment::where('status', 'verified')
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

        return view('dashboard.laporan', compact(
            'totalPesanan',
            'totalPemasukan',
            'totalHonorarium',
            'saldoBersih',
            'pemasukanPerJenis',
            'statusPembayaran',
            'pembayaranTerbaru',
            'honorariumTerbaru'
        ));
    }
}
