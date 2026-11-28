<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FBF8F6">
    <title>@yield('title', 'Overview') - आपुलकी पुणे CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <style>
        :root {
            --ground: #FBF8F6;
            --surface: #FFFFFF;
            --raised: #F4EFEA;
            --border: #E7E1DA;
            --rule: #EFEBE6;
            --control: #D5CCC3;
            --text: #1E1B18;
            --muted: #66605B;
            --accent: #C0392B;
            --accent-hover: #A32D21;
            --accent-soft: #FDF2F1;
            --accent-track: #F9D9D6;
            --accent-ink: #782017;
            --positive: #247B50;
            --negative: #C4242A;
            --warning: #92400E;
            --pill-positive-bg: #DCFCE7; --pill-positive-ink: #14532D;
            --pill-negative-bg: #FFEDEA; --pill-negative-ink: #831C1E;
            --pill-warning-bg: #FFFBEB; --pill-warning-ink: #92400E;
            --pill-neutral-bg: #F4EFEA; --pill-neutral-ink: #3D3732;
            --pill-accent-bg: #FDF2F1; --pill-accent-ink: #782017;
            --radius-card: 10px;
            --radius-control: 8px;
            --sidebar-width: 236px;
            --gap: 24px;
            --pad: 24px;
            --fs-title: 28px;
            --fs-section: 16px;
            --fs-kpi: 24px;
            --fs-body: 14px;
            --fs-small: 12px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', 'Mukta', system-ui, -apple-system, sans-serif;
            background: var(--ground);
            color: var(--text);
            font-size: var(--fs-body);
            line-height: 1.5;
            display: flex;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -webkit-tap-highlight-color: transparent;
        }
        .tnum { font-variant-numeric: tabular-nums; }

        /* Desktop Open-Plane Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--ground);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 20px 12px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 18px;
            text-decoration: none;
            color: var(--text);
        }
        .sidebar-brand img { width: 28px; height: 28px; object-fit: contain; border-radius: 6px; }
        .sidebar-brand-text strong { display: block; font-size: 14px; font-weight: 600; line-height: 1.2; }
        .sidebar-brand-text span { display: block; font-size: 12px; color: var(--muted); }
        .nav-group-label { font-size: 12px; font-weight: 500; color: var(--muted); padding: 20px 10px 6px; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 2px; flex: 1; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 36px;
            padding: 0 10px;
            border-radius: var(--radius-control);
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 400;
            transition: background 0.12s ease, color 0.12s ease;
        }
        .sidebar-nav a svg { width: 16px; height: 16px; flex-shrink: 0; stroke: currentColor; stroke-width: 1.6; fill: none; }
        .sidebar-nav a:hover { background: var(--raised); color: var(--text); }
        .sidebar-nav a.active { background: var(--accent-soft); color: var(--accent-ink); font-weight: 500; }
        .sidebar-nav a.active svg { stroke: var(--accent); }
        .nav-badge {
            margin-left: auto;
            font-size: 11px;
            font-weight: 600;
            padding: 1px 7px;
            border-radius: 999px;
            background: var(--pill-accent-bg);
            color: var(--pill-accent-ink);
            font-variant-numeric: tabular-nums;
        }
        .sidebar-footer { padding-top: 14px; border-top: 1px solid var(--border); display: flex; flex-direction: column; gap: 10px; }
        .sidebar-account { display: flex; align-items: center; gap: 10px; padding: 6px 8px; border-radius: var(--radius-control); background: var(--raised); }
        .sidebar-avatar { width: 30px; height: 30px; border-radius: 999px; background: var(--accent-soft); color: var(--accent-ink); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sidebar-account-meta { min-width: 0; flex: 1; }
        .sidebar-account-meta strong { display: block; font-size: 12px; font-weight: 600; color: var(--text); line-height: 1.2; }
        .sidebar-account-meta span { display: block; font-size: 11px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Main Canvas */
        .main { flex: 1; min-width: 0; padding: 32px 36px 56px; }
        .container-admin { max-width: 1160px; width: 100%; }

        /* Page Header */
        .page-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px; }
        .page-head h1 { font-size: var(--fs-title); font-weight: 700; letter-spacing: -0.02em; line-height: 1.2; color: var(--text); }
        .page-head p { margin-top: 4px; font-size: 14px; color: var(--muted); }

        /* Flat Surfaces */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-card); padding: var(--pad); margin-bottom: var(--gap); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; }
        .card-header h2, .section-heading { font-size: var(--fs-section); font-weight: 600; color: var(--text); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border-radius: var(--radius-control);
            border: 1px solid transparent;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.12s ease, border-color 0.12s ease, transform 0.08s ease;
        }
        .btn:active { transform: scale(0.98); }
        .btn-primary { background: var(--accent); color: #FFFFFF; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-outline { background: var(--surface); border-color: var(--border); color: var(--text); }
        .btn-outline:hover { background: var(--raised); }
        .btn-danger-ghost { background: transparent; color: var(--negative); border-color: transparent; }
        .btn-danger-ghost:hover { background: var(--pill-negative-bg); }
        .btn-sm { min-height: 32px; padding: 0 11px; font-size: 12px; }

        /* Forms */
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .field label { font-size: 13px; font-weight: 500; color: var(--text); }
        .field input[type="text"],
        .field input[type="email"],
        .field input[type="url"],
        .field input[type="number"],
        .field input[type="password"],
        .field select,
        .field textarea {
            width: 100%;
            min-height: 40px;
            padding: 8px 12px;
            border: 1px solid var(--control);
            border-radius: var(--radius-control);
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: var(--surface);
            transition: border-color 0.12s ease;
        }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--accent); }
        .field input[type="file"] { font-size: 13px; color: var(--muted); padding: 8px 0; }

        /* Collapsible Add Panel */
        .add-panel { display: none; }
        .add-panel.open { display: block; }

        /* Tables (Desktop) -> Native Cards (Mobile) */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid var(--rule); vertical-align: middle; font-size: 14px; }
        th { font-size: 12px; font-weight: 500; color: var(--muted); border-bottom-color: var(--border); }
        tbody tr:last-child td { border-bottom: none; }
        .num { text-align: right; }
        .thumb { width: 64px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border); display: block; }

        /* Pills */
        .pill { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 500; }
        .pill-positive { background: var(--pill-positive-bg); color: var(--pill-positive-ink); }
        .pill-accent { background: var(--pill-accent-bg); color: var(--pill-accent-ink); }
        .pill-neutral { background: var(--pill-neutral-bg); color: var(--pill-neutral-ink); }
        .pill-warning { background: var(--pill-warning-bg); color: var(--pill-warning-ink); }

        /* Toast / Notice */
        .notice-banner { padding: 12px 14px; border-radius: var(--radius-control); margin-bottom: 20px; font-size: 13px; font-weight: 500; border: 1px solid; }
        .notice-success { background: var(--pill-positive-bg); border-color: #BBF7D0; color: var(--pill-positive-ink); }
        .notice-error { background: var(--pill-negative-bg); border-color: #FECACA; color: var(--pill-negative-ink); }

        /* Mobile App Shell (Hidden on Desktop) */
        .mobile-app-header, .mobile-bottom-nav, .mobile-sheet-backdrop { display: none; }

        @media (max-width: 900px) {
            body { flex-direction: column; padding-bottom: calc(68px + env(safe-area-inset-bottom)); }
            .sidebar { display: none; }

            .mobile-app-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                height: 52px;
                padding: 0 16px;
                background: rgba(251, 248, 246, 0.92);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-bottom: 1px solid var(--border);
                position: sticky;
                top: 0;
                z-index: 40;
            }
            .mobile-app-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--text); font-weight: 600; font-size: 15px; }
            .mobile-app-brand img { width: 24px; height: 24px; border-radius: 5px; }

            .main { padding: 18px 16px 28px; }
            .page-head { flex-direction: column; align-items: stretch; gap: 12px; margin-bottom: 18px; }
            .page-head h1 { font-size: 24px; }
            .page-head .btn { min-height: 42px; }
            .card { padding: 16px; margin-bottom: 16px; }

            /* Prevent iOS auto-zoom & ensure 44px touch targets */
            .field input[type="text"],
            .field input[type="email"],
            .field input[type="url"],
            .field input[type="number"],
            .field input[type="password"],
            .field select,
            .field textarea { min-height: 44px; font-size: 16px; }
            .btn { min-height: 42px; font-size: 14px; }
            .btn-sm { min-height: 36px; font-size: 13px; }

            /* Responsive Card-List Tables */
            table.mobile-cards thead { display: none; }
            table.mobile-cards,
            table.mobile-cards tbody,
            table.mobile-cards tr,
            table.mobile-cards td { display: block; width: 100%; }
            table.mobile-cards tr {
                border: 1px solid var(--border);
                border-radius: var(--radius-control);
                padding: 12px;
                margin-bottom: 10px;
                background: var(--surface);
            }
            table.mobile-cards td {
                border-bottom: none;
                padding: 4px 0;
                text-align: left !important;
            }
            table.mobile-cards td.num { padding-top: 10px; margin-top: 6px; border-top: 1px solid var(--rule); }
            table.mobile-cards .thumb { width: 100%; height: 150px; border-radius: 6px; margin-bottom: 6px; }

            /* Persistent Bottom Tab Bar */
            .mobile-bottom-nav {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: calc(62px + env(safe-area-inset-bottom));
                padding-bottom: env(safe-area-inset-bottom);
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-top: 1px solid var(--border);
                z-index: 60;
            }
            .mb-tab {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3px;
                text-decoration: none;
                color: var(--muted);
                font-size: 11px;
                font-weight: 500;
                position: relative;
                background: none;
                border: none;
                font-family: inherit;
                cursor: pointer;
            }
            .mb-tab svg { width: 20px; height: 20px; stroke: currentColor; stroke-width: 1.7; fill: none; }
            .mb-tab.active { color: var(--accent); font-weight: 600; }
            .mb-dot {
                position: absolute;
                top: 8px;
                right: calc(50% - 16px);
                min-width: 16px;
                height: 16px;
                padding: 0 4px;
                border-radius: 999px;
                background: var(--accent);
                color: #fff;
                font-size: 10px;
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Bottom Sheet Drawer for "More" */
            .mobile-sheet-backdrop.open {
                display: flex;
                align-items: flex-end;
                position: fixed;
                inset: 0;
                background: rgba(30, 27, 24, 0.45);
                z-index: 80;
            }
            .mobile-sheet {
                width: 100%;
                background: var(--surface);
                border-radius: 16px 16px 0 0;
                padding: 12px 16px calc(20px + env(safe-area-inset-bottom));
                border-top: 1px solid var(--border);
            }
            .sheet-handle { width: 36px; height: 4px; background: var(--control); border-radius: 999px; margin: 0 auto 14px; }
            .sheet-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px; }
            .sheet-link {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 12px;
                border: 1px solid var(--border);
                border-radius: var(--radius-control);
                text-decoration: none;
                color: var(--text);
                font-size: 13px;
                font-weight: 500;
                background: var(--ground);
            }
            .sheet-link.active { background: var(--accent-soft); border-color: var(--accent-track); color: var(--accent-ink); }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php $unreadNav = \App\Models\Inquiry::where('is_read', false)->count(); @endphp

    <!-- Mobile App Top Header -->
    <header class="mobile-app-header">
        <a href="{{ route('admin.dashboard') }}" class="mobile-app-brand">
            <img src="{{ asset('assets/images/aapulkilogoshort.png') }}" alt="Aapulki">
            <span>आपुलकी CMS</span>
        </a>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">Live Site ↗</a>
    </header>

    <!-- Desktop Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('assets/images/aapulkilogoshort.png') }}" alt="Aapulki">
            <div class="sidebar-brand-text">
                <strong>आपुलकी पुणे</strong>
                <span>Content Studio</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Overview
            </a>

            <div class="nav-group-label">Website content</div>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                Settings &amp; Hero
            </a>
            <a href="{{ route('admin.slides.index') }}" class="{{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M8 21h8"/></svg>
                About Slides
            </a>
            <a href="{{ route('admin.programs.index') }}" class="{{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                Programs
            </a>
            <a href="{{ route('admin.campaigns.index') }}" class="{{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                Relief Campaigns
            </a>
            <a href="{{ route('admin.trustees.index') }}" class="{{ request()->routeIs('admin.trustees.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Trustees &amp; Pillars
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                Photo Gallery
            </a>

            <div class="nav-group-label">Community</div>
            <a href="{{ route('admin.inquiries.index') }}" class="{{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Inquiries
                @if ($unreadNav > 0)
                    <span class="nav-badge">{{ $unreadNav }}</span>
                @endif
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm" style="width:100%;">View live site ↗</a>
            <div class="sidebar-account">
                <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="sidebar-account-meta">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</span>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" style="width:100%; color:var(--negative); white-space:nowrap;">Sign out</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main">
        <div class="container-admin">
            @if (session('success'))
                <div class="notice-banner notice-success" id="flashSuccess">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice-banner notice-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <!-- Mobile Persistent Bottom Tab Bar -->
    <nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
        <a href="{{ route('admin.dashboard') }}" class="mb-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span>Home</span>
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="mb-tab {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            <span>Gallery</span>
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="mb-tab {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span>Settings</span>
        </a>
        <a href="{{ route('admin.inquiries.index') }}" class="mb-tab {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            @if ($unreadNav > 0)<span class="mb-dot">{{ $unreadNav }}</span>@endif
            <span>Inbox</span>
        </a>
        <button type="button" class="mb-tab {{ request()->routeIs('admin.slides.*', 'admin.programs.*', 'admin.campaigns.*', 'admin.trustees.*') ? 'active' : '' }}"
                onclick="document.getElementById('mobileMoreSheet').classList.add('open')">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="1.5"/><circle cx="6" cy="12" r="1.5"/><circle cx="18" cy="12" r="1.5"/></svg>
            <span>More</span>
        </button>
    </nav>

    <!-- Mobile Bottom Sheet Drawer -->
    <div class="mobile-sheet-backdrop" id="mobileMoreSheet" onclick="if(event.target===this) this.classList.remove('open')">
        <div class="mobile-sheet">
            <div class="sheet-handle"></div>
            <div class="sheet-grid">
                <a href="{{ route('admin.slides.index') }}" class="sheet-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">About Slides</a>
                <a href="{{ route('admin.programs.index') }}" class="sheet-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">Programs</a>
                <a href="{{ route('admin.campaigns.index') }}" class="sheet-link {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">Relief Campaigns</a>
                <a href="{{ route('admin.trustees.index') }}" class="sheet-link {{ request()->routeIs('admin.trustees.*') ? 'active' : '' }}">Trustees &amp; Pillars</a>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:10px; border-top:1px solid var(--rule);">
                <span style="font-size:12px; color:var(--muted);">{{ auth()->user()->email }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger-ghost btn-sm">Sign out</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const el = document.getElementById('flashSuccess');
            if (el) el.style.display = 'none';
        }, 4500);
    </script>
</body>
</html>
