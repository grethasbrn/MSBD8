<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $daftar = Peminjaman::with(['barang', 'user', 'order'])
            ->when(in_array($status, Peminjaman::STATUS, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $jumlahPerStatus = Peminjaman::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        return view('peminjaman.owner.index', compact('daftar', 'jumlahPerStatus', 'status'));
    }

    /**
     * Owner: setujui, tolak, atau tandai barang sudah diserahkan.
     * Pengembalian dicatat oleh HELPER, bukan owner.
     */
    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status'        => 'required|in:disetujui,ditolak,diserahkan',
            // Alasan wajib kalau pengajuan ditolak
            'catatan_owner' => 'required_if:status,ditolak|nullable|string|max:255',
        ], [
            'catatan_owner.required_if' => 'Isi catatan alasan penolakan terlebih dahulu.',
        ]);

        $alur = [
            'menunggu'  => ['disetujui', 'ditolak', 'diserahkan'],
            'disetujui' => ['diserahkan', 'ditolak'],
        ];

        $baru = $request->status;

        try {
            DB::transaction(function () use ($peminjaman, $baru, $request, $alur) {
                // Kunci baris agar klik ganda tidak mengurangi stok dua kali
                $pinjam = Peminjaman::lockForUpdate()->with('order')->findOrFail($peminjaman->id);

                if (!in_array($baru, $alur[$pinjam->status] ?? [], true)) {
                    throw new \RuntimeException('Perubahan status tidak valid.');
                }

                // Pesanan yang dibatalkan/selesai tidak boleh lagi dipinjami barang
                if (in_array($baru, ['disetujui', 'diserahkan'], true)
                    && $pinjam->order
                    && $pinjam->order->status !== 'approved') {
                    throw new \RuntimeException(
                        'Pesanan ' . $pinjam->order->code . ' sudah tidak aktif, jadi barang tidak bisa disetujui atau diserahkan.'
                    );
                }

                $barang = Barang::lockForUpdate()->findOrFail($pinjam->barang_id);

                if (in_array($baru, ['disetujui', 'diserahkan'], true) && $pinjam->jumlah > $barang->stok) {
                    throw new \RuntimeException(
                        'Stok ' . $barang->nama . ' tidak cukup (tersisa ' . $barang->stok . ').'
                    );
                }

                // Stok berkurang hanya saat barang benar-benar diserahkan
                if ($baru === 'diserahkan') {
                    $barang->decrement('stok', $pinjam->jumlah);
                    $pinjam->tanggal_serah = now('Asia/Jakarta')->toDateString();
                }

                $pinjam->status = $baru;
                if ($request->filled('catatan_owner')) {
                    $pinjam->catatan_owner = $request->catatan_owner;
                }
                $pinjam->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('status', 'Status peminjaman diperbarui menjadi "' . $baru . '".');
    }
}
