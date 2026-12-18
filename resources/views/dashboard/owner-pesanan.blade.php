@extends('layouts.app')

@section('title', 'Daftar Pesanan - Owner')

@push('styles')
<style>
:root {
    --maroon: #681d25;
    --maroon-dark: #4a1219;
    --gold: #d4af37;
    --cream: #faf6eb;
    --white: #fff;
    --text: #292522;
    --muted: #898176;
    --border: #eee5d5;
}

* {
    box-sizing: border-box;
}

.owner-dashboard {
    background: var(--cream);
    min-height: 100vh;
    color: var(--text);
    font-family: Georgia, serif;
}

/* TOPBAR */
.od-topbar {
    height: 76px;
    background: var(--maroon);
    border-bottom: 3px solid var(--gold);
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 35px;
    position: sticky;
    top: 0;
    z-index: 100;
}

.od-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.od-brand img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    background: white;
    border-radius: 6px;
}

.od-brand small {
    color: var(--gold);
    display: block;
    font-size: 12px;
    letter-spacing: 1px;
}

.od-brand strong {
    font-size: 19px;
    color: white;
}

.od-top-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.od-top-right span {
    font-size: 14px;
    font-weight: bold;
}

.od-logout {
    background: transparent;
    color: white;
    border: 1px solid #b98b8b;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
}

.od-logout:hover {
    background: white;
    color: var(--maroon);
}

/* LAYOUT */
.od-layout {
    display: flex;
    min-height: calc(100vh - 76px);
}

/* SIDEBAR */
.od-sidebar {
    width: 230px;
    flex-shrink: 0;
    background: #fffaf0;
    border-right: 1px solid var(--border);
    padding: 28px 15px;
}

.od-menu-title {
    color: #a49a87;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1.5px;
    margin: 0 14px 20px;
}

.od-menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.od-menu a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px 15px;
    text-decoration: none;
    color: #665e54;
    font-size: 14px;
    border-radius: 10px;
    transition: .2s;
}

.od-menu a:hover,
.od-menu a.active {
    background: var(--maroon);
    color: white;
}

.od-menu-icon {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

/* MAIN */
.od-content {
    flex: 1;
    min-width: 0;
    padding: 32px 35px 45px;
}

/* PAGE HEADING */
.od-page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
}

.od-page-heading h1 {
    color: var(--maroon-dark);
    font-size: 30px;
    margin: 0 0 9px;
    font-weight: bold;
}

.od-page-heading p {
    color: var(--muted);
    font-size: 14px;
    margin: 0;
    line-height: 1.6;
}

.od-eyebrow {
    color: #a57b1d;
    font-size: 12px;
    letter-spacing: 1.5px;
    font-weight: bold;
    margin-bottom: 9px;
}

.od-heading-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--maroon);
    background: #f2e8d3;
    border: 1px solid #e8d9b9;
    padding: 10px 15px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: bold;
    white-space: nowrap;
}

/* ALERT */
.od-alert {
    padding: 14px 18px;
    border-radius: 9px;
    margin-bottom: 17px;
    background: #e8f4e9;
    color: #28643b;
    border-left: 4px solid #4a9a5e;
    font-size: 14px;
}

.od-alert.error {
    background: #f9e9e7;
    color: #842b27;
    border-left-color: #b83d36;
}

/* TABLE PANEL */
.od-panel {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(74,18,21,.045);
    min-width: 0;
}

.od-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}

.od-panel-heading h2 {
    font-size: 23px;
    color: var(--maroon-dark);
    margin: 0;
}

.od-muted {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
    margin: 6px 0 0;
}

.od-count {
    background: #f7efd9;
    color: #896a20;
    padding: 8px 13px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: bold;
}

.od-table-wrap {
    overflow-x: auto;
    margin-top: 20px;
    border: 1px solid #eee8dc;
    border-radius: 10px;
}

.od-table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
}

.od-table th {
    background: #fcf9f2;
    color: var(--maroon-dark);
    padding: 17px 15px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .7px;
    text-align: left;
    white-space: nowrap;
}

.od-table td {
    padding: 18px 15px;
    border-bottom: 1px solid #f0ece5;
    font-size: 14px;
    vertical-align: middle;
}

.od-table tbody tr:hover {
    background: #fdfbf7;
}

.od-table tbody tr:last-child td {
    border-bottom: 0;
}

.order-code {
    color: var(--maroon);
    font-weight: bold;
    white-space: nowrap;
    font-size: 14px;
}

.customer-name {
    display: block;
    font-weight: bold;
    color: #302b29;
    font-size: 14px;
}

.sub-text {
    display: block;
    color: #93887f;
    font-size: 12px;
    margin-top: 5px;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.status-pending_verification {
    background: #fff2d5;
    color: #875d0b;
}

.status-approved {
    background: #e4f3e8;
    color: #27623a;
}

.status-cancelled,
.status-rejected {
    background: #fbe8e5;
    color: #a12f25;
}

.status-completed {
    background: #e8edf5;
    color: #334b70;
}

.status-default {
    background: #f1eee8;
    color: #5c5145;
}

.od-actions {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.od-detail-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    white-space: nowrap;
}

.od-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 10px 13px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: .2s;
    white-space: nowrap;
}

.od-btn:hover {
    transform: translateY(-2px);
    filter: brightness(.95);
}

.od-btn-maroon {
    background: var(--maroon);
    color: white;
}

.od-btn-red {
    background: #b6382e;
    color: white;
}

.od-btn-gold {
    background: #f2e8d3;
    color: var(--maroon-dark);
    border-color: #e0cb96;
}

.od-empty {
    text-align: center;
    padding: 55px 15px !important;
    color: var(--muted);
    font-size: 15px;
}

.od-empty-icon {
    display: block;
    font-size: 35px;
    margin-bottom: 12px;
}

.od-pagination {
    padding-top: 20px;
    margin-top: 18px;
    border-top: 1px solid #eee8dc;
}

/* MODAL */
.owner-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(20,10,9,.62);
}

.owner-modal.is-open {
    display: flex;
}

.owner-modal .modal-panel {
    background: var(--cream);
    width: 100%;
    max-width: 700px;
    max-height: 88vh;
    overflow-y: auto;
    border-radius: 15px;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
    animation: ownerModalIn .18s ease-out;
}

.owner-modal.modal-small .modal-panel {
    max-width: 480px;
}

@keyframes ownerModalIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.owner-modal .modal-header {
    position: sticky;
    top: 0;
    z-index: 2;
    background: var(--maroon);
    color: white;
    padding: 19px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.owner-modal .modal-header h2 {
    font-size: 20px;
    margin: 0;
    color: white;
}

.owner-modal .modal-close {
    border: 0;
    background: transparent;
    color: white;
    font-size: 27px;
    cursor: pointer;
    line-height: 1;
}

.owner-modal .modal-body {
    padding: 22px;
}

.owner-modal .detail-section {
    background: white;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 17px;
    margin-bottom: 14px;
}

.owner-modal .detail-section h3 {
    color: var(--maroon);
    font-size: 16px;
    margin: 0 0 13px;
}

.owner-modal .detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 10px 0;
    border-bottom: 1px solid #f1eee8;
    font-size: 14px;
}

.owner-modal .detail-row:last-child {
    border-bottom: 0;
}

.owner-modal .detail-label {
    color: var(--muted);
    flex: 0 0 125px;
}

.owner-modal .detail-value {
    text-align: right;
    font-weight: bold;
    overflow-wrap: anywhere;
}

.owner-modal .addon-row,
.owner-modal .payment-card {
    padding: 12px 0;
    border-bottom: 1px solid #f1eee8;
    font-size: 14px;
}

.owner-modal .proof-link {
    display: inline-block;
    margin-top: 9px;
    color: var(--maroon);
    font-weight: bold;
    text-decoration: underline;
    font-size: 13px;
}

.owner-modal .modal-footer {
    padding: 0 22px 22px;
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    flex-wrap: wrap;
}

.owner-modal .modal-footer button,
.owner-modal .modal-footer a {
    border: 0;
    border-radius: 8px;
    padding: 11px 16px;
    font-family: inherit;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}

.btn-modal-close {
    background: #eee4d2;
    color: var(--maroon);
}

.btn-modal-submit,
.rental-action-danger {
    background: #b6382e;
    color: white;
}

.rental-action-btn {
    border: 0;
    border-radius: 8px;
    padding: 11px 16px;
    min-height: 40px;
    font-family: inherit;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.rental-action-primary {
    background: var(--maroon);
    color: white;
}

.owner-modal textarea {
    width: 100%;
    min-height: 110px;
    resize: vertical;
    border: 1px solid #d9cdb6;
    border-radius: 9px;
    padding: 12px;
    font: inherit;
    font-size: 14px;
    background: white;
    color: var(--text);
}

.form-hint {
    color: var(--muted);
    font-size: 13px;
    margin: 0 0 10px;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .od-content {
        padding: 25px 20px;
    }
}

@media(max-width: 750px) {
    .od-topbar {
        padding: 0 15px;
    }

    .od-sidebar {
        width: 75px;
        padding: 20px 9px;
    }

    .od-menu-title {
        display: none;
    }

    .od-menu a {
        justify-content: center;
        padding: 15px 5px;
        font-size: 0;
    }

    .od-menu-icon {
        font-size: 19px;
    }

    .od-content {
        padding: 20px 13px;
    }

    .od-page-heading h1 {
        font-size: 25px;
    }

    .od-heading-label {
        display: none;
    }

    .od-panel {
        padding: 17px;
    }
}

@media(max-width: 480px) {
    .od-brand img {
        width: 39px;
        height: 39px;
    }

    .od-brand strong {
        font-size: 15px;
    }

    .od-top-right span {
        display: none;
    }

    .od-logout {
        padding: 8px 12px;
        font-size: 11px;
    }

    .od-panel-heading h2 {
        font-size: 19px;
    }

    .owner-modal {
        padding: 10px;
    }

    .owner-modal .modal-panel {
        max-height: 90vh;
    }

    .owner-modal .modal-body {
        padding: 14px;
    }

    .owner-modal .detail-row {
        gap: 8px;
    }

    .owner-modal .detail-label {
        flex-basis: 95px;
    }
}
</style>
@endpush

@section('content')
<div class="owner-dashboard">

    {{-- HEADER --}}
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

        {{-- SIDEBAR --}}
        <aside class="od-sidebar">
            <p class="od-menu-title">MENU UTAMA</p>

            <nav class="od-menu">
                <a href="{{ route('dashboard.owner') }}"
                   class="{{ request()->routeIs('dashboard.owner') ? 'active' : '' }}">
                    <span class="od-menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('owner.pesanan.index') }}"
                   class="{{ request()->routeIs('owner.pesanan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▤</span>
                    Pesanan
                </a>

                <a href="{{ route('rental.katalog') }}"
                   class="{{ request()->routeIs('rental.katalog') ? 'active' : '' }}">
                    <span class="od-menu-icon">♧</span>
                    Rental
                </a>

                <a href="{{ route('owner.pembayaran.index') }}"
                   class="{{ request()->routeIs('owner.pembayaran.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▣</span>
                    Pembayaran
                </a>

                <a href="{{ route('owner.laporan.index') }}"
                   class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▧</span>
                    Laporan
                </a>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="od-content">

            {{-- JUDUL HALAMAN --}}
            <div class="od-page-heading">
                <div>
                    <div class="od-eyebrow">PANEL MANAJEMEN SANGGAR</div>
                    <h1>Daftar Pesanan</h1>
                    <p>Kelola dan periksa seluruh pesanan yang masuk ke sanggar.</p>
                </div>

                <div class="od-heading-label">
                    ◈ HALAMAN OWNER
                </div>
            </div>

            @if(session('status'))
                <div class="od-alert">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="od-alert error">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- TABEL PESANAN --}}
            <section class="od-panel">

                <div class="od-panel-heading">
                    <h2>Pesanan Masuk</h2>

                    <span class="od-count">
                        {{ $pesanan->total() }} Total Pesanan
                    </span>
                </div>

                <p class="od-muted">
                    Daftar pesanan pelanggan dan status pemesanannya.
                    Klik <b>Export PDF</b> pada tiap baris untuk mengunduh rekap job per pesanan.
                </p>

                <div class="od-table-wrap">
                    <table class="od-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Paket</th>
                                <th>Tanggal Acara</th>
                                <th>Total</th>
                                <th style="text-align:center;">Status</th>
                                <th>Aksi</th>
                                <th style="text-align:center;">Detail &amp; Laporan</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($pesanan as $o)
                            <tr>
                                <td>
                                    <span class="order-code">{{ $o->code }}</span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $o->contact_name ?: ($o->customer->name ?? '-') }}
                                    </span>
                                    <span class="sub-text">
                                        {{ $o->contact_phone ?: ($o->customer->phone ?? '-') }}
                                    </span>
                                </td>

                                <td>{{ $o->package->name ?? 'Rental Mandiri' }}</td>

                                <td>
                                    {{ $o->event_date ? $o->event_date->format('d/m/Y') : '-' }}
                                </td>

                                <td style="font-weight:bold;white-space:nowrap;">
                                    Rp {{ number_format((float)$o->total_amount, 0, ',', '.') }}
                                </td>

                                <td style="text-align:center;">
                                    @php
                                        $labelStatus = [
                                            'pending_verification' => 'Menunggu Verifikasi',
                                            'approved' => 'Disetujui',
                                            'cancelled' => 'Dibatalkan',
                                            'completed' => 'Selesai',
                                            'rejected' => 'Ditolak',
                                        ][$o->status] ?? 'Dalam Proses';
                                    @endphp

                                    <span class="status-pill status-{{ in_array($o->status, ['pending_verification','approved','cancelled','completed','rejected']) ? $o->status : 'default' }}">
                                        {{ $labelStatus }}
                                    </span>
                                </td>

                                <td>
                                    <div class="od-actions">
                                        @if($o->status === 'pending_verification')

                                            @if($o->package_id === null)
                                                <button type="button"
                                                    class="od-btn od-btn-maroon"
                                                    data-order-code="{{ $o->code }}"
                                                    data-payments-url="{{ route('rental.admin.pesanan.pembayaran', $o) }}"
                                                    onclick="openRentalPaymentModal(this)">
                                                    Kelola DP Rental
                                                </button>
                                            @else
                                                <form method="POST"
                                                    action="{{ route('owner.dp.setujui', $o) }}"
                                                    onsubmit="return confirm('Setujui pesanan {{ $o->code }}?')">
                                                    @csrf
                                                    <button type="submit" class="od-btn od-btn-maroon">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <button type="button"
                                                    class="od-btn od-btn-red"
                                                    data-reject-url="{{ route('owner.pesanan.tolak', $o) }}"
                                                    data-order-code="{{ $o->code }}"
                                                    onclick="openRejectModal(this)">
                                                    Tolak
                                                </button>
                                            @endif

                                        @else
                                            <span style="color:#aaa;">—</span>
                                        @endif
                                    </div>
                                </td>

                                <td style="text-align:center;">
                                    <div class="od-detail-actions">
                                        <button type="button"
                                            class="od-btn od-btn-maroon"
                                            onclick="openDetailModal('detail-{{ $o->id }}', '{{ route('owner.pesanan.show', $o) }}', '{{ route('owner.pesanan.pdf', $o) }}')">
                                            Lihat Detail
                                        </button>

                                        <a href="{{ route('owner.pesanan.pdf', $o) }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="od-btn od-btn-gold">
                                            Export PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            {{-- TEMPLATE DETAIL PESANAN --}}
                            <template id="detail-{{ $o->id }}">
                                <div class="detail-section">
                                    <h3>Informasi Pelanggan</h3>

                                    <div class="detail-row">
                                        <span class="detail-label">Nama</span>
                                        <span class="detail-value">{{ $o->contact_name ?: ($o->customer->name ?? '-') }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Nomor HP</span>
                                        <span class="detail-value">{{ $o->contact_phone ?: ($o->customer->phone ?? '-') }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Kode Pesanan</span>
                                        <span class="detail-value">{{ $o->code }}</span>
                                    </div>
                                </div>

                                <div class="detail-section">
                                    <h3>Informasi Acara</h3>

                                    <div class="detail-row">
                                        <span class="detail-label">Paket</span>
                                        <span class="detail-value">{{ $o->package->name ?? 'Rental Mandiri' }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Tanggal</span>
                                        <span class="detail-value">{{ $o->event_date ? $o->event_date->format('d F Y') : '-' }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Waktu</span>
                                        <span class="detail-value">{{ $o->event_time ? substr((string)$o->event_time, 0, 5) : 'Belum ditentukan' }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Lokasi</span>
                                        <span class="detail-value">{{ $o->event_location ?: '-' }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Catatan</span>
                                        <span class="detail-value">{{ $o->notes ?: '-' }}</span>
                                    </div>
                                </div>

                                <div class="detail-section">
                                    <h3>Rincian Biaya</h3>

                                    <div class="detail-row">
                                        <span class="detail-label">Harga Paket</span>
                                        <span class="detail-value">Rp {{ number_format((float)$o->package_price, 0, ',', '.') }}</span>
                                    </div>

                                    @if($o->addons->isNotEmpty())
                                        <div style="padding-top:10px;font-size:14px;font-weight:bold;color:#4a1219;">
                                            Add-on Tambahan
                                        </div>

                                        @foreach($o->addons as $addon)
                                            <div class="addon-row">
                                                <div>{{ $addon->name }}</div>
                                                <strong>Rp {{ number_format((float)$addon->pivot->price_at_order, 0, ',', '.') }}</strong>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="detail-row">
                                            <span class="detail-label">Add-on</span>
                                            <span class="detail-value">Tidak ada</span>
                                        </div>
                                    @endif

                                    <div class="detail-row">
                                        <span class="detail-label">Total Add-on</span>
                                        <span class="detail-value">Rp {{ number_format((float)$o->addons_total, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Minimal DP</span>
                                        <span class="detail-value">Rp {{ number_format((float)$o->min_dp_amount, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">Total Pesanan</span>
                                        <span class="detail-value">Rp {{ number_format((float)$o->total_amount, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="detail-section">
                                    <h3>Informasi Pembayaran</h3>

                                    @forelse($o->payments as $payment)
                                        <div class="payment-card">
                                            <div class="detail-row">
                                                <span class="detail-label">Jenis</span>
                                                <span class="detail-value">{{ strtoupper($payment->type ?? '-') }}</span>
                                            </div>

                                            <div class="detail-row">
                                                <span class="detail-label">Jumlah</span>
                                                <span class="detail-value">Rp {{ number_format((float)$payment->amount, 0, ',', '.') }}</span>
                                            </div>

                                            <div class="detail-row">
                                                <span class="detail-label">Metode</span>
                                                <span class="detail-value">
                                                    {{ [
                                                        'transfer' => 'Transfer Bank',
                                                        'qris' => 'QRIS',
                                                        'ewallet' => 'Dompet Digital',
                                                        'tunai' => 'Tunai',
                                                    ][$payment->payment_method ?? $payment->method ?? ''] ?? ucfirst($payment->payment_method ?? $payment->method ?? '-') }}
                                                </span>
                                            </div>

                                            <div class="detail-row">
                                                <span class="detail-label">Status</span>
                                                <span class="detail-value">
                                                    {{ [
                                                        'pending' => 'Menunggu Verifikasi',
                                                        'verified' => 'Terverifikasi',
                                                        'rejected' => 'Ditolak',
                                                        'paid' => 'Lunas',
                                                    ][$payment->status ?? ''] ?? ucfirst($payment->status ?? '-') }}
                                                </span>
                                            </div>

                                            @if($payment->created_at)
                                                <div class="detail-row">
                                                    <span class="detail-label">Dikirim</span>
                                                    <span class="detail-value">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
                                                </div>
                                            @endif

                                            @if($payment->proof_url)
                                                <a class="proof-link" href="{{ $payment->proof_url }}" target="_blank" rel="noopener">
                                                    Lihat Bukti Pembayaran
                                                </a>
                                            @else
                                                <span class="sub-text">Belum ada bukti pembayaran.</span>
                                            @endif
                                        </div>
                                    @empty
                                        <p style="font-size:14px;color:#6b635b;">Belum ada data pembayaran.</p>
                                    @endforelse
                                </div>
                            </template>

                        @empty
                            <tr>
                                <td colspan="8" class="od-empty">
                                    <span class="od-empty-icon">▤</span>
                                    Belum ada pesanan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="od-pagination">
                    {{ $pesanan->links() }}
                </div>

            </section>
        </main>
    </div>
</div>

{{-- MODAL PEMBAYARAN RENTAL --}}
<div class="owner-modal" id="rentalPaymentModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true">
        <div class="modal-header">
            <h2 id="rentalPaymentModalTitle">Pembayaran Rental</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('rentalPaymentModal')">&times;</button>
        </div>
        <div class="modal-body" id="rentalPaymentModalContent">
            <p style="color:#6b635b;">Memuat pembayaran...</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-close" onclick="closeOwnerModal('rentalPaymentModal')">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL DETAIL PESANAN --}}
<div class="owner-modal" id="detailModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true">
        <div class="modal-header">
            <h2>Detail Pesanan</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('detailModal')">&times;</button>
        </div>
        <div class="modal-body" id="detailModalContent"></div>
        <div class="modal-footer">
            <a id="detailPdfLink" class="btn-modal-close"
               href="#" target="_blank" rel="noopener"
               style="background:#f2e8d3;color:#4a1219;border:1px solid #e0cb96;">
                Export PDF
            </a>
            <a id="detailManageLink" class="btn-modal-close"
               href="#" style="background:#4a1219;color:white;">
                Buka Pengelolaan Pesanan
            </a>
            <button type="button" class="btn-modal-close" onclick="closeOwnerModal('detailModal')">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL TOLAK PESANAN --}}
<div class="owner-modal modal-small" id="rejectModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true">
        <div class="modal-header">
            <h2>Tolak Pesanan</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('rejectModal')">&times;</button>
        </div>

        <form method="POST" id="rejectOrderForm">
            @csrf

            <div class="modal-body">
                <p id="rejectOrderCode" style="font-size:14px;font-weight:bold;color:#4a1219;margin:0 0 12px;"></p>
                <p class="form-hint">Tuliskan alasan penolakan pesanan.</p>

                <textarea name="reason" id="rejectReason"
                    required minlength="5" maxlength="500"
                    placeholder="Contoh: Tanggal acara tidak tersedia."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-close" onclick="closeOwnerModal('rejectModal')">Batal</button>
                <button type="submit" class="btn-modal-submit"
                    onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    Tolak Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function escapeRentalHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function formatRentalMoney(value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
}

async function openRentalPaymentModal(button) {
    const content = document.getElementById('rentalPaymentModalContent');
    const title = document.getElementById('rentalPaymentModalTitle');

    title.textContent = 'Pembayaran Rental - ' + button.dataset.orderCode;
    content.innerHTML = '<p>Memuat pembayaran...</p>';

    openOwnerModal('rentalPaymentModal');

    try {
        const response = await fetch(button.dataset.paymentsUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Gagal memuat pembayaran.');
        }

        renderRentalPayments(data);
    } catch (error) {
        content.innerHTML = '<p style="color:#a12f25;">' +
            escapeRentalHtml(error.message) + '</p>';
    }
}

function renderRentalPayments(data) {
    const content = document.getElementById('rentalPaymentModalContent');
    const order = data.order;
    const payments = data.payments || [];

    let html = `
        <div class="detail-section">
            <h3>Informasi Pesanan</h3>
            <div class="detail-row">
                <span class="detail-label">Kode Pesanan</span>
                <span class="detail-value">${escapeRentalHtml(order.code)}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Rental</span>
                <span class="detail-value">${formatRentalMoney(order.total)}</span>
            </div>
        </div>

        <div class="detail-section">
            <h3>Rincian Pembayaran</h3>`;

    if (payments.length === 0) {
        html += '<p>Belum ada pembayaran rental untuk pesanan ini.</p>';
    }

    payments.forEach(payment => {
        const type = payment.type === 'rental_dp'
            ? 'DP Rental'
            : 'Pelunasan Rental';

        const statusLabels = {
            pending: 'Menunggu Verifikasi',
            verified: 'Terverifikasi',
            rejected: 'Ditolak'
        };

        const methodLabels = {
            transfer: 'Transfer Bank',
            qris: 'QRIS',
            ewallet: 'Dompet Digital',
            tunai: 'Tunai'
        };

        html += `
            <div class="payment-card">
                <div class="detail-row">
                    <span class="detail-label">Jenis</span>
                    <span class="detail-value">${type}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Nominal</span>
                    <span class="detail-value">${formatRentalMoney(payment.amount)}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Metode</span>
                    <span class="detail-value">${escapeRentalHtml(methodLabels[payment.method] || payment.method || '-')}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">${escapeRentalHtml(statusLabels[payment.status] || payment.status)}</span>
                </div>

                ${payment.created_at ? `
                    <div class="detail-row">
                        <span class="detail-label">Dikirim</span>
                        <span class="detail-value">${escapeRentalHtml(payment.created_at)}</span>
                    </div>` : ''}

                ${payment.proof_url ? `
                    <a class="proof-link" href="${escapeRentalHtml(payment.proof_url)}" target="_blank" rel="noopener">
                        Lihat Bukti Pembayaran
                    </a>` : '<p class="form-hint">Belum ada bukti pembayaran.</p>'}

                ${payment.reject_reason ? `
                    <p style="font-size:13px;color:#a12f25;">
                        Alasan penolakan: ${escapeRentalHtml(payment.reject_reason)}
                    </p>` : ''}

                ${payment.status === 'pending' ? `
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;">
                        <button type="button"
                            class="rental-action-btn rental-action-primary"
                            onclick="verifyRentalPayment('${payment.verify_url}', ${payment.id})">
                            Verifikasi
                        </button>

                        <button type="button"
                            class="rental-action-btn rental-action-danger"
                            onclick="rejectRentalPayment('${payment.reject_url}', ${payment.id})">
                            Tolak
                        </button>
                    </div>

                    <div id="rental-reject-${payment.id}" style="display:none;margin-top:12px;">
                        <textarea id="rental-reason-${payment.id}"
                            minlength="5" maxlength="500"
                            placeholder="Tuliskan alasan penolakan (minimal 5 karakter)"></textarea>

                        <button type="button"
                            class="rental-action-btn rental-action-primary"
                            style="margin-top:8px;"
                            onclick="submitRentalRejection('${payment.reject_url}', ${payment.id})">
                            Kirim Penolakan
                        </button>
                    </div>` : ''}
            </div>`;
    });

    html += '</div>';
    content.innerHTML = html;
}

function rentalCsrfToken() {
    return document.querySelector('#rejectOrderForm input[name="_token"]')?.value || '';
}

async function verifyRentalPayment(url, paymentId) {
    if (!confirm('Verifikasi pembayaran rental ini?')) return;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': rentalCsrfToken()
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Verifikasi gagal.');
        }

        alert(data.message || 'Pembayaran berhasil diverifikasi.');
        await refreshCurrentRentalModal();

    } catch (error) {
        alert(error.message);
    }
}

function rejectRentalPayment(url, paymentId) {
    const box = document.getElementById('rental-reject-' + paymentId);

    if (box) {
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
    }
}

async function submitRentalRejection(url, paymentId) {
    const reason = document.getElementById('rental-reason-' + paymentId)?.value.trim() || '';

    if (reason.length < 5) {
        alert('Alasan penolakan minimal 5 karakter.');
        return;
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': rentalCsrfToken()
            },
            body: JSON.stringify({ reason })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Penolakan gagal.');
        }

        alert(data.message || 'Pembayaran berhasil ditolak.');
        await refreshCurrentRentalModal();

    } catch (error) {
        alert(error.message);
    }
}

async function refreshCurrentRentalModal() {
    const title = document.getElementById('rentalPaymentModalTitle').textContent;

    const button = Array.from(document.querySelectorAll('[data-payments-url]'))
        .find(item => title.includes(item.dataset.orderCode));

    if (button) {
        await openRentalPaymentModal(button);
    }
}

function openDetailModal(templateId, manageUrl, pdfUrl) {
    const template = document.getElementById(templateId);
    const content = document.getElementById('detailModalContent');

    if (!template || !content) return;

    content.replaceChildren(template.content.cloneNode(true));

    const manageLink = document.getElementById('detailManageLink');

    if (manageLink) {
        manageLink.href = manageUrl || '#';
    }

    const pdfLink = document.getElementById('detailPdfLink');

    if (pdfLink) {
        pdfLink.href = pdfUrl || '#';
    }

    openOwnerModal('detailModal');
}

function openRejectModal(button) {
    const form = document.getElementById('rejectOrderForm');
    const reason = document.getElementById('rejectReason');
    const code = document.getElementById('rejectOrderCode');

    form.action = button.dataset.rejectUrl;
    reason.value = '';
    code.textContent = 'Kode pesanan: ' + button.dataset.orderCode;

    openOwnerModal('rejectModal');

    setTimeout(() => reason.focus(), 50);
}

function openOwnerModal(id) {
    const modal = document.getElementById(id);

    if (!modal) return;

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeOwnerModal(id) {
    const modal = document.getElementById(id);

    if (!modal) return;

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');

    if (!document.querySelector('.owner-modal.is-open')) {
        document.body.style.overflow = '';
    }
}

document.querySelectorAll('.owner-modal').forEach(modal => {
    modal.addEventListener('click', event => {
        if (event.target === modal) {
            closeOwnerModal(modal.id);
        }
    });
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        document.querySelectorAll('.owner-modal.is-open').forEach(modal => {
            closeOwnerModal(modal.id);
        });
    }
});
</script>
@endsection