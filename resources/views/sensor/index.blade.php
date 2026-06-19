@extends('layouts.app')

@section('title', 'Data Sensor')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="content-header">
        <div class="content-header-inner">
            <div>
                <h1 class="headline-md" style="margin-bottom: 4px;">Data Sensor</h1>
                <p class="body-md" style="color: var(--text-muted); margin: 0;">
                    Kelola dan pantau seluruh sensor IoT Anda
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
                <a href="{{ route('sensor.create') }}" class="btn btn-primary">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Sensor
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

    {{-- ===== SENSOR TABLE CARD ===== --}}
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
                    📡</div>
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Daftar Sensor</div>
                    <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                        @php
                            $totalSensors =
                                $sensors instanceof \Illuminate\Pagination\LengthAwarePaginator
                                    ? $sensors->total()
                                    : $sensors->count();
                        @endphp
                        {{ $totalSensors }} sensor terdaftar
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
                {{-- Ganti bagian table header --}}
                <thead>
                    <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle);">
                        <th
                            style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Nama Sensor</th>
                        <th
                            style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Tipe</th>
                        <th
                            style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Data</th>
                        <th
                            style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Value</th>
                        <th
                            style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Dibuat</th>
                        <th
                            style="padding: 12px 20px; text-align: right; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">
                            Aksi</th>
                    </tr>
                </thead>

                {{-- Ganti bagian table body --}}
                <tbody>
                    @forelse($sensors as $sensor)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td style="padding: 14px 20px;">
                                <span style="font-weight: 500; color: var(--text-primary); font-size: 13px;">
                                    {{ $sensor->nama_sensor }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span
                                    style="
                font-family: var(--font-mono);
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                padding: 3px 10px;
                border-radius: 999px;
                background: var(--emerald-glow);
                color: var(--emerald-bright);
                border: 1px solid var(--emerald-border);
            ">
                                    {{ $sensor->type }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span
                                    style="font-family: var(--font-mono); font-size: 13px; font-weight: 600; color: var(--cyan-bright);">
                                    {{ $sensor->data }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 13px; color: var(--text-secondary);">
                                    {{ $sensor->value }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-muted);">
                                    {{ $sensor->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('sensor.edit', $sensor->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                                    <form action="{{ route('sensor.destroy', $sensor->id) }}" method="POST"
                                        style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 60px 20px; text-align: center;">
                                <p style="color: var(--text-muted);">Belum ada data sensor</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </article>

    {{-- ===== PAGINATION ===== --}}
    @if ($sensors instanceof \Illuminate\Pagination\LengthAwarePaginator && $sensors->hasPages())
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
                Menampilkan <span style="color: var(--text-primary); font-weight: 600;">{{ $sensors->firstItem() }}</span>
                –
                <span style="color: var(--text-primary); font-weight: 600;">{{ $sensors->lastItem() }}</span>
                dari
                <span style="color: var(--text-primary); font-weight: 600;">{{ $sensors->total() }}</span>
                sensor
            </p>
            <div style="display:flex; gap:4px;">
                {{ $sensors->links() }}
            </div>
        </div>
    @endif

@endsection
