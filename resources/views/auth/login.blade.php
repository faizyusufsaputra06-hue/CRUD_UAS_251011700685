@extends('layouts.app')
@section('title', 'Masuk admin')
@section('body-class', 'auth-body')
@section('content')
    <section class="auth-section">
        <div class="auth-photo" aria-hidden="true"></div>
        <div class="auth-content">
            <div class="auth-kicker">JALUR · AREA PENGELOLA</div>
            <h1>Selamat datang<br><em>kembali.</em></h1>
            <p class="section-lead">Masuk untuk memperbarui jadwal perjalanan.</p>
            <form action="{{ route('login.store') }}" method="POST" class="auth-form">@csrf<div
                    class="mb-3"><label for="username" class="form-label">Nama pengguna atau
                        email</label><input class="form-control @error('username') is-invalid @enderror"
                        id="username" name="username" value="{{ old('username') }}"
                        placeholder="admin atau admin@jalur-mrt.local" autocomplete="username" required
                        autofocus>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3"><label for="password" class="form-label">Kata sandi</label><input
                        class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" type="password" autocomplete="current-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-check mb-4"><input class="form-check-input" type="checkbox"
                        value="1" id="remember" name="remember"><label class="form-check-label"
                        for="remember">Ingat saya di perangkat ini</label></div><button
                    class="btn btn-signal w-100" type="submit">Masuk ke panel <span>→</span></button>
            </form><a class="back-link auth-back" href="{{ route('home') }}">← Kembali ke halaman
                jadwal</a>
        </div>
    </section>
@endsection
