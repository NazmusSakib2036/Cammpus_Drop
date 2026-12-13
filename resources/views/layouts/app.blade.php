<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CampusDrop — Customize Cloth Store')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-icon.jpg') }}">

    <!-- Instant Dark/Light Theme Script & Engine (prevents flash & guaranteed instant execution) -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'light') {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                } else if (savedTheme === 'dark') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();

        window.toggleTheme = function() {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            if (isDark) {
                html.classList.remove('dark');
                html.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                html.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            }
            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { theme: isDark ? 'light' : 'dark', isDark: !isDark }
            }));
            document.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { theme: isDark ? 'light' : 'dark', isDark: !isDark }
            }));
        };

        window.cdHexToCmyk = function(hex) {
            if (!hex || typeof hex !== 'string') return { c: 0, m: 0, y: 0, k: 100, formatted: 'CMYK(0, 0, 0, 100)', short: 'C0 M0 Y0 K100', hex: '#000000' };
            let h = hex.trim().replace('#', '');
            if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
            if (!/^[0-9a-fA-F]{6}$/.test(h)) return { c: 64, m: 45, y: 0, k: 84, formatted: 'CMYK(64, 45, 0, 84)', short: 'C64 M45 Y0 K84', hex: '#0F172A' };
            const r = parseInt(h.slice(0, 2), 16) / 255;
            const g = parseInt(h.slice(2, 4), 16) / 255;
            const b = parseInt(h.slice(4, 6), 16) / 255;
            const kVal = 1 - Math.max(r, g, b);
            if (kVal >= 0.9999) {
                return { c: 0, m: 0, y: 0, k: 100, formatted: 'CMYK(0, 0, 0, 100)', short: 'C0 M0 Y0 K100', hex: '#' + h.toUpperCase() };
            }
            const d = 1 - kVal;
            const c = Math.round(((1 - r - kVal) / d) * 100);
            const m = Math.round(((1 - g - kVal) / d) * 100);
            const y = Math.round(((1 - b - kVal) / d) * 100);
            const k = Math.round(kVal * 100);
            return {
                c, m, y, k,
                hex: '#' + h.toUpperCase(),
                formatted: `CMYK(${c}, ${m}, ${y}, ${k})`,
                short: `C${c} M${m} Y${y} K${k}`,
            };
        };

        window.cdCmykToHex = function(c, m, y, k) {
            const nc = Math.max(0, Math.min(100, Number(c) || 0)) / 100;
            const nm = Math.max(0, Math.min(100, Number(m) || 0)) / 100;
            const ny = Math.max(0, Math.min(100, Number(y) || 0)) / 100;
            const nk = Math.max(0, Math.min(100, Number(k) || 0)) / 100;
            const r = Math.round(255 * (1 - nc) * (1 - nk));
            const g = Math.round(255 * (1 - nm) * (1 - nk));
            const b = Math.round(255 * (1 - ny) * (1 - nk));
            const toHex = (n) => n.toString(16).padStart(2, '0').toUpperCase();
            return '#' + toHex(r) + toHex(g) + toHex(b);
        };
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;600;700;900&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans antialiased {{ request()->routeIs('editor.*') ? 'h-[100dvh] overflow-hidden' : 'min-h-screen flex flex-col' }} selection:bg-violet-600 selection:text-white relative overflow-x-hidden" x-data="{ mobileOpen: false }">

    <!-- Navigation Header (Omitted on dedicated studio pages like editor) -->
    @if(!request()->routeIs('editor.*'))
        @include('partials.navbar')
    @endif

    <!-- Main Content Area -->
    <main class="{{ request()->routeIs('editor.*') ? 'h-[100dvh] overflow-hidden' : 'flex-grow' }}">
        @yield('content')
    </main>

    <!-- Footer (Omitted on dedicated studio pages like editor) -->
    @if(!request()->routeIs('editor.*'))
        @include('partials.footer')
    @endif

    <!-- Flash Messages Listener -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.showToast !== 'function') return;
            @if(session('success'))
                window.showToast('success', @json(session('success')));
            @endif
            @if(session('error'))
                window.showToast('error', @json(session('error')));
            @endif
            @if(session('info'))
                window.showToast('info', @json(session('info')));
            @endif
            @if(session('warning'))
                window.showToast('warning', @json(session('warning')));
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>

