@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran - Owner')

@push('styles')
<style>
:root{--maroon:#681d25;--maroon-dark:#4a1219;--gold:#d4af37;--cream:#faf6eb;--text:#292522;--muted:#898176;--border:#eee5d5}
*{box-sizing:border-box}
.owner-dashboard{background:var(--cream);min-height:100vh;color:var(--text);font-family:Georgia,serif}
.od-topbar{height:76px;background:var(--maroon);border-bottom:3px solid var(--gold);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 35px;position:sticky;top:0;z-index:100}
.od-brand{display:flex;align-items:center;gap:12px}
.od-brand img{width:48px;height:48px;object-fit:contain;background:#fff;border-radius:6px}
.od-brand small{color:var(--gold);display:block;font-size:12px;letter-spacing:1px}
.od-brand strong{font-size:19px;color:#fff}
.od-top-right{display:flex;align-items:center;gap:20px}
.od-top-right span{font-size:14px;font-weight:bold}
.od-logout{background:transparent;color:#fff;border:1px solid #b98b8b;border-radius:8px;padding:10px 18px;cursor:pointer;font-family:inherit;font-size:13px}
.od-logout:hover{background:#fff;color:var(--maroon)}
.od-layout{display:flex;min-height:calc(100vh - 76px)}
.od-sidebar{width:230px;flex-shrink:0;background:#fffaf0;border-right:1px solid var(--border);padding:28px 15px}
.od-menu-title{color:#a49a87;font-size:12px;font-weight:bold;letter-spacing:1.5px;margin:0 14px 20px}
.od-menu{display:flex;flex-direction:column;gap:8px}
.od-menu a{display:flex;align-items:center;gap:13px;padding:16px 15px;text-decoration:none;color:#665e54;font-size:14px;border-radius:10px;transition:.2s}
.od-menu a:hover,.od-menu a.active{background:var(--maroon);color:#fff}
.od-menu-icon{width:20px;text-align:center;font-size:16px}
.od-content{flex:1;min-width:0;padding:32px 35px 45px}
.od-page-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:25px}
.od-page-heading h1{color:var(--maroon-dark);font-size:30px;margin:0 0 9px;font-weight:bold}
.od-page-heading p{color:var(--muted);font-size:14px;margin:0;line-height:1.6}
.od-eyebrow{color:#a57b1d;font-size:12px;letter-spacing:1.5px;font-weight:bold;margin-bottom:9px}
.od-heading-label{display:inline-flex;align-items:center;gap:7px;color:var(--maroon);background:#f2e8d3;border:1px solid #e8d9b9;padding:10px 15px;border-radius:9px;font-size:12px;font-weight:bold;white-space:nowrap}
.od-alert{padding:14px 18px;border-radius:9px;margin-bottom:17px;background:#e8f4e9;color:#28643b;border-left:4px solid #4a9a5e;font-size:14px}
.od-alert.error{background:#f9e9e7;color:#842b27;border-left-color:#b83d36}
.od-panel{background:#fff;border:1px solid var(--border);border-radius:14px;padding:22px;box-shadow:0 4px 15px rgba(74,18,21,.045);min-width:0;margin-bottom:24px}
.od-panel-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:6px}
.od-panel-heading h2{font-size:23px;color:var(--maroon-dark);margin:0}
.od-muted{color:var(--muted);font-size:13px;line-height:1.7;margin:6px 0 0}
.od-count{background:#f7efd9;color:#896a20;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:bold}
.od-table-wrap{overflow-x:auto;margin-top:20px;border:1px solid #eee8dc;border-radius:10px}
.od-table{width:100%;min-width:1050px;border-collapse:collapse}
.od-table th{background:#fcf9f2;color:var(--maroon-dark);padding:17px 15px;font-size:12px;text-transform:uppercase;letter-spacing:.7px;text-align:left;white-space:nowrap}
.od-table td{padding:18px 15px;border-bottom:1px solid #f0ece5;font-size:14px;vertical-align:middle}
.od-table tbody tr:hover{background:#fdfbf7}
.od-table tbody tr:last-child td{border-bottom:0}
.order-code{color:var(--maroon);font-weight:bold;white-space:nowrap}
.customer-name{display:block;font-weight:bold;color:#302b29}
.sub-text{display:block;color:#93887f;font-size:12px;margin-top:5px}
.status-pill{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:30px;font-size:11px;font-weight:bold;white-space:nowrap}
.status-pending{background:#fff2d5;color:#875d0b}
.status-verified{background:#e4f3e8;color:#27623a}
.status-rejected{background:#fbe8e5;color:#a12f25}
.type-pill{display:inline-block;padding:6px 11px;border-radius:7px;font-size:11px;font-weight:bold;white-space:nowrap;background:#f1eee8;color:#5c5145}
.type-rental{background:#e8edf5;color:#334b70}
.od-actions{display:flex;align-items:center;gap:7px;white-space:nowrap}
.od-btn{display:inline-flex;justify-content:center;align-items:center;padding:10px 13px;border-radius:7px;font-family:inherit;font-size:12px;font-weight:bold;text-decoration:none;cursor:pointer;border:1px solid transparent;transition:.2s;white-space:nowrap}
.od-btn:hover{transform:translateY(-2px);filter:brightness(.95)}
.od-btn-maroon{background:var(--maroon);color:#fff}
.od-btn-red{background:#b6382e;color:#fff}
.od-btn-light{background:#fff;color:var(--maroon);border-color:#e0d3b8}
.od-empty{text-align:center;padding:55px 15px!important;color:var(--muted);font-size:15px}
.od-empty-icon{display:block;font-size:35px;margin-bottom:12px}
.od-tabs{display:flex;gap:9px;flex-wrap:wrap;margin:18px 0 4px}
.od-tab{padding:9px 15px;border-radius:30px;font-size:12px;font-weight:bold;text-decoration:none;color:var(--maroon);background:#f2e8d3;border:1px solid #e8d9b9}
.od-tab.active{background:var(--maroon);color:#fff;border-color:var(--maroon)}
.proof-link{color:var(--maroon);font-weight:bold;text-decoration:underline;font-size:13px}
.owner-modal{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(20,10,9,.62)}
.owner-modal.is-open{display:flex}
.owner-modal .modal-panel{background:var(--cream);width:100%;max-width:480px;max-height:88vh;overflow-y:auto;border-radius:15px;box-shadow:0 20px 60px rgba(0,0,0,.25)}
.owner-modal .modal-header{background:var(--maroon);color:#fff;padding:19px 22px;display:flex;align-items:center;justify-content:space-between}
.owner-modal .modal-header h2{font-size:20px;margin:0;color:#fff}
.owner-modal .modal-close{border:0;background:transparent;color:#fff;font-size:27px;cursor:pointer;line-height:1}
.owner-modal .modal-body{padding:22px}
.owner-modal .modal-footer{padding:0 22px 22px;display:flex;justify-content:flex-end;gap:9px}
.owner-modal .modal-footer button{border:0;border-radius:8px;padding:11px 16px;font-family:inherit;font-size:13px;font-weight:bold;cursor:pointer}
.btn-modal-close{background:#eee4d2;color:var(--maroon)}
.btn-modal-submit{background:#b6382e;color:#fff}
.owner-modal textarea{width:100%;min-height:110px;resize:vertical;border:1px solid #d9cdb6;border-radius:9px;padding:12px;font:inherit;font-size:14px}
.form-hint{color:var(--muted);font-size:13px;margin:0 0 10px}
@media(max-width:750px){
 .od-topbar{padding:0 15px}.od-sidebar{width:75px;padding:20px 9px}.od-menu-title{display:none}
 .od-menu a{justify-content:center;padding:15px 5px;font-size:0}.od-menu-icon{font-size:19px}
 .od-content{padding:20px 13px}.od-page-heading h1{font-size:25px}.od-heading-label{display:none}.od-panel{padding:17px}
}
@media(max-width:480px){.od-top-right span{display:none}.od-brand strong{font-size:15px}}
</style>
@endpush

@section('content')
@php
    $labelJenis = [
        'dp'               => 'DP Pesanan',
        'pelunasan'        => 'Pelunasan Pesanan',
        'rental_dp'        => 'DP Rental',
        'rental_pelunasan' => 'Pelunasan Rental',
    ];
    $labelMetode = [
        'transfer' => 'Transfer Bank',
        'qris'     => 'QRIS',
        'ewallet'  => 'Dompet Digital',
        'tunai'    => 'Tunai',
    ];
    $labelStatus = [
        'pending'  => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];

    // Tentukan URL setujui & tolak sesuai jenis pembayaran
    $aksiUrl = function ($p) {
        if (in_array($p->type, ['rental_dp', 'rental_pelunasan'], true)) {
            return [
                route('rental.admin.verifikasi', $p),
                route('rental.admin.tolak', $p),
            ];
        }
        if (str_contains($p->type, 'pelunasan')) {
            return [
                route('owner.pelunasan.verifikasi', $p),
                route('owner.pelunasan.tolak', $p),
            ];
        }
        // DP pesanan non-rental: route-nya per order
        return [
            route('owner.dp.setujui', $p->order_id),
            route('owner.dp.tolak', $p->order_id),
        ];
    };

    $totalPesanan = fn ($o) => $o
        ? ($o->package_id === null ? (float) $o->rentals_total : (float) $o->total_amount)
        : 0;
@endphp

<div class="owner-dashboard">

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
                <a href="{{ route('dashboard.owner') }}" class="{{ request()->routeIs('dashboard.owner') ? 'active' : '' }}">
                    <span class="od-menu-icon">▦</span> Dashboard
                </a>
                <a href="{{ route('owner.pesanan.index') }}" class="{{ request()->routeIs('owner.pesanan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▤</span> Pesanan
                </a>
                <a href="{{ route('rental.katalog') }}" class="{{ request()->routeIs('rental.katalog') ? 'active' : '' }}">
                    <span class="od-menu-icon">♧</span> Rental
                </a>
                <a href="{{ route('owner.pembayaran.index') }}" class="{{ request()->routeIs('owner.pembayaran.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▣</span> Pembayaran
                </a>
                <a href="{{ route('owner.laporan.index') }}" class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
                    <span class="od-menu-icon">▧</span> Laporan
                </a>
            </nav>
        </aside>

        <main class="od-content">

            <div class="od-page-heading">
                <div>
                    <div class="od-eyebrow">PANEL MANAJEMEN SANGGAR</div>
                    <h1>Verifikasi Pembayaran</h1>
                    <p>Periksa bukti DP dan pelunasan untuk pesanan paket maupun rental.</p>
                </div>
                <div class="od-heading-label">◈ HALAMAN OWNER</div>
            </div>

            @if(session('status'))
                <div class="od-alert">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="od-alert error">{{ $errors->first() }}</div>
            @endif

            {{-- MENUNGGU VERIFIKASI --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Menunggu Verifikasi</h2>
                    <span class="od-count">
                        {{ $pending->count() }} bukti · Rp {{ number_format((float) $totalPending, 0, ',', '.') }}
                    </span>
                </div>

                <p class="od-muted">Bukti pembayaran yang dikirim pelanggan dan belum diperiksa.</p>

                <div class="od-tabs">
                    <a href="{{ route('owner.pembayaran.index') }}"
                       class="od-tab {{ $jenis === 'semua' ? 'active' : '' }}">Semua ({{ $jumlah['semua'] }})</a>
                    <a href="{{ route('owner.pembayaran.index', ['jenis' => 'pesanan']) }}"
                       class="od-tab {{ $jenis === 'pesanan' ? 'active' : '' }}">Pesanan ({{ $jumlah['pesanan'] }})</a>
                    <a href="{{ route('owner.pembayaran.index', ['jenis' => 'rental']) }}"
                       class="od-tab {{ $jenis === 'rental' ? 'active' : '' }}">Rental ({{ $jumlah['rental'] }})</a>
                </div>

                <div class="od-table-wrap">
                    <table class="od-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Jenis</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Total Pesanan</th>
                                <th>Dikirim</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($pending as $p)
                            @php
                                $o = $p->order;
                                [$urlSetuju, $urlTolak] = $aksiUrl($p);
                                $isRental = in_array($p->type, ['rental_dp', 'rental_pelunasan'], true);
                            @endphp
                            <tr>
                                <td>
                                    <span class="order-code">{{ $o->code ?? '-' }}</span>
                                    @if($o)
                                        <a class="sub-text" href="{{ route('owner.pesanan.show', $o) }}">Lihat pesanan →</a>
                                    @endif
                                </td>
                                <td>
                                    <span class="customer-name">{{ $o?->contact_name ?: ($o?->customer->name ?? '-') }}</span>
                                    <span class="sub-text">{{ $o?->contact_phone ?: ($o?->customer->phone ?? '-') }}</span>
                                </td>
                                <td>
                                    <span class="type-pill {{ $isRental ? 'type-rental' : '' }}">
                                        {{ $labelJenis[$p->type] ?? strtoupper($p->type) }}
                                    </span>
                                </td>
                                <td>{{ $labelMetode[$p->method ?? ''] ?? ucfirst($p->method ?? '-') }}</td>
                                <td style="font-weight:bold;white-space:nowrap;">
                                    Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                                </td>
                                <td style="white-space:nowrap;">
                                    Rp {{ number_format($totalPesanan($o), 0, ',', '.') }}
                                </td>
                                <td style="white-space:nowrap;">
                                    {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td>
                                    @if($p->proof_url)
                                        <a class="proof-link" href="{{ $p->proof_url }}" target="_blank" rel="noopener">Lihat Bukti</a>
                                    @else
                                        <span class="sub-text">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="od-actions">
                                        <form method="POST" action="{{ $urlSetuju }}"
                                              onsubmit="return confirm('Verifikasi pembayaran {{ $labelJenis[$p->type] ?? $p->type }} sebesar Rp {{ number_format((float) $p->amount, 0, ',', '.') }}?')">
                                            @csrf
                                            <button type="submit" class="od-btn od-btn-maroon">Setujui</button>
                                        </form>

                                        <button type="button" class="od-btn od-btn-red"
                                            data-reject-url="{{ $urlTolak }}"
                                            data-label="{{ ($o->code ?? '-') . ' · ' . ($labelJenis[$p->type] ?? $p->type) }}"
                                            onclick="openRejectModal(this)">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="od-empty">
                                    <span class="od-empty-icon">▣</span>
                                    Tidak ada pembayaran yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- RIWAYAT --}}
            <section class="od-panel">
                <div class="od-panel-heading">
                    <h2>Riwayat Terakhir</h2>
                    <span class="od-count">{{ $riwayat->count() }} terbaru</span>
                </div>

                <div class="od-table-wrap">
                    <table class="od-table" style="min-width:800px;">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th style="text-align:center;">Status</th>
                                <th>Alasan Penolakan</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($riwayat as $p)
                            @php
                                $o = $p->order;
                                $isRental = in_array($p->type, ['rental_dp', 'rental_pelunasan'], true);
                            @endphp
                            <tr>
                                <td><span class="order-code">{{ $o->code ?? '-' }}</span></td>
                                <td>
                                    <span class="customer-name">{{ $o?->contact_name ?: ($o?->customer->name ?? '-') }}</span>
                                </td>
                                <td>
                                    <span class="type-pill {{ $isRental ? 'type-rental' : '' }}">
                                        {{ $labelJenis[$p->type] ?? strtoupper($p->type) }}
                                    </span>
                                </td>
                                <td style="font-weight:bold;white-space:nowrap;">
                                    Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                                </td>
                                <td style="text-align:center;">
                                    <span class="status-pill status-{{ $p->status }}">
                                        {{ $labelStatus[$p->status] ?? ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td>{{ $p->reject_reason ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="od-empty">
                                    <span class="od-empty-icon">▤</span>
                                    Belum ada riwayat verifikasi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</div>

{{-- MODAL TOLAK --}}
<div class="owner-modal" id="rejectModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true">
        <div class="modal-header">
            <h2>Tolak Pembayaran</h2>
            <button type="button" class="modal-close" onclick="closeRejectModal()">&times;</button>
        </div>

        <form method="POST" id="rejectForm">
            @csrf
            <div class="modal-body">
                <p id="rejectLabel" style="font-size:14px;font-weight:bold;color:#4a1219;margin:0 0 12px;"></p>
                <p class="form-hint">Tuliskan alasan penolakan bukti pembayaran.</p>
                <textarea name="reason" id="rejectReason" required minlength="5" maxlength="500"
                    placeholder="Contoh: Nominal transfer tidak sesuai."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" onclick="closeRejectModal()">Batal</button>
                <button type="submit" class="btn-modal-submit">Tolak Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal(button) {
    const modal = document.getElementById('rejectModal');
    document.getElementById('rejectForm').action = button.dataset.rejectUrl;
    document.getElementById('rejectLabel').textContent = button.dataset.label;
    document.getElementById('rejectReason').value = '';
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('rejectReason').focus(), 50);
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

document.getElementById('rejectModal').addEventListener('click', e => {
    if (e.target.id === 'rejectModal') closeRejectModal();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeRejectModal();
});
</script>
@endsection