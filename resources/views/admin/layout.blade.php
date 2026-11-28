<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — आपुलकी पुणे CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F6F4F0;
            --surface: #FFFFFF;
            --sidebar: #1F1A17;
            --accent: #D35400;
            --accent-hover: #B84700;
            --text: #2C241E;
            --muted: #6E655E;
            --border: #E5DFD7;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Mukta', system-ui, sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--sidebar); color: #fff; display: flex; flex-direction: column; padding: 1.5rem 1rem; flex-shrink: 0; }
        .sidebar-brand { font-size: 1.25rem; font-weight: 700; padding: 0 0.75rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.6rem; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 0.35rem; flex: 1; }
        .sidebar-nav a { color: #D6CFC7; text-decoration: none; padding: 0.65rem 0.9rem; border-radius: 8px; font-weight: 500; transition: 0.15s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: var(--accent); color: #fff; }
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .content { padding: 2rem; max-width: 1150px; width: 100%; }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1.1rem; border-radius: 8px; border: none; font-family: inherit; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 0.92rem; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-danger { background: #C0392B; color: #fff; }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.82rem; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; }
        .field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 0.9rem; }
        .field label { font-size: 0.88rem; font-weight: 600; color: var(--muted); }
        .field input, .field textarea, .field select { padding: 0.6rem 0.8rem; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 0.95rem; background: #fff; }
        .alert-success { background: #E8F8F0; border: 1px solid #27AE60; color: #1E8449; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { font-size: 0.85rem; color: var(--muted); text-transform: uppercase; }
        .thumb { width: 72px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border); }
        @media (max-width: 860px) { body { flex-direction: column; } .sidebar { width: 100%; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">आपुलकी CMS</div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Site Settings & Hero</a>
            <a href="{{ route('admin.slides.index') }}" class="{{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">About Slides</a>
            <a href="{{ route('admin.programs.index') }}" class="{{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">Programs (कार्यक्षेत्र)</a>
            <a href="{{ route('admin.campaigns.index') }}" class="{{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">Relief Campaigns</a>
            <a href="{{ route('admin.trustees.index') }}" class="{{ request()->routeIs('admin.trustees.*') ? 'active' : '' }}">Trustees & Pillars</a>
            <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">Photo Gallery</a>
            <a href="{{ route('admin.inquiries.index') }}" class="{{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">Inquiries & Receipts</a>
        </nav>
        <div style="padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline" style="color: #fff; border-color: rgba(255,255,255,0.2); justify-content: center;">View Live Site ↗</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;">Logout</button>
            </form>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <h2>@yield('title', 'Dashboard')</h2>
            <span style="font-size: 0.9rem; color: var(--muted);">{{ auth()->user()->email }}</span>
        </header>
        <div class="content">
            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div style="background:#FDEDEC; border:1px solid #E74C3C; color:#C0392B; padding:0.85rem 1rem; border-radius:8px; margin-bottom:1.25rem;">
                    <ul style="margin-left:1.2rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>

