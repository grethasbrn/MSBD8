@extends('peminjaman.layout')

@section('title', 'Peminjaman Barang')

@section('pm-content')
    <h1>Peminjaman Barang</h1>
    <p class="muted">Ajukan peminjaman kostum atau alat musik sesuai tugas dari Korlap, lalu catat pengembaliannya.</p>

    {{-- ================= FORM PENGAJUAN ================= --}}
    <div class="card">
        <h2>Ajukan Peminjaman</h2>

        <div class="tabs">
            <a href="{{ route('helper.peminjaman.index') }}" class="{{ !$kategori ? 'on' : '' }}">Semua</a>
            <a href="{{ route('helper.peminjaman.index', ['kategori' => 'kostum']) }}" class="{{ $kategori === 'kostum' ? 'on' : '' }}">Kostum / Baju</a>
            <a href="{{ route('helper.peminjaman.index', ['kategori' => 'alat_musik']) }}" class="{{ $kategori === 'alat_musik' ? 'on' : '' }}">Alat Musik</a>
        </div>

        @if ($barang->isEmpty())
            <p class="empty">Belum ada barang yang tersedia untuk kategori ini.</p>
        @else
            <form method="POST" action="{{ route('helper.peminjaman.store') }}">
                @csrf
                <div class="grid">
                    <div>
                        <label for="barang_id">Barang</label>
                        <select name="barang_id" id="barang_id" required>
                            <option value="">Pilih barang</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->id }}" @selected(old('barang_id') == $b->id)>
                                    {{ $b->nama }} ({{ $b->label_kategori }}) - stok {{ $b->stok }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="jumlah">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                    </div>
                    <div>
                        <label for="tanggal_pinjam">Tanggal pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" min="{{ now()->toDateString() }}" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required>
                    </div>
                    <div>
                        <label for="keperluan">Keperluan / acara</label>
                        <input type="text" name="keperluan" id="keperluan" maxlength="255" placeholder="Contoh: acara adat Sabtu" value="{{ old('keperluan') }}">
                    </div>
                    <div>
                        <button type="submit" class="btn">Kirim Pengajuan</button>
                    </div>
                </div>
            </form>
        @endif
    </div>

    {{-- ================= RIWAYAT ================= --}}
    <div class="card">
        <h2>Riwayat Peminjaman Saya</h2>
        <p class="muted">Setelah owner menyerahkan barang, catat pengembaliannya di sini.</p>

        @if ($riwayat->isEmpty())
            <p class="empty">Belum ada peminjaman.</p>
        @else
            <div class="scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tgl pinjam</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $p)
                            <tr>
                                <td>
                                    <strong>{{ $p->barang->nama ?? '-' }}</strong>
                                    @if ($p->keperluan)
                                        <div class="small">{{ $p->keperluan }}</div>
                                    @endif
                                </td>
                                <td>{{ $p->jumlah }}</td>
                                <td>{{ $p->tanggal_pinjam?->format('d/m/Y') }}</td>
                                <td><span class="badge b-{{ $p->status }}">{{ $p->label_status }}</span></td>
                                <td>
                                    @if ($p->catatan_owner)
                                        <div class="small">Owner: {{ $p->catatan_owner }}</div>
                                    @endif
                                    @if ($p->status === 'dikembalikan')
                                        <div class="small">
                                            Kembali {{ $p->tanggal_kembali?->format('d/m/Y') }},
                                            kondisi <strong class="k-{{ $p->kondisi_kembali }}">{{ $p->kondisi_kembali }}</strong>
                                        </div>
                                        @if ($p->catatan_kembali)
                                            <div class="small">Catatan: {{ $p->catatan_kembali }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if ($p->status === 'menunggu')
                                        <form method="POST" action="{{ route('helper.peminjaman.cancel', $p) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Batalkan</button>
                                        </form>
                                    @elseif ($p->status === 'diserahkan')
                                        <form method="POST" action="{{ route('helper.peminjaman.kembalikan', $p) }}" class="inline" onsubmit="return confirm('Catat barang ini sudah dikembalikan?')">
                                            @csrf
                                            @method('PATCH')
                                            <select name="kondisi_kembali" required>
                                                <option value="baik">Kondisi baik</option>
                                                <option value="rusak">Rusak</option>
                                                <option value="hilang">Hilang</option>
                                            </select>
                                            <input type="text" name="catatan_kembali" maxlength="255" placeholder="Catatan (opsional)">
                                            <button type="submit" class="btn btn-sm">Catat Pengembalian</button>
                                        </form>
                                    @else
                                        <span class="small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
