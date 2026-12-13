@extends('peminjaman.layout')

@section('title', 'Data Barang')

@section('pm-content')
    <h1>Data Barang</h1>
    <p class="muted">Kelola kostum dan alat musik yang bisa dipinjam helper.</p>

    <div class="card">
        <h2>Tambah Barang</h2>
        <form method="POST" action="{{ route('owner.barang.store') }}">
            @csrf
            <div class="grid">
                <div>
                    <label for="nama">Nama barang</label>
                    <input type="text" name="nama" id="nama" maxlength="100" value="{{ old('nama') }}" required>
                </div>
                <div>
                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori" required>
                        <option value="kostum" @selected(old('kategori') === 'kostum')>Kostum / Baju</option>
                        <option value="alat_musik" @selected(old('kategori') === 'alat_musik')>Alat Musik</option>
                    </select>
                </div>
                <div>
                    <label for="stok">Stok</label>
                    <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', 1) }}" required>
                </div>
                <div>
                    <label for="deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi" maxlength="255" value="{{ old('deskripsi') }}">
                </div>
                <div>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Barang</h2>

        @if ($barang->isEmpty())
            <p class="empty">Belum ada barang. Tambahkan lewat form di atas atau jalankan BarangSeeder.</p>
        @else
            <div class="scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Sedang dipinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barang as $b)
                            <tr>
                                <td>
                                    <strong>{{ $b->nama }}</strong>
                                    @if ($b->deskripsi)
                                        <div class="small">{{ $b->deskripsi }}</div>
                                    @endif
                                </td>
                                <td>{{ $b->label_kategori }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>{{ $b->sedang_dipinjam }}</td>
                                <td>
                                    <details>
                                        <summary class="btn btn-sm btn-light" style="display:inline-block;cursor:pointer">Ubah</summary>
                                        <form method="POST" action="{{ route('owner.barang.update', $b) }}" class="inline" style="margin-top:8px">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nama" value="{{ $b->nama }}" maxlength="100" required>
                                            <select name="kategori" required>
                                                <option value="kostum" @selected($b->kategori === 'kostum')>Kostum / Baju</option>
                                                <option value="alat_musik" @selected($b->kategori === 'alat_musik')>Alat Musik</option>
                                            </select>
                                            <input type="number" name="stok" min="0" value="{{ $b->stok }}" required>
                                            <input type="text" name="deskripsi" value="{{ $b->deskripsi }}" maxlength="255" placeholder="Deskripsi">
                                            <button type="submit" class="btn btn-sm">Simpan Perubahan</button>
                                        </form>
                                    </details>

                                    <form method="POST" action="{{ route('owner.barang.destroy', $b) }}" style="margin-top:6px" onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
