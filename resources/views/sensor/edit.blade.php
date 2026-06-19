@extends('layouts.app')

@section('title', 'Edit Sensor')

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="content-header">
    <div class="content-header-inner">
        <a href="{{ route('sensor.index') }}" class="btn btn-ghost">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <div>
            <h1 class="headline-md" style="margin-bottom: 4px;">Edit Sensor</h1>
            <p class="body-md" style="color: var(--text-muted); margin: 0;">
                Edit data sensor {{ $sensor->nama_sensor }}
            </p>
        </div>
        <div></div>
    </div>
</div>

{{-- ===== FORM CARD ===== --}}
<article class="card" style="max-width: 560px;">

    {{-- Form Header --}}
    <div style="
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        display: flex;
        align-items: center;
        gap: 12px;
    ">
        <div style="
            width: 36px; height: 36px;
            border-radius: var(--radius-md);
            background: var(--cyan-glow);
            border: 1px solid var(--cyan-border);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        ">📡</div>
        <div>
            <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Edit Sensor</div>
            <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                Update informasi sensor
            </div>
        </div>
    </div>

    {{-- Form Body --}}
    <form action="{{ route('sensor.update', $sensor->id) }}" method="POST" style="padding: 24px 20px;">
        @csrf
        @method('PUT')

        {{-- Nama Sensor --}}
        <div style="margin-bottom: 20px;">
            <label for="nama_sensor" style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Nama Sensor
                <span style="color: var(--danger);">*</span>
            </label>
            <input
                type="text"
                id="nama_sensor"
                name="nama_sensor"
                value="{{ old('nama_sensor', $sensor->nama_sensor) }}"
                class="form-input @error('nama_sensor') is-invalid @enderror"
                placeholder="Contoh: Sensor Suhu Ruang Server"
                required
            >
            @error('nama_sensor')
                <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Type Sensor --}}
        <div style="margin-bottom: 20px;">
            <label for="type" style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                </svg>
                Tipe Sensor
                <span style="color: var(--danger);">*</span>
            </label>
            <select
                id="type"
                name="type"
                class="form-input @error('type') is-invalid @enderror"
                required
            >
                <option value="">Pilih tipe sensor</option>
                <option value="temperature" {{ old('type', $sensor->type) == 'temperature' ? 'selected' : '' }}>🌡️ Temperature (Suhu)</option>
                <option value="humidity" {{ old('type', $sensor->type) == 'humidity' ? 'selected' : '' }}>💧 Humidity (Kelembapan)</option>
                <option value="light" {{ old('type', $sensor->type) == 'light' ? 'selected' : '' }}>💡 Light (Cahaya)</option>
                <option value="motion" {{ old('type', $sensor->type) == 'motion' ? 'selected' : '' }}>🏃 Motion (Gerak)</option>
                <option value="gas" {{ old('type', $sensor->type) == 'gas' ? 'selected' : '' }}>💨 Gas</option>
                <option value="other" {{ old('type', $sensor->type) == 'other' ? 'selected' : '' }}>📡 Other (Lainnya)</option>
            </select>
            @error('type')
                <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Data --}}
        <div style="margin-bottom: 20px;">
            <label for="data" style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Data
                <span style="color: var(--danger);">*</span>
            </label>
            <input
                type="text"
                id="data"
                name="data"
                value="{{ old('data', $sensor->data) }}"
                class="form-input @error('data') is-invalid @enderror"
                placeholder="Contoh: 25.5"
                required
            >
            @error('data')
                <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Value --}}
        <div style="margin-bottom: 24px;">
            <label for="value" style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Value
                <span style="color: var(--danger);">*</span>
            </label>
            <input
                type="text"
                id="value"
                name="value"
                value="{{ old('value', $sensor->value) }}"
                class="form-input @error('value') is-invalid @enderror"
                placeholder="Contoh: °C"
                required
            >
            @error('value')
                <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Form Actions --}}
        <div style="
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        ">
            <a href="{{ route('sensor.index') }}" class="btn btn-ghost">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Sensor
            </button>
        </div>
    </form>

</article>

@endsection
