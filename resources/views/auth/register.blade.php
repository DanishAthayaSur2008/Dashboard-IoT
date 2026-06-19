@extends('layouts.auth')

@section('title', 'Register — SIoT')

@section('content')
<div class="auth-card">

    <h1 class="auth-title">Create Account</h1>
    <p class="auth-subtitle">Buat akun baru untuk akses sistem</p>

    <form action="/register" method="POST" novalidate>
        @csrf

        {{-- Name --}}
        <div class="form-group">
            <label class="form-label" for="name">Full Name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama lengkap"
                class="form-input"
                required
                autocomplete="name"
                oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                oninput="this.setCustomValidity('')"
            >
            @error('name')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'Kolom ini wajib diisi' : $message }}
                </p>
            @enderror
        </div>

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
                placeholder="Min. 8 karakter"
                class="form-input"
                required
                autocomplete="new-password"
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

        {{-- Confirm Password --}}
        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                class="form-input"
                required
                autocomplete="new-password"
                oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                oninput="this.setCustomValidity('')"
            >
        </div>

        <button type="submit" class="btn-primary">
            Create Account
        </button>
    </form>

    <div class="auth-divider"><span>atau</span></div>

    <p class="auth-footer">
        Sudah punya akun?
        <a href="/" class="auth-link">Sign in</a>
    </p>

</div>
@endsection
