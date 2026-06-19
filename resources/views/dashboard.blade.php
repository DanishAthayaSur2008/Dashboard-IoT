@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="content-header">
        <div>
            <h1 class="greeting-text">
                Halo, <span>{{ auth()->user()->name ?? 'User' }}</span> 👋
            </h1>
            <p class="greeting-subtitle">
                &gt;_ SIoT Monitoring System · Real-time IoT Dashboard
            </p>
        </div>
    </div>

    {{-- ===== DEVICE MONITOR TABLE ===== --}}
    <section style="margin-bottom: 24px;">

        {{-- Section Header --}}
        <div
            style="
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    ">
            <div
                style="
            width: 4px;
            height: 28px;
            background: linear-gradient(180deg, var(--cyan-bright), var(--primary));
            border-radius: 2px;
        ">
            </div>
            <div style="flex: 1;">
                <h2
                    style="
                font-size: 20px;
                font-weight: 800;
                color: var(--text-primary);
                margin: 0 0 4px 0;
                letter-spacing: -0.02em;
            ">
                    Device Connected</h2>
                <p
                    style="
                font-size: 12px;
                color: var(--text-muted);
                margin: 0;
                font-family: 'Courier New', monospace;
                letter-spacing: 0.05em;
            ">
                    Monitoring device yang terhubung via MQTT broker
                </p>
            </div>
            <div id="mqtt-status"
                style="
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
            backdrop-filter: blur(10px);
        ">
                <span
                    style="
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: currentColor;
                animation: pulse 2s infinite;
            "></span>
                MQTT DISCONNECTED
            </div>
        </div>

        {{-- Table Container --}}
        <div
            style="
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.05), rgba(46, 204, 113, 0.03));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(52, 152, 219, 0.15);
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(52, 152, 219, 0.08);
    ">

            {{-- Table --}}
            <table
                style="
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        ">
                <thead>
                    <tr
                        style="
                    background: rgba(52, 152, 219, 0.08);
                    border-bottom: 1px solid rgba(52, 152, 219, 0.2);
                ">
                        <th
                            style="
                        padding: 16px 20px;
                        text-align: left;
                        font-size: 10px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.15em;
                        color: rgba(52, 152, 219, 0.8);
                        font-family: 'Courier New', monospace;
                        white-space: nowrap;
                    ">
                            Device ID</th>
                        <th
                            style="
                        padding: 16px 20px;
                        text-align: left;
                        font-size: 10px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.15em;
                        color: rgba(52, 152, 219, 0.8);
                        font-family: 'Courier New', monospace;
                        white-space: nowrap;
                    ">
                            Status</th>
                        <th
                            style="
                        padding: 16px 20px;
                        text-align: left;
                        font-size: 10px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.15em;
                        color: rgba(52, 152, 219, 0.8);
                        font-family: 'Courier New', monospace;
                        white-space: nowrap;
                    ">
                            Topic</th>
                        <th
                            style="
                        padding: 16px 20px;
                        text-align: left;
                        font-size: 10px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.15em;
                        color: rgba(52, 152, 219, 0.8);
                        font-family: 'Courier New', monospace;
                        white-space: nowrap;
                    ">
                            Last Activity</th>
                    </tr>
                </thead>
                <tbody id="device-table-body">
                    <tr>
                        <td colspan="4"
                            style="
                        text-align: center;
                        padding: 60px 20px;
                        background: rgba(255, 255, 255, 0.02);
                    ">
                            <div
                                style="
                            width: 64px;
                            height: 64px;
                            margin: 0 auto 16px;
                            border-radius: 16px;
                            background: rgba(52, 152, 219, 0.1);
                            border: 1px dashed rgba(52, 152, 219, 0.3);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 28px;
                            opacity: 0.6;
                        ">
                                📡</div>
                            <p
                                style="
                            font-family: 'Courier New', monospace;
                            font-size: 13px;
                            color: var(--text-muted);
                            margin: 0;
                            letter-spacing: 0.05em;
                        ">
                                — Menunggu data device —
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- Footer --}}
            <div
                style="
            padding: 16px 20px;
            border-top: 1px solid rgba(52, 152, 219, 0.15);
            background: rgba(52, 152, 219, 0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        ">
                <div style="flex: 1;">
                    <p
                        style="
                    font-size: 11px;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.1em;
                    color: rgba(52, 152, 219, 0.7);
                    margin: 0 0 4px 0;
                    font-family: 'Courier New', monospace;
                ">
                        Last Device Activity</p>
                    <span id="last-activity"
                        style="
                    font-size: 13px;
                    color: var(--text-secondary);
                    font-family: 'Courier New', monospace;
                    letter-spacing: 0.02em;
                ">
                        Belum ada device yang terhubung
                    </span>
                </div>
                <div id="footer-status"
                    style="
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6px 14px;
                border-radius: 10px;
                font-size: 10px;
                font-weight: 700;
                font-family: 'Courier New', monospace;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                background: rgba(231, 76, 60, 0.15);
                color: #e74c3c;
                border: 1px solid rgba(231, 76, 60, 0.3);
            ">
                    <span
                        style="
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    background: currentColor;
                    animation: pulse 2s infinite;
                "></span>
                    MQTT DISCONNECTED
                </div>
            </div>

        </div>

    </section>

    {{-- Pulse Animation --}}
    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>

    {{-- ===== MAIN DASHBOARD GRID ===== --}}
    <div style="
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    padding: 0;
">

        {{-- ===== LEFT COLUMN: IOT MONITORING PANEL ===== --}}
        <section class="section" style="margin: 0;">

            <div
                style="
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        ">
                <div
                    style="
                width: 4px;
                height: 28px;
                background: linear-gradient(180deg, var(--cyan-bright), var(--primary));
                border-radius: 2px;
            ">
                </div>
                <h2
                    style="
                font-size: 20px;
                font-weight: 800;
                color: var(--text-primary);
                margin: 0;
                letter-spacing: -0.02em;
            ">
                    IoT Monitoring Panel</h2>
            </div>

            <div
                style="
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        ">

                {{-- SUHU --}}
                <article
                    style="
                position: relative;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(135deg, rgba(255, 107, 107, 0.08), rgba(255, 107, 107, 0.02));
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 107, 107, 0.2);
                box-shadow: 0 8px 32px rgba(255, 107, 107, 0.1);
                overflow: hidden;
                transition: all 0.3s ease;
            "
                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(255, 107, 107, 0.2)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(255, 107, 107, 0.1)';">

                    {{-- Background decoration --}}
                    <div
                        style="
                    position: absolute;
                    top: -20px;
                    right: -20px;
                    width: 100px;
                    height: 100px;
                    background: radial-gradient(circle, rgba(255, 107, 107, 0.3), transparent);
                    border-radius: 50%;
                    filter: blur(30px);
                ">
                    </div>

                    <div style="position: relative; z-index: 1;">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <div
                                style="
                            width: 48px;
                            height: 48px;
                            border-radius: 14px;
                            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 24px;
                            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
                        ">
                                🌡️</div>
                            <div id="temperature-status"
                                style="
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 10px;
                            border-radius: 999px;
                            font-size: 10px;
                            font-weight: 700;
                            font-family: 'Courier New', monospace;
                            text-transform: uppercase;
                            letter-spacing: 0.1em;
                            background: rgba(255, 107, 107, 0.15);
                            color: #ff6b6b;
                            border: 1px solid rgba(255, 107, 107, 0.3);
                        ">
                                <span
                                    style="
                                width: 6px;
                                height: 6px;
                                border-radius: 50%;
                                background: currentColor;
                                animation: pulse 2s infinite;
                            "></span>
                                OFFLINE
                            </div>
                        </div>

                        <div style="margin-bottom: 8px;">
                            <span
                                style="
                            font-size: 11px;
                            font-weight: 600;
                            text-transform: uppercase;
                            letter-spacing: 0.15em;
                            color: rgba(255, 107, 107, 0.8);
                            font-family: 'Courier New', monospace;
                        ">Temperature</span>
                        </div>

                        <div
                            style="
                        display: flex;
                        align-items: baseline;
                        gap: 4px;
                        margin-bottom: 12px;
                    ">
                            <span id="temperature-value"
                                style="
                            font-size: 48px;
                            font-weight: 900;
                            color: var(--text-primary);
                            line-height: 1;
                            letter-spacing: -0.03em;
                            font-family: 'Arial Black', sans-serif;
                        ">—</span>
                            <span
                                style="
                            font-size: 20px;
                            font-weight: 600;
                            color: rgba(255, 107, 107, 0.7);
                            font-family: 'Courier New', monospace;
                        ">°C</span>
                        </div>

                        <p
                            style="
                        font-size: 12px;
                        color: var(--text-muted);
                        margin: 0;
                        line-height: 1.5;
                    ">
                            Sensor membaca temperatur realtime dari MQTT broker.</p>
                    </div>
                </article>

                {{-- KELEMBAPAN --}}
                <article
                    style="
                position: relative;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(135deg, rgba(52, 152, 219, 0.08), rgba(52, 152, 219, 0.02));
                backdrop-filter: blur(10px);
                border: 1px solid rgba(52, 152, 219, 0.2);
                box-shadow: 0 8px 32px rgba(52, 152, 219, 0.1);
                overflow: hidden;
                transition: all 0.3s ease;
            "
                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(52, 152, 219, 0.2)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(52, 152, 219, 0.1)';">

                    <div
                        style="
                    position: absolute;
                    top: -20px;
                    right: -20px;
                    width: 100px;
                    height: 100px;
                    background: radial-gradient(circle, rgba(52, 152, 219, 0.3), transparent);
                    border-radius: 50%;
                    filter: blur(30px);
                ">
                    </div>

                    <div style="position: relative; z-index: 1;">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <div
                                style="
                            width: 48px;
                            height: 48px;
                            border-radius: 14px;
                            background: linear-gradient(135deg, #3498db, #2980b9);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 24px;
                            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
                        ">
                                💧</div>
                            <div id="humidity-status"
                                style="
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 10px;
                            border-radius: 999px;
                            font-size: 10px;
                            font-weight: 700;
                            font-family: 'Courier New', monospace;
                            text-transform: uppercase;
                            letter-spacing: 0.1em;
                            background: rgba(52, 152, 219, 0.15);
                            color: #3498db;
                            border: 1px solid rgba(52, 152, 219, 0.3);
                        ">
                                <span
                                    style="
                                width: 6px;
                                height: 6px;
                                border-radius: 50%;
                                background: currentColor;
                                animation: pulse 2s infinite;
                            "></span>
                                OFFLINE
                            </div>
                        </div>

                        <div style="margin-bottom: 8px;">
                            <span
                                style="
                            font-size: 11px;
                            font-weight: 600;
                            text-transform: uppercase;
                            letter-spacing: 0.15em;
                            color: rgba(52, 152, 219, 0.8);
                            font-family: 'Courier New', monospace;
                        ">Humidity</span>
                        </div>

                        <div
                            style="
                        display: flex;
                        align-items: baseline;
                        gap: 4px;
                        margin-bottom: 12px;
                    ">
                            <span id="humidity-value"
                                style="
                            font-size: 48px;
                            font-weight: 900;
                            color: var(--text-primary);
                            line-height: 1;
                            letter-spacing: -0.03em;
                            font-family: 'Arial Black', sans-serif;
                        ">—</span>
                            <span
                                style="
                            font-size: 20px;
                            font-weight: 600;
                            color: rgba(52, 152, 219, 0.7);
                            font-family: 'Courier New', monospace;
                        ">%</span>
                        </div>

                        <p
                            style="
                        font-size: 12px;
                        color: var(--text-muted);
                        margin: 0;
                        line-height: 1.5;
                    ">
                            Monitoring kelembapan ruangan berbasis sensor DHT.</p>
                    </div>
                </article>

                {{-- SERVO CONTROL --}}
                <article
                    style="
                position: relative;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(135deg, rgba(155, 89, 182, 0.08), rgba(155, 89, 182, 0.02));
                backdrop-filter: blur(10px);
                border: 1px solid rgba(155, 89, 182, 0.2);
                box-shadow: 0 8px 32px rgba(155, 89, 182, 0.1);
                overflow: hidden;
                transition: all 0.3s ease;
            "
                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(155, 89, 182, 0.2)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(155, 89, 182, 0.1)';">

                    <div
                        style="
                    position: absolute;
                    top: -20px;
                    right: -20px;
                    width: 100px;
                    height: 100px;
                    background: radial-gradient(circle, rgba(155, 89, 182, 0.3), transparent);
                    border-radius: 50%;
                    filter: blur(30px);
                ">
                    </div>

                    <div style="position: relative; z-index: 1;">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <div
                                style="
                            width: 48px;
                            height: 48px;
                            border-radius: 14px;
                            background: linear-gradient(135deg, #9b59b6, #8e44ad);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 24px;
                            box-shadow: 0 4px 12px rgba(155, 89, 182, 0.4);
                        ">
                                ⚙️</div>
                            <div
                                style="
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 10px;
                            border-radius: 999px;
                            font-size: 10px;
                            font-weight: 700;
                            font-family: 'Courier New', monospace;
                            text-transform: uppercase;
                            letter-spacing: 0.1em;
                            background: rgba(46, 204, 113, 0.15);
                            color: #2ecc71;
                            border: 1px solid rgba(46, 204, 113, 0.3);
                        ">
                                <span
                                    style="
                                width: 6px;
                                height: 6px;
                                border-radius: 50%;
                                background: currentColor;
                                animation: pulse 2s infinite;
                            "></span>
                                ACTIVE
                            </div>
                        </div>

                        <div style="margin-bottom: 8px;">
                            <span
                                style="
                            font-size: 11px;
                            font-weight: 600;
                            text-transform: uppercase;
                            letter-spacing: 0.15em;
                            color: rgba(155, 89, 182, 0.8);
                            font-family: 'Courier New', monospace;
                        ">Servo
                                Angle</span>
                        </div>

                        <div
                            style="
                        display: flex;
                        align-items: baseline;
                        gap: 4px;
                        margin-bottom: 16px;
                    ">
                            <span id="servo-angle-value"
                                style="
                            font-size: 48px;
                            font-weight: 900;
                            color: var(--text-primary);
                            line-height: 1;
                            letter-spacing: -0.03em;
                            font-family: 'Arial Black', sans-serif;
                        ">90</span>
                            <span
                                style="
                            font-size: 20px;
                            font-weight: 600;
                            color: rgba(155, 89, 182, 0.7);
                            font-family: 'Courier New', monospace;
                        ">°</span>
                        </div>

                        <div style="padding: 4px 0 12px;">
                            <div
                                style="
                            display: flex;
                            justify-content: space-between;
                            margin-bottom: 8px;
                            font-size: 10px;
                            font-weight: 600;
                            color: rgba(155, 89, 182, 0.6);
                            font-family: 'Courier New', monospace;
                        ">
                                <span>0°</span>
                                <span>90°</span>
                                <span>180°</span>
                            </div>
                            <input id="servo-angle-slider" type="range" min="0" max="180" value="90"
                                step="1" class="servo-slider"
                                style="
                                width: 100%;
                                height: 6px;
                                border-radius: 3px;
                                background: rgba(155, 89, 182, 0.2);
                                outline: none;
                                -webkit-appearance: none;
                            ">
                        </div>

                        <p
                            style="
                        font-size: 12px;
                        color: var(--text-muted);
                        margin: 0;
                        line-height: 1.5;
                    ">
                            Kontrol sudut servo motor via MQTT broker.</p>
                    </div>
                </article>

                {{-- LCD MESSAGE --}}
                <article
                    style="
                position: relative;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(135deg, rgba(241, 196, 15, 0.08), rgba(241, 196, 15, 0.02));
                backdrop-filter: blur(10px);
                border: 1px solid rgba(241, 196, 15, 0.2);
                box-shadow: 0 8px 32px rgba(241, 196, 15, 0.1);
                overflow: hidden;
                transition: all 0.3s ease;
            "
                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(241, 196, 15, 0.2)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(241, 196, 15, 0.1)';">

                    <div
                        style="
                    position: absolute;
                    top: -20px;
                    right: -20px;
                    width: 100px;
                    height: 100px;
                    background: radial-gradient(circle, rgba(241, 196, 15, 0.3), transparent);
                    border-radius: 50%;
                    filter: blur(30px);
                ">
                    </div>

                    <div style="position: relative; z-index: 1;">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <div
                                style="
                            width: 48px;
                            height: 48px;
                            border-radius: 14px;
                            background: linear-gradient(135deg, #f1c40f, #f39c12);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 24px;
                            box-shadow: 0 4px 12px rgba(241, 196, 15, 0.4);
                        ">
                                🖥️</div>
                            <div
                                style="
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            padding: 4px 10px;
                            border-radius: 999px;
                            font-size: 10px;
                            font-weight: 700;
                            font-family: 'Courier New', monospace;
                            text-transform: uppercase;
                            letter-spacing: 0.1em;
                            background: rgba(46, 204, 113, 0.15);
                            color: #2ecc71;
                            border: 1px solid rgba(46, 204, 113, 0.3);
                        ">
                                <span
                                    style="
                                width: 6px;
                                height: 6px;
                                border-radius: 50%;
                                background: currentColor;
                                animation: pulse 2s infinite;
                            "></span>
                                READY
                            </div>
                        </div>

                        <div style="margin-bottom: 8px;">
                            <span
                                style="
                            font-size: 11px;
                            font-weight: 600;
                            text-transform: uppercase;
                            letter-spacing: 0.15em;
                            color: rgba(241, 196, 15, 0.8);
                            font-family: 'Courier New', monospace;
                        ">LCD
                                Display</span>
                        </div>

                        {{-- LCD preview --}}
                        <div id="lcd-preview"
                            style="
                        padding: 12px 16px;
                        margin-bottom: 12px;
                        border-radius: 10px;
                        background: rgba(0, 0, 0, 0.3);
                        border: 1px solid rgba(241, 196, 15, 0.3);
                        font-family: 'Courier New', monospace;
                        font-size: 14px;
                        color: #f1c40f;
                        text-align: center;
                        letter-spacing: 0.1em;
                    ">
                            <span id="lcd-preview-text" style="opacity:0.4;">_ _ _ _ _ _ _ _</span>
                        </div>

                        <form id="lcd-form" style="display: flex; gap: 8px;">
                            @csrf
                            <input id="lcd-input" type="text" placeholder="Ketik pesan..." maxlength="100"
                                style="
                                flex: 1;
                                padding: 8px 12px;
                                border-radius: 8px;
                                border: 1px solid rgba(241, 196, 15, 0.3);
                                background: rgba(241, 196, 15, 0.05);
                                color: var(--text-primary);
                                font-size: 13px;
                                outline: none;
                                transition: all 0.2s ease;
                            "
                                onfocus="this.style.borderColor='rgba(241, 196, 15, 0.6)'; this.style.background='rgba(241, 196, 15, 0.1)';"
                                onblur="this.style.borderColor='rgba(241, 196, 15, 0.3)'; this.style.background='rgba(241, 196, 15, 0.05)';">
                            <button type="submit" class="btn btn-primary"
                                style="
                            padding: 8px 16px;
                            border-radius: 8px;
                            background: linear-gradient(135deg, #f1c40f, #f39c12);
                            border: none;
                            color: white;
                            font-size: 12px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.2s ease;
                            white-space: nowrap;
                        "
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(241, 196, 15, 0.4)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                Kirim
                            </button>
                        </form>
                    </div>
                </article>

            </div>

        </section>

        {{-- ===== RIGHT COLUMN: RECENT ACTIVITY ===== --}}
        <section class="section" style="margin: 0;">

            <div
                style="
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        ">
                <div
                    style="
                width: 4px;
                height: 28px;
                background: linear-gradient(180deg, var(--emerald-bright), var(--cyan-bright));
                border-radius: 2px;
            ">
                </div>
                <h2
                    style="
                font-size: 20px;
                font-weight: 800;
                color: var(--text-primary);
                margin: 0;
                letter-spacing: -0.02em;
            ">
                    Recent Activity</h2>
            </div>

            <div
                style="
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.05), rgba(52, 152, 219, 0.05));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(46, 204, 113, 0.15);
            overflow: hidden;
        ">

                @if ($recentActivities && $recentActivities->count() > 0)
                    <ul style="list-style:none; margin:0; padding:0;">
                        @foreach ($recentActivities as $activity)
                            <li style="
                        padding: 16px 20px;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                        display: flex;
                        align-items: flex-start;
                        gap: 14px;
                        transition: all 0.2s ease;
                    "
                                onmouseover="this.style.background='rgba(255, 255, 255, 0.03)';"
                                onmouseout="this.style.background='transparent';">

                                {{-- Icon --}}
                                <div
                                    style="
                            width: 40px;
                            height: 40px;
                            border-radius: 12px;
                            background: {{ $activity->type === 'device' ? 'linear-gradient(135deg, #3498db, #2980b9)' : 'linear-gradient(135deg, #2ecc71, #27ae60)' }};
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            flex-shrink: 0;
                            font-size: 18px;
                            box-shadow: 0 4px 12px {{ $activity->type === 'device' ? 'rgba(52, 152, 219, 0.3)' : 'rgba(46, 204, 113, 0.3)' }};
                        ">
                                    📡</div>

                                {{-- Info --}}
                                <div style="flex:1; min-width:0;">
                                    <div
                                        style="
                                display:flex;
                                align-items:center;
                                justify-content:space-between;
                                gap:8px;
                                margin-bottom: 6px;
                            ">
                                        <span
                                            style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    color: var(--text-primary);
                                    letter-spacing: -0.01em;
                                ">
                                            {{ $activity->title ?? 'Tanpa judul' }}
                                        </span>
                                        <span
                                            style="
                                    font-family: 'Courier New', monospace;
                                    font-size: 9px;
                                    font-weight: 700;
                                    text-transform: uppercase;
                                    letter-spacing: 0.1em;
                                    padding: 3px 8px;
                                    border-radius: 6px;
                                    background: {{ $activity->type === 'device' ? 'rgba(52, 152, 219, 0.2)' : 'rgba(46, 204, 113, 0.2)' }};
                                    color: {{ $activity->type === 'device' ? '#3498db' : '#2ecc71' }};
                                    border: 1px solid {{ $activity->type === 'device' ? 'rgba(52, 152, 219, 0.3)' : 'rgba(46, 204, 113, 0.3)' }};
                                    white-space: nowrap;
                                ">
                                            {{ ucfirst($activity->type) }}
                                        </span>
                                    </div>
                                    <p
                                        style="
                                font-size: 12px;
                                color: var(--text-muted);
                                margin: 0 0 6px 0;
                                line-height: 1.5;
                            ">
                                        {{ $activity->description }}
                                    </p>
                                    <span
                                        style="
                                font-family: 'Courier New', monospace;
                                font-size: 10px;
                                color: var(--text-muted);
                                opacity: 0.7;
                                letter-spacing: 0.05em;
                            ">
                                        {{ $activity->created_at }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div style="padding: 40px 20px; text-align:center;">
                        <div
                            style="
                        width: 64px;
                        height: 64px;
                        margin: 0 auto 16px;
                        border-radius: 16px;
                        background: rgba(255, 255, 255, 0.05);
                        border: 1px dashed rgba(255, 255, 255, 0.1);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 28px;
                        opacity: 0.5;
                    ">
                            📭</div>
                        <p
                            style="
                        font-family: 'Courier New', monospace;
                        font-size: 13px;
                        color: var(--text-muted);
                        margin: 0;
                        letter-spacing: 0.05em;
                    ">
                            — Belum ada aktivitas terbaru —
                        </p>
                    </div>
                @endif

            </div>

        </section>

    </div>

    {{-- Pulse Animation --}}
    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .servo-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(155, 89, 182, 0.4);
            transition: all 0.2s ease;
        }

        .servo-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
            box-shadow: 0 4px 12px rgba(155, 89, 182, 0.6);
        }

        .servo-slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            cursor: pointer;
            border: none;
            box-shadow: 0 2px 8px rgba(155, 89, 182, 0.4);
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
                        servoValue.innerText = angle;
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
                        btn.textContent = 'Kirim ke LCD';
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
                    tempStatus.className = 'iot-status status-online';
                } else {
                    tempVal.innerText = '—';
                    tempStatus.innerHTML = '<span class="status-dot"></span> OFFLINE';
                    tempStatus.className = 'iot-status status-offline';
                }

                /* HUMIDITY */
                const humVal = document.getElementById('humidity-value');
                const humStatus = document.getElementById('humidity-status');
                if (data.humidity) {
                    humVal.innerText = data.humidity.data;
                    humStatus.innerHTML = '<span class="status-dot"></span> ONLINE';
                    humStatus.className = 'iot-status status-online';
                } else {
                    humVal.innerText = '—';
                    humStatus.innerHTML = '<span class="status-dot"></span> OFFLINE';
                    humStatus.className = 'iot-status status-offline';
                }

                /* MQTT STATUS */
                const mqttEl = document.getElementById('mqtt-status');
                const footerEl = document.getElementById('footer-status');
                const hasOnline = data.devices?.some(d => d.status === 'online');

                if (hasOnline) {
                    mqttEl.innerHTML =
                        '<span class="status-dot" style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span> MQTT CONNECTED';
                    mqttEl.className = 'device-status-badge device-status-online';
                    footerEl.innerHTML = 'MQTT CONNECTED';
                    footerEl.className = 'device-status-badge device-status-online';
                } else {
                    mqttEl.innerHTML =
                        '<span class="status-dot" style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span> MQTT DISCONNECTED';
                    mqttEl.className = 'device-status-badge device-status-offline';
                    footerEl.innerHTML = 'MQTT DISCONNECTED';
                    footerEl.className = 'device-status-badge device-status-offline';
                }

                /* DEVICE TABLE */
                const tbody = document.getElementById('device-table-body');
                tbody.innerHTML = '';

                if (!data.devices || data.devices.length === 0) {
                    tbody.innerHTML = `<tr>
                <td colspan="4" style="text-align:center; color: var(--text-muted); padding: 2rem; font-family: var(--font-mono); font-size:12px;">
                    — Tidak ada device yang terhubung —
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
                            <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:currentColor;margin-right:4px;"></span>
                            ${device.status.toUpperCase()}
                        </span>
                    </td>
                    <td style="font-family:var(--font-mono); font-size:13px; color:var(--text-secondary);">${device.topic ?? '—'}</td>
                    <td style="font-family:var(--font-mono); font-size:12px; color:var(--text-muted);">${device.updated_at}</td>
                </tr>
            `;
                });

                /* LAST ACTIVITY */
                const lastActivity = document.getElementById('last-activity');
                if (data.devices?.length > 0) {
                    lastActivity.innerText = `${data.devices[0].serial_number} · terakhir aktif`;
                }

            } catch (err) {
                console.error('Realtime fetch error:', err);
            }
        }

        fetchRealtimeData();
        setInterval(fetchRealtimeData, 1000);
    </script>
@endpush
