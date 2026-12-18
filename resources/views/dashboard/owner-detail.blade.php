@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code . ' - Owner')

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
.od-page-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:25px;flex-wrap:wrap}
.od-page-heading h1{color:var(--maroon-dark);font-size:30px;margin:0 0 9px;font-weight:bold}
.od-page-heading p{color:var(--muted);font-size:14px;margin:0;line-height:1.6}
.od-eyebrow{color:#a57b1d;font-size:12px;letter-spacing:1.5px;font-weight:bold;margin-bottom:9px}
.od-heading-actions{display:flex;gap:9px;flex-wrap:wrap}
.od-alert{padding:14px 18px;border-radius:9px;margin-bottom:17px;background:#e8f4e9;color:#28643b;border-left:4px solid #4a9a5e;font-size:14px}
.od-alert.error{background:#f9e9e7;color:#842b27;border-left-color:#b83d36}

.od-panel{background:#fff;border:1px solid var(--border);border-radius:14px;padding:22px;box-shadow:0 4px 15px rgba(74,18,21,.045);min-width:0;margin-bottom:22px}
.od-panel-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:6px}
.od-panel-heading h2{font-size:22px;color:var(--maroon-dark);margin:0}
.od-muted{color:var(--muted);font-size:13px;line-height:1.7;margin:6px 0 0}
.od-count{background:#f7efd9;color:#896a20;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:bold}

/* BARIS DETAIL */
.detail-list{margin-top:14px}
.detail-row{display:flex;justify-content:space-between;align-items:flex-start;gap:15px;padding:13px 0;border-bottom:1px solid #f1eee8;font-size:14px}
.detail-row:last-child{border-bottom:0}
.detail-label{color:var(--muted);flex:0 0 150px}
.detail-value{text-align:right;font-weight:bold;overflow-wrap:anywhere}
.money-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-top:16px}
.money-item{background:#fcf9f2;border:1px solid #eee8dc;border-radius:12px;padding:16px}
.money-item small{display:block;color:var(--muted);font-size:12px;margin-bottom:7px}
.money-item strong{font-size:19px;color:var(--maroon-dark)}

.addon-list{margin-top:14px;padding:16px;border:1px solid #eee8dc;border-radius:12px;background:#fcf9f2}
.addon-list h3{margin:0 0 8px;font-size:15px;color:var(--maroon)}
.addon-item{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid #eee8dc;font-size:14px}
.addon-item:last-child{border-bottom:0}
.addon-item strong{color:var(--maroon);white-space:nowrap}

/* STATUS & TIPE */
.status-pill{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:30px;font-size:11px;font-weight:bold;white-space:nowrap;background:#f1eee8;color:#5c5145}
.status-pending,.status-pending_verification{background:#fff2d5;color:#875d0b}
.status-verified,.status-approved{background:#e4f3e8;color:#27623a}
.status-rejected,.status-cancelled{background:#fbe8e5;color:#a12f25}
.status-completed{background:#e8edf5;color:#334b70}
.type-pill{display:inline-block;padding:6px 11px;border-radius:7px;font-size:11px;font-weight:bold;white-space:nowrap;background:#f1eee8;color:#5c5145}
.type-rental{background:#e8edf5;color:#334b70}

/* RENTAL */
.rental-item{border:1px solid #eee8dc;border-radius:12px;padding:16px;margin-top:14px;background:#fff}
.rental-item h3{margin:0 0 10px;font-size:17px;color:var(--maroon-dark)}
.rental-meta{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;font-size:13px;color:var(--muted)}
.rental-meta b{color:var(--text)}
.history{padding:12px 14px;margin-top:10px;background:#faf6f1;border:1px solid #eee4d9;border-radius:10px;font-size:13px}
.history .sub-text{margin-top:4px}
.sub-text{display:block;color:#93887f;font-size:12px;margin-top:5px}
.return-form hr{border:0;border-top:1px solid #eee8dc;margin:24px 0}
.return-form h3{color:var(--maroon-dark);font-size:18px;margin:0 0 6px}
.return-box{border:1px solid #eee8dc;border-radius:12px;padding:16px;margin-top:14px;background:#fcf9f2}
.return-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:10px 0}
.field label{display:block;font-size:13px;font-weight:bold;color:#493b37;margin:0 0 6px}
.field input,.field select,.field textarea{width:100%;padding:11px 13px;border:1px solid #d9cdb6;border-radius:9px;background:#fff;font:inherit;font-size:14px;color:var(--text)}
.field input:focus,.field select:focus{outline:none;border-color:var(--maroon);box-shadow:0 0 0 3px rgba(104,29,37,.10)}

/* PEMBAYARAN */
.od-table-wrap{overflow-x:auto;margin-top:18px;border:1px solid #eee8dc;border-radius:10px}
.od-table{width:100%;min-width:760px;border-collapse:collapse}
.od-table th{background:#fcf9f2;color:var(--maroon-dark);padding:15px;font-size:12px;text-transform:uppercase;letter-spacing:.7px;text-align:left;white-space:nowrap}
.od-table td{padding:16px 15px;border-bottom:1px solid #f0ece5;font-size:14px;vertical-align:top}
.od-table tbody tr:last-child td{border-bottom:0}
.proof-link{color:var(--maroon);font-weight:bold;text-decoration:underline;font-size:13px}
.pay-actions{display:flex;flex-direction:column;gap:8px;min-width:230px}
.pay-actions form{display:flex;gap:7px;flex-wrap:wrap}
.pay-actions input[name="reason"]{flex:1;min-width:130px;padding:9px 11px;border:1px solid #d9cdb6;border-radius:8px;font:inherit;font-size:13px}

/* TOMBOL */
.od-btn{display:inline-flex;justify-content:center;align-items:center;padding:10px 14px;border-radius:8px;font-family:inherit;font-size:12px;font-weight:bold;text-decoration:none;cursor:pointer;border:1px solid transparent;transition:.2s;white-space:nowrap}
.od-btn:hover{transform:translateY(-2px);filter:brightness(.95)}
.od-btn-maroon{background:var(--maroon);color:#fff}
.od-btn-red{background:#b6382e;color:#fff}
.od-btn-outline{background:#fff;color:var(--maroon);border-color:#e0d3b8}
.od-btn-gold{background:#f2e8d3;color:var(--maroon-dark);border-color:#e0cb96}
.od-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}
.od-empty{text-align:center;padding:35px 15px;color:var(--muted);font-size:14px;background:#fcf9f2;border-radius:10px;margin-top:16px}
.korlap-box{margin-top:14px;padding:16px;background:#fcf9f2;border:1px solid #eee8dc;border-radius:12px;font-size:14px}
.korlap-form{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin-top:16px}
.korlap-form .field{flex:1;min-width:220px}

@media(max-width:1100px){.od-content{padding:25px 20px}}
@media(max-width:750px){
 .od-topbar{padding:0 15px}.od-sidebar{width:75px;padding:20px 9px}.od-menu-title{display:none}
 .od-menu a{justify-content:center;padding:15px 5px;font-size:0}.od-menu-icon{font-size:19px}
 .od-content{padding:20px 13px}.od-page-heading h1{font-size:25px}.od-panel{padding:17px}
 .money-grid{grid-template-columns:1fr}.return-row{grid-template-columns:1fr}
 .detail-label{flex-basis:105px}
}
@media(max-width:480px){.od-top-right span{display:none}.od-brand strong{font-size:15px}}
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
    $labelBayar = [
        'pending'  => 'Menunggu Verifikasi',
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
                    <h1>Pesanan {{ $order->code }}</h1>
                    <p>Detail pesanan, pembayaran, dan penugasan.</p>
                </div>

                <div class="od-heading-actions">
                    <a href="{{ route('owner.pesanan.index') }}" class="od-btn od-btn-outline">← Daftar Pesanan</a>
                    <a href="{{ route('owner.pesanan.pdf', $order) }}" target="_blank" class="od-btn od-btn-gold">Export PDF</a>
                    <a href="{{ route('owner.pembayaran.index') }}" class="od-btn od-btn-maroon">Verifikasi Pembayaran</a>
                </div>
            </div>

            @if(session('status') || session('success'))
                <div class="od-alert">{{ session('success') ?? session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="od-alert error">{{ $errors->first() }}</div>
            @endif

            {{-- DETAIL PESANAN --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Detail Pesanan</h2>
                    <span class="status-pill status-{{ $order->status }}">
                        {{ $labelOrder[$order->status] ?? str_replace('_', ' ', ucfirst($order->status)) }}
                    </span>
                </div>

                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-label">Pelanggan</span>
                        <span class="detail-value">{{ $order->customer->name }}</span>
                    </div>

                    @if($order->package)
                        <div class="detail-row">
                            <span class="detail-label">Paket</span>
                            <span class="detail-value">{{ $order->package->name }}</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Tanggal</span>
                            <span class="detail-value">
                                {{ $order->event_date ? \Carbon\Carbon::parse($order->event_date)->format('d F Y') : '-' }}
                                ·
                                {{ $order->event_time ? substr((string) $order->event_time, 0, 5) : 'Jam belum ditentukan' }}
                            </span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Lokasi</span>
                            <span class="detail-value">{{ $order->event_location ?: '-' }}</span>
                        </div>
                    @else
                        <div class="detail-row">
                            <span class="detail-label">Jenis pesanan</span>
                            <span class="detail-value">Rental Mandiri</span>
                        </div>
                    @endif

                    <div class="detail-row">
                        <span class="detail-label">Catatan</span>
                        <span class="detail-value">{{ $order->notes ?: '-' }}</span>
                    </div>
                </div>

                @if($order->addons->isNotEmpty())
                    <div class="addon-list">
                        <h3>Add-on Tambahan</h3>
                        @foreach($order->addons as $addon)
                            <div class="addon-item">
                                <span>{{ $addon->name }}</span>
                                <strong>Rp {{ number_format((float) $addon->pivot->price_at_order, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="money-grid">
                    <div class="money-item">
                        <small>Total</small>
                        <strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="money-item">
                        <small>Sudah dibayar</small>
                        <strong>Rp {{ number_format($dibayar, 0, ',', '.') }}</strong>
                    </div>
                    <div class="money-item">
                        <small>Sisa</small>
                        <strong>Rp {{ number_format($sisa, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </section>

            {{-- DETAIL DAN PENGEMBALIAN RENTAL --}}
            @if($order->package_id === null && $order->rentals->isNotEmpty())
                <section class="od-panel">
                    <div class="od-panel-heading">
                        <h2>Detail Rental dan Pengembalian</h2>
                        <span class="od-count">{{ $order->rentals->count() }} barang</span>
                    </div>

                    <p class="od-muted">
                        Catat jumlah barang berdasarkan kondisi saat dikembalikan.
                        Barang rusak dan hilang akan mengurangi stok rental.
                    </p>

                    @foreach($order->rentals as $rental)
                        @php
                            $sudahKembali = (int) $rental->returns->sum('quantity');
                            $sisaKembali = max(
                                (int) $rental->quantity - $sudahKembali,
                                0
                            );

                            $namaBarang = $rental->item_name_snapshot
                                ?? $rental->inventoryItem?->name
                                ?? 'Barang tidak diketahui';
                        @endphp

                        <div class="rental-item">
                            <h3>{{ $namaBarang }}</h3>

                            <div class="rental-meta">
                                <div>Jumlah disewa: <b>{{ $rental->quantity }}</b></div>
                                <div>
                                    Periode:
                                    <b>
                                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}
                                        –
                                        {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                                    </b>
                                </div>
                                <div>Sudah direkonsiliasi: <b>{{ $sudahKembali }}</b> dari {{ $rental->quantity }}</div>
                                <div>Belum direkonsiliasi: <b>{{ $sisaKembali }}</b></div>
                            </div>

                            @foreach($rental->returns as $return)
                                <div class="history">
                                    <b>{{ ucfirst($return->condition) }}</b> · Jumlah: {{ $return->quantity }}
                                    <span class="sub-text">
                                        Dicatat oleh {{ $return->returnedBy->name ?? '-' }} ·
                                        {{ $return->returned_at ? \Carbon\Carbon::parse($return->returned_at)->format('d/m/Y H:i') : '-' }}
                                    </span>
                                    @if($return->notes)
                                        <span class="sub-text">Catatan: {{ $return->notes }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- FORM PENCATATAN PENGEMBALIAN --}}
                    @if(
                        $order->status === 'approved' &&
                        $order->rentals->contains(fn ($r) => (int) $r->returns->sum('quantity') < (int) $r->quantity)
                    )
                        <form method="POST" action="{{ route('owner.rental-returns.store', $order) }}" class="return-form">
                            @csrf
                            <hr>
                            <h3>Catat Pengembalian Barang</h3>
                            <p class="od-muted" style="margin-top:0;">
                                Isi jumlah pada kondisi yang sesuai. Kosongkan jika tidak ada barang dalam kondisi tersebut.
                            </p>

                            @php $rentalIndex = 0; @endphp

                            @foreach($order->rentals as $rental)
                                @php
                                    $sudahKembali = (int) $rental->returns->sum('quantity');
                                    $sisaKembali = max((int) $rental->quantity - $sudahKembali, 0);
                                    $namaBarang = $rental->inventoryItem?->name ?? $rental->item_name_snapshot;
                                @endphp

                                @if($sisaKembali > 0)
                                    <div class="return-box">
                                        <b>{{ $namaBarang }}</b>
                                        <span class="sub-text">Sisa yang belum direkonsiliasi: {{ $sisaKembali }}</span>

                                        @foreach(['baik' => 'Baik', 'rusak' => 'Rusak', 'hilang' => 'Hilang'] as $condition => $label)
                                            @php $index = $rentalIndex * 3 + $loop->index; @endphp

                                            <div class="return-row">
                                                <div class="field">
                                                    <label>{{ $label }}</label>
                                                    <input type="hidden" name="returns[{{ $index }}][order_rental_id]" value="{{ $rental->id }}">
                                                    <input type="hidden" name="returns[{{ $index }}][condition]" value="{{ $condition }}">
                                                    <input type="number"
                                                           name="returns[{{ $index }}][quantity]"
                                                           min="1" max="{{ $sisaKembali }}"
                                                           placeholder="Jumlah {{ strtolower($label) }}">
                                                </div>

                                                <div class="field">
                                                    <label>Catatan {{ strtolower($label) }}</label>
                                                    <input type="text"
                                                           name="returns[{{ $index }}][notes]"
                                                           maxlength="1000"
                                                           placeholder="Opsional">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @php $rentalIndex++; @endphp
                            @endforeach

                            <div class="od-actions">
                                <button type="submit" class="od-btn od-btn-maroon"
                                        onclick="return confirm('Simpan pencatatan pengembalian barang ini?')">
                                    Simpan Pengembalian
                                </button>
                            </div>
                        </form>
                    @elseif($order->status === 'completed')
                        <div class="od-alert" style="margin-top:18px;margin-bottom:0;">
                            Seluruh barang rental sudah direkonsiliasi. Pesanan telah selesai.
                        </div>
                    @else
                        <p class="od-muted">Pengembalian dapat dicatat setelah pesanan disetujui.</p>
                    @endif
                </section>
            @endif

            {{-- RIWAYAT PEMBAYARAN --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Riwayat Pembayaran</h2>
                    <span class="od-count">{{ $order->payments->count() }} transaksi</span>
                </div>

                @if($order->payments->isNotEmpty())
                    <div class="od-table-wrap">
                        <table class="od-table">
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Metode</th>
                                    <th>Nominal</th>
                                    <th style="text-align:center;">Status</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($order->payments as $p)
                                @php $isRental = in_array($p->type, ['rental_dp', 'rental_pelunasan'], true); @endphp
                                <tr>
                                    <td>
                                        <span class="type-pill {{ $isRental ? 'type-rental' : '' }}">
                                            {{ $labelJenis[$p->type] ?? strtoupper($p->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $labelMetode[$p->method ?? ''] ?? ucfirst($p->method ?? '-') }}</td>
                                    <td style="font-weight:bold;white-space:nowrap;">
                                        Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                                    </td>
                                    <td style="text-align:center;">
                                        <span class="status-pill status-{{ $p->status }}">
                                            {{ $labelBayar[$p->status] ?? ucfirst($p->status) }}
                                        </span>
                                        @if($p->status === 'rejected' && !empty($p->reject_reason))
                                            <span class="sub-text">{{ $p->reject_reason }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($p->proof_path)
                                            <a class="proof-link" target="_blank" rel="noopener" href="{{ $p->proof_url }}">Lihat Bukti</a>
                                        @else
                                            <span class="sub-text">Belum ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($p->status === 'pending' && $p->type === 'dp')
                                            <div class="pay-actions">
                                                <form method="POST" action="{{ route('owner.dp.setujui', $order) }}">
                                                    @csrf
                                                    <button class="od-btn od-btn-maroon"
                                                            onclick="return confirm('Setujui bukti DP ini?')">Setujui DP</button>
                                                </form>
                                                <form method="POST" action="{{ route('owner.dp.tolak', $order) }}">
                                                    @csrf
                                                    <input name="reason" required placeholder="Alasan penolakan">
                                                    <button class="od-btn od-btn-red">Tolak DP</button>
                                                </form>
                                            </div>

                                        @elseif($p->status === 'pending' && $p->type === 'pelunasan')
                                            <div class="pay-actions">
                                                <form method="POST" action="{{ route('owner.pelunasan.verifikasi', $p) }}">
                                                    @csrf
                                                    <button class="od-btn od-btn-maroon">Verifikasi Pelunasan</button>
                                                </form>
                                                <form method="POST" action="{{ route('owner.pelunasan.tolak', $p) }}">
                                                    @csrf
                                                    <input name="reason" required placeholder="Alasan penolakan">
                                                    <button class="od-btn od-btn-red">Tolak Pelunasan</button>
                                                </form>
                                            </div>

                                        @elseif($p->status === 'pending' && $isRental)
                                            <a class="od-btn od-btn-outline" href="{{ route('owner.pembayaran.index', ['jenis' => 'rental']) }}">
                                                Verifikasi di halaman Pembayaran
                                            </a>

                                        @else
                                            <span style="color:#aaa;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="od-empty">Belum ada pembayaran.</div>
                @endif
            </section>

            {{-- PENUGASAN KORLAP DAN HONORARIUM UNTUK PESANAN ACARA --}}
            @if($order->package_id !== null)
                <section class="od-panel">
                    <div class="od-panel-heading">
                        <h2>Penugasan Korlap</h2>
                    </div>

                    @php
                        $korlapAktif = $order->assignments->first(
                            fn ($a) => $a->role === 'korlap'
                                && in_array($a->status, ['diterima', 'ditawarkan'])
                        );
                    @endphp

                    <div class="korlap-box">
                        @if($korlapAktif)
                            Korlap: <b>{{ $korlapAktif->user->name ?? '-' }}</b> ({{ $korlapAktif->status }})
                        @else
                            Belum ada Korlap yang ditugaskan.
                        @endif
                    </div>

                    @if($korlapAktif)
                        {{-- Korlap sudah ditugaskan: form pemilihan disembunyikan --}}
                    @elseif($order->status === 'approved')
                        <form method="POST" action="{{ route('owner.korlap.tugaskan', $order) }}" class="korlap-form">
                            @csrf
                            <div class="field">
                                <label for="korlap_id">Pilih Korlap yang tersedia</label>
                                <select name="korlap_id" id="korlap_id" required>
                                    <option value="">-- Pilih Korlap --</option>
                                    @foreach($korlapTersedia as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="od-btn od-btn-maroon" style="padding:12px 18px;">Tugaskan Korlap</button>
                        </form>
                    @else
                        <p class="od-muted">Korlap dapat ditugaskan setelah DP disetujui.</p>
                    @endif

                    <div class="od-actions">
                        <a href="{{ route('owner.honorarium.index', $order->id) }}" class="od-btn od-btn-maroon">
                            Kelola Honorarium
                        </a>
                    </div>
                </section>
            @endif

        </main>
    </div>
</div>
@endsection