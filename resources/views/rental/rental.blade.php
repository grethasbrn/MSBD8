
@extends('layouts.app')

@section('title', 'Rental Kostum dan Alat Musik - Sanggar Tri Arga')

@section('content')

<style>
/* ==============================
   WARNA DAN DASAR HALAMAN
============================== */
:root {
    --maroon: #4A1216;
    --maroon-dark: #2A080B;
    --maroon-light: #7B252B;
    --gold: #D4AF37;
    --gold-light: #FFD966;
    --cream: #F5EBD2;
    --white: #FFFDF8;
    --text: #55443C;
}

* {
    box-sizing: border-box;
}

body {
    background: var(--cream) !important;
    color: var(--text);
    font-family: 'Times New Roman', serif;
}

html {
    scroll-behavior: smooth;
}

button, input, select, textarea {
    font-family: inherit;
}

/* ==============================
   NAVBAR - SAMA DENGAN BERANDA
============================== */
.navbar {
    position: relative;
    z-index: 100;
    width: 100%;
    background: linear-gradient(
        90deg,
        #2A080B 0%,
        #6B1D22 35%,
        #9A3A2A 65%,
        #4A1216 100%
    );
    box-shadow: 0 5px 15px rgba(74,18,22,.15);
}

.nav-container {
    max-width: 1330px;
    min-height: 98px;
    margin: auto;
    padding: 12px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 13px;
    text-decoration: none;
    white-space: nowrap;
}

.logo-img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.logo span {
    font-size: 24px;
    font-weight: bold;
    color: white;
}

.logo strong {
    color: var(--gold-light);
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-link {
    text-decoration: none;
    color: #F5EBD2;
    font-size: 18px;
    font-weight: 600;
    padding: 10px 0;
    transition: .3s;
}

.nav-link:hover,
.nav-link.active {
    color: var(--gold-light);
}

.nav-link.active {
    border-bottom: 2px solid var(--gold);
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.btn-small {
    display: inline-block;
    text-decoration: none;
    border: none;
    background: #DDBB38;
    color: #2A080B;
    padding: 13px 25px;
    border-radius: 30px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
    box-shadow: 0 4px 12px rgba(212,175,55,.2);
}

.btn-small:hover {
    background: #FFE17B;
    transform: translateY(-2px);
}

/* Motif pucuk rebung */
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

/* ==============================
   HERO RENTAL
============================== */
.rental-hero {
    max-width: 1230px;
    margin: 45px auto 35px;
    min-height: 350px;
    padding: 65px 55px;
    background: var(--maroon);
    border: 2px solid var(--gold);
    border-radius: 22px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    box-shadow: 0 15px 35px rgba(74,18,22,.12);
}

.rental-hero::after {
    content: "✦";
    position: absolute;
    right: 55px;
    top: 45px;
    font-size: 115px;
    color: rgba(212,175,55,.17);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
}

.hero-label {
    color: var(--gold-light);
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 4px;
    margin-bottom: 20px;
}

.rental-hero h1 {
    color: var(--white);
    font-size: clamp(38px, 4vw, 56px);
    line-height: 1.12;
    margin: 0 0 20px;
}

.rental-hero p {
    color: #F5EBD2;
    font-size: 17px;
    line-height: 1.8;
    max-width: 700px;
    margin: 0;
}

/* ==============================
   KONTEN UTAMA
============================== */
.rental-wrapper {
    max-width: 1230px;
    margin: auto;
    padding: 0 20px 80px;
}

.welcome-box {
    border: 1px solid var(--gold);
    border-radius: 15px;
    padding: 28px 35px;
    text-align: center;
    margin-bottom: 55px;
    background: rgba(255,253,248,.25);
}

.welcome-box h3 {
    color: var(--maroon);
    font-size: 18px;
    margin: 0 0 12px;
}

.welcome-box p {
    font-size: 16px;
    line-height: 1.8;
    color: #77675E;
    margin-bottom: 20px;
}

.btn-primary {
    display: inline-block;
    text-decoration: none;
    background: var(--maroon);
    color: white;
    border: 1px solid var(--gold);
    padding: 15px 30px;
    border-radius: 35px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.btn-primary:hover {
    background: #762126;
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(74,18,22,.2);
}

/* ==============================
   JUDUL SECTION
============================== */
.section-heading {
    text-align: center;
    margin-bottom: 35px;
}

.section-label {
    color: #A47B16;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 3px;
    margin-bottom: 12px;
}

.section-heading h2 {
    color: var(--maroon);
    font-size: clamp(27px, 3vw, 38px);
    margin: 0;
}

.section-heading h2::after {
    content: "";
    display: block;
    width: 85px;
    height: 4px;
    border-radius: 5px;
    background: var(--gold);
    margin: 15px auto 0;
}

/* ==============================
   KATALOG BARANG
============================== */
.rental-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
    margin-bottom: 45px;
}

.rental-card {
    background: var(--white);
    border: 1px solid rgba(212,175,55,.55);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 12px 30px rgba(74,18,22,.09);
    transition: .3s;
    position: relative;
}

.rental-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 35px rgba(74,18,22,.16);
}

.rental-number {
    color: #B28D2D;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 2px;
}

.rental-card h3 {
    color: var(--maroon);
    font-size: 22px;
    margin: 18px 0 12px;
}

.rental-card p {
    color: #77675E;
    font-size: 14px;
    line-height: 1.7;
    margin: 7px 0;
}

.rental-price {
    border-top: 1px solid #E9DDBD;
    margin-top: 18px;
    padding-top: 16px;
    color: var(--maroon);
    font-size: 17px;
    font-weight: bold;
}

.rental-stock {
    display: inline-block;
    background: #F5EBD2;
    color: #795B16;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    margin-top: 12px;
}

/* ==============================
   FORM RENTAL
============================== */
.rental-form {
    margin-top: 35px;
}

.rental-section {
    background: var(--white);
    border: 1px solid #E6D29A;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(74,18,22,.06);
}

.rental-section h2 {
    color: var(--maroon);
    font-size: 23px;
    margin: 0 0 22px;
    padding-bottom: 14px;
    border-bottom: 1px solid #E9DDBD;
}

.rental-section label {
    display: block;
    color: var(--maroon);
    font-weight: bold;
    font-size: 15px;
    margin-top: 15px;
}

.rental-input {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #D8C9A5;
    background: #FFFEFA;
    border-radius: 10px;
    margin-top: 8px;
    font-size: 14px;
    color: #493A32;
    outline: none;
    transition: .2s;
}

.rental-input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(212,175,55,.15);
}

.rental-input:disabled {
    background: #eee;
    cursor: not-allowed;
}

.rental-card label {
    font-size: 14px;
}

.rental-error {
    color: #B42318;
    font-size: 13px;
    margin-top: 6px;
}

.rental-submit {
    display: block;
    width: 100%;
    padding: 17px;
    border: 1px solid var(--gold);
    border-radius: 35px;
    background: var(--maroon);
    color: white;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.rental-submit:hover {
    background: #762126;
    transform: translateY(-2px);
}

.rental-submit:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.empty-box {
    text-align: center;
    padding: 35px;
    background: var(--white);
    border: 1px solid var(--gold);
    border-radius: 18px;
    color: var(--maroon);
}

/* ==============================
   FOOTER
============================== */
.rental-footer {
    background: var(--maroon);
    border-top: 3px solid var(--gold);
    color: #F5EBD2;
    text-align: center;
    padding: 25px 15px;
    font-size: 14px;
}

.rental-footer strong {
    color: var(--gold-light);
}

/* ==============================
   RESPONSIVE
============================== */
@media(max-width: 1000px) {
    .nav-container {
        flex-wrap: wrap;
        justify-content: center;
    }

    .rental-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .nav-container {
        padding: 15px;
    }

    .nav-menu {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .nav-link {
        font-size: 15px;
    }

    .logo span {
        font-size: 19px;
    }

    .logo-img {
        width: 48px;
        height: 48px;
    }

    .nav-actions {
        justify-content: center;
    }

    .rental-hero {
        margin: 35px 15px 25px;
        padding: 45px 25px;
        min-height: 300px;
    }

    .rental-hero::after {
        right: 10px;
        font-size: 70px;
    }

    .rental-hero h1 {
        font-size: 36px;
    }

    .rental-grid {
        grid-template-columns: 1fr;
    }

    .rental-section {
        padding: 20px;
    }

    .welcome-box {
        padding: 25px 18px;
    }
}

@media(prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        scroll-behavior: auto !important;
        transition: none !important;
    }
}
</style>

{{-- ==============================
     NAVBAR
============================== --}}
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
            <a href="{{ route('rental.katalog') }}" class="nav-link active">Rental</a>
            <a href="{{ route('beranda') }}#kalender" class="nav-link">Kalender</a>
            <a href="{{ route('beranda') }}#galeri" class="nav-link">Galeri</a>
        </nav>

        <div class="nav-actions">
            @auth
                <span style="color:white;font-size:14px;">
                    {{ auth()->user()->name }}
                </span>

                @if(auth()->user()->role === 'customer')
                    <a href="{{ route('pesanan.index') }}" class="btn-small">
                        Pesanan Saya
                    </a>
                @else
                    <a href="{{ route('dashboard.' . auth()->user()->role) }}"
                       class="btn-small">
                        Dashboard
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-small">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-small">Masuk</a>
                <a href="{{ route('register') }}" class="btn-small">Daftar</a>
            @endauth
        </div>

    </div>
</header>

{{-- ==============================
     HERO
============================== --}}
<section class="rental-hero">
    <div class="hero-content">
        <div class="hero-label">SANGGAR TRI ARGA</div>

        <h1>Rental Kostum dan Alat Musik</h1>

        <p>
            Lengkapi kebutuhan pertunjukan dan acara budaya dengan
            pilihan kostum serta alat musik dari Sanggar Tri Arga.
            Pilih barang dan ajukan penyewaanmu.
        </p>
    </div>
</section>

<main class="rental-wrapper">

    {{-- ==============================
         WELCOME UNTUK TAMU
    ============================== --}}
    @guest
        <div class="welcome-box">
            <h3>Selamat datang di katalog rental Sanggar Tri Arga!</h3>

            <p>
                Silakan lihat koleksi kostum dan alat musik yang tersedia
                di sanggar kami. Untuk melihat harga, mengecek ketersediaan,
                dan melakukan pemesanan, silakan login terlebih dahulu.
            </p>

            <a href="{{ route('login') }}" class="btn-primary">
                Masuk untuk Rental
            </a>
        </div>
    @endguest

    {{-- ==============================
         KATALOG BARANG
    ============================== --}}
    <section id="katalog">

        <div class="section-heading">
            <p class="section-label">02 — PILIHAN BARANG</p>
            <h2>Koleksi Kostum dan Alat Musik</h2>
        </div>

        @if($items->isEmpty())

            <div class="empty-box">
                <h3>Belum Ada Barang Tersedia</h3>
                <p>Silakan hubungi pihak Sanggar Tri Arga untuk informasi lebih lanjut.</p>
            </div>

        @else

            @auth
                <form action="{{ route('rental.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="rental-form">

                    @csrf

                    <div class="rental-grid">

                        @foreach($items as $index => $item)

                            <article class="rental-card">

                                <span class="rental-number">
                                    BARANG {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <h3>{{ $item->name }}</h3>

                                <p>
                                    Kategori:
                                    {{ ucwords(str_replace('_', ' ', $item->category)) }}
                                </p>

                                <p>{{ $item->description }}</p>

                                <div class="rental-price">
                                    Rp{{ number_format($item->rental_price, 0, ',', '.') }}
                                    <small>/ hari</small>
                                </div>

                                <span class="rental-stock">
                                    Stok tersedia: {{ $item->stock_quantity }}
                                </span>

                                <label>
                                    <input type="checkbox"
                                           name="rentals[{{ $index }}][inventory_item_id]"
                                           value="{{ $item->id }}"
                                           data-item-checkbox
                                           {{ old("rentals.$index.inventory_item_id") ? 'checked' : '' }}>
                                    Pilih barang ini
                                </label>

                                <label>
                                    Jumlah barang

                                    <input type="number"
                                           class="rental-input"
                                           name="rentals[{{ $index }}][quantity]"
                                           min="1"
                                           max="{{ $item->stock_quantity }}"
                                           value="{{ old("rentals.$index.quantity", 1) }}"
                                           data-item-quantity>
                                </label>

                            </article>

                        @endforeach

                    </div>

                    {{-- TANGGAL RENTAL --}}
                    <div class="rental-section">
                        <h2>01. Tanggal Rental</h2>

                        <label>
                            Tanggal mulai

                            <input type="date"
                                   class="rental-input"
                                   name="rental_start_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('rental_start_date') }}"
                                   required>
                        </label>

                        <label>
                            Tanggal selesai

                            <input type="date"
                                   class="rental-input"
                                   name="rental_end_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('rental_end_date') }}"
                                   required>
                        </label>
                    </div>

                    {{-- PEMBAYARAN --}}
                    <div class="rental-section">
                        <h2>02. Pembayaran</h2>

                        <label>
                            Metode pembayaran

                            <select name="payment_method"
                                    class="rental-input"
                                    required>

                                <option value="">Pilih metode pembayaran</option>

                                @foreach([
                                    'transfer' => 'Transfer Bank',
                                    'qris' => 'QRIS',
                                    'ewallet' => 'E-Wallet'
                                ] as $value => $label)

                                    <option value="{{ $value }}"
                                        @selected(old('payment_method') === $value)>
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>
                        </label>

                        <label>
                            Nominal DP

                            <input type="number"
                                   class="rental-input"
                                   name="dp_amount"
                                   min="1"
                                   value="{{ old('dp_amount') }}"
                                   placeholder="Kosongkan untuk menggunakan DP minimum">
                        </label>

                        <label>
                            Bukti pembayaran

                            <input type="file"
                                   class="rental-input"
                                   name="proof"
                                   accept=".jpg,.jpeg,.png,.webp,.heic,.heif,.pdf"
                                   required>
                        </label>

                        <small>Format JPG, JPEG, PNG, WEBP, atau PDF. Maksimal 5 MB.</small>
                    </div>

                    {{-- CATATAN --}}
                    <div class="rental-section">
                        <h2>03. Catatan Tambahan</h2>

                        <textarea name="notes"
                                  class="rental-input"
                                  rows="4"
                                  placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
                    </div>

                    @if($errors->any())
                        <div class="rental-section" role="alert">
                            <strong style="color:#B42318;">
                                Periksa kembali data berikut:
                            </strong>

                            @foreach($errors->all() as $error)
                                <div class="rental-error">{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <button type="submit"
                            class="rental-submit"
                            {{ $items->isEmpty() ? 'disabled' : '' }}>
                        Kirim Pesanan Rental
                    </button>

                </form>
            @endauth

            @guest

                <div class="rental-grid">

                    @foreach($items as $item)

                        <article class="rental-card">

                            <span class="rental-number">
                                BARANG {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <h3>{{ $item->name }}</h3>

                            <p>
                                Kategori:
                                {{ ucwords(str_replace('_', ' ', $item->category)) }}
                            </p>

                            <p>{{ $item->description }}</p>

                            <span class="rental-stock">
                                Stok tersedia: {{ $item->stock_quantity }}
                            </span>

                            <div class="rental-price">
                                Login untuk melihat harga
                            </div>

                        </article>

                    @endforeach

                </div>

            @endguest

        @endif

    </section>

</main>

{{-- ==============================
     FOOTER
============================== --}}
<footer class="rental-footer">
    <strong>SANGGAR TRI ARGA</strong>
    <p>Melestarikan Seni dan Budaya Nusantara.</p>
    <small>&copy; {{ date('Y') }} Sanggar Tri Arga. All Rights Reserved.</small>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.rental-card').forEach(function (card) {

        const checkbox = card.querySelector('[data-item-checkbox]');
        const quantity = card.querySelector('[data-item-quantity]');

        if (!checkbox || !quantity) return;

        function updateQuantity() {
            quantity.disabled = !checkbox.checked;
            quantity.required = checkbox.checked;
        }

        checkbox.addEventListener('change', updateQuantity);

        updateQuantity();
    });

    // Pastikan tanggal selesai tidak sebelum tanggal mulai
    const startDate = document.querySelector('[name="rental_start_date"]');
    const endDate = document.querySelector('[name="rental_end_date"]');

    if (startDate && endDate) {

        startDate.addEventListener('change', function () {
            endDate.min = this.value;

            if (endDate.value && endDate.value < this.value) {
                endDate.value = this.value;
            }
        });
    }

});
</script>

@endsection
