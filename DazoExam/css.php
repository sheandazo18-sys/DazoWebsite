<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
    :root {
        --primary-dark: #1B5E20;
        --raven-green: #4CAF50;
        --highlight: #81C784;
        --white: #FFFFFF;
        --black: #0D0D0D;
        --surface: #111111;
        --surface-2: #181818;
        --border: rgba(255,255,255,0.07);
        --gray-text: #999;
        --transition: 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
        font-family: 'Barlow', sans-serif;
        background-color: var(--black);
        color: var(--white);
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
        pointer-events: none;
        z-index: 9999;
        opacity: 0.4;
    }

    /* ── NAV ── */
    nav {
        background: rgba(8,8,8,0.97);
        padding: 0 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 1000;
        height: 68px;
        border-bottom: 1px solid var(--border);
        backdrop-filter: blur(12px);
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .nav-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.3rem;
        letter-spacing: 3px;
        color: var(--white);
        line-height: 1.1;
    }
    .nav-title span {
        display: block;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.65rem;
        letter-spacing: 4px;
        color: var(--raven-green);
        font-weight: 600;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .username-badge {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.78rem;
        letter-spacing: 2px;
        color: var(--raven-green);
        background: rgba(76,175,80,0.1);
        border: 1px solid rgba(76,175,80,0.25);
        padding: 4px 12px;
        border-radius: 2px;
    }

    .btn-raven {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 6px 16px;
        border-radius: 3px;
        text-decoration: none;
        cursor: pointer;
        transition: var(--transition);
        border: 1px solid var(--raven-green);
        color: var(--raven-green);
        background: transparent;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-raven:hover {
        background: var(--raven-green);
        color: var(--black);
    }
    .btn-raven.danger {
        border-color: #e53935;
        color: #e53935;
    }
    .btn-raven.danger:hover {
        background: #e53935;
        color: var(--white);
    }
    .btn-raven.solid {
        background: var(--raven-green);
        color: var(--black);
    }
    .btn-raven.solid:hover {
        background: var(--highlight);
        box-shadow: 0 6px 20px rgba(76,175,80,0.3);
    }

    /* ── LAYOUT ── */
    .dashboard-wrap {
        display: flex;
        min-height: calc(100vh - 68px);
        max-width: 1300px;
        margin: 2rem auto;
        gap: 1.5rem;
        padding: 0 2rem;
    }

    /* ── SIDEBAR ── */
    .sidebar {
        width: 210px;
        flex-shrink: 0;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 1.5rem 0;
        height: fit-content;
    }

    .sidebar-label {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.62rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--raven-green);
        padding: 0 1.2rem;
        margin-bottom: 0.5rem;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.65rem 1.2rem;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--gray-text);
        text-decoration: none;
        border-left: 3px solid transparent;
        transition: var(--transition);
    }
    .sidebar-link:hover {
        color: var(--white);
        background: rgba(76,175,80,0.05);
        border-left-color: var(--raven-green);
    }
    .sidebar-link.active {
        color: var(--raven-green);
        background: rgba(76,175,80,0.07);
        border-left-color: var(--raven-green);
    }
    .sidebar-link.logout-link { color: #e53935; }
    .sidebar-link.logout-link:hover { background: rgba(229,57,53,0.07); border-left-color: #e53935; }
    .sidebar-divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 0.5rem 1.2rem;
    }

    /* ── MAIN ── */
    .dash-main { flex: 1; display: flex; flex-direction: column; gap: 1.5rem; }

    /* ── STAT TABS ── */
    .top-tabs { display: flex; gap: 0.75rem; }
    .top-tab {
        flex: 1;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 1.2rem;
        text-align: center;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
    }
    .top-tab:hover {
        border-color: rgba(76,175,80,0.4);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.4), 0 0 20px rgba(76,175,80,0.06);
    }
    .top-tab .tab-icon { font-size: 1.4rem; }
    .top-tab .tab-name {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.68rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gray-text);
        margin-top: 0.4rem;
    }
    .top-tab .tab-count {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.2rem;
        color: var(--raven-green);
        letter-spacing: 1px;
        line-height: 1.1;
    }

    /* ── PANEL ── */
    .dash-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 1.5rem;
    }
    .dash-panel h2 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.4rem;
        letter-spacing: 2px;
        color: var(--white);
        margin-bottom: 1rem;
        padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--border);
    }
    .dash-panel h2 span { color: var(--raven-green); }

    /* ── TABLE ── */
    .raven-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }
    .raven-table thead th {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--raven-green);
        padding: 10px 14px;
        border-bottom: 1px solid rgba(76,175,80,0.2);
        text-align: left;
        white-space: nowrap;
    }
    .raven-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }
    .raven-table tbody tr:hover { background: rgba(76,175,80,0.03); }
    .raven-table td {
        padding: 12px 14px;
        color: #c0cce0;
        vertical-align: middle;
    }
    .raven-table .id-cell {
        font-family: 'Barlow Condensed', sans-serif;
        color: #444;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
    .action-btns { display: flex; gap: 6px; }
    .action-btn {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.68rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 4px 10px;
        border: 1px solid;
        border-radius: 2px;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
        background: transparent;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .action-btn.edit { border-color: var(--raven-green); color: var(--raven-green); }
    .action-btn.edit:hover { background: var(--raven-green); color: var(--black); }
    .action-btn.del { border-color: #e53935; color: #e53935; }
    .action-btn.del:hover { background: #e53935; color: var(--white); }

    /* ── QUICK ACTIONS ── */
    .quick-actions { display: flex; flex-direction: column; gap: 0.6rem; }
    .qa-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        background: rgba(255,255,255,0.02);
        border: 1px solid var(--border);
        border-radius: 4px;
        transition: background 0.15s;
    }
    .qa-row:hover { background: rgba(76,175,80,0.04); }
    .qa-label {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #c0cce0;
    }
    .qa-btns { display: flex; gap: 0.4rem; }

    /* ── FORM ── */
    .form-wrap { max-width: 600px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
    .form-label {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gray-text);
    }
    .form-input {
        background: var(--surface-2);
        border: 1px solid #272727;
        color: var(--white);
        padding: 11px 14px;
        border-radius: 4px;
        font-family: 'Barlow', sans-serif;
        font-size: 0.9rem;
        transition: var(--transition);
        width: 100%;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--raven-green);
        background: rgba(76,175,80,0.04);
    }
    .form-input::placeholder { color: #444; }
    .form-actions { display: flex; gap: 10px; margin-top: 10px; }

    /* ── SEARCH BAR ── */
    .search-row {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 1.2rem;
    }
    .search-row .form-input { max-width: 340px; }

    /* ── ALERT ── */
    .alert {
        padding: 12px 16px;
        border-radius: 4px;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 1rem;
        border: 1px solid;
    }
    .alert-success {
        background: rgba(76,175,80,0.08);
        border-color: rgba(76,175,80,0.3);
        color: var(--raven-green);
    }
    .alert-danger {
        background: rgba(229,57,53,0.08);
        border-color: rgba(229,57,53,0.3);
        color: #e53935;
    }

    /* ── LOGIN PAGE ── */
    .login-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(ellipse 80% 60% at 50% 110%, rgba(27,94,32,0.3) 0%, transparent 70%);
    }
    .login-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 2.5rem;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 30px 80px rgba(0,0,0,0.6);
    }
    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .login-header h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2rem;
        letter-spacing: 4px;
        color: var(--white);
        margin-bottom: 4px;
    }
    .login-header h1 span { color: var(--raven-green); }
    .login-header p {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.72rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #444;
    }
    .login-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--raven-green), transparent);
        margin: 1rem 0 1.8rem;
        opacity: 0.4;
    }
    .login-footer-link {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.85rem;
        color: #555;
    }
    .login-footer-link a {
        color: var(--raven-green);
        text-decoration: none;
        font-family: 'Barlow Condensed', sans-serif;
        letter-spacing: 1px;
        font-weight: 600;
    }
    .login-footer-link a:hover { color: var(--highlight); }

    /* ── WELCOME ── */
    .welcome-text {
        font-size: 0.92rem;
        color: #777;
        line-height: 1.8;
        font-weight: 300;
    }
    .welcome-text strong { color: var(--raven-green); }

    /* ── SCROLLBAR ── */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--black); }
    ::-webkit-scrollbar-thumb { background: #222; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--primary-dark); }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
        .dashboard-wrap { flex-direction: column; padding: 0 1rem; }
        .sidebar { width: 100%; }
        .top-tabs { flex-wrap: wrap; }
    }
</style>
