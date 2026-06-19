@extends('layouts.app')

@section('title', 'Data Device')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="content-header">
        <div class="content-header-inner">
            <div>
                <h1 class="headline-md" style="margin-bottom: 4px;">Data Device</h1>
                <p class="body-md" style="color: var(--text-muted); margin: 0;">
                    Kelola dan pantau seluruh perangkat IoT Anda
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="/" class="btn btn-ghost">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Home
                </a>
                <a href="{{ route('device.create') }}" class="btn btn-primary">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Device
                </a>
            </div>
        </div>
    </div>

    {{-- ===== ALERT SUCCESS ===== --}}
    @if (session('success'))
        <div class="alert alert-success"
            style="
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        margin-bottom: var(--space-3);
        border-radius: var(--radius-md);
        background: var(--emerald-glow);
        border: 1px solid var(--emerald-border);
        color: var(--emerald-bright);
        font-size: 14px;
    ">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="flex-shrink:0;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ===== DEVICE TABLE CARD ===== --}}
    <article class="card" style="padding: 0; overflow: hidden;">

        {{-- Table Header --}}
        <div
            style="
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--bg-surface);
    ">
            <div style="display:flex; align-items:center; gap:10px;">
                <div
                    style="
                width: 32px; height: 32px;
                border-radius: var(--radius-md);
                background: var(--cyan-glow);
                border: 1px solid var(--cyan-border);
                display: flex; align-items: center; justify-content: center;
                font-size: 15px;
            ">
                    📟</div>
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Daftar Perangkat</div>
                    <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                        @php
                            $totalDevices =
                                $devices instanceof \Illuminate\Pagination\LengthAwarePaginator
                                    ? $devices->total()
                                    : $devices->count();
                        @endphp
                        {{ $totalDevices }} device terdaftar
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table
                style="
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        ">
                <thead>
                    <tr
                        style="
                    background: var(--bg-surface);
                    border-bottom: 1px solid var(--border-subtle);
                ">
                        <th
                            style="
                        padding: 12px 20px;
                        text-align: left;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: var(--text-muted);
                        white-space: nowrap;
                    ">
                            Serial Number</th>
                        <th
                            style="
                        padding: 12px 20px;
                        text-align: left;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: var(--text-muted);
                        white-space: nowrap;
                    ">
                            Topic</th>
                        <th
                            style="
                        padding: 12px 20px;
                        text-align: left;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: var(--text-muted);
                        white-space: nowrap;
                    ">
                            Dibuat</th>
                        <th
                            style="
                        padding: 12px 20px;
                        text-align: left;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: var(--text-muted);
                        white-space: nowrap;
                    ">
                            Diupdate</th>
                        <th
                            style="
                        padding: 12px 20px;
                        text-align: right;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        color: var(--text-muted);
                        white-space: nowrap;
                    ">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $device)
                        <tr style="
                    border-bottom: 1px solid var(--border-subtle);
                    transition: background 0.15s ease;
                "
                            onmouseover="this.style.background='var(--bg-surface)'"
                            onmouseout="this.style.background='transparent'">
                            {{-- Serial Number --}}
                            <td style="padding: 14px 20px;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div
                                        style="
                                width: 28px; height: 28px;
                                border-radius: var(--radius-sm);
                                background: var(--cyan-glow);
                                border: 1px solid var(--cyan-border);
                                display: flex; align-items: center; justify-content: center;
                                font-size: 13px;
                                flex-shrink: 0;
                            ">
                                        🔌</div>
                                    <span
                                        style="
                                font-family: var(--font-mono);
                                font-size: 13px;
                                font-weight: 600;
                                color: var(--cyan-bright);
                                background: var(--cyan-glow);
                                padding: 3px 10px;
                                border-radius: 999px;
                                border: 1px solid var(--cyan-border);
                                display: inline-block;
                            ">
                                        {{ $device->serial_number }}
                                    </span>
                                </div>
                            </td>

                            {{-- Topic --}}
                            <td style="padding: 14px 20px;">
                                <span
                                    style="
                            font-family: var(--font-mono);
                            font-size: 12px;
                            color: var(--text-secondary);
                            background: var(--bg-surface);
                            padding: 4px 10px;
                            border-radius: var(--radius-sm);
                            border: 1px solid var(--border-subtle);
                            display: inline-block;
                        ">
                                    {{ $device->topic }}
                                </span>
                            </td>

                            {{-- Created At --}}
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-muted);">
                                    {{ $device->created_at ? $device->created_at->format('d M Y') : '-' }}
                                </span>
                                <div
                                    style="font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); opacity: 0.7; margin-top:2px;">
                                    {{ $device->created_at ? $device->created_at->format('H:i:s') : '' }}
                                </div>
                            </td>

                            {{-- Updated At --}}
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-muted);">
                                    {{ $device->updated_at ? $device->updated_at->format('d M Y') : '-' }}
                                </span>
                                <div
                                    style="font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); opacity: 0.7; margin-top:2px;">
                                    {{ $device->updated_at ? $device->updated_at->format('H:i:s') : '' }}
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('device.edit', $device->id) }}" class="btn btn-ghost btn-sm">
                                        <svg width="12" height="12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" style="margin-right:3px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('device.destroy', $device->id) }}" method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus device ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <svg width="12" height="12" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" style="margin-right:3px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 60px 20px; text-align: center;">
                                <div
                                    style="
                            width: 64px; height: 64px;
                            margin: 0 auto 16px;
                            border-radius: var(--radius-lg);
                            background: var(--bg-surface);
                            border: 1px dashed var(--border-subtle);
                            display: flex; align-items: center; justify-content: center;
                        ">
                                    <svg width="28" height="28" fill="none" stroke="var(--text-muted)"
                                        viewBox="0 0 24 24" style="opacity: 0.5;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                    </svg>
                                </div>
                                <p
                                    style="font-size: 14px; color: var(--text-secondary); margin-bottom: 4px; font-weight: 500;">
                                    Data device belum ada
                                </p>
                                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 16px;">
                                    Mulai dengan menambahkan device pertama Anda
                                </p>
                                <a href="{{ route('device.create') }}" class="btn btn-primary btn-sm">
                                    <svg width="12" height="12" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" style="margin-right:4px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah Device Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </article>

    {{-- ===== PAGINATION ===== --}}
    @if ($devices instanceof \Illuminate\Pagination\LengthAwarePaginator && $devices->hasPages())
        <div
            style="
        margin-top: var(--space-3);
        padding: 14px 20px;
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    ">
            <p style="font-size: 12px; color: var(--text-muted); margin: 0; font-family: var(--font-mono);">
                Menampilkan <span style="color: var(--text-primary); font-weight: 600;">{{ $devices->firstItem() }}</span>
                –
                <span style="color: var(--text-primary); font-weight: 600;">{{ $devices->lastItem() }}</span>
                dari
                <span style="color: var(--text-primary); font-weight: 600;">{{ $devices->total() }}</span>
                device
            </p>
            <div style="display:flex; gap:4px;">
                {{ $devices->links() }}
            </div>
        </div>
    @endif

@endsection
