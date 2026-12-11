
@extends('layouts.app')

@section('title', 'Buat Pesanan Pelanggan')

@push('styles')
<style>
:root {
    --maroon: #4A1216;
    --gold: #D4AF37;
    --cream: #F5EBD2;
    --white: #FFFDFA;
    --border: #E6D8B8;
    --text: #3D302C;
    --muted: #756761;
}

.owner-form-section {
    min-height: 100vh;
    padding: 45px 18px 60px;
    background: var(--cream);
    box-sizing: border-box;
}

.owner-form-container {
    width: 100%;
    max-width: 850px;
    margin: 0 auto;
    background: var(--white);
    border: 1px solid var(--border);
    border-top: 8px solid var(--maroon);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(74, 18, 22, .08);
    color: var(--text);
}

/* HEADER */
.owner-form-header {
    padding: 32px 36px 27px;
    border-bottom: 1px solid var(--border);
}

.owner-form-header h1 {
    margin: 0 0 10px;
    color: var(--maroon);
    font-size: 30px;
    font-weight: 800;
}

.owner-form-header p {
    margin: 0;
    color: var(--muted);
    font-size: 16px;
    line-height: 1.7;
}

/* ISI FORM */
.owner-form-body {
    padding: 28px 34px 35px;
}

.owner-form-panel {
    margin-bottom: 25px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
}

.owner-panel-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px 20px;
    background: var(--maroon);
    color: white;
}

.owner-panel-number {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--gold);
    color: var(--maroon);
    font-size: 16px;
    font-weight: 800;
}

.owner-panel-heading h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 750;
}

.owner-panel-content {
    padding: 22px 20px 24px;
}

/* INPUT */
.owner-form-container .form-group {
    margin-bottom: 22px;
}

.owner-form-container .form-group:last-child {
    margin-bottom: 0;
}

.owner-form-container .form-group > label {
    display: block;
    margin-bottom: 9px;
    color: var(--maroon);
    font-size: 16px;
    font-weight: 750;
}

.owner-form-container .required-mark {
    color: #B42318;
}

.owner-form-container input:not([type="checkbox"]):not([type="file"]),
.owner-form-container select,
.owner-form-container textarea {
    display: block;
    width: 100%;
    min-height: 48px;
    padding: 12px 14px;
    box-sizing: border-box;
    border: 1px solid #DCCFB8;
    border-radius: 9px;
    background: #FFFEFB;
    color: var(--text);
    font-family: inherit;
    font-size: 16px;
    transition: .2s;
}

.owner-form-container textarea {
    min-height: 100px;
    resize: vertical;
}

.owner-form-container input:focus,
.owner-form-container select:focus,
.owner-form-container textarea:focus {
    outline: 3px solid rgba(212, 175, 55, .22);
    border-color: var(--gold);
}

.owner-form-container input::placeholder,
.owner-form-container textarea::placeholder {
    color: #A69A8F;
}

.owner-form-container .form-help {
    display: block;
    margin-top: 8px;
    color: var(--muted);
    font-size: 14px;
    line-height: 1.6;
}

/* GRID DATA PELANGGAN */
.owner-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

/* ADDON */
.owner-addon-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.owner-addon-option {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 55px;
    padding: 12px 15px;
    box-sizing: border-box;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #FFFEFB;
    cursor: pointer;
    transition: .2s;
}

.owner-addon-option:hover {
    border-color: var(--gold);
    background: #FBF6E9;
}

.owner-addon-option:has(input:checked) {
    border: 2px solid var(--maroon);
    background: #F8F0DF;
}

.owner-addon-option input {
    width: 19px;
    height: 19px;
    flex: 0 0 19px;
    margin: 0;
    accent-color: var(--maroon);
    cursor: pointer;
}

.owner-addon-option span {
    font-size: 16px;
    font-weight: 600;
    line-height: 1.5;
}

/* RINCIAN HARGA */
.owner-price-box {
    margin-top: 25px;
    padding: 21px;
    border: 1px solid var(--border);
    border-radius: 11px;
    background: #FAF7EF;
}

.owner-price-title {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 17px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.owner-price-title span {
    color: var(--gold);
    font-size: 23px;
}

.owner-price-title h4 {
    margin: 0;
    color: var(--maroon);
    font-size: 19px;
    font-weight: 800;
}

.owner-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px dashed #E2D7C2;
    font-size: 16px;
}

.owner-price-row strong {
    color: var(--text);
    font-size: 16px;
    text-align: right;
}

.owner-price-row.total {
    margin-top: 4px;
    padding: 17px 0;
    border-bottom: 1px solid var(--border);
}

.owner-price-row.total span,
.owner-price-row.total strong {
    color: var(--maroon);
    font-size: 20px;
    font-weight: 800;
}

.owner-price-row.minimum span,
.owner-price-row.minimum strong {
    color: #28633C;
    font-weight: 800;
}

.owner-price-info {
    margin-top: 15px;
    color: var(--muted);
    font-size: 15px;
    line-height: 1.7;
}

.owner-quote-message {
    margin-top: 10px;
    font-size: 15px;
    font-weight: 650;
    line-height: 1.6;
}

.owner-quote-message.success {
    color: #28633C;
}

.owner-quote-message.error {
    color: #A52B2B;
}

/* DP */
.owner-dp-hint {
    display: block;
    margin-top: 9px;
    color: #28633C;
    font-size: 15px;
    font-weight: 650;
}

/* BUKTI */
.owner-proof-section {
    margin-top: 17px;
    padding: 17px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #FAF7EF;
}

.owner-proof-section label {
    display: block;
    margin-bottom: 10px;
    color: var(--maroon);
    font-size: 16px;
    font-weight: 750;
}

.owner-proof-section input[type="file"] {
    width: 100%;
    font-family: inherit;
    font-size: 15px;
}

.owner-proof-section small {
    display: block;
    margin-top: 9px;
    color: var(--muted);
    font-size: 14px;
}

/* ALERT */
.owner-form-alert {
    margin-bottom: 22px;
    padding: 16px 19px;
    border: 1px solid #E7BABA;
    border-radius: 9px;
    background: #FFF2F1;
    color: #842B2B;
    font-size: 15px;
    line-height: 1.7;
}

/* TOMBOL */
.owner-form-actions {
    display: flex;
    gap: 13px;
    margin-top: 28px;
}

.owner-btn-submit,
.owner-btn-back {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 53px;
    padding: 13px 22px;
    box-sizing: border-box;
    border-radius: 99px;
    font-family: inherit;
    font-size: 16px;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.owner-btn-submit {
    flex: 1;
    border: 2px solid var(--gold);
    background: var(--maroon);
    color: var(--cream);
}

.owner-btn-submit:hover {
    background: #641D22;
}

.owner-btn-submit:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.owner-btn-back {
    border: 1px solid var(--maroon);
    background: white;
    color: var(--maroon);
}

.owner-btn-back:hover {
    background: var(--cream);
}

/* RESPONSIVE */
@media (max-width: 650px) {
    .owner-form-section {
        padding: 22px 12px 35px;
    }

    .owner-form-header {
        padding: 25px 20px;
    }

    .owner-form-header h1 {
        font-size: 25px;
    }

    .owner-form-header p {
        font-size: 15px;
    }

    .owner-form-body {
        padding: 19px 14px 25px;
    }

    .owner-panel-content {
        padding: 18px 14px;
    }

    .owner-form-grid,
    .owner-addon-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .owner-panel-heading h3 {
        font-size: 17px;
    }

    .owner-form-container .form-group > label {
        font-size: 15px;
    }

    .owner-price-box {
        padding: 16px 13px;
    }

    .owner-price-row {
        font-size: 14px;
    }

    .owner-price-row strong {
        font-size: 14px;
    }

    .owner-price-row.total span,
    .owner-price-row.total strong {
        font-size: 17px;
    }

    .owner-form-actions {
        flex-direction: column;
    }

    .owner-btn-submit,
    .owner-btn-back {
        width: 100%;
    }
}
</style>
@endpush

@section('content')

<section class="owner-form-section">
    <div class="owner-form-container">

        {{-- HEADER --}}
        <div class="owner-form-header">
            <h1>Formulir Pemesanan Acara</h1>
            <p>
                Formulir pencatatan pesanan pelanggan oleh Owner.
                Lengkapi data pelanggan, detail acara, dan pembayaran DP.
            </p>
        </div>

        <div class="owner-form-body">

            @if ($errors->any())
                <div class="owner-form-alert">
                    <strong>Pesanan belum berhasil disimpan.</strong>
                    <ul style="margin: 8px 0 0; padding-left: 22px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                id="ownerOrderForm"
                action="{{ route('owner.pesanan.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                {{-- BAGIAN 1 --}}
                <div class="owner-form-panel">
                    <div class="owner-panel-heading">
                        <span class="owner-panel-number">1</span>
                        <h3>Data Pelanggan</h3>
                    </div>

                    <div class="owner-panel-content">
                        <div class="owner-form-grid">

                            <div class="form-group">
                                <label for="contact_name">
                                    Nama Lengkap Pelanggan
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contact_name"
                                    name="contact_name"
                                    value="{{ old('contact_name') }}"
                                    placeholder="Masukkan nama pelanggan"
                                    maxlength="150"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="contact_phone">
                                    Nomor Telepon / WhatsApp
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contact_phone"
                                    name="contact_phone"
                                    value="{{ old('contact_phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="30"
                                    required
                                >
                            </div>

                        </div>
                    </div>
                </div>

                {{-- BAGIAN 2 --}}
                <div class="owner-form-panel">
                    <div class="owner-panel-heading">
                        <span class="owner-panel-number">2</span>
                        <h3>Detail Paket Pertunjukan</h3>
                    </div>

                    <div class="owner-panel-content">

                        <div class="form-group">
                            <label for="package_id">
                                Pilih Paket Pertunjukan
                                <span class="required-mark">*</span>
                            </label>

                            <select
                                name="package_id"
                                id="package_id"
                                required
                            >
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
                        </div>

                        <div class="form-group">
                            <label>Add-on Tambahan</label>

                            @if ($addons->count())
                                <div class="owner-addon-grid">
                                    @foreach ($addons as $addon)
                                        <label class="owner-addon-option">
                                            <input
                                                type="checkbox"
                                                name="addon_ids[]"
                                                value="{{ $addon->id }}"
                                                @checked(
                                                    in_array(
                                                        $addon->id,
                                                        old('addon_ids', [])
                                                    )
                                                )
                                            >

                                            <span>{{ $addon->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <p>Belum ada add-on yang tersedia.</p>
                            @endif
                        </div>

                        {{-- RINCIAN HARGA --}}
                        <div class="owner-price-box">

                            <div class="owner-price-title">
                                <span>▤</span>
                                <h4>Rincian Biaya Pesanan</h4>
                            </div>

                            <div class="owner-price-row">
                                <span>Harga Paket</span>
                                <strong id="packagePrice">Rp0</strong>
                            </div>

                            <div class="owner-price-row">
                                <span>Total Add-on</span>
                                <strong id="addonsTotal">Rp0</strong>
                            </div>

                            <div class="owner-price-row total">
                                <span>Total Biaya</span>
                                <strong id="totalAmount">Rp0</strong>
                            </div>

                            <div class="owner-price-row minimum">
                                <span>Minimal DP</span>
                                <strong id="minDpAmount">Rp0</strong>
                            </div>

                            <div class="owner-price-row">
                                <span>Sisa Setelah Minimal DP</span>
                                <strong id="remainingAmount">Rp0</strong>
                            </div>

                            <div class="owner-price-info" id="quoteInfo">
                                Pilih paket untuk melihat rincian biaya pesanan.
                            </div>

                            <div
                                class="owner-quote-message"
                                id="quoteMessage"
                            ></div>
                        </div>

                        {{-- TANGGAL DAN WAKTU --}}
                        <div class="owner-form-grid" style="margin-top: 25px;">

                            <div class="form-group">
                                <label for="event_date">
                                    Tanggal Acara
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="event_date"
                                    id="event_date"
                                    value="{{ old('event_date') }}"
                                    min="{{ now()->toDateString() }}"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="event_time">
                                    Waktu Acara
                                </label>

                                <input
                                    type="time"
                                    name="event_time"
                                    id="event_time"
                                    value="{{ old('event_time') }}"
                                >
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="event_location">
                                Lokasi Acara
                                <span class="required-mark">*</span>
                            </label>

                            <textarea
                                name="event_location"
                                id="event_location"
                                placeholder="Masukkan alamat lengkap lokasi acara"
                                maxlength="1000"
                                required
                            >{{ old('event_location') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan Tambahan</label>

                            <textarea
                                name="notes"
                                id="notes"
                                placeholder="Masukkan catatan khusus jika ada"
                                maxlength="2000"
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- BAGIAN 3 --}}
                <div class="owner-form-panel">
                    <div class="owner-panel-heading">
                        <span class="owner-panel-number">3</span>
                        <h3>Pembayaran Uang Muka (DP)</h3>
                    </div>

                    <div class="owner-panel-content">

                        <div class="form-group">
                            <label for="dp_amount">
                                Nominal Pembayaran DP
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="number"
                                name="dp_amount"
                                id="dp_amount"
                                value="{{ old('dp_amount') }}"
                                min="1"
                                step="0.01"
                                placeholder="Masukkan nominal DP"
                                required
                            >

                            <small class="owner-dp-hint" id="dpHint">
                                Minimal DP akan muncul setelah paket dipilih.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="payment_method">
                                Metode Pembayaran
                                <span class="required-mark">*</span>
                            </label>

                            <select
                                name="payment_method"
                                id="payment_method"
                                required
                            >
                                <option value="">-- Pilih Metode Pembayaran --</option>

                                <option
                                    value="tunai"
                                    @selected(old('payment_method') == 'tunai')
                                >
                                    Tunai
                                </option>

                                <option
                                    value="transfer"
                                    @selected(old('payment_method') == 'transfer')
                                >
                                    Transfer
                                </option>

                                <option
                                    value="ewallet"
                                    @selected(old('payment_method') == 'ewallet')
                                >
                                    E-Wallet
                                </option>
                            </select>
                        </div>

                        <div
                            class="owner-proof-section"
                            id="proof_section"
                        >
                            <label for="proof">Bukti Pembayaran</label>

                            <input
                                type="file"
                                name="proof"
                                id="proof"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                            >

                            <small>
                                Wajib diunggah untuk pembayaran non-tunai.
                                Format JPG, JPEG, PNG, WEBP, atau PDF.
                                Maksimal 5 MB.
                            </small>
                        </div>

                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="owner-form-actions">

                    <a
                        href="{{ route('owner.pesanan.index') }}"
                        class="owner-btn-back"
                    >
                        ← Kembali
                    </a>

                    <button
                        type="submit"
                        class="owner-btn-submit"
                        id="submitButton"
                    >
                        Simpan Pesanan
                    </button>

                </div>

            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const packageInput = document.getElementById('package_id');
    const eventDateInput = document.getElementById('event_date');

    const addonInputs = document.querySelectorAll(
        'input[name="addon_ids[]"]'
    );

    const dpInput = document.getElementById('dp_amount');

    const paymentMethod = document.getElementById('payment_method');
    const proofSection = document.getElementById('proof_section');
    const proofInput = document.getElementById('proof');

    const packagePrice = document.getElementById('packagePrice');
    const addonsTotal = document.getElementById('addonsTotal');
    const totalAmount = document.getElementById('totalAmount');
    const minDpAmount = document.getElementById('minDpAmount');
    const remainingAmount = document.getElementById('remainingAmount');

    const quoteInfo = document.getElementById('quoteInfo');
    const quoteMessage = document.getElementById('quoteMessage');
    const dpHint = document.getElementById('dpHint');

    const form = document.getElementById('ownerOrderForm');

    let currentQuote = null;
    let quoteRequestNumber = 0;

    function rupiah(value) {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    function selectedAddons() {
        return Array.from(addonInputs)
            .filter(input => input.checked)
            .map(input => input.value);
    }

    function showEmptyQuote(message) {
        currentQuote = null;

        packagePrice.textContent = 'Rp0';
        addonsTotal.textContent = 'Rp0';
        totalAmount.textContent = 'Rp0';
        minDpAmount.textContent = 'Rp0';
        remainingAmount.textContent = 'Rp0';

        quoteInfo.textContent = message;
        quoteMessage.textContent = '';

        dpHint.textContent =
            'Minimal DP akan muncul setelah paket dipilih.';
    }

    async function calculateQuote() {

        const packageId = packageInput.value;

        if (!packageId) {
            quoteRequestNumber++;
            showEmptyQuote(
                'Pilih paket untuk melihat rincian biaya pesanan.'
            );
            return;
        }

        const requestNumber = ++quoteRequestNumber;

        currentQuote = null;
        quoteInfo.textContent = 'Sedang menghitung biaya pesanan...';
        quoteMessage.textContent = '';
        quoteMessage.className = 'owner-quote-message';

        const formData = new FormData();

        formData.append('package_id', packageId);

        selectedAddons().forEach(id => {
            formData.append('addon_ids[]', id);
        });

        if (eventDateInput.value) {
            formData.append('event_date', eventDateInput.value);
        }

        try {

            const response = await fetch(
                @json(route('owner.pesanan.quote')),
                {
                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': document.querySelector(
                            'input[name="_token"]'
                        ).value,

                        'Accept': 'application/json'
                    },

                    body: formData
                }
            );

            const data = await response.json();

            if (requestNumber !== quoteRequestNumber) {
                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.message || 'Gagal menghitung biaya pesanan.'
                );
            }

            currentQuote = data;

            packagePrice.textContent = rupiah(data.package_price);
            addonsTotal.textContent = rupiah(data.addons_total);
            totalAmount.textContent = rupiah(data.total_amount);
            minDpAmount.textContent = rupiah(data.min_dp_amount);

            remainingAmount.textContent = rupiah(
                data.remaining_after_min_dp
            );

            dpInput.min = data.min_dp_amount;

            dpHint.textContent =
                'Minimal DP yang harus dibayarkan: ' +
                rupiah(data.min_dp_amount);

            if (
                !dpInput.value ||
                Number(dpInput.value) < Number(data.min_dp_amount)
            ) {
                dpInput.value = data.min_dp_amount;
            }

            if (data.quota) {

                if (data.quota.is_full) {

                    quoteInfo.textContent =
                        'Kuota tanggal ini sudah penuh. Silakan pilih tanggal lain.';

                    quoteMessage.textContent =
                        'Tanggal acara tidak tersedia.';

                    quoteMessage.className =
                        'owner-quote-message error';

                } else {

                    quoteInfo.textContent =
                        'Kuota tersedia: ' +
                        data.quota.available_slots +
                        ' dari ' +
                        data.quota.max_slots +
                        ' slot.';

                    quoteMessage.textContent =
                        'Perhitungan biaya berhasil.';

                    quoteMessage.className =
                        'owner-quote-message success';
                }

            } else {

                quoteInfo.textContent =
                    'Pilih tanggal acara untuk memeriksa ketersediaan kuota.';

                quoteMessage.textContent =
                    'Perhitungan biaya berhasil.';

                quoteMessage.className =
                    'owner-quote-message success';
            }

        } catch (error) {

            if (requestNumber !== quoteRequestNumber) {
                return;
            }

            showEmptyQuote(error.message);

            quoteMessage.textContent = error.message;
            quoteMessage.className = 'owner-quote-message error';
        }
    }

    function toggleProof() {

        const isCash = paymentMethod.value === 'tunai';

        proofSection.style.display = isCash ? 'none' : 'block';
        proofInput.required = !isCash;
    }

    packageInput.addEventListener('change', function () {
        dpInput.value = '';
        calculateQuote();
    });

    addonInputs.forEach(input => {
        input.addEventListener('change', function () {
            dpInput.value = '';
            calculateQuote();
        });
    });

    eventDateInput.addEventListener('change', calculateQuote);

    paymentMethod.addEventListener('change', toggleProof);

    form.addEventListener('submit', function (event) {

        if (!currentQuote) {
            event.preventDefault();

            alert(
                'Pilih paket dan tunggu perhitungan biaya selesai.'
            );

            packageInput.focus();
            return;
        }

        const dp = Number(dpInput.value);
        const minimum = Number(currentQuote.min_dp_amount);
        const total = Number(currentQuote.total_amount);

        if (dp < minimum) {
            event.preventDefault();

            alert(
                'Nominal DP minimal ' + rupiah(minimum) + '.'
            );

            dpInput.focus();
            return;
        }

        if (dp > total) {
            event.preventDefault();

            alert(
                'Nominal DP tidak boleh melebihi total biaya.'
            );

            dpInput.focus();
            return;
        }

        if (
            currentQuote.quota &&
            currentQuote.quota.is_full
        ) {
            event.preventDefault();

            alert(
                'Kuota tanggal acara sudah penuh. Silakan pilih tanggal lain.'
            );

            eventDateInput.focus();
            return;
        }
    });

    toggleProof();

    // Menghitung ulang jika halaman dibuka kembali dengan old input.
    if (packageInput.value) {
        calculateQuote();
    } else {
        showEmptyQuote(
            'Pilih paket untuk melihat rincian biaya pesanan.'
        );
    }

});
</script>
@endpush
