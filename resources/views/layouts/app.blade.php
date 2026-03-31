<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AuroraWear — интернет-магазин одежды')</title>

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
            font-size: 15px;
            line-height: 1.55;
        }
        a { color: inherit; text-decoration: none; }

        .aw-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .aw-container {
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header */
        header.aw-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .aw-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
        }
        .aw-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #111;
        }
        .aw-logo-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
        }
        .aw-logo-text-main {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -.3px;
        }
        .aw-logo-text-sub {
            font-size: 12px;
            color: #6b7280;
        }

        /* Nav bar */
        .aw-navbar {
            border-top: 1px solid #1d4ed8;
            border-bottom: 1px solid #1d4ed8;
            background: #eff6ff;
        }
        .aw-navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0;
            height: 46px;
        }
        nav.aw-nav {
            display: flex;
            gap: 0;
            height: 100%;
        }
        .aw-nav a {
            display: flex;
            align-items: center;
            padding: 0 18px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            border-bottom: 3px solid transparent;
            height: 100%;
            transition: color .15s, border-color .15s;
        }
        .aw-nav a:hover { color: #1d4ed8; }
        .aw-nav a.active {
            color: #1d4ed8;
            border-bottom-color: #1d4ed8;
        }
        .aw-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .aw-icon-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            color: #374151;
            cursor: pointer;
            gap: 4px;
            transition: border-color .15s, background .15s;
        }
        .aw-icon-btn:hover { border-color: #9ca3af; background: #f9fafb; }
        .aw-btn-primary {
            padding: 8px 18px;
            border-radius: 6px;
            border: none;
            background: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background .15s;
        }
        .aw-btn-primary:hover { background: #1d4ed8; }

        /* Main */
        .aw-main {
            flex: 1;
            padding: 28px 0 40px;
        }
        .aw-page-header {
            margin-bottom: 24px;
        }
        .aw-page-title {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
        }
        .aw-page-subtitle {
            margin: 0;
            font-size: 15px;
            color: #6b7280;
        }

        /* Footer */
        footer.aw-footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 16px 0;
            font-size: 13px;
            color: #6b7280;
        }
        .aw-footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .aw-footer-links {
            display: flex;
            gap: 16px;
        }
        .aw-footer-links a { color: #6b7280; }
        .aw-footer-links a:hover { color: #111827; }
    </style>
</head>
<body>
<div class="aw-shell">
    <header class="aw-header">
        <div class="aw-container aw-header-top">
            <a href="{{ route('home') }}" class="aw-logo">
                <div class="aw-logo-mark">A</div>
                <div>
                    <div class="aw-logo-text-main">AuroraWear</div>
                    <div class="aw-logo-text-sub">интернет-магазин одежды</div>
                </div>
            </a>
            <div class="aw-header-actions">
                <a href="{{ route('favorites.index') }}" class="aw-icon-btn">♡ Избранное</a>
                <a href="{{ route('cart.index') }}" class="aw-icon-btn">🛒 Корзина</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="aw-icon-btn">⚙ Админ</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="aw-btn-primary">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="aw-btn-primary">Войти</a>
                @endauth
            </div>
        </div>
        <div class="aw-navbar">
            <div class="aw-container aw-navbar-inner">
                <nav class="aw-nav">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
                    <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') || request()->routeIs('product.*') || request()->routeIs('catalog.category') ? 'active' : '' }}">Каталог</a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О нас</a>
                    <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
                    <a href="{{ route('reviews') }}" class="{{ request()->routeIs('reviews*') ? 'active' : '' }}">Отзывы</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="aw-main">
        <div class="aw-container">
            @yield('content')
        </div>
    </main>

    <footer class="aw-footer">
        <div class="aw-container aw-footer-inner">
            <div>© {{ date('Y') }} AuroraWear. Стиль, который подсвечивает ваш день.</div>
            <div class="aw-footer-links">
                <a href="{{ route('catalog.index') }}">Каталог</a>
                <a href="{{ route('about') }}">О нас</a>
                <a href="{{ route('contacts') }}">Контакты</a>
                <a href="{{ route('reviews') }}">Отзывы</a>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
