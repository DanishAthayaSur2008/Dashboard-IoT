@extends('layouts.auth')

@section('title', 'Login — SIoT')

@section('content')
<div class="auth-card">

    <h1 class="auth-title">Sign In</h1>
    <p class="auth-subtitle">Masukkan kredensial untuk akses dashboard</p>

    {{-- Error global (kredensial salah) --}}
    @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
        <div class="alert-error-box">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/login" method="POST" novalidate>
        @csrf

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@example.com"
                class="form-input"
                required
                autocomplete="email"
                oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                oninput="this.setCustomValidity('')"
            >
            @error('email')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'Kolom ini wajib diisi' : $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="••••••••"
                class="form-input"
                required
                autocomplete="current-password"
                oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                oninput="this.setCustomValidity('')"
            >
            @error('password')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'Kolom ini wajib diisi' : $message }}
                </p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="form-check">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-primary">
            Sign In
        </button>
    </form>

    <div class="auth-divider"><span>atau</span></div>

    <p class="auth-footer">
        Belum punya akun?
        <a href="/register" class="auth-link">Daftar sekarang</a>
    </p>

</div>
@endsection
