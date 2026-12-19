<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', 'DuitKu')</title>

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('duitku_theme');
                var theme = (saved === 'dark' || saved === 'light') ? saved : 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (_) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @elseif (file_exists(public_path('build/manifest.json')) && file_exists(resource_path('css/app.css')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        :root,
        html[data-theme="light"] {
            --dk-bg: #f8fafc;
            --dk-surface: #ffffff;
            --dk-surface-alt: #f8fafc;
            --dk-hover: #f1f5f9;
            --dk-border: #e2e8f0;
            --dk-border-strong: #cbd5e1;
            --dk-text: #0f172a;
            --dk-text-muted: #64748b;
            --dk-nav-text: #334155;
            --dk-accent: #2563eb;
            --dk-toast-bg: #0f172a;
            --dk-toast-text: #ffffff;
            --dk-splash-bg: rgba(248, 250, 252, 0.94);
            --dk-shadow: 0 14px 30px rgba(15, 23, 42, 0.22);
            --dk-chart-grid: #e2e8f0;
            --dk-chart-tick: #64748b;
            --dk-chart-border: #ffffff;
        }

        html[data-theme="dark"] {
            --dk-bg: #0b1120;
            --dk-surface: #111827;
            --dk-surface-alt: #1e293b;
            --dk-hover: #1f2937;
            --dk-border: #263244;
            --dk-border-strong: #3b4c66;
            --dk-text: #f1f5f9;
            --dk-text-muted: #94a3b8;
            --dk-nav-text: #cbd5e1;
            --dk-accent: #3b82f6;
            --dk-toast-bg: #1e293b;
            --dk-toast-text: #f8fafc;
            --dk-splash-bg: rgba(11, 17, 32, 0.94);
            --dk-shadow: 0 14px 30px rgba(0, 0, 0, 0.45);
            --dk-chart-grid: rgba(148, 163, 184, 0.16);
            --dk-chart-tick: #94a3b8;
            --dk-chart-border: #111827;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--dk-bg);
            color: var(--dk-text);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .duitku-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .duitku-sidebar {
            width: 15.5rem;
            flex-shrink: 0;
            background: var(--dk-surface);
            border-right: 1px solid var(--dk-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.25rem 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
            box-sizing: border-box;
        }
        .duitku-main-wrap {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .duitku-topbar {
            background: var(--dk-surface);
            border-bottom: 1px solid var(--dk-border);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .duitku-menu-btn,
        .duitku-theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--dk-surface-alt);
            border: 1px solid var(--dk-border-strong);
            border-radius: 0.65rem;
            width: 2.35rem;
            height: 2.35rem;
            padding: 0;
            color: var(--dk-text);
            cursor: pointer;
            flex-shrink: 0;
        }
        .duitku-theme-btn:hover,
        .duitku-menu-btn:hover {
            background: var(--dk-hover);
        }
        .duitku-theme-btn .icon-sun { display: none; }
        .duitku-theme-btn .icon-moon { display: block; }
        html[data-theme="dark"] .duitku-theme-btn .icon-sun { display: block; }
        html[data-theme="dark"] .duitku-theme-btn .icon-moon { display: none; }

        .duitku-brand-text {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--dk-text);
            letter-spacing: -0.01em;
        }
        .duitku-logout-btn {
            width: 100%;
            text-align: left;
            background: none;
            border: 0;
            padding: 0.6rem 0.9rem;
            border-radius: 0.65rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dk-text-muted);
            cursor: pointer;
        }
        .duitku-logout-btn:hover {
            background: var(--dk-hover);
            color: var(--dk-text);
        }
        .duitku-user-name {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--dk-text);
            line-height: 1.2;
        }
        .duitku-user-role {
            font-size: 0.75rem;
            color: var(--dk-text-muted);
            line-height: 1.2;
        }
        @media (min-width: 1024px) {
            .duitku-menu-btn {
                display: none !important;
            }
        }
        .duitku-content {
            padding: 1.25rem 1.5rem 2rem;
            max-width: 82rem;
            width: 100%;
            margin: 0 auto;
            box-sizing: border-box;
        }
        .duitku-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.68rem 0.9rem;
            border-radius: 0.65rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dk-nav-text);
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .duitku-nav-link:hover {
            background: var(--dk-hover);
            color: var(--dk-text);
        }
        .duitku-nav-link.is-active {
            background: var(--dk-accent);
            color: #ffffff;
            font-weight: 600;
        }
        .duitku-toast-stack {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 70;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            max-width: 24rem;
            width: calc(100% - 2rem);
            pointer-events: none;
        }
        .duitku-toast {
            pointer-events: auto;
            background: var(--dk-toast-bg);
            color: var(--dk-toast-text);
            border-radius: 0.75rem;
            padding: 0.8rem 1rem;
            box-shadow: var(--dk-shadow);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            border-left: 4px solid var(--dk-accent);
        }
        .duitku-toast.is-success { border-left-color: #10b981; }
        .duitku-toast.is-error { border-left-color: #f43f5e; }
        .duitku-mobile-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 50;
        }
        .duitku-mobile-backdrop.is-open { display: block; }

        @media (max-width: 1023px) {
            .duitku-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                height: 100vh;
                z-index: 55;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }
            .duitku-sidebar.is-open {
                transform: translateX(0);
            }
            .duitku-topbar {
                padding: 0.75rem 1rem;
            }
            .duitku-content {
                padding: 1rem;
            }
        }
    </style>
    @stack('styles')

    <style id="duitku-theme-override">
        html[data-theme="dark"] { color-scheme: dark; }
        html[data-theme="light"] { color-scheme: light; }

        html[data-theme="dark"] .duitku-main-wrap .bg-white,
        html[data-theme="dark"] .duitku-content .bg-white,
        html[data-theme="dark"] .duitku-page-card,
        html[data-theme="dark"] .duitku-card,
        html[data-theme="dark"] .duitku-trx-card,
        html[data-theme="dark"] .duitku-modal-box,
        html[data-theme="dark"] [class*="bg-white"] {
            background-color: var(--dk-surface) !important;
            color: var(--dk-text) !important;
        }
        html[data-theme="dark"] .duitku-content .bg-slate-50,
        html[data-theme="dark"] .duitku-content .bg-slate-100,
        html[data-theme="dark"] .duitku-table thead,
        html[data-theme="dark"] .duitku-table th {
            background-color: var(--dk-surface-alt) !important;
            color: var(--dk-text-muted) !important;
        }
        html[data-theme="dark"] .duitku-content [class*="border-slate-"],
        html[data-theme="dark"] .duitku-card,
        html[data-theme="dark"] .duitku-trx-card,
        html[data-theme="dark"] .duitku-modal-box,
        html[data-theme="dark"] .duitku-table th,
        html[data-theme="dark"] .duitku-table td {
            border-color: var(--dk-border) !important;
        }
        html[data-theme="dark"] .duitku-content h1,
        html[data-theme="dark"] .duitku-content h2,
        html[data-theme="dark"] .duitku-content h3,
        html[data-theme="dark"] .duitku-content .text-slate-900,
        html[data-theme="dark"] .duitku-content .text-slate-800,
        html[data-theme="dark"] .duitku-content .font-bold,
        html[data-theme="dark"] .duitku-content .font-semibold,
        html[data-theme="dark"] .duitku-table td {
            color: var(--dk-text) !important;
        }
        html[data-theme="dark"] .duitku-content p,
        html[data-theme="dark"] .duitku-content label,
        html[data-theme="dark"] .duitku-content .text-slate-700,
        html[data-theme="dark"] .duitku-content .text-slate-600,
        html[data-theme="dark"] .duitku-content .text-slate-500,
        html[data-theme="dark"] .duitku-content .text-slate-400 {
            color: var(--dk-text-muted) !important;
        }
        html[data-theme="dark"] .duitku-input,
        html[data-theme="dark"] .duitku-trx-input,
        html[data-theme="dark"] .duitku-btn-cancel,
        html[data-theme="dark"] input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea {
            background-color: var(--dk-surface-alt) !important;
            border-color: var(--dk-border-strong) !important;
            color: var(--dk-text) !important;
        }
        html[data-theme="dark"] .duitku-content .text-emerald-600,
        html[data-theme="dark"] .duitku-content .text-emerald-700 {
            color: #34d399 !important;
        }
        html[data-theme="dark"] .duitku-content .text-rose-600,
        html[data-theme="dark"] .duitku-content .text-rose-700 {
            color: #fb7185 !important;
        }
        html[data-theme="dark"] .duitku-content .text-blue-600,
        html[data-theme="dark"] .duitku-content .text-blue-700 {
            color: #60a5fa !important;
        }
        html[data-theme="dark"] .duitku-content .bg-blue-600,
        html[data-theme="dark"] .duitku-content .duitku-trx-btn-primary,
        html[data-theme="dark"] .duitku-content .duitku-btn-primary,
        html[data-theme="dark"] .duitku-content button[type="submit"].bg-blue-600,
        html[data-theme="dark"] .duitku-content a.bg-blue-600 {
            background-color: var(--dk-accent) !important;
            color: #ffffff !important;
        }
        html[data-theme="dark"] .duitku-content .bg-emerald-50 {
            background-color: rgba(16, 185, 129, 0.16) !important;
            color: #6ee7b7 !important;
        }
        html[data-theme="dark"] .duitku-content .bg-rose-50 {
            background-color: rgba(244, 63, 94, 0.16) !important;
            color: #fda4af !important;
        }
        html[data-theme="dark"] .duitku-content .bg-blue-50 {
            background-color: rgba(59, 130, 246, 0.16) !important;
            color: #93c5fd !important;
        }

        html[data-theme="dark"] .duitku-content a[href*="categories"]:not([class*="btn"]):not(.duitku-nav-link),
        html[data-theme="dark"] .duitku-content a[href*="tasks"]:not([class*="btn"]):not(.duitku-nav-link),
        html[data-theme="dark"] .duitku-content a[href*="transactions"]:not([class*="btn"]):not(.duitku-nav-link),
        html[data-theme="dark"] .duitku-content a[href*="profile"]:not([class*="btn"]):not(.duitku-nav-link) {
            background-color: transparent !important;
            border: 0 !important;
            color: #60a5fa !important;
            padding: 0 !important;
        }
        html[data-theme="dark"] .duitku-content a[href*="categories"]:not([class*="btn"]):not(.duitku-nav-link):hover,
        html[data-theme="dark"] .duitku-content a[href*="tasks"]:not([class*="btn"]):not(.duitku-nav-link):hover,
        html[data-theme="dark"] .duitku-content a[href*="transactions"]:not([class*="btn"]):not(.duitku-nav-link):hover,
        html[data-theme="dark"] .duitku-content a[href*="profile"]:not([class*="btn"]):not(.duitku-nav-link):hover {
            background-color: transparent !important;
            color: #93c5fd !important;
            text-decoration: underline;
        }

        html[data-theme="dark"] .duitku-content button[type="reset"],
        html[data-theme="dark"] .duitku-content .duitku-trx-btn-dark,
        html[data-theme="dark"] .duitku-content .duitku-btn-dark,
        html[data-theme="dark"] .duitku-content form[method="GET"] button[type="submit"],
        html[data-theme="dark"] .duitku-content form[method="GET"] a.btn,
        html[data-theme="dark"] .duitku-content form[method="GET"] a[class*="reset"] {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
        }
        html[data-theme="dark"] .duitku-content button[type="reset"]:hover,
        html[data-theme="dark"] .duitku-content .duitku-trx-btn-dark:hover,
        html[data-theme="dark"] .duitku-content .duitku-btn-dark:hover,
        html[data-theme="dark"] .duitku-content form[method="GET"] button[type="submit"]:hover,
        html[data-theme="dark"] .duitku-content form[method="GET"] a.btn:hover,
        html[data-theme="dark"] .duitku-content form[method="GET"] a[class*="reset"]:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        html[data-theme="dark"] .duitku-table tbody tr:hover {
            background-color: var(--dk-hover) !important;
        }
        html[data-theme="dark"] .duitku-splash {
            background: var(--dk-splash-bg) !important;
        }
        html[data-theme="dark"] .duitku-splash-text {
            color: var(--dk-nav-text) !important;
        }
    </style>
</head>
<body>
@include('partials.login-preloader')

@php
    $authUser = auth()->user();
    $displayRole = $authUser->role_label ?? 'Mahasiswa';
    $flashSuccess = session('success') ?? session('status');
    $flashError = session('error');
@endphp

<div id="duitku-mobile-backdrop" class="duitku-mobile-backdrop"></div>

<div id="duitku-toast-stack" class="duitku-toast-stack" aria-live="polite">
    @if ($flashSuccess)
        <div class="duitku-toast is-success" data-auto-toast>
            <div style="min-width:0;">
                <div style="font-size:0.8125rem;font-weight:600;line-height:1.35;">{{ $flashSuccess }}</div>
                <div class="duitku-toast-time" style="font-size:0.6875rem;color:#cbd5e1;margin-top:0.2rem;"></div>
            </div>
            <button type="button" onclick="this.closest('.duitku-toast').remove()" style="background:none;border:0;color:#94a3b8;font-size:1.1rem;line-height:1;cursor:pointer;padding:0;">&times;</button>
        </div>
    @endif

    @if ($flashError)
        <div class="duitku-toast is-error" data-auto-toast>
            <div style="min-width:0;">
                <div style="font-size:0.8125rem;font-weight:600;line-height:1.35;">{{ $flashError }}</div>
                <div class="duitku-toast-time" style="font-size:0.6875rem;color:#fecdd3;margin-top:0.2rem;"></div>
            </div>
            <button type="button" onclick="this.closest('.duitku-toast').remove()" style="background:none;border:0;color:#fda4af;font-size:1.1rem;line-height:1;cursor:pointer;padding:0;">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="duitku-toast is-error" data-auto-toast>
            <div style="min-width:0;">
                <div style="font-size:0.8125rem;font-weight:600;line-height:1.35;">{{ $errors->first() }}</div>
                <div class="duitku-toast-time" style="font-size:0.6875rem;color:#fecdd3;margin-top:0.2rem;"></div>
            </div>
            <button type="button" onclick="this.closest('.duitku-toast').remove()" style="background:none;border:0;color:#fda4af;font-size:1.1rem;line-height:1;cursor:pointer;padding:0;">&times;</button>
        </div>
    @endif
</div>

<div class="duitku-shell">
    <aside id="duitku-sidebar" class="duitku-sidebar">
        <div>
            <div style="display:flex;align-items:center;gap:0.7rem;padding:0.25rem 0.5rem 1.25rem;">
                <div style="width:2.25rem;height:2.25rem;border-radius:0.65rem;background:var(--dk-accent);color:#ffffff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;">
                    D
                </div>
                <span class="duitku-brand-text">DuitKu</span>
            </div>

            <nav style="display:flex;flex-direction:column;gap:0.25rem;">
                <a href="{{ route('dashboard') }}" class="duitku-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="duitku-nav-link {{ request()->routeIs('transactions.*') ? 'is-active' : '' }}">Catatan Kas</a>
                <a href="{{ route('categories.index') }}" class="duitku-nav-link {{ request()->routeIs('categories.*') ? 'is-active' : '' }}">Kategori</a>
                <a href="{{ route('tasks.index') }}" class="duitku-nav-link {{ request()->routeIs('tasks.*') ? 'is-active' : '' }}">Pengingat Tugas</a>
                <a href="{{ route('reports.index') }}" class="duitku-nav-link {{ request()->routeIs('reports.*') ? 'is-active' : '' }}">Laporan</a>
                <a href="{{ route('profile.edit') }}" class="duitku-nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Pengaturan</a>
            </nav>
        </div>

        @auth
            <form method="POST" action="{{ route('logout') }}" style="margin:0;padding-top:1rem;border-top:1px solid var(--dk-border);">
                @csrf
                <button type="submit" class="duitku-logout-btn">Keluar akun</button>
            </form>
        @endauth
    </aside>

    <div class="duitku-main-wrap">
        <header class="duitku-topbar">
            <div style="display:flex;align-items:center;gap:0.75rem;min-width:0;flex:1 1 auto;">
                <button type="button" id="btn-toggle-sidebar" aria-label="Buka menu" class="duitku-menu-btn">&#9776;</button>
            </div>

            <div style="display:flex;align-items:center;gap:0.75rem;flex-shrink:0;">
                <button type="button" id="btn-toggle-theme" class="duitku-theme-btn" aria-label="Ganti tema" title="Ganti tema">
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                </button>

                @auth
                    <div style="text-align:right;flex-shrink:0;">
                        <div class="duitku-user-name">{{ $authUser->name }}</div>
                        <div class="duitku-user-role">{{ $displayRole }}</div>
                    </div>
                @endauth
            </div>
        </header>

        <main class="duitku-content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }

        const themeBtn = document.getElementById('btn-toggle-theme');

        function getCurrentTheme() {
            const attr = document.documentElement.getAttribute('data-theme');
            return attr === 'dark' ? 'dark' : 'light';
        }

        function syncChartsWithTheme() {
            if (!window.Chart || !Chart.instances) return;
            const styles = getComputedStyle(document.documentElement);
            const gridColor = styles.getPropertyValue('--dk-chart-grid').trim();
            const tickColor = styles.getPropertyValue('--dk-chart-tick').trim();
            const borderColor = styles.getPropertyValue('--dk-chart-border').trim();

            Object.values(Chart.instances).forEach(function (chart) {
                if (!chart || !chart.options) return;
                if (chart.options.scales) {
                    Object.values(chart.options.scales).forEach(function (scale) {
                        if (scale.grid) scale.grid.color = gridColor;
                        if (scale.ticks) scale.ticks.color = tickColor;
                    });
                }
                if (chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.labels) {
                    chart.options.plugins.legend.labels.color = tickColor;
                }
                if (chart.data && Array.isArray(chart.data.datasets)) {
                    chart.data.datasets.forEach(function (ds) {
                        if (chart.config && chart.config.type === 'doughnut') {
                            ds.borderColor = borderColor;
                        }
                    });
                }
                chart.update('none');
            });
        }

        function applyTheme(theme) {
            const safe = theme === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', safe);
            try { localStorage.setItem('duitku_theme', safe); } catch (_) {}
            syncChartsWithTheme();
            document.dispatchEvent(new CustomEvent('duitku:theme-change', { detail: { theme: safe } }));
        }

        applyTheme(getCurrentTheme());
        setTimeout(syncChartsWithTheme, 120);

        themeBtn?.addEventListener('click', function () {
            applyTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark');
        });

        const sidebar = document.getElementById('duitku-sidebar');
        const backdrop = document.getElementById('duitku-mobile-backdrop');
        const toggleBtn = document.getElementById('btn-toggle-sidebar');

        function closeSidebar() {
            sidebar?.classList.remove('is-open');
            backdrop?.classList.remove('is-open');
        }

        toggleBtn?.addEventListener('click', function () {
            sidebar?.classList.toggle('is-open');
            backdrop?.classList.toggle('is-open');
        });
        backdrop?.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSidebar();
                document.querySelectorAll('.duitku-modal-backdrop.is-open').forEach(function (modal) {
                    modal.classList.remove('is-open');
                });
            }
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (e.defaultPrevented) {
                window.DuitKuPreloader?.hide();
                return;
            }
            if (form.method && form.method.toLowerCase() === 'get') return;

            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.dataset.submitting === '1') return;
            btn.dataset.submitting = '1';
            setTimeout(function () { btn.disabled = true; }, 0);
        });

        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');

        document.querySelectorAll('[data-auto-toast]').forEach(function (toast) {
            const timeEl = toast.querySelector('.duitku-toast-time');
            if (timeEl) timeEl.textContent = 'Pukul ' + hh + ':' + mm;
            setTimeout(function () {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.25s ease';
                setTimeout(function () { toast.remove(); }, 260);
            }, 4200);
        });
    });
</script>
@stack('scripts')
</body>
</html>