
@extends('layouts.app')

@section('title', 'Honorarium Anggota - Owner')

@push('styles')
<style>
    :root {
        --honor-maroon: #681d25;
        --honor-dark: #4a1219;
        --honor-gold: #d4af37;
        --honor-cream: #faf6eb;
        --honor-text: #665e54;
        --honor-muted: #898176;
        --honor-line: #ede4d4;
    }

    .honor-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        color: var(--honor-text);
    }

    .honor-page * {
        box-sizing: border-box;
    }

    .honor-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 22px;
        color: var(--honor-maroon);
        font-weight: 700;
        text-decoration: none;
        font-size: 14px;
    }

    .honor-back:hover {
        color: var(--honor-gold);
    }

    .honor-hero {
        position: relative;
        overflow: hidden;
        padding: 34px 38px;
        margin-bottom: 26px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(125deg, #4a1219, #832a32);
    }

    .honor-hero::after {
        content: "✦";
        position: absolute;
        right: 45px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(212,175,55,.2);
        font-size: 110px;
        pointer-events: none;
    }

    .honor-eyebrow {
        margin: 0 0 10px;
        color: #f1d47b;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .honor-hero h1 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 30px;
        font-weight: 700;
    }

    .honor-hero p {
        margin: 0;
        color: rgba(255,255,255,.85);
        font-size: 14px;
    }

    .honor-flash {
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 10px;
        background: #e9f5eb;
        border-left: 4px solid #3f8f55;
        color: #27693f;
        font-size: 14px;
    }

    .honor-flash.error {
        background: #fbeaea;
        border-left-color: #b3392f;
        color: #983131;
    }

    .honor-hint {
        padding: 15px 18px;
        margin-bottom: 22px;
        border-left: 4px solid var(--honor-gold);
        border-radius: 10px;
        background: #fff8e1;
        color: #665522;
        font-size: 14px;
        line-height: 1.7;
    }

    .honor-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .honor-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 21px;
        background: #fff;
        border: 1px solid #f0e8dc;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(104,29,37,.05);
    }

    .honor-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 13px;
        font-size: 21px;
    }

    .honor-icon-maroon {
        color: var(--honor-maroon);
        background: #f5e8e8;
    }

    .honor-icon-gold {
        color: #8a6a12;
        background: #f7edcf;
    }

    .honor-icon-green {
        color: #27693f;
        background: #e2f1e6;
    }

    .honor-stat-label {
        display: block;
        margin-bottom: 5px;
        color: var(--honor-muted);
        font-size: 12px;
    }

    .honor-stat-value {
        display: block;
        color: var(--honor-dark);
        font-size: 23px;
        font-weight: 800;
        line-height: 1.2;
    }

    .honor-card {
        overflow: hidden;
        margin-bottom: 22px;
        background: #fff;
        border: 1px solid #f0e8dc;
        border-radius: 16px;
        box-shadow: 0 3px 14px rgba(104,29,37,.05);
    }

    .honor-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 22px 25px;
        border-bottom: 1px solid var(--honor-line);
    }

    .honor-card-header h3 {
        margin: 0 0 5px;
        color: var(--honor-dark);
        font-size: 19px;
        font-weight: 800;
    }

    .honor-card-header p {
        margin: 0;
        color: var(--honor-muted);
        font-size: 13px;
    }

    .honor-count {
        padding: 7px 13px;
        border-radius: 30px;
        background: #f7edcf;
        color: #8a6a12;
        font-size: 12px;
        font-weight: 700;
    }

    .honor-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .honor-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .honor-table thead {
        background: #fcf9f2;
    }

    .honor-table th {
        padding: 15px 17px;
        color: var(--honor-dark);
        text-align: left;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 800;
    }

    .honor-table td {
        padding: 17px;
        border-top: 1px solid #f0e8dc;
        vertical-align: middle;
    }

    .honor-table tbody tr:hover {
        background: #fdfbf7;
    }

    .honor-name {
        display: block;
        color: var(--honor-dark);
        font-weight: 800;
        font-size: 14px;
    }

    .honor-role {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f5e8e8;
        color: var(--honor-maroon);
        font-size: 11px;
        font-weight: 700;
    }

    .honor-amount {
        color: var(--honor-dark);
        font-weight: 800;
        white-space: nowrap;
    }

    .honor-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .honor-badge-ok {
        background: #e2f1e6;
        color: #27693f;
    }

    .honor-badge-ready {
        background: #fbf0cf;
        color: #8a6a12;
    }

    .honor-badge-wait {
        background: #fbeaea;
        color: #983131;
    }

    .honor-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 12px 21px;
        border: 0;
        border-radius: 9px;
        background: var(--honor-maroon);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .honor-btn:hover {
        background: var(--honor-dark);
        color: #fff;
    }

    .honor-btn-small {
        padding: 7px 12px;
        border: 1px solid var(--honor-maroon);
        background: transparent;
        color: var(--honor-maroon);
        font-size: 11px;
    }

    .honor-btn-small:hover {
        background: var(--honor-maroon);
        color: #fff;
    }

    .honor-btn-pay {
        padding: 13px 23px;
        background: #27845b;
    }

    .honor-btn-pay:hover {
        background: #1d6b49;
    }

    .honor-inline-form {
        display: inline;
        margin-left: 7px;
    }

    .honor-payment-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px 25px;
        background: #fcfaf6;
        border-top: 1px solid var(--honor-line);
    }

    .honor-payment-info {
        color: var(--honor-muted);
        font-size: 13px;
    }

    .honor-empty {
        padding: 38px 20px !important;
        color: var(--honor-muted);
        text-align: center;
    }

    .honor-empty-icon {
        display: block;
        margin-bottom: 10px;
        font-size: 28px;
    }

    @media(max-width: 900px) {
        .honor-stats {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 600px) {
        .honor-hero {
            padding: 25px 22px;
        }

        .honor-hero h1 {
            font-size: 24px;
        }

        .honor-hero::after {
            display: none;
        }

        .honor-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .honor-stat {
            padding: 16px;
        }

        .honor-card-header {
            padding: 18px;
        }

        .honor-payment-area {
            padding: 18px;
        }

        .honor-payment-area form,
        .honor-payment-area button {
            width: 100%;
        }
    }
</style>
@endpush

@php
    $jumlahAnggota = $assignments->count();

    $jumlahHadir = $assignments->filter(
        fn($a) => $a->attended_at
    )->count();

    $jumlahDicairkan = $assignments->filter(
        fn($a) => $a->honorarium
    )->count();

    $siapDicairkan = $assignments->contains(
        fn($a) => $a->attended_at && !$a->honorarium
    );

    $korlapBelumHadir = $assignments->first(
        fn($a) => $a->role === 'korlap' && !$a->attended_at
    );

    $totalHonor = $assignments->sum(
        fn($a) => $a->honorarium?->amount ?? 0
    );
@endphp

@section('owner-content')

<div class="honor-page">

    <a class="honor-back"
       href="{{ route('owner.honorarium.daftar') }}">
        ← Kembali ke Daftar Honorarium
    </a>

    <section class="honor-hero">
        <p class="honor-eyebrow">PENGELOLAAN KEUANGAN ACARA</p>
        <h1>Honorarium Anggota</h1>
        <p>Kelola kehadiran dan pencairan honorarium anggota.</p>

        <p style="margin-top:10px;">
            Pesanan: <strong>{{ $order->code }}</strong>
        </p>
    </section>

    @if(session('success'))
        <div class="honor-flash">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="honor-flash error">
            <strong>Terjadi kesalahan:</strong>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="honor-stats">

        <div class="honor-stat">
            <div class="honor-stat-icon honor-icon-maroon">♟</div>
            <div>
                <span class="honor-stat-label">Total Anggota</span>
                <span class="honor-stat-value">{{ $jumlahAnggota }}</span>
            </div>
        </div>

        <div class="honor-stat">
            <div class="honor-stat-icon honor-icon-green">✓</div>
            <div>
                <span class="honor-stat-label">Anggota Hadir</span>
                <span class="honor-stat-value">{{ $jumlahHadir }}</span>
            </div>
        </div>

        <div class="honor-stat">
            <div class="honor-stat-icon honor-icon-gold">Rp</div>
            <div>
                <span class="honor-stat-label">Total Honor Dicairkan</span>
                <span class="honor-stat-value" style="font-size:19px;">
                    Rp{{ number_format($totalHonor, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </section>

    @if($korlapBelumHadir)
        <div class="honor-hint">
            <strong>{{ $korlapBelumHadir->user->name }}</strong> sebagai Korlap
            belum dipresensi. Korlap tidak dapat mempresensikan dirinya sendiri.
            Silakan klik tombol <strong>Presensikan</strong> agar honorariumnya
            dapat dicairkan.
        </div>
    @endif

    <section class="honor-card">

        <div class="honor-card-header">
            <div>
                <h3>Daftar Honorarium</h3>
                <p>Daftar anggota, kehadiran, dan status pencairan honorarium.</p>
            </div>

            <span class="honor-count">
                {{ $jumlahAnggota }} Anggota
            </span>
        </div>

        <div class="honor-table-wrapper">
            <table class="honor-table">
                <thead>
                    <tr>
                        <th>Nama Anggota</th>
                        <th>Peran</th>
                        <th>Kehadiran</th>
                        <th>Honorarium</th>
                        <th>Status</th>
                        <th>Tanggal Pencairan</th>
                        <th>Dicairkan Oleh</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($assignments as $assignment)
                        <tr>
                            <td>
                                <span class="honor-name">
                                    {{ $assignment->user->name }}
                                </span>
                            </td>

                            <td>
                                <span class="honor-role">
                                    {{ ucfirst($assignment->role) }}
                                </span>
                            </td>

                            <td>
                                @if($assignment->attended_at)
                                    <span class="honor-badge honor-badge-ok">
                                        ✓ Hadir
                                    </span>
                                @else
                                    <span class="honor-badge honor-badge-wait">
                                        Belum Hadir
                                    </span>

                                    @if($assignment->role === 'korlap')
                                        <form method="POST"
                                              action="{{ route('owner.honorarium.presensi-korlap', $order->id) }}"
                                              class="honor-inline-form">
                                            @csrf

                                            <button type="submit"
                                                    class="honor-btn honor-btn-small"
                                                    onclick="return confirm('Presensikan {{ addslashes($assignment->user->name) }} sebagai hadir?')">
                                                Presensikan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>

                            <td>
                                <span class="honor-amount">
                                    @if($assignment->honorarium)
                                        Rp{{ number_format($assignment->honorarium->amount, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </td>

                            <td>
                                @if($assignment->honorarium)
                                    <span class="honor-badge honor-badge-ok">
                                        Sudah Dicairkan
                                    </span>
                                @elseif($assignment->attended_at)
                                    <span class="honor-badge honor-badge-ready">
                                        Siap Dicairkan
                                    </span>
                                @else
                                    <span class="honor-badge honor-badge-wait">
                                        Menunggu Presensi
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $assignment->honorarium?->paid_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td>
                                {{ $assignment->honorarium?->paidBy?->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="honor-empty">
                                <span class="honor-empty-icon">♧</span>

                                <strong>Belum Ada Anggota</strong>

                                <div style="margin-top:6px;">
                                    Belum ada anggota yang diterima dalam
                                    penugasan pesanan ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jumlahAnggota > 0)
            <div class="honor-payment-area">

                <div>
                    <strong style="display:block;color:#4a1219;margin-bottom:5px;">
                        Pencairan Honorarium
                    </strong>

                    <span class="honor-payment-info">
                        {{ $jumlahDicairkan }} dari {{ $jumlahAnggota }}
                        anggota sudah dicairkan.
                    </span>
                </div>

                @if($siapDicairkan)
                    <form method="POST"
                          action="{{ route('owner.honorarium.cairkan', $order->id) }}">
                        @csrf

                        <button type="submit"
                                class="honor-btn honor-btn-pay"
                                onclick="return confirm('Yakin ingin mencairkan honorarium anggota yang sudah hadir?')">
                            ✓ Cairkan Honorarium
                        </button>
                    </form>
                @else
                    <span class="honor-payment-info">
                        Belum ada honorarium yang siap dicairkan.
                    </span>
                @endif

            </div>
        @endif

    </section>

</div>

@endsection

@section('content')
    @include('dashboard.partials.owner-layout')
@endsection
