<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Acara {{ $order->code }}</title>
    <style>
        @page { margin: 28px 34px 34px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #2b2b2b; margin: 0; }
        table { width: 100%; border-collapse: collapse; }

        /* Kop */
        .kop td { vertical-align: middle; }
        .kop-logo { width: 58px; height: 58px; }
        .kop-sub { color: #b8962e; letter-spacing: 3px; font-size: 8px; }
        .kop-nama { color: #681d25; font-size: 22px; font-weight: bold; letter-spacing: 2px; }
        .kop-judul { color: #681d25; font-size: 15px; font-weight: bold; text-align: right; }
        .kop-meta { color: #777; font-size: 8px; text-align: right; }
        .garis { border-bottom: 2px solid #d4af37; margin: 8px 0 14px; }

        /* Info acara */
        .info td { border-bottom: 1px solid #ece3cf; padding: 7px 8px; }
        .info .lbl { width: 14%; background: #faf6eb; font-weight: bold; font-size: 8px; text-transform: uppercase; color: #3a3a3a; }

        /* Tabel bagian */
        .bagian-judul { background: #681d25; color: #fff; text-align: center; font-weight: bold; letter-spacing: 2px; font-size: 9px; padding: 9px 0; }
        .data th { background: #f5ecd5; color: #681d25; font-size: 8px; text-transform: uppercase; text-align: left; padding: 7px 8px; border-bottom: 1px solid #e3d6b4; }
        .data td { padding: 7px 8px; border-bottom: 1px solid #efe7d6; }
        .data .angka { text-align: right; }
        .data .tengah { text-align: center; }
        .peran td { background: #faf6eb; font-weight: bold; font-size: 8px; text-transform: uppercase; color: #681d25; }
        .subtotal td { background: #f1f4ea; font-weight: bold; }
        .total td { background: #f5ecd5; font-weight: bold; padding: 8px; }
        .muted { color: #8a8a8a; }
        .jarak { height: 16px; }

        /* Laporan lapangan */
        .laporan-isi { border: 1px solid #efe7d6; padding: 10px 12px; line-height: 1.6; }

        /* Tanda tangan */
        .ttd { margin-top: 26px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
        .ttd .ruang { height: 54px; }

        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
@php
    $rp = fn ($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');

    $labelStatus = [
        'pending_verification' => 'Menunggu Verifikasi',
        'approved'             => 'Disetujui',
        'completed'            => 'Selesai',
        'cancelled'            => 'Dibatalkan',
    ][$order->status] ?? ucfirst(str_replace('_', ' ', (string) $order->status));

    $waktu = $order->event_time ? substr((string) $order->event_time, 0, 5) : null;
    $addon = $order->addons->pluck('name')->filter()->implode(', ');
    $no    = 0;
@endphp

    {{-- KOP --}}
    <table class="kop">
        <tr>
            <td style="width:70px">
                @if ($logo)
                    <img src="{{ $logo }}" class="kop-logo" alt="Logo">
                @endif
            </td>
            <td>
                <div class="kop-sub">SANGGAR</div>
                <div class="kop-nama">TRI ARGA</div>
            </td>
            <td style="width:42%">
                <div class="kop-judul">LAPORAN ACARA</div>
                <div class="kop-meta">No. {{ $order->code }} &nbsp;·&nbsp; Dicetak {{ $tanggalCetak }}</div>
            </td>
        </tr>
    </table>
    <div class="garis"></div>

    {{-- INFO ACARA --}}
    <table class="info">
        <tr>
            <td class="lbl">Pemesan</td>
            <td>{{ $namaPemesan }}</td>
            <td class="lbl">Status</td>
            <td>{{ $labelStatus }}</td>
        </tr>
        <tr>
            <td class="lbl">Job / Materi</td>
            <td colspan="3">{{ $order->package->name ?? 'Acara' }}</td>
        </tr>
        <tr>
            <td class="lbl">Tanggal</td>
            <td>{{ $order->event_date?->format('d/m/Y') ?? '-' }}{{ $waktu ? ' · ' . $waktu : '' }}</td>
            <td class="lbl">Lokasi</td>
            <td>{{ $order->event_location ?: '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Add-on</td>
            <td colspan="3">{{ $addon ?: '-' }}</td>
        </tr>
    </table>

    <div class="jarak"></div>

    {{-- TIM, KEHADIRAN, HONORARIUM --}}
    <div class="bagian-judul">TIM, KEHADIRAN &amp; HONORARIUM</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width:6%">No</th>
                <th>Nama</th>
                <th style="width:30%">Kehadiran</th>
                <th class="angka" style="width:20%">Honorarium</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($timPerPeran as $peran => $anggota)
            <tr class="peran"><td colspan="4">{{ strtoupper($peran) }}</td></tr>

            @foreach ($anggota as $a)
                @php $no++; @endphp
                <tr>
                    <td class="tengah">{{ $no }}</td>
                    <td>
                        {{ $a->user->name ?? 'Anggota' }}
                        @if ($a->instrument)
                            <span class="muted">({{ $a->instrument }})</span>
                        @endif
                    </td>
                    <td>
                        @if ($a->attended_at)
                            Hadir · {{ $a->attended_at->format('d/m/Y H:i') }}
                        @else
                            <span class="muted">Belum presensi</span>
                        @endif
                    </td>
                    <td class="angka">
                        @if ($a->honorarium)
                            {{ $rp($a->honorarium->amount) }}
                        @else
                            <span class="muted">Belum dicairkan</span>
                        @endif
                    </td>
                </tr>
            @endforeach

            <tr class="subtotal">
                <td colspan="3">Subtotal {{ ucfirst($peran) }}</td>
                <td class="angka">{{ $rp($subtotalPerPeran[$peran] ?? 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="tengah muted">Belum ada anggota tim yang menerima tugas.</td></tr>
        @endforelse
            <tr class="total">
                <td colspan="3">Total Honorarium (yang sudah dicairkan)</td>
                <td class="angka">{{ $rp($totalHonorarium) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="jarak"></div>

    {{-- LAPORAN PELAKSANAAN --}}
    <div class="bagian-judul">LAPORAN PELAKSANAAN ACARA</div>
    <div class="laporan-isi">
        @if ($order->field_report)
            {!! nl2br(e($order->field_report)) !!}
            @if ($order->completed_at)
                <div class="muted" style="margin-top:8px">
                    Diselesaikan pada {{ $order->completed_at->format('d/m/Y H:i') }}
                </div>
            @endif
        @else
            <span class="muted">Belum ada laporan pelaksanaan yang diisi.</span>
        @endif
    </div>

    {{-- TANDA TANGAN --}}
    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Koordinator Lapangan
                <div class="ruang"></div>
                <strong>{{ $namaKorlap }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
