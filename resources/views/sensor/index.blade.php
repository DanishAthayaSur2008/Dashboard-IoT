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
                    Tambah Sensor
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

    {{-- ===== SENSOR TABLE CARD ===== --}}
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
                ">📡</div>
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary);">Daftar Sensor</div>
                    <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">
                        @php
                            $totalSensors = $sensors instanceof \Illuminate\Pagination\LengthAwarePaginator
                                ? $sensors->total()
                                : $sensors->count();
                        @endphp
                        {{ $totalSensors }} sensor terdaftar
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle);">
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Nama Sensor</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Tipe</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Data</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Value</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Dibuat</th>
                        <th style="padding: 12px 20px; text-align: right; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted);">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sensors as $sensor)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td style="padding: 14px 20px;">
                                <span style="font-weight: 500; color: var(--text-primary); font-size: 13px;">
                                    {{ $sensor->nama_sensor }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span style="
                                    font-family: var(--font-mono); font-size: 11px; font-weight: 600; text-transform: uppercase;
                                    padding: 3px 10px; border-radius: 999px;
                                    background: var(--emerald-glow); color: var(--emerald-bright); border: 1px solid var(--emerald-border);
                                ">
                                    {{ $sensor->type }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                <span style="font-family: var(--font-mono); font-size: 13px; font-weight: 600; color: var(--cyan-bright);">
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
                                    {{ $sensor->created_at ? $sensor->created_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </td>
                            <td style="padding: 14px 20px; text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <button type="button" class="btn btn-ghost btn-sm" style="padding: 4px 8px; font-size: 12px;"
                                        onclick='openEditModal(@json($sensor))'>
                                        Edit
                                    </button>
                                    <form action="{{ route('sensor.destroy', $sensor->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 12px;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 60px 20px; text-align: center;">
                                <p style="color: var(--text-muted); margin: 0;">Belum ada data sensor</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </article>

    {{-- ===== PAGINATION ===== --}}
    @if ($sensors instanceof \Illuminate\Pagination\LengthAwarePaginator && $sensors->hasPages())
        <div style="
            margin-top: var(--space-3, 20px); padding: 14px 20px; background: var(--bg-card);
            border: 1px solid var(--border-subtle); border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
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


    {{-- ======================================================= --}}
    {{-- ================ MODAL POP-UP SYSTEMS ================= --}}
    {{-- ======================================================= --}}

    {{-- ===== 1. MODAL CREATE ===== --}}
    <div id="modalCreate" class="modal-overlay">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-subtle); background: var(--bg-surface); display: flex; align-items: center; gap: 12px; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: var(--radius-md); background: var(--cyan-glow); border: 1px solid var(--cyan-border); display: flex; align-items: center; justify-content: center; font-size: 16px;">📡</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Form Sensor</div>
                        <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">Isi data sensor dengan lengkap</div>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeCreateModal()">&times;</button>
            </div>

            {{-- Modal Body Form --}}
            <form action="{{ route('sensor.store') }}" method="POST" style="padding: 24px 20px;">
                @csrf

                {{-- Nama Sensor --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Nama Sensor <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" name="nama_sensor" value="{{ old('nama_sensor') }}" class="form-input" placeholder="Contoh: Sensor Suhu Ruang Server" required>
                </div>

                {{-- Type Sensor --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Tipe Sensor <span style="color: var(--danger);">*</span>
                    </label>
                    <select name="type" class="form-input" required>
                        <option value="">Pilih tipe sensor</option>
                        <option value="temperature" {{ old('type') == 'temperature' ? 'selected' : '' }}>🌡️ Temperature (Suhu)</option>
                        <option value="humidity" {{ old('type') == 'humidity' ? 'selected' : '' }}>💧 Humidity (Kelembapan)</option>
                        <option value="light" {{ old('type') == 'light' ? 'selected' : '' }}>💡 Light (Cahaya)</option>
                        <option value="motion" {{ old('type') == 'motion' ? 'selected' : '' }}>🏃 Motion (Gerak)</option>
                        <option value="gas" {{ old('type') == 'gas' ? 'selected' : '' }}>💨 Gas</option>
                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>📡 Other (Lainnya)</option>
                    </select>
                </div>

                {{-- Data --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Data <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" name="data" value="{{ old('data') }}" class="form-input" placeholder="Contoh: 25.5" required>
                </div>

                {{-- Value --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Value <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" name="value" value="{{ old('value') }}" class="form-input" placeholder="Contoh: °C" required>
                </div>

                {{-- Form Actions --}}
                <div style="padding-top: 20px; border-top: 1px solid var(--border-subtle); display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-ghost" onclick="closeCreateModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Sensor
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
                    <div style="width: 36px; height: 36px; border-radius: var(--radius-md); background: var(--cyan-glow); border: 1px solid var(--cyan-border); display: flex; align-items: center; justify-content: center; font-size: 16px;">📡</div>
                    <div>
                        <div style="font-size: 15px; font-weight: 600; color: var(--text-primary);">Edit Sensor</div>
                        <div style="font-size: 11px; color: var(--text-muted); font-family: var(--font-mono);">Update informasi sensor</div>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeEditModal()">&times;</button>
            </div>

            {{-- Modal Body Form --}}
            <form id="formEditSensor" method="POST" style="padding: 24px 20px;">
                @csrf
                @method('PUT')

                {{-- Nama Sensor --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Nama Sensor <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" id="edit_nama_sensor" name="nama_sensor" class="form-input" placeholder="Contoh: Sensor Suhu Ruang Server" required>
                </div>

                {{-- Type Sensor --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Tipe Sensor <span style="color: var(--danger);">*</span>
                    </label>
                    <select id="edit_type" name="type" class="form-input" required>
                        <option value="">Pilih tipe sensor</option>
                        <option value="temperature">🌡️ Temperature (Suhu)</option>
                        <option value="humidity">💧 Humidity (Kelembapan)</option>
                        <option value="light">💡 Light (Cahaya)</option>
                        <option value="motion">🏃 Motion (Gerak)</option>
                        <option value="gas">💨 Gas</option>
                        <option value="other">📡 Other (Lainnya)</option>
                    </select>
                </div>

                {{-- Data --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Data <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" id="edit_data" name="data" class="form-input" placeholder="Contoh: 25.5" required>
                </div>

                {{-- Value --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Value <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" id="edit_value" name="value" class="form-input" placeholder="Contoh: °C" required>
                </div>

                {{-- Form Actions --}}
                <div style="padding-top: 20px; border-top: 1px solid var(--border-subtle); display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Update Sensor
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
        .modal-overlay.is-open .modal-content form > div:nth-child(4) { animation-delay: 0.36s; }
        .modal-overlay.is-open .modal-content form > div:nth-child(5) { animation-delay: 0.43s; }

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
            // Trigger reflow agar transition berjalan
            void modal.offsetWidth;
            modal.classList.add('is-open');
            document.body.classList.add('modal-open');
        }

        function closeCreateModal() {
            const modal = document.getElementById('modalCreate');
            modal.classList.remove('is-open');
            document.body.classList.remove('modal-open');
            // Tunggu animasi selesai baru sembunyikan
            setTimeout(() => {
                if (!modal.classList.contains('is-open')) {
                    modal.style.display = 'none';
                }
            }, 400);
        }

        // ===== Edit Modal Functions =====
        function openEditModal(sensor) {
            // Set action URL form secara dinamis berdasarkan ID sensor
            const form = document.getElementById('formEditSensor');
            form.action = `/sensor/${sensor.id}`;

            // Isi nilai input modal dengan data sensor yang dipilih
            document.getElementById('edit_nama_sensor').value = sensor.nama_sensor || '';
            document.getElementById('edit_type').value = sensor.type || '';
            document.getElementById('edit_data').value = sensor.data || '';
            document.getElementById('edit_value').value = sensor.value || '';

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
    </script>

@endsection
