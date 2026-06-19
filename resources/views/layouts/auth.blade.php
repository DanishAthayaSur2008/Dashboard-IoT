<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth — SIoT')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
        /* ============================================================
           CYBER-TECH IoT — AUTH LAYOUT (DARK MODE)
        ============================================================ */
        :root {
            --bg-base:          #09090b;
            --bg-surface:       #111113;
            --bg-elevated:      #18181b;
            --bg-overlay:       #27272a;

            --text-primary:     #f4f4f5;
            --text-secondary:   #a1a1aa;
            --text-muted:       #52525b;

            --cyan-bright:      #22d3ee;
            --cyan-dim:         #0891b2;
            --cyan-glow:        rgba(34, 211, 238, 0.12);
            --cyan-glow-strong: rgba(34, 211, 238, 0.28);
            --cyan-border:      rgba(34, 211, 238, 0.22);

            --emerald-bright:   #34d399;
            --emerald-glow:     rgba(52, 211, 153, 0.12);

            --rose-bright:      #fb7185;
            --rose-glow:        rgba(251, 113, 133, 0.12);
            --rose-border:      rgba(251, 113, 133, 0.25);

            --border-subtle:    rgba(255, 255, 255, 0.06);
            --border-default:   rgba(255, 255, 255, 0.10);
            --border-strong:    rgba(255, 255, 255, 0.18);

            --font-main: 'Inter', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;

            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
        }

        /* ===== RESET ===== */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-base);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ===== BACKGROUND — Grid + Glow ===== */
        .auth-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        /* Dot-grid pattern */
        .auth-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(
                rgba(34, 211, 238, 0.12) 1px,
                transparent 1px
            );
            background-size: 32px 32px;
        }

        /* Radial glow bawah tengah */
        .auth-bg::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 500px;
            background: radial-gradient(
                ellipse at center,
                rgba(34, 211, 238, 0.07) 0%,
                transparent 70%
            );
            pointer-events: none;
        }

        /* ===== AUTH WRAPPER ===== */
        .auth-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ===== BRAND HEADER ===== */
        .auth-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            margin-bottom: 2rem;
        }

        .auth-brand-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, var(--cyan-bright), var(--cyan-dim));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow:
                0 0 0 1px var(--cyan-border),
                0 0 24px var(--cyan-glow-strong),
                0 0 48px var(--cyan-glow);
            animation: glow-breathe 3s ease-in-out infinite;
        }

        .auth-brand-name {
            font-family: var(--font-mono);
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: 0.08em;
        }

        .auth-brand-tag {
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--cyan-bright);
            letter-spacing: 0.20em;
            text-transform: uppercase;
            opacity: 0.7;
        }

        /* ===== AUTH CARD ===== */
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--bg-elevated);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border-default);
            box-shadow:
                0 4px 24px rgba(0,0,0,.6),
                0 0 0 1px var(--border-subtle),
                0 0 40px var(--cyan-glow);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Top accent line */
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent 0%,
                var(--cyan-bright) 30%,
                var(--emerald-bright) 70%,
                transparent 100%
            );
        }

        /* ===== AUTH TITLE ===== */
        .auth-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }

        .auth-subtitle {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 1.75rem;
            text-transform: uppercase;
            letter-spacing: 0.10em;
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.10em;
            margin-bottom: 6px;
        }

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
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input::placeholder {
            color: var(--text-muted);
            font-size: 13px;
        }

        .form-input:focus {
            border-color: var(--cyan-bright);
            background: var(--bg-surface);
            box-shadow:
                0 0 0 3px var(--cyan-glow),
                0 0 12px var(--cyan-glow);
        }

        .form-input:invalid:not(:placeholder-shown) {
            border-color: var(--rose-bright);
            box-shadow: 0 0 0 3px var(--rose-glow);
        }

        /* ===== CHECKBOX (Remember me) ===== */
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1rem;
        }

        .form-check input[type="checkbox"] {
            appearance: none;
            width: 16px;
            height: 16px;
            border: 1px solid var(--border-default);
            border-radius: var(--radius-sm);
            background: var(--bg-base);
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s;
            position: relative;
        }

        .form-check input[type="checkbox"]:checked {
            background: var(--cyan-bright);
            border-color: var(--cyan-bright);
            box-shadow: 0 0 8px var(--cyan-glow-strong);
        }

        .form-check input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 10px;
            color: #000;
            font-weight: 700;
        }

        .form-check label {
            font-size: 13px;
            color: var(--text-secondary);
            cursor: pointer;
        }

        /* ===== BUTTON ===== */
        .btn-primary {
            width: 100%;
            padding: 11px 1rem;
            font-size: 14px;
            font-weight: 600;
            font-family: var(--font-main);
            color: #000;
            background: var(--cyan-bright);
            border: 1px solid var(--cyan-bright);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow:
                0 0 12px var(--cyan-glow),
                0 4px 12px rgba(0,0,0,.4);
            letter-spacing: 0.01em;
        }

        .btn-primary:hover {
            background: #67e8f9;
            border-color: #67e8f9;
            box-shadow:
                0 0 24px var(--cyan-glow-strong),
                0 4px 16px rgba(0,0,0,.4);
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 0 8px var(--cyan-glow);
        }

        /* ===== DIVIDER ===== */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 1.25rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-subtle);
        }

        .auth-divider span {
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.10em;
        }

        /* ===== FOOTER ===== */
        .auth-footer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        .auth-link {
            color: var(--cyan-bright);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .auth-link:hover {
            color: #67e8f9;
            text-shadow: 0 0 10px var(--cyan-glow-strong);
        }

        /* ===== ERROR MESSAGES ===== */
        .error-message {
            margin-top: 5px;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--rose-bright);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-dot {
            display: inline-block;
            width: 4px;
            height: 4px;
            background: var(--rose-bright);
            border-radius: 50%;
            box-shadow: 0 0 4px var(--rose-bright);
            flex-shrink: 0;
        }

        .alert-error-box {
            background: var(--rose-glow);
            border: 1px solid var(--rose-border);
            border-radius: var(--radius-md);
            padding: 10px 14px;
            font-size: 13px;
            color: var(--rose-bright);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== STATUS FOOTER (bawah card) ===== */
        .auth-status-bar {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 10px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.10em;
        }

        .auth-status-bar .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--emerald-bright);
            box-shadow: 0 0 6px var(--emerald-bright);
            animation: pulse-dot 2s infinite;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes glow-breathe {
            0%, 100% { box-shadow: 0 0 0 1px var(--cyan-border), 0 0 20px var(--cyan-glow-strong), 0 0 40px var(--cyan-glow); }
            50% { box-shadow: 0 0 0 1px var(--cyan-border), 0 0 32px var(--cyan-glow-strong), 0 0 64px var(--cyan-glow); }
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.4); }
        }
    </style>
</head>
<body>
    <!-- Background layer -->
    <div class="auth-bg"></div>

    <div class="auth-wrapper">
        <!-- Brand -->
        <div class="auth-brand">
            <div class="auth-brand-icon">⬡</div>
            <div class="auth-brand-name">SIoT</div>
            <div class="auth-brand-tag">Smart IoT Monitoring System</div>
        </div>

        <!-- Card -->
        @yield('content')

        <!-- System status -->
        <div class="auth-status-bar">
            <span class="dot"></span>
            System Online &nbsp;·&nbsp; Secure Connection
        </div>
    </div>
</body>
</html>
