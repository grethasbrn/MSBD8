@extends('layouts.app')

@push('styles')
<style>
:root {
    --maroon: #681d25;
    --maroon-dark: #4a1219;
    --gold: #d4af37;
    --cream: #faf6eb;
    --border: #eee5d5;
}

.owner-shell {
    background: var(--cream);
    min-height: 100vh;
    color: #292522;
    font-family: Georgia, serif;
}

.owner-shell * { box-sizing: border-box; }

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

.od-brand { display: flex; align-items: center; gap: 12px; }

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

.od-brand strong { font-size: 19px; color: white; }

.od-top-right { display: flex; align-items: center; gap: 20px; }
.od-top-right span { font-size: 14px; font-weight: bold; }

.od-logout {
    background: transparent;
    color: white;
    border: 1px solid #b98b8b;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    font-family: inherit;
}

.od-logout:hover { background: white; color: var(--maroon); }

.od-layout { display: flex; min-height: calc(100vh - 76px); }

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

.od-menu { display: flex; flex-direction: column; gap: 8px; }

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
.od-menu a.active { background: var(--maroon); color: white; }

.od-menu-icon { width: 20px; text-align: center; font-size: 16px; }

.od-content { flex: 1; min-width: 0; padding: 32px 35px 45px; }

@media(max-width: 1100px) {
    .od-content { padding: 25px 20px; }
}

@media(max-width: 750px) {
    .od-topbar { padding: 0 15px; }
    .od-sidebar { width: 75px; padding: 20px 9px; }
    .od-menu-title { display: none; }
    .od-menu a { justify-content: center; padding: 15px 5px; font-size: 0; }
    .od-menu-icon { font-size: 19px; }
    .od-content { padding: 20px 13px; }
}

@media(max-width: 480px) {
    .od-brand img { width: 39px; height: 39px; }
    .od-brand strong { font-size: 15px; }
    .od-top-right span { display: none; }
    .od-logout { padding: 8px 12px; font-size: 11px; }
}
</style>
@endpush

@section('content')
<div class="owner-shell">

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
                <a href="{{ route('dashboard.owner') }}"
                   class="{{ request()->routeIs('dashboard.owner') ? 'active' : '' }}">
                    <span class="od-menu-icon">▦</span> Dashboard
                </a>

                <a href="{{ route('owner.pesanan.index') }}"
                   class="{{ request()->routeIs('owner.pesanan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▤</span> Pesanan
                </a>

                <a href="{{ route('rental.katalog') }}"
                   class="{{ request()->routeIs('rental.katalog') ? 'active' : '' }}">
                    <span class="od-menu-icon">♧</span> Rental
                </a>

                <a href="{{ route('owner.pembayaran.index') }}"
                   class="{{ request()->routeIs('owner.pembayaran.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▣</span> Pembayaran
                </a>

                <a href="{{ route('owner.honorarium.daftar') }}"
                   class="{{ request()->routeIs('owner.honorarium.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">♙</span> Honorarium
                </a>

                <a href="{{ route('owner.peminjaman.index') }}"
                   class="{{ request()->routeIs('owner.peminjaman.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">⇄</span> Peminjaman
                </a>

                <a href="{{ route('owner.barang.index') }}"
                   class="{{ request()->routeIs('owner.barang.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▨</span> Data Barang
                </a>

                <a href="{{ route('owner.laporan.index') }}"
                   class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▧</span> Laporan
                </a>
            </nav>
        </aside>

        <main class="od-content">
            @yield('owner-content')
        </main>

    </div>
</div>
@endsection