@extends('layouts.app')
@section('title', 'Dashboard Owner - Sanggar Tri Arga')

@push('styles')
<style>
.owner-dashboard {
    --od-navy: #0d1626;
    --od-maroon: #4a1215;
    --od-gold: #d4af37;
    --od-gold-light: #f5d77f;
    --od-cream: #fcf9f2;
    --od-muted: #77736d;
    background: var(--od-cream);
    min-height: 100vh;
    padding-bottom: 55px;
    color: var(--od-navy);
}
.od-container { width: min(1160px, calc(100% - 40px)); margin: auto; }
.od-header {
    background: linear-gradient(120deg, #0d1626, #192a42);
    border-bottom: 4px solid var(--od-gold);
    color: white;
    padding: 25px 0 30px;
}
.od-header-inner {
    display: flex; justify-content: space-between; align-items: center;
    gap: 20px; flex-wrap: wrap;
}
.od-brand { display: flex; align-items: center; gap: 14px; }
.od-brand img { width: 55px; height: 55px; object-fit: contain; }
.od-brand-name { color: var(--od-gold-light); font-size: 13px; letter-spacing: 2px; }
.od-brand-name strong { display: block; color: white; font-size: 19px; letter-spacing: 1px; }
.od-eyebrow { color: var(--od-gold); font-size: 11px; letter-spacing: 2.5px; font-weight: bold; margin: 0 0 8px; }
.od-header h1 {
    font-family: "Times New Roman", Times, serif;
    font-size: clamp(27px, 4vw, 38px); color: white; margin: 0 0 8px;
}
.od-header p { color: #d9deea; margin: 0; font-size: 14px; }
.od-header-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.od-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    border: 1px solid transparent; border-radius: 7px; padding: 11px 16px;
    font-family: inherit; font-size: 13px; font-weight: bold; text-decoration: none;
    cursor: pointer; transition: .2s ease;
}
.od-btn:hover { transform: translateY(-2px); filter: brightness(1.06); }
.od-btn-gold { background: var(--od-gold); color: var(--od-navy); border-color: var(--od-gold-light); }
.od-btn-navy { background: var(--od-navy); color: white; }
.od-btn-maroon { background: var(--od-maroon); color: white; }
.od-btn-light { background: #f3eee3; color: var(--od-navy); border-color: #e4d8bd; }
.od-btn-outline { background: transparent; color: white; border-color: #aab3c2; }
.od-btn-small { padding: 8px 12px; font-size: 12px; }
.od-main { padding-top: 28px; }
.od-flash {
    padding: 14px 17px; border-radius: 9px; margin-bottom: 18px;
    background: #e7f3e9; border-left: 4px solid #43865a; color: #245b35;
}
.od-flash.error { background: #f9e9e7; border-left-color: #b83d36; color: #842b27; }
.od-section-heading {
    display: flex; justify-content: space-between; align-items: end;
    gap: 12px; flex-wrap: wrap; margin: 28px 0 15px;
}
.od-section-heading h2 {
    font-family: "Times New Roman", Times, serif;
    color: var(--od-navy); font-size: 25px; margin: 0;
}
.od-section-heading p { color: var(--od-muted); font-size: 13px; margin: 5px 0 0; }
.od-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
.od-stat {
    position: relative; overflow: hidden; background: white; border: 1px solid #e9dfca;
    border-radius: 12px; padding: 20px; box-shadow: 0 5px 18px rgba(13,22,38,.045);
}
.od-stat:before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: var(--od-gold); }
.od-stat:nth-child(2):before { background: var(--od-maroon); }
.od-stat:nth-child(3):before { background: #344f70; }
.od-stat:nth-child(4):before { background: #b58b32; }
.od-stat-label { color: var(--od-muted); font-size: 12px; font-weight: bold; letter-spacing: .4px; }
.od-stat-value { display: block; color: var(--od-navy); font-size: 30px; margin-top: 10px; font-weight: bold; }
.od-stat-note { color: #969087; font-size: 11px; margin-top: 4px; }
.od-panel {
    background: white; border: 1px solid #e9dfca; border-radius: 12px;
    padding: 21px; box-shadow: 0 5px 18px rgba(13,22,38,.045);
}
.od-panel-title {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; flex-wrap: wrap; margin-bottom: 5px;
}
.od-panel-title h3 {
    font-family: "Times New Roman", Times, serif; color: var(--od-navy);
    font-size: 21px; margin: 0;
}
.od-muted { color: var(--od-muted); font-size: 12px; line-height: 1.6; }
.od-count {
    background: #f5ecd2; color: #70551a; border-radius: 20px;
    padding: 6px 10px; font-size: 11px; font-weight: bold;
}
.od-notifications { margin-top: 25px; }
.od-notif {
    display: flex; gap: 12px; padding: 14px 0;
    border-top: 1px solid #eee8dc;
}
.od-notif:first-of-type { margin-top: 10px; }
.od-notif-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--od-gold); flex: 0 0 9px; margin-top: 6px; }
.od-notif-content { min-width: 0; flex: 1; }
.od-notif-content strong { color: var(--od-navy); font-size: 14px; }
.od-notif-content p { color: #5f5b55; font-size: 13px; margin: 5px 0; line-height: 1.5; }
.od-new { color: #a36d12; font-size: 10px; font-weight: bold; margin-left: 5px; }
.od-columns { display: grid; grid-template-columns: 1fr 1fr; gap: 17px; margin-top: 20px; align-items: start; }
.od-item { padding: 16px 0; border-top: 1px solid #eee8dc; }
.od-item:first-of-type { margin-top: 8px; }
.od-item-top { display: flex; justify-content: space-between; gap: 12px; align-items: start; flex-wrap: wrap; }
.od-item strong { color: var(--od-navy); font-size: 14px; }
.od-item-meta { color: var(--od-muted); font-size: 12px; line-height: 1.7; margin-top: 5px; }
.od-amount { color: var(--od-maroon); font-size: 16px; font-weight: bold; margin-top: 8px; }
.od-item-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
.od-link { color: #8b6320; font-weight: bold; font-size: 12px; text-decoration: none; }
.od-link:hover { text-decoration: underline; }
.od-empty { padding: 22px 0 8px; color: var(--od-muted); font-size: 13px; }
.od-quick-actions {
    margin-top: 22px; padding: 20px; border-radius: 12px;
    background: linear-gradient(120deg, #0d1626, #1b2b43);
    border: 1px solid var(--od-gold); color: white;
}
.od-quick-actions h3 { color: var(--od-gold-light); font-family: "Times New Roman", Times, serif; font-size: 21px; margin: 0 0 5px; }
.od-quick-actions p { color: #d2d9e3; font-size: 12px; margin: 0 0 15px; }
.od-quick-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
@media(max-width: 850px) {
    .od-stats { grid-template-columns: repeat(2, 1fr); }
    .od-columns { grid-template-columns: 1fr; }
}
@media(max-width: 520px) {
    .od-container { width: min(100% - 26px, 1160px); }
    .od-header { padding: 20px 0 24px; }
    .od-header-inner { align-items: flex-start; }
    .od-header-actions { width: 100%; }
    .od-header-actions .od-btn { flex: 1; }
    .od-stats { gap: 10px; }
    .od-stat { padding: 15px 13px; }
    .od-stat-value { font-size: 25px; }
    .od-panel { padding: 16px; }
}
</style>
@endpush

@section('content')
<div class="owner-dashboard">
    <header class="od-header">
        <div class="od-container od-header-inner">
            <div>
                <div class="od-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar Tri Arga">
                    <div class="od-brand-name">SANGGAR <strong>TRI ARGA</strong></div>
                </div>
                <div style="margin-top:22px;">
                    <p class="od-eyebrow">PANEL MANAJEMEN SANGGAR</p>
                    <h1>Dashboard Owner</h1>
                    <p>Selamat datang, {{ auth()->user()->name }}. Kelola pesanan dan kegiatan sanggar dari sini.</p>
                </div>
            </div>
            <div class="od-header-actions">
                <a class="od-btn od-btn-gold" href="{{ route('owner.pesanan.create') }}">＋ Buat Pesanan</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="od-btn od-btn-outline">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="od-container od-main">
        @if(session('status'))
            <div class="od-flash">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="od-flash error">{{ $errors->first() }}</div>
        @endif

        <div class="od-section-heading">
            <div>
                <h2>Ringkasan Sanggar</h2>
                <p>Pantau aktivitas dan kondisi pesanan secara sekilas.</p>
            </div>
        </div>

        <section class="od-stats">
            <article class="od-stat">
                <span class="od-stat-label">TOTAL PESANAN</span>
                <strong class="od-stat-value">{{ number_format($ringkasan['total_pesanan']) }}</strong>
                <div class="od-stat-note">Seluruh pesanan tercatat</div>
            </article>
            <article class="od-stat">
                <span class="od-stat-label">MENUNGGU VERIFIKASI DP</span>
                <strong class="od-stat-value">{{ number_format($ringkasan['menunggu_dp']) }}</strong>
                <div class="od-stat-note">Perlu pemeriksaan pembayaran</div>
            </article>
            <article class="od-stat">
                <span class="od-stat-label">PESANAN AKTIF</span>
                <strong class="od-stat-value">{{ number_format($ringkasan['pesanan_aktif']) }}</strong>
                <div class="od-stat-note">Pesanan yang sedang berjalan</div>
            </article>
            <article class="od-stat">
                <span class="od-stat-label">ACARA MENDATANG</span>
                <strong class="od-stat-value">{{ number_format($ringkasan['acara_mendatang']) }}</strong>
                <div class="od-stat-note">Jadwal pertunjukan berikutnya</div>
            </article>
        </section>

        <section class="od-panel od-notifications">
            <div class="od-panel-title">
                <h3>Notifikasi</h3>
                <span class="od-count">{{ $notifikasi->whereNull('read_at')->count() }} belum dibaca</span>
            </div>
            <p class="od-muted">Informasi terbaru terkait aktivitas sanggar.</p>

            @forelse($notifikasi as $notif)
                <div class="od-notif">
                    <span class="od-notif-dot"></span>
                    <div class="od-notif-content">
                        <strong>{{ $notif->title }}</strong>
                        @if(!$notif->read_at)
                            <span class="od-new">BARU</span>
                        @endif
                        <p>{{ $notif->body }}</p>
                        <span class="od-muted">{{ $notif->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="od-empty">Belum ada notifikasi.</div>
            @endforelse
        </section>

        <div class="od-columns">
            <section class="od-panel">
                <div class="od-panel-title">
                    <h3>Pembayaran Menunggu Verifikasi</h3>
                </div>
                <p class="od-muted">Periksa bukti DP atau pelunasan sebelum pembayaran diproses.</p>

                @forelse($pembayaranMenunggu as $p)
                    <article class="od-item">
                        <div class="od-item-top">
                            <strong>{{ $p->code }} · {{ $p->customer_name }}</strong>
                            <span class="od-count">{{ $p->type === 'dp' ? 'DP' : 'Pelunasan' }}</span>
                        </div>
                        <div class="od-item-meta">
                            {{ strtoupper($p->method) }} ·
                            {{ \Illuminate\Support\Carbon::parse($p->event_date)->format('d/m/Y') }}
                        </div>
                        <div class="od-amount">Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</div>

                        <div class="od-item-actions">
                            @if($p->proof_path)
                                <a class="od-btn od-btn-light od-btn-small" target="_blank" rel="noopener"
                                   href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($p->proof_path) }}">
                                    Lihat Bukti
                                </a>
                            @elseif($p->method === 'tunai')
                                <span class="od-muted">Pembayaran tunai diterima dan dicatat oleh Korlap.</span>
                            @endif
                            <a class="od-btn od-btn-maroon od-btn-small" href="{{ route('owner.pesanan.show', $p->order_id) }}">
                                Buka Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="od-empty">Belum ada pembayaran yang menunggu verifikasi.</div>
                @endforelse
            </section>

            <section class="od-panel">
                <div class="od-panel-title">
                    <h3>Acara Mendatang</h3>
                </div>
                <p class="od-muted">Pesanan yang DP-nya sudah disetujui.</p>

                @forelse($acaraMendatang as $a)
                    <article class="od-item">
                        <strong>{{ $a->package_name }} · {{ $a->customer_name }}</strong>
                        <div class="od-item-meta">
                            {{ $a->code }}<br>
                            {{ \Illuminate\Support\Carbon::parse($a->event_date)->format('d M Y') }}
                            {{ $a->event_time ? substr((string)$a->event_time,0,5) : '' }}<br>
                            {{ $a->event_location }}
                        </div>
                        <div class="od-item-actions">
                            <a class="od-btn od-btn-navy od-btn-small" href="{{ route('owner.pesanan.show', $a->id) }}">
                                Kelola Acara
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="od-empty">Belum ada acara mendatang.</div>
                @endforelse
            </section>
        </div>

        <section class="od-quick-actions">
            <h3>Akses Cepat</h3>
            <p>Pilih menu untuk melanjutkan pengelolaan sanggar.</p>
            <div class="od-quick-buttons">
                <a class="od-btn od-btn-gold" href="{{ route('owner.pesanan.index') }}">Lihat Semua Pesanan</a>
                <a class="od-btn od-btn-outline" href="{{ route('owner.laporan.index') }}">Laporan Keuangan</a>
                <a class="od-btn od-btn-outline" href="{{ route('rental.admin.pembayaran') }}">Verifikasi Pembayaran Rental</a>
            </div>
        </section>
    </main>
</div>
@endsection
