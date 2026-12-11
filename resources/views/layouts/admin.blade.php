<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Command Center — CampusDrop')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-icon.jpg') }}">

    <!-- Instant Dark/Light Theme Initialization (Zero-Flash) -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme');
                const prefersLight = window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches;
                const isLight = savedTheme === 'light' || (!savedTheme && prefersLight);
                if (isLight) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();

        window.toggleTheme = function(targetMode = null) {
            const html = document.documentElement;
            const currentlyDark = html.classList.contains('dark');
            const nextTheme = targetMode ? targetMode : (currentlyDark ? 'light' : 'dark');
            if (nextTheme === 'light') {
                html.classList.remove('dark');
                html.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                html.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            }
            const detail = { theme: nextTheme, isDark: nextTheme === 'dark' };
            window.dispatchEvent(new CustomEvent('theme-changed', { detail }));
            document.dispatchEvent(new CustomEvent('theme-changed', { detail }));
        };
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
@php
    $pendingOrdersCount = \App\Models\Order::whereIn('status', ['pending_confirmation', 'awaiting_payment', 'payment_confirmed', 'design_approval'])->count();
    $pendingQuotesCount = \App\Models\BulkQuote::where('status', 'pending')->count();
    $openSupportCount = \App\Models\SupportTicket::whereIn('status', ['open', 'in_progress'])->count() + \App\Models\Refund::where('status', 'pending')->count();
@endphp
<body class="admin-shell h-screen w-screen overflow-hidden bg-[#F8FAFC] dark:bg-[#090D16] text-slate-900 dark:text-slate-100 font-sans antialiased selection:bg-violet-600 selection:text-white" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen w-full overflow-hidden">

        <!-- Mobile Drawer Backdrop -->
        <div x-show="sidebarOpen"
             x-cloak
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden">
        </div>

        <!-- ======================================================== -->
        <!-- LEFT PANE: FIXED INDEPENDENT SIDEBAR                     -->
        <!-- ======================================================== -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-[264px] h-screen flex flex-col shrink-0 bg-white dark:bg-[#0D1320] border-r border-slate-200 dark:border-slate-800/80 transition-transform duration-200 ease-out lg:static">

            <!-- Brand Header (Locked Top) -->
            <div class="h-16 shrink-0 px-5 border-b border-slate-200 dark:border-slate-800/80 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center group">
                    <x-brand-logo size="md" badge="ADMIN" subtitle="Customize Cloth Store" />
                </a>

                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Independently Scrollable Sidebar Navigation -->
            <nav class="flex-1 overflow-y-auto admin-scrollbar px-3.5 py-5 space-y-6">

                <!-- Overview -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Overview</div>
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span>Command Center</span>
                    </a>
                </div>

                <!-- Orders & Fulfillment -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Fulfillment & Leads</div>
                    <a href="{{ route('admin.orders') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.orders*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.orders*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Orders & Dispatch</span>
                        </div>
                        @if($pendingOrdersCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.orders*') ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300' }}">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.quotes') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.quotes*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.quotes*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Bulk Quotes</span>
                        </div>
                        @if($pendingQuotesCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.quotes*') ? 'bg-white/20 text-white' : 'bg-cyan-100 text-cyan-800 dark:bg-cyan-500/20 dark:text-cyan-300' }}">
                                {{ $pendingQuotesCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Finance & Partners -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Finance & Vendors</div>

                    <a href="{{ route('admin.finance') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.finance*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.finance*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Profit & Finance</span>
                    </a>

                    <a href="{{ route('admin.suppliers') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.suppliers*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.suppliers*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Suppliers & Payouts</span>
                    </a>
                </div>

                <!-- Catalog & Merch -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Catalog</div>

                    <a href="{{ route('admin.products') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.products*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.products*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span>Products & Demos</span>
                    </a>

                    <a href="{{ route('admin.categories') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.categories*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.categories*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>Categories</span>
                    </a>

                    <a href="{{ route('admin.fabrics') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.fabrics*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.fabrics*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                        <span>Fabrics & Materials</span>
                    </a>
                </div>

                <!-- Commerce & Rules -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Commerce</div>

                    <a href="{{ route('admin.settings') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.settings*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.settings*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Shipping & Pricing</span>
                    </a>

                    <a href="{{ route('admin.coupons') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.coupons*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.coupons*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        <span>Discount Coupons</span>
                    </a>

                    @php
                        $hasGeminiKey = !empty(\App\Models\Setting::get('gemini_api_key')) || !empty(env('GEMINI_API_KEY'));
                    @endphp
                    <a href="{{ route('admin.api-settings') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.api-settings*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.api-settings*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            <span>API Settings</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase {{ request()->routeIs('admin.api-settings*') ? 'bg-white/20 text-white' : ($hasGeminiKey ? 'bg-emerald-500/15 text-emerald-500' : 'bg-amber-500/15 text-amber-500') }}">
                            {{ $hasGeminiKey ? 'Gemini' : 'Setup' }}
                        </span>
                    </a>
                </div>

                <!-- Workspace & Access -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Helpdesk & System</div>

                    <a href="{{ route('admin.support') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.support*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.support*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Support & Refunds</span>
                        </div>
                        @if($openSupportCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.support*') ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' }}">
                                {{ $openSupportCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.users') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('admin.users*') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/25' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.users*') ? 'text-white' : 'text-slate-400 dark:text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>User Management</span>
                    </a>

                    <a href="{{ route('editor.index') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-600 dark:text-slate-400 hover:text-cyan-700 dark:hover:text-cyan-300 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            <span>Launch 2D Studio</span>
                        </div>
                        <span class="text-[10px] opacity-60">↗</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-600 dark:text-slate-400 hover:text-violet-700 dark:hover:text-violet-300 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>View Storefront</span>
                        </div>
                        <span class="text-[10px] opacity-60">↗</span>
                    </a>
                </div>

            </nav>

            <!-- Admin Profile Footer (Locked Bottom) -->
            <div class="shrink-0 p-3.5 border-t border-slate-200 dark:border-slate-800/80 bg-slate-50/70 dark:bg-[#090D16]/60">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-600 to-cyan-500 flex items-center justify-center font-bold text-xs text-white shrink-0 shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-violet-600 dark:text-violet-400">
                                {{ str_replace('_', ' ', Auth::user()->role ?? 'Admin') }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Sign Out" class="p-2 rounded-lg text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ======================================================== -->
        <!-- RIGHT PANE: INDEPENDENT HEADER + SCROLLABLE WORKSPACE    -->
        <!-- ======================================================== -->
        <div class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden bg-[#F8FAFC] dark:bg-[#090D16]">

            <!-- Clean, Executive Top Navigation Bar (Locked Top) -->
            <header class="h-16 shrink-0 border-b border-slate-200 dark:border-slate-800/80 bg-white/90 dark:bg-[#0D1320]/90 backdrop-blur-md px-4 sm:px-6 lg:px-8 flex items-center justify-between z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 text-xs truncate">
                        <a href="{{ route('admin.dashboard') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 font-medium transition">Admin</a>
                        <svg class="w-3.5 h-3.5 text-slate-300 dark:text-slate-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-slate-900 dark:text-white font-bold truncate">@yield('page-title', 'Overview')</span>
                    </div>
                </div>

                <!-- Right Controls: Segmented Theme Switch + Alerts + Store Link -->
                <div class="flex items-center gap-2.5 shrink-0">

                    <!-- Sleek Segmented Light/Dark Switch -->
                    <div class="inline-flex items-center p-0.5 rounded-xl bg-slate-100 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/80 shadow-xs" role="group" aria-label="Theme Switcher">
                        <button type="button" onclick="window.toggleTheme('light')"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer bg-white text-slate-900 shadow-xs dark:bg-transparent dark:text-slate-400 dark:shadow-none dark:hover:text-slate-200">
                            <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="hidden sm:inline">Light</span>
                        </button>
                        <button type="button" onclick="window.toggleTheme('dark')"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition cursor-pointer text-slate-500 hover:text-slate-900 dark:bg-slate-700 dark:text-white dark:shadow-xs">
                            <svg class="w-3.5 h-3.5 text-indigo-500 dark:text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <span class="hidden sm:inline">Dark</span>
                        </button>
                    </div>

                    <!-- Pending Orders Bell Shortcut -->
                    <a href="{{ route('admin.orders', ['status' => 'pending']) }}"
                       title="Pending Orders Queue ({{ $pendingOrdersCount }})"
                       class="relative p-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/80 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700/80 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($pendingOrdersCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center shadow-sm">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Subtle Storefront Link -->
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/80 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700/80 transition">
                        <span>Storefront</span>
                        <span class="opacity-60">↗</span>
                    </a>
                </div>
            </header>

            <!-- Independently Scrollable Right Content Area -->
            <main id="admin-main-scroll" class="flex-1 overflow-y-auto admin-scrollbar p-4 sm:p-6 lg:p-8">
                <div class="max-w-[1440px] mx-auto space-y-6 pb-8">

                    @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-300 text-xs font-semibold flex items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[11px] shrink-0">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-emerald-600 dark:text-emerald-400 hover:opacity-75 font-bold px-1">&times;</button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs font-semibold flex items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-rose-500 text-white flex items-center justify-center text-[11px] shrink-0">!</span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-rose-600 dark:text-rose-400 hover:opacity-75 font-bold px-1">&times;</button>
                    </div>
                    @endif

                    @yield('content')

                </div>
            </main>

        </div>

    </div>

    <!-- Flash Toast Listener -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                if (typeof window.showToast === 'function') {
                    window.showToast('success', @json(session('success')));
                }
            @endif
            @if(session('error'))
                if (typeof window.showToast === 'function') {
                    window.showToast('error', @json(session('error')));
                }
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
