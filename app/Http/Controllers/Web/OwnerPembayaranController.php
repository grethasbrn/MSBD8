<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class OwnerPembayaranController extends Controller
{
    private const RENTAL = ['rental_dp', 'rental_pelunasan'];

    public function index(Request $request)
    {
        $jenis = in_array($request->query('jenis'), ['pesanan', 'rental'], true)
            ? $request->query('jenis')
            : 'semua';

        $filter = fn ($q) => $q
            ->when($jenis === 'rental', fn ($q) => $q->whereIn('type', self::RENTAL))
            ->when($jenis === 'pesanan', fn ($q) => $q->whereNotIn('type', self::RENTAL));

        $pending = $filter(Payment::query())
            ->where('status', 'pending')
            ->with('order.customer', 'order.package')
            ->orderBy('id')
            ->get();

        $riwayat = $filter(Payment::query())
            ->whereIn('status', ['verified', 'rejected'])
            ->with('order.customer', 'order.package')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $jumlah = [
            'semua'   => Payment::where('status', 'pending')->count(),
            'pesanan' => Payment::where('status', 'pending')->whereNotIn('type', self::RENTAL)->count(),
            'rental'  => Payment::where('status', 'pending')->whereIn('type', self::RENTAL)->count(),
        ];

        return view('dashboard.owner-pembayaran', [
            'pending'      => $pending,
            'riwayat'      => $riwayat,
            'jenis'        => $jenis,
            'jumlah'       => $jumlah,
            'totalPending' => $pending->sum('amount'),
        ]);
    }
}