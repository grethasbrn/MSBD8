@extends('layouts.app')

@section('title', 'Detail Rental ' . $order->code)

@push('styles')
<style>
    :root {
        --rental-maroon: #4a1215;
        --rental-dark: #2c0a0c;
        --rental-cream: #fcf9f2;
        --rental-bg: #f4ebd0;
        --rental-gold: #d4af37;
        --rental-text: #2b2b2b;
        --rental-muted: #6b635b;
        --rental-line: #e7dcc4;
        --rental-green: #166534;
    }

    .rental-detail {
        min-height: 100vh;
        padding: 112px 20px 60px;
        background: var(--rental-bg);
        color: var(--rental-text);
        font-family: "Times New Roman", serif;
    }

    .rental-container {
        max-width: 1050px;
        margin: 0 auto;
    }

    .rental-back {
        display: inline-block;
        margin-bottom: 20px;
        color: var(--rental-maroon);
        text-decoration: none;
        font-weight: bold;
    }

    .rental-back:hover {
        text-decoration: underline;
    }

    .rental-hero {
        padding: 30px;
        border-radius: 16px;
        background: var(--rental-maroon);
        color: var(--rental-cream);
        border: 1px solid var(--rental-gold);
        margin-bottom: 22px;
    }

    .rental-eyebrow {
        color: var(--rental-gold);
        font-size: .78rem;
        font-weight: bold;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .rental-hero h1 {
        margin: 10px 0;
        font-size: clamp(1.7rem, 4vw, 2.5rem);
    }

    .rental-code {
        display: inline-block;
        margin-top: 8px;
        padding: 8px 14px;
        border: 1px solid var(--rental-gold);
        border-radius: 7px;
        color: var(--rental-gold);
        font-weight: bold;
        letter-spacing: 1px;
        overflow-wrap: anywhere;
    }

    .rental-card {
        background: var(--rental-cream);
        border: 1px solid var(--rental-line);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(44, 10, 12, .05);
    }

    .rental-card h2 {
        margin: 0 0 18px;
        color: var(--rental-maroon);
        font-size: 1.35rem;
    }

    .rental-status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 30px;
        font-family: Arial, sans-serif;
        font-size: .78rem;
        font-weight: bold;
    }

    .b-pending_verification { background: #fff0bd; color: #805500; }
    .b-approved { background: #dcfce7; color: #166534; }
    .b-cancelled { background: #fee2e2; color: #991b1b; }
    .b-completed { background: #dbeafe; color: #1d4ed8; }

    .rental-alert {
        padding: 14px 17px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-family: Arial, sans-serif;
        font-size: .9rem;
    }

    .rental-success {
        background: #e5f5e8;
        border: 1px solid #a7d8ae;
        color: #166534;
    }

    .rental-error {
        background: #fff0ee;
        border: 1px solid #efb8b2;
        color: #991b1b;
    }

    .rental-table-wrap {
        overflow-x: auto;
    }

    .rental-table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        font-size: .88rem;
    }

    .rental-table th {
        background: #f0e5ce;
        color: var(--rental-maroon);
        font-weight: bold;
        text-align: left;
    }

    .rental-table th,
    .rental-table td {
        padding: 12px 13px;
        border-bottom: 1px solid var(--rental-line);
        vertical-align: top;
    }

    .rental-table td {
        line-height: 1.6;
    }

    .rental-table .text-right {
        text-align: right;
    }

    .rental-total {
        color: var(--rental-maroon);
        font-weight: bold;
        font-size: 1rem;
    }

    .rental-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .rental-field label {
        display: block;
        margin-bottom: 7px;
        color: var(--rental-maroon);
        font-weight: bold;
    }

    .rental-field input,
    .rental-field select,
    .rental-field textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d8cbb3;
        border-radius: 8px;
        background: #fff;
        color: var(--rental-text);
        font-family: Arial, sans-serif;
        font-size: .9rem;
    }

    .rental-field input:focus,
    .rental-field select:focus,
    .rental-field textarea:focus {
        outline: 2px solid var(--rental-gold);
        border-color: var(--rental-gold);
    }

    .rental-btn {
        display: inline-block;
        padding: 11px 19px;
        border: 0;
        border-radius: 8px;
        background: var(--rental-maroon);
        color: white;
        font-family: Arial, sans-serif;
        font-size: .9rem;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .rental-btn:hover {
        background: var(--rental-dark);
        color: var(--rental-gold);
    }

    .rental-btn-danger {
        background: #991b1b;
    }

    .rental-btn-danger:hover {
        background: #7f1d1d;
        color: white;
    }

    .rental-hint {
        color: var(--rental-muted);
        font-family: Arial, sans-serif;
        font-size: .8rem;
        line-height: 1.6;
    }

    .rental-empty {
        color: var(--rental-muted);
        text-align: center;
        padding: 20px;
    }

    .rental-section-label {
        color: var(--rental-gold);
        font-size: .75rem;
        letter-spacing: 2px;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    @media(max-width: 650px) {
        .rental-detail {
            padding: 100px 13px 40px;
        }

        .rental-card,
        .rental-hero {
            padding: 19px;
        }

        .rental-form-grid {
            grid-template-columns: 1fr;
        }

        .rental-table {
            min-width: 620px;
        }
    }
</style>
@endpush

@section('content')

<header class="navbar">
    <div class="nav-container">
        <a href="{{ route('beranda') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar Tri Arga" class="logo-img">
            <span>SANGGAR <strong>TRIARGA</strong></span>
        </a>

        <nav class="nav-menu" id="navMenu">
            <a href="{{ route('beranda') }}#beranda" class="nav-link">Beranda</a>
            <a href="{{ route('beranda') }}#paket" class="nav-link">Paket</a>
            <a href="{{ route('beranda') }}#barang" class="nav-link">Kostum dan Alat</a>
            <a href="{{ route('beranda') }}#kalender" class="nav-link">Kalender</a>
            <a href="{{ route('beranda') }}#galeri" class="nav-link">Galeri</a>
            <a href="{{ route('rental.katalog') }}" class="nav-link active">Rental</a>
        </nav>

        <div class="nav-actions">
            @auth
                <span>{{ auth()->user()->name }}</span>

                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('pesanan.index') }}" class="btn-small btn-yellow">Pesanan Saya</a>
                @else
                    <a href="{{ route('dashboard.' . auth()->user()->role) }}" class="btn-small btn-yellow">Dashboard</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-small btn-yellow">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-small btn-yellow">Masuk</a>
                <a href="{{ route('register') }}" class="btn-small btn-yellow">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="rental-detail">
    <div class="rental-container">

        <a href="{{ route('rental.katalog') }}" class="rental-back">
            &larr; Kembali ke Katalog Rental
        </a>

        <section class="rental-hero">
            <div class="rental-eyebrow">Sanggar Tri Arga · Rental Service</div>
            <h1>Detail Pesanan Rental</h1>
            <p style="margin:0; color:#f4ebd0;">
                Terima kasih telah mempercayakan kebutuhan kostum dan alat musik kepada kami.
            </p>
            <div class="rental-code">{{ $order->code }}</div>
            <div style="margin-top:15px;">
                <span class="rental-status b-{{ $order->status }}">
                    {{ \App\Support\Label::statusPesanan($order->status) }}
                </span>
            </div>
        </section>

        @if (session('status'))
            <div class="rental-alert rental-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rental-alert rental-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin:8px 0 0; padding-left:20px;">
                    @foreach ($errors->all() as $galat)
                        <li>{{ $galat }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan tagihan --}}
        <section class="rental-card">
            <div class="rental-section-label">Payment Summary</div>
            <h2>Ringkasan Pembayaran</h2>

            <div class="rental-table-wrap">
                <table class="rental-table">
                    <tbody>
                        <tr>
                            <th>Total tagihan rental</th>
                            <td class="text-right rental-total">
                                Rp {{ number_format((float) $order->rentals_total, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Sudah dibayar (terverifikasi)</th>
                            <td class="text-right">
                                Rp {{ number_format($dibayar, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Sisa tagihan</th>
                            <td class="text-right">
                                <strong>Rp {{ number_format($sisa, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                        @if ($order->status === 'pending_verification')
                            <tr>
                                <th>DP minimal rental</th>
                                <td class="text-right">
                                    Rp {{ number_format($minDp, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                        @if ($order->lunas_at)
                            <tr>
                                <th>Lunas pada</th>
                                <td class="text-right">
                                    {{ \App\Support\Label::tanggal($order->lunas_at) }}
                                </td>
                            </tr>
                        @endif
                        @if ($order->status === 'cancelled' && $order->compensation_amount > 0)
                            <tr>
                                <th>Kompensasi (DP non-refundable)</th>
                                <td class="text-right">
                                    Rp {{ number_format((float) $order->compensation_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Rincian barang --}}
        <section class="rental-card">
            <div class="rental-section-label">Rental Details</div>
            <h2>Barang Sewa dan Pengembalian</h2>

            <form method="POST" action="{{ route('rental.pengembalian', ['code' => $order->code]) }}">
                @csrf

                <div class="rental-table-wrap">
                    <table class="rental-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Periode Sewa</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Pengembalian</th>
                                @if ($bolehRekamKembali && $order->status === 'approved')
                                    <th>Catat Pengembalian</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->rentals as $r)
                                @php
                                    $sisaKembali = max(
                                        (int) $r->quantity - (int) $r->returns->sum('quantity'),
                                        0
                                    );
                                @endphp
                                <tr>
                                    <td><strong>{{ $r->item_name_snapshot }}</strong></td>
                                    <td>
                                        {{ \App\Support\Label::tanggal($r->start_date) }}
                                        <br>s/d
                                        {{ \App\Support\Label::tanggal($r->end_date) }}
                                    </td>
                                    <td>
                                        Rp {{ number_format((float) $r->price_at_order, 0, ',', '.') }}
                                        <br>× {{ $r->quantity }} unit
                                    </td>
                                    <td>
                                        Rp {{ number_format((float) $r->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @forelse ($r->returns as $kembali)
                                            {{ $kembali->quantity }} unit — {{ $kembali->condition }}<br>
                                        @empty
                                            —
                                        @endforelse

                                        @if ($sisaKembali > 0)
                                            <em style="color:#9a6700;">Sisa {{ $sisaKembali }} unit</em>
                                        @endif
                                    </td>

                                    @if ($bolehRekamKembali && $order->status === 'approved')
                                        <td>
                                            @if ($sisaKembali > 0)
                                                <div class="rental-field" style="min-width:150px;">
                                                    <input
                                                        type="number"
                                                        name="returns[{{ $loop->index }}][quantity]"
                                                        min="1"
                                                        max="{{ $sisaKembali }}"
                                                        placeholder="Jumlah"
                                                    >
                                                    <input
                                                        type="hidden"
                                                        name="returns[{{ $loop->index }}][order_rental_id]"
                                                        value="{{ $r->id }}"
                                                    >
                                                    <select
                                                        name="returns[{{ $loop->index }}][condition]"
                                                        style="margin-top:7px;"
                                                    >
                                                        <option value="">Pilih kondisi</option>
                                                        <option value="baik">Baik</option>
                                                        <option value="rusak">Rusak</option>
                                                        <option value="hilang">Hilang</option>
                                                    </select>
                                                    <input
                                                        type="text"
                                                        name="returns[{{ $loop->index }}][notes]"
                                                        maxlength="1000"
                                                        placeholder="Catatan"
                                                        style="margin-top:7px;"
                                                    >
                                                </div>
                                            @else
                                                <span style="color:var(--rental-green);">Sudah dikembalikan</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($bolehRekamKembali && $order->status === 'approved')
                    <div style="margin-top:18px;">
                        <button type="submit" class="rental-btn">Catat Pengembalian</button>
                        <p class="rental-hint">
                            Kondisi rusak atau hilang akan diproses sesuai aturan stok inventaris.
                        </p>
                    </div>
                @endif
            </form>
        </section>

        {{-- Riwayat pembayaran --}}
        <section class="rental-card">
            <div class="rental-section-label">Payment History</div>
            <h2>Riwayat Pembayaran</h2>

            <div class="rental-table-wrap">
                <table class="rental-table">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Alasan Penolakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($order->payments as $p)
                            <tr>
                                <td>
                                    {{ $p->type === 'rental_dp' ? 'DP Rental' : 'Pelunasan Rental' }}
                                </td>
                                <td>{{ \App\Support\Label::metode($p->method) }}</td>
                                <td>Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</td>
                                <td>{{ \App\Support\Label::statusBayar($p->status) }}</td>
                                <td>{{ $p->reject_reason ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="rental-empty">Belum ada pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Informasi pembayaran yang masih menunggu verifikasi --}}
        @if ($order->payments->contains(fn ($payment) =>
            in_array($payment->type, ['rental_dp', 'rental_pelunasan'], true)
            && $payment->status === 'pending'
        ))
            <section class="rental-card">
                <div class="rental-section-label">Payment Verification</div>
                <h2>Pembayaran Sedang Diverifikasi</h2>
                <p class="rental-hint">
                    Bukti pembayaran sudah diterima dan sedang diperiksa oleh Owner.
                    Kamu dapat melihat perkembangan statusnya pada riwayat pembayaran.
                </p>
            </section>
        @endif

        {{-- Form pembayaran DP atau pelunasan --}}
        @if ($bisaDp || $bisaLunas)
            <section class="rental-card">
                <div class="rental-section-label">Payment Submission</div>

                @if ($bisaDp)
                    <h2>Pembayaran DP Rental</h2>
                    <p class="rental-hint">
                        Pesanan sedang menunggu verifikasi. Silakan unggah bukti pembayaran
                        DP minimal Rp {{ number_format($minDp, 0, ',', '.') }}.
                    </p>
                @else
                    <h2>Pelunasan Rental</h2>
                    <p class="rental-hint">
                        Pesanan telah disetujui. Silakan lunasi sisa tagihan sebesar
                        <strong>Rp {{ number_format($sisa, 0, ',', '.') }}</strong>.
                        Nominal pelunasan harus sesuai dengan sisa tagihan.
                    </p>
                @endif

                <form method="POST" action="{{ route('rental.pembayaran', ['code' => $order->code]) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="{{ $bisaDp ? 'rental_dp' : 'rental_pelunasan' }}">

                    {{-- Tujuan pembayaran: GANTI dengan data asli --}}
                    <div class="rental-alert rental-success">
                        <div id="infoBank">
                            Transfer ke <strong>BCA 1234567890</strong><br>a.n. Sanggar Seni
                        </div>
                        <div id="infoWallet" hidden>
                            Kirim ke DANA <strong>ISI_NOMOR_DI_SINI</strong><br>a.n. ISI_NAMA
                        </div>
                    </div>

                    <div class="rental-form-grid">
                        <div class="rental-field">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="transfer">Transfer Bank</option>
                                <option value="ewallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="rental-field">
                            <label for="amount">Nominal Pembayaran</label>
                            @if ($bisaDp)
                                <input type="number" id="amount" name="amount"
                                    min="{{ (int) ceil($minDp) }}"
                                    max="{{ (int) floor((float) $order->rentals_total) }}"
                                    step="500" placeholder="Kosongkan untuk nominal DP otomatis">
                                <p class="rental-hint">Minimal Rp {{ number_format($minDp, 0, ',', '.') }}.</p>
                            @else
                                <input type="number" id="amount" name="amount"
                                    value="{{ (int) round($sisa) }}"
                                    min="{{ (int) round($sisa) }}"
                                    max="{{ (int) round($sisa) }}"
                                    readonly>
                            @endif
                        </div>

                        <div class="rental-field">
                            <label for="proof">Bukti Pembayaran</label>
                            <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.webp,.heic,.heif,.pdf" required>
                            <p class="rental-hint">JPG, PNG, WEBP, HEIC, atau PDF. Maksimal 10 MB.</p>
                        </div>
                    </div>

                    <div style="margin-top:20px;">
                        <button type="submit" class="rental-btn">
                            {{ $bisaDp ? 'Kirim Bukti DP' : 'Kirim Bukti Pelunasan' }}
                        </button>
                    </div>
                </form>
            </section>

            <script>
                (() => {
                    const metode = document.getElementById('payment_method');
                    const aturTujuan = () => {
                        const wallet = metode.value === 'ewallet';
                        document.getElementById('infoBank').hidden = wallet;
                        document.getElementById('infoWallet').hidden = !wallet;
                    };
                    metode.addEventListener('change', aturTujuan);
                    aturTujuan();
                })();
            </script>
        @endif

        {{-- Pembatalan --}}
        @if ($bisaBatalkan)
            <section class="rental-card">
                <div class="rental-section-label">Order Cancellation</div>
                <h2>Batalkan Pesanan</h2>
                <p class="rental-hint">
                    Kuota rental akan dilepas setelah pembatalan diproses.
                    DP yang sudah diverifikasi dapat menjadi kompensasi dan tidak dapat dikembalikan.
                </p>

                <form
                    method="POST"
                    action="{{ route('rental.batalkan', ['code' => $order->code]) }}"
                >
                    @csrf

                    <div class="rental-field">
                        <label for="reason">Alasan Pembatalan</label>
                        <textarea
                            id="reason"
                            name="reason"
                            rows="3"
                            required
                            minlength="5"
                            maxlength="500"
                            placeholder="Tuliskan alasan pembatalan pesanan..."
                        ></textarea>
                    </div>

                    <div style="margin-top:16px;">
                        <button type="submit" class="rental-btn rental-btn-danger">
                            Batalkan Pesanan
                        </button>
                    </div>
                </form>
            </section>
        @endif

        <div style="text-align:center; margin-top:30px;">
            <a href="{{ route('rental.katalog') }}" class="rental-back">
                Kembali ke Katalog Rental
            </a>
        </div>

    </div>
</main>

@endsection
