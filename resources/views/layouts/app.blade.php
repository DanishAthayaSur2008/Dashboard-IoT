<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIoT Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* ============================================================
           CYBER-TECH IoT DESIGN SYSTEM — DARK MODE
           Colors: Zinc-950 base · Emerald (online) · Rose (error) · Cyan (data)
        ============================================================ */
        :root {
            /* --- Backgrounds --- */
            --bg-base:          #09090b;   /* zinc-950 */
            --bg-surface:       #111113;   /* sedikit lebih terang */
            --bg-elevated:      #18181b;   /* zinc-900 */
            --bg-overlay:       #27272a;   /* zinc-800 */
            --bg-muted:         #3f3f46;   /* zinc-700 */

            /* --- Text --- */
            --text-primary:     #f4f4f5;   /* zinc-100 */
            --text-secondary:   #a1a1aa;   /* zinc-400 */
            --text-muted:       #52525b;   /* zinc-600 */

            /* --- Cyan (data / accent utama) --- */
            --cyan-bright:      #22d3ee;   /* cyan-400 */
            --cyan-dim:         #0891b2;   /* cyan-600 */
            --cyan-glow:        rgba(34, 211, 238, 0.15);
            --cyan-glow-strong: rgba(34, 211, 238, 0.30);
            --cyan-border:      rgba(34, 211, 238, 0.20);

            /* --- Emerald (online / success) --- */
            --emerald-bright:   #34d399;   /* emerald-400 */
            --emerald-dim:      #059669;   /* emerald-600 */
            --emerald-glow:     rgba(52, 211, 153, 0.15);
            --emerald-border:   rgba(52, 211, 153, 0.25);

            /* --- Rose (offline / error) --- */
            --rose-bright:      #fb7185;   /* rose-400 */
            --rose-dim:         #e11d48;   /* rose-600 */
            --rose-glow:        rgba(251, 113, 133, 0.15);
            --rose-border:      rgba(251, 113, 133, 0.25);

            /* --- Amber (warning) --- */
            --amber-bright:     #fbbf24;
            --amber-glow:       rgba(251, 191, 36, 0.15);

            /* --- Borders --- */
            --border-subtle:    rgba(255, 255, 255, 0.06);
            --border-default:   rgba(255, 255, 255, 0.10);
            --border-strong:    rgba(255, 255, 255, 0.18);

            /* --- Typography --- */
            --font-main:  'Inter', system-ui, -apple-system, sans-serif;
            --font-mono:  'JetBrains Mono', monospace;

            /* --- Spacing --- */
            --space-1: 8px;
            --space-2: 16px;
            --space-3: 24px;
            --space-4: 32px;
            --space-5: 40px;

            /* --- Radius --- */
            --radius-sm:  4px;
            --radius-md:  8px;
            --radius-lg:  12px;
            --radius-xl:  16px;

            /* --- Shadows --- */
            --shadow-card:  0 1px 3px rgba(0,0,0,.6), 0 4px 16px rgba(0,0,0,.4);
            --shadow-cyan:  0 0 24px rgba(34,211,238,.10);
            --shadow-glow:  0 0 40px rgba(34,211,238,.08);
        }

        /* ===== RESET ===== */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-base);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== LAYOUT ===== */
        .dashboard-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            height: 100vh;
            overflow: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
        }

        /* Cyan accent line di kiri */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(
                180deg,
                transparent 0%,
                var(--cyan-bright) 30%,
                var(--cyan-dim) 70%,
                transparent 100%
            );
            opacity: 0.4;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--bg-overlay);
            border-radius: 2px;
        }

        /* --- Sidebar Brand --- */
        .sidebar-brand {
            padding: var(--space-3) var(--space-3) var(--space-2);
            border-bottom: 1px solid var(--border-subtle);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--cyan-bright), var(--cyan-dim));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 12px var(--cyan-glow-strong);
            flex-shrink: 0;
        }

        .brand-name {
            font-family: var(--font-mono);
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: 0.05em;
        }

        .brand-tag {
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--cyan-bright);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            opacity: 0.7;
        }

        /* --- Sidebar Nav --- */
        .sidebar-nav {
            flex: 1;
            padding: var(--space-2) 0;
        }

        .nav-section-label {
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: var(--space-2) var(--space-3) 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px var(--space-3);
            font-size: 14px;
            font-weight: 400;
            color: var(--text-secondary);
            text-decoration: none;
            border-left: 2px solid transparent;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(255,255,255,0.04);
            border-left-color: var(--border-strong);
        }

        .nav-link.active {
            color: var(--cyan-bright);
            background: var(--cyan-glow);
            border-left-color: var(--cyan-bright);
            font-weight: 500;
        }

        .nav-link.active .nav-icon {
            filter: drop-shadow(0 0 4px var(--cyan-bright));
        }

        .nav-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* --- Sidebar Footer (User) --- */
        .sidebar-footer {
            padding: var(--space-2) var(--space-3);
            border-top: 1px solid var(--border-subtle);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: var(--radius-md);
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--cyan-dim), var(--emerald-dim));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
            border: 1px solid var(--cyan-border);
        }

        .user-info { flex: 1; min-width: 0; }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--cyan-bright);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            background: var(--bg-base);
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
            display: flex;
            flex-direction: column;
        }

        .main-content::-webkit-scrollbar { width: 6px; }
        .main-content::-webkit-scrollbar-track { background: transparent; }
        .main-content::-webkit-scrollbar-thumb {
            background: var(--bg-overlay);
            border-radius: 3px;
        }
        .main-content::-webkit-scrollbar-thumb:hover {
            background: var(--bg-muted);
        }

        /* ===== TOP BAR ===== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(9, 9, 11, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 12px var(--space-4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-2);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-mono);
            font-size: 12px;
            color: var(--text-muted);
        }

        .topbar-breadcrumb .sep { color: var(--text-muted); }
        .topbar-breadcrumb .current { color: var(--text-primary); font-weight: 500; }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .system-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            background: var(--emerald-glow);
            border: 1px solid var(--emerald-border);
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: var(--emerald-bright);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .system-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--emerald-bright);
            animation: pulse-dot 2s infinite;
            box-shadow: 0 0 6px var(--emerald-bright);
        }

        /* ===== PAGE CONTENT WRAPPER ===== */
        .page-content {
            padding: var(--space-4);
            flex: 1;
        }

        /* ===== CONTENT HEADER ===== */
        .content-header {
            margin-bottom: var(--space-4);
            padding-bottom: var(--space-3);
            border-bottom: 1px solid var(--border-subtle);
        }

        .greeting-text {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .greeting-text span {
            color: var(--cyan-bright);
        }

        .greeting-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
            font-family: var(--font-mono);
        }

        .section {
            margin-bottom: var(--space-4);
        }

        .section-title {
            font-size: 13px;
            font-weight: 600;
            font-family: var(--font-mono);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: var(--space-2);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-subtle);
        }

        /* ===== CARD ===== */
        .card {
            background: var(--bg-elevated);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-card);
            padding: var(--space-3);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            border-color: var(--border-default);
            box-shadow: var(--shadow-card), var(--shadow-cyan);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: var(--space-2);
        }

        .card-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            background: var(--cyan-glow);
            border: 1px solid var(--cyan-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--cyan-bright);
            flex-shrink: 0;
        }

        .card-title {
            font-size: 13px;
            font-family: var(--font-mono);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ===== KPI GRID ===== */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: var(--space-2);
            margin-bottom: var(--space-4);
        }

        .data-value {
            font-family: var(--font-mono);
            font-size: 28px;
            font-weight: 700;
            color: var(--cyan-bright);
            letter-spacing: -0.02em;
            text-shadow: 0 0 20px var(--cyan-glow-strong);
        }

        .label-md {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.10em;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        /* ===== IoT GRID ===== */
        .iot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: var(--space-3);
        }

        /* ===== STATUS INDICATORS ===== */
        .iot-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-family: var(--font-mono);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-online .status-dot {
            background: var(--emerald-bright);
            box-shadow: 0 0 8px var(--emerald-bright), 0 0 2px var(--emerald-bright);
            animation: pulse-dot 2s infinite;
        }

        .status-offline .status-dot {
            background: var(--text-muted);
        }

        .status-online { color: var(--emerald-bright); }
        .status-offline { color: var(--text-muted); }

        .status-error .status-dot {
            background: var(--rose-bright);
            box-shadow: 0 0 8px var(--rose-bright);
            animation: pulse-dot 1s infinite;
        }

        .status-error { color: var(--rose-bright); }

        /* ===== SENSOR VALUE ===== */
        .sensor-value {
            font-size: 44px;
            font-weight: 700;
            line-height: 1;
            color: var(--cyan-bright);
            font-family: var(--font-mono);
            margin-bottom: 10px;
            text-shadow: 0 0 30px rgba(34, 211, 238, 0.40);
            letter-spacing: -0.02em;
        }

        .sensor-unit {
            font-size: 16px;
            color: var(--text-muted);
            font-family: var(--font-mono);
        }

        .sensor-info {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ===== SERVO CONTROL ===== */
        .servo-value {
            font-size: 38px;
            font-family: var(--font-mono);
            font-weight: 700;
            color: var(--cyan-bright);
            margin-bottom: var(--space-2);
            text-shadow: 0 0 20px var(--cyan-glow-strong);
        }

        .servo-slider {
            width: 100%;
            appearance: none;
            height: 6px;
            border-radius: 999px;
            background: var(--bg-overlay);
            outline: none;
            cursor: pointer;
        }

        .servo-slider::-webkit-slider-thumb {
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--cyan-bright);
            border: 2px solid var(--bg-elevated);
            box-shadow: 0 0 10px rgba(34,211,238,.5);
            cursor: pointer;
            transition: box-shadow 0.2s;
        }

        .servo-slider::-webkit-slider-thumb:hover {
            box-shadow: 0 0 16px rgba(34,211,238,.8);
        }

        .servo-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 11px;
            font-family: var(--font-mono);
            color: var(--text-muted);
        }

        /* ===== LCD PREVIEW ===== */
        .lcd-form {
            display: flex;
            flex-direction: column;
            gap: var(--space-2);
            margin-top: var(--space-2);
        }

        .lcd-input {
            width: 100%;
            border: 1px solid var(--border-default);
            border-radius: var(--radius-md);
            background: var(--bg-base);
            color: var(--text-primary);
            padding: 10px 12px;
            font-family: var(--font-mono);
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .lcd-input::placeholder { color: var(--text-muted); }

        .lcd-input:focus {
            border-color: var(--cyan-bright);
            box-shadow: 0 0 0 3px var(--cyan-glow);
        }

        .lcd-preview {
            background: #000;
            color: var(--cyan-bright);
            font-family: var(--font-mono);
            padding: 14px;
            border-radius: var(--radius-md);
            font-size: 14px;
            min-height: 60px;
            display: flex;
            align-items: center;
            border: 1px solid var(--cyan-border);
            box-shadow:
                inset 0 0 20px rgba(34,211,238,.06),
                0 0 16px var(--cyan-glow);
            text-shadow: 0 0 8px var(--cyan-bright);
            letter-spacing: 0.05em;
        }

        /* ===== DEVICE TABLE ===== */
        .device-monitor {
            background: var(--bg-elevated);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            margin-bottom: var(--space-4);
        }

        .device-monitor-header {
            padding: var(--space-2) var(--space-3);
            border-bottom: 1px solid var(--border-subtle);
            background: var(--bg-surface);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: var(--bg-surface);
        }

        th {
            padding: 10px var(--space-2);
            text-align: left;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.10em;
            border-bottom: 1px solid var(--border-subtle);
        }

        td {
            padding: 12px var(--space-2);
            font-size: 14px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-subtle);
        }

        tr:last-child td { border-bottom: none; }

        tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }

        .device-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-family: var(--font-mono);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .device-status-online {
            background: var(--emerald-glow);
            color: var(--emerald-bright);
            border: 1px solid var(--emerald-border);
        }

        .device-status-offline {
            background: rgba(82,82,91,.2);
            color: var(--text-muted);
            border: 1px solid var(--border-subtle);
        }

        .device-status-error {
            background: var(--rose-glow);
            color: var(--rose-bright);
            border: 1px solid var(--rose-border);
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 500;
            font-family: var(--font-main);
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--cyan-bright);
            color: #000;
            border-color: var(--cyan-bright);
            box-shadow: 0 0 12px var(--cyan-glow);
        }

        .btn-primary:hover {
            background: #67e8f9;
            box-shadow: 0 0 20px var(--cyan-glow-strong);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--bg-overlay);
            color: var(--text-primary);
            border-color: var(--border-default);
        }

        .btn-secondary:hover {
            background: var(--bg-muted);
            border-color: var(--border-strong);
        }

        .btn-danger {
            background: transparent;
            color: var(--rose-bright);
            border-color: var(--rose-border);
        }

        .btn-danger:hover {
            background: var(--rose-glow);
            box-shadow: 0 0 12px rgba(251,113,133,.2);
        }

        /* ===== FORM INPUTS ===== */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            font-family: var(--font-main);
            color: var(--text-primary);
            background: var(--bg-base);
            border: 1px solid var(--border-default);
            border-radius: var(--radius-md);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder { color: var(--text-muted); }

        .form-input:focus {
            border-color: var(--cyan-bright);
            box-shadow: 0 0 0 3px var(--cyan-glow);
        }

        /* ===== LIVE PULSE ===== */
        .live-pulse {
            position: relative;
        }

        .live-pulse::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -8px;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--emerald-bright);
            animation: pulse-dot 1.5s infinite;
            box-shadow: 0 0 6px var(--emerald-bright);
        }

        /* ===== ALERT / NOTIFICATION ===== */
        .alert {
            padding: 12px var(--space-2);
            border-radius: var(--radius-md);
            font-size: 13px;
            border-left: 3px solid;
            margin-bottom: var(--space-2);
        }

        .alert-info {
            background: var(--cyan-glow);
            border-color: var(--cyan-bright);
            color: var(--cyan-bright);
        }

        .alert-success {
            background: var(--emerald-glow);
            border-color: var(--emerald-bright);
            color: var(--emerald-bright);
        }

        .alert-error {
            background: var(--rose-glow);
            border-color: var(--rose-bright);
            color: var(--rose-bright);
        }

        .alert-warning {
            background: var(--amber-glow);
            border-color: var(--amber-bright);
            color: var(--amber-bright);
        }

        /* ===== SCAN LINE EFFECT (subtle bg texture) ===== */
        .main-content::before {
            content: '';
            position: fixed;
            top: 0; left: 260px; right: 0; bottom: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(34,211,238,.0035) 2px,
                rgba(34,211,238,.0035) 4px
            );
            pointer-events: none;
            z-index: 0;
        }

        .page-content { position: relative; z-index: 1; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .dashboard-layout {
                grid-template-columns: 1fr;
                height: auto;
                overflow: visible;
            }

            .sidebar {
                position: relative;
                height: auto;
                overflow: visible;
            }

            .main-content {
                height: auto;
                overflow: visible;
            }

            .main-content::before {
                left: 0;
            }

            .iot-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .kpi-grid { grid-template-columns: 1fr; }
            .iot-grid { grid-template-columns: 1fr; }
            .page-content { padding: var(--space-2); }

            .sensor-value, .servo-value {
                font-size: 32px;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.3); }
        }

        @keyframes glow-flicker {
            0%, 100% { opacity: 1; }
            92% { opacity: 1; }
            93% { opacity: 0.8; }
            94% { opacity: 1; }
        }

        /* ===== UTILITY ===== */
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: var(--space-2); }
        .gap-1 { gap: var(--space-1); }
        .mt-1 { margin-top: var(--space-1); }
        .mt-2 { margin-top: var(--space-2); }
        .mb-2 { margin-bottom: var(--space-2); }
        .text-mono { font-family: var(--font-mono); }
        .text-cyan { color: var(--cyan-bright); }
        .text-emerald { color: var(--emerald-bright); }
        .text-rose { color: var(--rose-bright); }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 13px; }
        .text-xs { font-size: 11px; }
    </style>

    @stack('styles')
</head>

<body>
    <div class="dashboard-layout">
        @include('components.sidebar')
        <main class="main-content">
            <div class="topbar">
                <div class="topbar-breadcrumb">
                    <span>SIoT</span>
                    <span class="sep">/</span>
                    <span class="current">@yield('page-title', 'Dashboard')</span>
                </div>
                <div class="topbar-right">
                    <div class="system-badge">
                        <span class="dot"></span>
                        System Online
                    </div>
                </div>
            </div>

            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                const matchPath = link.getAttribute('data-match');
                if (matchPath && currentPath.startsWith(matchPath)) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
