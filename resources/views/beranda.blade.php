@extends('layouts.app')

@section('title', 'Sanggar Tri Arga - Seni dan Pertunjukan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modal.css') }}">
<style>
/* Hilangkan ruang kosong akibat section setinggi layar */
.page-section { min-height: 0 !important; height: auto !important; scroll-margin-top: 105px; }
.page-section.section { padding-top: 72px; padding-bottom: 72px; }

#paket.section { padding-top: 24px; }
#beranda.hero { display: block; padding: 100px 24px 64px; background: #F5EBD2; }
.st-wrap { max-width: 1150px; width: 100%; margin: 0 auto; display: grid; grid-template-columns: 1.1fr .9fr; gap: 64px; align-items: center; }
#beranda h1 { font-size: clamp(34px, 3.6vw, 54px); line-height: 1.1; margin: 0 0 20px; }

/* Bingkai lengkung bergaris emas */
.st-foto { height: 400px; border: 3px solid #D4AF37; border-radius: 260px 260px 16px 16px; padding: 10px; box-sizing: border-box; }
.st-foto img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 248px 248px 8px 8px; }


/* Samakan tampilan tombol <button> dan <a> */
button.btn-primary, .nav-actions button { font-family: inherit; cursor: pointer; }
.nav-actions button { border: 0; }

@media (max-width: 800px) {
  .st-wrap { grid-template-columns: 1fr; }
  .st-foto { height: 380px; }
}
/* Gradasi navbar */
.navbar { background: linear-gradient(90deg, #2A080B 0%, #6B1D22 35%, #9A3A2A 65%, #4A1216 100%) !important; }
/* Navbar lebih besar */
.navbar .nav-container { max-width: 1600px; min-height: 88px; gap: 24px; }
.navbar .logo-img { width: 54px; height: 54px; }
.navbar .logo span { font-size: 22px; }
.navbar .nav-link { font-size: 17px; }
.navbar .nav-menu { gap: 28px; }
.navbar .nav-actions { display: flex; align-items: center; gap: 14px; }
.navbar .nav-actions > span { font-size: 14px !important; }
.navbar .btn-small { font-size: 15px; padding: 11px 20px; }
/* Garis pucuk rebung (motif songket) di bawah navbar */
.navbar::after { content: ""; position: absolute; left: 0; right: 0; top: 100%; height: 14px; pointer-events: none;
  background: linear-gradient(135deg, #D4AF37 25%, transparent 25%) 0 0/28px 28px, linear-gradient(225deg, #D4AF37 25%, transparent 25%) 0 0/28px 28px; }

.page-section { scroll-margin-top: 95px; }

/* Judul, kartu, tombol */
.section-heading h2, .calendar-text h2 { font-size: clamp(26px, 2.4vw, 36px); color: #4A1216; }
.section-label { color: #8A5A0A; font-size: 15px; }
.package-card h3 { font-size: 22px; }
.package-card p { font-size: 15px; line-height: 1.6; }
.package-card.card-navy { background: linear-gradient(160deg, #263B63, #0D1626); }
.package-card.card-red { background: linear-gradient(160deg, #8A2A30, #3A0D10); }
.package-card.card-yellow { background: linear-gradient(160deg, #FCE68A, #D4AF37); }
.package-card, .inventory-card, .gallery-card, .calendar-box { border-radius: 24px; box-shadow: 0 18px 40px rgba(74,18,22,.18); }
.addons-navy-banner { background: linear-gradient(135deg, #6B1D22, #2A080B); border-radius: 24px; }
.gallery-card { overflow: hidden; }
.gallery-card img { width: 100%; height: 270px; object-fit: cover; transition: transform .4s; }
.gallery-card:hover img { transform: scale(1.05); }
.hero-buttons .btn-primary { font-size: 16px; padding: 13px 28px; }
#beranda .hero-description { font-size: 17px; }

@media (max-width: 1300px) {
  .navbar .nav-container { flex-wrap: wrap; justify-content: center; padding-block: 12px; }
  .navbar .nav-link { font-size: 18px; }
  .navbar .nav-menu { gap: 22px; }
}
@media (max-width: 800px) { .navbar { position: relative; } #beranda.hero { padding-top: 48px; } }
@media (prefers-reduced-motion: reduce) { .gallery-card img { transition: none; } }
/* Satu warna latar penuh, tanpa kotak terpisah */
body, .main-container, .main-container > .page-section { background: #F5EBD2 !important; }
#beranda.hero { padding-top: 120px; }
/* Judul di tengah dengan garis emas */
.section-heading { flex-direction: column; align-items: center; text-align: center; gap: 12px; margin-bottom: 36px; }
.section-heading h2::after { content: ""; display: block; width: 90px; height: 4px; margin: 14px auto 0; border-radius: 4px; background: #D4AF37; }
/* Kotak kalender */
.calendar-box { display: grid; grid-template-columns: .9fr 1.1fr; gap: 40px; align-items: center; padding: 40px !important; background: #4A1216 !important; border: 2px solid #D4AF37; }
.calendar-box .calendar-text h2 { color: #FFD966; }
.calendar-box .calendar-text p { color: #F5EBD2; }
.calendar-box .calendar-text .section-label { color: #D4AF37; }
.calendar-box .mini-calendar { width: 100%; box-sizing: border-box; margin: 0; padding: 26px; background: #FFFDF8; border-radius: 18px; }
.calendar-dates { gap: 6px !important; }
.calendar-dates span { display: flex; align-items: center; justify-content: center; min-height: 42px; border-radius: 10px; }
.calendar-dates span[title="Tersedia"] { background: #DDF3E4; color: #14532D; box-shadow: none !important; }
.calendar-dates span[title^="Terbatas"] { background: #FDE9BF; color: #7A4A00; box-shadow: none !important; }
.calendar-dates span[title="Penuh"] { background: #F9D2CE; color: #8B1C13; box-shadow: none !important; }
.calendar-header a, .calendar-header > span > span { display: inline-block; padding: 2px 12px; font-size: 24px; }
@media (max-width: 900px) { .calendar-box { grid-template-columns: 1fr; padding: 20px !important; } .calendar-box .mini-calendar { padding: 14px; } }
</style>
@endpush

@section('content')
    <header class="navbar">
        <div class="nav-container">
            <a href="#beranda" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar Tri Arga" class="logo-img">
                <span>SANGGAR <strong>TRIARGA</strong></span>
            </a>
            <nav class="nav-menu" id="navMenu">
                <a href="#beranda" class="nav-link active">Beranda</a>
                <a href="#paket" class="nav-link">Paket</a>
                <a href="{{ route('rental.katalog') }}" class="nav-link">Rental</a>
                <a href="#kalender" class="nav-link">Kalender</a>
                <a href="#galeri" class="nav-link">Galeri</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <span style="color: #fff; font-size: 13px; margin-right: 8px;">{{ auth()->user()->name }}</span>
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('pesanan.index') }}" class="btn-small btn-yellow">Pesanan Saya</a>
                    @else
                        <a href="{{ route('dashboard.' . auth()->user()->role) }}" class="btn-small btn-yellow">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-small btn-yellow">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-small btn-yellow">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-small btn-yellow">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="main-container">

<section class="page-section hero" id="beranda">
    <div class="st-wrap">
        <div>
            <h1>Hadirkan Seni di Setiap Momen</h1>
            <p class="hero-description">
                Temukan paket pertunjukan tari dan musik, kostum, serta perlengkapan untuk melengkapi acara spesial Anda dengan nuansa budaya nusantara.
            </p>
            <div class="hero-buttons">
                <a href="#paket" class="btn-primary">Lihat Paket</a>
                @auth
                    @if (auth()->user()->role === 'owner')
                        <a href="{{ route('owner.pesanan.create') }}" class="btn-primary">Buat Pesanan</a>
                    @elseif (auth()->user()->role === 'customer')
                        <a href="{{ route('pesan') }}" class="btn-primary">Buat Pesanan</a>
                    @else
                        <a href="{{ route('dashboard.' . auth()->user()->role) }}" class="btn-primary">Dashboard</a>
                    @endif
                @else
                    <button type="button" class="btn-primary" id="btnBuatPesanan">Buat Pesanan</button>
                @endauth
            </div>
        </div>
        <div class="st-foto">
            <img src="{{ asset('images/pertunjukan tari.png') }}" alt="Pertunjukan tari Sanggar Tri Arga">
        </div>
    </div>
</section>

        <section class="page-section packages section" id="paket">
            <div class="inner-content">
                <div class="section-heading">
                    <div>
                        <p class="section-label">PERTUNJUKAN</p>
                        <h2>Pilih Pertunjukan untuk Acara Anda</h2>
                    </div>
                </div>

                <div class="package-grid">
                    @php
                        $warna = ['card-navy', 'card-red', 'card-yellow'];
                        $ikon  = ['✦', '◇', '♫'];
                    @endphp
                    @forelse ($paket as $p)
                        <article class="package-card {{ $warna[$loop->index % 3] }}">
                            <div class="package-top">
                                <span class="package-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="status available">Tersedia</span>
                            </div>
                            <div class="package-icon">{{ $ikon[$loop->index % 3] }}</div>
                            <h3>{{ $p->name }}</h3>
                            <p>{{ $p->description }}</p>
                            <div class="package-bottom">
                                <small>Mulai dari</small>
                                <strong>Rp{{ number_format($p->price, 0, ',', '.') }}</strong>
                            </div>
                        </article>
                    @empty
                        <p>Belum ada paket yang tersedia.</p>
                    @endforelse
                </div>

                <div class="addons-navy-banner">
                    <div class="addons-text">
                        <p class="section-label-gold">OPSI TAMBAHAN</p>
                        <h2>Sesuaikan kebutuhan acara Anda</h2>
                        <p>Tambahkan kebutuhan ekstra pada pesanan Anda sesuai dengan konsep acara.</p>
                    </div>
                    <div class="addons-list-box">
                        @foreach ($addons as $a)
                            <div class="addon-item">
                                <div class="addon-item-info">
                                    <h4>{{ $a->name }}</h4>
                                    <p>{{ $a->description }}</p>
                                </div>
                                <span class="addon-item-price">+Rp{{ number_format($a->price, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="page-section section" id="barang">
            <div class="inner-content">
                <div class="section-heading">
                    <div>
                        <p class="section-label">KATALOG BARANG</p>
                        <h2>Kostum dan Alat Musik</h2>
                    </div>
                </div>

                <div class="inventory-grid">
                    @foreach ([
                        ['katalog.kostum', 'coverbajuadat.png', 'costume', '74, 18, 21', 'KOSTUM', 'Kostum Tari', 'Koleksi Kostum untuk Pertunjukan'],
                        ['katalog.alat', 'coverkatalogalatmusik.png', 'instrument', '13, 22, 38', 'ALAT MUSIK', 'Alat Musik', 'Gamelan, Kendang, Flute, Keyboard'],
                    ] as [$rute, $gambar, $kelas, $rgb, $label, $judul, $ket])
                        <a href="{{ route($rute) }}" class="inventory-card">
                            <div class="inventory-image {{ $kelas }}" style="background-image: url('{{ asset('images/' . $gambar) }}'); background-size: cover; background-position: center; position: relative;">
                                <div style="position: absolute; inset: 0; background: rgba({{ $rgb }}, 0.45); display: flex; align-items: center; justify-content: center;">
                                    <span style="font-family: 'Times New Roman', Times, serif; font-size: 26px; color: var(--gold); font-weight: bold; letter-spacing: 2px; text-shadow: 0 2px 4px rgba(0,0,0,0.6);">{{ $label }}</span>
                                </div>
                            </div>
                            <div class="inventory-info">
                                <div>
                                    <h3>{{ $judul }}</h3>
                                    <p>{{ $ket }}</p>
                                </div>
                                <span class="inventory-btn-link">LIHAT KATALOG</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="page-section calendar-preview section" id="kalender">
            <div class="inner-content">
                <div class="calendar-box">
                    <div class="calendar-text">
                        <p class="section-label">KETERSEDIAAN</p>
                        <h2>Cek Tanggal Acara Anda</h2>
                        <p>Maksimal 3 acara dapat diterima dalam satu hari. Status tanggal akan diperbarui secara realtime oleh owner berdasarkan pesanan masuk.</p>
                    </div>

                    <div class="mini-calendar">
                        <div class="calendar-header">
                            <strong id="calendar-month-year">{{ $kalender['judul'] }}</strong>
                            <span>
                                @if ($kalender['prev'])
                                    <a href="{{ route('beranda', ['bulan' => $kalender['prev']]) }}#kalender" style="text-decoration: none; color: inherit;" title="Bulan sebelumnya">‹</a>
                                @else
                                    <span style="opacity: .3;">‹</span>
                                @endif
                                &nbsp;
                                @if ($kalender['next'])
                                    <a href="{{ route('beranda', ['bulan' => $kalender['next']]) }}#kalender" style="text-decoration: none; color: inherit;" title="Bulan berikutnya">›</a>
                                @else
                                    <span style="opacity: .3;">›</span>
                                @endif
                            </span>
                        </div>
                        <div class="calendar-days">
                            <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                        </div>
                        <div class="calendar-dates" id="realtime-calendar-dates">
                            @for ($i = 0; $i < $kalender['kosong_awal']; $i++)<span></span>@endfor
                            @foreach ($kalender['sel'] as $s)
                                @if ($s['status'] === 'lewat')
                                    <span style="opacity: .35;">{{ $s['hari'] }}</span>
                                @elseif ($s['status'] === 'penuh')
                                    <span title="Penuh" style="box-shadow: inset 0 -4px 0 var(--red-bright);">{{ $s['hari'] }}</span>
                                @elseif ($s['status'] === 'terbatas')
                                    <span title="Terbatas (sisa 1 slot)" style="box-shadow: inset 0 -4px 0 var(--orange-bright);">{{ $s['hari'] }}</span>
                                @else
                                    <span title="Tersedia" style="box-shadow: inset 0 -4px 0 var(--green);">{{ $s['hari'] }}</span>
                                @endif
                            @endforeach
                        </div>
                        <div class="calendar-legend">
                            <span><i class="available-dot"></i> Tersedia</span>
                            <span><i class="busy-dot"></i> Terbatas</span>
                            <span><i class="full-dot"></i> Penuh</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="page-section section" id="galeri">
            <div class="inner-content">
                <div class="section-heading">
                    <div>
                        <p class="section-label">GALERI</p>
                        <h2>Momen Pertunjukan Kami</h2>
                    </div>
                    <a href="https://instagram.com/triarga_dc" target="_blank" class="instagram-link">
                        Lihat lebih lengkap di Instagram <strong>@@triarga_dc</strong>
                    </a>
                </div>
                <div class="gallery-grid">
                    @foreach (['tari tradisisonal' => 'Tari Tradisional', 'pertunjukan tari' => 'Pertunjukan Tari', 'musik & karawitan' => 'Musik dan Karawitan'] as $file => $nama)
                        <div class="gallery-card">
                            <img src="{{ asset('images/' . $file . '.png') }}" alt="{{ $nama }}">
                            <span>{{ $nama }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @guest
    <div style="text-align: center; padding: 18px 0; font-size: 12px; color: var(--muted);">
        Anggota tim sanggar? <a href="{{ route('login.pekerja') }}" style="color: var(--maroon); font-weight: 700;">Masuk sebagai pekerja</a>
    </div>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-icon">⚠️</div>
            <h3>Akun Diperlukan</h3>
            <p>Untuk membuat pesanan, silakan masuk jika Anda sudah memiliki akun, atau daftar terlebih dahulu jika belum memiliki akun.</p>
            <div class="modal-actions-custom">
                <a href="{{ route('login') }}" class="btn-modal-nav">Masuk</a>
                <a href="{{ route('register') }}" class="btn-modal-nav">Daftar</a>
            </div>
            <button type="button" id="closeModal" class="modal-close-text">Tutup</button>
        </div>
    </div>
    @endguest
@endsection

@push('scripts')
<script>
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.page-section');

    window.addEventListener('scroll', () => {
        let current = 'beranda';
        sections.forEach(section => {
            if (window.scrollY >= section.offsetTop - 150) current = section.id;
        });
        navLinks.forEach(link => link.classList.toggle('active', link.getAttribute('href') === '#' + current));
    });

    const btnBuatPesanan = document.getElementById('btnBuatPesanan');
    const loginModal = document.getElementById('loginModal');
    const closeModal = document.getElementById('closeModal');

    if (btnBuatPesanan && loginModal) {
        btnBuatPesanan.addEventListener('click', () => loginModal.style.display = 'flex');
        closeModal.addEventListener('click', () => loginModal.style.display = 'none');
        window.addEventListener('click', e => {
            if (e.target === loginModal) loginModal.style.display = 'none';
        });
    }
</script>
@endpush