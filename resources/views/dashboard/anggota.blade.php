
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ $namaPeran }} - Sanggar Tri Arga</title>

    <style>
        :root {
            --maroon: #681d25;
            --maroon-dark: #4a1219;
            --maroon-soft: #852b32;
            --gold: #d4af37;
            --gold-soft: #f1d47b;
            --cream: #faf6eb;
            --sidebar: #fffaf0;
            --white: #fff;
            --text: #292522;
            --muted: #898176;
            --border: #eee5d5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            color: var(--maroon);
        }

        /* HEADER - SAMA DENGAN OWNER */
        .topbar {
            height: 76px;
            background: var(--maroon);
            border-bottom: 3px solid var(--gold);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            background: white;
            object-fit: contain;
        }

        .brand small {
            color: var(--gold);
            display: block;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .brand strong {
            font-size: 19px;
            color: white;
            letter-spacing: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-chip {
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: white;
            display: inline-block;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 1px solid #b98b8b;
            border-radius: 8px;
            padding: 9px 17px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-outline:hover {
            background: white;
            color: var(--maroon);
        }

        /* LAYOUT */
        .shell {
            display: flex;
            min-height: calc(100vh - 76px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: #fffaf0;
            border-right: 1px solid var(--border);
            padding: 28px 15px;
        }

        .menu-label {
            color: #a49a87;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 0 14px 20px;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            border-radius: 10px;
            color: #665e54;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-item:hover,
        .menu-item.active {
            background: var(--maroon);
            color: white;
        }

        .menu-item.active {
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        /* MAIN CONTENT */
        .content {
            flex: 1;
            min-width: 0;
            padding: 32px 35px 45px;
        }

        .content-inner {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        /* HERO - SAMA DENGAN OWNER */
        .hero {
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

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero .eyebrow {
            color: #f1d47b;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: bold;
            margin: 0 0 13px;
        }

        .hero h1 {
            color: white;
            font-size: clamp(25px, 3vw, 37px);
            margin: 0 0 12px;
            line-height: 1.2;
        }

        .hero p {
            color: #f4e5df;
            font-size: 14px;
            margin: 0;
            line-height: 1.6;
        }

        .hero-decoration {
            position: absolute;
            right: 55px;
            top: 15px;
            font-size: 115px;
            color: rgba(222, 177, 100, .13);
        }

        /* ALERT */
        .flash {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 17px;
            background: #e8f4e9;
            color: #28643b;
            border-left: 4px solid #4a9a5e;
            font-size: 13px;
        }

        .flash.error {
            background: #f9e9e7;
            color: #842b27;
            border-left-color: #b83d36;
        }

        /* SECTION HEADING */
        .section-heading {
            margin: 25px 0 15px;
        }

        .section-title {
            color: var(--maroon-dark);
            font-size: 23px;
            margin: 0 0 6px;
        }

        .section-sub {
            color: var(--muted);
            font-size: 12px;
            margin: 0 0 18px;
            line-height: 1.6;
        }

        .section-gap {
            margin-top: 30px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat {
            display: flex;
            align-items: center;
            gap: 13px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px 15px;
            min-height: 115px;
            box-shadow: 0 4px 14px rgba(74,18,21,.045);
            transition: .2s;
            min-width: 0;
        }

        .stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(74,18,21,.08);
        }

        .stat .ico {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .ico-a {
            background: #f5e8e8;
            color: var(--maroon);
        }

        .ico-b {
            background: #eae9f1;
            color: #44456d;
        }

        .ico-c {
            background: #e7f0e7;
            color: #557a59;
        }

        .ico-d {
            background: #f7edcf;
            color: #8a6a12;
        }

        .stat-info {
            min-width: 0;
        }

        .stat .lbl {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
            display: block;
        }

        .stat .val {
            display: block;
            color: var(--maroon-dark);
            font-size: 23px;
            font-weight: bold;
            line-height: 1.3;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .stat .val small {
            font-size: 11px;
            font-weight: normal;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 21px;
            margin-bottom: 17px;
            box-shadow: 0 4px 15px rgba(74,18,21,.045);
            min-width: 0;
        }

        .card h2,
        .card h3 {
            color: var(--maroon-dark);
            margin: 0;
        }

        .card h3 {
            font-size: 19px;
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }

        .muted {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .empty {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
            padding: 8px 0;
        }

        /* BADGE */
        .badge {
            display: inline-block;
            background: #f7efd9;
            color: #896a20;
            font-size: 11px;
            font-weight: bold;
            padding: 7px 12px;
            border-radius: 30px;
        }

        .badge-ok {
            background: #e2f1e6;
            color: #27693f;
        }

        .badge-no {
            background: #fbeaea;
            color: #983131;
        }

        /* INFO */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin: 17px 0 5px;
        }

        .info-grid div {
            color: var(--text);
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .info-grid b {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: normal;
            margin-bottom: 4px;
        }

        /* ACTION BUTTON */
        .actions {
            display: flex;
            gap: 9px;
            margin-top: 17px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--maroon);
            color: white;
            border: 0;
            cursor: pointer;
            padding: 10px 18px;
            border-radius: 8px;
            font-family: inherit;
            font-weight: bold;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .btn:hover {
            background: var(--maroon-dark);
            transform: translateY(-2px);
        }

        .btn-terima {
            background: #27845b;
        }

        .btn-terima:hover {
            background: #1d6b49;
        }

        .btn-tolak {
            background: #b94040;
        }

        .btn-tolak:hover {
            background: #983131;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .table th {
            text-align: left;
            color: var(--maroon-dark);
            padding: 12px;
            background: #fffaf0;
        }

        .table td {
            padding: 14px 12px;
            border-top: 1px solid var(--border);
        }

        .r {
            text-align: right;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .content {
                padding: 25px 22px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 13px 15px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .menu-label {
                margin: 0 0 10px 8px;
            }

            .menu-list {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .menu-item {
                padding: 11px 10px;
                margin: 0;
                font-size: 12px;
                gap: 9px;
            }

            .content {
                padding: 22px 17px;
            }

            .hero {
                padding: 28px 23px;
                min-height: 160px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .hero-decoration {
                right: 15px;
                font-size: 80px;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                padding: 0 14px;
                height: 68px;
            }

            .brand-logo {
                width: 40px;
                height: 40px;
            }

            .brand strong {
                font-size: 16px;
            }

            .topbar-right {
                gap: 8px;
            }

            .user-chip {
                font-size: 11px;
            }

            .btn-outline {
                padding: 8px 11px;
                font-size: 11px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .stat {
                min-height: 90px;
                padding: 14px;
            }

            .stat .val {
                font-size: 21px;
            }

            .info-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .hero p {
                font-size: 12px;
            }

            .card {
                padding: 17px;
            }

            .card h3 {
                font-size: 17px;
            }

            .section-title {
                font-size: 20px;
            }

            .user-chip .dot {
                width: 8px;
                height: 8px;
            }
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <header class="topbar">
        <div class="brand">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo Sanggar"
                class="brand-logo"
                onerror="this.style.display='none'"
            >

            <div>
                <small>SANGGAR</small>
                <strong>TRI ARGA</strong>
            </div>
        </div>

        <div class="topbar-right">
            <span class="user-chip">
                <i class="dot"></i>
                {{ auth()->user()->name }}
            </span>

            @if(\Illuminate\Support\Facades\Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline">
                        Keluar
                    </button>
                </form>
            @endif
        </div>
    </header>

    <div class="shell">

        {{-- SIDEBAR --}}
        <aside class="sidebar">
            <p class="menu-label">MENU UTAMA</p>

            <nav class="menu-list">
                <a href="{{ url('/dashboard/' . strtolower($namaPeran)) }}"
                   class="menu-item active">
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="#jadwal" class="menu-item">
                    <span class="menu-icon">▤</span>
                    Jadwal Acara
                </a>

                <a href="#tawaran" class="menu-item">
                    <span class="menu-icon">♪</span>
                    Tawaran Tugas
                </a>

                <a href="#riwayat" class="menu-item">
                    <span class="menu-icon">◷</span>
                    Riwayat Tugas
                </a>

                {{-- Menu peminjaman barang: hanya untuk Helper --}}
                @if($namaPeran === 'Helper')
                    <a href="{{ route('helper.peminjaman.index') }}"
                       class="menu-item">
                        <span class="menu-icon">⇄</span>
                        Peminjaman Barang
                    </a>
                @endif
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="content">
            <div class="content-inner">

                {{-- HERO --}}
                <section class="hero">
                    <div class="hero-content">
                        <p class="eyebrow">
                            PANEL {{ strtoupper($namaPeran) }}
                        </p>

                        <h1>
                            Halo, {{ auth()->user()->name }}!
                        </h1>

                        <p>
                            Selamat datang di Dashboard {{ $namaPeran }} Tri Arga Dance Company.
                        </p>

                        <p style="margin-top:5px;">
                            Periksa tawaran tugas dan jadwal acara Anda di sini.
                        </p>
                    </div>

                    <div class="hero-decoration">✦</div>
                </section>

                {{-- NOTIFIKASI --}}
                @if(session('status'))
                    <div class="flash">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="flash error">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- RINGKASAN --}}
                <div class="section-heading">
                    <h2 class="section-title">Ringkasan Aktivitas</h2>
                    <p class="section-sub">
                        Pantau tugas dan honorarium Anda.
                    </p>
                </div>

                <section class="stats">

                    <article class="stat">
                        <span class="ico ico-a">▦</span>
                        <div class="stat-info">
                            <span class="lbl">Jadwal Mendatang</span>
                            <strong class="val">
                                {{ $jadwalMendatang->count() }}
                                <small>acara</small>
                            </strong>
                        </div>
                    </article>

                    <article class="stat">
                        <span class="ico ico-c">✓</span>
                        <div class="stat-info">
                            <span class="lbl">Presensi Tercatat</span>
                            <strong class="val">
                                {{ $jumlahHadir }}
                                <small>tugas</small>
                            </strong>
                        </div>
                    </article>

                    <article class="stat">
                        <span class="ico ico-b">◷</span>
                        <div class="stat-info">
                            <span class="lbl">Menunggu Presensi</span>
                            <strong class="val">
                                {{ $jumlahBelumPresensi }}
                                <small>tugas</small>
                            </strong>
                        </div>
                    </article>

                    <article class="stat">
                        <span class="ico ico-d">Rp</span>
                        <div class="stat-info">
                            <span class="lbl">Total Honorarium Diterima</span>
                            <strong class="val">
                                Rp{{ number_format($totalHonorDiterima, 0, ',', '.') }}
                            </strong>
                        </div>
                    </article>

                </section>

                {{-- PEMINJAMAN BARANG (khusus Helper) --}}
                @if($namaPeran === 'Helper' && $peminjamanRingkas)
                    <h2 class="section-title" id="peminjaman">
                        Peminjaman Barang
                    </h2>

                    <p class="section-sub">
                        Pinjam kostum atau alat musik untuk acara, lalu catat pengembaliannya.
                    </p>

                    <section class="card">
                        <div class="card-head">
                            <h3>Status Peminjaman Saya</h3>

                            <span class="badge">
                                {{ $peminjamanRingkas['dipinjam'] > 0 ? 'Ada barang belum dikembalikan' : 'Semua barang aman' }}
                            </span>
                        </div>

                        <div class="info-grid">
                            <div>
                                <b>Menunggu persetujuan owner</b>
                                {{ $peminjamanRingkas['menunggu'] }} pengajuan
                            </div>

                            <div>
                                <b>Sudah disetujui, siap diambil</b>
                                {{ $peminjamanRingkas['disetujui'] }} pengajuan
                            </div>

                            <div>
                                <b>Sedang dipinjam (belum dikembalikan)</b>
                                {{ $peminjamanRingkas['dipinjam'] }} pengajuan
                            </div>
                        </div>

                        <div class="actions">
                            <a href="{{ route('helper.peminjaman.index') }}" class="btn">
                                Kelola Peminjaman
                            </a>
                        </div>
                    </section>
                @endif

                {{-- JADWAL MENDATANG --}}
                <h2 class="section-title" id="jadwal">
                    Jadwal Acara Mendatang
                </h2>

                <p class="section-sub">
                    Acara yang sudah Anda terima.
                </p>

                @forelse($jadwalMendatang as $jadwal)
                    <section class="card">

                        <div class="card-head">
                            <h3>{{ $jadwal->order->code }}</h3>

                            <span class="badge">
                                {{ $jadwal->order->package->name ?? 'Rental' }}
                            </span>
                        </div>

                        <div class="info-grid">
                            <div>
                                <b>Tanggal</b>
                                {{ $jadwal->event_date?->format('d-m-Y') ?? $jadwal->order->event_date?->format('d-m-Y') }}
                            </div>

                            <div>
                                <b>Waktu</b>
                                {{ $jadwal->order->event_time ?: '-' }}
                            </div>

                            <div>
                                <b>Lokasi</b>
                                {{ $jadwal->order->event_location ?: '-' }}
                            </div>

                            @if($jadwal->instrument)
                                <div>
                                    <b>Instrumen</b>
                                    {{ $jadwal->instrument }}
                                </div>
                            @endif
                        </div>

                    </section>
                @empty
                    <section class="card">
                        <p class="empty">
                            Belum ada jadwal acara mendatang.
                        </p>
                    </section>
                @endforelse

                {{-- TAWARAN TUGAS --}}
                <h2 class="section-title section-gap" id="tawaran">
                    Tawaran Tugas
                </h2>

                <p class="section-sub">
                    Terima atau tolak tugas yang ditawarkan Korlap.
                </p>

                @forelse($tawaran as $item)
                    <section class="card">

                        <div class="card-head">
                            <h3>{{ $item->order->code }}</h3>

                            <span class="badge">
                                Menunggu Respons
                            </span>
                        </div>
                        @include('dashboard.partials.tanda-acara', [
                            'statusPesanan' => $item->order->status,
                            'tanggalAcara'  => $item->order->event_date,
                        ])

                        <div class="info-grid">
                            <div>
                                <b>Tanggal</b>
                                {{ $item->order->event_date->format('d-m-Y') }}
                            </div>

                            <div>
                                <b>Waktu</b>
                                {{ $item->order->event_time }}
                            </div>

                            <div>
                                <b>Lokasi</b>
                                {{ $item->order->event_location }}
                            </div>

                            <div>
                                <b>Pelanggan</b>
                                {{ $item->order->customer->name ?? '-' }}
                            </div>

                            <div>
                                <b>Paket</b>
                                {{ $item->order->package->name ?? '-' }}
                            </div>

                            <div>
                                <b>Peran</b>
                                {{ $namaPeran }}
                            </div>
                        </div>

                        @php
                            $tawaranAktif = $item->order->status === 'approved'
                                && $item->order->event_date
                                && $item->order->event_date->toDateString() >= now('Asia/Jakarta')->toDateString();
                        @endphp

                        @if ($tawaranAktif)
                        <div class="actions">

                            <form method="POST"
                                  action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="accept">

                                <button type="submit" class="btn btn-terima">
                                    Terima
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="reject">

                                <button type="submit" class="btn btn-tolak">
                                    Tolak
                                </button>
                            </form>

                        </div>
                        @else
                            <p class="muted">Tawaran ini sudah tidak dapat ditanggapi karena acaranya sudah lewat, selesai, atau dibatalkan.</p>
                        @endif
                    </section>
                @empty
                    <section class="card">
                        <p class="empty">
                            Belum ada tawaran tugas untuk Anda.
                        </p>
                    </section>
                @endforelse

                {{-- RIWAYAT TUGAS --}}
                <h2 class="section-title section-gap" id="riwayat">
                    Riwayat Tugas
                </h2>

                <p class="section-sub">
                    Semua tugas yang pernah Anda terima.
                </p>

                @forelse($tugasSaya as $item)
                    <section class="card">

                        <div class="card-head">
                            <h3>{{ $item->order->code }}</h3>

                            <span class="badge">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>
                        @include('dashboard.partials.tanda-acara', [
                            'statusPesanan' => $item->order->status,
                            'tanggalAcara'  => $item->order->event_date,
                        ])

                        <div class="info-grid">

                            <div>
                                <b>Tanggal</b>
                                {{ $item->order->event_date->format('d-m-Y') }}
                            </div>

                            <div>
                                <b>Lokasi</b>
                                {{ $item->order->event_location }}
                            </div>

                            @if($item->instrument)
                                <div>
                                    <b>Instrumen</b>
                                    {{ $item->instrument }}
                                </div>
                            @endif

                            <div>
                                <b>Presensi</b>
                                {{ $item->attended_at
                                    ? 'Hadir (' . $item->attended_at->format('d-m-Y H:i') . ')'
                                    : 'Belum tercatat' }}
                            </div>

                            <div>
                                <b>Honorarium</b>
                                {{ $item->honorarium
                                    ? 'Rp' . number_format((float) $item->honorarium->amount, 0, ',', '.') . ' (sudah dicairkan)'
                                    : 'Belum dicairkan' }}
                            </div>

                        </div>

                    </section>
                @empty
                    <section class="card">
                        <p class="empty">
                            Belum ada riwayat tugas.
                        </p>
                    </section>
                @endforelse

            </div>
        </main>
    </div>

</body>
</html>
