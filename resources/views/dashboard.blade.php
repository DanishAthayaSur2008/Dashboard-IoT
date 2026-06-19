@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="content-header" style="
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    ">
        <div>
            <h1 class="greeting-text" style="margin: 0 0 4px 0;">
                Halo, <span>{{ auth()->user()->name ?? 'User' }}</span>
            </h1>
            <p class="greeting-subtitle" style="margin: 0; font-size: 13px; color: var(--text-muted);">
                SIoT Monitoring System &middot; ringkasan sistem hari ini
            </p>
        </div>
        <div id="mqtt-status" class="status-pill status-pill-offline">
            <span class="status-dot"></span>
            MQTT DISCONNECTED
        </div>
    </div>

    {{-- ===== STAT CARDS ROW ===== --}}
    <div style="
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    ">
        <div class="stat-card">
            <p class="stat-label">Temperature</p>
            <p class="stat-value"><span id="temperature-value">&mdash;</span><span class="stat-unit">&deg;C</span></p>
            <span id="temperature-status" class="stat-status stat-status-offline">
                <span class="status-dot"></span> OFFLINE
            </span>
        </div>

        <div class="stat-card">
            <p class="stat-label">Humidity</p>
            <p class="stat-value"><span id="humidity-value">&mdash;</span><span class="stat-unit">%</span></p>
            <span id="humidity-status" class="stat-status stat-status-offline">
                <span class="status-dot"></span> OFFLINE
            </span>
        </div>

        <div class="stat-card">
            <p class="stat-label">Servo angle</p>
            <p class="stat-value"><span id="servo-angle-value-display">90</span><span class="stat-unit">&deg;</span></p>
            <span class="stat-status stat-status-online">
                <span class="status-dot"></span> ACTIVE
            </span>
        </div>

        <div class="stat-card">
            <p class="stat-label">Device online</p>
            <p class="stat-value"><span id="device-online-count">0</span></p>
            <span id="footer-status" class="stat-status stat-status-offline">
                <span class="status-dot"></span> MQTT DISCONNECTED
            </span>
        </div>
    </div>

    {{-- ===== MAIN GRID: LEFT (controls) / RIGHT (devices + activity) ===== --}}
    <div style="
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 16px;
        align-items: start;
    ">

        {{-- ===== LEFT COLUMN ===== --}}
        <div style="display: flex; flex-direction: column; gap: 16px;">

            {{-- SERVO CONTROL CARD --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h3 class="panel-card-title">Kontrol servo</h3>
                    <span style="font-size: 12px; color: var(--text-muted);">via MQTT broker</span>
                </div>

                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
                    <input id="servo-angle-slider" type="range" min="0" max="180" value="90" step="1"
                        class="flat-slider" style="flex: 1;">
                    <span id="servo-angle-value" style="font-size: 16px; font-weight: 500; min-width: 40px; text-align: right;">90&deg;</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--text-muted);">
                    <span>0&deg;</span>
                    <span>90&deg;</span>
                    <span>180&deg;</span>
                </div>
            </div>

            {{-- LCD MESSAGE CARD --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h3 class="panel-card-title">Pesan LCD</h3>
                    <span style="font-size: 12px; color: var(--text-muted);">tampil di layar device</span>
                </div>

                <div id="lcd-preview" class="lcd-preview-box">
                    <span id="lcd-preview-text" style="opacity:0.4;">_ _ _ _ _ _ _ _</span>
                </div>

                <form id="lcd-form" style="display: flex; gap: 8px;">
                    @csrf
                    <input id="lcd-input" type="text" placeholder="Ketik pesan..." maxlength="100" class="flat-input"
                        style="flex: 1;">
                    <button type="submit" class="flat-btn flat-btn-primary">Kirim</button>
                </form>
            </div>

            {{-- DEVICE TABLE CARD --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h3 class="panel-card-title">Device terhubung</h3>
                    <span style="font-size: 12px; color: var(--text-muted);">terakhir: <span id="last-activity">belum ada</span></span>
                </div>

                <div style="overflow-x: auto;">
                    <table class="flat-table">
                        <thead>
                            <tr>
                                <th>Device ID</th>
                                <th>Status</th>
                                <th>Topic</th>
                                <th>Last activity</th>
                            </tr>
                        </thead>
                        <tbody id="device-table-body">
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 32px 16px; color: var(--text-muted);">
                                    Menunggu data device
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- ===== RIGHT COLUMN: RECENT ACTIVITY ===== --}}
        <div class="panel-card" style="height: fit-content;">
            <div class="panel-card-header">
                <h3 class="panel-card-title">Aktivitas terbaru</h3>
            </div>

            @if ($recentActivities && $recentActivities->count() > 0)
                <div style="display: flex; flex-direction: column;">
                    @foreach ($recentActivities as $activity)
                        <div class="activity-row">
                            <span class="activity-badge activity-badge-{{ $activity->type === 'device' ? 'device' : 'system' }}">
                                {{ $activity->type === 'device' ? 'D' : 'S' }}
                            </span>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                    <span style="font-size: 13px; font-weight: 500;">{{ $activity->title ?? 'Tanpa judul' }}</span>
                                    <span class="activity-type-tag">{{ ucfirst($activity->type) }}</span>
                                </div>
                                <p style="font-size: 12px; color: var(--text-muted); margin: 2px 0 4px 0; line-height: 1.5;">
                                    {{ $activity->description }}
                                </p>
                                <span style="font-size: 11px; color: var(--text-muted); opacity: 0.7;">
                                    {{ $activity->created_at }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 32px 16px; color: var(--text-muted); font-size: 13px;">
                    Belum ada aktivitas terbaru
                </div>
            @endif
        </div>

    </div>

    {{-- ===== STYLES ===== --}}
    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .status-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            animation: pulse 2s infinite;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-pill-online { background: rgba(46, 204, 113, 0.12); color: #2ecc71; }
        .status-pill-offline { background: rgba(231, 76, 60, 0.12); color: #e74c3c; }

        .stat-card {
            background: var(--bg-secondary, rgba(255,255,255,0.03));
            border: 1px solid var(--border-color, rgba(255,255,255,0.08));
            border-radius: 12px;
            padding: 16px;
        }
        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            margin: 0 0 6px 0;
        }
        .stat-value {
            font-size: 26px;
            font-weight: 600;
            margin: 0 0 8px 0;
            color: var(--text-primary);
        }
        .stat-unit {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            margin-left: 2px;
        }
        .stat-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .stat-status-online { color: #2ecc71; }
        .stat-status-offline { color: #e74c3c; }

        .panel-card {
            background: var(--bg-secondary, rgba(255,255,255,0.03));
            border: 1px solid var(--border-color, rgba(255,255,255,0.08));
            border-radius: 12px;
            padding: 20px;
        }
        .panel-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 16px;
        }
        .panel-card-title {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .flat-slider {
            -webkit-appearance: none;
            appearance: none;
            height: 4px;
            border-radius: 2px;
            background: var(--border-color, rgba(255,255,255,0.15));
            outline: none;
        }
        .flat-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--primary, #3498db);
            cursor: pointer;
        }
        .flat-slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--primary, #3498db);
            cursor: pointer;
            border: none;
        }

        .lcd-preview-box {
            padding: 12px 16px;
            margin-bottom: 12px;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--border-color, rgba(255,255,255,0.08));
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: var(--text-secondary);
            text-align: center;
            letter-spacing: 0.08em;
        }

        .flat-input {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color, rgba(255,255,255,0.15));
            background: transparent;
            color: var(--text-primary);
            font-size: 13px;
            outline: none;
        }
        .flat-input:focus {
            border-color: var(--primary, #3498db);
        }

        .flat-btn {
            padding: 8px 18px;
            border-radius: 8px;
            border: 1px solid var(--border-color, rgba(255,255,255,0.15));
            background: transparent;
            color: var(--text-primary);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
        }
        .flat-btn-primary {
            background: var(--primary, #3498db);
            border-color: var(--primary, #3498db);
            color: #fff;
        }

        .flat-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .flat-table thead th {
            text-align: left;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color, rgba(255,255,255,0.08));
            white-space: nowrap;
        }
        .flat-table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color, rgba(255,255,255,0.05));
            color: var(--text-secondary);
        }
        .flat-table tbody tr:last-child td {
            border-bottom: none;
        }

        .device-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .device-status-online { background: rgba(46, 204, 113, 0.12); color: #2ecc71; }
        .device-status-offline { background: rgba(231, 76, 60, 0.12); color: #e74c3c; }

        .activity-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            border-top: 1px solid var(--border-color, rgba(255,255,255,0.06));
        }
        .activity-row:first-child {
            border-top: none;
            padding-top: 0;
        }
        .activity-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }
        .activity-badge-device { background: rgba(52, 152, 219, 0.12); color: #3498db; }
        .activity-badge-system { background: rgba(46, 204, 113, 0.12); color: #2ecc71; }
        .activity-type-tag {
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 2px 8px;
            border-radius: 6px;
            background: var(--bg-secondary, rgba(255,255,255,0.06));
            color: var(--text-muted);
            white-space: nowrap;
        }
    </style>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ============================================
               SERVO SLIDER
            ============================================ */
            const servoSlider = document.getElementById('servo-angle-slider');
            const servoValue = document.getElementById('servo-angle-value');
            const servoValueDisplay = document.getElementById('servo-angle-value-display');
            const currentRole = '{{ auth()->user()->role ?? 'user' }}';
            const isAdmin = currentRole === 'admin';

            if (servoSlider && servoValue) {
                if (!isAdmin) {
                    servoSlider.disabled = true;
                    servoSlider.style.opacity = '0.4';
                    servoSlider.style.cursor = 'not-allowed';
                } else {
                    let debounceTimer = null;
                    let lastSentAngle = null;

                    const sendAngle = async (angle) => {
                        if (lastSentAngle === angle) return;
                        lastSentAngle = angle;
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                        try {
                            const res = await fetch('/servo/send', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrf
                                },
                                body: JSON.stringify({
                                    angle
                                })
                            });
                            if (!res.ok) {
                                const r = await res.json().catch(() => ({}));
                                console.error('Servo error:', r.message);
                            }
                        } catch (e) {
                            console.error('Servo fetch error:', e);
                        }
                    };

                    servoSlider.addEventListener('input', (e) => {
                        const angle = Number(e.target.value);
                        servoValue.innerText = angle + '\u00B0';
                        if (servoValueDisplay) servoValueDisplay.innerText = angle;
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(() => sendAngle(angle), 300);
                    });
                }
            }

            /* ============================================
               LCD FORM
            ============================================ */
            const lcdForm = document.getElementById('lcd-form');
            const lcdInput = document.getElementById('lcd-input');
            const lcdPreview = document.getElementById('lcd-preview-text');

            if (lcdInput && lcdPreview) {
                lcdInput.addEventListener('input', () => {
                    lcdPreview.style.opacity = lcdInput.value ? '1' : '0.4';
                    lcdPreview.innerText = lcdInput.value || '_ _ _ _ _ _ _ _';
                });
            }

            if (lcdForm && lcdInput) {
                lcdForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const message = lcdInput.value.trim();
                    if (!message) return;

                    const btn = lcdForm.querySelector('button[type="submit"]');
                    btn.disabled = true;
                    btn.textContent = 'Mengirim...';

                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                        const res = await fetch('/lcd/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf
                            },
                            body: JSON.stringify({
                                message
                            })
                        });
                        const result = await res.json();
                        if (res.ok) {
                            lcdInput.value = '';
                            lcdPreview.innerText = '_ _ _ _ _ _ _ _';
                            lcdPreview.style.opacity = '0.4';
                            console.log('LCD sent:', result.message);
                        } else {
                            alert(result.message || 'Gagal kirim pesan LCD');
                        }
                    } catch (err) {
                        console.error('LCD error:', err);
                        alert('Error koneksi ke server');
                    } finally {
                        btn.disabled = false;
                        btn.textContent = 'Kirim';
                    }
                });
            }

        });

        /* ============================================
           REALTIME FETCH
        ============================================ */
        async function fetchRealtimeData() {
            try {
                const res = await fetch('/dashboard/realtime');
                const data = await res.json();

                /* TEMPERATURE */
                const tempVal = document.getElementById('temperature-value');
                const tempStatus = document.getElementById('temperature-status');
                if (data.temperature) {
                    tempVal.innerText = data.temperature.data;
                    tempStatus.innerHTML = '<span class="status-dot"></span> ONLINE';
                    tempStatus.className = 'stat-status stat-status-online';
                } else {
                    tempVal.innerText = '\u2014';
                    tempStatus.innerHTML = '<span class="status-dot"></span> OFFLINE';
                    tempStatus.className = 'stat-status stat-status-offline';
                }

                /* HUMIDITY */
                const humVal = document.getElementById('humidity-value');
                const humStatus = document.getElementById('humidity-status');
                if (data.humidity) {
                    humVal.innerText = data.humidity.data;
                    humStatus.innerHTML = '<span class="status-dot"></span> ONLINE';
                    humStatus.className = 'stat-status stat-status-online';
                } else {
                    humVal.innerText = '\u2014';
                    humStatus.innerHTML = '<span class="status-dot"></span> OFFLINE';
                    humStatus.className = 'stat-status stat-status-offline';
                }

                /* MQTT STATUS */
                const mqttEl = document.getElementById('mqtt-status');
                const footerEl = document.getElementById('footer-status');
                const deviceCountEl = document.getElementById('device-online-count');
                const onlineCount = data.devices?.filter(d => d.status === 'online').length ?? 0;
                const hasOnline = onlineCount > 0;

                if (deviceCountEl) deviceCountEl.innerText = onlineCount;

                if (hasOnline) {
                    mqttEl.innerHTML = '<span class="status-dot"></span> MQTT CONNECTED';
                    mqttEl.className = 'status-pill status-pill-online';
                    footerEl.innerHTML = '<span class="status-dot"></span> MQTT CONNECTED';
                    footerEl.className = 'stat-status stat-status-online';
                } else {
                    mqttEl.innerHTML = '<span class="status-dot"></span> MQTT DISCONNECTED';
                    mqttEl.className = 'status-pill status-pill-offline';
                    footerEl.innerHTML = '<span class="status-dot"></span> MQTT DISCONNECTED';
                    footerEl.className = 'stat-status stat-status-offline';
                }

                /* DEVICE TABLE */
                const tbody = document.getElementById('device-table-body');
                tbody.innerHTML = '';

                if (!data.devices || data.devices.length === 0) {
                    tbody.innerHTML = `<tr>
                <td colspan="4" style="text-align:center; color: var(--text-muted); padding: 32px 16px; font-family: var(--font-mono); font-size:12px;">
                    Tidak ada device yang terhubung
                </td>
            </tr>`;
                    return;
                }

                data.devices.forEach(device => {
                    const isOnline = device.status === 'online';
                    tbody.innerHTML += `
                <tr>
                    <td style="font-family:var(--font-mono); font-size:13px; color:var(--cyan-bright);">
                        ${device.serial_number}
                    </td>
                    <td>
                        <span class="device-status-badge ${isOnline ? 'device-status-online' : 'device-status-offline'}">
                            <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                            ${device.status.toUpperCase()}
                        </span>
                    </td>
                    <td style="font-family:var(--font-mono); font-size:13px;">${device.topic ?? '\u2014'}</td>
                    <td style="font-family:var(--font-mono); font-size:12px; color:var(--text-muted);">${device.updated_at}</td>
                </tr>
            `;
                });

                /* LAST ACTIVITY */
                const lastActivity = document.getElementById('last-activity');
                if (data.devices?.length > 0) {
                    lastActivity.innerText = `${data.devices[0].serial_number}`;
                }

            } catch (err) {
                console.error('Realtime fetch error:', err);
            }
        }

        fetchRealtimeData();
        setInterval(fetchRealtimeData, 1000);
    </script>
@endpush
