
@extends('layouts.app')

@section('title', 'Dashboard ' . $namaPeran)

@push('styles')
<style>
    .penari-wrap {
        max-width: 1100px;
        margin: 35px auto;
        padding: 0 20px;
        color: #352633;
    }

    .penari-header {
        background: #682b4b;
        color: white;
        padding: 28px;
        border-radius: 14px;
        margin-bottom: 25px;
    }

    .penari-header h1 {
        margin: 0 0 8px;
    }

    .penari-card {
        background: white;
        border: 1px solid #eadfe6;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .penari-card h3 {
        color: #682b4b;
        margin-top: 0;
    }

    .penari-info {
        margin: 8px 0;
        color: #625761;
    }

    .penari-actions {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }

    .penari-actions button {
        border: 0;
        padding: 10px 20px;
        border-radius: 7px;
        cursor: pointer;
        color: white;
    }

    .btn-terima {
        background: #27845b;
    }

    .btn-tolak {
        background: #b94040;
    }

    .penari-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        background: #f2e8ef;
        color: #682b4b;
        font-size: 13px;
    }

    .penari-empty {
        color: #777;
        padding: 15px 0;
    }
</style>
@endpush

@section('content')
<div class="penari-wrap">

    <div class="penari-header">
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Selamat datang di Dashboard {{ $namaPeran }} Tri Arga Dance Company.</p>
        <p>Periksa tawaran tugas dan jadwal acara Anda di sini.</p>
        @if(auth()->user()->role === 'helper')
            <p><a href="{{ route('helper.logistik.index') }}">Kelola Logistik Acara (pinjam &amp; kembalikan barang) →</a></p>
        @endif
    </div>

    @if(session('status'))
        <div class="penari-card">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="penari-card">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="penari-card">
        <h3>Ringkasan Aktivitas</h3>
        <p class="penari-info"><strong>Jadwal mendatang:</strong> {{ $jadwalMendatang->count() }} acara</p>
        <p class="penari-info"><strong>Presensi tercatat:</strong> {{ $jumlahHadir }} tugas</p>
        <p class="penari-info"><strong>Menunggu presensi:</strong> {{ $jumlahBelumPresensi }} tugas</p>
        <p class="penari-info"><strong>Total honorarium diterima:</strong> Rp{{ number_format($totalHonorDiterima, 0, ',', '.') }}</p>
    </div>

    <h2>Jadwal Acara Mendatang</h2>
    @forelse($jadwalMendatang as $jadwal)
        <div class="penari-card">
            <h3>{{ $jadwal->order->code }}</h3>
            <p class="penari-info"><strong>Tanggal:</strong> {{ $jadwal->event_date?->format('d-m-Y') ?? $jadwal->order->event_date?->format('d-m-Y') }}</p>
            <p class="penari-info"><strong>Waktu:</strong> {{ $jadwal->order->event_time ?: '-' }}</p>
            <p class="penari-info"><strong>Lokasi:</strong> {{ $jadwal->order->event_location ?: '-' }}</p>
            <p class="penari-info"><strong>Paket:</strong> {{ $jadwal->order->package->name ?? 'Rental' }}</p>
            @if($jadwal->instrument)
                <p class="penari-info"><strong>Instrumen:</strong> {{ $jadwal->instrument }}</p>
            @endif
        </div>
    @empty
        <div class="penari-card"><p class="penari-empty">Belum ada jadwal acara mendatang.</p></div>
    @endforelse

    <h2>Tawaran Tugas</h2>

    @forelse($tawaran as $item)
        <div class="penari-card">
            <h3>{{ $item->order->code }}</h3>

            <p class="penari-info">
                <strong>Tanggal:</strong>
                {{ $item->order->event_date->format('d-m-Y') }}
            </p>

            <p class="penari-info">
                <strong>Waktu:</strong>
                {{ $item->order->event_time }}
            </p>

            <p class="penari-info">
                <strong>Lokasi:</strong>
                {{ $item->order->event_location }}
            </p>

            <p class="penari-info">
                <strong>Pelanggan:</strong>
                {{ $item->order->customer->name ?? '-' }}
            </p>

            <p class="penari-info">
                <strong>Paket:</strong>
                {{ $item->order->package->name ?? '-' }}
            </p>

            <p class="penari-info">
                <strong>Peran:</strong> {{ $namaPeran }}
            </p>

            <span class="penari-status">Menunggu respons</span>

            <div class="penari-actions">
                <form method="POST"
                    action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="accept">
                    <button type="submit" class="btn-terima">
                        Terima
                    </button>
                </form>

                <form method="POST"
                    action="{{ route($item->role . '.tugas.respond', $item->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn-tolak">
                        Tolak
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="penari-card">
            <p class="penari-empty">
                Belum ada tawaran tugas untuk Anda.
            </p>
        </div>
    @endforelse

    <h2 style="margin-top: 35px;">Riwayat Tugas</h2>

    @forelse($tugasSaya as $item)
        <div class="penari-card">
            <h3>{{ $item->order->code }}</h3>

            <p class="penari-info">
                <strong>Tanggal:</strong>
                {{ $item->order->event_date->format('d-m-Y') }}
            </p>

            <p class="penari-info">
                <strong>Lokasi:</strong>
                {{ $item->order->event_location }}
            </p>

            <p class="penari-info">
                <strong>Status:</strong>
                <span class="penari-status">
                    {{ ucfirst($item->status) }}
                </span>
            </p>
            @if($item->instrument)
                <p class="penari-info"><strong>Instrumen:</strong> {{ $item->instrument }}</p>
            @endif
            <p class="penari-info"><strong>Presensi:</strong> {{ $item->attended_at ? 'Hadir (' . $item->attended_at->format('d-m-Y H:i') . ')' : 'Belum tercatat' }}</p>
            <p class="penari-info"><strong>Honorarium:</strong> {{ $item->honorarium ? 'Rp' . number_format((float) $item->honorarium->amount, 0, ',', '.') . ' (sudah dicairkan)' : 'Belum dicairkan' }}</p>
        </div>
    @empty
        <div class="penari-card">
            <p class="penari-empty">Belum ada riwayat tugas.</p>
        </div>
    @endforelse

</div>
@endsection
