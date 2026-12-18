@extends('layouts.app')

@section('title', 'Laporan Keuangan - Owner')

@push('styles')
<style>
:root{--maroon:#681d25;--maroon-dark:#4a1219;--gold:#d4af37;--cream:#faf6eb;--text:#292522;--muted:#898176;--border:#eee5d5}
*{box-sizing:border-box}
.owner-dashboard{background:var(--cream);min-height:100vh;color:var(--text);font-family:Georgia,serif}
.od-topbar{height:76px;background:var(--maroon);border-bottom:3px solid var(--gold);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 35px;position:sticky;top:0;z-index:100}
.od-brand{display:flex;align-items:center;gap:12px}
.od-brand img{width:48px;height:48px;object-fit:contain;background:#fff;border-radius:6px}
.od-brand small{color:var(--gold);display:block;font-size:12px;letter-spacing:1px}
.od-brand strong{font-size:19px;color:#fff}
.od-top-right{display:flex;align-items:center;gap:20px}
.od-top-right span{font-size:14px;font-weight:bold}
.od-logout{background:transparent;color:#fff;border:1px solid #b98b8b;border-radius:8px;padding:10px 18px;cursor:pointer;font-family:inherit;font-size:13px}
.od-logout:hover{background:#fff;color:var(--maroon)}
.od-layout{display:flex;min-height:calc(100vh - 76px)}
.od-sidebar{width:230px;flex-shrink:0;background:#fffaf0;border-right:1px solid var(--border);padding:28px 15px}
.od-menu-title{color:#a49a87;font-size:12px;font-weight:bold;letter-spacing:1.5px;margin:0 14px 20px}
.od-menu{display:flex;flex-direction:column;gap:8px}
.od-menu a{display:flex;align-items:center;gap:13px;padding:16px 15px;text-decoration:none;color:#665e54;font-size:14px;border-radius:10px;transition:.2s}
.od-menu a:hover,.od-menu a.active{background:var(--maroon);color:#fff}
.od-menu-icon{width:20px;text-align:center;font-size:16px}
.od-content{flex:1;min-width:0;padding:32px 35px 45px}
.od-page-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:25px}
.od-page-heading h1{color:var(--maroon-dark);font-size:30px;margin:0 0 9px;font-weight:bold}
.od-page-heading p{color:var(--muted);font-size:14px;margin:0;line-height:1.6}
.od-eyebrow{color:#a57b1d;font-size:12px;letter-spacing:1.5px;font-weight:bold;margin-bottom:9px}
.od-heading-label{display:inline-flex;align-items:center;gap:7px;color:var(--maroon);background:#f2e8d3;border:1px solid #e8d9b9;padding:10px 15px;border-radius:9px;font-size:12px;font-weight:bold;white-space:nowrap}

/* KARTU RINGKASAN */
.od-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:16px;margin-bottom:8px}
.od-stat{background:#fff;border:1px solid var(--border);border-top:4px solid var(--maroon);border-radius:13px;padding:20px 18px;box-shadow:0 4px 14px rgba(74,18,21,.045);min-width:0;transition:.25s}
.od-stat:hover{transform:translateY(-3px);box-shadow:0 9px 22px rgba(74,18,21,.10)}
.od-stat:nth-child(2){border-top-color:var(--gold)}
.od-stat:nth-child(3){border-top-color:#898176}
.od-stat:nth-child(4){border-top-color:#276738}
.od-stat-label{color:var(--muted);font-size:12px;display:block;font-weight:bold}
.od-stat-value{display:block;font-size:clamp(20px,2.2vw,27px);font-weight:bold;color:var(--maroon-dark);margin:10px 0 8px;overflow-wrap:anywhere}
.od-stat-note{color:#aaa195;font-size:11px;line-height:1.5}

/* PANEL */
.od-panel{background:#fff;border:1px solid var(--border);border-radius:14px;padding:22px;box-shadow:0 4px 15px rgba(74,18,21,.045);min-width:0;margin-top:24px}
.od-panel-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:6px}
.od-panel-heading h2{font-size:23px;color:var(--maroon-dark);margin:0}
.od-muted{color:var(--muted);font-size:13px;line-height:1.7;margin:6px 0 0}
.od-count{background:#f7efd9;color:#896a20;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:bold}

/* EXPORT PDF */
.export-form{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;margin-top:18px}
.export-form .field{flex:0 1 260px;min-width:200px}
.export-form label{display:block;font-size:13px;font-weight:bold;color:#493b37;margin:0 0 6px}
.export-form select{width:100%;padding:11px 13px;border:1px solid #d9cdb6;border-radius:9px;background:#fff;font:inherit;font-size:14px;color:var(--text)}
.export-form select:focus{outline:none;border-color:var(--maroon);box-shadow:0 0 0 3px rgba(104,29,37,.10)}

/* RINCIAN */
.type-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:13px;margin-top:18px}
.type-item{background:#fcf9f2;border:1px solid #eee8dc;border-radius:12px;padding:16px}
.type-item strong{display:block;color:var(--maroon);font-size:12px;letter-spacing:.7px;margin-bottom:8px}
.type-item span{display:block;font-size:20px;font-weight:bold;color:var(--maroon-dark)}
.type-item small{display:block;color:var(--muted);margin-top:6px;font-size:12px}

/* TABEL */
.od-table-wrap{overflow-x:auto;margin-top:20px;border:1px solid #eee8dc;border-radius:10px}
.od-table{width:100%;min-width:900px;border-collapse:collapse}
.od-table th{background:#fcf9f2;color:var(--maroon-dark);padding:17px 15px;font-size:12px;text-transform:uppercase;letter-spacing:.7px;text-align:left;white-space:nowrap}
.od-table td{padding:16px 15px;border-bottom:1px solid #f0ece5;font-size:14px;vertical-align:middle}
.od-table tbody tr:hover{background:#fdfbf7}
.od-table tbody tr:last-child td{border-bottom:0}
.order-code{color:var(--maroon);font-weight:bold;white-space:nowrap}
.status-pill{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:30px;font-size:11px;font-weight:bold;white-space:nowrap;background:#f1eee8;color:#5c5145}
.status-pending{background:#fff2d5;color:#875d0b}
.status-verified{background:#e4f3e8;color:#27623a}
.status-rejected{background:#fbe8e5;color:#a12f25}
.type-pill{display:inline-block;padding:6px 11px;border-radius:7px;font-size:11px;font-weight:bold;white-space:nowrap;background:#f1eee8;color:#5c5145}
.type-rental{background:#e8edf5;color:#334b70}
.od-empty{text-align:center;padding:40px 15px;color:var(--muted);font-size:14px;background:#fcf9f2;border-radius:10px;margin-top:18px}
.od-note{color:var(--muted);font-size:12px;margin:14px 0 0}

/* TOMBOL */
.od-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:28px}
.od-btn{display:inline-flex;justify-content:center;align-items:center;padding:11px 16px;border-radius:8px;font-family:inherit;font-size:13px;font-weight:bold;text-decoration:none;cursor:pointer;border:1px solid var(--maroon);transition:.2s}
.od-btn:hover{transform:translateY(-2px);filter:brightness(.95)}
.od-btn-maroon{background:var(--maroon);color:#fff}
.od-btn-outline{background:#fff;color:var(--maroon)}

@media(max-width:1250px){
    .od-content{padding:25px 20px}
    .od-stats{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media(max-width:750px){
    .od-topbar{padding:0 15px}
    .od-sidebar{width:75px;padding:20px 9px}
    .od-menu-title{display:none}
    .od-menu a{justify-content:center;padding:15px 5px;font-size:0}
    .od-menu-icon{font-size:19px}
    .od-content{padding:20px 13px}
    .od-page-heading h1{font-size:25px}
    .od-heading-label{display:none}
    .od-panel{padding:17px}
    .od-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:480px){
    .od-top-right span{display:none}
    .od-brand strong{font-size:15px}
    .od-stats{grid-template-columns:1fr}
}
@media(max-width:750px){
 .od-topbar{padding:0 15px}.od-sidebar{width:75px;padding:20px 9px}.od-menu-title{display:none}
 .od-menu a{justify-content:center;padding:15px 5px;font-size:0}.od-menu-icon{font-size:19px}
 .od-content{padding:20px 13px}.od-page-heading h1{font-size:25px}.od-heading-label{display:none}.od-panel{padding:17px}
}
@media(max-width:480px){.od-top-right span{display:none}.od-brand strong{font-size:15px}.od-stats{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
    $labelJenis = [
        'dp'               => 'DP Pesanan',
        'pelunasan'        => 'Pelunasan Pesanan',
        'rental_dp'        => 'DP Rental',
        'rental_pelunasan' => 'Pelunasan Rental',
    ];
    $labelMetode = [
        'transfer' => 'Transfer Bank',
        'qris'     => 'QRIS',
        'ewallet'  => 'Dompet Digital',
        'tunai'    => 'Tunai',
    ];
    $labelStatus = [
        'pending'  => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];
    $isRental = fn ($type) => in_array($type, ['rental_dp', 'rental_pelunasan'], true);
@endphp

<div class="owner-dashboard">

    <header class="od-topbar">
        <div class="od-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar">
            <div>
                <small>SANGGAR</small>
                <strong>TRI ARGA</strong>
            </div>
        </div>
        <div class="od-top-right">
            <span>◉ &nbsp; Owner Sanggar</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="od-logout" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <div class="od-layout">

        <aside class="od-sidebar">
            <p class="od-menu-title">MENU UTAMA</p>
            <nav class="od-menu">
                <a href="{{ route('dashboard.owner') }}" class="{{ request()->routeIs('dashboard.owner') ? 'active' : '' }}">
                    <span class="od-menu-icon">▦</span> Dashboard
                </a>
                <a href="{{ route('owner.pesanan.index') }}" class="{{ request()->routeIs('owner.pesanan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▤</span> Pesanan
                </a>
                <a href="{{ route('rental.katalog') }}" class="{{ request()->routeIs('rental.katalog') ? 'active' : '' }}">
                    <span class="od-menu-icon">♧</span> Rental
                </a>
                <a href="{{ route('owner.pembayaran.index') }}" class="{{ request()->routeIs('owner.pembayaran.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▣</span> Pembayaran
                </a>
                <a href="{{ route('owner.laporan.index') }}" class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▧</span> Laporan
                </a>
            </nav>
        </aside>

        <main class="od-content">

            <div class="od-page-heading">
                <div>
                    <div class="od-eyebrow">PANEL MANAJEMEN SANGGAR</div>
                    <h1>Laporan Keuangan</h1>
                    <p>Ringkasan aktivitas pesanan, pemasukan terverifikasi, dan pembayaran honorarium Tri Arga Dance Company.</p>
                </div>
                <div class="od-heading-label">◈ HALAMAN OWNER</div>
            </div>

            {{-- RINGKASAN --}}
<section class="od-stats">
    <article class="od-stat">
        <span class="od-stat-label">Total Pesanan</span>
        <strong class="od-stat-value">
            {{ number_format($totalPesanan, 0, ',', '.') }}
        </strong>
        <span class="od-stat-note">Seluruh pesanan yang tercatat</span>
    </article>

    <article class="od-stat">
        <span class="od-stat-label">Pendapatan Acara</span>
        <strong class="od-stat-value">
            Rp {{ number_format($totalPendapatanAcara, 0, ',', '.') }}
        </strong>
        <span class="od-stat-note">DP dan pelunasan acara terverifikasi</span>
    </article>

    <article class="od-stat">
        <span class="od-stat-label">Pendapatan Rental</span>
        <strong class="od-stat-value">
            Rp {{ number_format($totalPendapatanRental, 0, ',', '.') }}
        </strong>
        <span class="od-stat-note">DP dan pelunasan rental terverifikasi</span>
    </article>

    <article class="od-stat">
        <span class="od-stat-label">Total Honorarium</span>
        <strong class="od-stat-value">
            Rp {{ number_format($totalHonorarium, 0, ',', '.') }}
        </strong>
        <span class="od-stat-note">Total honorarium yang tercatat</span>
    </article>

    <article class="od-stat">
        <span class="od-stat-label">Saldo Bersih</span>
        <strong class="od-stat-value">
            Rp {{ number_format($saldoBersih, 0, ',', '.') }}
        </strong>
        <span class="od-stat-note">Total pemasukan dikurangi honorarium</span>
    </article>
</section>

            {{-- EXPORT PDF --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Export Laporan PDF</h2>
                </div>
                <p class="od-muted">
                    Unduh laporan keuangan satu bulan penuh dalam format PDF.
                    Untuk rekap per pesanan, buka detail pesanan lalu klik tombol <b>Export PDF</b>.
                </p>

                <form method="GET" action="{{ route('owner.laporan.bulanan.pdf') }}" target="_blank" class="export-form">
                    <div class="field">
                        <label for="bulan">Pilih bulan</label>
                        <select name="bulan" id="bulan">
                            @foreach($daftarBulan as $nilai => $label)
                                <option value="{{ $nilai }}" {{ $nilai === $bulanIni ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="od-btn od-btn-maroon" style="padding:12px 18px;">Export PDF Bulanan</button>
                </form>
            </section>

            {{-- RINCIAN PEMASUKAN --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Rincian Pemasukan Terverifikasi</h2>
                    <span class="od-count">{{ $pemasukanPerJenis->count() }} jenis</span>
                </div>
                <p class="od-muted">Pemasukan dikelompokkan berdasarkan jenis pembayaran.</p>

                @if($pemasukanPerJenis->isNotEmpty())
                    <div class="type-list">
                        @foreach($pemasukanPerJenis as $item)
                            <article class="type-item">
                                <strong>{{ strtoupper($labelJenis[$item->type] ?? str_replace('_', ' ', $item->type)) }}</strong>
                                <span>Rp {{ number_format((float) $item->total, 0, ',', '.') }}</span>
                                <small>{{ $item->jumlah }} transaksi terverifikasi</small>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="od-empty">Belum ada pembayaran yang diverifikasi.</div>
                @endif
            </section>

            {{-- STATUS PEMBAYARAN --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Status Pembayaran</h2>
                </div>
                <p class="od-muted">Jumlah transaksi berdasarkan status verifikasi.</p>

                @if($statusPembayaran->isNotEmpty())
                    <div class="type-list">
                        @foreach($statusPembayaran as $item)
                            <article class="type-item">
                                <strong>{{ strtoupper($labelStatus[$item->status] ?? $item->status) }}</strong>
                                <span>{{ number_format($item->jumlah, 0, ',', '.') }} transaksi</span>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="od-empty">Belum ada data pembayaran.</div>
                @endif
            </section>

            {{-- RIWAYAT PEMBAYARAN --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Riwayat Pembayaran Terbaru</h2>
                    <span class="od-count">{{ $pembayaranTerbaru->count() }} terbaru</span>
                </div>
                <p class="od-muted">Menampilkan maksimal 20 pembayaran terbaru. Total pemasukan hanya menghitung transaksi berstatus verified.</p>

                @if($pembayaranTerbaru->isNotEmpty())
                    <div class="od-table-wrap">
                        <table class="od-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Jenis</th>
                                    <th>Metode</th>
                                    <th>Nominal</th>
                                    <th style="text-align:center;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayaranTerbaru as $payment)
                                    <tr>
                                        <td style="white-space:nowrap;">{{ $payment->created_at ? $payment->created_at->format('d/m/Y') : '-' }}</td>
                                        <td><span class="order-code">{{ $payment->order->code ?? '-' }}</span></td>
                                        <td>{{ $payment->order->contact_name ?? ($payment->order->customer->name ?? '-') }}</td>
                                        <td>
                                            <span class="type-pill {{ $isRental($payment->type) ? 'type-rental' : '' }}">
                                                {{ $labelJenis[$payment->type] ?? strtoupper(str_replace('_', ' ', $payment->type)) }}
                                            </span>
                                        </td>
                                        <td>{{ $labelMetode[$payment->method ?? ''] ?? strtoupper($payment->method ?? '-') }}</td>
                                        <td style="font-weight:bold;white-space:nowrap;">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                        <td style="text-align:center;">
                                            <span class="status-pill status-{{ $payment->status }}">
                                                {{ $labelStatus[$payment->status] ?? ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="od-empty">Belum ada riwayat pembayaran.</div>
                @endif
            </section>

            {{-- RIWAYAT HONORARIUM --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Riwayat Honorarium</h2>
                    <span class="od-count">{{ $honorariumTerbaru->count() }} terbaru</span>
                </div>
                <p class="od-muted">Menampilkan maksimal 20 pembayaran honorarium terbaru.</p>

                @if($honorariumTerbaru->isNotEmpty())
                    <div class="od-table-wrap">
                        <table class="od-table">
                            <thead>
                                <tr>
                                    <th>Tanggal Dibayar</th>
                                    <th>Nama Anggota</th>
                                    <th>Peran</th>
                                    <th>Kode Pesanan</th>
                                    <th>Acara / Paket</th>
                                    <th>Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($honorariumTerbaru as $honor)
                                    <tr>
                                        <td style="white-space:nowrap;">{{ $honor->paid_at ? $honor->paid_at->format('d/m/Y H:i') : '-' }}</td>
                                        <td style="font-weight:bold;">{{ $honor->assignment->user->name ?? '-' }}</td>
                                        <td>{{ ucfirst($honor->assignment->role ?? '-') }}</td>
                                        <td><span class="order-code">{{ $honor->assignment->order->code ?? '-' }}</span></td>
                                        <td>{{ $honor->assignment->order->package->name ?? 'Acara' }}</td>
                                        <td style="font-weight:bold;white-space:nowrap;">Rp {{ number_format((float) $honor->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="od-empty">Belum ada honorarium yang tercatat.</div>
                @endif
            </section>

            <div class="od-actions">
                <a class="od-btn od-btn-maroon" href="{{ route('owner.pesanan.index') }}">Kembali ke Pesanan</a>
                <a class="od-btn od-btn-outline" href="{{ route('dashboard.owner') }}">Kembali ke Beranda</a>
            </div>

        </main>
    </div>
</div>
@endsection