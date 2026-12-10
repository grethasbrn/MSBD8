@extends('layouts.app')

@section('title', 'Buat Pesanan Pelanggan')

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

.owner-page form > button[type="submit"] {
    min-width: 190px;
    margin: 5px 0 20px;
}
.owner-page #proof_section small {
    display: block;
    color: var(--owner-muted);
    margin-top: 7px;
}
.owner-page .page-header > a {
    flex-shrink: 0;
}


.wrap.owner-form-page {
    width: calc(100% - 32px);
    max-width: 780px;
    margin: 30px auto 48px;
    padding: 0;
}

.wrap.owner-form-page .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 22px;
}

.wrap.owner-form-page .page-header h1 {
    margin: 0 0 7px;
}

.wrap.owner-form-page .page-header p {
    margin: 0;
    color: #817772;
}

.wrap.owner-form-page .page-header > a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 16px;
    border: 1px solid #4a1215;
    border-radius: 9px;
    color: #4a1215;
    background: #fff;
    text-decoration: none;
    font-weight: 700;
}

.wrap.owner-form-page .page-header > a:hover {
    color: #fff;
    background: #4a1215;
}

.wrap.owner-form-page .panel {
    padding: 22px;
    margin: 16px 0;
}

.wrap.owner-form-page .panel h3 {
    color: #4a1215;
}

.wrap.owner-form-page .panel input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: #4a1215;
    vertical-align: middle;
}

.wrap.owner-form-page #proof_section {
    margin-top: 12px;
    padding: 14px;
    border-radius: 10px;
    background: #fcf9f2;
    border: 1px solid #eadfc8;
}

.wrap.owner-form-page form > button[type="submit"] {
    width: 100%;
    min-height: 46px;
    margin-top: 5px;
}

@media (max-width: 600px) {
    .wrap.owner-form-page {
        width: calc(100% - 24px);
        margin-top: 20px;
    }

    .wrap.owner-form-page .panel {
        padding: 16px;
    }
}

</style>
@endpush

@section('content')
<div class="wrap owner-page owner-form-page">
    <div class="page-header">
        <div>
            <h1>Buat Pesanan Pelanggan</h1>
            <p>Catat pesanan pelanggan yang memesan secara langsung kepada Owner.</p>
        </div>

        <a href="{{ route('owner.pesanan.index') }}">
            ← Kembali ke Pesanan
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pesanan belum berhasil disimpan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('owner.pesanan.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="panel">
            <h3>Data Pelanggan</h3>

            <label>Nama Pelanggan</label>
            <input
                type="text"
                name="contact_name"
                value="{{ old('contact_name') }}"
                placeholder="Masukkan nama pelanggan"
                required
            >

            <label>Nomor Telepon / WhatsApp</label>
            <input
                type="text"
                name="contact_phone"
                value="{{ old('contact_phone') }}"
                placeholder="Contoh: 081234567890"
                required
            >
        </div>

        <div class="panel">
            <h3>Detail Acara</h3>

            <label>Pilih Paket</label>
            <select name="package_id" required>
                <option value="">-- Pilih Paket --</option>

                @foreach ($packages as $package)
                    <option
                        value="{{ $package->id }}"
                        @selected(old('package_id') == $package->id)
                    >
                        {{ $package->name }}
                    </option>
                @endforeach
            </select>

            <label>Add-on Tambahan</label>

            @forelse ($addons as $addon)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="addon_ids[]"
                            value="{{ $addon->id }}"
                            @checked(in_array(
                                $addon->id,
                                old('addon_ids', [])
                            ))
                        >
                        {{ $addon->name }}
                    </label>
                </div>
            @empty
                <p>Belum ada add-on tersedia.</p>
            @endforelse

            <label>Tanggal Acara</label>
            <input
                type="date"
                name="event_date"
                value="{{ old('event_date') }}"
                min="{{ now()->toDateString() }}"
                required
            >

            <label>Waktu Acara</label>
            <input
                type="time"
                name="event_time"
                value="{{ old('event_time') }}"
            >

            <label>Lokasi Acara</label>
            <textarea
                name="event_location"
                placeholder="Masukkan lokasi acara"
                required
            >{{ old('event_location') }}</textarea>

            <label>Catatan Tambahan</label>
            <textarea
                name="notes"
                placeholder="Catatan jika ada"
            >{{ old('notes') }}</textarea>
        </div>

        <div class="panel">
            <h3>Pembayaran DP</h3>

            <label>Nominal DP</label>
            <input
                type="number"
                name="dp_amount"
                value="{{ old('dp_amount') }}"
                min="1"
                step="0.01"
                placeholder="Masukkan nominal DP"
                required
            >

            <label>Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" required>
                <option value="">-- Pilih Metode --</option>
                <option value="tunai" @selected(old('payment_method') == 'tunai')>
                    Tunai
                </option>
                <option value="transfer" @selected(old('payment_method') == 'transfer')>
                    Transfer
                </option>
                <option value="qris" @selected(old('payment_method') == 'qris')>
                    QRIS
                </option>
                <option value="ewallet" @selected(old('payment_method') == 'ewallet')>
                    E-Wallet
                </option>
            </select>

            <div id="proof_section">
                <label>Bukti Pembayaran</label>
                <input
                    type="file"
                    name="proof"
                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                >
                <small>
                    Wajib untuk pembayaran non-tunai. Maksimal 5 MB.
                </small>
            </div>
        </div>

        <button type="submit">
            Simpan Pesanan
        </button>
    </form>
</div>

<script>
    const paymentMethod = document.getElementById('payment_method');
    const proofSection = document.getElementById('proof_section');
    const proofInput = proofSection.querySelector('input');

    function toggleProof() {
        const isCash = paymentMethod.value === 'tunai';

        proofSection.style.display = isCash ? 'none' : 'block';
        proofInput.required = !isCash;
    }

    paymentMethod.addEventListener('change', toggleProof);
    toggleProof();
</script>
@endsection
