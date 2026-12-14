<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Order;
use App\Models\Peminjaman;
use App\Models\TugasBarangHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KorlapTugasBarangController extends Controller
{
    /**
     * Korlap menentukan helper yang memegang tiap kategori barang untuk acara ini.
     * Satu kategori dipegang satu helper. Helper boleh memegang dua kategori sekaligus.
     */
    public function simpan(Request $request, Order $order)
    {
        // Hanya Korlap aktif acara ini
        abort_unless(
            $order->assignments()
                ->where('user_id', $request->user()->id)
                ->where('role', 'korlap')
                ->where('status', 'diterima')
                ->exists(),
            404
        );

        if ($order->status !== 'approved') {
            return back()->withErrors([
                'tugas_barang' => 'Pembagian hanya dapat diubah selama acara masih aktif.',
            ]);
        }

        if ($order->event_date && $order->event_date->toDateString() < now('Asia/Jakarta')->toDateString()) {
            return back()->withErrors([
                'tugas_barang' => 'Tanggal acara sudah lewat, jadi pembagian peminjaman tidak dapat diubah lagi.',
            ]);
        }

        $data = $request->validate([
            'kostum'     => 'nullable|integer',
            'alat_musik' => 'nullable|integer',
        ]);

        // Helper yang sudah menerima tugas pada acara ini
        $helperIds = $order->assignments()
            ->where('role', 'helper')
            ->where('status', 'diterima')
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        try {
            DB::transaction(function () use ($order, $data, $helperIds) {
                foreach (Barang::KATEGORI as $kategori) {
                    $label = $kategori === 'alat_musik' ? 'Alat Musik' : 'Kostum';
                    $baru  = !empty($data[$kategori]) ? (int) $data[$kategori] : null;

                    if ($baru !== null && !in_array($baru, $helperIds, true)) {
                        throw new \RuntimeException(
                            'Helper untuk bagian ' . $label . ' belum menerima tugas pada acara ini.'
                        );
                    }

                    $lama   = TugasBarangHelper::where('order_id', $order->id)
                        ->where('kategori', $kategori)
                        ->lockForUpdate()
                        ->first();
                    $idLama = $lama?->user_id;

                    if ($idLama === $baru) {
                        continue;
                    }

                    // Bagian tidak boleh dipindah kalau helper lama masih punya peminjaman berjalan
                    if ($idLama !== null) {
                        $berjalan = Peminjaman::where('order_id', $order->id)
                            ->where('user_id', $idLama)
                            ->whereIn('status', ['menunggu', 'disetujui', 'diserahkan'])
                            ->whereHas('barang', fn ($q) => $q->where('kategori', $kategori))
                            ->exists();

                        if ($berjalan) {
                            throw new \RuntimeException(
                                'Bagian ' . $label . ' belum bisa diganti karena helper sebelumnya masih punya peminjaman yang belum selesai.'
                            );
                        }
                    }

                    if ($baru === null) {
                        $lama->delete();
                    } else {
                        TugasBarangHelper::updateOrCreate(
                            ['order_id' => $order->id, 'kategori' => $kategori],
                            ['user_id' => $baru]
                        );
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['tugas_barang' => $e->getMessage()]);
        }

        return back()->with('status', 'Pembagian peminjaman barang helper disimpan.');
    }
}
