<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Korlap') - Sanggar Tri Arga</title>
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
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 14px 40px; background: var(--maroon); border-bottom: 3px solid var(--gold); color: #fff; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand-logo { width: 60px; height: 60px; border-radius: 6px; background: #fff; object-fit: contain; }
        .brand small { color: var(--gold); letter-spacing: 1px; display: block; }
        .brand strong { font-size: 24px; letter-spacing: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 18px; }
        .user-chip { font-weight: bold; font-size: 18px; display: flex; align-items: center; gap: 8px; }
        .dot { width: 12px; height: 12px; border-radius: 50%; background: #fff; display: inline-block; }
        .btn-outline { background: transparent; color: #fff; cursor: pointer; border: 1px solid rgba(255,255,255,.7); border-radius: 8px; padding: 10px 22px; font-family: inherit; font-weight: bold; font-size: 15px; }
        .btn-outline:hover { background: rgba(255,255,255,.12); }

        /* Layout */
        .shell { display: flex; min-height: calc(100vh - 92px); }
        .sidebar { width: 288px; flex-shrink: 0; padding: 36px 19px; border-right: 1px solid var(--line); background: var(--sidebar); }
        .menu-label { color: #a49a87; font-weight: bold; letter-spacing: 2px; font-size: 14px; margin: 0 0 24px 18px; }
        .menu-item { display: flex; align-items: center; gap: 16px; padding: 18px; margin-bottom: 8px; border-radius: 12px; color: var(--text); text-decoration: none; font-size: 18px; font-weight: normal; }
        .menu-item:hover { background: #f5ecda; }
        .menu-item.active { background: var(--maroon); color: #fff; font-weight: bold; }
        .content { flex: 1; min-width: 0; padding: 40px 44px; }
        .content-inner { max-width: 1100px; }

        /* Hero */
        .hero { background: linear-gradient(135deg, #6a1e26, #832a32); color: #fff; border-radius: 22px; padding: 38px 40px; margin-bottom: 36px; position: relative; overflow: hidden; }
        .hero .eyebrow { color: var(--gold-soft); letter-spacing: 3px; font-weight: bold; font-size: 14px; margin: 0 0 14px; }
        .hero h1 { margin: 0 0 12px; font-size: 40px; color: #fff; }
        .hero p { margin: 0; font-size: 18px; }
        .hero::after { content: "✦"; position: absolute; right: 80px; top: 50%; transform: translateY(-50%); font-size: 120px; color: rgba(212,175,55,.22); }

        /* Cards */
        .section-title { color: var(--maroon-dark); font-size: 30px; margin: 0 0 6px; }
        .section-sub { color: var(--muted); margin: 0 0 22px; }
        .card { background: #fff; border-radius: 18px; padding: 28px; box-shadow: 0 4px 14px rgba(104,29,37,.07); border: 1px solid #f3ece0; margin-bottom: 24px; }
        .card h2, .card h3 { margin: 0 0 14px; color: var(--maroon-dark); }
        .card h3 { font-size: 22px; }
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
            .sidebar { width: 100%; border-right: 0; border-bottom: 1px solid var(--line); padding: 16px; }
            .content { padding: 24px 18px; }
            .topbar { padding: 12px 18px; }
            .hero h1 { font-size: 28px; }
            .hero::after { display: none; }
        }
    </style>
    @stack('styles')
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
            <span class="user-chip"><i class="dot"></i> {{ auth()->user()->name ?? 'Korlap' }}</span>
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
            <a href="{{ route('dashboard.korlap') }}"
               class="menu-item {{ request()->routeIs('dashboard.korlap') ? 'active' : '' }}">
                <span>▦</span> Dashboard
            </a>
            <a href="{{ route('dashboard.korlap') }}"
               class="menu-item {{ request()->routeIs('korlap.acara.*') ? 'active' : '' }}">
                <span>▤</span> Pembagian Tugas
            </a>
        </aside>

        <main class="content">
            <div class="content-inner">
                @hasSection('content')
                    @yield('content')
                @else
            <section class="hero">
                <p class="eyebrow">PANEL KOORDINATOR LAPANGAN</p>
                <h1>Halo, {{ auth()->user()->name }}!</h1>
                <p>Berikut acara yang ditugaskan kepada Anda.</p>
            </section>

            <h2 class="section-title">Acara Ditugaskan</h2>
            <p class="section-sub">Atur pembagian tugas tim untuk setiap acara.</p>

            @forelse($acara as $a)
                <section class="card event-card">
                    <span class="code">{{ $a->code }} · {{ $a->package->name ?? 'Acara' }}</span>
                    <span class="muted">
                        Pelanggan: {{ $a->customer->name ?? '-' }}
                        · {{ $a->event_date->format('d/m/Y') }}
                        {{ $a->event_time ? substr((string) $a->event_time, 0, 5) : '' }}
                    </span>
                    <span>{{ $a->event_location }}</span>
                    <div style="display:flex;gap:22px;flex-wrap:wrap">
                        <a class="link-action" href="{{ route('korlap.acara.show', $a) }}">Atur Pembagian Tugas →</a>
                        <a class="link-action" href="{{ route('korlap.acara.pdf', $a) }}" target="_blank">Laporan Acara (PDF) ↗</a>
                    </div>
                </section>
            @empty
                <section class="card">
                    <p class="muted" style="margin:0">Belum ada acara yang ditugaskan kepada Anda.</p>
                </section>
            @endforelse
                @endif
            </div>
        </main>
    </div>
</body>
</html>