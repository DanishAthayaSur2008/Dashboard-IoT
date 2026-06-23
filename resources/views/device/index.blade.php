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
            <div style="display: flex; gap: 8px;">
                <a href="/" class="btn btn-ghost">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Home
                </a>
                <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Device
                </button>
            </div>
        </div>
    </div>

    {{-- ===== ALERT SUCCESS ===== --}}
    @if (session('success'))
        <div class="alert alert-success" style="
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            margin-bottom: var(--space-3, 20px);
            border-radius: var(--radius-md);
            background: var(--emerald-glow);
            border: 1px solid var(--emerald-border);
            color: var(--emerald-bright);
            font-size: 14px;
        ">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- ===== DEVICE TABLE CARD ===== --}}
    <article class="card" style="padding: 0; overflow: hidden;">

        {{-- Table Header --}}
        <div style="
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-surface);
        ">
            <div style="display:flex; align-items:center; gap:10px;">
                <div style="
                    width: 32px; height: 32px;
                    border-radius: var(--radius-md);
                    background: var(--cyan-glow);
                    border: 1px solid var(--cyan-border);
                    display: flex; align-items: center; justify-content: center;
                    font-size: 15px;
                ">📟</div>
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Daftar Perangkat</div>
                    <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                        @php
                            $totalDevices = $devices instanceof \Illuminate\Pagination\LengthAwarePaginator
                                ? $devices->total()
                                : $devices->count();
                        @endphp
                        {{ $totalDevices }} device terdaftar
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle);">
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); white-space: nowrap;">Serial Number</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); white-space: nowrap;">Topic</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); white-space: nowrap;">Dibuat</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); white-space: nowrap;">Diupdate</th>
                        <th style="padding: 12px 20px; text-align: right; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $device)
                        <tr style="border-bottom: 1px solid var(--border-subtle); transition: background 0.15s ease;"
                            onmouseover="this.style.background='var(--bg-surface)'"
                            onmouseout="this.style.background='transparent'">

                            {{-- Serial Number --}}
                            <td style="padding: 14px 20px;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width: 28px; height: 28px; border-radius: var(--radius-sm); background: var(--cyan-glow); border: 1px solid var(--cyan-border); display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0;">🔌</div>
                                    <span style="font-family: var(--font-mono); font-size: 13px; font-weight: 600; color: var(--cyan-bright); background: var(--cyan-glow); padding: 3px 10px; border-radius: 999px; border: 1px solid var(--cyan-border); display: inline-block;">
                                        {{ $device->serial_number }}
                                    </span>
                                </div>
                            </td>

                            {{-- Topic --}}
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-secondary); background: var(--bg-surface); padding: 4px 10px; border-radius: var(--radius-sm); border: 1px solid var(--border-subtle); display: inline-block;">
                                    {{ $device->topic }}
                                </span>
                            </td>

                            {{-- Created At --}}
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-muted);">
                                    {{ $device->created_at ? $device->created_at->format('d M Y') : '-' }}
                                </span>
                                <div style="font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); opacity: 0.7; margin-top:2px;">
                                    {{ $device->created_at ? $device->created_at->format('H:i:s') : '' }}
                                </div>
                            </td>

                            {{-- Updated At --}}
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 12px; color: var(--text-muted);">
                                    {{ $device->updated_at ? $device->updated_at->format('d M Y') : '-' }}
                                </span>
                                <div style="font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); opacity: 0.7; margin-top:2px;">
                                    {{ $device->updated_at ? $device->updated_at->format('H:i:s') : '' }}
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <button type="button"
                                        class="btn btn-ghost btn-sm"
                                        style="padding: 4px 8px; font-size: 12px;"
                                        onclick='openEditModal(@json($device))'>
                                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:3px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </button>

                                    <form action="{{ route('device.destroy', $device->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus device ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 12px;">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:3px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
                                <div style="width: 64px; height: 64px; margin: 0 auto 16px; border-radius: var(--radius-lg); background: var(--bg-surface); border: 1px dashed var(--border-subtle); display: flex; align-items: center; justify-content: center;">
                                    <svg width="28" height="28" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24" style="opacity: 0.5;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                    </svg>
                                </div>
                                <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 4px; font-weight: 500;">Data device belum ada</p>
                                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 16px;">Mulai dengan menambahkan device pertama Anda</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openCreateModal()">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah Device Pertama
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    {{-- ===== PAGINATION ===== --}}
    @if ($devices instanceof \Illuminate\Pagination\LengthAwarePaginator && $devices->hasPages())
        <div style="
            margin-top: var(--space-3, 20px);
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


    {{-- ======================================================= --}}
    {{-- ================ MODAL POP-UP SYSTEMS ================= --}}
    {{-- ======================================================= --}}

    {{-- ===== 1. MODAL CREATE ===== --}}
    <div id="modalCreate" class="modal-overlay">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-subtle); background: var(--bg-surface); display: flex; align-items: center; gap: 12px; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: var(--radius-md); background: var(--cyan-glow); border: 1px solid var(--cyan-border); display: flex; align-items: center; justify-content: center; font-size: 16px;">📟</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Form Tambah Device</div>
                        <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">Isi data device dengan lengkap</div>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeCreateModal()">&times;</button>
            </div>

            {{-- Modal Body Form --}}
            <form action="{{ route('device.store') }}" method="POST" style="padding: 24px 20px;">
                @csrf

                {{-- Serial Number --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
                        Serial Number <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" name="serial_number" value="{{ old('serial_number') }}" class="form-input" placeholder="Contoh: DEV-001" required>
                    @if($errors->has('serial_number') && old('_method') !== 'PUT')
                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $errors->first('serial_number') }}
                        </div>
                    @endif
                </div>

                {{-- Topic --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        Topic MQTT <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" name="topic" value="{{ old('topic') }}" class="form-input" placeholder="Contoh: home/livingroom/sensor" required>
                    @if($errors->has('topic') && old('_method') !== 'PUT')
                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $errors->first('topic') }}
                        </div>
                    @endif
                </div>

                {{-- Form Actions --}}
                <div style="padding-top: 20px; border-top: 1px solid var(--border-subtle); display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-ghost" onclick="closeCreateModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Device
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ===== 2. MODAL EDIT ===== --}}
    <div id="modalEdit" class="modal-overlay">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-subtle); background: var(--bg-surface); display: flex; align-items: center; gap: 12px; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: var(--radius-md); background: var(--cyan-glow); border: 1px solid var(--cyan-border); display: flex; align-items: center; justify-content: center; font-size: 16px;">📟</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Form Edit Device</div>
                        <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">Update informasi device</div>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeEditModal()">&times;</button>
            </div>

            {{-- Modal Body Form --}}
            <form id="formEditDevice" method="POST" style="padding: 24px 20px;">
                @csrf
                @method('PUT')

                {{-- Serial Number --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
                        Serial Number <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" id="edit_serial_number" name="serial_number" class="form-input" placeholder="Contoh: DEV-001" required>
                    @if($errors->has('serial_number') && old('_method') === 'PUT')
                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $errors->first('serial_number') }}
                        </div>
                    @endif
                </div>

                {{-- Topic --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        Topic MQTT <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" id="edit_topic" name="topic" class="form-input" placeholder="Contoh: home/livingroom/sensor" required>
                    @if($errors->has('topic') && old('_method') === 'PUT')
                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; color: var(--danger);">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $errors->first('topic') }}
                        </div>
                    @endif
                </div>

                {{-- Form Actions --}}
                <div style="padding-top: 20px; border-top: 1px solid var(--border-subtle); display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Update Device
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ===== CSS Modal Animations ===== --}}
    <style>
        /* ===== Modal Overlay ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: background 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                        backdrop-filter 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                        -webkit-backdrop-filter 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-overlay.is-open {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(12px) saturate(120%);
            -webkit-backdrop-filter: blur(12px) saturate(120%);
        }

        /* ===== Modal Content ===== */
        .modal-content {
            width: 100%;
            max-width: 520px;
            padding: 0;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.85) translateY(20px);
            filter: blur(8px);
            transition: opacity 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                        transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                        filter 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            will-change: opacity, transform, filter;
        }

        .modal-overlay.is-open .modal-content {
            opacity: 1;
            transform: scale(1) translateY(0);
            filter: blur(0px);
        }

        /* ===== Close Button ===== */
        .modal-close-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 24px;
            line-height: 1;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close-btn:hover {
            background: var(--bg-surface);
            color: var(--text-primary);
            transform: rotate(90deg);
        }

        /* ===== Body Scroll Lock ===== */
        body.modal-open {
            overflow: hidden;
        }

        /* ===== Staggered Form Animation ===== */
        .modal-overlay.is-open .modal-content form > div {
            animation: slideUpFade 0.5s cubic-bezier(0.4, 0, 0.2, 1) backwards;
        }

        .modal-overlay.is-open .modal-content form > div:nth-child(1) { animation-delay: 0.15s; }
        .modal-overlay.is-open .modal-content form > div:nth-child(2) { animation-delay: 0.22s; }
        .modal-overlay.is-open .modal-content form > div:nth-child(3) { animation-delay: 0.29s; }

        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== Form Input Focus Enhancement ===== */
        .modal-content .form-input:focus {
            outline: none;
            border-color: var(--primary, var(--cyan-bright));
            box-shadow: 0 0 0 3px rgba(0, 200, 255, 0.15);
            transition: all 0.2s ease;
        }

        /* ===== Button Hover Effects in Modal ===== */
        .modal-content .btn {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-content .btn:hover {
            transform: translateY(-1px);
        }

        .modal-content .btn:active {
            transform: translateY(0);
        }
    </style>


    {{-- ===== JavaScript Modal Controller ===== --}}
    <script>
        // ===== Create Modal Functions =====
        function openCreateModal() {
            const modal = document.getElementById('modalCreate');
            modal.style.display = 'flex';
            void modal.offsetWidth;
            modal.classList.add('is-open');
            document.body.classList.add('modal-open');
        }

        function closeCreateModal() {
            const modal = document.getElementById('modalCreate');
            modal.classList.remove('is-open');
            document.body.classList.remove('modal-open');
            setTimeout(() => {
                if (!modal.classList.contains('is-open')) {
                    modal.style.display = 'none';
                }
            }, 400);
        }

        // ===== Edit Modal Functions =====
        function openEditModal(device) {
            // Set action URL form secara dinamis berdasarkan ID device
            const form = document.getElementById('formEditDevice');
            form.action = `/device/${device.id}`;

            // Isi nilai input modal dengan data device yang dipilih
            document.getElementById('edit_serial_number').value = device.serial_number || '';
            document.getElementById('edit_topic').value = device.topic || '';

            // Tampilkan modal edit
            const modal = document.getElementById('modalEdit');
            modal.style.display = 'flex';
            void modal.offsetWidth;
            modal.classList.add('is-open');
            document.body.classList.add('modal-open');
        }

        function closeEditModal() {
            const modal = document.getElementById('modalEdit');
            modal.classList.remove('is-open');
            document.body.classList.remove('modal-open');
            setTimeout(() => {
                if (!modal.classList.contains('is-open')) {
                    modal.style.display = 'none';
                }
            }, 400);
        }

        // ===== Menutup modal otomatis jika area luar modal diklik =====
        window.addEventListener('click', function(event) {
            const modalCreate = document.getElementById('modalCreate');
            const modalEdit = document.getElementById('modalEdit');
            if (event.target === modalCreate) closeCreateModal();
            if (event.target === modalEdit) closeEditModal();
        });

        // ===== Menutup modal dengan tombol ESC =====
        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modalCreate = document.getElementById('modalCreate');
                const modalEdit = document.getElementById('modalEdit');
                if (modalCreate.classList.contains('is-open')) closeCreateModal();
                if (modalEdit.classList.contains('is-open')) closeEditModal();
            }
        });

        // ===== AUTO-OPEN MODAL JIKA VALIDASI ERROR =====
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                @if (old('_method') === 'PUT')
                    // Error pada form edit - buka modal edit dan set action URL
                    const failedId = "{{ old('device_id') ?? request()->route('device') }}";
                    const form = document.getElementById('formEditDevice');
                    if (failedId && form) {
                        form.action = `/device/${failedId}`;
                    }
                    // Isi form dengan old input
                    document.getElementById('edit_serial_number').value = "{{ old('serial_number') }}";
                    document.getElementById('edit_topic').value = "{{ old('topic') }}";
                    openEditModal({ id: failedId });
                @else
                    // Error pada form create - buka modal create
                    openCreateModal();
                @endif
            @endif
        });
    </script>

@endsection
