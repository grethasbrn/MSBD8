@extends('layouts.app')

@section('title', 'Rental Barang - Sanggar Tri Arga')

@push('styles')
<style>
    :root {
        --rental-maroon: #4A1216;
        --rental-maroon-dark: #2A080B;
        --rental-maroon-mid: #6B1D22;
        --rental-gold: #D4AF37;
        --rental-gold-light: #F5D77F;
        --rental-cream: #F5EBD2;
        --rental-cream-dark: #EFE1C2;
        --rental-text: #49372C;
        --rental-muted: #817363;
    }

    body {
        background: var(--rental-cream) !important;
        color: var(--rental-text);
    }

    /* NAVBAR SAMA DENGAN BERANDA */
    .navbar {
        background: linear-gradient(
            90deg,
            #2A080B 0%,
            #6B1D22 35%,
            #9A3A2A 65%,
            #4A1216 100%
        ) !important;
        position: relative;
        z-index: 20;
    }

    .navbar .nav-container {
        max-width: 1600px;
        min-height: 88px;
        gap: 24px;
    }

    .navbar .logo-img {
        width: 54px;
        height: 54px;
    }

    .navbar .logo span {
        font-size: 22px;
    }

    .navbar .nav-link {
        font-size: 17px;
    }

    .navbar .nav-menu {
        gap: 28px;
    }

    .navbar .nav-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .navbar .nav-actions > span {
        font-size: 14px !important;
    }

    .navbar .btn-small {
        font-size: 15px;
        padding: 11px 20px;
    }

    .navbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        height: 14px;
        pointer-events: none;
        background:
            linear-gradient(135deg, #D4AF37 25%, transparent 25%) 0 0/28px 28px,
            linear-gradient(225deg, #D4AF37 25%, transparent 25%) 0 0/28px 28px;
    }

    .navbar .nav-link.active {
        color: var(--rental-gold-light) !important;
    }

    .navbar .nav-actions form {
        margin: 0;
    }

    /* HALAMAN */
    .rental-page {
        min-height: 100vh;
        padding: 125px 0 75px;
        background: var(--rental-cream);
    }

    .rental-container {
        width: min(1180px, 90%);
        margin: auto;
    }

    .rental-eyebrow,
    .rental-section-label {
        display: inline-block;
        color: #94702B;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    /* HERO */
    .rental-hero {
        position: relative;
        overflow: hidden;
        padding: 55px 50px;
        margin-bottom: 45px;
        border: 2px solid var(--rental-gold);
        border-radius: 4px;
        color: white;
        background:
            radial-gradient(circle at 90% 20%, rgba(212,175,55,.16), transparent 30%),
            linear-gradient(115deg, #2A080B, #6B1D22 60%, #4A1216);
        box-shadow: 0 10px 30px rgba(74,18,21,.12);
    }

    .rental-hero::before {
        content: "✦";
        position: absolute;
        right: 70px;
        top: 15px;
        color: rgba(245,215,127,.22);
        font-size: 150px;
    }

    .rental-hero::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: 0;
        width: 180px;
        height: 8px;
        background: var(--rental-gold);
    }

    .rental-hero .rental-eyebrow {
        color: var(--rental-gold-light);
    }

    .rental-hero h1 {
        max-width: 690px;
        margin: 14px 0;
        color: var(--rental-cream);
        font-family: Georgia, serif;
        font-size: clamp(34px, 5vw, 53px);
        line-height: 1.15;
    }

    .rental-hero p {
        max-width: 620px;
        color: #F3E9D2;
        font-size: 16px;
        line-height: 1.8;
    }

    /* SECTION */
    .rental-section {
        margin-top: 38px;
    }

    .rental-heading {
        margin-bottom: 19px;
    }

    .rental-heading h2 {
        margin-top: 7px;
        color: var(--rental-maroon);
        font-family: Georgia, serif;
        font-size: clamp(25px, 3vw, 32px);
    }

    .rental-heading p {
        margin-top: 7px;
        color: var(--rental-muted);
        font-size: 14px;
    }

    .rental-panel {
        padding: 27px;
        background: #FFF9EC;
        border: 1px solid #DFCFAB;
        border-radius: 5px;
        box-shadow: 0 6px 20px rgba(74,18,21,.06);
    }

    .rental-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }

    /* INPUT */
    .rental-field label {
        display: block;
        margin-bottom: 8px;
        color: var(--rental-maroon);
        font-size: 14px;
        font-weight: 700;
    }

    .rental-field input,
    .rental-field select,
    .rental-field textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #D8C9AE;
        border-radius: 4px;
        background: white;
        color: var(--rental-text);
        font: inherit;
        outline: none;
    }

    .rental-field input:focus,
    .rental-field select:focus,
    .rental-field textarea:focus {
        border-color: var(--rental-gold);
        box-shadow: 0 0 0 3px rgba(212,175,55,.16);
    }

    /* KATALOG */
    .rental-item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
        gap: 22px;
    }

    .rental-item {
        overflow: hidden;
        background: #FFF9EC;
        border: 1px solid #DFCFAB;
        border-radius: 5px;
        transition: .2s ease;
    }

    .rental-item:hover {
        transform: translateY(-4px);
        border-color: var(--rental-gold);
        box-shadow: 0 9px 22px rgba(74,18,21,.11);
    }

    .rental-item:has(input[type="checkbox"]:checked) {
        border: 2px solid var(--rental-gold);
        box-shadow: 0 5px 18px rgba(74,18,21,.12);
    }

    .rental-item-unavailable {
        filter: grayscale(1);
        opacity: .58;
        background: #E8E8E8;
    }

    .rental-item-image {
        height: 190px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #E9DFC9;
        border-bottom: 3px solid var(--rental-gold);
    }

    .rental-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s;
    }

    .rental-item:hover .rental-item-image img {
        transform: scale(1.04);
    }

    .rental-image-placeholder {
        color: var(--rental-maroon);
        font-size: 45px;
        opacity: .55;
    }

    .rental-item-content {
        padding: 17px;
    }

    .rental-item-top {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .rental-item-top input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-top: 4px;
        accent-color: var(--rental-maroon);
        flex-shrink: 0;
    }

    .rental-item-name {
        color: var(--rental-maroon);
        font-size: 17px;
        font-weight: 800;
        line-height: 1.35;
    }

    .rental-category {
        display: inline-block;
        margin-top: 7px;
        padding: 4px 11px;
        border-radius: 20px;
        background: #F3E5BC;
        color: #785D32;
        font-size: 11px;
        font-weight: 800;
    }

    .rental-price {
        margin-top: 13px;
        color: var(--rental-maroon);
        font-size: 17px;
        font-weight: 800;
    }

    .rental-description {
        min-height: 38px;
        margin-top: 7px;
        color: var(--rental-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .rental-availability {
        margin-top: 10px;
        color: #286B43;
        font-size: 12px;
        font-weight: 800;
    }

    .rental-unavailable {
        color: #A52A2A;
    }

    .rental-quantity {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 13px;
        color: var(--rental-maroon);
        font-size: 13px;
        font-weight: 700;
    }

    .rental-quantity input {
        width: 85px;
        padding: 7px;
        border: 1px solid #D8C9AE;
        border-radius: 4px;
    }

    /* ALERT */
    .rental-alert {
        padding: 14px 17px;
        margin-bottom: 18px;
        border-radius: 4px;
    }

    .rental-success {
        color: #286B43;
        background: #E6F2E5;
        border: 1px solid #B8D8B4;
    }

    .rental-error {
        color: #9B2929;
        background: #FBE9E7;
        border: 1px solid #E9B8B2;
    }

    /* RINGKASAN */
    .rental-summary {
        padding: 22px;
        margin-top: 24px;
        background: #F5EDDA;
        border: 1px solid #DDC994;
        border-radius: 5px;
    }

    .rental-summary h3 {
        margin-bottom: 15px;
        color: var(--rental-maroon);
        font-family: Georgia, serif;
        font-size: 21px;
    }

    .rental-table-wrap {
        overflow-x: auto;
    }

    .rental-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .rental-table th,
    .rental-table td {
        padding: 12px 11px;
        text-align: left;
        border-bottom: 1px solid #DFD2BC;
    }

    .rental-table th {
        color: white;
        background: var(--rental-maroon);
    }

    .rental-total {
        margin-top: 15px;
        color: var(--rental-maroon);
        font-size: 16px;
    }

    .rental-total strong {
        font-size: 22px;
    }

    /* TOMBOL */
    .rental-submit,
    .guest-login {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 13px 25px;
        border: 1px solid var(--rental-gold);
        border-radius: 30px;
        background: var(--rental-maroon);
        color: white;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .rental-submit {
        width: 100%;
        font: inherit;
        font-weight: 800;
    }

    .rental-submit:hover,
    .guest-login:hover {
        background: #711F26;
        color: white;
        transform: translateY(-2px);
    }

    .rental-submit:disabled {
        opacity: .55;
        cursor: not-allowed;
        transform: none;
    }

    /* PENGUNJUNG */
    .guest-notice {
        padding: 25px;
        margin-bottom: 32px;
        text-align: center;
        color: var(--rental-maroon);
        background: #FFF5DF;
        border: 1px solid var(--rental-gold);
        border-radius: 5px;
    }

    .guest-notice strong {
        font-family: Georgia, serif;
        font-size: 20px;
    }

    .guest-notice p {
        max-width: 700px;
        margin: 10px auto 17px;
        color: var(--rental-muted);
        line-height: 1.7;
    }

    .guest-catalog-note {
        margin-top: 20px;
        text-align: center;
        color: var(--rental-muted);
        font-size: 13px;
    }

    .rental-calendar-note {
        margin-top: 12px;
        color: var(--rental-muted);
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .navbar .nav-container {
            flex-wrap: wrap;
            justify-content: center;
            padding: 15px 20px;
        }

        .navbar .nav-menu {
            flex-wrap: wrap;
            justify-content: center;
        }

        .navbar .nav-actions {
            flex-wrap: wrap;
            justify-content: center;
        }

        .rental-page {
            padding-top: 170px;
        }
    }

    @media (max-width: 700px) {
        .rental-container {
            width: 92%;
        }

        .rental-page {
            padding-top: 150px;
        }

        .rental-hero {
            padding: 34px 25px;
        }

        .rental-hero::before {
            right: 10px;
            font-size: 90px;
        }

        .rental-panel {
            padding: 17px;
        }

        .rental-grid,
        .rental-item-grid {
            grid-template-columns: 1fr;
        }

        .navbar .nav-menu {
            gap: 12px;
        }

        .navbar .nav-link {
            font-size: 14px;
        }
    }
</style>
@endpush

@section('content')

<header class="navbar">
    <div class="nav-container">
        <a href="{{ route('beranda') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Sanggar Tri Arga"
                 class="logo-img">
            <span>SANGGAR <strong>TRIARGA</strong></span>
        </a>

        <nav class="nav-menu">
            <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
            <a href="{{ route('beranda') }}#paket" class="nav-link">Paket</a>
            <a href="{{ route('beranda') }}#barang" class="nav-link">Kostum dan Alat</a>
            <a href="{{ route('rental.katalog') }}" class="nav-link active">Rental</a>
            <a href="{{ route('beranda') }}#kalender" class="nav-link">Kalender</a>
            <a href="{{ route('beranda') }}#galeri" class="nav-link">Galeri</a>
        </nav>

        <div class="nav-actions">
            @auth
                <span style="color:white;">
                    {{ auth()->user()->name }}
                </span>

                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('pesanan.index') }}" class="btn-small btn-yellow">
                        Pesanan Saya
                    </a>
                @else
                    <a href="{{ route('dashboard.' . auth()->user()->role) }}" class="btn-small btn-yellow">
                        Dashboard
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-small btn-yellow" style="border:0;cursor:pointer;">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-small btn-yellow">Masuk</a>
                <a href="{{ route('register') }}" class="btn-small btn-yellow">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="rental-page">
    <div class="rental-container">

        <section class="rental-hero">
            <span class="rental-eyebrow">SANGGAR TRI ARGA</span>
            <h1>Rental Kostum dan Alat Musik</h1>
            <p>
                Lengkapi kebutuhan pertunjukan dan acara budaya
                dengan pilihan kostum serta alat musik dari
                Sanggar Tri Arga. Pilih barang dan ajukan penyewaanmu.
            </p>
        </section>

        @auth
            @if (session('status'))
                <div class="rental-alert rental-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rental-alert rental-error">
                    <strong>Periksa kembali data pesananmu:</strong>
                    <ul style="padding-left:20px;margin-top:6px;">
                        @foreach ($errors->all() as $galat)
                            <li>{{ $galat }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endauth

        @guest
            <div class="guest-notice">
                <strong>Selamat datang di katalog rental Sanggar Tri Arga!</strong>
                <p>
                    Silakan lihat koleksi kostum dan alat musik yang tersedia.
                    Untuk melihat harga, mengecek ketersediaan, dan melakukan
                    pemesanan, silakan login terlebih dahulu.
                </p>
                <a href="{{ route('login') }}" class="guest-login">
                    Masuk untuk Rental
                </a>
            </div>
        @endguest

        @auth
        <form method="POST"
              action="{{ route('rental.store') }}"
              id="formRental"
              enctype="multipart/form-data">
            @csrf

            <section class="rental-section">
                <div class="rental-heading">
                    <span class="rental-section-label">01 — PERIODE PENYEWAAN</span>
                    <h2>Tentukan Tanggal Rental</h2>
                    <p>Harga dihitung per unit per hari, termasuk tanggal mulai dan selesai.</p>
                </div>

                <div class="rental-panel">
                    <div class="rental-grid">
                        <div class="rental-field">
                            <label for="start_date">Tanggal mulai sewa</label>
                            <input type="date"
                                   id="start_date"
                                   name="start_date"
                                   value="{{ old('start_date', $mulai) }}"
                                   min="{{ \Carbon\Carbon::now('Asia/Jakarta')->toDateString() }}"
                                   required>
                        </div>

                        <div class="rental-field">
                            <label for="end_date">Tanggal selesai sewa</label>
                            <input type="date"
                                   id="end_date"
                                   name="end_date"
                                   value="{{ old('end_date', $selesai) }}"
                                   min="{{ $mulai }}"
                                   required>
                        </div>
                    </div>
                </div>
            </section>
        @endauth

        <section class="rental-section">
            <div class="rental-heading">
                <span class="rental-section-label">02 — PILIHAN BARANG</span>
                <h2>Katalog Rental</h2>
                <p>
                    @auth
                        Pilih barang yang ingin disewa. Kamu bisa memilih lebih dari satu barang.
                    @else
                        Berikut koleksi kostum dan alat musik dari Sanggar Tri Arga.
                    @endauth
                </p>
            </div>

            {{--
                PEMETAAN GAMBAR (file ada di public/images)
                - Kunci = bagian dari nama barang (huruf kecil, tanpa spasi).
                - Yang cocok pertama dipakai, jadi taruh nama yang spesifik di atas.
                - Kalau nama barang tidak cocok, dipakai gambar sesuai kategori,
                  lalu image_url dari controller, lalu simbol ✦.
            --}}
            @php
                $petaGambar = [
                    // Alat musik
                    'gitarlistrik'    => 'gitarlistrik.png',
                    'gitarakustik'    => 'gitarakustik.png',
                    'talempongcanang' => 'talempongcanang.png',
                    'talempongpakcik' => 'talempongpakcik.png',
                    'talempongpacik'  => 'talempongpakcik.png',
                    'talempongritmis' => 'talempongritmis.png',
                    'syntesizer'      => 'syntesizerdigital.png',
                    'synthesizer'     => 'syntesizerdigital.png',
                    'sintesizer'      => 'syntesizerdigital.png',
                    'keyboard'        => 'syntesizerdigital.png',
                    'bansi'           => 'bansi.png',
                    'bass'            => 'bass.png',
                    'drum'            => 'drum.png',
                    'flute'           => 'flute.png',
                    'jimbe'           => 'jimbe.png',
                    'sarunai'         => 'sarunai.png',
                    'suling'          => 'suling.png',
                    'tambur'          => 'tambur.png',
                    'karawitan'       => 'musik & karawitan.png',

                    // Kostum
                    'tradisional'     => 'tari tradisisonal.png',
                    'sambut'          => 'coverbajuadat.png',
                    'bajuadat'        => 'coverbajuadat.png',
                    'kostum'          => 'coverbajuadat.png',
                ];

                $petaKategori = [
                    'kostum'     => 'coverbajuadat.png',
                    'alat_musik' => 'coverkatalogalatmusik.png',
                    'alatmusik'  => 'coverkatalogalatmusik.png',
                    'musik'      => 'coverkatalogalatmusik.png',
                ];
            @endphp

            <div class="rental-item-grid">
                @forelse ($barang as $b)
                    @php
                        $tersedia = (int) ($b['tersedia'] ?? 0);

                        // 1) cocokkan dari nama barang
                        $kunciNama = strtolower(preg_replace('/\s+/', '', $b['name'] ?? ''));
                        $berkasGambar = null;

                        foreach ($petaGambar as $kunci => $berkas) {
                            if (str_contains($kunciNama, $kunci)) {
                                $berkasGambar = 'images/' . $berkas;
                                break;
                            }
                        }

                        // 2) cadangan: dari kategori
                        if (!$berkasGambar) {
                            $kunciKategori = strtolower(str_replace(' ', '_', $b['category'] ?? ''));
                            if (isset($petaKategori[$kunciKategori])) {
                                $berkasGambar = 'images/' . $petaKategori[$kunciKategori];
                            }
                        }

                        // 3) cadangan terakhir: image_url dari controller
                        $berkasGambar = $berkasGambar ?: ($b['image_url'] ?? null);

                        if ($berkasGambar) {
                            $srcGambar = \Illuminate\Support\Str::startsWith($berkasGambar, ['http://', 'https://'])
                                ? $berkasGambar
                                : asset(implode('/', array_map('rawurlencode', explode('/', ltrim($berkasGambar, '/')))));
                        } else {
                            $srcGambar = null;
                        }
                    @endphp

                    <article class="rental-item @auth {{ $tersedia <= 0 ? 'rental-item-unavailable' : '' }} @endauth">
                        <div class="rental-item-image">
                            @if ($srcGambar)
                                <img
                                    src="{{ $srcGambar }}"
                                    alt="{{ $b['name'] }}"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                                <span class="rental-image-placeholder" style="display:none;">✦</span>
                            @else
                                <span class="rental-image-placeholder">✦</span>
                            @endif
                        </div>

                        <div class="rental-item-content">
                            <div class="rental-item-top">
                                @auth
                                    <input type="checkbox"
                                           name="items[{{ $loop->index }}][pilih]"
                                           value="1"
                                           data-id="{{ $b['id'] }}"
                                           data-ids='@json($b["ids"])'
                                           id="b{{ $b['id'] }}"
                                           @checked($tersedia > 0 && old('items.' . $loop->index . '.pilih'))
                                           @disabled($tersedia <= 0)>
                                @endauth

                                <div>
                                    <label @auth for="b{{ $b['id'] }}" @endauth class="rental-item-name">
                                        {{ $b['name'] }}
                                    </label>
                                    <span class="rental-category">
                                        {{ ucfirst(str_replace('_', ' ', $b['category'] ?? 'Barang')) }}
                                    </span>
                                </div>
                            </div>

                            <p class="rental-description">
                                {{ $b['description'] ?: 'Perlengkapan Sanggar Tri Arga.' }}
                            </p>

                            @auth
                                <p class="rental-price">
                                    Rp {{ number_format((float) $b['rental_price'], 0, ',', '.') }}/hari
                                </p>

                                @if ($tersedia > 0)
                                    <p class="rental-availability">
                                        Tersedia {{ $tersedia }} unit untuk tanggal ini
                                    </p>

                                    @foreach ($b['ids'] as $unitIndex => $unitId)
                                        <input type="hidden"
                                            name="items[{{ $loop->parent->index }}_{{ $unitIndex }}][item_id]"
                                            value="{{ $unitId }}"
                                            data-unit-card="{{ $b['id'] }}"
                                            data-unit-index="{{ $unitIndex }}"
                                            disabled>
                                        <input type="hidden"
                                            name="items[{{ $loop->parent->index }}_{{ $unitIndex }}][quantity]"
                                            value="1"
                                            data-unit-quantity="{{ $b['id'] }}"
                                            data-unit-index="{{ $unitIndex }}"
                                            disabled>
                                    @endforeach

                                    <div class="rental-quantity">
                                        <label for="qty{{ $b['id'] }}">Jumlah</label>
                                        <input class="qty"
                                            type="number"
                                            id="qty{{ $b['id'] }}"
                                            name="jumlah_tampilan_{{ $b['id'] }}"
                                            value="{{ old('items.' . $loop->index . '.quantity', 1) }}"
                                            min="1"
                                            max="{{ (int) $b['tersedia'] }}"
                                            data-qty="{{ $b['id'] }}"
                                            disabled>
                                    </div>
                                @else
                                    <p class="rental-availability rental-unavailable">
                                        Tidak tersedia untuk tanggal ini
                                    </p>
                                @endif
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="rental-panel">
                        Belum ada barang yang tersedia untuk disewakan.
                    </div>
                @endforelse
            </div>

            @guest
                <p class="guest-catalog-note">
                    Ingin mengetahui harga dan menyewa barang? Silakan login terlebih dahulu.
                </p>
            @endguest
        </section>

        @auth
            <section class="rental-section">
                <div class="rental-heading">
                    <span class="rental-section-label">03 — DETAIL PESANAN</span>
                    <h2>Lengkapi Pesanan</h2>
                </div>

                <div class="rental-panel">
                    <div class="rental-field">
                        <label for="notes">Catatan tambahan (opsional)</label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Contoh: barang akan diambil sendiri di sanggar">{{ old('notes') }}</textarea>
                    </div>

                    <div class="rental-grid" style="margin-top:18px;">
                        <div class="rental-field">
                            <label for="payment_method">Metode pembayaran DP</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="transfer" @selected(old('payment_method', 'transfer') === 'transfer')>Transfer Bank</option>
                                <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                                <option value="ewallet" @selected(old('payment_method') === 'ewallet')>E-Wallet</option>
                            </select>
                        </div>

                        <div class="rental-field">
                            <label for="dp_amount">Nominal DP (kosongkan untuk DP minimal)</label>
                            <input type="number"
                                   id="dp_amount"
                                   name="dp_amount"
                                   value="{{ old('dp_amount') }}"
                                   min="1"
                                   step="500"
                                   placeholder="Nominal DP">
                        </div>
                    </div>

                    <div class="rental-field" style="margin-top:18px;">
                        <label for="proof">Bukti pembayaran DP (jpg/png/webp/pdf, maksimal 10 MB)</label>
                        <input type="file"
                               id="proof"
                               name="proof"
                               accept=".jpg,.jpeg,.png,.webp,.heic,.heif,.pdf"
                               required>
                    </div>

                    <div class="rental-summary" id="ringkasan">
                        <h3>Ringkasan Penyewaan</h3>
                        <div class="rental-table-wrap">
                            <table class="rental-table">
                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th>Jumlah dan Durasi</th>
                                        <th style="text-align:right;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="rincian">
                                    <tr>
                                        <td colspan="3">Pilih tanggal dan barang untuk melihat rincian biaya.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="rental-total">
                            Total: <strong id="total">Rp 0</strong>
                        </p>
                        <p class="rental-total" style="font-size:14px;">
                            DP minimal:
                            <strong id="dpmin" style="font-size:17px;">Rp 0</strong>
                        </p>
                    </div>

                    <div style="margin-top:22px;">
                        <button type="submit" class="rental-submit" id="kirim">
                            Kirim Pesanan Rental + Bukti DP
                        </button>
                    </div>
                </div>
            </section>
        </form>

        <section class="rental-section">
            <div class="rental-heading">
                <span class="rental-section-label">04 — INFORMASI KETERSEDIAAN</span>
                <h2>Kalender Kuota Rental</h2>
                <p>Informasi penggunaan kuota rental untuk 14 hari ke depan.</p>
            </div>

            <div class="rental-panel">
                <div class="rental-table-wrap">
                    <table class="rental-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Unit terpakai</th>
                                <th>Kuota maksimal</th>
                                <th>Sisa kuota</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kuota as $k)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($k['quota_date'])->locale('id')->translatedFormat('d M Y') }}
                                    </td>
                                    <td>{{ $k['booked_units'] }}</td>
                                    <td>{{ $k['max_units'] }}</td>
                                    <td>
                                        @if ($k['is_full'])
                                            <span style="color:#a52a2a;font-weight:700;">Penuh</span>
                                        @else
                                            <span style="color:#286b43;font-weight:700;">
                                                {{ $k['available_units'] }} unit
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Data kalender kuota belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="rental-calendar-note">
                    Ketersediaan akhir akan diperiksa kembali saat pesanan dikirim.
                </p>
            </div>
        </section>
        @endauth

    </div>
</main>

@endsection

@auth
@push('scripts')
<script>
    const csrf = '{{ csrf_token() }}';
    const form = document.getElementById('formRental');

    function itemTerpilih() {
        return [...form.querySelectorAll('input[type="checkbox"][data-id]')]
            .filter(c => c.checked)
            .flatMap(c => {
                const ids = JSON.parse(c.dataset.ids || '[]');
                const qty = form.querySelector(
                    `input[type="number"][data-qty="${c.dataset.id}"]`
                );
                const jumlah = Math.max(1, Number(qty?.value || 1));

                return ids.slice(0, jumlah).map(id => ({
                    item_id: Number(id),
                    quantity: 1
                }));
            });
    }

    function aktifkanQty() {
        form.querySelectorAll('input[type="checkbox"][data-id]').forEach(c => {
            const id = c.dataset.id;
            const qty = form.querySelector(`input[type="number"][data-qty="${id}"]`);
            const jumlah = c.checked ? Math.max(1, Number(qty?.value || 1)) : 0;
            if (qty) qty.disabled = !c.checked;

            form.querySelectorAll(`input[data-unit-card="${id}"]`).forEach(input => {
                const index = Number(input.dataset.unitIndex);
                input.disabled = !c.checked || index >= jumlah;
            });

            form.querySelectorAll(`input[data-unit-quantity="${id}"]`).forEach(input => {
                const index = Number(input.dataset.unitIndex);
                input.disabled = !c.checked || index >= jumlah;
            });

            if (qty) {
                qty.max = JSON.parse(c.dataset.ids || '[]').length;
            }
        });
    }

    async function kutipan() {
        const items = itemTerpilih();
        const mulai = document.getElementById('start_date').value;
        const selesai = document.getElementById('end_date').value;
        const el = document.getElementById('rincian');

        if (!items.length || !mulai || !selesai) {
            el.innerHTML = '<tr><td colspan="3">Pilih tanggal dan barang untuk melihat rincian biaya.</td></tr>';
            document.getElementById('total').textContent = 'Rp 0';
            document.getElementById('dpmin').textContent = 'Rp 0';
            return;
        }

        if (selesai < mulai) {
            el.innerHTML = '<tr><td colspan="3" style="color:#a52a2a;">Tanggal selesai tidak boleh sebelum tanggal mulai.</td></tr>';
            return;
        }

        try {
            const res = await fetch('{{ route('rental.quote') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items,
                    start_date: mulai,
                    end_date: selesai
                })
            });

            const data = await res.json();

            if (!data.ok) {
                el.textContent = '';
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 3;
                cell.style.color = '#a52a2a';
                cell.textContent = data.message || 'Barang tidak tersedia untuk tanggal tersebut.';
                row.appendChild(cell);
                el.appendChild(row);

                document.getElementById('total').textContent = 'Rp 0';
                document.getElementById('dpmin').textContent = 'Rp 0';
                return;
            }

            const q = data.quote;
            el.textContent = '';

            q.items.filter(i => i.ok).forEach(i => {
                const row = document.createElement('tr');
                const name = document.createElement('td');
                const duration = document.createElement('td');
                const subtotal = document.createElement('td');

                name.textContent = i.name;
                duration.textContent = `${i.quantity} unit × ${i.days} hari`;
                subtotal.textContent = 'Rp ' + Number(i.subtotal).toLocaleString('id-ID');
                subtotal.style.textAlign = 'right';

                row.append(name, duration, subtotal);
                el.appendChild(row);
            });

            document.getElementById('total').textContent =
                'Rp ' + Number(q.rentals_total).toLocaleString('id-ID');

            document.getElementById('dpmin').textContent =
                'Rp ' + Number(q.min_dp_amount).toLocaleString('id-ID');

            document.getElementById('dp_amount').min = q.min_dp_amount;

        } catch (error) {
            el.innerHTML = '';
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 3;
            cell.textContent = 'Gagal menghitung biaya. Silakan coba lagi.';
            row.appendChild(cell);
            el.appendChild(row);
        }
    }

    form.addEventListener('change', e => {
        if (e.target.matches('input[type="checkbox"][data-id]')) {
            aktifkanQty();
        }
        kutipan();
    });

    form.addEventListener('input', e => {
        if (e.target.matches('input[type="number"][data-qty]')) {
            aktifkanQty();
            kutipan();
        }
    });

    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const rentalSelectionKey = 'rental_selection';

    function simpanPilihanRental() {
        sessionStorage.setItem(rentalSelectionKey, JSON.stringify(itemTerpilih()));
    }

    function pulihkanPilihanRental() {
        const tersimpan = sessionStorage.getItem(rentalSelectionKey);
        if (!tersimpan) return;

        sessionStorage.removeItem(rentalSelectionKey);

        try {
            const pilihan = JSON.parse(tersimpan);

            pilihan.forEach(item => {
                const checkbox = [...form.querySelectorAll('input[type="checkbox"][data-id]')]
                    .find(c => (JSON.parse(c.dataset.ids || '[]')).includes(Number(item.item_id)));

                if (!checkbox || checkbox.disabled) return;

                const quantity = form.querySelector(
                    `input[type="number"][data-qty="${checkbox.dataset.id}"]`
                );

                if (!quantity) return;

                checkbox.checked = true;
                const ids = JSON.parse(checkbox.dataset.ids || '[]');
                const sebelumnya = pilihan.filter(x => ids.includes(Number(x.item_id))).length;
                quantity.value = Math.min(ids.length, Math.max(1, sebelumnya));
            });

            aktifkanQty();
            kutipan();
        } catch (error) {
            console.warn('Pilihan rental sebelumnya tidak dapat dipulihkan.');
        }
    }

    function muatUlangKatalog() {
        const mulai = startDateInput.value;
        const selesai = endDateInput.value;

        if (!mulai || !selesai) return;

        if (selesai < mulai) {
            endDateInput.setCustomValidity(
                'Tanggal selesai tidak boleh sebelum tanggal mulai.'
            );
            endDateInput.reportValidity();
            return;
        }

        endDateInput.setCustomValidity('');
        simpanPilihanRental();

        const url = new URL(window.location.href);
        url.searchParams.set('start_date', mulai);
        url.searchParams.set('end_date', selesai);
        window.location.assign(url.toString());
    }

    startDateInput.addEventListener('change', () => {
        endDateInput.min = startDateInput.value;

        if (endDateInput.value < startDateInput.value) {
            endDateInput.value = startDateInput.value;
        }

        muatUlangKatalog();
    });

    endDateInput.addEventListener('change', muatUlangKatalog);

    pulihkanPilihanRental();

    form.addEventListener('submit', e => {
        const selected = itemTerpilih();

        if (!selected.length) {
            e.preventDefault();
            alert('Silakan pilih minimal satu barang untuk disewa.');
            return;
        }

        form.querySelectorAll('.rental-item').forEach(kartu => {
            const cek = kartu.querySelector('input[type="checkbox"]');

            if (cek && !cek.checked) {
                kartu.querySelectorAll('input:not([type="checkbox"])')
                    .forEach(input => input.removeAttribute('name'));
            }
        });

        const button = document.getElementById('kirim');
        button.disabled = true;
        button.textContent = 'Mengirim pesanan...';
    });

    aktifkanQty();
</script>
@endpush
@endauth