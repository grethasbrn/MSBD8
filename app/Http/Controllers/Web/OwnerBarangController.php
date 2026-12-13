<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class OwnerBarangController extends Controller
{
    public function index()
    {
        $barang = Barang::withCount([
                'peminjaman as sedang_dipinjam' => fn ($q) => $q->where('status', 'diserahkan'),
            ])
            ->orderBy('kategori')->orderBy('nama')
            ->get();

        return view('peminjaman.owner.barang', compact('barang'));
    }

    public function store(Request $request)
    {
        Barang::create($this->validated($request));

        return back()->with('status', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang)
    {
        $barang->update($this->validated($request));

        return back()->with('status', 'Barang "' . $barang->nama . '" diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->peminjaman()->exists()) {
            return back()->withErrors([
                'barang' => 'Barang "' . $barang->nama . '" sudah punya riwayat peminjaman, jadi tidak bisa dihapus.',
            ]);
        }

        $barang->delete();

        return back()->with('status', 'Barang dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|in:' . implode(',', Barang::KATEGORI),
            'deskripsi' => 'nullable|string|max:255',
            'stok'      => 'required|integer|min:0',
        ]);
    }
}
