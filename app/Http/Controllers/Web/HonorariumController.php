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

    /**
     * Daftar seluruh pesanan acara yang memiliki anggota diterima.
     * Honorarium dikelompokkan berdasarkan pesanan.
     */
    public function daftar()
    {
        // Ambil ID pesanan yang memiliki anggota dengan status diterima.
        $orderIds = EventAssignment::where('status', 'diterima')
            ->distinct()
            ->pluck('order_id');

        // Ambil pesanan berdasarkan ID tersebut.
        $orders = Order::whereIn('id', $orderIds)
            ->latest('id')
            ->get();

        // Ambil seluruh penugasan dan data honorarium.
        $assignments = EventAssignment::with([
                'user',
                'honorarium.paidBy'
            ])
            ->whereIn('order_id', $orders->pluck('id'))
            ->where('status', 'diterima')
            ->orderBy('role')
            ->get();

        // Kelompokkan penugasan berdasarkan pesanan.
        $groupedAssignments = $assignments->groupBy('order_id');

        // Tempelkan kelompok anggota ke masing-masing pesanan.
        $orders->each(function ($order) use ($groupedAssignments) {
            $order->honorAssignments = $groupedAssignments->get(
                $order->id,
                collect()
            );
        });

        return view('dashboard.honorarium-daftar', compact('orders'));
    }

    /**
     * Detail honorarium untuk satu pesanan.
     */
    public function index(Order $order)
    {
        $assignments = EventAssignment::with([
                'user',
                'honorarium.paidBy'
            ])
            ->where('order_id', $order->id)
            ->where('status', 'diterima')
            ->orderBy('role')
            ->get();

        return view('dashboard.honorarium', compact(
            'order',
            'assignments'
        ));
    }

    /**
     * Owner mempresensikan Korlap.
     */
    public function presensiKorlap(Order $order): RedirectResponse
    {
        $assignment = EventAssignment::with('user')
            ->where('order_id', $order->id)
            ->where('role', 'korlap')
            ->where('status', 'diterima')
            ->first();

        if (! $assignment) {
            return back()->withErrors([
                'Korlap untuk pesanan ini belum ditugaskan atau belum diterima.',
            ]);
        }

        if ($assignment->attended_at) {
            return back()->with(
                'success',
                "{$assignment->user->name} sudah dipresensi sebelumnya."
            );
        }

        $assignment->forceFill([
            'attended_at' => now()
        ])->save();

        return back()->with(
            'success',
            "{$assignment->user->name} (Korlap) berhasil dipresensi. Honorarium kini siap dicairkan."
        );
    }

    /**
     * Mencairkan honorarium melalui OrderService.
     */
    public function cairkan(Order $order): RedirectResponse
    {
        $ringkasan = $this->terjemahkan(
            fn () => $this->orders->disburseHonor(
                $order,
                auth()->user()
            )
        );

        return back()->with(
            'success',
            "Honorarium berhasil dicairkan untuk {$ringkasan->jumlah_penerima} anggota."
        );
    }
}
