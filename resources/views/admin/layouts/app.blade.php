<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Админ-панель') — AuroraWear</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
            font-size: 14px;
        }
        a { color: inherit; text-decoration: none; }

        /* Layout */
        .adm-shell { display: flex; min-height: 100vh; }
        .adm-sidebar {
            width: 220px;
            flex-shrink: 0;
            background: #111827;
            color: #d1d5db;
            display: flex;
            flex-direction: column;
        }
        .adm-logo {
            padding: 16px;
            font-size: 15px;
            font-weight: 700;
            color: #f9fafb;
            border-bottom: 1px solid #374151;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .adm-logo span {
            font-size: 11px;
            font-weight: 400;
            color: #6b7280;
        }
        .adm-nav { padding: 10px 0; flex: 1; }
        .adm-nav-section {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b7280;
            padding: 10px 16px 4px;
        }
        .adm-nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            color: #d1d5db;
            font-size: 13px;
            border-left: 3px solid transparent;
            transition: background .15s;
        }
        .adm-nav a:hover { background: #1f2937; }
        .adm-nav a.active {
            background: #1f2937;
            color: #f9fafb;
            border-left-color: #3b82f6;
        }
        .adm-sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid #374151;
            font-size: 12px;
            color: #6b7280;
        }
        .adm-sidebar-footer a { color: #9ca3af; }

        /* Main */
        .adm-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .adm-topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
        }
        .adm-topbar-title { font-size: 16px; font-weight: 600; }
        .adm-topbar-user { color: #6b7280; }
        .adm-content { padding: 20px 24px; flex: 1; }

        /* Cards / Panels */
        .adm-panel {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }
        .adm-panel-head {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
        }

        /* Alert */
        .adm-alert {
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .adm-alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .adm-alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Table */
        .adm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .adm-table th {
            text-align: left;
            padding: 9px 12px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            color: #374151;
        }
        .adm-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        .adm-table tr:last-child td { border-bottom: none; }
        .adm-table tr:hover td { background: #fafafa; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; border-radius: 4px; font-size: 13px; cursor: pointer; border: 1px solid transparent; font-family: inherit; }
        .btn-primary { background: #2563eb; color: #fff; border-color: #2563eb; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #fff; color: #374151; border-color: #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-danger { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 4px 8px; font-size: 12px; }
        .btn-success { background: #16a34a; color: #fff; border-color: #16a34a; }
        .btn-success:hover { background: #15803d; }

        /* Badge */
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red   { background: #fee2e2; color: #991b1b; }
        .badge-blue  { background: #dbeafe; color: #1e40af; }
        .badge-yellow{ background: #fef9c3; color: #854d0e; }
        .badge-gray  { background: #f3f4f6; color: #374151; }

        /* Forms */
        .adm-form { max-width: 640px; }
        .adm-form-row { margin-bottom: 14px; }
        .adm-form-row label { display: block; font-weight: 600; margin-bottom: 4px; font-size: 13px; }
        .adm-form-row input[type=text],
        .adm-form-row input[type=number],
        .adm-form-row input[type=file],
        .adm-form-row select,
        .adm-form-row textarea {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 13px;
            font-family: inherit;
            background: #fff;
            color: #111827;
        }
        .adm-form-row textarea { resize: vertical; min-height: 90px; }
        .adm-form-row .hint { font-size: 11px; color: #6b7280; margin-top: 3px; }
        .adm-form-row .err  { font-size: 12px; color: #dc2626; margin-top: 3px; }
        .adm-checkbox-row { display: flex; align-items: center; gap: 8px; }
        .adm-checkbox-row input[type=checkbox] { width: 16px; height: 16px; }
        .adm-form-actions { display: flex; gap: 10px; margin-top: 18px; }

        /* Pagination */
        .adm-pagination { display: flex; gap: 4px; padding: 12px 16px; border-top: 1px solid #e5e7eb; }
        .adm-pagination a, .adm-pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 28px; height: 28px; padding: 0 6px;
            border: 1px solid #d1d5db; border-radius: 4px;
            font-size: 12px; color: #374151;
        }
        .adm-pagination .active { background: #2563eb; color: #fff; border-color: #2563eb; }
        .adm-pagination .disabled { color: #d1d5db; }

        /* Image gallery */
        .adm-img-preview { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .adm-img-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="adm-shell">
    <aside class="adm-sidebar">
        <div class="adm-logo">
            AW <span>Админ-панель</span>
        </div>
        <nav class="adm-nav">
            <div class="adm-nav-section">Каталог</div>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                📦 Товары
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                🗂 Категории
            </a>
            <div class="adm-nav-section">Магазин</div>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                🧾 Заказы
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                💬 Отзывы
            </a>
        </nav>
        <div class="adm-sidebar-footer">
            <div>{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}" style="margin-top:6px;">
                @csrf
                <button type="submit" style="background:none;border:none;padding:0;color:#9ca3af;cursor:pointer;font-size:12px;">Выйти →</button>
            </form>
            <div style="margin-top:8px;"><a href="{{ route('home') }}" target="_blank">← На сайт</a></div>
        </div>
    </aside>

    <div class="adm-main">
        <div class="adm-topbar">
            <div class="adm-topbar-title">@yield('page-title', 'Панель управления')</div>
            <div class="adm-topbar-user">{{ auth()->user()->email }}</div>
        </div>
        <div class="adm-content">
            @if(session('success'))
                <div class="adm-alert adm-alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="adm-alert adm-alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
