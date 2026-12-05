<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - ABC AI Assistant</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 220px;
            background: #1f2937;
            color: #ffffff;
            padding: 20px 0;
            flex-shrink: 0;
        }
        .sidebar .brand {
            padding: 0 20px 16px;
            font-size: 16px;
            font-weight: 700;
            border-bottom: 1px solid #374151;
        }
        .sidebar .brand small { display: block; font-weight: 400; color: #9ca3af; font-size: 12px; }
        .sidebar nav { margin-top: 12px; }
        .sidebar a {
            display: block;
            padding: 10px 20px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
        }
        .sidebar a:hover { background: #374151; color: #ffffff; }
        .sidebar a.active { background: #2563eb; color: #ffffff; }
        .content { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h2 { margin: 0; font-size: 18px; }
        .topbar .logout form { margin: 0; }
        .topbar .logout button {
            border: 1px solid #d1d5db;
            background: #ffffff;
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            font: inherit;
        }
        .main { padding: 24px; flex: 1; }
        .flash {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid;
            font-size: 14px;
        }
        .flash.success { background: #d1fae5; border-color: #a7f3d0; color: #065f46; }
        .flash.error { background: #fee2e2; border-color: #fecaca; color: #b91c1c; }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        th { background: #f9fafb; font-weight: 600; }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge.active { background: #d1fae5; color: #065f46; }
        .badge.inactive { background: #fee2e2; color: #b91c1c; }
        .badge.info { background: #dbeafe; color: #1e40af; }
        .actions { display: flex; gap: 6px; }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            cursor: pointer;
            font: inherit;
        }
        .btn.primary { background: #2563eb; border-color: #2563eb; color: #ffffff; }
        .btn.danger {
            background: #ffffff;
            border-color: #fecaca;
            color: #b91c1c;
        }
        .btn.small { padding: 4px 10px; font-size: 12px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
        .toolbar form.search { display: flex; gap: 8px; }
        .toolbar input[type="search"], .toolbar input[type="text"] {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px 20px;
        }
        .stat .value { font-size: 28px; font-weight: 700; }
        .stat .label { color: #6b7280; font-size: 13px; margin-top: 4px; }
        .ok { color: #059669; font-weight: 600; }
        .no { color: #b91c1c; font-weight: 600; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="number"],
        .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }
        .form-group textarea { min-height: 120px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #2563eb; }
        .form-group .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .checkbox { display: flex; align-items: center; gap: 8px; font-weight: 600; }
        .checkbox input { width: auto; }
        .pagination { display: flex; gap: 6px; margin-top: 16px; flex-wrap: wrap; }
        .pagination .page {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            text-decoration: none;
            color: #111827;
            background: #ffffff;
            font-size: 13px;
        }
        .pagination .page.active { background: #2563eb; color: #ffffff; border-color: #2563eb; }
        .pagination .page.disabled { color: #9ca3af; pointer-events: none; }
        .muted { color: #6b7280; font-size: 13px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 13px; }
        .hidden { display: none; }
        details.collapsible summary { cursor: pointer; font-weight: 600; }
        details.collapsible pre {
            background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px;
            padding: 12px; white-space: pre-wrap; font-family: inherit; font-size: 13px;
        }
        @media (max-width: 720px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                ABC AI Assistant
                <small>Panel Admin</small>
            </div>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">Artikel</a>
                <a href="{{ route('admin.chat-histories.index') }}" class="{{ request()->routeIs('admin.chat-histories.*') ? 'active' : '' }}">Riwayat Chat</a>
                <a href="{{ route('benchmark') }}" class="{{ request()->routeIs('benchmark') ? 'active' : '' }}">Benchmark DB</a>
                <a href="{{ route('benchmark.table') }}" class="{{ request()->routeIs('benchmark.table') ? 'active' : '' }}">Tabel Banding DB</a>
            </nav>
        </aside>
        <div class="content">
            <div class="topbar">
                <h2>@yield('title', 'Dashboard')</h2>
                <div class="logout">
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </div>
            <main class="main">
                @if (session('success'))
                    <div class="flash success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="flash error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>