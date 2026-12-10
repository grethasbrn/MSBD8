{{-- Halaman Honorarium (Owner) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Honorarium - Sanggar Tri Arga</title>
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
    
        /* Tambahan halaman anggota & honorarium */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 36px; }
        .stat { display: flex; align-items: center; gap: 16px; margin: 0; padding: 22px; }
        .stat .ico { width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
        .stat .lbl { color: var(--muted); font-size: 14px; display: block; margin-bottom: 2px; }
        .stat .val { color: var(--maroon-dark); font-size: 26px; font-weight: bold; line-height: 1.2; }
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
            <span class="user-chip"><i class="dot"></i> {{ auth()->user()->name ?? 'Owner Sanggar' }}</span>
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
            <a href="{{ url('/dashboard/owner') }}" class="menu-item"><span>▦</span> Dashboard</a>
            <a href="{{ route('owner.pesanan.show', $order->id) }}" class="menu-item active"><span>▤</span> Pesanan</a>
        </aside>

        <main class="content">
            <div class="content-inner">

                <a class="back-link" href="{{ route('owner.pesanan.show', $order->id) }}">← Kembali ke detail pesanan</a>

                <section class="hero">
                    <p class="eyebrow">PENCAIRAN HONORARIUM</p>
                    <h1>Honorarium Anggota</h1>
                    <p>Pesanan: {{ $order->code }}</p>
                </section>

                {{-- Pesan berhasil --}}
                @if(session('success'))
                    <p class="flash">{{ session('success') }}</p>
                @endif

                {{-- Pesan error --}}
                @if($errors->any())
                    <div class="flash error">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @php
                    $siapDicairkan = $assignments->contains(
                        fn($a) => $a->attended_at && !$a->honorarium
                    );
                @endphp

                {{-- Tabel honorarium --}}
                <section class="card">
                    <h3>Daftar Honorarium</h3>
                    <div style="overflow-x: auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Anggota</th>
                                    <th>Peran</th>
                                    <th>Kehadiran</th>
                                    <th>Honorarium</th>
                                    <th>Status</th>
                                    <th>Tanggal Pencairan</th>
                                    <th>Dicairkan Oleh</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assignments as $assignment)
                                    <tr>
                                        <td><strong>{{ $assignment->user->name }}</strong></td>
                                        <td>{{ ucfirst($assignment->role) }}</td>
                                        <td>{{ $assignment->attended_at ? 'Hadir' : 'Belum hadir' }}</td>
                                        <td>
                                            @if($assignment->honorarium)
                                                Rp{{ number_format($assignment->honorarium->amount, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($assignment->honorarium)
                                                <span class="badge badge-ok">Sudah dicairkan</span>
                                            @elseif($assignment->attended_at)
                                                <span class="badge">Siap dicairkan</span>
                                            @else
                                                <span class="badge badge-no">Menunggu presensi</span>
                                            @endif
                                        </td>
                                        <td>{{ $assignment->honorarium?->paid_at?->format('d-m-Y H:i') ?? '-' }}</td>
                                        <td>{{ $assignment->honorarium?->paidBy?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center" class="muted">
                                            Belum ada anggota yang diterima dalam penugasan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Tombol pencairan --}}
                @if($siapDicairkan)
                    <form method="POST" action="{{ route('owner.honorarium.cairkan', $order->id) }}">
                        @csrf
                        <button type="submit" class="btn"
                            onclick="return confirm('Yakin ingin mencairkan honorarium anggota yang sudah hadir?')">
                            Cairkan Honorarium
                        </button>
                    </form>
                @else
                    <p class="muted">Belum ada honorarium yang siap dicairkan.</p>
                @endif

            </div>
        </main>
    </div>
</body>
</html>