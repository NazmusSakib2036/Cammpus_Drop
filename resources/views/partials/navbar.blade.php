<header class="sticky top-0 z-40 bg-white/85 dark:bg-slate-950/85 backdrop-blur-2xl border-b border-slate-200/80 dark:border-white/10 shadow-[0_4px_30px_rgba(0,0,0,0.03)] dark:shadow-[0_4px_40px_rgba(0,0,0,0.7)] transition-colors duration-300" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-18">
            
            <!-- Brand Logo & Quick Tag -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('home') }}" class="group relative flex items-center gap-2.5">
                    <x-brand-logo size="md" subtitle="Customize Cloth Store" />
                </a>
            </div>

            <!-- Desktop Navigation Links (Organized Clean Grouping — Zero Crowding) -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2 text-sm font-semibold">
                
                <!-- 1. Explore Products Catalog -->
                <a href="{{ route('products.index') }}" 
                   class="px-3.5 py-2 rounded-2xl transition flex items-center gap-1.5 {{ request()->routeIs('products.*') ? 'bg-violet-500/10 text-violet-600 dark:text-violet-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                    <svg class="w-4 h-4 text-violet-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Products</span>
                </a>

                <!-- 2. Creation Studios Mega Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button type="button" 
                            @click="open = !open" 
                            @click.outside="open = false" 
                            class="px-3.5 py-2 rounded-2xl transition flex items-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 {{ request()->routeIs('editor.*') || request()->routeIs('customizer.*') || request()->routeIs('ai-studio.*') ? 'bg-violet-500/10 text-violet-600 dark:text-violet-400 font-bold' : '' }}">
                        <span class="w-2 h-2 rounded-full bg-violet-500 animate-pulse"></span>
                        <span>Design Studios</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200 transform" 
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2" 
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150 transform" 
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2" 
                         class="absolute left-0 mt-2 w-80 rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-2.5 z-50 divide-y divide-slate-100 dark:divide-slate-800/80">
                        
                        <div class="space-y-1 pb-2">
                            <!-- 2D Design Studio -->
                            <a href="{{ route('editor.index') }}" class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-violet-50 dark:hover:bg-violet-500/15 transition group">
                                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center font-black text-xs shadow-md shrink-0">
                                    2D
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white text-xs group-hover:text-violet-600 dark:group-hover:text-violet-300 flex items-center justify-between">
                                        <span>2D Design Studio Pro</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-violet-500/15 text-violet-700 dark:text-violet-300 font-black">FABRIC.JS</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Vector layouts, custom typography & print zones</p>
                                </div>
                            </a>

                            <!-- 3D Customizer -->
                            <a href="{{ route('customizer.studio') }}" class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-cyan-50 dark:hover:bg-cyan-500/15 transition group">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-teal-400 text-slate-950 flex items-center justify-center font-black text-xs shadow-md shrink-0">
                                    3D
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white text-xs group-hover:text-cyan-600 dark:group-hover:text-cyan-300 flex items-center justify-between">
                                        <span>3D Digital Customizer</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-700 dark:text-cyan-300 font-black">THREE.JS</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Real-time 360° orbit rotation & fabric preview</p>
                                </div>
                            </a>

                            <!-- AI Design Studio -->
                            <a href="{{ route('ai-studio.index') }}" class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-purple-50 dark:hover:bg-purple-500/15 transition group">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-violet-600 via-purple-600 to-pink-500 text-white flex items-center justify-center text-sm shadow-md shrink-0">
                                    ✨
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-slate-900 dark:text-white text-xs group-hover:text-purple-600 dark:group-hover:text-purple-300 flex items-center justify-between">
                                        <span>⚡ AI Design Intelligence</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-purple-500/15 text-purple-700 dark:text-purple-300 font-black">NEURAL</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Prompt-to-merch crests, logos & vector art</p>
                                </div>
                            </a>
                        </div>

                        <!-- Instant Bulk Quote Callout -->
                        <div class="pt-2">
                            <a href="{{ route('bulk-quote') }}" class="flex items-center justify-between p-2 rounded-xl bg-slate-50 dark:bg-slate-950/60 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 text-xs font-bold text-emerald-700 dark:text-emerald-400 transition">
                                <span class="flex items-center gap-2">
                                    <span>📋</span>
                                    <span>Instant Bulk Merch Quote</span>
                                </span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Campus Community & Drops Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button type="button" 
                            @click="open = !open" 
                            @click.outside="open = false" 
                            class="px-3.5 py-2 rounded-2xl transition flex items-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60 {{ request()->routeIs('campaigns.*') || request()->routeIs('designs.*') || request()->routeIs('clubs.*') || request()->routeIs('suppliers.*') ? 'bg-violet-500/10 text-violet-600 dark:text-violet-400 font-bold' : '' }}">
                        <span>Campus Hub</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200 transform" 
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2" 
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150 transform" 
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2" 
                         class="absolute left-0 mt-2 w-72 rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-2 z-50 space-y-1">
                        
                        <a href="{{ route('campaigns.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-800 dark:text-slate-200 transition">
                            <span class="text-base">🚀</span>
                            <div>
                                <div>Group Pre-Order Drops</div>
                                <div class="text-[10px] text-slate-400 font-normal">Active batch orders with volume discounts</div>
                            </div>
                        </a>

                        <a href="{{ route('designs.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-800 dark:text-slate-200 transition">
                            <span class="text-base">🌐</span>
                            <div>
                                <div>Community Showcase</div>
                                <div class="text-[10px] text-slate-400 font-normal">Trending student streetwear & creators</div>
                            </div>
                        </a>

                        <a href="{{ route('clubs.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-800 dark:text-slate-200 transition">
                            <span class="text-base">🎓</span>
                            <div>
                                <div>University Clubs & Societies</div>
                                <div class="text-[10px] text-slate-400 font-normal">CSE, Robotics, Debating, Sports portals</div>
                            </div>
                        </a>

                        <a href="{{ route('suppliers.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-800 dark:text-slate-200 transition">
                            <span class="text-base">🏭</span>
                            <div>
                                <div>Verified Factory Network</div>
                                <div class="text-[10px] text-slate-400 font-normal">Audited textile hubs in Dhaka & Gazipur</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 4. Pricing & Bulk Merch -->
                <a href="{{ route('pricing') }}" 
                   class="px-3.5 py-2 rounded-2xl transition flex items-center gap-1.5 {{ request()->routeIs('pricing') ? 'bg-violet-500/10 text-violet-600 dark:text-violet-400 font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
                    <span>Pricing</span>
                </a>
            </nav>

            <!-- Actions Right (Clean, Non-Wrapping, Responsive) -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                
                <!-- Modern Animated Theme Toggle Capsule -->
                <button type="button" 
                        x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                        @click="window.toggleTheme(); isDark = document.documentElement.classList.contains('dark')"
                        @theme-changed.window="isDark = $event.detail.isDark"
                        title="Toggle Dark / Light Mode" 
                        class="p-2 sm:p-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 text-slate-700 dark:text-slate-300 transition-all hover:scale-105 active:scale-95 shadow-sm group shrink-0">
                    <!-- Sun Icon (Shown in Dark Mode) -->
                    <svg x-show="isDark" class="w-4 h-4 text-amber-400 group-hover:rotate-45 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Moon Icon (Shown in Light Mode) -->
                    <svg x-show="!isDark" class="w-4 h-4 text-violet-600 group-hover:-rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @auth
                    <!-- AI Credits Jewel Badge (Links to Pricing Top-Up) -->
                    <a href="{{ route('pricing') }}" 
                       title="View AI Credits & Top-Up" 
                       class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gradient-to-r from-violet-500/10 via-purple-500/10 to-indigo-500/10 border border-violet-500/30 text-violet-700 dark:text-violet-300 text-xs font-bold hover:scale-105 transition-all shadow-sm shrink-0">
                        <svg class="w-3.5 h-3.5 text-violet-600 dark:text-violet-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.001z"/>
                        </svg>
                        <span class="whitespace-nowrap">{{ Auth::user()->aiCredit?->balance ?? 25 }} Credits</span>
                    </a>

                    <!-- Saved Designs Quick Vault Link -->
                    <a href="{{ route('dashboard.customizations') }}" 
                       title="My Saved Customizations" 
                       class="hidden md:flex p-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 text-slate-700 dark:text-slate-300 transition-all hover:scale-105 shadow-sm shrink-0">
                        <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                        </svg>
                    </a>

                    <!-- User Account Pill & Dropdown (Clamped Text — Zero Wrapping) -->
                    @php
                        $navCleanName = trim(preg_replace('/\s*\([^)]*\)/', '', Auth::user()->name));
                        $userRoleLabel = str_replace('_', ' ', Auth::user()->role);
                    @endphp
                    <div class="relative shrink-0" x-data="{ userMenuOpen: false }">
                        <button type="button" 
                                @click="userMenuOpen = !userMenuOpen" 
                                @click.outside="userMenuOpen = false" 
                                class="flex items-center gap-2 p-1.5 rounded-2xl bg-slate-100/80 hover:bg-slate-200/90 dark:bg-slate-900/90 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 transition-all hover:scale-105 shadow-sm max-w-[210px] shrink-0">
                            <!-- Avatar with Online Ring -->
                            <div class="relative shrink-0">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ $navCleanName }}" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl object-cover ring-2 ring-violet-500/40">
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-950"></span>
                            </div>

                            <!-- Name (Clamped) -->
                            <span class="hidden md:inline-block max-w-[95px] xl:max-w-[125px] truncate text-xs font-bold text-slate-900 dark:text-white whitespace-nowrap text-left" title="{{ $navCleanName }}">
                                {{ $navCleanName }}
                            </span>

                            <!-- Role Badge (Compact) -->
                            <span class="hidden 2xl:inline-block px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-violet-500/15 text-violet-700 dark:text-violet-300 shrink-0">
                                {{ Str::limit($userRoleLabel, 8) }}
                            </span>

                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform shrink-0" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- User Profile Dropdown Menu -->
                        <div x-show="userMenuOpen" 
                             x-transition:enter="transition ease-out duration-200 transform" 
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2" 
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave="transition ease-in duration-150 transform" 
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2" 
                             class="absolute right-0 mt-2 w-64 rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-2 z-50 text-xs text-slate-700 dark:text-slate-200 space-y-1">
                            
                            <!-- Header Info -->
                            <div class="px-3 py-2.5 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-100 dark:border-slate-800/80">
                                <div class="font-black text-slate-900 dark:text-white text-xs truncate">{{ $navCleanName }}</div>
                                <div class="text-slate-500 dark:text-slate-400 truncate text-[11px]">{{ Auth::user()->email }}</div>
                                <div class="mt-1.5 flex items-center gap-1.5">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black bg-violet-500/20 text-violet-700 dark:text-violet-300 uppercase">
                                        {{ $userRoleLabel }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">• {{ Auth::user()->aiCredit?->balance ?? 25 }} Credits</span>
                                </div>
                            </div>

                            <!-- Role-Specific Portals -->
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-violet-600 dark:text-violet-300 hover:bg-violet-50 dark:hover:bg-violet-500/20 font-bold transition">
                                    <span>⚙️</span>
                                    <span>Admin Command Center</span>
                                </a>
                            @endif

                            @if(Auth::user()->isSupplier())
                                <a href="{{ route('supplier.portal') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-cyan-600 dark:text-cyan-300 hover:bg-cyan-50 dark:hover:bg-cyan-500/20 font-bold transition">
                                    <span>🏭</span>
                                    <span>Supplier Production Portal</span>
                                </a>
                            @endif

                            @if(Auth::user()->isClubRep())
                                <a href="{{ route('club.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-indigo-600 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/20 font-bold transition">
                                    <span>🎓</span>
                                    <span>University Club Manager</span>
                                </a>
                            @endif

                            <!-- Customer Standard Links -->
                            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium">
                                <span>📊</span>
                                <span>My Account Overview</span>
                            </a>
                            <a href="{{ route('dashboard.orders') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium">
                                <span>📦</span>
                                <span>My Orders & Dispatch</span>
                            </a>
                            <a href="{{ route('dashboard.customizations') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium">
                                <span>🎨</span>
                                <span>Saved 2D & 3D Designs</span>
                            </a>
                            <a href="{{ route('pricing') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-slate-800 transition font-bold">
                                <span>⚡</span>
                                <span>Top-Up AI Credits</span>
                            </a>
                            <a href="{{ route('support.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition font-medium">
                                <span>🎧</span>
                                <span>Support & Refunds</span>
                            </a>

                            <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition font-bold">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 transition shrink-0">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-xs font-black text-white bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 hover:from-violet-500 hover:to-cyan-400 shadow-md shadow-violet-600/30 transition hover:scale-105 active:scale-95 shrink-0">
                        Get Started
                    </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button type="button" 
                        @click="mobileOpen = !mobileOpen" 
                        class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition border border-slate-200 dark:border-slate-800 shrink-0" 
                        title="Toggle Navigation Menu">
                    <svg class="w-5 h-5 transition-transform" :class="mobileOpen ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation (Organized Luxury Sheet) -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 -translate-y-4" 
         x-transition:enter-end="opacity-100 translate-y-0" 
         x-transition:leave="transition ease-in duration-150" 
         x-transition:leave-start="opacity-100 translate-y-0" 
         x-transition:leave-end="opacity-0 -translate-y-4" 
         class="lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl px-4 pt-3 pb-8 space-y-4 shadow-2xl max-h-[85vh] overflow-y-auto">
        
        <!-- Studios Quick Action Grid -->
        <div class="grid grid-cols-3 gap-2 pt-1">
            <a href="{{ route('editor.index') }}" class="p-3 rounded-2xl bg-violet-500/10 dark:bg-violet-500/20 border border-violet-500/30 text-center space-y-1 block">
                <div class="text-lg">🎨</div>
                <div class="text-[11px] font-bold text-violet-700 dark:text-violet-300">2D Studio</div>
            </a>
            <a href="{{ route('customizer.studio') }}" class="p-3 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 border border-cyan-500/30 text-center space-y-1 block">
                <div class="text-lg">⚡</div>
                <div class="text-[11px] font-bold text-cyan-700 dark:text-cyan-300">3D View</div>
            </a>
            <a href="{{ route('ai-studio.index') }}" class="p-3 rounded-2xl bg-purple-500/10 dark:bg-purple-500/20 border border-purple-500/30 text-center space-y-1 block">
                <div class="text-lg">✨</div>
                <div class="text-[11px] font-bold text-purple-700 dark:text-purple-300">AI Studio</div>
            </a>
        </div>

        <div class="space-y-1 text-sm font-semibold divide-y divide-slate-100 dark:divide-slate-900">
            <div class="space-y-1 pb-2">
                <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-xl text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🛍️ Explore All Products
                </a>
                <a href="{{ route('campaigns.index') }}" class="block px-3 py-2 rounded-xl text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🚀 Group Order Campaigns
                </a>
                <a href="{{ route('designs.index') }}" class="block px-3 py-2 rounded-xl text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🌐 Community Streetwear
                </a>
                <a href="{{ route('clubs.index') }}" class="block px-3 py-2 rounded-xl text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🎓 University Clubs & Societies
                </a>
                <a href="{{ route('suppliers.index') }}" class="block px-3 py-2 rounded-xl text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🏭 Verified Factories
                </a>
            </div>

            <div class="space-y-1 pt-2">
                <a href="{{ route('bulk-quote') }}" class="block px-3 py-2 rounded-xl text-emerald-600 dark:text-emerald-400 font-bold hover:bg-emerald-50 dark:hover:bg-slate-800">
                    📋 Instant Bulk Merch Quote
                </a>
                <a href="{{ route('pricing') }}" class="block px-3 py-2 rounded-xl text-amber-600 dark:text-amber-400 font-bold hover:bg-amber-50 dark:hover:bg-slate-800">
                    ⚡ AI Credits & Tier Pricing
                </a>
                <a href="{{ route('dashboard.customizations') }}" class="block px-3 py-2 rounded-xl text-violet-600 dark:text-violet-400 font-bold hover:bg-violet-50 dark:hover:bg-slate-800">
                    📂 My Saved Customizations
                </a>
                <a href="{{ route('support.index') }}" class="block px-3 py-2 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                    🎧 Helpdesk & Order Support
                </a>
            </div>
        </div>

        @guest
            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                <a href="{{ route('login') }}" class="py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-center font-bold text-xs text-slate-800 dark:text-white">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="py-2.5 rounded-xl bg-violet-600 text-white text-center font-black text-xs shadow-md">
                    Get Started
                </a>
            </div>
        @endguest
    </div>
</header>
