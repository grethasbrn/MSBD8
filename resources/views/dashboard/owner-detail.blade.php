
@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code)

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

.wrap.owner-page {
    max-width: 1080px;
}
.wrap.owner-page > p:first-child {
    margin-bottom: 20px;
}
.wrap.owner-page > p:first-child a {
    display: inline-flex;
    padding: 10px 15px;
    border: 1px solid var(--owner-maroon);
    border-radius: 9px;
    color: var(--owner-maroon);
    background: white;
}
.wrap.owner-page h1 {
    margin: 8px 0 20px;
}
.wrap.owner-page .panel {
    padding: 23px;
}
.wrap.owner-page .panel h3 {
    font-size: 19px;
}
.wrap.owner-page .row h4 {
    color: var(--owner-maroon);
}
.wrap.owner-page .actions form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.wrap.owner-page .actions form input {
    width: auto;
    min-width: 170px;
}
.wrap.owner-page hr {
    border: 0;
    border-top: 1px solid #eee5dd;
    margin: 22px 0;
}
.wrap.owner-page .return-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.wrap.owner-page .return-row input {
    width: 100%;
}
.wrap.owner-page .flash {
    color: var(--owner-green);
    background: #edf8ef;
    border: 1px solid #d5ead9;
}
@media (max-width: 650px) {
    .wrap.owner-page {
        padding-left: 13px;
        padding-right: 13px;
    }
    .wrap.owner-page .panel {
        padding: 16px;
    }
    .wrap.owner-page .return-row {
        grid-template-columns: 1fr;
    }
}



.wrap.owner-page .addon-list {
    margin: 16px 0;
    padding: 16px;
    border: 1px solid #eadfc8;
    border-radius: 12px;
    background: #fcf9f2;
}

.wrap.owner-page .addon-list h4 {
    margin: 0 0 10px;
    color: #4a1215;
}

.wrap.owner-page .addon-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #eadfc8;
}

.wrap.owner-page .addon-item:last-child {
    border-bottom: 0;
}

.wrap.owner-page .addon-item strong {
    color: #4a1215;
    white-space: nowrap;
}

.wrap.owner-page > p:first-child a {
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

.wrap.owner-page > p:first-child a:hover {
    color: #fff;
    background: #4a1215;
}

@media (max-width: 600px) {
    .wrap.owner-page .addon-item {
        align-items: flex-start;
        flex-direction: column;
        gap: 4px;
    }
}

</style>

@endpush

@section('content')
<main class="wrap owner-page">

    <p>
        <a href="{{ route('owner.pesanan.index') }}">
            ← Daftar Pesanan
        </a>
    </p>

    <h1>Pesanan {{ $order->code }}</h1>

    @if(session('status') || session('success'))
        <p class="flash">
            {{ session('success') ?? session('status') }}
        </p>
    @endif

    @if($errors->any())
        <p class="flash">{{ $errors->first() }}</p>
    @endif

    {{-- DETAIL PESANAN --}}
    <section class="panel">
        <h3>Detail Pesanan</h3>

        <div class="row">
            Pelanggan: <b>{{ $order->customer->name }}</b>
        </div>

        @if($order->package)
            <div class="row">
                Paket: {{ $order->package->name }}
            </div>

            <div class="row">
                Tanggal:
                {{ $order->event_date
                    ? \Carbon\Carbon::parse($order->event_date)->format('d F Y')
                    : '-' }}
                ·
                {{ $order->event_time
                    ? substr((string) $order->event_time, 0, 5)
                    : 'Jam belum ditentukan' }}
            </div>

            <div class="row">
                Lokasi: {{ $order->event_location ?: '-' }}
            </div>
        @else
            <div class="row">
                Jenis pesanan: <b>Rental Mandiri</b>
            </div>
        @endif

        @if($order->addons->isNotEmpty())
            <div class="addon-list">
                <h4>Add-on Tambahan</h4>
                @foreach($order->addons as $addon)
                    <div class="addon-item">
                        <span>{{ $addon->name }}</span>
                        <strong>
                            Rp {{ number_format((float) $addon->pivot->price_at_order, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="row">
            Catatan: {{ $order->notes ?: '-' }}
        </div>

        <div class="row">
            Status:
            <b>{{ str_replace('_', ' ', ucfirst($order->status)) }}</b>
        </div>

        <div class="row">
            Total:
            Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}

            · Sudah dibayar:
            Rp {{ number_format($dibayar, 0, ',', '.') }}

            · Sisa:
            Rp {{ number_format($sisa, 0, ',', '.') }}
        </div>
    </section>

    {{-- DETAIL DAN PENGEMBALIAN RENTAL --}}
    @if($order->package_id === null && $order->rentals->isNotEmpty())
        <section class="panel">
            <h3>Detail Rental dan Pengembalian Barang</h3>

            <p class="muted">
                Catat jumlah barang berdasarkan kondisi saat dikembalikan.
                Barang rusak dan hilang akan mengurangi stok rental.
            </p>

            @foreach($order->rentals as $rental)
                @php
                    $sudahKembali = (int) $rental->returns->sum('quantity');
                    $sisaKembali = max(
                        (int) $rental->quantity - $sudahKembali,
                        0
                    );

                    $namaBarang = $rental->item_name_snapshot
                        ?? $rental->inventoryItem?->name
                        ?? 'Barang tidak diketahui';
                @endphp

                <div class="row">
                    <h4>{{ $namaBarang }}</h4>

                    <div>
                        Jumlah disewa:
                        <b>{{ $rental->quantity }}</b>
                    </div>

                    <div>
                        Periode:
                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}
                        –
                        {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                    </div>

                    <div>
                        Sudah direkonsiliasi:
                        <b>{{ $sudahKembali }}</b>
                        dari {{ $rental->quantity }}
                    </div>

                    <div>
                        Belum direkonsiliasi:
                        <b>{{ $sisaKembali }}</b>
                    </div>
                </div>

                @if($rental->returns->isNotEmpty())
                    <h4>Riwayat Pengembalian</h4>

                    @foreach($rental->returns as $return)
                        <div class="history">
                            <b>{{ ucfirst($return->condition) }}</b>
                            · Jumlah: {{ $return->quantity }}

                            <div class="muted">
                                Dicatat oleh:
                                {{ $return->returnedBy->name ?? '-' }}
                                ·
                                {{ $return->returned_at
                                    ? \Carbon\Carbon::parse($return->returned_at)->format('d/m/Y H:i')
                                    : '-' }}
                            </div>

                            @if($return->notes)
                                <div>
                                    Catatan: {{ $return->notes }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            @endforeach

            {{-- FORM PENCATATAN PENGEMBALIAN --}}
            @if(
                $order->status === 'approved' &&
                $order->rentals->contains(function ($rental) {
                    return (int) $rental->returns->sum('quantity')
                        < (int) $rental->quantity;
                 })
            )


                <hr>

                <h4>Catat Pengembalian Barang</h4>

                <p class="muted">
                    Isi jumlah pada kondisi yang sesuai.
                    Kosongkan jika tidak ada barang dalam kondisi tersebut.
                </p>

                <form method="POST"
                      action="{{ route('owner.rental-returns.store', $order) }}">
                    @csrf

                    @foreach($order->rentals as $rental)
                        @php
                            $sudahKembali = (int) $rental->returns->sum('quantity');
                            $sisaKembali = max(
                                (int) $rental->quantity - $sudahKembali,
                                0
                            );

                            $namaBarang = $rental->item_name_snapshot
                                ?? $rental->inventoryItem?->name
                                ?? 'Barang tidak diketahui';
                        @endphp

                        @if($sisaKembali > 0)
                            <div class="row">
                                <b>{{ $namaBarang }}</b>
                                <div class="muted">
                                    Sisa yang belum direkonsiliasi: {{ $sisaKembali }}
                                </div>

                                @foreach([
                                    'baik' => 'Baik',
                                    'rusak' => 'Rusak',
                                    'hilang' => 'Hilang',
                                ] as $condition => $label)
                                    @php
                                        $index = $rentalIndex * 3
                                            + $loop->index;
                                    @endphp

                                    <div class="return-row">
                                        <div>
                                            <label>{{ $label }}</label>
                                            <input type="hidden"
                                                   name="returns[{{ $index }}][order_rental_id]"
                                                   value="{{ $rental->id }}">

                                            <input type="hidden"
                                                   name="returns[{{ $index }}][condition]"
                                                   value="{{ $condition }}">

                                            <input type="number"
                                                   name="returns[{{ $index }}][quantity]"
                                                   min="1"
                                                   max="{{ $sisaKembali }}"
                                                   placeholder="Jumlah {{ strtolower($label) }}">
                                        </div>

                                        <div>
                                            <label>Catatan {{ strtolower($label) }}</label>
                                            <input type="text"
                                                   name="returns[{{ $index }}][notes]"
                                                   maxlength="1000"
                                                   placeholder="Opsional">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @php
                            $rentalIndex++;
                        @endphp
                    @endforeach

                    <div class="actions">
                        <button type="submit"
                                class="btn"
                                onclick="return confirm('Simpan pencatatan pengembalian barang ini?')">
                            Simpan Pengembalian
                        </button>
                    </div>
                </form>
            @elseif($order->status === 'completed')
                <p class="flash">
                    Seluruh barang rental sudah direkonsiliasi.
                    Pesanan telah selesai.
                </p>
            @else
                <p class="muted">
                    Pengembalian dapat dicatat setelah pesanan disetujui.
                </p>
            @endif
        </section>
    @endif

    {{-- RIWAYAT PEMBAYARAN --}}
    <section class="panel">
        <h3>Riwayat Pembayaran</h3>

        @forelse($order->payments as $p)
            <div class="row">
                <b>{{ strtoupper($p->type) }}</b>
                · {{ $p->method }}
                · Rp {{ number_format((float) $p->amount, 0, ',', '.') }}

                <div class="muted">
                    Status: {{ $p->status }}
                </div>

                @if($p->proof_path)
                    <a target="_blank"
                       rel="noopener"
                       href="{{ $p->proof_url }}">
                        Lihat bukti pembayaran
                    </a>
                @endif

                @if($p->status === 'pending' && $p->type === 'dp')
                    <div class="actions">
                        <form method="POST"
                              action="{{ route('owner.dp.setujui', $order) }}">
                            @csrf

                            <button class="btn"
                                    onclick="return confirm('Setujui bukti DP ini?')">
                                Setujui DP
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('owner.dp.tolak', $order) }}">
                            @csrf

                            <input name="reason"
                                   required
                                   placeholder="Alasan penolakan">

                            <button class="btn red">
                                Tolak DP
                            </button>
                        </form>
                    </div>

                @elseif($p->status === 'pending' && $p->type === 'pelunasan')
                    <div class="actions">
                        <form method="POST"
                              action="{{ route('owner.pelunasan.verifikasi', $p) }}">
                            @csrf

                            <button class="btn">
                                Verifikasi Pelunasan
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('owner.pelunasan.tolak', $p) }}">
                            @csrf

                            <input name="reason"
                                   required
                                   placeholder="Alasan penolakan">

                            <button class="btn red">
                                Tolak Pelunasan
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada pembayaran.</p>
        @endforelse
    </section>

    {{-- PENUGASAN KORLAP DAN HONORARIUM UNTUK PESANAN ACARA --}}
    @if($order->package_id !== null)
        <section class="panel">
            <h3>Penugasan Korlap</h3>

            @php
                $korlapAktif = $order->assignments->first(
                    fn($a) => $a->role === 'korlap'
                        && in_array($a->status, ['diterima', 'ditawarkan'])
                );
            @endphp

            @if($korlapAktif)
                <p>
                    Korlap:
                    <b>{{ $korlapAktif->user->name ?? '-' }}</b>
                    ({{ $korlapAktif->status }})
                </p>
            @else
                <p class="muted">
                    Belum ada Korlap yang ditugaskan.
                </p>
            @endif

            @if($order->status === 'approved')
                <form method="POST"
                      action="{{ route('owner.korlap.tugaskan', $order) }}">
                    @csrf

                    <label for="korlap_id">
                        Pilih Korlap yang tersedia
                    </label>

                    <br>

                    <select name="korlap_id" id="korlap_id" required>
                        <option value="">-- Pilih Korlap --</option>

                        @foreach($korlapTersedia as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->name }}
                            </option>
                        @endforeach
                    </select>

                    <button class="btn">
                        Tugaskan Korlap
                    </button>
                </form>
            @else
                <p class="muted">
                    Korlap dapat ditugaskan setelah DP disetujui.
                </p>
            @endif

            <div style="margin-top: 20px;">
                <a href="{{ route('owner.honorarium.index', $order->id) }}"
                   class="btn">
                    Kelola Honorarium
                </a>
            </div>
        </section>
    @endif

</main>
@endsection
