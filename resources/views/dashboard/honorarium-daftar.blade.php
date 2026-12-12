
@extends('layouts.app')

@section('title', 'Daftar Honorarium - Owner')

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

/* HERO HONORARIUM */
.hl-hero {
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

.hl-hero-content {
    position: relative;
    z-index: 2;
}

.hl-eyebrow {
    color: #f1d47b;
    font-size: 12px;
    letter-spacing: 2px;
    font-weight: bold;
    margin-bottom: 13px;
}

.hl-hero h1 {
    color: white;
    font-size: clamp(25px, 3vw, 37px);
    margin: 0 0 12px;
    line-height: 1.2;
}

.hl-hero p {
    color: #f4e5df;
    font-size: 14px;
    margin: 0;
    line-height: 1.6;
}

.hl-decoration {
    position: absolute;
    right: 55px;
    top: 15px;
    font-size: 115px;
    color: rgba(222, 177, 100, .13);
}

/* JUDUL SECTION */
.hl-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 25px 0 15px;
    gap: 12px;
}

.hl-section-heading h2 {
    font-size: 23px;
    color: var(--maroon-dark);
    margin: 0;
}

.hl-section-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 6px 0 0;
}

/* STATISTIK */
.hl-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.hl-stat {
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

.hl-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(74,18,21,.10);
}

.hl-stat-icon {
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

.hl-stat:nth-child(2) .hl-stat-icon {
    background: #eae9f1;
    color: #44456d;
}

.hl-stat:nth-child(3) .hl-stat-icon {
    background: #e7f0e7;
    color: #557a59;
}

.hl-stat-info {
    min-width: 0;
}

.hl-stat-label {
    color: #898176;
    font-size: 12px;
    line-height: 1.5;
    display: block;
}

.hl-stat-value {
    display: block;
    font-size: 29px;
    font-weight: bold;
    color: var(--maroon-dark);
    margin: 5px 0;
}

.hl-stat-note {
    color: #aaa195;
    font-size: 10px;
}

/* DAFTAR PESANAN */
.hl-order-list {
    margin-top: 25px;
}

.hl-order-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 17px;
    box-shadow: 0 4px 15px rgba(74,18,21,.045);
    transition: .2s;
}

.hl-order-card:hover {
    box-shadow: 0 8px 20px rgba(74,18,21,.08);
}

.hl-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding-bottom: 17px;
    border-bottom: 1px solid var(--border);
}

.hl-card-heading h3 {
    font-size: 19px;
    color: var(--maroon-dark);
    margin: 0 0 6px;
}

.hl-card-heading p {
    color: var(--muted);
    font-size: 12px;
    margin: 0;
}

.hl-code {
    background: #f7efd9;
    color: #896a20;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: bold;
}

.hl-info {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    padding: 20px 0;
}

.hl-info span {
    display: block;
    color: var(--muted);
    font-size: 11px;
    margin-bottom: 7px;
}

.hl-info strong {
    color: var(--maroon-dark);
    font-size: 14px;
}

.hl-progress {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 18px;
}

.hl-badge {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: bold;
}

.hl-green {
    background: #e2f1e6;
    color: #27693f;
}

.hl-yellow {
    background: #fbf0cf;
    color: #8a6a12;
}

/* BUTTON */
.hl-button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 10px 15px;
    border-radius: 7px;
    background: var(--maroon);
    color: white;
    font-family: inherit;
    font-size: 11px;
    font-weight: bold;
    text-decoration: none;
    transition: .2s;
}

.hl-button:hover {
    background: var(--maroon-dark);
    transform: translateY(-2px);
}

/* EMPTY */
.hl-empty {
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 40px 20px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(74,18,21,.045);
}

.hl-empty-icon {
    font-size: 38px;
    margin-bottom: 12px;
    color: var(--gold);
}

.hl-empty strong {
    color: var(--maroon-dark);
    font-size: 17px;
}

.hl-empty p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .od-content {
        padding: 25px 20px;
    }

    .hl-stats {
        grid-template-columns: repeat(2, 1fr);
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

    .hl-hero {
        padding: 25px 20px;
        min-height: 160px;
    }

    .hl-decoration {
        right: 10px;
        font-size: 80px;
    }

    .hl-info {
        grid-template-columns: 1fr;
        gap: 13px;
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

    .hl-stats {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .hl-stat {
        padding: 13px 10px;
        gap: 8px;
        min-height: 105px;
    }

    .hl-stat-icon {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    .hl-stat-value {
        font-size: 23px;
    }

    .hl-order-card {
        padding: 16px;
    }
}
</style>
@endpush

@php
    $totalPesanan = $orders->count();

    $totalAnggota = $orders->sum(
        fn($order) => $order->honorAssignments->count()
    );

    $totalSudahCair = $orders->sum(
        fn($order) => $order->honorAssignments
            ->filter(fn($a) => $a->honorarium)
            ->count()
    );
@endphp

@section('content')

<div class="owner-dashboard">

    {{-- HEADER SAMA DENGAN DASHBOARD OWNER --}}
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

        {{-- SIDEBAR SAMA DENGAN DASHBOARD OWNER --}}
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

                <a href="{{ route('owner.honorarium.daftar') }}"
                   class="{{ request()->routeIs('owner.honorarium.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">♙</span>
                    Honorarium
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

            {{-- HERO --}}
            <section class="hl-hero">
                <div class="hl-hero-content">
                    <div class="hl-eyebrow">
                        PENGELOLAAN KEUANGAN SANGGAR
                    </div>

                    <h1>Honorarium Anggota</h1>

                    <p>
                        Kelola presensi dan pencairan honorarium berdasarkan pesanan acara.
                    </p>
                </div>

                <div class="hl-decoration">✦</div>
            </section>

            {{-- STATISTIK --}}
            <div class="hl-section-heading">
                <div>
                    <h2>Ringkasan Honorarium</h2>
                    <p>Pantau penugasan anggota dan pencairan honor sanggar.</p>
                </div>
            </div>

            <section class="hl-stats">

                <article class="hl-stat">
                    <div class="hl-stat-icon">▦</div>

                    <div class="hl-stat-info">
                        <span class="hl-stat-label">Total Pesanan Acara</span>

                        <strong class="hl-stat-value">
                            {{ number_format($totalPesanan) }}
                        </strong>

                        <span class="hl-stat-note">
                            Pesanan yang memiliki penugasan honorarium
                        </span>
                    </div>
                </article>

                <article class="hl-stat">
                    <div class="hl-stat-icon">♙</div>

                    <div class="hl-stat-info">
                        <span class="hl-stat-label">Total Anggota Ditugaskan</span>

                        <strong class="hl-stat-value">
                            {{ number_format($totalAnggota) }}
                        </strong>

                        <span class="hl-stat-note">
                            Seluruh anggota yang ditugaskan
                        </span>
                    </div>
                </article>

                <article class="hl-stat">
                    <div class="hl-stat-icon">✓</div>

                    <div class="hl-stat-info">
                        <span class="hl-stat-label">Honorarium Sudah Dicairkan</span>

                        <strong class="hl-stat-value">
                            {{ number_format($totalSudahCair) }}
                        </strong>

                        <span class="hl-stat-note">
                            Anggota yang sudah menerima honor
                        </span>
                    </div>
                </article>

            </section>

            {{-- DAFTAR PESANAN --}}
            <section class="hl-order-list">

                <div class="hl-section-heading">
                    <div>
                        <h2>Daftar Pesanan Acara</h2>
                        <p>Pilih pesanan untuk mengelola honorarium anggota.</p>
                    </div>
                </div>

                @forelse($orders as $order)

                    @php
                        $anggota = $order->honorAssignments;

                        $jumlah = $anggota->count();

                        $hadir = $anggota->filter(
                            fn($a) => $a->attended_at
                        )->count();

                        $dicairkan = $anggota->filter(
                            fn($a) => $a->honorarium
                        )->count();

                        $totalHonor = $anggota->sum(
                            fn($a) => $a->honorarium?->amount ?? 0
                        );
                    @endphp

                    <article class="hl-order-card">

                        <div class="hl-card-heading">
                            <div>
                                <h3>Pesanan Acara</h3>
                                <p>Kelompok honorarium berdasarkan satu pesanan.</p>
                            </div>

                            <span class="hl-code">
                                {{ $order->code }}
                            </span>
                        </div>

                        <div class="hl-info">

                            <div>
                                <span>Kode Pesanan</span>
                                <strong>{{ $order->code }}</strong>
                            </div>

                            <div>
                                <span>Total Anggota</span>
                                <strong>{{ $jumlah }} Anggota</strong>
                            </div>

                            <div>
                                <span>Total Honor Dicairkan</span>
                                <strong>
                                    Rp{{ number_format($totalHonor, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                        <div class="hl-progress">

                            <span class="hl-badge hl-green">
                                {{ $hadir }} Hadir
                            </span>

                            <span class="hl-badge hl-yellow">
                                {{ $dicairkan }} / {{ $jumlah }} Sudah Dicairkan
                            </span>

                        </div>

                        <a href="{{ route('owner.honorarium.index', $order->id) }}"
                           class="hl-button">
                            Kelola Honorarium →
                        </a>

                    </article>

                @empty

                    <div class="hl-empty">
                        <div class="hl-empty-icon">♧</div>

                        <strong>Belum Ada Pesanan Acara</strong>

                        <p>
                            Pesanan yang memiliki anggota dengan penugasan diterima
                            akan muncul di halaman ini.
                        </p>
                    </div>

                @endforelse

            </section>

        </main>

    </div>
</div>

@endsection
