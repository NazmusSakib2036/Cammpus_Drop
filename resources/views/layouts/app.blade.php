<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CampusDrop — AI-Powered 3D Campus Merchandise Marketplace')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700;900&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-violet-600 selection:text-white relative overflow-x-hidden" x-data="{ mobileOpen: false }">

    <!-- Navigation Header -->
    @include('partials.navbar')

    <!-- Main Content Area -->
    <main class="flex-grow">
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

