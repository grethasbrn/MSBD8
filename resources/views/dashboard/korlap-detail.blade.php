
@extends('layouts.app')

@section('title', 'Pembagian Tim - ' . $order->code)

@push('styles')
<style>
    .wrap {
        max-width: 1050px;
        margin: 30px auto;
        padding: 0 18px;
        color: #352633;
    }

    .wrap h1 {
        color: #682b4b;
    }

    .panel {
        background: #fff;
        border: 1px solid #eadfc8;
        border-radius: 12px;
        padding: 18px;
        margin: 14px 0;
    }

    .muted {
        color: #777;
        font-size: 13px;
    }

    .row {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    input,
    select {
        padding: 9px;
        border: 1px solid #ccc;
        border-radius: 7px;
        max-width: 100%;
    }

    .btn {
        border: 0;
        border-radius: 7px;
        padding: 9px 13px;
        background: #762c50;
        color: white;
        cursor: pointer;
    }

    .flash {
        padding: 12px;
        background: #e9f5eb;
        border-radius: 8px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td,
    th {
        text-align: left;
        padding: 9px;
        border-bottom: 1px solid #eee;
    }
</style>
@endpush

@section('content')
<main class="wrap">

    <p>
        <a href="{{ route('dashboard.korlap') }}">
            ← Dashboard Korlap
        </a>
    </p>

    <h1>Atur Tim Acara {{ $order->code }}</h1>

    {{-- PESAN NOTIFIKASI --}}
    @if(session('status'))
        <p class="flash">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <p class="flash">{{ $errors->first() }}</p>
    @endif

    {{-- INFORMASI ACARA --}}
    <section class="panel">
        <h3>Informasi Acara</h3>

        <p>
            {{ $order->package->name }}
            ·
            {{ \Carbon\Carbon::parse($order->event_date)->format('d F Y') }}
            ·
            {{ $order->event_location }}
        </p>

        <p class="muted">
            Pelanggan: {{ $order->customer->name }}
            ·
            {{ $order->notes ?: 'Tidak ada catatan tambahan' }}
        </p>
    </section>

    {{-- PENCATATAN PELUNASAN TUNAI --}}
    <section class="panel">
        <h3>Pelunasan Tunai</h3>

        @if ($pelunasanMenunggu)
            <p class="muted">
                Pelunasan tunai sudah dicatat dan sedang menunggu verifikasi Owner.
            </p>

        @elseif ($sisaPelunasan <= 0)
            <p class="muted">
                Pesanan sudah lunas.
            </p>

        @elseif ($hariAcara && in_array($order->status, ['approved', 'completed'], true))
            <p>
                Sisa tagihan:
                <strong>Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</strong>
            </p>

            <p class="muted">
                Gunakan formulir ini setelah pelanggan menyerahkan uang tunai secara langsung.
            </p>

            <form method="POST" action="{{ route('korlap.pelunasan.tunai', $order) }}">
                @csrf

                <label for="amount">Nominal tunai</label>
                <br>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="1"
                    max="{{ $sisaPelunasan }}"
                    step="1"
                    placeholder="Kosongkan untuk seluruh sisa tagihan"
                >

                <br><br>

                <button type="submit" class="btn">
                    Catat Pelunasan Tunai
                </button>
            </form>

        @else
            <p class="muted">
                Pencatatan pelunasan tunai hanya tersedia pada hari acara.
            </p>
        @endif
    </section>

    {{-- KEBUTUHAN TIM --}}
    <section class="panel">
        <h3>Kebutuhan Tim</h3>

        <table>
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
    </section>

    {{-- TAWARKAN TUGAS --}}
    <section class="panel">
        <h3>Tawarkan Tugas kepada Anggota</h3>

        <form
            method="POST"
            action="{{ route('korlap.tim.tugaskan', $order) }}"
        >
            @csrf

            <label for="role">Peran</label>
            <br>

            <select name="role" id="role" required>
                <option value="">Pilih peran</option>
                <option value="penari">Penari</option>
                <option value="pemusik">Pemusik</option>
                <option value="helper">Helper</option>
            </select>

            <br><br>

            <label for="staff">Anggota yang tersedia</label>
            <br>

            <select name="user_id" id="staff" required>
                <option value="">Pilih peran terlebih dahulu</option>
            </select>

            <br><br>

            <label for="instrument">
                Instrumen (khusus pemusik, opsional)
            </label>
            <br>

            <input
                type="text"
                name="instrument"
                id="instrument"
                placeholder="Contoh: gendang"
            >

            <br><br>

            <button class="btn" type="submit">
                Kirim Tawaran Tugas
            </button>
        </form>
    </section>

    {{-- DAFTAR TIM --}}
    <section class="panel">
        <h3>Daftar Tim</h3>

        @forelse(
            $order->assignments->whereIn('role', ['penari', 'pemusik', 'helper'])
            as $a
        )
            <div class="row">
                <b>{{ $a->user->name ?? 'Anggota' }}</b>
                · {{ ucfirst($a->role) }}
                · {{ $a->status }}

                @if($a->instrument)
                    · {{ $a->instrument }}
                @endif

                @if($a->status === 'ditawarkan')
                    <form
                        method="POST"
                        action="{{ route('korlap.tim.batal', $a) }}"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="btn" type="submit">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="muted">
                Belum ada anggota tim yang ditawarkan.
            </p>
        @endforelse
    </section>

    {{-- LAPORAN DAN PENYELESAIAN ACARA --}}
    <section class="panel">
        <h3>Laporan Pelaksanaan Acara</h3>
        @if($order->status === 'completed')
            <p class="muted">Acara telah diselesaikan pada {{ $order->completed_at?->format('d-m-Y H:i') ?? '-' }}.</p>
            <p style="white-space: pre-line">{{ $order->field_report ?: 'Belum ada isi laporan.' }}</p>
        @elseif($order->event_date && $order->event_date->lte(now('Asia/Jakarta')->startOfDay()))
            <p class="muted">Isi laporan pelaksanaan acara. Setelah disimpan, status pesanan akan berubah menjadi selesai.</p>
            <form method="POST" action="{{ route('korlap.laporan.simpan', $order) }}">
                @csrf
                <label for="field_report">Laporan kegiatan (minimal 20 karakter)</label><br>
                <textarea id="field_report" name="field_report" rows="6" required minlength="20" maxlength="10000" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:7px">{{ old('field_report', $order->field_report) }}</textarea>
                <br><br>
                <button class="btn" type="submit">Simpan Laporan & Selesaikan Acara</button>
            </form>
        @else
            <p class="muted">Laporan dan penyelesaian acara tersedia pada tanggal acara atau setelahnya.</p>
        @endif
    </section>

    {{-- PRESENSI DIGITAL --}}
    <section class="panel">
        <h3>Presensi Digital</h3>

        <p class="muted">
            Centang anggota yang hadir pada acara ini.
        </p>

        @php
            $anggotaBelumPresensi = $order->assignments
                ->whereIn('role', ['penari', 'pemusik', 'helper'])
                ->where('status', 'diterima')
                ->whereNull('attended_at');
        @endphp

        <form
            method="POST"
            action="{{ route('korlap.presensi.simpan', $order) }}"
        >
            @csrf

            @forelse($anggotaBelumPresensi as $a)
                <div class="row">
                    <label>
                        <input
                            type="checkbox"
                            name="assignment_ids[]"
                            value="{{ $a->id }}"
                        >

                        <strong>
                            {{ $a->user->name ?? 'Anggota' }}
                        </strong>

                        - {{ ucfirst($a->role) }}

                        @if($a->instrument)
                            ({{ $a->instrument }})
                        @endif
                    </label>
                </div>
            @empty
                <p class="muted">
                    Tidak ada anggota yang menunggu presensi.
                </p>
            @endforelse

            @if($anggotaBelumPresensi->isNotEmpty())
                <br>

                <button type="submit" class="btn">
                    Simpan Presensi
                </button>
            @endif
        </form>

        <hr>

        <h4>Anggota Sudah Dipresensi</h4>

        @forelse(
            $order->assignments
                ->whereIn('role', ['penari', 'pemusik', 'helper'])
                ->whereNotNull('attended_at') as $a
        )
            <div class="row">
                <strong>
                    {{ $a->user->name ?? 'Anggota' }}
                </strong>

                - {{ ucfirst($a->role) }}

                <span class="muted">
                    Hadir pada:
                    {{ $a->attended_at->format('d-m-Y H:i') }}
                </span>
            </div>
        @empty
            <p class="muted">
                Belum ada presensi yang dicatat.
            </p>
        @endforelse
    </section>

</main>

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

        staffSelect.innerHTML =
            '<option value="">Pilih anggota</option>';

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
