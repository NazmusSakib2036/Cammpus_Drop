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
            @if(session('success'))
                window.showToast('success', "{{ session('success') }}");
            @endif
            @if(session('error'))
                window.showToast('error', "{{ session('error') }}");
            @endif
            @if(session('info'))
                window.showToast('info', "{{ session('info') }}");
            @endif
            @if(session('warning'))
                window.showToast('warning', "{{ session('warning') }}");
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>

