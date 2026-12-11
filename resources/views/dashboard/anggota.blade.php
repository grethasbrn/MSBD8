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
            --maroon-soft: #832a32;
            --gold: #d4af37;
            --gold-soft: #f1d47b;
            --cream: #faf6eb;
            --sidebar: #fffaf0;
            --text: #665e54;
            --muted: #898176;
            --line: #ede4d4;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Georgia, "Times New Roman", serif; background: var(--cream); color: var(--text); }
        a { color: var(--maroon); }

        /* Header */
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 32px; min-height: 74px; background: var(--maroon); border-bottom: 3px solid var(--gold); color: #fff; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand-logo { width: 50px; height: 50px; border-radius: 6px; background: #fff; object-fit: contain; }
        .brand small { color: var(--gold); letter-spacing: 1px; display: block; }
        .brand strong { font-size: 21px; letter-spacing: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .user-chip { font-weight: bold; font-size: 15px; display: flex; align-items: center; gap: 8px; }
        .dot { width: 12px; height: 12px; border-radius: 50%; background: #fff; display: inline-block; }
        .btn-outline { background: transparent; color: #fff; cursor: pointer; border: 1px solid rgba(255,255,255,.7); border-radius: 8px; padding: 9px 18px; font-family: inherit; font-weight: bold; font-size: 14px; }
        .btn-outline:hover { background: rgba(255,255,255,.12); }

        /* Layout */
        .shell { display: flex; min-height: calc(100vh - 74px); }
        .sidebar { width: 228px; flex-shrink: 0; padding: 26px 15px; border-right: 1px solid var(--line); background: var(--sidebar); }
        .menu-label { color: #a49a87; font-weight: bold; letter-spacing: 2px; font-size: 12px; margin: 0 0 20px 14px; }
        .menu-item { display: flex; align-items: center; gap: 13px; padding: 14px; margin-bottom: 8px; border-radius: 10px; color: var(--text); text-decoration: none; font-size: 16px; font-weight: normal; }
        .menu-item:hover { background: #f5ecda; }
        .menu-item.active { background: var(--maroon); color: #fff; font-weight: bold; }
        .content { flex: 1; min-width: 0; padding: 32px 34px; }
        .content-inner { max-width: 1400px; width: 100%; margin: 0 auto; }

        /* Hero */
        .hero { background: linear-gradient(135deg, #6a1e26, #832a32); color: #fff; border-radius: 17px; padding: 30px 32px; margin-bottom: 28px; position: relative; overflow: hidden; }
        .hero .eyebrow { color: var(--gold-soft); letter-spacing: 3px; font-weight: bold; font-size: 12px; margin: 0 0 12px; }
        .hero h1 { margin: 0 0 12px; font-size: 34px; color: #fff; }
        .hero p { margin: 0; font-size: 16px; }
        .hero::after { content: "✦"; position: absolute; right: 65px; top: 50%; transform: translateY(-50%); font-size: 100px; color: rgba(212,175,55,.22); }

        /* Cards */
        .section-title { color: var(--maroon-dark); font-size: 26px; margin: 0 0 6px; }
        .section-sub { color: var(--muted); font-size: 14px; margin: 0 0 18px; }
        .card { background: #fff; border-radius: 15px; padding: 23px; box-shadow: 0 4px 14px rgba(104,29,37,.07); border: 1px solid #f3ece0; margin-bottom: 20px; }
        .card h2, .card h3 { margin: 0 0 14px; color: var(--maroon-dark); }
        .card h3 { font-size: 19px; }
        .card h4 { color: var(--maroon-dark); margin: 22px 0 10px; }
        .muted { color: var(--muted); font-size: 14px; }
        .event-card { display: flex; flex-direction: column; gap: 6px; }
        .event-card .code { font-size: 22px; font-weight: bold; color: var(--maroon-dark); }
        .link-action { color: var(--maroon); font-weight: bold; text-decoration: none; }
        .link-action:hover { color: var(--gold); }
        .back-link { color: var(--maroon); text-decoration: none; display: inline-block; margin-bottom: 14px; font-weight: bold; }
        .back-link:hover { color: var(--gold); }
        .flash { padding: 14px 18px; background: #e9f5eb; border-left: 4px solid #3f8f55; border-radius: 10px; margin-bottom: 20px; }
        .flash.error { background: #fbeaea; border-left-color: #b3392f; }
        .badge { display: inline-block; background: #fbf0cf; color: #8a6a12; font-weight: bold; font-size: 13px; padding: 4px 12px; border-radius: 999px; }

        /* Table */
        .table { width: 100%; border-collapse: collapse; }
        .table th { text-align: left; color: var(--maroon-dark); padding: 12px; }
        .table td { padding: 16px 12px; border-top: 1px solid var(--line); }

        /* List rows */
        .row { padding: 14px 0; border-bottom: 1px solid var(--line); display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; }
        .row:last-child { border-bottom: 0; }
        .row form { margin-left: auto; }

        /* Form */
        label { display: inline-block; margin-bottom: 6px; font-weight: bold; color: var(--maroon-dark); }
        .row label { margin-bottom: 0; font-weight: normal; color: var(--text); }
        select, input[type=text], input[type=number], textarea { padding: 11px 14px; border: 1px solid #e0d5c0; border-radius: 10px; font-family: inherit; font-size: 16px; background: #fff; max-width: 100%; }
        select:focus, input:focus, textarea:focus { outline: 2px solid var(--gold); border-color: var(--gold); }
        input[type=checkbox] { width: 18px; height: 18px; accent-color: var(--maroon); margin-right: 8px; vertical-align: middle; }
        .field { margin-bottom: 18px; }
        .btn { background: var(--maroon); color: #fff; border: 0; cursor: pointer; padding: 12px 26px; border-radius: 10px; font-family: inherit; font-weight: bold; font-size: 16px; }
        .btn:hover { background: var(--maroon-dark); }
        .btn-sm { padding: 8px 16px; font-size: 14px; background: transparent; color: var(--maroon); border: 1px solid var(--maroon); }
        .btn-sm:hover { background: var(--maroon); color: #fff; }
        hr { border: 0; border-top: 1px solid var(--line); margin: 24px 0; }

        @media (max-width: 900px) {
            .shell { flex-direction: column; }
            .sidebar {
                width: 100%;
                border-right: 0;
                border-bottom: 1px solid var(--line);
                padding: 12px;
            }
            .sidebar .menu-item {
                display: inline-flex;
                width: auto;
                margin: 3px;
            }
            .menu-label { margin: 0 0 10px 8px; }
            .content { padding: 22px 18px; }
            .topbar { padding: 10px 18px; }
            .hero { padding: 25px; }
            .hero h1 { font-size: 27px; }
            .hero::after { display: none; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 550px) {
            .topbar { padding: 10px 14px; }
            .brand-logo { width: 42px; height: 42px; }
            .brand strong { font-size: 17px; }
            .user-chip { font-size: 12px; }
            .topbar-right { gap: 8px; }
            .stats { grid-template-columns: 1fr; }
            .hero h1 { font-size: 23px; }
            .card { padding: 17px; }
            .table-wrap { overflow-x: auto; }
        }
    
        /* Tambahan halaman anggota & honorarium */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat { display: flex; align-items: center; gap: 13px; margin: 0; padding: 18px; }
        .stat .ico { width: 46px; height: 46px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
        .stat .lbl { color: var(--muted); font-size: 14px; display: block; margin-bottom: 2px; }
        .stat .val { color: var(--maroon-dark); font-size: 23px; font-weight: bold; line-height: 1.2; }
        .ico-a { background: #f5e8e8; color: var(--maroon); }
        .ico-b { background: #eae9f1; color: #4a4a7a; }
        .ico-c { background: #e7f0e7; color: #3f8f55; }
        .ico-d { background: #f7edcf; color: #8a6a12; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px 24px; margin: 14px 0; }
        .info-grid div { color: var(--text); }
        .info-grid b { display: block; color: var(--muted); font-size: 13px; font-weight: normal; }
        .card-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 4px; }
        .card-head h3 { margin: 0; }
        .actions { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .actions form { margin: 0; }
        .btn-terima { background: #27845b; }
        .btn-terima:hover { background: #1d6b49; }
        .btn-tolak { background: #b94040; }
        .btn-tolak:hover { background: #983131; }
        .badge-ok { background: #e2f1e6; color: #27693f; }
        .badge-no { background: #fbeaea; color: #983131; }
        .empty { color: var(--muted); margin: 0; }
        .section-title { margin-top: 36px; }
        .section-title:first-of-type { margin-top: 0; }
        .section-gap { margin-top: 36px; }
        th.r, td.r { text-align: right; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar" class="brand-logo" onerror="this.style.display='none'">
            <div>
                <small>SANGGAR</small>
                <strong>TRI ARGA</strong>
            </div>
        </div>
        <div class="topbar-right">
            <span class="user-chip"><i class="dot"></i> {{ auth()->user()->name }}</span>
            @if(\Illuminate\Support\Facades\Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline">Keluar</button>
                </form>
            @endif
        </div>
    </header>

    <div class="shell">
        <aside class="sidebar">
            <p class="menu-label">MENU UTAMA</p>
            <a href="{{ url('/dashboard/' . strtolower($namaPeran)) }}" class="menu-item active"><span>▦</span> Dashboard</a>
            <a href="#jadwal" class="menu-item"><span>▤</span> Jadwal Acara</a>
            <a href="#tawaran" class="menu-item"><span>♪</span> Tawaran Tugas</a>
            <a href="#riwayat" class="menu-item"><span>◷</span> Riwayat Tugas</a>
        </aside>

        <main class="content">
            <div class="content-inner">

                <section class="hero">
                    <p class="eyebrow">PANEL {{ strtoupper($namaPeran) }}</p>
                    <h1>Halo, {{ auth()->user()->name }}!</h1>
                    <p>Selamat datang di Dashboard {{ $namaPeran }} Tri Arga Dance Company.</p>
                    <p>Periksa tawaran tugas dan jadwal acara Anda di sini.</p>
                </section>

                @if(session('status'))
                    <p class="flash">{{ session('status') }}</p>
                @endif

                @if($errors->any())
                    <p class="flash error">{{ $errors->first() }}</p>
                @endif

                <h2 class="section-title">Ringkasan Aktivitas</h2>
                <p class="section-sub">Pantau tugas dan honorarium Anda.</p>

                <div class="stats">
                    <div class="card stat">
                        <span class="ico ico-a">▦</span>
                        <div>
                            <span class="lbl">Jadwal mendatang</span>
                            <span class="val">{{ $jadwalMendatang->count() }} <small class="muted">acara</small></span>
                        </div>
                    </div>
                    <div class="card stat">
                        <span class="ico ico-c">✓</span>
                        <div>
                            <span class="lbl">Presensi tercatat</span>
                            <span class="val">{{ $jumlahHadir }} <small class="muted">tugas</small></span>
                        </div>
                    </div>
                    <div class="card stat">
                        <span class="ico ico-b">◷</span>
                        <div>
                            <span class="lbl">Menunggu presensi</span>
                            <span class="val">{{ $jumlahBelumPresensi }} <small class="muted">tugas</small></span>
                        </div>
                    </div>
                    <div class="card stat">
                        <span class="ico ico-d">Rp</span>
                        <div>
                            <span class="lbl">Total honorarium diterima</span>
                            <span class="val">Rp{{ number_format($totalHonorDiterima, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- JADWAL MENDATANG --}}
                <h2 class="section-title" id="jadwal">Jadwal Acara Mendatang</h2>
                <p class="section-sub">Acara yang sudah Anda terima.</p>

                @forelse($jadwalMendatang as $jadwal)
                    <section class="card">
                        <div class="card-head">
                            <h3>{{ $jadwal->order->code }}</h3>
                            <span class="badge">{{ $jadwal->order->package->name ?? 'Rental' }}</span>
                        </div>
                        <div class="info-grid">
                            <div><b>Tanggal</b>{{ $jadwal->event_date?->format('d-m-Y') ?? $jadwal->order->event_date?->format('d-m-Y') }}</div>
                            <div><b>Waktu</b>{{ $jadwal->order->event_time ?: '-' }}</div>
                            <div><b>Lokasi</b>{{ $jadwal->order->event_location ?: '-' }}</div>
                            @if($jadwal->instrument)
                                <div><b>Instrumen</b>{{ $jadwal->instrument }}</div>
                            @endif
                        </div>
                    </section>
                @empty
                    <section class="card"><p class="empty">Belum ada jadwal acara mendatang.</p></section>
                @endforelse

                {{-- TAWARAN TUGAS --}}
                <h2 class="section-title section-gap" id="tawaran">Tawaran Tugas</h2>
                <p class="section-sub">Terima atau tolak tugas yang ditawarkan Korlap.</p>

                @forelse($tawaran as $item)
                    <section class="card">
                        <div class="card-head">
                            <h3>{{ $item->order->code }}</h3>
                            <span class="badge">Menunggu respons</span>
                        </div>
                        <div class="info-grid">
                            <div><b>Tanggal</b>{{ $item->order->event_date->format('d-m-Y') }}</div>
                            <div><b>Waktu</b>{{ $item->order->event_time }}</div>
                            <div><b>Lokasi</b>{{ $item->order->event_location }}</div>
                            <div><b>Pelanggan</b>{{ $item->order->customer->name ?? '-' }}</div>
                            <div><b>Paket</b>{{ $item->order->package->name ?? '-' }}</div>
                            <div><b>Peran</b>{{ $namaPeran }}</div>
                        </div>

                        <div class="actions">
                            <form method="POST" action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="accept">
                                <button type="submit" class="btn btn-terima">Terima</button>
                            </form>

                            <form method="POST" action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-tolak">Tolak</button>
                            </form>
                        </div>
                    </section>
                @empty
                    <section class="card"><p class="empty">Belum ada tawaran tugas untuk Anda.</p></section>
                @endforelse

                {{-- RIWAYAT TUGAS --}}
                <h2 class="section-title section-gap" id="riwayat">Riwayat Tugas</h2>
                <p class="section-sub">Semua tugas yang pernah Anda terima.</p>

                @forelse($tugasSaya as $item)
                    <section class="card">
                        <div class="card-head">
                            <h3>{{ $item->order->code }}</h3>
                            <span class="badge">{{ ucfirst($item->status) }}</span>
                        </div>
                        <div class="info-grid">
                            <div><b>Tanggal</b>{{ $item->order->event_date->format('d-m-Y') }}</div>
                            <div><b>Lokasi</b>{{ $item->order->event_location }}</div>
                            @if($item->instrument)
                                <div><b>Instrumen</b>{{ $item->instrument }}</div>
                            @endif
                            <div><b>Presensi</b>{{ $item->attended_at ? 'Hadir (' . $item->attended_at->format('d-m-Y H:i') . ')' : 'Belum tercatat' }}</div>
                            <div><b>Honorarium</b>{{ $item->honorarium ? 'Rp' . number_format((float) $item->honorarium->amount, 0, ',', '.') . ' (sudah dicairkan)' : 'Belum dicairkan' }}</div>
                        </div>
                    </section>
                @empty
                    <section class="card"><p class="empty">Belum ada riwayat tugas.</p></section>
                @endforelse

            </div>
        </main>
    </div>
</body>
</html>