<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Job {{ $order->code }}</title>
    @include('dashboard.pdf._style')
</head>
<body>
@php
    $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs((float) $n), 0, ',', '.');

    $labelJenis = [
        'dp'               => 'DP Pesanan',
        'pelunasan'        => 'Pelunasan Pesanan',
        'rental_dp'        => 'DP Rental',
        'rental_pelunasan' => 'Pelunasan Rental',
    ];
    $labelBayar = [
        'pending'  => 'Menunggu',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];
    $labelOrder = [
        'pending_verification' => 'Menunggu Verifikasi',
        'approved'  => 'Disetujui',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
        'rejected'  => 'Ditolak',
    ];
    $isAcara = $order->package_id !== null;
    $persenPerOrang = $persenIndividu / max(count($margin['individu']), 1);
@endphp

{{-- FOOTER SETIAP HALAMAN --}}
<div class="footer">
    <table>
        <tr>
            <td>Sanggar Tri Arga &middot; Rekapitulasi Job {{ $order->code }}</td>
            <td class="r">Halaman <span class="pagenum"></span></td>
        </tr>
    </table>
</div>

{{-- KOP --}}
<table class="hdr">
    <tr>
        <td class="logo" style="width:54px;">
            @if($logo)<img src="{{ $logo }}" alt="Logo">@endif
        </td>
        <td>
            <div class="brand-small">SANGGAR</div>
            <div class="brand">TRI ARGA</div>
        </td>
        <td style="width:55%;">
            <div class="doc-title">REKAPITULASI JOB</div>
            <div class="doc-sub">No. {{ $order->code }} &nbsp;&middot;&nbsp; Dicetak {{ $tanggalCetak }}</div>
        </td>
    </tr>
</table>
<div class="gold-line"></div>

{{-- INFO JOB --}}
<table class="info">
    <tr>
        <td class="k" style="width:15%;">PEMESAN</td>
        <td style="width:35%;">{{ $namaPemesan }}</td>
        <td class="k" style="width:15%;">STATUS</td>
        <td style="width:35%;">{{ $labelOrder[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}</td>
    </tr>
    <tr>
        <td class="k">JOB / MATERI</td>
        <td colspan="3">{{ $isAcara ? ($order->package->name ?? '-') : 'Rental Mandiri' }}</td>
    </tr>
    @if($isAcara)
        <tr>
            <td class="k">TANGGAL</td>
            <td>
                {{ $order->event_date ? $order->event_date->format('d/m/Y') : '-' }}
                @if($order->event_time)&nbsp;&middot;&nbsp;{{ substr((string) $order->event_time, 0, 5) }}@endif
            </td>
            <td class="k">LOKASI</td>
            <td>{{ $order->event_location ?: '-' }}</td>
        </tr>
    @endif
    @if($order->addons->isNotEmpty())
        <tr>
            <td class="k">ADD-ON</td>
            <td colspan="3">{{ $order->addons->pluck('name')->implode(', ') }}</td>
        </tr>
    @endif
</table>

{{-- PEMASUKAN --}}
<table class="grid mt">
    <thead>
        <tr><th class="band" colspan="5">PEMASUKAN</th></tr>
        <tr>
            <th style="width:7%;" class="c">No</th>
            <th>Jenis</th>
            <th style="width:15%;">Tanggal</th>
            <th style="width:20%;">Status</th>
            <th style="width:21%;" class="r">Nominal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($order->payments as $i => $p)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $labelJenis[$p->type] ?? strtoupper(str_replace('_', ' ', $p->type)) }}</td>
                <td>{{ $p->created_at ? $p->created_at->format('d/m/Y') : '-' }}</td>
                <td>{{ $labelBayar[$p->status] ?? ucfirst($p->status) }}</td>
                <td class="r">{{ $rp($p->amount) }}</td>
            </tr>
        @empty
            <tr class="empty"><td colspan="5">Belum ada pembayaran.</td></tr>
        @endforelse
        <tr class="total">
            <td colspan="4">Total Pendapatan (hanya yang terverifikasi)</td>
            <td class="r">{{ $rp($totalPemasukan) }}</td>
        </tr>
    </tbody>
</table>

{{-- PENGELUARAN / HONORARIUM --}}
<table class="grid mt">
    <thead>
        <tr><th class="band" colspan="3">PENGELUARAN (HONORARIUM)</th></tr>
        <tr>
            <th style="width:7%;" class="c">No</th>
            <th>Nama</th>
            <th style="width:25%;" class="r">Biaya</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @forelse($honorPerPeran as $peran => $daftar)
            <tr class="group">
                <td colspan="3">{{ strtoupper($peran) }}</td>
            </tr>
            @foreach($daftar as $h)
                <tr>
                    <td class="c">{{ $no++ }}</td>
                    <td>{{ $h->assignment->user->name ?? '-' }}</td>
                    <td class="r">{{ $rp($h->amount) }}</td>
                </tr>
            @endforeach
            <tr class="sub">
                <td colspan="2">Subtotal {{ ucfirst($peran) }}</td>
                <td class="r">{{ $rp($daftar->sum('amount')) }}</td>
            </tr>
        @empty
            <tr class="empty"><td colspan="3">Belum ada honorarium yang tercatat untuk pesanan ini.</td></tr>
        @endforelse
        <tr class="grand">
            <td colspan="2">GRAND TOTAL</td>
            <td class="r">{{ $rp($totalHonorarium) }}</td>
        </tr>
    </tbody>
</table>

{{-- PEMBAGIAN MARGIN + TANDA TANGAN (selalu satu blok, tidak terpotong) --}}
<div class="keep mt">
    <table class="margin">
        <tr><th colspan="2">PEMBAGIAN MARGIN</th></tr>
        <tr>
            <td>Total Pendapatan</td>
            <td class="v">{{ $rp($margin['pendapatan']) }}</td>
        </tr>
        <tr>
            <td>Operational Cost (Honorarium)</td>
            <td class="v">{{ $rp($margin['biaya']) }}</td>
        </tr>
        <tr class="key">
            <td>Margin Kotor</td>
            <td class="v">{{ $rp($margin['margin']) }}</td>
        </tr>
        <tr>
            <td>Bagian Sanggar ({{ $persenSanggar }}%)</td>
            <td class="v">{{ $rp($margin['sanggar']) }}</td>
        </tr>
        <tr>
            <td>Bagian Individu ({{ $persenIndividu }}%)</td>
            <td class="v">{{ $rp($margin['individu_total']) }}</td>
        </tr>
        @foreach($margin['individu'] as $nama => $jumlah)
            <tr class="indent">
                <td class="l">{{ $nama }} ({{ rtrim(rtrim(number_format($persenPerOrang, 1, '.', ''), '0'), '.') }}%)</td>
                <td class="v">{{ $rp($jumlah) }}</td>
            </tr>
        @endforeach
    </table>

    @if($margin['margin'] < 0)
        <p class="small" style="margin:6px 0 0;">
            Catatan: margin bernilai negatif, sehingga bagian sanggar dan individu ditampilkan Rp 0.
        </p>
    @endif

    <table class="sign">
        <tr>
            <td></td>
            <td>
                Medan, {{ now()->format('d/m/Y') }}<br>
                Owner Sanggar Tri Arga
                <div class="sign-space"></div>
                <span class="sign-name">Owner</span>
            </td>
        </tr>
    </table>
</div>

</body>
</html>