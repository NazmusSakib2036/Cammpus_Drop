<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code', 'Error') — @yield('title', 'CampusDrop')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-icon.jpg') }}">

    <script>
        (function () {
            try {
                const t = localStorage.getItem('theme');
                if (t === 'light') {
                    document.documentElement.classList.remove('dark');
                } else {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Space+Grotesk:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 dark:bg-[#090D16] text-slate-900 dark:text-slate-100 font-sans antialiased flex flex-col items-center justify-center p-4 sm:p-6">

    <div class="max-w-lg w-full bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl p-8 sm:p-10 text-center space-y-6 relative overflow-hidden">

        <!-- Top Brand Logo -->
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
            <div class="w-10 h-10 rounded-full bg-black overflow-hidden ring-2 ring-amber-500/80 shadow-md shrink-0">
                <img src="{{ asset('images/logo-icon.jpg') }}" alt="CampusDrop Logo" class="w-full h-full object-cover scale-[1.06]">
            </div>
            <div class="text-left leading-none">
                <div class="font-display font-black text-lg tracking-tight text-slate-900 dark:text-white">
                    Campus<span class="text-amber-500">Drop</span>
                </div>
                <div class="text-[9px] font-bold uppercase tracking-widest text-slate-500 dark:text-slate-400 mt-0.5">
                    Customize Cloth Store
                </div>
            </div>
        </a>

        <!-- Error Code Badge -->
        <div class="space-y-2 pt-2">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                HTTP @yield('code') &bull; @yield('badge', 'Notice')
            </div>
            <div class="text-6xl sm:text-7xl font-display font-black tracking-tighter bg-gradient-to-r from-violet-600 via-amber-500 to-cyan-500 bg-clip-text text-transparent">
                @yield('code')
            </div>
            <h1 class="text-xl sm:text-2xl font-display font-extrabold text-slate-900 dark:text-white">
                @yield('heading')
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-md mx-auto">
                @yield('message')
            </p>
        </div>

        <!-- Primary Actions -->
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <button type="button" onclick="window.history.back()"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-xs border border-slate-200 dark:border-slate-700 transition cursor-pointer">
                &larr; Go Back
            </button>

            <a href="{{ url('/') }}"
               class="px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-md shadow-violet-600/25 transition">
                Return Home
            </a>

            <a href="{{ url('/products') }}"
               class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-sm transition">
                Explore Catalog
            </a>
        </div>

        @yield('extra')

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-center gap-4">
            <a href="{{ url('/bulk-quote') }}" class="hover:text-violet-600 dark:hover:text-violet-400 font-semibold">Bulk Quotes</a>
            <span>&bull;</span>
            <a href="{{ url('/pricing') }}" class="hover:text-violet-600 dark:hover:text-violet-400 font-semibold">AI Credits</a>
            <span>&bull;</span>
            <a href="{{ url('/support') }}" class="hover:text-violet-600 dark:hover:text-violet-400 font-semibold">Helpdesk</a>
        </div>
    </div>

</body>
</html>
