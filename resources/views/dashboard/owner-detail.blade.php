
@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code)

@push('styles')
<style>
    .wrap {
        max-width: 1000px;
        margin: 30px auto;
        padding: 0 18px;
        color: #352633;
    }

    .wrap h1 {
        color: #682b4b;
    }

    .panel {
        background: white;
        border: 1px solid #eadfc8;
        border-radius: 12px;
        padding: 18px;
        margin: 15px 0;
    }

    .row {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .muted {
        color: #777;
        font-size: 13px;
    }

    .btn {
        border: 0;
        border-radius: 7px;
        padding: 9px 13px;
        background: #762c50;
        color: white;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn.red {
        background: #a33b3b;
    }

    input, select, textarea {
        padding: 9px;
        border: 1px solid #ccc;
        border-radius: 7px;
        max-width: 100%;
    }

    .flash {
        padding: 12px;
        background: #e9f5eb;
        border-radius: 8px;
    }

    .actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .return-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .return-row label {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .return-row input,
    .return-row select {
        width: 100%;
        box-sizing: border-box;
    }

    .history {
        background: #faf8f9;
        border-radius: 8px;
        padding: 12px;
        margin: 10px 0;
    }
</style>
@endpush

@section('content')
<main class="wrap">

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

                    $namaBarang = $rental->inventoryItem?->name
                        ?? $rental->item_name_snapshot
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
            @elseif($order->status === 'completed')

                @php
                    $rentalIndex = 0;
                @endphp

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

                            $namaBarang = $rental->inventoryItem->name
                                ?? $rental->item_name_snapshot;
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
