<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Command Center — CampusDrop')</title>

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
            const nextTheme = isDark ? 'light' : 'dark';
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
                detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
            }));
            document.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
            }));
        };
    </script>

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
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen selection:bg-violet-600 selection:text-white" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">

        <!-- Mobile Backdrop Overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-sm md:hidden"
             style="display: none;">
        </div>

        <!-- ======================================================== -->
        <!-- PROFESSIONAL LEFT SIDEBAR -->
        <!-- ======================================================== -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 lg:w-72 bg-white dark:bg-slate-900/95 border-r border-slate-200 dark:border-slate-800 flex flex-col transition-transform duration-300 ease-in-out md:static md:translate-x-0 shrink-0 backdrop-blur-xl">
            
            <!-- Brand & Status Header -->
            <div class="h-16 border-b border-slate-200 dark:border-slate-800/80 px-5 flex items-center justify-between shrink-0 bg-slate-50/80 dark:bg-slate-950/40">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-violet-600 via-indigo-600 to-cyan-500 p-0.5 shadow-md shadow-violet-500/20 group-hover:scale-105 transition">
                        <div class="w-full h-full bg-slate-950 rounded-[10px] flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-black font-display text-base tracking-tight text-slate-900 dark:text-white">CampusDrop</span>
                            <span class="text-[9px] font-black uppercase px-1.5 py-0.2 rounded bg-violet-500/20 text-violet-600 dark:text-violet-400 border border-violet-500/30">ADMIN</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>LIVE ENGINE • v2.6</span>
                        </div>
                    </div>
                </a>

                <!-- Mobile Close Button -->
                <button type="button" @click="sidebarOpen = false" class="md:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Sidebar Navigation Links -->
            <div class="flex-1 overflow-y-auto px-3.5 py-4 space-y-6 custom-scrollbar">
                
                <!-- Group 1: Core Overview -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Overview</div>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Command Center</span>
                    </a>
                </div>

                <!-- Group 2: Orders & Fulfillment (Prominent) -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Orders & Fulfillment</div>
                    
                    <a href="{{ route('admin.orders') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.orders*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.orders*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span>Orders & Dispatch</span>
                        </div>
                        @php
                            $pendingOrdersCount = \App\Models\Order::whereIn('status', ['pending_confirmation', 'awaiting_payment', 'payment_confirmed'])->count();
                        @endphp
                        @if($pendingOrdersCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-600 dark:text-amber-300 border border-amber-500/30">
                                {{ $pendingOrdersCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Group 3: Product & Catalog Management -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Catalog & Products</div>
                    
                    <a href="{{ route('admin.products') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.products*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.products*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Products & Demos</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.categories') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.categories*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.categories*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>Categories</span>
                    </a>

                    <a href="{{ route('admin.fabrics') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.fabrics*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.fabrics*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                        <span>Fabrics & Materials</span>
                    </a>
                </div>

                <!-- Group 4: Commerce & Pricing Settings -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Commerce & Rules</div>
                    
                    <a href="{{ route('admin.settings') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.settings*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.settings*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Shipping & Base Pricing</span>
                    </a>

                    <a href="{{ route('admin.coupons') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.coupons*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.coupons*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        <span>Discount Coupons</span>
                    </a>
                </div>

                <!-- Group 5: Users & Access -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Access Control</div>
                    
                    <a href="{{ route('admin.users') }}" 
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.users*') ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.users*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>User Management</span>
                    </a>
                </div>

                <!-- Group 6: Quick Tools -->
                <div class="space-y-1 pt-2 border-t border-slate-200 dark:border-slate-800/80">
                    <div class="px-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Quick Tools</div>
                    
                    <a href="{{ route('editor.index') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-300 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-cyan-500 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z"/>
                            </svg>
                            <span>Open 2D Studio</span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-mono">↗</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-600 hover:text-violet-600 dark:text-slate-400 dark:hover:text-violet-300 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-violet-500 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Storefront Site</span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-mono">↗</span>
                    </a>
                </div>

            </div>

            <!-- User Profile & Logout Footer -->
            <div class="p-3.5 border-t border-slate-200 dark:border-slate-800/80 bg-slate-50/80 dark:bg-slate-950/60 shrink-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-600 to-cyan-500 flex items-center justify-center font-black text-xs text-white shrink-0 shadow">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                            <div class="text-[10px] text-violet-600 dark:text-violet-400 font-mono font-bold">SUPER ADMIN</div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Sign Out" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-500/10 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

        </aside>

        <!-- ======================================================== -->
        <!-- MAIN CONTENT AREA WITH TOP NAV BAR -->
        <!-- ======================================================== -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen bg-slate-50 dark:bg-slate-950">
            
            <!-- Admin Top Bar -->
            <header class="h-16 border-b border-slate-200 dark:border-slate-800/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between shrink-0 bg-white/90 dark:bg-slate-900/60 backdrop-blur-md sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button type="button" @click="sidebarOpen = true" class="md:hidden p-2 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-500 dark:text-slate-400">Admin Control</span>
                        <span class="text-slate-300 dark:text-slate-600">/</span>
                        <span class="text-slate-900 dark:text-white font-bold">@yield('page-title', 'Overview')</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Instant Dark / Light Mode Toggle Button -->
                    <button type="button" 
                            onclick="window.toggleTheme()" 
                            class="p-2 rounded-xl text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition flex items-center justify-center cursor-pointer shadow-sm"
                            title="Toggle Light / Dark Mode">
                        <!-- Sun Icon (Shown in Dark Mode) -->
                        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon Icon (Shown in Light Mode) -->
                        <svg class="w-4 h-4 block dark:hidden text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <a href="{{ route('admin.orders') }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-violet-600/10 hover:bg-violet-600 text-violet-600 hover:text-white dark:bg-violet-500/20 dark:text-violet-300 dark:hover:text-white font-bold text-xs border border-violet-500/30 transition">
                        <span>📦 Orders</span>
                        @if($pendingOrdersCount > 0)
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.products.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-md shadow-violet-600/20 transition">
                        <span>+ New Product</span>
                    </a>
                    <a href="{{ route('admin.fabrics') }}" class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition">
                        <span>🧵 Fabrics</span>
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800/80 dark:hover:bg-slate-700 dark:text-slate-300 font-semibold text-xs border border-slate-200 dark:border-slate-800 transition">
                        <span>Live Site &rarr;</span>
                    </a>
                </div>
            </header>

            <!-- Main Scrollable Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-semibold flex items-center justify-between shadow-sm">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400 text-xs font-semibold flex items-center justify-between shadow-sm">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>

    </div>

    <!-- Flash Messages Listener -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                if (typeof window.showToast === 'function') {
                    window.showToast('success', "{{ session('success') }}");
                }
            @endif
            @if(session('error'))
                if (typeof window.showToast === 'function') {
                    window.showToast('error', "{{ session('error') }}");
                }
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
