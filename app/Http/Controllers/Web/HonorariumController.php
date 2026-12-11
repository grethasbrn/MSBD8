<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Concerns\MenerjemahkanGalat;
use App\Models\EventAssignment;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;

class HonorariumController extends Controller
{
    use MenerjemahkanGalat;

    public function __construct(private OrderService $orders) {}

    public function index(Order $order)
    {
        $assignments = EventAssignment::with(['user', 'honorarium.paidBy'])
            ->where('order_id', $order->id)
            ->where('status', 'diterima')
            ->orderBy('role')
            ->get();

        return view('dashboard.honorarium', compact('order', 'assignments'));
    }

    /**
     * Pencairan honor memakai jalur yang SAMA dengan API (OrderService::disburseHonor →
     * fn_cairkan_honor) sehingga aturan wajib berlaku di web: acara Completed, pesanan LUNAS,
     * ada presensi, belum pernah dicairkan, dan penerima mendapat notifikasi.
     */
    public function cairkan(Order $order): RedirectResponse
    {
        $ringkasan = $this->terjemahkan(fn () => $this->orders->disburseHonor($order, auth()->user()));

        return back()->with(
            'success',
            "Honorarium berhasil dicairkan untuk {$ringkasan->jumlah_penerima} anggota."
        );
    }
}
