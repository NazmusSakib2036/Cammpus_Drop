<header class="sticky top-0 z-40 bg-white/80 dark:bg-slate-950/80 backdrop-blur-xl border-b border-slate-200/80 dark:border-slate-800/80 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-violet-600 to-cyan-400 p-0.5 shadow-lg shadow-violet-600/30 group-hover:shadow-violet-600/50 transition-all duration-300">
                        <div class="w-full h-full bg-white dark:bg-slate-950 rounded-[10px] flex items-center justify-center">
                            <span class="text-xl font-black bg-gradient-to-r from-violet-600 to-cyan-500 dark:from-violet-400 dark:to-cyan-300 bg-clip-text text-transparent">CD</span>
                        </div>
                    </div>
                    <div>
                        <div class="font-display font-black text-xl tracking-tight text-slate-900 dark:text-white flex items-center">
                            CAMPUS<span class="bg-gradient-to-r from-violet-600 to-cyan-500 dark:from-violet-400 dark:to-cyan-400 bg-clip-text text-transparent">DROP</span>
                        </div>
                        <div class="text-[9px] tracking-widest uppercase font-semibold text-violet-600 dark:text-violet-400/80 -mt-1">
                            AI &bull; 3D MERCH ENGINE
                        </div>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition {{ request()->routeIs('products.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    Explore Products
                </a>
                <a href="{{ route('editor.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition flex items-center gap-1.5 {{ request()->routeIs('editor.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10 font-bold' : '' }}">
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-600 dark:text-violet-300 border border-violet-500/30">2D</span>
                    Design Studio
                </a>
                <a href="{{ route('ai-studio.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition flex items-center gap-1.5 {{ request()->routeIs('ai-studio.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-violet-500"></span>
                    </span>
                    AI Studio
                </a>
                <a href="{{ route('customizer.studio') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition flex items-center gap-1.5 {{ request()->routeIs('customizer.*') ? 'text-cyan-600 dark:text-cyan-400 bg-cyan-500/10' : '' }}">
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-600 dark:text-cyan-300 border border-cyan-500/30">3D</span>
                    Customizer
                </a>
                <a href="{{ route('campaigns.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition {{ request()->routeIs('campaigns.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    Group Drops
                </a>
                <a href="{{ route('designs.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition {{ request()->routeIs('designs.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    Community
                </a>
                <a href="{{ route('clubs.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition {{ request()->routeIs('clubs.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    Clubs
                </a>
                <a href="{{ route('suppliers.index') }}" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 transition {{ request()->routeIs('suppliers.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-500/10' : '' }}">
                    Suppliers
                </a>
            </nav>

            <!-- Actions Right -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Theme Toggle -->
                <button type="button" onclick="window.toggleTheme()" title="Toggle Dark/Light Mode" class="p-2 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/80 transition border border-slate-200 dark:border-slate-800">
                    <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="w-4 h-4 block dark:hidden text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @auth
                    <!-- AI Credits Badge -->
                    <a href="{{ route('ai-studio.index') }}" title="Your AI Credits" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-violet-500/10 border border-violet-500/30 text-violet-700 dark:text-violet-300 text-xs font-semibold hover:bg-violet-500/20 transition">
                        <svg class="w-3.5 h-3.5 text-violet-600 dark:text-violet-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.001z"/>
                        </svg>
                        <span>{{ Auth::user()->aiCredit?->balance ?? 25 }} Credits</span>
                    </a>

                    <!-- User Account Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition border border-transparent hover:border-slate-200 dark:hover:border-slate-700">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-lg object-cover border border-violet-500/40">
                            <span class="hidden md:block text-xs font-semibold text-slate-800 dark:text-slate-200">{{ Str::limit(Auth::user()->name, 14) }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl py-2 z-50 text-xs text-slate-700 dark:text-slate-200">
                            <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                                <div class="font-bold text-slate-900 dark:text-white text-sm">{{ Auth::user()->name }}</div>
                                <div class="text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</div>
                                <div class="mt-1 inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-700 dark:text-violet-300 uppercase">
                                    {{ str_replace('_', ' ', Auth::user()->role) }}
                                </div>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-violet-600 dark:text-violet-300 hover:bg-violet-500/10 dark:hover:bg-violet-500/20 font-semibold transition">
                                    ⚙️ Admin Dashboard
                                </a>
                            @endif

                            @if(Auth::user()->isSupplier())
                                <a href="{{ route('supplier.portal') }}" class="block px-4 py-2 text-cyan-600 dark:text-cyan-300 hover:bg-cyan-500/10 dark:hover:bg-cyan-500/20 font-semibold transition">
                                    🏭 Supplier Portal
                                </a>
                            @endif

                            @if(Auth::user()->isClubRep())
                                <a href="{{ route('club.dashboard') }}" class="block px-4 py-2 text-indigo-600 dark:text-indigo-300 hover:bg-indigo-500/10 dark:hover:bg-indigo-500/20 font-semibold transition">
                                    🎓 Club Manager
                                </a>
                            @endif

                            <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                📊 My Overview
                            </a>
                            <a href="{{ route('dashboard.orders') }}" class="block px-4 py-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                📦 My Orders
                            </a>
                            <a href="{{ route('dashboard.customizations') }}" class="block px-4 py-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                👕 Saved 3D Customizations
                            </a>

                            <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition font-medium">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 shadow-md shadow-violet-600/30 transition">
                        Get Started
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button" @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition border border-slate-200 dark:border-slate-800">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div x-show="mobileOpen" x-transition class="lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-4 pt-3 pb-6 space-y-2 shadow-2xl">
        <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm">Explore Products</a>
        <a href="{{ route('ai-studio.index') }}" class="block px-3 py-2 rounded-lg text-violet-600 dark:text-violet-400 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-semibold">✨ AI Design Studio</a>
        <a href="{{ route('customizer.studio') }}" class="block px-3 py-2 rounded-lg text-cyan-600 dark:text-cyan-400 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-semibold">⚡ 3D Customizer</a>
        <a href="{{ route('campaigns.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm">Group Order Campaigns</a>
        <a href="{{ route('designs.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm">Community Designs</a>
        <a href="{{ route('clubs.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm">University Clubs</a>
        <a href="{{ route('suppliers.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm">Verified Suppliers</a>
    </div>
</header>

