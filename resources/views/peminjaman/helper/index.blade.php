@extends('peminjaman.layout')

@section('title', 'Peminjaman Barang')

@section('pm-content')
    <h1>Peminjaman Barang</h1>
    <p class="muted">Pinjam barang untuk acara yang sudah Anda terima, sesuai bagian yang ditentukan Korlap, lalu catat pengembaliannya setelah acara.</p>

    @php
        $labelKategori = ['kostum' => 'Kostum / Baju', 'alat_musik' => 'Alat Musik'];
        $punyaBagian   = $acara->contains(fn ($o) => !empty($bagian->get($o->id, [])));
    @endphp

    {{-- ================= FORM PENGAJUAN ================= --}}
    <div class="card">
        <h2>Ajukan Peminjaman</h2>

        @if ($acara->isEmpty())
            <p class="warn">
                Anda belum memiliki tugas helper yang aktif. Terima tawaran tugas dari Korlap di
                <a href="{{ route('dashboard.helper') }}#tawaran">dashboard</a>
                terlebih dahulu, lalu ajukan peminjaman untuk acara tersebut.
            </p>
        @elseif (!$punyaBagian)
            <p class="warn">
                Korlap belum menentukan bagian peminjaman barang Anda (kostum atau alat musik).
                Peminjaman dibuka setelah Korlap menentukan pembagian di halaman acaranya.
            </p>
        @else
            {{-- Ringkasan bagian helper pada tiap acara --}}
            <p class="muted">
                @foreach ($acara as $o)
                    @php $bagianAcara = $bagian->get($o->id, []); @endphp
                    <strong>{{ $o->code }}</strong>:
                    @if ($bagianAcara)
                        bagian Anda
                        @foreach ($bagianAcara as $k)
                            <span class="badge b-disetujui">{{ $labelKategori[$k] ?? $k }}</span>
                        @endforeach
                    @else
                        belum ada bagian untuk Anda
                    @endif
                    <br>
                @endforeach
            </p>

            @if ($barang->isEmpty())
                <p class="empty">Belum ada barang yang tersedia.</p>
            @else
                <form method="POST" action="{{ route('helper.peminjaman.store') }}">
                    @csrf
                    <div class="grid">
                        <div>
                            <label for="order_id">Untuk acara</label>
                            <select name="order_id" id="order_id" required>
                                <option value="">Pilih acara</option>
                                @foreach ($acara as $o)
                                    @php $bagianAcara = $bagian->get($o->id, []); @endphp
                                    <option value="{{ $o->id }}"
                                            data-kategori="{{ implode(',', $bagianAcara) }}"
                                            @disabled(empty($bagianAcara))
                                            @selected(old('order_id') == $o->id)>
                                        {{ $o->code }} - {{ $o->event_date?->format('d/m/Y') }}
                                        @if (empty($bagianAcara)) (menunggu pembagian dari Korlap) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="barang_id">Barang</label>
                            <select name="barang_id" id="barang_id" required>
                                <option value="">Pilih barang</option>
                                @foreach ($barang as $b)
                                    <option value="{{ $b->id }}"
                                            data-kategori="{{ $b->kategori }}"
                                            @selected(old('barang_id') == $b->id)>
                                        {{ $b->nama }} ({{ $b->label_kategori }}) - stok {{ $b->stok }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="hint">Yang tampil hanya barang sesuai bagian Anda pada acara yang dipilih.</p>
                        </div>
                        <div>
                            <label for="jumlah">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                        </div>
                        <div>
                            <label for="tanggal_pinjam">Tanggal pinjam</label>
                            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" min="{{ now('Asia/Jakarta')->toDateString() }}" value="{{ old('tanggal_pinjam', now('Asia/Jakarta')->toDateString()) }}" required>
                            <p class="hint">Tidak boleh melewati tanggal acara.</p>
                        </div>
                        <div>
                            <label for="keperluan">Keterangan (opsional)</label>
                            <input type="text" name="keperluan" id="keperluan" maxlength="255" placeholder="Contoh: untuk 3 penari putri" value="{{ old('keperluan') }}">
                        </div>
                        <div>
                            <button type="submit" class="btn">Kirim Pengajuan</button>
                        </div>
                    </div>
                </form>
            @endif
        @endif
    </div>

    {{-- ================= RIWAYAT ================= --}}
    <div class="card">
        <h2>Riwayat Peminjaman Saya</h2>
        <p class="muted">Setelah owner menyerahkan barang, catat pengembaliannya di sini. Pengembalian hanya bisa dicatat satu kali.</p>

        @if ($riwayat->isEmpty())
            <p class="empty">Belum ada peminjaman.</p>
        @else
            <div class="scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Acara</th>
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
                                    @if ($p->order)
                                        <strong>{{ $p->order->code }}</strong>
                                        <div class="small">{{ $p->order->event_date?->format('d/m/Y') }}</div>
                                    @else
                                        <span class="small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $p->barang->nama ?? '-' }}</strong>
                                    <div class="small">{{ $p->barang->label_kategori ?? '' }}</div>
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
                                    @if ($p->catatan_owner)
                                        <div class="small">Owner: {{ $p->catatan_owner }}</div>
                                    @endif
                                    @if ($p->tanggal_serah)
                                        <div class="small">Diserahkan {{ $p->tanggal_serah->format('d/m/Y') }}</div>
                                    @endif
                                    @if ($p->status === 'dikembalikan')
                                        <div class="small">
                                            Kembali {{ $p->tanggal_kembali?->format('d/m/Y') }}:
                                            <strong class="k-{{ $p->kondisi_kembali }}">{{ $p->ringkasan_kembali }}</strong>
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
                                        <form method="POST" action="{{ route('helper.peminjaman.kembalikan', $p) }}" class="inline pm-kembali" data-total="{{ $p->jumlah }}" onsubmit="return confirm('Catat pengembalian ini? Data tidak bisa diubah setelah disimpan.')">
                                            @csrf
                                            @method('PATCH')
                                            <div class="small">Dari {{ $p->jumlah }} barang yang dipinjam:</div>
                                            <div class="row3">
                                                <div>
                                                    <label>Baik</label>
                                                    <input type="number" name="jumlah_baik" class="in-baik" min="0" max="{{ $p->jumlah }}" value="{{ $p->jumlah }}" required>
                                                </div>
                                                <div>
                                                    <label>Rusak</label>
                                                    <input type="number" name="jumlah_rusak" class="in-rusak" min="0" max="{{ $p->jumlah }}" value="0" required>
                                                </div>
                                                <div>
                                                    <label>Hilang</label>
                                                    <input type="number" name="jumlah_hilang" class="in-hilang" min="0" max="{{ $p->jumlah }}" value="0" required>
                                                </div>
                                            </div>
                                            <input type="text" name="catatan_kembali" maxlength="255" placeholder="Catatan (wajib jika rusak/hilang)">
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

    <script>
        // Daftar barang disaring sesuai bagian helper pada acara yang dipilih
        (function () {
            var acara  = document.getElementById('order_id');
            var barang = document.getElementById('barang_id');
            if (!acara || !barang) { return; }

            function saring() {
                var pilihan = acara.options[acara.selectedIndex];
                var boleh   = pilihan && pilihan.dataset.kategori ? pilihan.dataset.kategori.split(',') : [];

                Array.prototype.forEach.call(barang.options, function (o) {
                    if (!o.value) { return; }
                    var ok = boleh.indexOf(o.dataset.kategori) !== -1;
                    o.hidden = !ok;
                    o.disabled = !ok;
                });

                var dipilih = barang.options[barang.selectedIndex];
                if (dipilih && dipilih.value && dipilih.disabled) { barang.value = ''; }
            }

            acara.addEventListener('change', saring);
            saring();
        })();

        // Jumlah "baik" otomatis menyesuaikan agar total selalu sama dengan jumlah dipinjam
        document.querySelectorAll('.pm-kembali').forEach(function (form) {
            var total  = parseInt(form.dataset.total, 10);
            var baik   = form.querySelector('.in-baik');
            var rusak  = form.querySelector('.in-rusak');
            var hilang = form.querySelector('.in-hilang');

            function hitung() {
                var sisa = total - (parseInt(rusak.value, 10) || 0) - (parseInt(hilang.value, 10) || 0);
                baik.value = sisa > 0 ? sisa : 0;
            }

            rusak.addEventListener('input', hitung);
            hilang.addEventListener('input', hitung);
        });
    </script>
@endsection
