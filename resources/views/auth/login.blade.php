@extends('layouts.guest')

@section('title', 'Login - CloudBox')

@section('content')
<div class="auth-container">
    <div class="auth-card">

        <a href="{{ route('landing') }}" class="auth-brand">
            <span class="auth-brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8">
                    <path d="M7 18h10a4 4 0 0 0 .5-7.97A6 6 0 0 0 6 9a4.5 4.5 0 0 0 1 9Z"/>
                </svg>
            </span>
            <span>CloudBox</span>
        </a>

        <h2>Selamat Datang Kembali!</h2>
        <p class="auth-description">
            Login untuk mengakses penyimpanan cloud.
        </p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email kamu" required>
            @error('email')
                <small>{{ $message }}</small>
            @enderror

            <label for="password">Password</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password"
                       placeholder="Masukkan password" required>
                <button type="button" class="password-toggle"
                        data-toggle-password="password"
                        aria-label="Tampilkan password">
                    <svg class="eye-open" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg class="eye-closed" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10 10 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3.2 3.9M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 3-.5"/>
                    </svg>
                </button>
            </div>

            <button type="submit" class="auth-submit">
                Login
            </button>
        </form>

        <p class="auth-footer">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar</a>
        </p>

        <a href="{{ route('landing') }}" class="auth-back">
            Kembali ke beranda
        </a>

    </div>
</div>
@endsection