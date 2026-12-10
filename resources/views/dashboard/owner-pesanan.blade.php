@extends('layouts.app')

@section('title', 'Daftar Pesanan - Owner')

@push('styles')
<style>
    .owner-orders {
        --cream: #fcf9f2;
        --cream-dark: #f4ebd0;
        --maroon: #4a1215;
        --maroon-dark: #2c0a0c;
        --gold: #d4af37;
        --text: #2b2b2b;
        --muted: #6b635b;
        max-width: 1200px;
        margin: 32px auto 55px;
        padding: 0 20px;
        color: var(--text);
    }

    .owner-orders * { box-sizing: border-box; }

    .owner-orders .back-link {
        display: inline-block;
        color: var(--maroon);
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .owner-orders h1 {
        color: var(--maroon);
        font-size: clamp(25px, 4vw, 34px);
        margin: 0 0 8px;
    }

    .owner-orders .subtitle {
        color: var(--muted);
        margin: 0 0 24px;
        font-size: 14px;
    }

    .owner-orders .notice {
        padding: 13px 16px;
        border-radius: 10px;
        background: #eaf5ec;
        color: #245b32;
        border: 1px solid #c9e4ce;
        margin-bottom: 18px;
    }

    .owner-orders .error-notice {
        padding: 13px 16px;
        border-radius: 10px;
        background: #fff0ed;
        color: #9d3025;
        border: 1px solid #f1c9c2;
        margin-bottom: 18px;
    }

    .owner-orders .table-card {
        background: #fff;
        border: 1px solid var(--cream-dark);
        border-radius: 15px;
        padding: 14px;
        box-shadow: 0 8px 25px rgba(44, 10, 12, .045);
    }

    .owner-orders .table-scroll { overflow-x: auto; }

    .owner-orders table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .owner-orders th {
        background: var(--cream);
        color: var(--maroon);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .045em;
        padding: 14px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .owner-orders td {
        padding: 15px 12px;
        border-bottom: 1px solid #eee9df;
        font-size: 13px;
        vertical-align: middle;
    }

    .owner-orders tbody tr:last-child td { border-bottom: 0; }

    .owner-orders .order-code {
        color: var(--maroon);
        font-weight: 800;
    }

    .owner-orders .customer-name {
        font-weight: 700;
        color: var(--text);
    }

    .owner-orders .sub-text {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-top: 4px;
    }

    .owner-orders .status-pill {
        display: inline-block;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 700;
        background: #f1eee8;
        color: #5c5145;
        white-space: nowrap;
    }

    .owner-orders .status-pending_verification {
        background: #fff3d5;
        color: #805a0b;
    }

    .owner-orders .status-approved {
        background: #e5f3e8;
        color: #27623a;
    }

    .owner-orders .status-cancelled {
        background: #fbe8e5;
        color: #a12f25;
    }

    .owner-orders .status-completed {
        background: #e8edf5;
        color: #334b70;
    }

    .owner-orders .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        min-width: 0;
    }

    .owner-orders .action-btn {
        border: 0;
        border-radius: 7px;
        padding: 8px 10px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .18s ease;
    }

    .owner-orders .action-btn:hover { filter: brightness(.92); }

    .owner-orders .btn-approve {
        color: white;
        background: var(--maroon);
    }

    .owner-orders .btn-reject {
        color: white;
        background: #b6382e;
    }

    .owner-orders .btn-detail {
        color: white;
        background: var(--maroon);
    }

    .owner-orders .empty {
        text-align: center;
        color: var(--muted);
        padding: 35px 15px;
    }

    .owner-orders .pagination-wrap { margin-top: 18px; }

    /* Modal */
    .owner-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(20, 10, 9, .62);
    }

    .owner-modal.is-open { display: flex; }

    .owner-modal .modal-panel {
        background: var(--cream);
        width: 100%;
        max-width: 650px;
        max-height: 82vh;
        overflow-y: auto;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
        animation: ownerModalIn .18s ease-out;
    }

    .owner-modal.modal-small .modal-panel { max-width: 450px; }

    @keyframes ownerModalIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .owner-modal .modal-header {
        position: sticky;
        top: 0;
        z-index: 2;
        background: var(--maroon);
        color: white;
        padding: 17px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .owner-modal .modal-header h2 {
        font-size: 18px;
        margin: 0;
        color: white;
    }

    .owner-modal .modal-close {
        border: 0;
        background: transparent;
        color: white;
        font-size: 25px;
        cursor: pointer;
        line-height: 1;
    }

    .owner-modal .modal-body { padding: 20px; }

    .owner-modal .detail-section {
        background: white;
        border: 1px solid var(--cream-dark);
        border-radius: 11px;
        padding: 14px;
        margin-bottom: 12px;
    }

    .owner-modal .detail-section h3 {
        color: var(--maroon);
        font-size: 13px;
        margin: 0 0 12px;
    }

    .owner-modal .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 7px 0;
        border-bottom: 1px solid #f1eee8;
        font-size: 13px;
    }

    .owner-modal .detail-row:last-child { border-bottom: 0; }

    .owner-modal .detail-label {
        color: var(--muted);
        flex: 0 0 115px;
    }

    .owner-modal .detail-value {
        text-align: right;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .owner-modal .addon-row,
    .owner-modal .payment-card {
        padding: 10px 0;
        border-bottom: 1px solid #f1eee8;
        font-size: 13px;
    }

    .owner-modal .addon-row:last-child,
    .owner-modal .payment-card:last-child { border-bottom: 0; }

    .owner-modal .proof-link {
        display: inline-block;
        margin-top: 8px;
        color: var(--maroon);
        font-weight: 700;
        text-decoration: underline;
    }

    .owner-modal .modal-footer {
        padding: 0 20px 20px;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .owner-modal .modal-footer button,
    .owner-modal .modal-footer a {
        border: 0;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .owner-modal .btn-modal-close {
        background: var(--cream-dark);
        color: var(--maroon);
    }

    .owner-modal .btn-modal-submit {
        background: #b6382e;
        color: white;
    }

    /* Tombol khusus pembayaran rental */
    .owner-modal .rental-action-btn {
        border: 0;
        border-radius: 8px;
        padding: 10px 17px;
        min-height: 38px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background .18s ease, transform .18s ease;
    }

    .owner-modal .rental-action-btn:hover {
        transform: translateY(-1px);
        filter: brightness(.92);
    }

    .owner-modal .rental-action-primary {
        background: var(--maroon);
        color: white;
    }

    .owner-modal .rental-action-danger {
        background: #b6382e;
        color: white;
    }

    .owner-modal textarea {
        width: 100%;
        min-height: 110px;
        resize: vertical;
        border: 1px solid #d9cdb6;
        border-radius: 9px;
        padding: 11px;
        font: inherit;
        font-size: 13px;
        background: white;
        color: var(--text);
    }

    .owner-modal .form-hint {
        color: var(--muted);
        font-size: 12px;
        margin: 0 0 10px;
    }

    @media (max-width: 600px) {
        .owner-orders { padding: 0 12px; }
        .owner-orders .table-card { padding: 8px; }
        .owner-modal { padding: 10px; }
        .owner-modal .modal-panel { max-height: 88vh; }
        .owner-modal .modal-body { padding: 14px; }
        .owner-modal .detail-row { gap: 8px; }
        .owner-modal .detail-label { flex-basis: 95px; }
    }

    .table-scroll table {
        min-width: 1000px;
    }

    .action-cell {
        width: 150px;
        min-width: 150px;
        max-width: 150px;
    }

    .action-cell .actions {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 7px;
    }

    .detail-cell {
        width: 125px;
        min-width: 125px;
        max-width: 125px;
        text-align: center;
        white-space: nowrap;
    }


    /* Perataan kolom Status */
    .owner-orders table th:nth-child(6),
    .owner-orders table td:nth-child(6) {
        text-align: center;
        vertical-align: middle;
    }

    .owner-orders .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }


    /* Lebar kolom Aksi dan Detail */
    .owner-orders table th:nth-child(7),
    .owner-orders table td:nth-child(7) {
        width: 150px;
        min-width: 150px;
        max-width: 150px;
        padding-left: 8px;
        padding-right: 8px;
    }

    .owner-orders table th:nth-child(8),
    .owner-orders table td:nth-child(8) {
        width: 125px;
        min-width: 125px;
        max-width: 125px;
        padding-left: 8px;
        padding-right: 8px;
    }

</style>
@endpush

@section('content')
<main class="owner-orders">
    <a class="back-link" href="{{ route('dashboard.owner') }}">← Kembali ke Beranda</a>

    <h1>Daftar Pesanan Masuk</h1>
    <p class="subtitle">Periksa informasi pesanan dan lakukan persetujuan atau pembatalan.</p>

    @if(session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="error-notice">{{ $errors->first() }}</div>
    @endif

    <section class="table-card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Tanggal Acara</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                        <th style="text-align:center;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $o)
                        <tr>
                            <td><span class="order-code">{{ $o->code }}</span></td>
                            <td>
                                <span class="customer-name">{{ $o->contact_name ?: ($o->customer->name ?? '-') }}</span>
                                <span class="sub-text">{{ $o->contact_phone ?: ($o->customer->phone ?? '-') }}</span>
                            </td>
                            <td>{{ $o->package->name ?? 'Rental Mandiri' }}</td>
                            <td>{{ $o->event_date ? $o->event_date->format('d/m/Y') : '-' }}</td>
                            <td>Rp {{ number_format((float) $o->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $labelStatus = [
                                        'pending_verification' => 'Menunggu Verifikasi',
                                        'approved' => 'Disetujui',
                                        'cancelled' => 'Dibatalkan',
                                        'completed' => 'Selesai',
                                        'rejected' => 'Ditolak',
                                    ][$o->status] ?? 'Dalam Proses';
                                @endphp
                                <span class="status-pill status-{{ $o->status }}">
                                    {{ $labelStatus }}
                                </span>
                            </td>
                            <td class="action-cell">
                                <div class="actions">
                                    @if($o->status === 'pending_verification')
                                        @if($o->package_id === null)
                                            <button type="button"
                                                    class="action-btn btn-approve"
                                                    data-order-code="{{ $o->code }}"
                                                    data-payments-url="{{ route('rental.admin.pesanan.pembayaran', $o) }}"
                                                    onclick="openRentalPaymentModal(this)">
                                                Kelola DP Rental
                                            </button>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('owner.dp.setujui', $o) }}"
                                                  onsubmit="return confirm('Setujui pesanan {{ $o->code }}?')">
                                                @csrf
                                                <button type="submit" class="action-btn btn-approve">Setujui</button>
                                            </form>

                                            <button type="button"
                                                    class="action-btn btn-reject"
                                                    data-reject-url="{{ route('owner.pesanan.tolak', $o) }}"
                                                    data-order-code="{{ $o->code }}"
                                                    onclick="openRejectModal(this)">
                                                Tolak
                                            </button>
                                        @endif
                                    @else
                                        <span style="color:#8a8178;">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="detail-cell">
                                <button type="button"
                                        class="action-btn btn-detail"
                                        onclick="openDetailModal('detail-{{ $o->id }}', '{{ route('owner.pesanan.show', $o) }}')">
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>

                        <template id="detail-{{ $o->id }}">
                            <div class="detail-section">
                                <h3>Informasi Pelanggan</h3>
                                <div class="detail-row">
                                    <span class="detail-label">Nama</span>
                                    <span class="detail-value">{{ $o->contact_name ?: ($o->customer->name ?? '-') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Nomor HP</span>
                                    <span class="detail-value">{{ $o->contact_phone ?: ($o->customer->phone ?? '-') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Kode Pesanan</span>
                                    <span class="detail-value">{{ $o->code }}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h3>Informasi Acara</h3>
                                <div class="detail-row">
                                    <span class="detail-label">Paket</span>
                                    <span class="detail-value">{{ $o->package->name ?? 'Rental Mandiri' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Tanggal</span>
                                    <span class="detail-value">{{ $o->event_date ? $o->event_date->format('d F Y') : '-' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Waktu</span>
                                    <span class="detail-value">{{ $o->event_time ? substr((string) $o->event_time, 0, 5) : 'Belum ditentukan' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Lokasi</span>
                                    <span class="detail-value">{{ $o->event_location ?: '-' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Catatan</span>
                                    <span class="detail-value">{{ $o->notes ?: '-' }}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h3>Rincian Biaya</h3>
                                <div class="detail-row">
                                    <span class="detail-label">Harga Paket</span>
                                    <span class="detail-value">Rp {{ number_format((float) $o->package_price, 0, ',', '.') }}</span>
                                </div>
                                @if($o->addons->isNotEmpty())
                                    <div style="padding-top:10px;font-size:12px;font-weight:700;color:#4a1215;">Add-on Tambahan</div>
                                    @foreach($o->addons as $addon)
                                        <div class="addon-row">
                                            <div>{{ $addon->name }}</div>
                                            <strong>Rp {{ number_format((float) $addon->pivot->price_at_order, 0, ',', '.') }}</strong>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="detail-row">
                                        <span class="detail-label">Add-on</span>
                                        <span class="detail-value">Tidak ada</span>
                                    </div>
                                @endif
                                <div class="detail-row">
                                    <span class="detail-label">Total Add-on</span>
                                    <span class="detail-value">Rp {{ number_format((float) $o->addons_total, 0, ',', '.') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Minimal DP</span>
                                    <span class="detail-value">Rp {{ number_format((float) $o->min_dp_amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Total Pesanan</span>
                                    <span class="detail-value">Rp {{ number_format((float) $o->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h3>Informasi Pembayaran</h3>
                                @forelse($o->payments as $payment)
                                    <div class="payment-card">
                                        <div class="detail-row">
                                            <span class="detail-label">Jenis</span>
                                            <span class="detail-value">{{ strtoupper($payment->type ?? '-') }}</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Jumlah</span>
                                            <span class="detail-value">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Metode</span>
                                            <span class="detail-value">{{ [
                                                'transfer' => 'Transfer Bank',
                                                'qris' => 'QRIS',
                                                'ewallet' => 'Dompet Digital',
                                                'tunai' => 'Tunai',
                                            ][$payment->payment_method ?? $payment->method ?? ''] ?? ucfirst($payment->payment_method ?? $payment->method ?? '-') }}</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Status</span>
                                            <span class="detail-value">{{ [
                                                'pending' => 'Menunggu Verifikasi',
                                                'verified' => 'Terverifikasi',
                                                'rejected' => 'Ditolak',
                                                'paid' => 'Lunas',
                                            ][$payment->status ?? ''] ?? ucfirst($payment->status ?? '-') }}</span>
                                        </div>
                                        @if($payment->created_at)
                                            <div class="detail-row">
                                                <span class="detail-label">Dikirim</span>
                                                <span class="detail-value">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
                                            </div>
                                        @endif
                                        @if($payment->proof_url)
                                            <a class="proof-link" href="{{ $payment->proof_url }}" target="_blank" rel="noopener">
                                                Lihat Bukti Pembayaran
                                            </a>
                                        @else
                                            <span class="sub-text">Belum ada bukti pembayaran.</span>
                                        @endif
                                    </div>
                                @empty
                                    <p style="font-size:13px;color:#6b635b;">Belum ada data pembayaran.</p>
                                @endforelse
                            </div>
                        </template>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $pesanan->links() }}</div>
    </section>
</main>

{{-- Modal pembayaran rental per pesanan --}}
<div class="owner-modal" id="rentalPaymentModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="rentalPaymentModalTitle">
        <div class="modal-header">
            <h2 id="rentalPaymentModalTitle">Pembayaran Rental</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('rentalPaymentModal')" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body" id="rentalPaymentModalContent">
            <p style="color:#6b635b;">Memuat pembayaran...</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-close" onclick="closeOwnerModal('rentalPaymentModal')">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal detail pesanan --}}
<div class="owner-modal" id="detailModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
        <div class="modal-header">
            <h2 id="detailModalTitle">Detail Pesanan</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('detailModal')" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body" id="detailModalContent"></div>
        <div class="modal-footer">
            <a id="detailManageLink" class="btn-modal-close" href="#"
               style="background:#4a1215;color:white;text-decoration:none;">
                Buka Pengelolaan Pesanan
            </a>
            <button type="button" class="btn-modal-close" onclick="closeOwnerModal('detailModal')">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal alasan penolakan --}}
<div class="owner-modal modal-small" id="rejectModal" aria-hidden="true">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="rejectModalTitle">
        <div class="modal-header">
            <h2 id="rejectModalTitle">Tolak Pesanan</h2>
            <button type="button" class="modal-close" onclick="closeOwnerModal('rejectModal')" aria-label="Tutup">&times;</button>
        </div>
        <form method="POST" id="rejectOrderForm">
            @csrf
            <div class="modal-body">
                <p id="rejectOrderCode" style="font-size:13px;font-weight:700;color:#4a1215;margin:0 0 12px;"></p>
                <p class="form-hint">Tuliskan alasan penolakan. Alasan ini akan disimpan pada pesanan.</p>
                <textarea name="reason" id="rejectReason" required minlength="5" maxlength="500"
                          placeholder="Contoh: Tanggal acara tidak tersedia."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" onclick="closeOwnerModal('rejectModal')">Batal</button>
                <button type="submit" class="btn-modal-submit"
                        onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    Tolak Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function escapeRentalHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);
    }

    function formatRentalMoney(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    async function openRentalPaymentModal(button) {
        const modalId = 'rentalPaymentModal';
        const content = document.getElementById('rentalPaymentModalContent');
        const title = document.getElementById('rentalPaymentModalTitle');

        title.textContent = 'Pembayaran Rental - ' + button.dataset.orderCode;
        content.innerHTML = '<p style="color:#6b635b;">Memuat pembayaran...</p>';
        openOwnerModal(modalId);

        try {
            const response = await fetch(button.dataset.paymentsUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal memuat pembayaran.');

            renderRentalPayments(data);
        } catch (error) {
            content.innerHTML = '<p style="color:#a12f25;">' +
                escapeRentalHtml(error.message) + '</p>';
        }
    }

    function renderRentalPayments(data) {
        const content = document.getElementById('rentalPaymentModalContent');
        const order = data.order;
        const payments = data.payments || [];

        let html = `
            <div class="detail-section">
                <h3>Informasi Pesanan</h3>
                <div class="detail-row">
                    <span class="detail-label">Kode Pesanan</span>
                    <span class="detail-value">${escapeRentalHtml(order.code)}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Rental</span>
                    <span class="detail-value">${formatRentalMoney(order.total)}</span>
                </div>
            </div>
            <div class="detail-section">
                <h3>Rincian Pembayaran</h3>`;

        if (payments.length === 0) {
            html += '<p style="font-size:13px;color:#6b635b;">Belum ada pembayaran rental untuk pesanan ini.</p>';
        }

        payments.forEach(payment => {
            const type = payment.type === 'rental_dp' ? 'DP Rental' : 'Pelunasan Rental';
            const statusLabels = {
                pending: 'Menunggu Verifikasi',
                verified: 'Terverifikasi',
                rejected: 'Ditolak'
            };
            const methodLabels = {
                transfer: 'Transfer Bank',
                qris: 'QRIS',
                ewallet: 'Dompet Digital',
                tunai: 'Tunai'
            };

            html += `
                <div class="payment-card">
                    <div class="detail-row">
                        <span class="detail-label">Jenis</span>
                        <span class="detail-value">${type}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nominal</span>
                        <span class="detail-value">${formatRentalMoney(payment.amount)}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Metode</span>
                        <span class="detail-value">${escapeRentalHtml(methodLabels[payment.method] || payment.method || '-')}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status</span>
                        <span class="detail-value">${escapeRentalHtml(statusLabels[payment.status] || payment.status)}</span>
                    </div>
                    ${payment.created_at ? `
                        <div class="detail-row">
                            <span class="detail-label">Dikirim</span>
                            <span class="detail-value">${escapeRentalHtml(payment.created_at)}</span>
                        </div>` : ''}
                    ${payment.proof_url ? `
                        <a class="proof-link" href="${escapeRentalHtml(payment.proof_url)}" target="_blank" rel="noopener">
                            Lihat Bukti Pembayaran
                        </a>` : '<p class="form-hint">Belum ada bukti pembayaran.</p>'}
                    ${payment.reject_reason ? `
                        <p style="font-size:12px;color:#a12f25;">Alasan penolakan: ${escapeRentalHtml(payment.reject_reason)}</p>` : ''}
                    ${payment.status === 'pending' ? `
                        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;">
                            <button type="button" class="rental-action-btn rental-action-primary"
                                onclick="verifyRentalPayment('${payment.verify_url}', ${payment.id})">
                                Verifikasi
                            </button>
                            <button type="button" class="rental-action-btn rental-action-danger"
                                onclick="rejectRentalPayment('${payment.reject_url}', ${payment.id})">
                                Tolak
                            </button>
                        </div>
                        <div id="rental-reject-${payment.id}" style="display:none;margin-top:12px;">
                            <textarea id="rental-reason-${payment.id}" minlength="5" maxlength="500"
                                placeholder="Tuliskan alasan penolakan (minimal 5 karakter)"></textarea>
                            <button type="button" class="rental-action-btn rental-action-primary"
                                style="margin-top:8px;"
                                onclick="submitRentalRejection('${payment.reject_url}', ${payment.id})">
                                Kirim Penolakan
                            </button>
                        </div>` : ''}
                </div>`;
        });

        html += '</div>';
        content.innerHTML = html;
    }

    function rentalCsrfToken() {
        return document.querySelector('#rejectOrderForm input[name="_token"]')?.value || '';
    }

    async function verifyRentalPayment(url, paymentId) {
        if (!confirm('Verifikasi pembayaran rental ini?')) return;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': rentalCsrfToken()
                }
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || data.errors?.umum?.[0] || 'Verifikasi gagal.');

            alert(data.message || 'Pembayaran berhasil diverifikasi.');
            await refreshCurrentRentalModal();
        } catch (error) {
            alert(error.message);
        }
    }

    function rejectRentalPayment(url, paymentId) {
        const box = document.getElementById('rental-reject-' + paymentId);
        if (box) box.style.display = box.style.display === 'none' ? 'block' : 'none';
    }

    async function submitRentalRejection(url, paymentId) {
        const reason = document.getElementById('rental-reason-' + paymentId)?.value.trim() || '';
        if (reason.length < 5) {
            alert('Alasan penolakan minimal 5 karakter.');
            return;
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': rentalCsrfToken()
                },
                body: JSON.stringify({ reason })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || data.errors?.umum?.[0] || data.errors?.reason?.[0] || 'Penolakan gagal.');

            alert(data.message || 'Pembayaran berhasil ditolak.');
            await refreshCurrentRentalModal();
        } catch (error) {
            alert(error.message);
        }
    }

    async function refreshCurrentRentalModal() {
        const title = document.getElementById('rentalPaymentModalTitle').textContent;
        const button = Array.from(document.querySelectorAll('[data-payments-url]'))
            .find(item => title.includes(item.dataset.orderCode));

        if (button) await openRentalPaymentModal(button);
    }

    function openDetailModal(templateId, manageUrl) {
        const template = document.getElementById(templateId);
        const content = document.getElementById('detailModalContent');

        if (!template || !content) return;

        content.replaceChildren(template.content.cloneNode(true));
        const manageLink = document.getElementById('detailManageLink');
        if (manageLink) manageLink.href = manageUrl || '#';
        openOwnerModal('detailModal');
    }

    function openRejectModal(button) {
        const form = document.getElementById('rejectOrderForm');
        const reason = document.getElementById('rejectReason');
        const code = document.getElementById('rejectOrderCode');

        form.action = button.dataset.rejectUrl;
        reason.value = '';
        code.textContent = 'Kode pesanan: ' + button.dataset.orderCode;

        openOwnerModal('rejectModal');
        setTimeout(() => reason.focus(), 50);
    }

    function openOwnerModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeOwnerModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');

        if (!document.querySelector('.owner-modal.is-open')) {
            document.body.style.overflow = '';
        }
    }

    document.querySelectorAll('.owner-modal').forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) closeOwnerModal(modal.id);
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.owner-modal.is-open').forEach(modal => {
                closeOwnerModal(modal.id);
            });
        }
    });
</script>
@endsection
