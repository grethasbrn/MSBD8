<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HelperPeminjamanController extends Controller
{
    /**
     * Halaman helper: daftar barang tersedia, form pengajuan, dan riwayat.
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $barang = Barang::where('stok', '>', 0)
            ->when(in_array($kategori, Barang::KATEGORI, true), fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('kategori')->orderBy('nama')
            ->get();

        $riwayat = Peminjaman::with('barang')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('peminjaman.helper.index', compact('barang', 'riwayat', 'kategori'));
    }

    /**
     * Helper mengajukan peminjaman (status awal: menunggu).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id'      => 'required|exists:barang,id',
            'jumlah'         => 'required|integer|min:1',
            'keperluan'      => 'nullable|string|max:255',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
        ]);

        $barang = Barang::findOrFail($data['barang_id']);

        if ($data['jumlah'] > $barang->stok) {
            return back()
                ->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $barang->stok . ').'])
                ->withInput();
        }

        Peminjaman::create($data + [
            'user_id' => auth()->id(),
            'status'  => 'menunggu',
        ]);

        return back()->with('status', 'Pengajuan terkirim. Menunggu persetujuan owner.');
    }

    /**
     * Helper membatalkan pengajuan selama belum diproses owner.
     */
    public function cancel(Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->user_id === auth()->id(), 403);

        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Hanya pengajuan berstatus "menunggu" yang bisa dibatalkan.']);
        }

        $peminjaman->delete();

        return back()->with('status', 'Pengajuan dibatalkan.');
    }

    /**
     * Helper mencatat pengembalian barang (hanya jika sudah diserahkan owner).
     * - kondisi "baik"             : stok bertambah kembali
     * - kondisi "rusak" / "hilang" : stok tidak bertambah, owner membaca catatannya
     */
    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->user_id === auth()->id(), 403);

        $data = $request->validate([
            'kondisi_kembali' => 'required|in:baik,rusak,hilang',
            'catatan_kembali' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $data) {
                $pinjam = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

                if ($pinjam->status !== 'diserahkan') {
                    throw new \RuntimeException('Barang belum diserahkan owner atau sudah dikembalikan.');
                }

                if ($data['kondisi_kembali'] === 'baik') {
                    Barang::lockForUpdate()->findOrFail($pinjam->barang_id)
                        ->increment('stok', $pinjam->jumlah);
                }

                $pinjam->status          = 'dikembalikan';
                $pinjam->kondisi_kembali = $data['kondisi_kembali'];
                $pinjam->catatan_kembali = $data['catatan_kembali'] ?? null;
                $pinjam->tanggal_kembali = now()->toDateString();
                $pinjam->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('status', 'Pengembalian berhasil dicatat.');
    }
}
