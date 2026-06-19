@extends('layouts.app')

@section('title', 'Edit Device')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="content-header">
        <div class="content-header-inner">
            <a href="{{ route('device.index') }}" class="btn btn-ghost">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    style="margin-right:4px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
            <div>
                <h1 class="headline-md" style="margin-bottom: 4px;">Edit Device</h1>
                <p class="body-md" style="color: var(--text-muted); margin: 0;">
                    Edit data device {{ $device->serial_number }}
                </p>
            </div>
            <div></div>
        </div>
    </div>

    {{-- ===== FORM CARD ===== --}}
    <article class="card" style="max-width: 560px;">

        {{-- Form Header --}}
        <div
            style="
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        display: flex;
        align-items: center;
        gap: 12px;
    ">
            <div
                style="
            width: 36px; height: 36px;
            border-radius: var(--radius-md);
            background: var(--cyan-glow);
            border: 1px solid var(--cyan-border);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        ">
                📟</div>
            <div>
                <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Edit Device</div>
                <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                    Update informasi device
                </div>
            </div>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('device.update', $device->id) }}" method="POST" style="padding: 24px 20px;">
            @csrf
            @method('PUT')

            {{-- Serial Number --}}
            <div style="margin-bottom: 20px;">
                <label for="serial_number"
                    style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                    Serial Number
                    <span style="color: var(--danger);">*</span>
                </label>
                <input type="text" id="serial_number" name="serial_number"
                    value="{{ old('serial_number', $device->serial_number) }}"
                    class="form-input @error('serial_number') is-invalid @enderror" placeholder="Contoh: DEV-001" required
                    style="
                    width: 100%;
                    padding: 10px 14px;
                    font-size: 14px;
                    font-family: var(--font-mono);
                    border: 1px solid var(--border-subtle);
                    border-radius: var(--radius-md);
                    background: var(--bg-card);
                    color: var(--text-primary);
                    transition: all 0.2s ease;
                "
                    onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 3px var(--primary-glow)'"
                    onblur="this.style.borderColor='var(--border-subtle)'; this.style.boxShadow='none'">
                @error('serial_number')
                    <div
                        style="
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    margin-top: 6px;
                    font-size: 12px;
                    color: var(--danger);
                ">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Topic --}}
            <div style="margin-bottom: 24px;">
                <label for="topic"
                    style="
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            ">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Topic MQTT
                    <span style="color: var(--danger);">*</span>
                </label>
                <input type="text" id="topic" name="topic" value="{{ old('topic', $device->topic) }}"
                    class="form-input @error('topic') is-invalid @enderror" placeholder="Contoh: home/livingroom/sensor"
                    required
                    style="
                    width: 100%;
                    padding: 10px 14px;
                    font-size: 14px;
                    font-family: var(--font-mono);
                    border: 1px solid var(--border-subtle);
                    border-radius: var(--radius-md);
                    background: var(--bg-card);
                    color: var(--text-primary);
                    transition: all 0.2s ease;
                "
                    onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 3px var(--primary-glow)'"
                    onblur="this.style.borderColor='var(--border-subtle)'; this.style.boxShadow='none'">
                @error('topic')
                    <div
                        style="
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    margin-top: 6px;
                    font-size: 12px;
                    color: var(--danger);
                ">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div
                style="
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        ">
                <a href="{{ route('device.index') }}" class="btn btn-ghost">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Device
                </button>
            </div>
        </form>

    </article>

@endsection
