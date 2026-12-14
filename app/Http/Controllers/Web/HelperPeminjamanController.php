<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\EventAssignment;
use App\Models\Peminjaman;
use App\Models\TugasBarangHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HelperPeminjamanController extends Controller
{
    private function labelKategori(string $kategori): string
    {
        return $kategori === 'alat_musik' ? 'Alat Musik' : 'Kostum';
    }

    /**
     * Acara aktif yang tugas helper-nya sudah DITERIMA oleh helper yang login.
     * Hanya acara ini yang boleh dipakai sebagai dasar peminjaman.
     */
    private function acaraTersedia(): Collection
    {
        $hariIni = now('Asia/Jakarta')->toDateString();

        return EventAssignment::with('order.package')
            ->where('user_id', auth()->id())
            ->where('role', 'helper')
            ->where('status', 'diterima')
            ->whereHas('order', fn ($q) => $q
                ->where('status', 'approved')
                ->whereDate('event_date', '>=', $hariIni))
            ->get()
            ->map(fn ($tugas) => $tugas->order)
            ->filter()
            ->unique('id')
            ->sortBy('event_date')
            ->values();
    }

    public function index(Request $request)
    {
        $acara = $this->acaraTersedia();

        // Bagian helper ini pada tiap acara: [order_id => ['kostum', 'alat_musik']]
        $bagian = TugasBarangHelper::where('user_id', auth()->id())
            ->whereIn('order_id', $acara->pluck('id'))
            ->get()
            ->groupBy('order_id')
            ->map(fn ($baris) => $baris->pluck('kategori')->all());

        $barang = Barang::where('stok', '>', 0)
            ->orderBy('kategori')->orderBy('nama')
            ->get();

        $riwayat = Peminjaman::with(['barang', 'order'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('peminjaman.helper.index', compact('barang', 'acara', 'bagian', 'riwayat'));
    }

    /**
     * Helper mengajukan peminjaman untuk acara yang sudah ia terima,
     * hanya untuk kategori barang yang menjadi bagiannya (ditentukan Korlap).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'       => 'required|integer|exists:orders,id',
            'barang_id'      => 'required|integer|exists:barang,id',
            'jumlah'         => 'required|integer|min:1',
            'keperluan'      => 'nullable|string|max:255',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
        ]);

        // 1. Acara harus termasuk tugas helper yang sudah diterima dan masih aktif
        $order = $this->acaraTersedia()->firstWhere('id', (int) $data['order_id']);

        if (!$order) {
            return back()
                ->withErrors(['order_id' => 'Anda tidak memiliki tugas helper yang aktif untuk acara tersebut.'])
                ->withInput();
        }

        // 2. Tanggal pinjam tidak boleh melewati tanggal acara
        $tanggalAcara = $order->event_date?->toDateString();

        if ($tanggalAcara && $data['tanggal_pinjam'] > $tanggalAcara) {
            return back()
                ->withErrors(['tanggal_pinjam' => 'Tanggal pinjam tidak boleh setelah tanggal acara (' . $order->event_date->format('d-m-Y') . ').'])
                ->withInput();
        }

        $barang = Barang::findOrFail($data['barang_id']);

        // 3. Kategori barang harus menjadi bagian helper ini pada acara tersebut
        $bagian = TugasBarangHelper::where('order_id', $order->id)
            ->where('user_id', auth()->id())
            ->pluck('kategori')
            ->all();

        if (!in_array($barang->kategori, $bagian, true)) {
            $pesan = $bagian
                ? 'Bagian Anda untuk acara ini adalah '
                    . implode(' dan ', array_map(fn ($k) => $this->labelKategori($k), $bagian))
                    . '. ' . $barang->nama . ' termasuk ' . $this->labelKategori($barang->kategori)
                    . ' yang dipegang helper lain.'
                : 'Korlap belum menentukan bagian peminjaman Anda untuk acara ini.';

            return back()->withErrors(['barang_id' => $pesan])->withInput();
        }

        // 4. Barang yang sama untuk acara yang sama tidak boleh diajukan dobel
        $sudahAda = Peminjaman::where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->where('barang_id', $barang->id)
            ->whereIn('status', ['menunggu', 'disetujui', 'diserahkan'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors(['barang_id' => 'Barang ini sudah Anda ajukan untuk acara tersebut dan masih diproses atau belum dikembalikan.'])
                ->withInput();
        }

        // 5. Jumlah tidak boleh melebihi stok tersedia
        if ($data['jumlah'] > $barang->stok) {
            return back()
                ->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $barang->stok . ').'])
                ->withInput();
        }

        Peminjaman::create([
            'user_id'        => auth()->id(),
            'order_id'       => $order->id,
            'barang_id'      => $barang->id,
            'jumlah'         => $data['jumlah'],
            'keperluan'      => $data['keperluan'] ?? null,
            'tanggal_pinjam' => $data['tanggal_pinjam'],
            'status'         => 'menunggu',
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
     * Helper mencatat pengembalian (hanya sekali, hanya jika sudah diserahkan owner).
     *
     * Aturan:
     * - jumlah baik + rusak + hilang harus SAMA dengan jumlah yang dipinjam
     * - stok bertambah hanya sebesar jumlah yang BAIK
     * - jika ada yang rusak/hilang, catatan wajib diisi
     */
    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->user_id === auth()->id(), 403);

        $data = $request->validate([
            'jumlah_baik'     => 'required|integer|min:0',
            'jumlah_rusak'    => 'required|integer|min:0',
            'jumlah_hilang'   => 'required|integer|min:0',
            'catatan_kembali' => 'nullable|string|max:255',
        ]);

        $baik   = (int) $data['jumlah_baik'];
        $rusak  = (int) $data['jumlah_rusak'];
        $hilang = (int) $data['jumlah_hilang'];

        try {
            DB::transaction(function () use ($peminjaman, $data, $baik, $rusak, $hilang) {
                // Kunci baris: cegah pengembalian dicatat dua kali
                $pinjam = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

                if ($pinjam->status !== 'diserahkan') {
                    throw new \RuntimeException('Barang belum diserahkan owner atau pengembalian sudah dicatat.');
                }

                if (($baik + $rusak + $hilang) !== $pinjam->jumlah) {
                    throw new \RuntimeException(
                        'Total barang baik, rusak, dan hilang harus sama dengan jumlah yang dipinjam (' . $pinjam->jumlah . ').'
                    );
                }

                if (($rusak + $hilang) > 0 && blank($data['catatan_kembali'] ?? null)) {
                    throw new \RuntimeException('Catatan wajib diisi jika ada barang yang rusak atau hilang.');
                }

                // Hanya barang yang baik yang kembali ke stok
                if ($baik > 0) {
                    Barang::lockForUpdate()->findOrFail($pinjam->barang_id)->increment('stok', $baik);
                }

                $kondisi = match (true) {
                    $rusak === 0 && $hilang === 0 => 'baik',
                    $baik === 0 && $hilang === 0  => 'rusak',
                    $baik === 0 && $rusak === 0   => 'hilang',
                    default                       => 'sebagian',
                };

                $pinjam->status          = 'dikembalikan';
                $pinjam->kondisi_kembali = $kondisi;
                $pinjam->jumlah_baik     = $baik;
                $pinjam->jumlah_rusak    = $rusak;
                $pinjam->jumlah_hilang   = $hilang;
                $pinjam->catatan_kembali = $data['catatan_kembali'] ?? null;
                $pinjam->tanggal_kembali = now('Asia/Jakarta')->toDateString();
                $pinjam->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Pengembalian berhasil dicatat.');
    }
}
