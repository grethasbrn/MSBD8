@extends('dashboard.korlap')

@section('title', 'Pembagian Tim - ' . $order->code)

@section('content')
    <a class="back-link" href="{{ route('dashboard.korlap') }}">← Dashboard Korlap</a>

    <section class="hero">
        <p class="eyebrow">PEMBAGIAN TIM</p>
        <h1>Atur Tim Acara {{ $order->code }}</h1>
        <p>
            {{ $order->package->name }}
            · {{ \Carbon\Carbon::parse($order->event_date)->format('d F Y') }}
            · {{ $order->event_location }}
        </p>
    </section>

    <p style="margin:0 0 24px">
        <a class="btn" href="{{ route('korlap.acara.pdf', $order) }}" target="_blank">Unduh Laporan Acara (PDF)</a>
    </p>

    @php
        $acaraSelesai     = $order->status === 'completed';
        $acaraBatal       = $order->status === 'cancelled';
        $acaraLewat       = $order->event_date && $order->event_date->toDateString() < now('Asia/Jakarta')->toDateString();
        $timTerkunci      = $acaraSelesai || $acaraBatal || $acaraLewat;
        $presensiTerkunci = $acaraSelesai || $acaraBatal;
    @endphp

    @if ($acaraSelesai)
        <p class="flash">✓ Acara ini sudah selesai. Halaman ini hanya untuk dilihat, tidak ada data yang bisa diubah lagi.</p>
    @elseif ($acaraBatal)
        <p class="flash error">Pesanan ini sudah dibatalkan. Halaman ini hanya untuk dilihat.</p>
    @elseif ($acaraLewat)
        <p class="flash" style="background:#fff1c9;color:#7a5a00;border-left-color:#d4af37;">◷ Tanggal acara sudah lewat. Pembagian tim dikunci. Anda masih dapat mencatat presensi dan mengisi laporan untuk menyelesaikan acara.</p>
    @endif

    {{-- PESAN NOTIFIKASI --}}
    @if(session('status'))
        <p class="flash">{{ session('status') }}</p>
    @endif
    @if($errors->any())
        <p class="flash error">{{ $errors->first() }}</p>
    @endif

    {{-- INFORMASI ACARA --}}
    <section class="card">
        <h3>Informasi Acara</h3>
        <p>
            {{ $order->package->name }}
            · {{ \Carbon\Carbon::parse($order->event_date)->format('d F Y') }}
            · {{ $order->event_location }}
        </p>
        <p class="muted" style="margin-bottom:0">
            Pelanggan: {{ $order->customer->name }}
            · {{ $order->notes ?: 'Tidak ada catatan tambahan' }}
        </p>
    </section>

    {{-- PELUNASAN TUNAI --}}
    <section class="card">
        <h3>Pelunasan Tunai</h3>

        @php
            // Kebutuhan tim yang belum terpenuhi, contoh: "Penari 0/6" (sudah menerima / dibutuhkan)
            $kurangTim = collect($kebutuhan)
                ->filter(fn ($angka) => $angka['diterima'] < $angka['dibutuhkan'])
                ->map(fn ($angka, $role) => ucfirst($role) . ' ' . $angka['diterima'] . '/' . $angka['dibutuhkan']);
            $timLengkap = $kurangTim->isEmpty();
        @endphp

        @if ($pelunasanMenunggu)
            <p class="muted">Pelunasan tunai sudah dicatat dan sedang menunggu verifikasi Owner.</p>

        @elseif ($sisaPelunasan <= 0)
            <p class="muted">Pesanan sudah lunas.</p>

        @elseif ($hariAcara && in_array($order->status, ['approved', 'completed'], true) && !$timLengkap)
            <p>Sisa tagihan: <strong>Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</strong></p>
            <p class="muted">
                Pelunasan tunai baru dapat dicatat setelah tim lengkap.
                Masih kurang: {{ $kurangTim->implode(', ') }} (sudah menerima / dibutuhkan).
            </p>
            <button type="button" class="btn" disabled style="opacity:.5;cursor:not-allowed">Catat Pelunasan Tunai</button>

        @elseif ($hariAcara && in_array($order->status, ['approved', 'completed'], true))
            <p>Sisa tagihan: <strong>Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</strong></p>
            <p class="muted">Gunakan formulir ini setelah pelanggan menyerahkan uang tunai secara langsung.</p>

            <form method="POST" action="{{ route('korlap.pelunasan.tunai', $order) }}">
                @csrf
                <div class="field">
                    <label for="amount">Nominal tunai</label><br>
                    <input type="number" id="amount" name="amount" min="1" max="{{ $sisaPelunasan }}" step="1"
                           placeholder="Kosongkan untuk seluruh sisa tagihan" style="width:100%;max-width:380px">
                </div>
                <button type="submit" class="btn">Catat Pelunasan Tunai</button>
            </form>

        @else
            <p class="muted">Pencatatan pelunasan tunai hanya tersedia pada hari acara.</p>
        @endif
    </section>

    {{-- KEBUTUHAN TIM --}}
    <section class="card">
        <h3>Kebutuhan Tim</h3>
        <div style="overflow-x:auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Peran</th>
                        <th>Dibutuhkan</th>
                        <th>Sudah menerima</th>
                        <th>Menunggu jawaban</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kebutuhan as $role => $angka)
                        <tr>
                            <td>{{ ucfirst($role) }}</td>
                            <td>{{ $angka['dibutuhkan'] }}</td>
                            <td>{{ $angka['diterima'] }}</td>
                            <td>{{ $angka['ditawarkan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @if (!$timTerkunci)
    {{-- TAWARKAN TUGAS --}}
    <section class="card">
        <h3>Tawarkan Tugas kepada Anggota</h3>

        <form method="POST" action="{{ route('korlap.tim.tugaskan', $order) }}">
            @csrf

            <div class="field">
                <label for="role">Peran</label><br>
                <select name="role" id="role" required>
                    <option value="">Pilih peran</option>
                    <option value="penari">Penari</option>
                    <option value="pemusik">Pemusik</option>
                    <option value="helper">Helper</option>
                </select>
            </div>

            <div class="field">
                <label for="staff">Anggota yang tersedia</label><br>
                <select name="user_id" id="staff" required>
                    <option value="">Pilih peran terlebih dahulu</option>
                </select>
            </div>

            <div class="field">
                <label for="instrument">Instrumen (khusus pemusik, opsional)</label><br>
                <input type="text" name="instrument" id="instrument" placeholder="Contoh: gendang">
            </div>

            <button class="btn" type="submit">Kirim Tawaran Tugas</button>
        </form>
    </section>

    @else
        <section class="card">
            <h3>Tawarkan Tugas kepada Anggota</h3>
            <p class="muted">
                {{ $acaraSelesai ? 'Acara ini sudah selesai' : ($acaraBatal ? 'Pesanan ini sudah dibatalkan' : 'Tanggal acara sudah lewat') }},
                jadi tawaran tugas baru tidak dapat dikirim lagi.
            </p>
        </section>
    @endif

    {{-- DAFTAR TIM --}}
    <section class="card">
        <h3>Daftar Tim</h3>

        @forelse($order->assignments->whereIn('role', ['penari', 'pemusik', 'helper']) as $a)
            <div class="row">
                <b>{{ $a->user->name ?? 'Anggota' }}</b>
                <span>· {{ ucfirst($a->role) }}</span>
                <span class="badge">{{ $a->status }}</span>
                @if($a->instrument)
                    <span>· {{ $a->instrument }}</span>
                @endif

                @if($a->status === 'ditawarkan')
                    @if(!$timTerkunci)
                    <form method="POST" action="{{ route('korlap.tim.batal', $a) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm" type="submit">Batalkan</button>
                    </form>
                    @endif
                @endif
            </div>
        @empty
            <p class="muted">Belum ada anggota tim yang ditawarkan.</p>
        @endforelse
    </section>

    {{-- BAGIAN PEMINJAMAN BARANG HELPER --}}
    <section class="card">
        <h3>Bagian Peminjaman Barang Helper</h3>
        <p class="muted">
            Tentukan helper yang bertanggung jawab meminjam kostum dan alat musik untuk acara ini.
            Satu bagian dipegang satu helper.
        </p>

        @php
            $helperDiterima  = $order->assignments->where('role', 'helper')->where('status', 'diterima');
            $bagianTersimpan = \App\Models\TugasBarangHelper::where('order_id', $order->id)->pluck('user_id', 'kategori');
        @endphp

        @if ($timTerkunci)
            @php
                $namaBagian = fn ($k) => isset($bagianTersimpan[$k])
                    ? ($helperDiterima->firstWhere('user_id', $bagianTersimpan[$k])?->user?->name ?? 'Helper')
                    : 'Belum ditentukan';
            @endphp
            <p class="muted">Pembagian tidak dapat diubah lagi.</p>
            <p>Kostum / Baju: <strong>{{ $namaBagian('kostum') }}</strong></p>
            <p>Alat Musik: <strong>{{ $namaBagian('alat_musik') }}</strong></p>
        @elseif ($helperDiterima->isEmpty())
            <p class="muted">Belum ada helper yang menerima tugas. Pembagian bisa diatur setelah helper menerima tawaran.</p>
        @else
            <form method="POST" action="{{ route('korlap.tugas-barang.simpan', $order) }}">
                @csrf

                @foreach (['kostum' => 'Kostum / Baju (untuk penari)', 'alat_musik' => 'Alat Musik (untuk pemusik)'] as $kunci => $label)
                    <div class="field">
                        <label for="bagian_{{ $kunci }}">{{ $label }}</label><br>
                        <select name="{{ $kunci }}" id="bagian_{{ $kunci }}">
                            <option value="">Belum ditentukan</option>
                            @foreach ($helperDiterima as $h)
                                <option value="{{ $h->user_id }}"
                                    @selected((int) ($bagianTersimpan[$kunci] ?? 0) === (int) $h->user_id)>
                                    {{ $h->user->name ?? 'Helper' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach

                <button type="submit" class="btn">Simpan Pembagian</button>
            </form>
        @endif
    </section>

    {{-- LAPORAN DAN PENYELESAIAN ACARA --}}
    <section class="card">
        <h3>Laporan Pelaksanaan Acara</h3>

        @if($order->status === 'completed')
            <p class="muted">Acara telah diselesaikan pada {{ $order->completed_at?->format('d-m-Y H:i') ?? '-' }}.</p>
            <p style="white-space: pre-line">{{ $order->field_report ?: 'Belum ada isi laporan.' }}</p>

        @elseif($order->event_date && $order->event_date->lte(now('Asia/Jakarta')->startOfDay()))
            <p class="muted">Isi laporan pelaksanaan acara. Setelah disimpan, status pesanan akan berubah menjadi selesai.</p>
            <form method="POST" action="{{ route('korlap.laporan.simpan', $order) }}">
                @csrf
                <div class="field">
                    <label for="field_report">Laporan kegiatan (minimal 20 karakter)</label><br>
                    <textarea id="field_report" name="field_report" rows="6" required minlength="20" maxlength="10000"
                              style="width:100%">{{ old('field_report', $order->field_report) }}</textarea>
                </div>
                <button class="btn" type="submit">Simpan Laporan & Selesaikan Acara</button>
            </form>

        @else
            <p class="muted">Laporan dan penyelesaian acara tersedia pada tanggal acara atau setelahnya.</p>
        @endif
    </section>

    {{-- PRESENSI DIGITAL --}}
    <section class="card">
        <h3>Presensi Digital</h3>
        <p class="muted">Centang anggota yang hadir pada acara ini.</p>

        @php
            $anggotaBelumPresensi = $order->assignments
                ->whereIn('role', ['penari', 'pemusik', 'helper'])
                ->where('status', 'diterima')
                ->whereNull('attended_at');
        @endphp

        @if (!$presensiTerkunci)
        <form method="POST" action="{{ route('korlap.presensi.simpan', $order) }}">
            @csrf

            @forelse($anggotaBelumPresensi as $a)
                <div class="row">
                    <label>
                        <input type="checkbox" name="assignment_ids[]" value="{{ $a->id }}">
                        <strong>{{ $a->user->name ?? 'Anggota' }}</strong>
                        - {{ ucfirst($a->role) }}
                        @if($a->instrument)
                            ({{ $a->instrument }})
                        @endif
                    </label>
                </div>
            @empty
                <p class="muted">Tidak ada anggota yang menunggu presensi.</p>
            @endforelse

            @if($anggotaBelumPresensi->isNotEmpty())
                <div style="margin-top:18px">
                    <button type="submit" class="btn">Simpan Presensi</button>
                </div>
            @endif
        </form>

        @else
            <p class="muted">Presensi tidak dapat diubah lagi karena acara sudah selesai atau dibatalkan.</p>
        @endif

        <hr>

        <h4>Anggota Sudah Dipresensi</h4>

        @forelse(
            $order->assignments
                ->whereIn('role', ['penari', 'pemusik', 'helper'])
                ->whereNotNull('attended_at') as $a
        )
            <div class="row">
                <strong>{{ $a->user->name ?? 'Anggota' }}</strong>
                <span>- {{ ucfirst($a->role) }}</span>
                <span class="muted">Hadir pada: {{ $a->attended_at->format('d-m-Y H:i') }}</span>
            </div>
        @empty
            <p class="muted">Belum ada presensi yang dicatat.</p>
        @endforelse
    </section>

    <script>
        const staffOptions = @json(
            $staf->map(fn($items) =>
                $items->map(fn($u) => [
                    'id' => $u->id,
                    'name' => $u->name
                ])->values()
            )
        );

        const roleSelect = document.getElementById('role');
        const staffSelect = document.getElementById('staff');

        roleSelect.addEventListener('change', () => {
            const list = staffOptions[roleSelect.value] || [];

            staffSelect.innerHTML = '<option value="">Pilih anggota</option>';

            list.forEach(u => {
                const option = document.createElement('option');
                option.value = u.id;
                option.textContent = u.name;
                staffSelect.appendChild(option);
            });

            if (list.length === 0) {
                staffSelect.innerHTML =
                    '<option value="">Tidak ada anggota tersedia pada tanggal acara</option>';
            }
        });
    </script>
@endsection