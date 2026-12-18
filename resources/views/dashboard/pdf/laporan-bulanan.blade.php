<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan {{ $periode }}</title>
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
    $labelOrder = [
        'pending_verification' => 'Menunggu',
        'approved'  => 'Disetujui',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
        'rejected'  => 'Ditolak',
    ];
    $persenPerOrang = $persenIndividu / max(count($margin['individu']), 1);
@endphp

{{-- FOOTER SETIAP HALAMAN --}}
<div class="footer">
    <table>
        <tr>
            <td>Sanggar Tri Arga &middot; Laporan Keuangan Bulanan {{ $periode }}</td>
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
            <div class="doc-title">LAPORAN KEUANGAN BULANAN</div>
            <div class="doc-sub">Periode {{ $periode }} &nbsp;&middot;&nbsp; Dicetak {{ $tanggalCetak }}</div>
        </td>
    </tr>
</table>
<div class="gold-line"></div>

{{-- RINGKASAN --}}
<table class="cards">
    <tr>
        <td>
            <div class="card-label">TOTAL PESANAN</div>
            <div class="card-value">{{ number_format($totalPesanan, 0, ',', '.') }}</div>
        </td>
        <td class="gold">
            <div class="card-label">PEMASUKAN TERVERIFIKASI</div>
            <div class="card-value">{{ $rp($totalPemasukan) }}</div>
        </td>
        <td class="grey">
            <div class="card-label">TOTAL HONORARIUM</div>
            <div class="card-value">{{ $rp($totalHonorarium) }}</div>
        </td>
        <td class="green">
            <div class="card-label">SISA SETELAH HONORARIUM</div>
            <div class="card-value">{{ $rp($margin['margin']) }}</div>
        </td>
    </tr>
</table>

{{-- RINCIAN PEMASUKAN --}}
<table class="grid mt keep">
    <thead>
        <tr><th class="band" colspan="3">RINCIAN PEMASUKAN PER JENIS</th></tr>
        <tr>
            <th>Jenis Pembayaran</th>
            <th style="width:22%;" class="c">Jumlah Transaksi</th>
            <th style="width:25%;" class="r">Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pemasukanPerJenis as $tipe => $item)
            <tr>
                <td>{{ $labelJenis[$tipe] ?? strtoupper(str_replace('_', ' ', $tipe)) }}</td>
                <td class="c">{{ $item->jumlah }}</td>
                <td class="r">{{ $rp($item->total) }}</td>
            </tr>
        @empty
            <tr class="empty"><td colspan="3">Belum ada pembayaran terverifikasi pada bulan ini.</td></tr>
        @endforelse
        <tr class="total">
            <td colspan="2">Total Pemasukan Terverifikasi</td>
            <td class="r">{{ $rp($totalPemasukan) }}</td>
        </tr>
    </tbody>
</table>

{{-- DAFTAR PESANAN --}}
<table class="grid mt">
    <thead>
        <tr><th class="band" colspan="9">DAFTAR PESANAN</th></tr>
        <tr>
            <th style="width:4%;" class="c">No</th>
            <th style="width:9%;">Tanggal</th>
            <th style="width:12%;">Kode</th>
            <th style="width:19%;">Pemesan</th>
            <th style="width:14%;">Job</th>
            <th style="width:9%;">Status</th>
            <th style="width:11%;" class="r">Pemasukan</th>
            <th style="width:11%;" class="r">Honorarium</th>
            <th style="width:11%;" class="r">Margin</th>
        </tr>
    </thead>
    <tbody>
        @forelse($baris as $i => $b)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $b->tanggal ? $b->tanggal->format('d/m/Y') : '-' }}</td>
                <td>{{ $b->kode }}</td>
                <td>{{ $b->pemesan }}</td>
                <td>{{ $b->jenis }}</td>
                <td>{{ $labelOrder[$b->status] ?? ucfirst(str_replace('_', ' ', $b->status)) }}</td>
                <td class="r">{{ $rp($b->pemasukan) }}</td>
                <td class="r">{{ $rp($b->honorarium) }}</td>
                <td class="r">{{ $rp($b->margin) }}</td>
            </tr>
        @empty
            <tr class="empty"><td colspan="9">Tidak ada pesanan pada bulan ini.</td></tr>
        @endforelse
        <tr class="grand">
            <td colspan="6">TOTAL</td>
            <td class="r">{{ $rp($totalPemasukan) }}</td>
            <td class="r">{{ $rp($totalHonorarium) }}</td>
            <td class="r">{{ $rp($margin['margin']) }}</td>
        </tr>
    </tbody>
</table>
<p class="small" style="margin:6px 0 0;">
    Pemasukan hanya menghitung pembayaran berstatus terverifikasi. Pesanan dikelompokkan berdasarkan tanggal acara (rental mandiri berdasarkan tanggal pesanan dibuat).
</p>

{{-- PEMBAGIAN MARGIN + TANDA TANGAN (selalu satu blok, tidak terpotong) --}}
<div class="keep mt">
    <table class="margin">
        <tr><th colspan="2">PEMBAGIAN MARGIN BULAN INI</th></tr>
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