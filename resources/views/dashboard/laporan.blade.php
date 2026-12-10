@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@push('styles')
<style>

:root {
    --owner-maroon: #4a1215;
    --owner-dark: #2c0a0c;
    --owner-gold: #d4af37;
    --owner-cream: #fcf9f2;
    --owner-border: #eadfc8;
    --owner-text: #302725;
    --owner-muted: #817772;
    --owner-green: #276738;
    --owner-red: #a33b3b;
}

.owner-page,
.wrap {
    color: var(--owner-text);
}

.owner-page {
    max-width: 1160px;
    margin: 32px auto;
    padding: 0 20px 42px;
}

.owner-page h1,
.wrap h1 {
    color: var(--owner-maroon);
    font-weight: 800;
    letter-spacing: -.5px;
}

.owner-page h2,
.owner-page h3,
.wrap h3 {
    color: var(--owner-maroon);
}

.owner-page p,
.wrap p {
    line-height: 1.65;
}

.owner-page .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 26px;
}

.owner-page .page-header h1 {
    margin: 0 0 7px;
}

.owner-page .page-header p {
    color: var(--owner-muted);
    margin: 0;
}

.owner-page .panel,
.owner-page .box,
.owner-page .report-card,
.wrap .panel,
.wrap .box {
    background: #fff;
    border: 1px solid var(--owner-border);
    border-radius: 16px;
    padding: 22px;
    margin: 18px 0;
    box-shadow: 0 7px 22px rgba(44, 10, 12, .055);
}

.owner-page .panel h3,
.wrap .panel h3 {
    margin: 0 0 18px;
    padding-bottom: 13px;
    border-bottom: 1px solid #f0e8df;
}

.owner-page label,
.wrap label {
    display: block;
    color: #493b37;
    font-size: 14px;
    font-weight: 650;
    margin: 14px 0 7px;
}

.owner-page input:not([type="checkbox"]):not([type="radio"]),
.owner-page select,
.owner-page textarea,
.wrap input:not([type="checkbox"]):not([type="radio"]),
.wrap select,
.wrap textarea {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #ded3ca;
    border-radius: 9px;
    background: #fffdfa;
    color: var(--owner-text);
    font: inherit;
    outline: none;
}

.owner-page input:focus,
.owner-page select:focus,
.owner-page textarea:focus,
.wrap input:focus,
.wrap select:focus,
.wrap textarea:focus {
    border-color: var(--owner-maroon);
    box-shadow: 0 0 0 3px rgba(74, 18, 21, .10);
}

.owner-page textarea,
.wrap textarea {
    min-height: 95px;
    resize: vertical;
}

.owner-page input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: var(--owner-maroon);
    vertical-align: middle;
}

.owner-page button,
.owner-page .btn,
.owner-page a.btn,
.wrap button,
.wrap .btn,
.wrap a.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: 1px solid var(--owner-maroon);
    border-radius: 9px;
    padding: 11px 17px;
    background: var(--owner-maroon);
    color: #fff !important;
    font-weight: 700;
    text-decoration: none !important;
    cursor: pointer;
    transition: .18s ease;
}

.owner-page button:hover,
.owner-page .btn:hover,
.owner-page a.btn:hover,
.wrap button:hover,
.wrap .btn:hover,
.wrap a.btn:hover {
    background: var(--owner-dark);
    border-color: var(--owner-dark);
    transform: translateY(-1px);
}

.owner-page .btn.red,
.owner-page button.red,
.wrap .btn.red {
    background: var(--owner-red);
    border-color: var(--owner-red);
}

.owner-page .btn-outline,
.owner-page a.btn-outline {
    background: #fff !important;
    color: var(--owner-maroon) !important;
}

.owner-page a:not(.btn):not(.btn-outline),
.wrap a:not(.btn):not(.btn-outline) {
    color: var(--owner-maroon);
    font-weight: 650;
    text-decoration: none;
}

.owner-page a:not(.btn):not(.btn-outline):hover,
.wrap a:not(.btn):not(.btn-outline):hover {
    text-decoration: underline;
}

.owner-page .muted,
.wrap .muted {
    color: var(--owner-muted);
    font-size: 13px;
}

.owner-page .alert,
.owner-page .status-message,
.wrap .flash,
.wrap .status-message {
    border-radius: 10px;
    padding: 13px 16px;
    margin: 16px 0;
}

.owner-page .alert-danger {
    color: #842b2b;
    background: #fff0ef;
    border: 1px solid #f1cfcb;
}

.owner-page .status-message,
.wrap .flash,
.wrap .status-message {
    color: var(--owner-green);
    background: #edf8ef;
    border: 1px solid #d5ead9;
}

.owner-page table,
.wrap table {
    width: 100%;
    border-collapse: collapse;
}

.owner-page th,
.owner-page td,
.wrap th,
.wrap td {
    padding: 13px 12px;
    text-align: left;
    border-bottom: 1px solid #eee8e2;
    vertical-align: middle;
}

.owner-page th,
.wrap th {
    background: #f8f1ed;
    color: var(--owner-maroon);
    font-size: 13px;
    font-weight: 750;
}

.owner-page td,
.wrap td {
    font-size: 14px;
}

.owner-page .actions,
.wrap .actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.owner-page .row,
.wrap .row {
    padding: 13px 0;
    border-bottom: 1px solid #f0eae5;
    line-height: 1.7;
}

.owner-page .history {
    padding: 14px 16px;
    margin: 10px 0;
    background: #faf6f1;
    border: 1px solid #eee4d9;
    border-radius: 10px;
}

.owner-page .return-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    padding: 12px 0;
}

.owner-page .return-row label {
    margin-top: 4px;
}

.owner-page .empty {
    text-align: center;
    padding: 30px 15px;
    color: var(--owner-muted);
}

.owner-page .status-pill {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 30px;
    background: #f5eee9;
    color: var(--owner-maroon);
    font-size: 12px;
    font-weight: 750;
    white-space: nowrap;
}

.owner-page .report-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
    margin: 24px 0;
}

.owner-page .report-card {
    margin: 0;
    min-width: 0;
    border-top: 4px solid var(--owner-maroon);
}

.owner-page .report-card h3 {
    color: var(--owner-muted);
    font-size: 14px;
    font-weight: 650;
    margin: 0 0 12px;
}

.owner-page .report-card h2 {
    color: var(--owner-maroon);
    font-size: clamp(21px, 3vw, 29px);
    overflow-wrap: anywhere;
    margin: 0;
}

.owner-page .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin: 30px 0 12px;
}

.owner-page .section-heading h2 {
    margin: 0;
    font-size: 20px;
}

.owner-page .table-wrap {
    overflow-x: auto;
}

@media (max-width: 700px) {
    .owner-page {
        margin-top: 20px;
        padding-left: 13px;
        padding-right: 13px;
    }

    .owner-page .panel,
    .owner-page .box,
    .owner-page .report-card,
    .wrap .panel,
    .wrap .box {
        padding: 16px;
    }

    .owner-page .report-grid {
        grid-template-columns: 1fr;
    }

    .owner-page .return-row {
        grid-template-columns: 1fr;
    }

    .owner-page table {
        min-width: 720px;
    }
}

.owner-page .report-intro {
    padding: 25px;
    border-radius: 16px;
    color: white;
    background: linear-gradient(120deg, #2c0a0c, #4a1215);
    margin-bottom: 24px;
}
.owner-page .report-intro h1 {
    color: white;
    margin: 0 0 8px;
}
.owner-page .report-intro p {
    color: #f3e7df;
    margin: 0;
}
.owner-page .report-card:nth-child(2) {
    border-top-color: #d4af37;
}
.owner-page .report-card:nth-child(3) {
    border-top-color: #817772;
}
.owner-page .report-card:nth-child(4) {
    border-top-color: #276738;
}
.owner-page .report-note {
    color: var(--owner-muted);
    font-size: 13px;
    margin-top: 8px;
}
.owner-page .report-section {
    margin-top: 30px;
}
.owner-page .report-section h2 {
    color: var(--owner-maroon);
    font-size: 20px;
    margin-bottom: 13px;
}
.owner-page .report-section .panel {
    margin-top: 12px;
}
.owner-page .type-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 13px;
}
.owner-page .type-item {
    background: #fff;
    border: 1px solid var(--owner-border);
    border-radius: 12px;
    padding: 16px;
}
.owner-page .type-item strong {
    display: block;
    color: var(--owner-maroon);
    margin-bottom: 6px;
}
.owner-page .type-item span {
    font-size: 18px;
    font-weight: 800;
}
.owner-page .type-item small {
    display: block;
    color: var(--owner-muted);
    margin-top: 5px;
}
.owner-page .report-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 28px;
}
.owner-page .empty-state {
    padding: 24px;
    text-align: center;
    background: #faf6f1;
    color: var(--owner-muted);
    border-radius: 12px;
}
@media (max-width: 650px) {
    .owner-page .report-intro {
        padding: 19px;
    }
    .owner-page .report-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<main class="owner-page">
    <header class="report-intro">
        <h1>Laporan Keuangan</h1>
        <p>Ringkasan aktivitas pesanan, pemasukan terverifikasi, dan pembayaran honorarium Tri Arga Dance Company.</p>
    </header>

    <section class="report-grid">
        <article class="report-card">
            <h3>Total Pesanan</h3>
            <h2>{{ number_format($totalPesanan, 0, ',', '.') }}</h2>
            <div class="report-note">Seluruh pesanan yang tercatat</div>
        </article>

        <article class="report-card">
            <h3>Total Pemasukan Terverifikasi</h3>
            <h2>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
            <div class="report-note">Hanya pembayaran dengan status verified</div>
        </article>

        <article class="report-card">
            <h3>Total Honorarium</h3>
            <h2>Rp {{ number_format($totalHonorarium, 0, ',', '.') }}</h2>
            <div class="report-note">Akumulasi honorarium yang tercatat</div>
        </article>

        <article class="report-card">
            <h3>Sisa Setelah Honorarium</h3>
            <h2>Rp {{ number_format($saldoBersih, 0, ',', '.') }}</h2>
            <div class="report-note">Pemasukan terverifikasi dikurangi honorarium</div>
        </article>
    </section>

    <section class="report-section">
        <h2>Rincian Pemasukan Terverifikasi</h2>
        @if($pemasukanPerJenis->isNotEmpty())
            <div class="type-list">
                @foreach($pemasukanPerJenis as $item)
                    <article class="type-item">
                        <strong>{{ strtoupper(str_replace('_', ' ', $item->type)) }}</strong>
                        <span>Rp {{ number_format((float) $item->total, 0, ',', '.') }}</span>
                        <small>{{ $item->jumlah }} transaksi terverifikasi</small>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">Belum ada pembayaran yang diverifikasi.</div>
        @endif
    </section>

    <section class="report-section">
        <h2>Status Pembayaran</h2>
        <div class="panel">
            @if($statusPembayaran->isNotEmpty())
                <div class="type-list">
                    @foreach($statusPembayaran as $item)
                        <article class="type-item">
                            <strong>{{ ucfirst($item->status) }}</strong>
                            <span>{{ number_format($item->jumlah, 0, ',', '.') }} transaksi</span>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">Belum ada data pembayaran.</div>
            @endif
        </div>
    </section>

    <section class="report-section">
        <h2>Riwayat Pembayaran Terbaru</h2>
        <div class="panel table-wrap">
            @if($pembayaranTerbaru->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembayaranTerbaru as $payment)
                            <tr>
                                <td>{{ $payment->created_at ? $payment->created_at->format('d/m/Y') : '-' }}</td>
                                <td>{{ $payment->order->code ?? '-' }}</td>
                                <td>{{ $payment->order->contact_name ?? ($payment->order->customer->name ?? '-') }}</td>
                                <td>{{ strtoupper(str_replace('_', ' ', $payment->type)) }}</td>
                                <td>{{ strtoupper($payment->method) }}</td>
                                <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td><span class="status-pill">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">Belum ada riwayat pembayaran.</div>
            @endif
        </div>
        <p class="report-note">Menampilkan maksimal 20 pembayaran terbaru. Total pemasukan hanya menghitung transaksi berstatus verified.</p>
    </section>

    <section class="report-section">
        <h2>Riwayat Honorarium</h2>
        <div class="panel table-wrap">
            @if($honorariumTerbaru->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal Dibayar</th>
                            <th>Nama Anggota</th>
                            <th>Peran</th>
                            <th>Kode Pesanan</th>
                            <th>Acara / Paket</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($honorariumTerbaru as $honor)
                            <tr>
                                <td>{{ $honor->paid_at ? $honor->paid_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $honor->assignment->user->name ?? '-' }}</td>
                                <td>{{ ucfirst($honor->assignment->role ?? '-') }}</td>
                                <td>{{ $honor->assignment->order->code ?? '-' }}</td>
                                <td>{{ $honor->assignment->order->package->name ?? 'Acara' }}</td>
                                <td>Rp {{ number_format((float) $honor->amount, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    Belum ada honorarium yang tercatat.
                </div>
            @endif
        </div>
        <p class="report-note">Menampilkan maksimal 20 pembayaran honorarium terbaru.</p>
    </section>

    <div class="report-actions">
        <a class="btn" href="{{ route('owner.pesanan.index') }}">Kembali ke Pesanan</a>
        <a class="btn btn-outline" href="{{ route('dashboard.owner') }}">Kembali ke Beranda</a>
    </div>
</main>
@endsection
