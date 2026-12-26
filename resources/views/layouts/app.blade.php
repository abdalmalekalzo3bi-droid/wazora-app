<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Wazora</title>
    <style>
        :root { --ink:#0f172a; --muted:#64748b; --line:#e2e8f0; --bg:#f8fafc; --brand:#16a34a; --card:#fff; }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) { --ink:#e2e8f0; --muted:#94a3b8; --line:#1e293b; --bg:#0b1120; --card:#111827; }
        }
        :root[data-theme="dark"] { --ink:#e2e8f0; --muted:#94a3b8; --line:#1e293b; --bg:#0b1120; --card:#111827; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: var(--bg); color: var(--ink); }
        header { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:14px 16px; background:var(--card); border-bottom:1px solid var(--line); flex-wrap:wrap; }
        header nav { display:flex; gap:14px; flex-wrap:wrap; }
        header a { color:var(--ink); text-decoration:none; font-size:14px; }
        header a.active { color: var(--brand); font-weight:600; }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:18px; margin-bottom:16px; }
        .btn { display:inline-block; background:var(--ink); color:var(--bg); border:0; border-radius:999px; padding:10px 18px; font-size:14px; font-weight:600; text-decoration:none; cursor:pointer; }
        .btn.secondary { background:transparent; color:var(--ink); border:1px solid var(--line); }
        .btn[disabled] { opacity:.5; cursor:not-allowed; }
        input, textarea, select { width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; background:var(--card); color:var(--ink); font:inherit; }
        label { display:block; font-size:13px; color:var(--muted); margin:10px 0 4px; }
        .muted { color:var(--muted); font-size:14px; }
        .flash { background:#dcfce7; color:#14532d; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:14px; }
        .error { background:#fee2e2; color:#7f1d1d; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:14px; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th, td { text-align:start; padding:10px 8px; border-bottom:1px solid var(--line); }
        .msg { padding:10px 12px; border-radius:10px; max-width:70%; margin:6px 0; font-size:14px; }
        .msg.in { background:var(--line); }
        .msg.out { background:#dcfce7; margin-inline-start:auto; color:#14532d; }
        .grid { display:grid; gap:16px; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        @media (max-width: 480px) { main { margin: 16px auto; } }
    </style>
</head>
<body>
<header>
    <strong>Wazora</strong>
    @auth
        <nav>
            <a href="{{ route('inbox') }}" class="{{ request()->routeIs('inbox*') ? 'active' : '' }}">Inbox</a>
            <a href="{{ route('numbers') }}" class="{{ request()->routeIs('numbers') ? 'active' : '' }}">Numbers</a>
            <a href="{{ route('templates') }}" class="{{ request()->routeIs('templates') ? 'active' : '' }}">Templates</a>
            <a href="{{ route('api-keys') }}" class="{{ request()->routeIs('api-keys') ? 'active' : '' }}">API keys</a>
            <a href="{{ route('billing') }}" class="{{ request()->routeIs('billing') ? 'active' : '' }}">Billing</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn secondary" type="submit">Log out</button>
        </form>
    @endauth
</header>
<main>
    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
