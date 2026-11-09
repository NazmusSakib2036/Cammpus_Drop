@extends('layouts.app')

@section('title', 'CampusDrop — AI-Powered 3D Campus Merchandise & Custom Bulk-Order Marketplace')

@section('content')
<div class="relative overflow-hidden">

    <!-- ========================================== -->
    <!-- SECTION 1: ANIMATED 3D HERO SECTION       -->
    <!-- ========================================== -->
    <section class="relative min-h-[92vh] flex items-center bg-slate-50 dark:bg-slate-950 bg-grid-pattern overflow-hidden pt-8 pb-16">
        <!-- Ambient Radial Glows -->
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-violet-600/15 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-[600px] h-[600px] bg-cyan-600/15 rounded-full blur-[140px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Hero Left: Typography & CTAs -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-violet-500/10 border border-violet-500/30 text-xs font-semibold text-violet-400 dark:text-violet-300">
                        <span class="w-2 h-2 rounded-full bg-violet-400 animate-pulse"></span>
                        Next-Gen University Merchandise Architecture
                    </div>

                    <h1 id="hero-headline" class="text-4xl sm:text-6xl xl:text-7xl font-black font-display tracking-tight text-slate-900 dark:text-white leading-[1.08]">
                        Your Campus.<br>
                        Your Identity.<br>
                        <span class="bg-gradient-to-r from-violet-600 via-purple-500 to-cyan-500 dark:from-violet-400 dark:via-purple-300 dark:to-cyan-400 bg-clip-text text-transparent">
                            Your Merchandise.
                        </span>
                    </h1>

                    <p id="hero-subtext" class="text-base sm:text-lg text-slate-600 dark:text-slate-400 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Design it with AI. Customize it in 3D. Order it together. The premium all-in-one platform for campus clubs, esports teams, and university departments.
                    </p>

                    <!-- Interactive Swatches for the Live 3D Hero Garment -->
                    <div class="pt-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider block mb-2">
                            Interactive 3D Preview Tone:
                        </span>
                        <div class="flex items-center justify-center lg:justify-start gap-2.5">
                            <button type="button" onclick="window.setHeroGarmentColor('#0F172A')" class="w-7 h-7 rounded-full bg-[#0F172A] border-2 border-slate-600 hover:border-violet-400 shadow-md transition" title="Obsidian Black"></button>
                            <button type="button" onclick="window.setHeroGarmentColor('#7C3AED')" class="w-7 h-7 rounded-full bg-[#7C3AED] border-2 border-slate-600 hover:border-white shadow-md transition" title="Electric Violet"></button>
                            <button type="button" onclick="window.setHeroGarmentColor('#F8FAFC')" class="w-7 h-7 rounded-full bg-[#F8FAFC] border-2 border-slate-400 hover:border-cyan-400 shadow-md transition" title="Arctic White"></button>
                            <button type="button" onclick="window.setHeroGarmentColor('#064E3B')" class="w-7 h-7 rounded-full bg-[#064E3B] border-2 border-slate-600 hover:border-emerald-400 shadow-md transition" title="Forest Green"></button>
                            <button type="button" onclick="window.setHeroGarmentColor('#1E1B4B')" class="w-7 h-7 rounded-full bg-[#1E1B4B] border-2 border-slate-600 hover:border-indigo-400 shadow-md transition" title="Midnight Navy"></button>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div id="hero-cta-group" class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ route('customizer.studio') }}" class="px-7 py-3.5 rounded-2xl text-sm font-bold text-white bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 shadow-xl shadow-violet-600/30 flex items-center gap-2 transition duration-200 group">
                            <span>Launch 3D Customizer</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                        <a href="{{ route('ai-studio.index') }}" class="px-7 py-3.5 rounded-2xl text-sm font-bold text-slate-700 dark:text-slate-200 bg-slate-100 hover:bg-slate-200 dark:bg-slate-900/90 dark:hover:bg-slate-800 border border-slate-300 dark:border-slate-700/80 hover:border-violet-500/50 flex items-center gap-2 transition duration-200">
                            <span>AI Design Studio</span>
                            <span class="text-violet-500 dark:text-violet-400">✨</span>
                        </a>
                        <a href="{{ route('products.index') }}" class="px-5 py-3.5 rounded-2xl text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition">
                            Explore Catalog &rarr;
                        </a>
                    </div>

                    <!-- Platform Metrics Bar -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200 dark:border-slate-800/80 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <div class="text-2xl font-black font-display text-slate-900 dark:text-white">15+</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Universities Active</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black font-display text-cyan-600 dark:text-cyan-400">14.8k+</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Merch Delivered</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black font-display text-violet-600 dark:text-violet-400">99.4%</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Fabric Satisfaction</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Right: Interactive 3D Canvas Box -->
                <div class="lg:col-span-5 relative">
                    <div class="relative w-full aspect-square max-w-[520px] mx-auto rounded-3xl p-1 bg-gradient-to-b from-violet-500/20 via-slate-200/50 dark:via-slate-800/40 to-cyan-500/20 shadow-2xl">
                        <!-- Canvas Container -->
                        <div id="hero-3d-canvas" class="w-full h-full rounded-[22px] bg-slate-100 dark:bg-slate-950/90 cursor-grab active:cursor-grabbing relative overflow-hidden flex items-center justify-center">
                            <!-- Loading Indicator before 3D loads -->
                            <div class="text-center text-xs text-slate-400 dark:text-slate-500 space-y-2 pointer-events-none">
                                <div class="w-8 h-8 mx-auto border-2 border-violet-500 border-t-transparent rounded-full animate-spin"></div>
                                <div>Initializing 3D Garment...</div>
                            </div>
                        </div>

                        <!-- 3D Interaction Hint Pill -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 px-3 py-1.5 rounded-full bg-white/90 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-700/80 text-[11px] text-slate-700 dark:text-slate-300 backdrop-blur-md flex items-center gap-2 pointer-events-none shadow-lg">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                            <span>Click & Drag to Rotate 360°</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 2: FEATURED MERCHANDISE COLLECTIONS-->
    <!-- ========================================== -->
    <section class="py-20 bg-slate-100/70 dark:bg-slate-900/60 border-y border-slate-200 dark:border-slate-800/80 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-500 dark:text-violet-400">Crafted For Campus Life</span>
                    <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                        Featured Merchandise Collections
                    </h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-500 dark:hover:text-violet-300 mt-4 md:mt-0 flex items-center gap-1 group">
                    <span>View All Apparel & Accessories</span>
                    <span class="group-hover:translate-x-1 transition">&rarr;</span>
                </a>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="group relative rounded-2xl overflow-hidden glass-card p-4 flex flex-col justify-between aspect-[4/5] hover:border-violet-500/50 transition border border-slate-200 dark:border-slate-800">
                    <img src="{{ $cat->image }}" alt="{{ $cat->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-40">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>
                    
                    <div class="relative z-10 flex justify-end">
                        <span class="p-2 rounded-xl bg-slate-900/80 border border-slate-700/60 text-violet-400 text-xs">
                            3D Ready
                        </span>
                    </div>

                    <div class="relative z-10 space-y-1">
                        <h3 class="font-bold text-white text-base group-hover:text-cyan-300 transition">{{ $cat->name }}</h3>
                        <p class="text-xs text-slate-300 dark:text-slate-400 line-clamp-2 leading-relaxed">{{ $cat->description }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 3: AI DESIGN STUDIO PREVIEW       -->
    <!-- ========================================== -->
    <section class="py-24 relative overflow-hidden bg-slate-50 dark:bg-slate-950">
        <div class="absolute w-[500px] h-[500px] bg-violet-600/10 rounded-full blur-[140px] pointer-events-none top-1/2 left-0"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-5 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-500/10 border border-violet-500/30 text-xs font-semibold text-violet-600 dark:text-violet-300">
                        ⚡ AI Design Intelligence
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white leading-tight">
                        Turn Simple Prompts Into High-Impact Campus Merch.
                    </h2>

                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                        No design degree required. CampusDrop's neural apparel engine generates print-ready vector concepts, balances contrast for silk-screen & DTF prints, and lets you apply them directly to 3D garments with one click.
                    </p>

                    <div class="space-y-3 text-xs text-slate-700 dark:text-slate-300">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Generates 4 tailored variations per prompt</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Automatic background removal and silhouette isolation</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Seamless 1-click bridge to the 3D Customizer</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('ai-studio.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-sm shadow-lg shadow-violet-600/30 transition">
                            <span>Open AI Design Studio</span>
                            <span class="text-xs">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Interactive Preview Box -->
                <div class="lg:col-span-7">
                    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl relative">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800 text-xs">
                            <span class="font-bold text-slate-800 dark:text-slate-300">Interactive Prompt Experimenter</span>
                            <span class="text-violet-600 dark:text-violet-400 font-mono">MODEL: CAMPUS-AI-V3</span>
                        </div>

                        <!-- Prompt Input Simulation -->
                        <div class="mt-4 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Enter your merchandise idea:</label>
                                <div class="relative">
                                    <input type="text" readonly value="Futuristic cybernetic mascot for BUET Robotics Club with neon circuit vectors" class="w-full px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-sm cursor-default">
                                    <a href="{{ route('ai-studio.index') }}" class="absolute right-2 top-2 px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold">
                                        Generate
                                    </a>
                                </div>
                            </div>

                            <!-- Generated Concept Thumbnails -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                                <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 aspect-square group relative">
                                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=400&auto=format&fit=crop&q=80" alt="Concept 1" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2 text-center">
                                        <a href="{{ route('customizer.studio') }}?imported_artwork=https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&auto=format&fit=crop&q=80&imported_title=Cybernetic+Concept" class="px-2 py-1 rounded bg-violet-600 text-white text-[11px] font-bold">
                                            Apply in 3D
                                        </a>
                                    </div>
                                </div>
                                <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 aspect-square group relative">
                                    <img src="https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=400&auto=format&fit=crop&q=80" alt="Concept 2" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2 text-center">
                                        <a href="{{ route('customizer.studio') }}" class="px-2 py-1 rounded bg-violet-600 text-white text-[11px] font-bold">
                                            Apply in 3D
                                        </a>
                                    </div>
                                </div>
                                <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 aspect-square group relative">
                                    <img src="https://images.unsplash.com/photo-1550684848-fac1c5b4e853?w=400&auto=format&fit=crop&q=80" alt="Concept 3" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2 text-center">
                                        <a href="{{ route('customizer.studio') }}" class="px-2 py-1 rounded bg-violet-600 text-white text-[11px] font-bold">
                                            Apply in 3D
                                        </a>
                                    </div>
                                </div>
                                <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 aspect-square group relative">
                                    <img src="https://images.unsplash.com/photo-1509967419530-da38b4704bc6?w=400&auto=format&fit=crop&q=80" alt="Concept 4" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2 text-center">
                                        <a href="{{ route('customizer.studio') }}" class="px-2 py-1 rounded bg-violet-600 text-white text-[11px] font-bold">
                                            Apply in 3D
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 4: LIVE GROUP ORDERING CAMPAIGNS  -->
    <!-- ========================================== -->
    <section class="py-24 bg-slate-100/60 dark:bg-slate-900/50 border-y border-slate-200 dark:border-slate-800/80 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Strength in Numbers</span>
                    <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                        Live Group Drops & Volume Tiers
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mt-1 max-w-xl">
                        Join an active campus campaign. As more students and alumni join, the unit price automatically drops for everyone!
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex gap-3">
                    <a href="{{ route('campaigns.create') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-violet-600 dark:text-violet-300 bg-violet-500/10 border border-violet-500/30 hover:bg-violet-500/20 transition">
                        + Launch New Campaign
                    </a>
                    <a href="{{ route('campaigns.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-800 dark:text-white bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 transition">
                        View All Drops &rarr;
                    </a>
                </div>
            </div>

            <!-- Campaign Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($liveCampaigns as $camp)
                <div class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between border border-slate-200 dark:border-slate-800/80">
                    <div>
                        <!-- Cover Image with Badge -->
                        <div class="relative aspect-[16/9] overflow-hidden bg-slate-100 dark:bg-slate-950">
                            <img src="{{ $camp->cover_image }}" alt="{{ $camp->title }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-violet-600/90 text-white backdrop-blur-md">
                                {{ $camp->club?->name ?? 'Campus Special' }}
                            </div>
                            <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-900/80 text-cyan-300 backdrop-blur-md">
                                From BDT {{ number_format($camp->current_tier_price) }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 space-y-4">
                            <h3 class="font-display font-black text-lg text-slate-900 dark:text-white line-clamp-1">
                                {{ $camp->title }}
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                {{ $camp->description }}
                            </p>

                            <!-- Live Quantity Progress Bar -->
                            <div class="space-y-1.5 pt-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $camp->current_quantity }} / {{ $camp->target_quantity }} Units Ordered</span>
                                    <span class="font-bold text-violet-600 dark:text-violet-400">{{ $camp->progress_percentage }}%</span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-violet-500 to-cyan-400 transition-all duration-700" style="width: {{ $camp->progress_percentage }}%"></div>
                                </div>
                            </div>

                            <!-- Pricing Tiers Badge -->
                            <div class="grid grid-cols-3 gap-2 text-center text-[11px] pt-1">
                                <div class="p-2 rounded-xl bg-slate-100 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800">
                                    <div class="text-slate-500">{{ $camp->tier_1_qty }}+ pcs</div>
                                    <div class="font-bold text-slate-800 dark:text-slate-300">৳{{ number_format($camp->tier_1_price) }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-slate-100 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800">
                                    <div class="text-slate-500">{{ $camp->tier_2_qty }}+ pcs</div>
                                    <div class="font-bold text-slate-800 dark:text-slate-300">৳{{ number_format($camp->tier_2_price) }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-cyan-50 dark:bg-slate-950/70 border border-cyan-500/40 dark:bg-cyan-950/20">
                                    <div class="text-cyan-600 dark:text-cyan-400 font-bold">{{ $camp->tier_3_qty }}+ pcs</div>
                                    <div class="font-bold text-cyan-700 dark:text-cyan-300">৳{{ number_format($camp->tier_3_price) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer CTA -->
                    <div class="p-6 pt-0">
                        <a href="{{ route('campaigns.show', $camp->slug) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-violet-600 text-slate-900 hover:text-white dark:bg-slate-800 dark:hover:bg-violet-600 font-bold dark:text-white text-xs flex items-center justify-center gap-1.5 transition">
                            <span>Join Drop & Select Size</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 5: TRENDING CAMPUS DESIGNS        -->
    <!-- ========================================== -->
    <section class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-pink-500 dark:text-pink-400">Community Gallery</span>
                    <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                        Trending Campus Streetwear
                    </h2>
                </div>
                <a href="{{ route('designs.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white mt-4 md:mt-0">
                    Explore All Designs &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($trendingDesigns as $design)
                <div class="glass-card rounded-2xl overflow-hidden p-4 space-y-3 group border border-slate-200 dark:border-slate-800">
                    <div class="relative aspect-square rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-900">
                        <img src="{{ $design->preview_image }}" alt="{{ $design->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute top-2.5 right-2.5 px-2 py-1 rounded-lg bg-white/90 dark:bg-slate-950/80 backdrop-blur-md text-[11px] font-bold text-pink-500 dark:text-pink-400 flex items-center gap-1 shadow-sm">
                            <span>❤️</span>
                            <span>{{ $design->likes_count }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-violet-600 dark:text-violet-400 font-medium">{{ $design->club?->name ?? 'Independent Creator' }}</div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm truncate">{{ $design->title }}</h4>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200 dark:border-slate-800/80 text-xs">
                        <span class="text-slate-500 dark:text-slate-400">{{ $design->sales_count }} produced</span>
                        <a href="{{ route('customizer.studio') }}?design_id={{ $design->id }}" class="px-3 py-1.5 rounded-lg bg-violet-600/10 hover:bg-violet-600 text-violet-600 dark:text-violet-300 hover:text-white dark:hover:text-white font-semibold transition">
                            Customize in 3D
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 6: HOW IT WORKS WORKFLOW          -->
    <!-- ========================================== -->
    <section class="py-24 bg-slate-100/50 dark:bg-slate-900/40 border-y border-slate-200 dark:border-slate-800/80 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Streamlined Architecture</span>
                <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    How CampusDrop Works
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-sm mt-2">
                    From digital prompt to physical heavyweight garment delivered right to your campus hall or club booth.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-violet-500/10 border border-violet-500/30 text-violet-600 dark:text-violet-400 flex items-center justify-center font-black text-lg">
                        1
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">AI Creation</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Input your club prompt or upload sketches to get 4 artwork concepts.</p>
                </div>

                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-black text-lg">
                        2
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">3D Customizer</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Rotate 360°, adjust fabric colors, scale artwork & preview text.</p>
                </div>

                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-500/10 border border-indigo-500/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-black text-lg">
                        3
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Club Approval</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Collaborative voting and version feedback with committee members.</p>
                </div>

                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-pink-500/10 border border-pink-500/30 text-pink-600 dark:text-pink-400 flex items-center justify-center font-black text-lg">
                        4
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Group Drop</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Batch preorders unlock cheaper volume pricing for everyone.</p>
                </div>

                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 flex items-center justify-center font-black text-lg">
                        5
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Verified Making</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Produced by audited textile hubs with 320 GSM fleece & DTF prints.</p>
                </div>

                <div class="glass-card p-6 rounded-2xl space-y-3 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-black text-lg">
                        6
                    </div>
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Campus Delivery</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">Direct hall delivery or batch pickup with QR authenticity scan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 7: VERIFIED SUPPLIERS             -->
    <!-- ========================================== -->
    <section class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Ethical & Audited</span>
                    <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                        Verified Production Partners
                    </h2>
                </div>
                <a href="{{ route('suppliers.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white mt-4 md:mt-0">
                    View Supplier Directory &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($verifiedSuppliers as $sup)
                <div class="glass-card rounded-3xl p-6 border border-slate-200 dark:border-slate-800 space-y-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 flex items-center gap-1">
                                <span>✓</span> VERIFIED MANUFACTURER
                            </span>
                            <span class="text-xs font-bold text-amber-500 dark:text-amber-400">★ {{ $sup->rating }}</span>
                        </div>

                        <h3 class="font-display font-black text-xl text-slate-900 dark:text-white mt-3">{{ $sup->company_name }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-3 leading-relaxed">{{ $sup->bio }}</p>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs pt-4 border-t border-slate-200 dark:border-slate-800/80 mt-4">
                            <div>
                                <div class="text-slate-500 text-[10px]">Min. MOQ</div>
                                <div class="font-bold text-slate-900 dark:text-white">{{ $sup->min_order_qty }} pcs</div>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px]">Lead Time</div>
                                <div class="font-bold text-slate-900 dark:text-white">{{ $sup->avg_lead_days }} Days</div>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px]">Capacity</div>
                                <div class="font-bold text-cyan-600 dark:text-cyan-400">{{ $sup->capacity_per_week }}/wk</div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('suppliers.show', $sup->slug) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 font-semibold text-xs text-center text-slate-800 dark:text-slate-200 transition">
                        View Supplier Portfolio & Specs
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- SECTION 8: REVIEWS & COMMUNITY TESTIMONIALS -->
    <!-- ========================================== -->
    <section class="py-24 bg-slate-100/60 dark:bg-slate-900/60 border-t border-slate-200 dark:border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Student Voices</span>
                <h2 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    Loved by Campus Innovators
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($reviews as $rev)
                <div class="glass-card p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="text-amber-400 text-xs">★★★★★</div>
                        <p class="text-xs text-slate-600 dark:text-slate-300 italic leading-relaxed">
                            "{{ $rev->comment }}"
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800/80 flex items-center gap-2.5">
                        <img src="{{ $rev->user->avatar_url }}" alt="{{ $rev->user->name }}" class="w-8 h-8 rounded-full border border-violet-500/30">
                        <div>
                            <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $rev->user->name }}</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400">{{ $rev->user->university?->code ?? 'Campus Member' }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection

