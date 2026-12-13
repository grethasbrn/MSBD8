@extends('layouts.app')

@section('title', 'Dashboard Owner - Sanggar Tri Arga')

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

* { box-sizing: border-box; }

.owner-dashboard {
    background: var(--cream);
    min-height: 100vh;
    color: var(--text);
    font-family: Georgia, serif;
}

/* HEADER */
.od-topbar {
    height: 76px;
    background: var(--maroon);
    border-bottom: 3px solid var(--gold);
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 35px;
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

/* WELCOME */
.od-welcome {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #681d25, #852b32);
    color: white;
    border-radius: 15px;
    padding: 36px 32px;
    min-height: 185px;
    display: flex;
    align-items: center;
    margin-bottom: 25px;
}

.od-welcome-content {
    position: relative;
    z-index: 2;
}

.od-eyebrow {
    color: #f1d47b;
    font-size: 12px;
    letter-spacing: 2px;
    font-weight: bold;
    margin-bottom: 13px;
}

.od-welcome h1 {
    color: white;
    font-size: clamp(25px, 3vw, 37px);
    margin: 0 0 12px;
    line-height: 1.2;
}

.od-welcome p {
    color: #f4e5df;
    font-size: 14px;
    margin: 0;
    line-height: 1.6;
}

.od-decoration {
    position: absolute;
    right: 55px;
    top: 15px;
    font-size: 115px;
    color: rgba(222, 177, 100, .13);
}

/* ALERT */
.od-alert {
    padding: 14px 18px;
    border-radius: 9px;
    margin-bottom: 17px;
    background: #e8f4e9;
    color: #28643b;
    border-left: 4px solid #4a9a5e;
    font-size: 13px;
}

.od-alert.error {
    background: #f9e9e7;
    color: #842b27;
    border-left-color: #b83d36;
}

/* SECTION TITLE */
.od-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 25px 0 15px;
    gap: 12px;
}

.od-section-heading h2 {
    font-size: 23px;
    color: var(--maroon-dark);
    margin: 0;
}

.od-section-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 6px 0 0;
}

/* STATISTICS */
.od-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.od-stat {
    background: white;
    border: 1px solid var(--border);
    border-radius: 13px;
    padding: 20px 17px;
    min-height: 132px;
    box-shadow: 0 4px 14px rgba(74,18,21,.045);
    display: flex;
    align-items: center;
    gap: 13px;
    transition: .25s;
}

.od-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(74,18,21,.10);
}

.od-stat-icon {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 20px;
    background: #f5e8e8;
    color: var(--maroon);
}

.od-stat:nth-child(2) .od-stat-icon {
    background: #eae9f1;
    color: #44456d;
}

.od-stat:nth-child(3) .od-stat-icon {
    background: #e7f0e7;
    color: #557a59;
}

.od-stat-info { min-width: 0; }

.od-stat-label {
    color: #898176;
    font-size: 12px;
    line-height: 1.5;
    display: block;
}

.od-stat-value {
    display: block;
    font-size: 29px;
    font-weight: bold;
    color: var(--maroon-dark);
    margin: 5px 0;
}

.od-stat-note {
    color: #aaa195;
    font-size: 10px;
}

/* DASHBOARD COLUMNS */
.od-dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(280px, .85fr);
    gap: 18px;
    margin-top: 25px;
    align-items: stretch;
}

/* PANEL */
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
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}

.od-panel-heading h3 {
    font-size: 21px;
    color: var(--maroon-dark);
    margin: 0;
}

.od-muted {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.od-count {
    background: #f7efd9;
    color: #896a20;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: bold;
}

/* NOTIFICATIONS */
.od-notif-list { margin-top: 15px; }

.od-notif {
    display: flex;
    gap: 12px;
    padding: 16px 2px;
    border-top: 1px solid #f0eadf;
}

.od-notif-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--gold);
    flex-shrink: 0;
    margin-top: 5px;
}

.od-notif-content { min-width: 0; }

.od-notif-content strong {
    color: var(--maroon-dark);
    font-size: 13px;
    line-height: 1.5;
}

.od-notif-content p {
    font-size: 12px;
    color: #71695f;
    line-height: 1.6;
    margin: 6px 0;
}

.od-notif-date {
    font-size: 10px;
    color: #aaa195;
}

.od-new {
    color: #a57b1d;
    font-size: 10px;
    font-weight: bold;
    margin-left: 5px;
}

.od-empty {
    color: var(--muted);
    font-size: 13px;
    padding: 20px 0;
}

/* PHOTO CARD */
.od-photo-card {
    min-height: 390px;
    border-radius: 14px;
    overflow: hidden;
    position: relative;
    background:
        linear-gradient(to top, rgba(55, 9, 17, .88), rgba(74, 18, 25, .15)),
        url('{{ asset('images/dashboard-sanggar.jpg') }}') center/cover no-repeat,
        var(--maroon);
    display: flex;
    align-items: flex-end;
    padding: 27px;
    box-shadow: 0 5px 18px rgba(74,18,21,.10);
}

.od-photo-content {
    position: relative;
    z-index: 2;
    color: white;
}

.od-photo-content span {
    color: #f1d47b;
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: bold;
}

.od-photo-content h3 {
    font-size: 25px;
    line-height: 1.3;
    margin: 12px 0;
    color: white;
}

.od-photo-content p {
    color: #f5e8e3;
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
}

/* EVENT */
.od-item {
    padding: 16px 0;
    border-top: 1px solid #eee8dc;
}

.od-item strong {
    color: var(--maroon-dark);
    font-size: 13px;
}

.od-item-meta {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
    margin-top: 6px;
}

.od-item-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 12px;
}

.od-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 9px 13px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 11px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: .2s;
}

.od-btn:hover { transform: translateY(-2px); }

.od-btn-gold {
    background: var(--gold);
    color: #292522;
}

.od-btn-navy {
    background: #24364c;
    color: white;
}

/* QUICK ACTION */
.od-quick-actions {
    background: var(--maroon);
    border-radius: 14px;
    padding: 23px;
    margin-top: 22px;
    color: white;
}

.od-quick-actions h3 {
    color: #f1d47b;
    font-size: 21px;
    margin: 0 0 7px;
}

.od-quick-actions p {
    color: #ead9d5;
    font-size: 12px;
    margin: 0 0 15px;
}

.od-quick-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .od-content { padding: 25px 20px; }
    .od-stats { grid-template-columns: repeat(2, 1fr); }
    .od-dashboard-grid { grid-template-columns: 1fr; }
    .od-photo-card { min-height: 280px; }
}

@media(max-width: 750px) {
    .od-topbar { padding: 0 15px; }

    .od-sidebar {
        width: 75px;
        padding: 20px 9px;
    }

    .od-menu-title { display: none; }

    .od-menu a {
        justify-content: center;
        padding: 15px 5px;
        font-size: 0;
    }

    .od-menu-icon { font-size: 19px; }

    .od-content { padding: 20px 13px; }

    .od-welcome {
        padding: 25px 20px;
        min-height: 160px;
    }

    .od-decoration {
        right: 10px;
        font-size: 80px;
    }
}

@media(max-width: 480px) {
    .od-brand img {
        width: 39px;
        height: 39px;
    }

    .od-brand strong { font-size: 15px; }
    .od-top-right span { display: none; }

    .od-logout {
        padding: 8px 12px;
        font-size: 11px;
    }

    .od-stats { gap: 9px; }

    .od-stat {
        padding: 13px 10px;
        gap: 8px;
        min-height: 105px;
    }

    .od-stat-icon {
        width: 32px;
        height: 32px;
        font-size: 15px;
    }

    .od-stat-value { font-size: 23px; }
    .od-stat-label { font-size: 10px; }
    .od-stat-note { font-size: 9px; }
    .od-panel { padding: 16px; }
    .od-panel-heading h3 { font-size: 18px; }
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

                {{-- MENU HONORARIUM --}}
                <a href="{{ route('owner.honorarium.daftar') }}"
                   class="{{ request()->routeIs('owner.honorarium.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">♙</span>
                    Honorarium
                </a>

                {{-- MENU PEMINJAMAN BARANG --}}
                <a href="{{ route('owner.peminjaman.index') }}"
                   class="{{ request()->routeIs('owner.peminjaman.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">⇄</span>
                    Peminjaman
                </a>

                <a href="{{ route('owner.barang.index') }}"
                   class="{{ request()->routeIs('owner.barang.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▨</span>
                    Data Barang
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

            {{-- WELCOME --}}
            <section class="od-welcome">
                <div class="od-welcome-content">
                    <div class="od-eyebrow">
                        PANEL MANAJEMEN SANGGAR
                    </div>

                    <h1>Selamat datang, Owner Sanggar!</h1>

                    <p>
                        Kelola pesanan, rental, dan kegiatan sanggar dengan mudah.
                    </p>
                </div>

                <div class="od-decoration">✦</div>
            </section>

            {{-- STATISTIK --}}
            <div class="od-section-heading">
                <div>
                    <h2>Ringkasan Sanggar</h2>
                    <p>Pantau aktivitas dan kondisi sanggar.</p>
                </div>
            </div>

            <section class="od-stats">

                <article class="od-stat">
                    <div class="od-stat-icon">▦</div>
                    <div class="od-stat-info">
                        <span class="od-stat-label">Total Pesanan</span>
                        <strong class="od-stat-value">
                            {{ number_format($ringkasan['total_pesanan']) }}
                        </strong>
                        <span class="od-stat-note">
                            Seluruh pesanan tercatat
                        </span>
                    </div>
                </article>

                <article class="od-stat">
                    <div class="od-stat-icon">♫</div>
                    <div class="od-stat-info">
                        <span class="od-stat-label">Pesanan Aktif</span>
                        <strong class="od-stat-value">
                            {{ number_format($ringkasan['pesanan_aktif']) }}
                        </strong>
                        <span class="od-stat-note">
                            Dalam proses
                        </span>
                    </div>
                </article>

                <article class="od-stat">
                    <div class="od-stat-icon">◷</div>
                    <div class="od-stat-info">
                        <span class="od-stat-label">Acara Mendatang</span>
                        <strong class="od-stat-value">
                            {{ number_format($ringkasan['acara_mendatang']) }}
                        </strong>
                        <span class="od-stat-note">
                            Jadwal tersedia
                        </span>
                    </div>
                </article>

            </section>

            {{-- AKTIVITAS DAN FOTO --}}
            <section class="od-dashboard-grid">

                <div class="od-panel">
                    <div class="od-panel-heading">
                        <h3>Aktivitas Terbaru</h3>

                        <span class="od-count">
                            {{ $notifikasi->whereNull('read_at')->count() }}
                            belum dibaca
                        </span>
                    </div>

                    <p class="od-muted">
                        Informasi terbaru terkait aktivitas sanggar.
                    </p>

                    <div class="od-notif-list">
                        @forelse($notifikasi->take(5) as $notif)
                            <article class="od-notif">
                                <span class="od-notif-dot"></span>

                                <div class="od-notif-content">
                                    <strong>{{ $notif->title }}</strong>

                                    @if(!$notif->read_at)
                                        <span class="od-new">BARU</span>
                                    @endif

                                    <p>{{ $notif->body }}</p>

                                    <span class="od-notif-date">
                                        {{ $notif->created_at?->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            </article>
                        @empty
                            <div class="od-empty">
                                Belum ada aktivitas terbaru.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- FOTO SANGGAR --}}
                <div class="od-photo-card">
                    <div class="od-photo-content">
                        <span>SANGGAR TRI ARGA</span>

                        <h3>
                            Melestarikan Budaya,
                            Menginspirasi Negeri.
                        </h3>

                        <p>
                            Bersama menjaga dan memperkenalkan
                            keindahan seni budaya tradisional.
                        </p>
                    </div>
                </div>

            </section>

            {{-- ACARA MENDATANG --}}
            <section class="od-columns"
                     style="display:grid;grid-template-columns:1fr;margin-top:22px;">

                <div class="od-panel">
                    <div class="od-panel-heading">
                        <h3>Acara Mendatang</h3>
                    </div>

                    <p class="od-muted">
                        Pesanan yang DP-nya sudah disetujui.
                    </p>

                    @forelse($acaraMendatang as $a)
                        <article class="od-item">
                            <strong>
                                {{ $a->package_name }} · {{ $a->customer_name }}
                            </strong>

                            <div class="od-item-meta">
                                {{ $a->code }}<br>

                                {{ \Illuminate\Support\Carbon::parse($a->event_date)->format('d M Y') }}

                                {{ $a->event_time ? substr((string)$a->event_time, 0, 5) : '' }}

                                <br>
                                {{ $a->event_location }}
                            </div>

                            <div class="od-item-actions">
                                <a class="od-btn od-btn-navy"
                                   href="{{ route('owner.pesanan.show', $a->id) }}">
                                    Kelola Acara
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="od-empty">
                            Belum ada acara mendatang.
                        </div>
                    @endforelse
                </div>

            </section>

            {{-- AKSES CEPAT --}}
            <section class="od-quick-actions">
                <h3>Akses Cepat</h3>

                <p>
                    Pilih menu untuk melanjutkan pengelolaan sanggar.
                </p>

                <div class="od-quick-buttons">
                    <a href="{{ route('owner.pesanan.index') }}"
                       class="od-btn od-btn-gold">
                        Lihat Semua Pesanan
                    </a>

                    <a href="{{ route('owner.pembayaran.index') }}"
                       class="od-btn"
                       style="background:transparent;color:white;border:1px solid white;">
                        Verifikasi Pembayaran
                    </a>

                    <a href="{{ route('owner.laporan.index') }}"
                       class="od-btn"
                       style="background:transparent;color:white;border:1px solid white;">
                        Laporan Keuangan
                    </a>

                    <a href="{{ route('owner.peminjaman.index') }}"
                       class="od-btn"
                       style="background:transparent;color:white;border:1px solid white;">
                        Peminjaman Barang
                    </a>
                </div>
            </section>

        </main>
    </div>
</div>

@endsection