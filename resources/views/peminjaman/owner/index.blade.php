@extends('peminjaman.layout')

@section('title', 'Peminjaman Barang')

@section('pm-content')
    <h1>Peminjaman Barang</h1>
    <p class="muted">Setujui atau tolak pengajuan helper, lalu tandai barang yang sudah diserahkan. Pengembalian dicatat oleh helper.</p>

    <div class="tabs">
        <a href="{{ route('owner.peminjaman.index') }}" class="{{ !$status ? 'on' : '' }}">Semua ({{ $jumlahPerStatus->sum() }})</a>
        @foreach (\App\Models\Peminjaman::STATUS as $s)
            <a href="{{ route('owner.peminjaman.index', ['status' => $s]) }}" class="{{ $status === $s ? 'on' : '' }}">
                {{ ucfirst($s) }} ({{ $jumlahPerStatus[$s] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="card">
        @if ($daftar->isEmpty())
            <p class="empty">Tidak ada data peminjaman.</p>
        @else
            <div class="scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Acara</th>
                            <th>Helper</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tgl pinjam</th>
                            <th>Status</th>
                            <th>Aksi / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $p)
                            <tr>
                                <td>
                                    @if ($p->order)
                                        <strong>{{ $p->order->code }}</strong>
                                        <div class="small">{{ $p->order->event_date?->format('d/m/Y') }}</div>
                                        @if ($p->order->event_location)
                                            <div class="small">{{ $p->order->event_location }}</div>
                                        @endif
                                    @else
                                        <span class="small">-</span>
                                    @endif
                                </td>
                                <td>{{ $p->user->name ?? '-' }}</td>
                                <td>
                                    <strong>{{ $p->barang->nama ?? '-' }}</strong>
                                    <div class="small">{{ $p->barang->label_kategori ?? '' }} &middot; stok sekarang {{ $p->barang->stok ?? 0 }}</div>
                                    @if ($p->keperluan)
                                        <div class="small">{{ $p->keperluan }}</div>
                                    @endif
                                </td>
                                <td>{{ $p->jumlah }}</td>
                                <td>{{ $p->tanggal_pinjam?->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge b-{{ $p->status }}">{{ $p->label_status }}</span>
                                    @if ($p->terlambat)
                                        <div style="margin-top:4px"><span class="badge b-terlambat">Acara sudah lewat</span></div>
                                    @endif
                                </td>
                                <td>
                                    @if (in_array($p->status, ['menunggu', 'disetujui'], true))
                                        <form method="POST" action="{{ route('owner.peminjaman.status', $p) }}" class="act">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_owner" maxlength="255" placeholder="Catatan (wajib jika ditolak)" value="{{ $p->catatan_owner }}">
                                            <div class="btns">
                                                @if ($p->status === 'menunggu')
                                                    <button type="submit" name="status" value="disetujui" class="btn btn-sm">Setujui</button>
                                                @endif
                                                <button type="submit" name="status" value="diserahkan" class="btn btn-sm btn-gold">Serahkan Barang</button>
                                                <button type="submit" name="status" value="ditolak" class="btn btn-sm btn-danger"
                                                        onclick="var c=this.form.catatan_owner; if(!c.value.trim()){ alert('Isi catatan alasan penolakan dulu.'); c.focus(); return false; } return confirm('Tolak pengajuan ini?')">Tolak</button>
                                            </div>
                                        </form>
                                    @elseif ($p->status === 'diserahkan')
                                        <div class="small">Diserahkan {{ $p->tanggal_serah?->format('d/m/Y') }}.</div>
                                        <div class="small">Menunggu helper mencatat pengembalian.</div>
                                    @elseif ($p->status === 'dikembalikan')
                                        <div class="small">
                                            Kembali {{ $p->tanggal_kembali?->format('d/m/Y') }}:
                                            <strong class="k-{{ $p->kondisi_kembali }}">{{ $p->ringkasan_kembali }}</strong>
                                        </div>
                                        @if ($p->catatan_kembali)
                                            <div class="small">Catatan helper: {{ $p->catatan_kembali }}</div>
                                        @endif
                                    @else
                                        @if ($p->catatan_owner)
                                            <div class="small">Alasan: {{ $p->catatan_owner }}</div>
                                        @else
                                            <span class="small">-</span>
                                        @endif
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
