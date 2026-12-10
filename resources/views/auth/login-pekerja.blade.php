@extends('layouts.app')

@section('title', 'Login Pekerja & Kru - Sanggar Tri Arga')
@section('body_class', 'body-pekerja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/alert.css') }}">
@endpush

@section('content')
    <header class="navbar-kru">
        <div class="nav-container">
            <a href="{{ route('beranda') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sanggar Tri Arga" class="logo-img">
                <span>SANGGAR <strong>TRI ARGA</strong></span>
            </a>
        </div>
    </header>

    <div class="login-wrapper">
        <section class="banner-top">
            <h1>✦ SELAMAT DATANG, TIM TRI ARGA ✦</h1>
        </section>

        <section class="login-box-bottom">
            <div class="form-header-title">
                <h3>Silakan Masuk ke Akun Anda</h3>
                <p>Masukkan email dan password untuk mengakses dashboard.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.pekerja.proses') }}">
                @csrf
                <div class="inputs-group">
                    <div class="form-group">
                        <label for="worker_id">EMAIL</label>
                        <input
                            type="email"
                            id="worker_id"
                            name="login"
                            value="{{ old('login') }}"
                            class="form-control"
                            placeholder="Contoh: korlap1@sanggar.test"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">PASSWORD</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn-submit-login">
                    MASUK DASHBOARD <span>→</span>
                </button>
            </form>
        </section>
    </div>
@endsection
