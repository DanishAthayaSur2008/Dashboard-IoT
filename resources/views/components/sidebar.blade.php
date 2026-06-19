<aside class="sidebar">

    {{-- ===== BRAND ===== --}}
    <div class="sidebar-brand">
        <a href="/dashboard" class="brand-logo">
            <div class="brand-icon" style="
                width: 40px;
                height: 40px;
                border-radius: var(--radius-md);
                background: linear-gradient(135deg, var(--cyan-bright), var(--primary));
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                color: white;
                font-weight: 700;
                box-shadow: 0 4px 12px rgba(0, 200, 255, 0.3);
            ">⬡</div>
            <div>
                <div class="brand-name" style="font-size: 16px; font-weight: 700; letter-spacing: -0.02em;">SIoT</div>
                <div class="brand-tag" style="font-size: 10px; opacity: 0.6; font-family: var(--font-mono);">
                    Monitoring System
                </div>
            </div>
        </a>
    </div>

    {{-- ===== NAVIGATION ===== --}}
    <nav class="sidebar-nav" style="flex: 1; overflow-y: auto; padding: 0 12px;">

        {{-- Main Menu Section --}}
        <div style="margin-bottom: 8px;">
            <div style="
                font-size: 10px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: var(--text-muted);
                padding: 8px 12px 6px;
                font-family: var(--font-mono);
            ">Main Menu</div>

            <ul style="list-style: none; margin: 0; padding: 0;">
                <li>
                    <a href="/dashboard" class="nav-link" data-match="/dashboard" style="
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 10px 12px;
                        margin-bottom: 2px;
                        border-radius: var(--radius-md);
                        color: var(--text-secondary);
                        text-decoration: none;
                        font-size: 14px;
                        font-weight: 500;
                        transition: all 0.2s ease;
                        position: relative;
                    "
                    onmouseover="this.style.background='var(--bg-surface)'; this.style.color='var(--text-primary)';"
                    onmouseout="if(!this.classList.contains('active')){this.style.background='transparent'; this.style.color='var(--text-secondary)';}">
                        <svg class="nav-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z
                                   M14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z
                                   M4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z
                                   M14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Divider --}}
        <div style="
            height: 1px;
            background: var(--border-subtle);
            margin: 12px 0;
            opacity: 0.5;
        "></div>

        {{-- IoT Management Section --}}
        <div style="margin-bottom: 8px;">
            <div style="
                font-size: 10px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: var(--text-muted);
                padding: 8px 12px 6px;
                font-family: var(--font-mono);
            ">IoT Management</div>

            <ul style="list-style: none; margin: 0; padding: 0;">

                {{-- Device --}}
                <li>
                    <a href="/device" class="nav-link" data-match="/device" style="
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 10px 12px;
                        margin-bottom: 2px;
                        border-radius: var(--radius-md);
                        color: var(--text-secondary);
                        text-decoration: none;
                        font-size: 14px;
                        font-weight: 500;
                        transition: all 0.2s ease;
                        position: relative;
                    "
                    onmouseover="this.style.background='var(--bg-surface)'; this.style.color='var(--text-primary)';"
                    onmouseout="if(!this.classList.contains('active')){this.style.background='transparent'; this.style.color='var(--text-secondary)';}">
                        <svg class="nav-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2
                                   M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z
                                   M9 9h6v6H9V9z"/>
                        </svg>
                        <span>Device</span>
                        @if(auth()->user()->role === 'user')
                            <span style="
                                margin-left: auto;
                                font-size: 9px;
                                padding: 2px 6px;
                                border-radius: 999px;
                                background: var(--amber-glow, rgba(255, 193, 7, 0.1));
                                color: var(--amber-bright, #ffc107);
                                border: 1px solid var(--amber-border, rgba(255, 193, 7, 0.3));
                                font-family: var(--font-mono);
                                text-transform: uppercase;
                                letter-spacing: 0.05em;
                            ">Admin</span>
                        @endif
                    </a>
                </li>

                {{-- Sensor --}}
                <li>
                    <a href="/sensor" class="nav-link" data-match="/sensor" style="
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 10px 12px;
                        margin-bottom: 2px;
                        border-radius: var(--radius-md);
                        color: var(--text-secondary);
                        text-decoration: none;
                        font-size: 14px;
                        font-weight: 500;
                        transition: all 0.2s ease;
                        position: relative;
                    "
                    onmouseover="this.style.background='var(--bg-surface)'; this.style.color='var(--text-primary)';"
                    onmouseout="if(!this.classList.contains('active')){this.style.background='transparent'; this.style.color='var(--text-secondary)';}">
                        <svg class="nav-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z
                                   m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10
                                   m-6 0a2 2 0 002 2h2a2 2 0 002-2
                                   m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Sensor</span>
                    </a>
                </li>

            </ul>
        </div>

    </nav>

    {{-- ===== USER + LOGOUT ===== --}}
    <div class="sidebar-footer" style="
        padding: 16px;
        border-top: 1px solid var(--border-subtle);
        background: var(--bg-surface);
    ">

        {{-- User info --}}
        <div class="user-card" style="
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: var(--radius-md);
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
        ">
            <div class="user-avatar" style="
                width: 40px;
                height: 40px;
                border-radius: var(--radius-md);
                background: linear-gradient(135deg, var(--cyan-bright), var(--primary));
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
                font-weight: 700;
                color: white;
                position: relative;
                flex-shrink: 0;
            ">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                <div style="
                    position: absolute;
                    bottom: -2px;
                    right: -2px;
                    width: 12px;
                    height: 12px;
                    border-radius: 50%;
                    background: var(--emerald-bright);
                    border: 2px solid var(--bg-card);
                "></div>
            </div>
            <div class="user-info" style="flex: 1; min-width: 0;">
                <div class="user-name" style="
                    font-size: 13px;
                    font-weight: 600;
                    color: var(--text-primary);
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="user-role" style="
                    font-size: 11px;
                    color: var(--text-muted);
                    font-family: var(--font-mono);
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    display: flex;
                    align-items: center;
                    gap: 4px;
                ">
                    <span style="
                        display: inline-block;
                        width: 6px;
                        height: 6px;
                        border-radius: 50%;
                        background: var(--emerald-bright);
                    "></span>
                    {{ auth()->user()->role ?? 'user' }}
                </div>
            </div>
        </div>

        {{-- Logout --}}
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" style="
                width: 100%;
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 12px;
                border-radius: var(--radius-md);
                background: none;
                border: 1px solid transparent;
                cursor: pointer;
                text-align: left;
                color: var(--rose-bright);
                font-size: 14px;
                font-weight: 500;
                transition: all 0.2s ease;
            "
            onmouseover="this.style.background='var(--rose-glow)'; this.style.borderColor='var(--rose-border)';"
            onmouseout="this.style.background='none'; this.style.borderColor='transparent';">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>

    </div>

</aside>

{{-- Active State Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link[data-match]');

    navLinks.forEach(link => {
        const matchPath = link.getAttribute('data-match');
        if (currentPath === matchPath || currentPath.startsWith(matchPath + '/')) {
            link.classList.add('active');
            link.style.background = 'var(--cyan-glow)';
            link.style.color = 'var(--cyan-bright)';
            link.style.borderLeft = '3px solid var(--cyan-bright)';
            link.style.paddingLeft = '9px';
        }
    });
});
</script>
