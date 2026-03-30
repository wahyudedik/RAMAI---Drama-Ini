<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nonton Drama China Sub Indo') — DramaCina</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg: #06060a;
            --surface: #0f1014;
            --surface-2: #16171d;
            --surface-3: #1e1f27;
            --border: #1e1f27;
            --text: #e8e8ed;
            --text-2: #9395a1;
            --text-3: #5d5f6e;
            --accent: #e63946;
            --accent-hover: #c1121f;
            --gold: #f5c518;
            --radius: 10px;
            --radius-sm: 6px;
            --shadow: 0 4px 24px rgba(0,0,0,0.4);
            --transition: 0.25s cubic-bezier(.4,0,.2,1);
        }
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: var(--bg); color: var(--text); line-height: 1.6; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        img { display: block; }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 24px; }

        /* ── Header ── */
        .site-header { position: sticky; top: 0; z-index: 200; background: rgba(6,6,10,0.85); backdrop-filter: blur(16px) saturate(180%); border-bottom: 1px solid rgba(255,255,255,0.04); }
        .header-inner { display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
        .logo { display: flex; align-items: center; gap: 8px; font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .logo-icon { width: 32px; height: 32px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; font-weight: 800; }
        .logo-text { color: #fff; }
        .logo-text span { color: var(--gold); }

        .nav-links { display: flex; align-items: center; gap: 2px; }
        .nav-links a { padding: 8px 16px; border-radius: var(--radius-sm); font-size: 14px; font-weight: 500; color: var(--text-2); transition: var(--transition); position: relative; }
        .nav-links a:hover { color: #fff; background: var(--surface-2); }
        .nav-links a.active { color: #fff; }
        .nav-links a.active::after { content: ''; position: absolute; bottom: -1px; left: 50%; transform: translateX(-50%); width: 20px; height: 2px; background: var(--accent); border-radius: 1px; }

        .search-form { position: relative; }
        .search-form input { width: 260px; padding: 9px 16px 9px 40px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 24px; color: #fff; font-size: 13px; font-family: inherit; transition: var(--transition); outline: none; }
        .search-form input:focus { border-color: var(--accent); background: var(--surface-3); width: 300px; }
        .search-form input::placeholder { color: var(--text-3); }
        .search-form button { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-3); font-size: 16px; line-height: 1; }
        .search-form button:hover { color: var(--text-2); }

        .mobile-toggle { display: none; background: none; border: none; color: var(--text-2); font-size: 24px; cursor: pointer; padding: 4px; }

        /* ── Main ── */
        main { min-height: calc(100vh - 64px - 80px); padding: 32px 0 48px; }

        /* ── Footer ── */
        .site-footer { border-top: 1px solid var(--border); padding: 28px 0; }
        .footer-inner { display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: 13px; color: var(--text-3); }
        .footer-links { display: flex; gap: 20px; }
        .footer-links a { font-size: 13px; color: var(--text-3); transition: var(--transition); }
        .footer-links a:hover { color: var(--text); }

        /* ── Section ── */
        .section { margin-bottom: 40px; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .section-title { font-size: 18px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 10px; }
        .section-title::before { content: ''; width: 3px; height: 18px; background: var(--accent); border-radius: 2px; }
        .section-link { font-size: 13px; color: var(--text-3); transition: var(--transition); }
        .section-link:hover { color: var(--accent); }

        /* ── Grid ── */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(175px, 1fr)); gap: 20px; }
        .grid-wide { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }

        /* ── Card ── */
        .card { position: relative; border-radius: var(--radius); overflow: hidden; background: var(--surface); transition: var(--transition); }
        .card:hover { transform: translateY(-6px); box-shadow: 0 12px 40px rgba(230,57,70,0.12); }
        .card-img { position: relative; overflow: hidden; aspect-ratio: 2/3; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
        .card:hover .card-img img { transform: scale(1.06); }
        .card-img::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 50%; background: linear-gradient(transparent, rgba(6,6,10,0.9)); pointer-events: none; }
        .card-overlay { position: absolute; inset: 0; background: rgba(6,6,10,0.6); opacity: 0; transition: var(--transition); display: flex; align-items: center; justify-content: center; }
        .card:hover .card-overlay { opacity: 1; }
        .card-play { width: 48px; height: 48px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; transform: scale(0.8); transition: var(--transition); }
        .card:hover .card-play { transform: scale(1); }
        .card-play svg { width: 20px; height: 20px; fill: #fff; margin-left: 2px; }
        .card-badge { position: absolute; top: 8px; left: 8px; padding: 3px 10px; border-radius: 4px; font-size: 10px; font-weight: 700; color: #fff; z-index: 2; letter-spacing: 0.3px; text-transform: uppercase; }
        .card-body { padding: 12px 14px 14px; }
        .card-title { font-size: 13px; font-weight: 600; color: var(--text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4; }
        .card-meta { font-size: 11px; color: var(--text-3); margin-top: 6px; display: flex; align-items: center; gap: 6px; }
        .card-meta .dot { width: 3px; height: 3px; border-radius: 50%; background: var(--text-3); }

        /* ── Buttons ── */
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: var(--radius-sm); font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; border: none; transition: var(--transition); }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-hover); transform: translateY(-1px); }
        .btn-secondary { background: var(--surface-2); color: var(--text-2); border: 1px solid var(--border); }
        .btn-secondary:hover { background: var(--surface-3); color: #fff; border-color: var(--text-3); }
        .btn-sm { padding: 7px 14px; font-size: 13px; }

        /* ── Tags ── */
        .tag { display: inline-block; padding: 4px 12px; background: var(--surface-2); border-radius: 20px; font-size: 12px; color: var(--text-2); font-weight: 500; transition: var(--transition); }
        .tag:hover { background: var(--surface-3); color: var(--text); }

        /* ── Alerts ── */
        .alert { padding: 14px 20px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: rgba(34,197,94,0.1); color: #4ade80; border: 1px solid rgba(34,197,94,0.15); }
        .alert-error { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.15); }

        /* ── Empty State ── */
        .empty { text-align: center; padding: 60px 20px; color: var(--text-3); }
        .empty-icon { font-size: 48px; margin-bottom: 12px; opacity: 0.3; }
        .empty p { font-size: 15px; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .header-inner { flex-wrap: wrap; height: auto; padding: 12px 0; }
            .nav-links { display: none; width: 100%; order: 3; flex-direction: column; gap: 0; padding-top: 8px; border-top: 1px solid var(--border); }
            .nav-links.open { display: flex; }
            .nav-links a { padding: 10px 0; border-radius: 0; }
            .mobile-toggle { display: block; }
            .search-form { order: 2; flex: 1; }
            .search-form input { width: 100%; }
            .search-form input:focus { width: 100%; }
            .grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; }
            .footer-inner { flex-direction: column; gap: 12px; text-align: center; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">
                <div class="logo-icon">华</div>
                <div class="logo-text">Drama<span>Cina</span></div>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('ongoing') }}" class="{{ request()->routeIs('ongoing') ? 'active' : '' }}">Ongoing</a>
                <a href="{{ route('completed') }}" class="{{ request()->routeIs('completed') ? 'active' : '' }}">Completed</a>
                <a href="{{ route('popular') }}" class="{{ request()->routeIs('popular') ? 'active' : '' }}">Populer</a>
                <a href="{{ route('genres') }}" class="{{ request()->routeIs('genres', 'genre') ? 'active' : '' }}">Genre</a>
            </nav>

            <form action="{{ route('search') }}" method="GET" class="search-form">
                <button type="submit" aria-label="Cari">🔍</button>
                <input type="text" name="q" placeholder="Cari drama china..." value="{{ request('q') }}" autocomplete="off">
            </form>

            <button class="mobile-toggle" onclick="document.getElementById('navLinks').classList.toggle('open')" aria-label="Menu">☰</button>
        </div>
    </header>

    <main>
        <div class="container">
            @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">✕ {{ session('error') }}</div>@endif
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-copy">© {{ date('Y') }} DramaCina — Nonton Drama China Sub Indo Gratis</div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('ongoing') }}">Ongoing</a>
                <a href="{{ route('completed') }}">Completed</a>
                <a href="{{ route('popular') }}">Populer</a>
                <a href="{{ route('genres') }}">Genre</a>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
