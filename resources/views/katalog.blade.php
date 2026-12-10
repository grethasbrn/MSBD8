
@extends('layouts.app')

@section('title', 'Rental Barang - Sanggar Tri Arga')

@push('styles')
<style>
    .rental-page {
        min-height: 100vh;
        padding: 125px 0 70px;
        background: var(--cream-dark);
    }

    .rental-container {
        width: min(1120px, 90%);
        margin: auto;
    }

    /* ==============================
       NAVBAR - SAMA DENGAN BERANDA
    ============================== */

    .navbar {
        position: relative;
        background: linear-gradient(
            90deg,
            #2A080B 0%,
            #6B1D22 35%,
            #9A3A2A 65%,
            #4A1216 100%
        ) !important;
        overflow: visible !important;
        z-index: 100;
    }

    .navbar .nav-container {
        max-width: 1600px;
        min-height: 88px;
        gap: 24px;
    }

    .navbar .logo-img {
        width: 54px;
        height: 54px;
    }

    .navbar .logo span {
        font-size: 22px;
    }

    .navbar .nav-link {
        font-size: 17px;
    }

    .navbar .nav-menu {
        gap: 28px;
    }

    .navbar .nav-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .navbar .nav-actions > span {
        font-size: 14px !important;
    }

    .navbar .btn-small {
        font-size: 15px;
        padding: 11px 20px;
    }

    /* Renda / motif pucuk rebung */
    .navbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        height: 14px;
        pointer-events: none;

        background:
            linear-gradient(
                135deg,
                #D4AF37 25%,
                transparent 25%
            ) 0 0 / 28px 28px,
            linear-gradient(
                225deg,
                #D4AF37 25%,
                transparent 25%
            ) 0 0 / 28px 28px;
    }

    /* ==============================
       HERO RENTAL
    ============================== */

    .rental-hero {
        background: var(--maroon);
        color: white;
        border: 2px solid var(--gold);
        border-radius: 18px;
        padding: 48px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }

    .rental-hero::after {
        content: "✦";
        position: absolute;
        right: 45px;
        top: 15px;
        font-size: 120px;
        color: rgba(245, 215, 127, .13);
    }

    .rental-hero .eyebrow {
        color: var(--gold-light);
    }

    .rental-hero h1 {
        font-size: clamp(34px, 5vw, 52px);
        line-height: 1.15;
        margin: 12px 0;
        max-width: 650px;
        color: var(--cream);
    }

    .rental-hero p {
        color: #f3e9d2;
        max-width: 620px;
        font-size: 16px;
    }

    .rental-section {
        margin-top: 30px;
    }

    .rental-heading {
        margin-bottom: 18px;
    }

    .rental-heading h2 {
        color: var(--maroon);
        font-size: 30px;
        line-height: 1.2;
        margin-top: 5px;
    }

    .rental-heading p {
        color: var(--muted);
        margin-top: 7px;
    }

    .rental-panel {
        background: var(--cream);
        border: 1px solid rgba(74, 18, 21, .15);
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(74, 18, 21, .07);
    }

    .rental-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
        gap: 18px;
    }

    .rental-field label {
        display: block;
        color: var(--maroon);
        font-weight: 700;
        margin-bottom: 7px;
        font-size: 14px;
    }

    .rental-field input,
    .rental-field select,
    .rental-field textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #d8c9ae;
        border-radius: 8px;
        background: white;
        color: var(--text);
        font: inherit;
        outline: none;
    }

    .rental-field input:focus,
    .rental-field select:focus,
    .rental-field textarea:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, .15);
    }

    /* ==============================
       KARTU BARANG RENTAL
    ============================== */

    .rental-item-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
        gap: 18px;
    }

    .rental-item {
        background: var(--cream);
        border: 1px solid #dfd2bc;
        border-radius: 13px;
        overflow: hidden;
        transition: .2s ease;
    }

    .rental-item:has(input[type="checkbox"]:checked) {
        border: 2px solid var(--gold);
        box-shadow: 0 5px 16px rgba(74, 18, 21, .1);
    }

    .rental-item-unavailable {
        filter: grayscale(1);
        opacity: .58;
        background: #e8e8e8;
        cursor: not-allowed;
    }

    .rental-item-unavailable .rental-item-name,
    .rental-item-unavailable .rental-price,
    .rental-item-unavailable .rental-description {
        color: #777;
    }

    .rental-item-unavailable input[type="checkbox"] {
        cursor: not-allowed;
    }

    .rental-item-unavailable .rental-item-image img {
        filter: grayscale(1);
    }

    .rental-item-unavailable .rental-item-name {
        cursor: not-allowed;
    }

    .rental-item-image {
        height: 175px;
        background: #e9dfca;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .rental-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .rental-image-placeholder {
        color: var(--maroon);
        font-size: 42px;
        opacity: .55;
    }

    .rental-item-content {
        padding: 15px;
    }

    .rental-item-top {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .rental-item-top input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--maroon);
        margin-top: 4px;
        flex-shrink: 0;
    }

    .rental-item-name {
        color: var(--maroon);
        font-weight: 700;
        font-size: 17px;
        line-height: 1.3;
    }

    .rental-category {
        display: inline-block;
        margin-top: 6px;
        color: #785d32;
        background: #f4e6bd;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    .rental-price {
        color: var(--maroon);
        font-weight: 700;
        font-size: 16px;
        margin-top: 12px;
    }

    .rental-description {
        font-size: 13px;
        color: var(--muted);
        margin-top: 5px;
        min-height: 38px;
    }

    .rental-availability {
        font-size: 12px;
        color: #286b43;
        margin-top: 8px;
        font-weight: 700;
    }

    .rental-unavailable {
        color: #a52a2a;
    }

    .rental-quantity {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
        font-size: 13px;
        color: var(--maroon);
        font-weight: 700;
    }

    .rental-quantity input {
        width: 80px;
        padding: 7px;
        border: 1px solid #d8c9ae;
        border-radius: 7px;
    }

    /* ==============================
       ALERT DAN RINGKASAN
    ============================== */

    .rental-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
    }

    .rental-success {
        background: #e6f2e5;
        border: 1px solid #b8d8b4;
        color: #286b43;
    }

    .rental-error {
        background: #fbe9e7;
        border: 1px solid #e9b8b2;
        color: #9b2929;
    }

    .rental-summary {
        background: #f5edda;
        border: 1px solid #ddc994;
        border-radius: 12px;
        padding: 20px;
        margin-top: 22px;
    }

    .rental-summary h3 {
        color: var(--maroon);
        margin-bottom: 12px;
        font-size: 20px;
    }

    .rental-table-wrap {
        overflow-x: auto;
    }

    .rental-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .rental-table th,
    .rental-table td {
        padding: 11px 10px;
        text-align: left;
        border-bottom: 1px solid #dfd2bc;
    }

    .rental-table th {
        background: var(--maroon);
        color: white;
    }

    .rental-total {
        color: var(--maroon);
        margin-top: 14px;
        font-size: 16px;
    }

    .rental-total strong {
        font-size: 21px;
    }

    /* ==============================
       TOMBOL PESAN
    ============================== */

    .rental-submit {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        border: 1px solid var(--gold);
        border-radius: 30px;
        padding: 14px 24px;
        background: var(--maroon);
        color: white;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .rental-submit:hover {
        background: var(--maroon-dark);
        transform: translateY(-2px);
    }

    .rental-submit:disabled {
        opacity: .55;
        cursor: not-allowed;
        transform: none;
    }

    .rental-calendar-note {
        color: var(--muted);
        font-size: 13px;
        margin-top: 10px;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 1300px) {
        .navbar .nav-container {
            flex-wrap: wrap;
            justify-content: center;
            padding-block: 12px;
        }

        .navbar .nav-link {
            font-size: 18px;
        }

        .navbar .nav-menu {
            gap: 22px;
        }
    }

    @media (max-width: 700px) {
        .rental-page {
            padding-top: 105px;
        }

        .rental-hero {
            padding: 30px 24px;
        }

        .rental-panel {
            padding: 17px;
        }

        .rental-grid,
        .rental-item-grid {
            grid-template-columns: 1fr;
        }

        .navbar {
            position: relative;
        }
    }
</style>
@endpush

@section('content')

<header class="navbar">
    <div class="nav-container">

        <a href="{{ route('beranda') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Sanggar Tri Arga"
                 class="logo-img">

            <span>SANGGAR <strong>TRIARGA</strong></span>
        </a>

        <nav class="nav-menu">
            <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
            <a href="{{ route('beranda') }}#paket" class="nav-link">Paket</a>
            <a href="{{ route('beranda') }}#barang" class="nav-link">Kostum dan Alat</a>
            <a href="{{ route('rental.katalog') }}" class="nav-link active">Rental</a>
            <a href="{{ route('beranda') }}#kalender" class="nav-link">Kalender</a>
            <a href="{{ route('beranda') }}#galeri" class="nav-link">Galeri</a>
        </nav>

        <div class="nav-actions">
            @auth
                <span style="color:white;">
                    {{ auth()->user()->name }}
                </span>

                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('pesanan.index') }}"
                       class="btn-small btn-yellow">
                        Pesanan Saya
                    </a>
                @else
                    <a href="{{ route('dashboard.' . auth()->user()->role) }}"
                       class="btn-small btn-yellow">
                        Dashboard
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="btn-small btn-yellow"
                            style="border:0;cursor:pointer;">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-small btn-yellow">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="btn-small btn-yellow">
                    Daftar
                </a>
            @endauth
        </div>

    </div>
</header>

<main class="rental-page">
    <div class="rental-container">

        <section class="rental-hero">
            <span class="eyebrow">SANGGAR TRI ARGA</span>

            <h1>Rental Kostum dan Alat Musik</h1>

            <p>
                Lengkapi kebutuhan pertunjukan dan acara budaya dengan pilihan
                kostum serta alat musik dari Sanggar Tri Arga.
                Pilih barang, tentukan tanggal, dan ajukan penyewaanmu.
            </p>
        </section>

        @if (session('status'))
            <div class="rental-alert rental-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rental-alert rental-error">
                <strong>Periksa kembali data pesananmu:</strong>

                <ul style="padding-left:20px; margin-top:6px;">
                    @foreach ($errors->all() as $galat)
                        <li>{{ $galat }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('rental.store') }}"
              id="formRental"
              enctype="multipart/form-data">

            @csrf

            {{-- 01 PERIODE PENYEWAAN --}}
            <section class="rental-section">

                <div class="rental-heading">
                    <span class="section-label">01 — PERIODE PENYEWAAN</span>
                    <h2>Tentukan Tanggal Rental</h2>
                    <p>
                        Harga dihitung per unit per hari, termasuk tanggal mulai dan selesai.
                    </p>
                </div>

                <div class="rental-panel">
                    <div class="rental-grid">

                        <div class="rental-field">
                            <label for="start_date">Tanggal mulai sewa</label>

                            <input type="date"
                                   id="start_date"
                                   name="start_date"
                                   value="{{ old('start_date', $mulai) }}"
                                   min="{{ \Carbon\Carbon::now('Asia/Jakarta')->toDateString() }}"
                                   required>
                        </div>

                        <div class="rental-field">
                            <label for="end_date">Tanggal selesai sewa</label>

                            <input type="date"
                                   id="end_date"
                                   name="end_date"
                                   value="{{ old('end_date', $selesai) }}"
                                   min="{{ $mulai }}"
                                   required>
                        </div>

                    </div>
                </div>
            </section>

            {{-- 02 PILIHAN BARANG --}}
            <section class="rental-section">

                <div class="rental-heading">
                    <span class="section-label">02 — PILIHAN BARANG</span>
                    <h2>Katalog Rental</h2>
                    <p>
                        Pilih barang yang ingin disewa. Kamu bisa memilih lebih dari satu barang.
                    </p>
                </div>

                <div class="rental-item-grid">

                    @forelse ($barang as $b)

                        <article class="rental-item {{ (int) $b['tersedia'] <= 0 ? 'rental-item-unavailable' : '' }}">

                            <div class="rental-item-image">

                                @if (!empty($b['image_url']))

                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($b['image_url'], ['http://', 'https://']) ? $b['image_url'] : asset($b['image_url']) }}"
                                        alt="{{ $b['name'] }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                    <span class="rental-image-placeholder"
                                          style="display:none;">
                                        ✦
                                    </span>

                                @else

                                    <span class="rental-image-placeholder">✦</span>

                                @endif

                            </div>

                            <div class="rental-item-content">

                                <div class="rental-item-top">

                                    <input type="checkbox"
                                           name="items[{{ $loop->index }}][pilih]"
                                           value="1"
                                           data-id="{{ $b['id'] }}"
                                           id="b{{ $b['id'] }}"
                                           @checked((int) $b['tersedia'] > 0 && old('items.' . $loop->index . '.pilih'))
                                           @disabled((int) $b['tersedia'] <= 0)>

                                    <div>

                                        <label for="b{{ $b['id'] }}"
                                               class="rental-item-name">
                                            {{ $b['name'] }}
                                        </label>

                                        <span class="rental-category">
                                            {{ ucfirst(str_replace('_', ' ', $b['category'] ?? 'Barang')) }}
                                        </span>

                                    </div>
                                </div>

                                <p class="rental-price">
                                    Rp {{ number_format((float) $b['rental_price'], 0, ',', '.') }}/hari
                                </p>

                                @if (!empty($b['description']))
                                    <p class="rental-description">
                                        {{ $b['description'] }}
                                    </p>
                                @else
                                    <p class="rental-description">
                                        Perlengkapan Sanggar Tri Arga.
                                    </p>
                                @endif

                                @if ((int) $b['tersedia'] > 0)

                                    <p class="rental-availability">
                                        Tersedia {{ (int) $b['tersedia'] }} unit untuk tanggal ini
                                    </p>

                                    <input type="hidden"
                                           name="items[{{ $loop->index }}][item_id]"
                                           value="{{ $b['id'] }}"
                                           data-qty="{{ $b['id'] }}"
                                           disabled>

                                    <div class="rental-quantity">

                                        <label for="qty{{ $b['id'] }}">Jumlah</label>

                                        <input class="qty"
                                               type="number"
                                               id="qty{{ $b['id'] }}"
                                               name="items[{{ $loop->index }}][quantity]"
                                               value="{{ old('items.' . $loop->index . '.quantity', 1) }}"
                                               min="1"
                                               max="{{ (int) $b['tersedia'] }}"
                                               data-qty="{{ $b['id'] }}"
                                               disabled>

                                    </div>

                                @else

                                    <p class="rental-availability rental-unavailable">
                                        Tidak tersedia untuk tanggal ini
                                    </p>

                                @endif

                            </div>
                        </article>

                    @empty

                        <div class="rental-panel">
                            Belum ada barang yang tersedia untuk disewakan.
                        </div>

                    @endforelse

                </div>
            </section>

            {{-- 03 DETAIL PESANAN --}}
            <section class="rental-section">

                <div class="rental-heading">
                    <span class="section-label">03 — DETAIL PESANAN</span>
                    <h2>Lengkapi Pesanan</h2>
                </div>

                <div class="rental-panel">

                    <div class="rental-field">
                        <label for="notes">Catatan tambahan (opsional)</label>

                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Contoh: barang akan diambil sendiri di sanggar">{{ old('notes') }}</textarea>
                    </div>

                    <div class="rental-grid" style="margin-top:18px;">

                        <div class="rental-field">
                            <label for="payment_method">
                                Metode pembayaran DP
                            </label>

                            <select id="payment_method"
                                    name="payment_method"
                                    required>

                                <option value="transfer"
                                    @selected(old('payment_method', 'transfer') === 'transfer')>
                                    Transfer Bank
                                </option>

                                <option value="qris"
                                    @selected(old('payment_method') === 'qris')>
                                    QRIS
                                </option>

                                <option value="ewallet"
                                    @selected(old('payment_method') === 'ewallet')>
                                    E-Wallet
                                </option>

                            </select>
                        </div>

                        <div class="rental-field">
                            <label for="dp_amount">
                                Nominal DP (kosongkan untuk DP minimal)
                            </label>

                            <input type="number"
                                   id="dp_amount"
                                   name="dp_amount"
                                   value="{{ old('dp_amount') }}"
                                   min="1"
                                   step="500"
                                   placeholder="Nominal DP">
                        </div>

                    </div>

                    <div class="rental-field" style="margin-top:18px;">

                        <label for="proof">
                            Bukti pembayaran DP (jpg/png/webp/pdf, maksimal 5 MB)
                        </label>

                        <input type="file"
                               id="proof"
                               name="proof"
                               accept=".jpg,.jpeg,.png,.webp,.heic,.heif,.pdf"
                               required>

                    </div>

                    {{-- RINGKASAN --}}
                    <div class="rental-summary" id="ringkasan">

                        <h3>Ringkasan Penyewaan</h3>

                        <div class="rental-table-wrap">

                            <table class="rental-table">

                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th>Jumlah dan Durasi</th>
                                        <th style="text-align:right;">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody id="rincian">
                                    <tr>
                                        <td colspan="3">
                                            Pilih tanggal dan barang untuk melihat rincian biaya.
                                        </td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>

                        <p class="rental-total">
                            Total:
                            <strong id="total">Rp 0</strong>
                        </p>

                        <p class="rental-total" style="font-size:14px;">
                            DP minimal:
                            <strong id="dpmin" style="font-size:17px;">
                                Rp 0
                            </strong>
                        </p>

                    </div>

                    <div style="margin-top:22px;">

                        <button type="submit"
                                class="rental-submit"
                                id="kirim">
                            Kirim Pesanan Rental + Bukti DP
                        </button>

                    </div>

                </div>
            </section>

        </form>

        {{-- 04 KALENDER KUOTA --}}
        <section class="rental-section">

            <div class="rental-heading">
                <span class="section-label">04 — INFORMASI KETERSEDIAAN</span>
                <h2>Kalender Kuota Rental</h2>
                <p>
                    Informasi penggunaan kuota rental untuk 14 hari ke depan.
                </p>
            </div>

            <div class="rental-panel">

                <div class="rental-table-wrap">

                    <table class="rental-table">

                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Unit terpakai</th>
                                <th>Kuota maksimal</th>
                                <th>Sisa kuota</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($kuota as $k)

                                <tr>

                                    <td>
                                        {{ \Carbon\Carbon::parse($k['quota_date'])->locale('id')->translatedFormat('d M Y') }}
                                    </td>

                                    <td>{{ $k['booked_units'] }}</td>

                                    <td>{{ $k['max_units'] }}</td>

                                    <td>
                                        @if ($k['is_full'])

                                            <span style="color:#a52a2a;font-weight:700;">
                                                Penuh
                                            </span>

                                        @else

                                            <span style="color:#286b43;font-weight:700;">
                                                {{ $k['available_units'] }} unit
                                            </span>

                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4">
                                        Data kalender kuota belum tersedia.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <p class="rental-calendar-note">
                    Ketersediaan akhir akan diperiksa kembali saat pesanan dikirim.
                </p>

            </div>
        </section>

    </div>
</main>

@endsection

@push('scripts')
<script>
    const csrf = '{{ csrf_token() }}';
    const form = document.getElementById('formRental');

    function itemTerpilih() {
        return [...form.querySelectorAll('input[type="checkbox"][data-id]')]
            .filter(c => c.checked)
            .map(c => {
                const qty = form.querySelector(
                    `input[type="number"][data-qty="${c.dataset.id}"]`
                );

                return {
                    item_id: Number(c.dataset.id),
                    quantity: Number(qty?.value || 1)
                };
            });
    }

    function aktifkanQty() {
        form.querySelectorAll('input[type="checkbox"][data-id]').forEach(c => {

            const id = c.dataset.id;

            const hidden = form.querySelector(
                `input[type="hidden"][data-qty="${id}"]`
            );

            const qty = form.querySelector(
                `input[type="number"][data-qty="${id}"]`
            );

            if (hidden) hidden.disabled = !c.checked;
            if (qty) qty.disabled = !c.checked;

        });
    }

    async function kutipan() {

        const items = itemTerpilih();

        const mulai = document.getElementById('start_date').value;
        const selesai = document.getElementById('end_date').value;

        const el = document.getElementById('rincian');

        if (!items.length || !mulai || !selesai) {

            el.innerHTML = `
                <tr>
                    <td colspan="3">
                        Pilih tanggal dan barang untuk melihat rincian biaya.
                    </td>
                </tr>
            `;

            document.getElementById('total').textContent = 'Rp 0';
            document.getElementById('dpmin').textContent = 'Rp 0';

            return;
        }

        if (selesai < mulai) {

            el.innerHTML = `
                <tr>
                    <td colspan="3" style="color:#a52a2a;">
                        Tanggal selesai tidak boleh sebelum tanggal mulai.
                    </td>
                </tr>
            `;

            return;
        }

        try {

            const res = await fetch('{{ route('rental.quote') }}', {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },

                body: JSON.stringify({
                    items,
                    start_date: mulai,
                    end_date: selesai
                })
            });

            const data = await res.json();

            if (!data.ok) {

                el.textContent = '';

                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 3;
                cell.style.color = '#a52a2a';

                cell.textContent =
                    data.message || 'Barang tidak tersedia untuk tanggal tersebut.';

                row.appendChild(cell);
                el.appendChild(row);

                document.getElementById('total').textContent = 'Rp 0';
                document.getElementById('dpmin').textContent = 'Rp 0';

                return;
            }

            const q = data.quote;

            el.textContent = '';

            q.items.filter(i => i.ok).forEach(i => {

                const row = document.createElement('tr');

                const name = document.createElement('td');
                const duration = document.createElement('td');
                const subtotal = document.createElement('td');

                name.textContent = i.name;

                duration.textContent =
                    `${i.quantity} unit × ${i.days} hari`;

                subtotal.textContent =
                    'Rp ' + Number(i.subtotal).toLocaleString('id-ID');

                subtotal.style.textAlign = 'right';

                row.append(name, duration, subtotal);

                el.appendChild(row);

            });

            document.getElementById('total').textContent =
                'Rp ' + Number(q.rentals_total).toLocaleString('id-ID');

            document.getElementById('dpmin').textContent =
                'Rp ' + Number(q.min_dp_amount).toLocaleString('id-ID');

            document.getElementById('dp_amount').min =
                q.min_dp_amount;

        } catch (error) {

            el.textContent = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 3;

            cell.textContent =
                'Gagal menghitung biaya. Silakan coba lagi.';

            row.appendChild(cell);
            el.appendChild(row);

        }
    }

    form.addEventListener('change', e => {

        if (e.target.matches('input[type="checkbox"][data-id]')) {
            aktifkanQty();
        }

        kutipan();

    });

    form.addEventListener('input', e => {

        if (e.target.matches('input[type="number"][data-qty]')) {
            kutipan();
        }

    });

    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    const rentalSelectionKey = 'rental_selection';

    function simpanPilihanRental() {

        const pilihan = itemTerpilih();

        sessionStorage.setItem(
            rentalSelectionKey,
            JSON.stringify(pilihan)
        );

    }

    function pulihkanPilihanRental() {

        const tersimpan = sessionStorage.getItem(rentalSelectionKey);

        if (!tersimpan) return;

        sessionStorage.removeItem(rentalSelectionKey);

        try {

            const pilihan = JSON.parse(tersimpan);

            pilihan.forEach(item => {

                const checkbox = form.querySelector(
                    `input[type="checkbox"][data-id="${item.item_id}"]`
                );

                const quantity = form.querySelector(
                    `input[type="number"][data-qty="${item.item_id}"]`
                );

                // Jangan pulihkan barang yang tidak tersedia
                // pada tanggal baru.
                if (!checkbox || checkbox.disabled || !quantity) return;

                checkbox.checked = true;

                const batasStok = Number(quantity.max);

                const jumlah = Math.max(
                    1,
                    Number(item.quantity) || 1
                );

                quantity.value = batasStok > 0
                    ? Math.min(jumlah, batasStok)
                    : jumlah;

            });

            aktifkanQty();
            kutipan();

        } catch (error) {

            console.warn(
                'Pilihan rental sebelumnya tidak dapat dipulihkan.'
            );

        }
    }

    function muatUlangKatalog() {

        const mulai = startDateInput.value;
        const selesai = endDateInput.value;

        if (!mulai || !selesai) return;

        if (selesai < mulai) {

            endDateInput.setCustomValidity(
                'Tanggal selesai tidak boleh sebelum tanggal mulai.'
            );

            endDateInput.reportValidity();

            return;
        }

        endDateInput.setCustomValidity('');

        simpanPilihanRental();

        const url = new URL(window.location.href);

        url.searchParams.set('start_date', mulai);
        url.searchParams.set('end_date', selesai);

        window.location.assign(url.toString());

    }

    startDateInput.addEventListener('change', () => {

        endDateInput.min = startDateInput.value;

        if (endDateInput.value < startDateInput.value) {
            endDateInput.value = startDateInput.value;
        }

        muatUlangKatalog();

    });

    endDateInput.addEventListener('change', muatUlangKatalog);

    pulihkanPilihanRental();

    form.addEventListener('submit', e => {

        const selected = itemTerpilih();

        if (!selected.length) {

            e.preventDefault();

            alert('Silakan pilih minimal satu barang untuk disewa.');

            return;
        }

        form.querySelectorAll('.rental-item').forEach(kartu => {

            const cek = kartu.querySelector('input[type="checkbox"]');

            if (cek && !cek.checked) {

                kartu.querySelectorAll('input:not([type="checkbox"])')
                    .forEach(input => {
                        input.removeAttribute('name');
                    });

            }

        });

        const button = document.getElementById('kirim');

        button.disabled = true;
        button.textContent = 'Mengirim pesanan...';

    });

    aktifkanQty();
</script>
@endpush
