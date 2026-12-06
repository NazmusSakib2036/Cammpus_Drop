@extends('layouts.app')

@section('title', '2D Design Studio & T-Shirt Editor — CampusDrop')

@push('styles')
<style>
    /* Studio Canvas & Mockup Stage */
    .mockup-container {
        position: relative;
        width: 620px;
        height: 680px;
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: transform;
    }

    .printable-boundary {
        position: absolute;
        border: 2px dashed rgba(139, 92, 246, 0.7);
        border-radius: 14px;
        pointer-events: none;
        z-index: 10;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: inset 0 0 20px rgba(139, 92, 246, 0.12), 0 0 15px rgba(139, 92, 246, 0.15);
    }

    .printable-boundary.boundary-warning {
        border-color: rgba(244, 63, 94, 0.95) !important;
        box-shadow: 0 0 28px rgba(244, 63, 94, 0.45), inset 0 0 18px rgba(244, 63, 94, 0.2) !important;
        animation: pulseWarning 1.6s infinite;
    }

    @keyframes pulseWarning {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.65; transform: scale(1.004); }
    }

    .canvas-container {
        position: absolute !important;
        z-index: 15 !important;
    }

    /* Ambient Studio Glows */
    .studio-glow-violet {
        background: radial-gradient(circle at 30% 30%, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
    }
    .studio-glow-cyan {
        background: radial-gradient(circle at 75% 70%, rgba(6, 182, 212, 0.12) 0%, transparent 65%);
    }

    /* Shimmer Effect for CTAs */
    @keyframes shimmerAnim {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    .btn-shimmer {
        background-size: 200% auto;
        animation: shimmerAnim 4s linear infinite;
    }

    /* Custom Sleek Scrollbar */
    .studio-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .studio-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .studio-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.25);
        border-radius: 9999px;
    }
    .studio-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(139, 92, 246, 0.5);
    }

    /* Adaptive Single-Line / Dual-Line Studio Command Header */
    .studio-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        row-gap: 0.45rem;
        column-gap: 0.65rem;
    }

    .studio-header-brand {
        order: 1;
    }

    .studio-header-actions {
        order: 2;
        margin-left: auto;
    }

    .studio-header-divider {
        order: 3;
        flex-basis: 100%;
        height: 1px;
    }

    .studio-header-garment {
        order: 4;
    }

    .studio-header-tools {
        order: 5;
        margin-left: auto;
    }

    /* Single-row mode only when ultra-wide viewport comfortably fits all controls */
    @media (min-width: 1820px) {
        .studio-header {
            flex-wrap: nowrap;
            min-height: 4rem;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            column-gap: 0.6rem;
        }

        .studio-header-divider {
            display: none;
        }

        .studio-header-brand {
            order: 1;
        }

        .studio-header-garment {
            order: 2;
        }

        .studio-header-tools {
            order: 3;
            margin-left: auto;
            width: auto;
        }

        .studio-header-actions {
            order: 4;
            margin-left: 0;
        }

        .studio-header-wordmark {
            display: none;
        }

        .studio-header-title-input {
            width: 8.5rem !important;
        }
    }

    @media (min-width: 1960px) {
        .studio-header-wordmark {
            display: inline;
        }

        .studio-header-title-input {
            width: 11rem !important;
        }
    }
</style>
@endpush

@section('content')
<div class="h-[100dvh] w-full bg-slate-50 dark:bg-[#07090E] flex flex-col overflow-hidden text-slate-800 dark:text-slate-100 transition-colors duration-300 select-none relative"
     x-data="editorApp()"
     x-init="init()"
     @resize.window.debounce.100ms="calcResponsiveScale()"
     @theme-changed.window="currentTheme = $event.detail.theme">

    <!-- ======================================================== -->
    <!-- 1. UNIFIED MASTER STUDIO COMMAND BAR (Ultra-Luxury Glass) -->
    <!-- ======================================================== -->
    <header class="studio-header min-h-16 bg-white/90 dark:bg-[#0B0F17]/90 backdrop-blur-2xl border-b border-slate-200/80 dark:border-white/10 px-2.5 sm:px-4 lg:px-5 py-2 shrink-0 z-[35] transition-all shadow-[0_4px_25px_rgba(0,0,0,0.03)] dark:shadow-[0_4px_35px_rgba(0,0,0,0.6)]">
        
        <!-- Row 1 Left: Navigation, Brand Badge, Project Title -->
        <div class="studio-header-brand flex items-center gap-1.5 sm:gap-2.5 shrink-0 min-w-0">
            <!-- Catalog Back Button -->
            <a href="{{ route('products.index') }}" 
               class="p-2 sm:p-2 rounded-2xl text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white bg-slate-100 hover:bg-slate-200 dark:bg-slate-900/90 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 transition-all hover:scale-105 active:scale-95 shadow-sm shrink-0" 
               title="Back to Merch Catalog">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>

            <!-- Brand Logo & Studio Pill -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <a href="{{ route('home') }}" class="hidden sm:flex items-center gap-2 group">
                    <span class="w-8 h-8 rounded-full bg-black overflow-hidden ring-2 ring-amber-500/80 shadow-md shrink-0">
                        <img src="{{ asset('images/logo-icon.jpg') }}" alt="CampusDrop" class="w-full h-full object-cover scale-[1.06]">
                    </span>
                    <span class="studio-header-wordmark font-display font-black tracking-tight text-xs text-slate-900 dark:text-white hidden xl:inline">
                        Campus<span class="text-amber-500">Drop</span>
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black tracking-wide uppercase bg-gradient-to-r from-violet-500/15 via-indigo-500/15 to-cyan-500/15 text-violet-700 dark:text-violet-300 border border-violet-500/30 shadow-sm shrink-0">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-violet-500"></span>
                    </span>
                    <span>2D Studio Pro</span>
                </div>
            </div>

            <div class="h-5 w-px bg-slate-200 dark:bg-slate-800 hidden md:block shrink-0"></div>

            <!-- Editable Design Title -->
            <div class="relative group min-w-0">
                <input type="text" 
                       x-model="designTitle" 
                       class="studio-header-title-input bg-transparent border border-transparent hover:border-slate-300 dark:hover:border-slate-700 focus:border-violet-500 focus:bg-white dark:focus:bg-slate-900 rounded-xl px-2 py-1 text-xs sm:text-sm font-black text-slate-900 dark:text-white focus:outline-none transition-all w-24 sm:w-36 md:w-44 lg:w-52 xl:w-64 truncate shadow-none focus:shadow-md" 
                       placeholder="Untitled Design">
                <span class="absolute right-1.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none group-hover:inline-block hidden text-[10px]">✏️</span>
            </div>
        </div>

        <!-- Subtle Row Separator (visible in dual-line mode, auto-hidden on ultra-wide single line) -->
        <div class="studio-header-divider bg-gradient-to-r from-transparent via-slate-200/90 to-transparent dark:via-white/10"></div>

        <!-- Row 2 Left (Center on ultra-wide): Garment Silhouette, Front/Back Toggle, Color Swatches, Fabric -->
        <div class="studio-header-garment hidden lg:flex flex-wrap items-center gap-1.5 xl:gap-2 min-w-0">
            
            <!-- Garment Silhouette Dropdown -->
            <div class="relative shrink-0">
                <select x-model="garmentType" 
                        @change="switchGarmentType(garmentType)" 
                        class="pl-2.5 pr-7 py-1.5 rounded-2xl bg-slate-100 hover:bg-slate-200/80 dark:bg-slate-900/90 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 text-xs font-black text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-500 cursor-pointer shadow-sm transition appearance-none max-w-[140px] xl:max-w-[160px] truncate">
                    <option value="jersey">🎽 Apex Jersey</option>
                    <option value="bag">👜 Tote Bag</option>
                    <option value="tshirt">👕 Cotton Tee</option>
                    <option value="hoodie">🧥 AeroDrop Hoodie</option>
                    <option value="cap">🧢 Snapback Cap</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>

            <!-- Front / Back / Sleeves / All Sections Switcher Capsule -->
            <div class="flex items-center gap-0.5 bg-slate-100 dark:bg-slate-900/90 p-1 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-inner shrink-0">
                <button type="button" 
                        @click="switchView('front')" 
                        :class="activeView === 'front' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-black shadow-md shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" 
                        class="px-2 py-1 rounded-xl text-xs transition-all">
                    Front
                </button>
                <button type="button" 
                        @click="switchView('back')" 
                        :class="activeView === 'back' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-black shadow-md shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" 
                        class="px-2 py-1 rounded-xl text-xs transition-all">
                    Back
                </button>
                <button type="button" 
                        @click="switchView('left_sleeve')" 
                        :class="activeView === 'left_sleeve' ? 'bg-gradient-to-r from-cyan-600 to-teal-500 text-white font-black shadow-md shadow-cyan-500/30' : 'text-cyan-700 dark:text-cyan-400 hover:text-slate-900 dark:hover:text-white'" 
                        class="px-2 py-1 rounded-xl text-xs font-bold transition-all"
                        title="Add Organization / Sponsor Logo on Left Hand Sleeve">
                    L Sleeve
                </button>
                <button type="button" 
                        @click="switchView('right_sleeve')" 
                        :class="activeView === 'right_sleeve' ? 'bg-gradient-to-r from-cyan-600 to-teal-500 text-white font-black shadow-md shadow-cyan-500/30' : 'text-cyan-700 dark:text-cyan-400 hover:text-slate-900 dark:hover:text-white'" 
                        class="px-2 py-1 rounded-xl text-xs font-bold transition-all"
                        title="Add Organization / Sponsor Logo on Right Hand Sleeve">
                    R Sleeve
                </button>
                <button type="button" 
                        @click="switchView('all_sections')" 
                        :class="activeView === 'all_sections' ? 'bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 text-white font-black shadow-md shadow-amber-500/30' : 'text-amber-600 dark:text-amber-400 hover:text-slate-900 dark:hover:text-white'" 
                        class="px-2 py-1 rounded-xl text-xs font-bold transition-all flex items-center gap-1"
                        title="View Front, Back, Left/Right Sleeves, Collar & Assembled Mockups together">
                    <span>⊞</span>
                    <span>All Sections</span>
                </button>
            </div>

            <!-- Fabric Gradient & Color Jewels Palette + Studio Popover -->
            <div class="relative flex items-center gap-1 p-1 bg-slate-100/70 dark:bg-slate-900/60 rounded-2xl border border-slate-200/60 dark:border-white/5 shrink-0" x-data="{ colorPopoverOpen: false }">
                <!-- Quick Gradient Presets (First 4 on lg, 6 on xl+) -->
                <template x-for="(g, idx) in gradientPresets.slice(0, 6)" :key="g.id">
                    <button type="button" 
                            @click="applyGradientPreset(g)" 
                            :class="[colorMode === 'gradient' && productColor.toLowerCase() === g.c1.toLowerCase() && productColorSecondary.toLowerCase() === g.c2.toLowerCase() ? 'scale-125 ring-2 ring-violet-500 ring-offset-2 dark:ring-offset-slate-950 shadow-md' : 'opacity-85 hover:opacity-100 hover:scale-110', idx >= 4 ? 'hidden xl:inline-flex' : '']" 
                            class="w-4 h-4 rounded-full border border-white/40 dark:border-slate-700 transition-all duration-200 shrink-0" 
                            :style="`background: linear-gradient(135deg, ${g.c1}, ${g.c2});`" 
                            :title="g.name + ' Gradient'"></button>
                </template>

                <!-- Gradient / Color / Pattern Studio Popover Button -->
                <button type="button" 
                        @click="colorPopoverOpen = !colorPopoverOpen" 
                        class="flex items-center gap-1 px-2 py-0.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-white/10 text-[10px] font-black text-slate-700 dark:text-slate-200 hover:border-violet-500/50 transition shadow-sm shrink-0"
                        title="Customize Gradient Body Colors, Solid Colors & Patterns">
                    <span class="w-3 h-3 rounded-full border border-white/50 shrink-0" :style="colorMode === 'gradient' ? `background: linear-gradient(135deg, ${productColor}, ${productColorSecondary});` : `background-color: ${productColor};`"></span>
                    <span x-text="colorMode === 'gradient' ? 'Gradient' : 'Solid'"></span>
                    <svg class="w-2.5 h-2.5 text-slate-400 transition-transform" :class="colorPopoverOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Floating Gradient, CMYK Color, Pattern & Trim Studio Popover -->
                <div x-show="colorPopoverOpen" 
                     @click.outside="colorPopoverOpen = false" 
                     x-transition 
                     class="absolute left-0 top-full mt-2.5 w-[22rem] max-h-[82vh] overflow-y-auto studio-scroll rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-3.5 z-50 text-xs space-y-3">
                    
                    <!-- Mode Switcher: Gradient vs Solid -->
                    <div class="flex items-center justify-between gap-2 bg-slate-100 dark:bg-slate-950 p-1 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <button type="button" @click="colorMode = 'gradient'; recalculateCost()" :class="colorMode === 'gradient' ? 'bg-gradient-to-r from-violet-600 to-cyan-500 text-white font-black shadow' : 'text-slate-600 dark:text-slate-400'" class="flex-1 py-1.5 rounded-xl text-[11px] transition">🌈 Gradient Body</button>
                        <button type="button" @click="colorMode = 'solid'; recalculateCost()" :class="colorMode === 'solid' ? 'bg-violet-600 text-white font-black shadow' : 'text-slate-600 dark:text-slate-400'" class="flex-1 py-1.5 rounded-xl text-[11px] transition">● Solid CMYK</button>
                    </div>

                    <!-- Curated Gradient Swatches -->
                    <div x-show="colorMode === 'gradient'" class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Studio Gradient Presets</span>
                            <select x-model="gradientAngle" class="bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg px-1.5 py-0.5 text-[10px] font-bold text-slate-700 dark:text-slate-200">
                                <option value="vertical">↓ Vertical</option>
                                <option value="diagonal">↘ Diagonal</option>
                                <option value="horizontal">→ Horizontal</option>
                                <option value="radial">◎ Radial Glow</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-7 gap-1.5">
                            <template x-for="g in gradientPresets" :key="g.id">
                                <button type="button" @click="applyGradientPreset(g)" :title="g.name + ' • ' + cmykLabel(g.c1).short"
                                        :class="productColor.toLowerCase() === g.c1.toLowerCase() && productColorSecondary.toLowerCase() === g.c2.toLowerCase() ? 'ring-2 ring-violet-500 scale-110' : 'opacity-85 hover:opacity-100 hover:scale-105'"
                                        class="w-7 h-7 rounded-xl border border-white/30 shadow-sm transition"
                                        :style="`background: linear-gradient(135deg, ${g.c1}, ${g.c2});`"></button>
                            </template>
                        </div>

                        <!-- Custom Start & End Gradient Color Pickers with CMYK Codes -->
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <label class="flex items-center gap-2 p-1.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 cursor-pointer">
                                <input type="color" x-model="productColor" @input="setProductColor($event.target.value)" class="w-6 h-6 rounded-lg border-0 bg-transparent cursor-pointer shrink-0">
                                <div class="min-w-0">
                                    <div class="text-[9px] text-slate-400 font-bold">Start CMYK</div>
                                    <div class="text-[10px] font-mono font-bold text-cyan-600 dark:text-cyan-400 truncate" x-text="cmykLabel(productColor).short"></div>
                                    <div class="text-[9px] font-mono text-slate-400 uppercase" x-text="productColor"></div>
                                </div>
                            </label>
                            <label class="flex items-center gap-2 p-1.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 cursor-pointer">
                                <input type="color" x-model="productColorSecondary" class="w-6 h-6 rounded-lg border-0 bg-transparent cursor-pointer shrink-0">
                                <div class="min-w-0">
                                    <div class="text-[9px] text-slate-400 font-bold">End CMYK</div>
                                    <div class="text-[10px] font-mono font-bold text-cyan-600 dark:text-cyan-400 truncate" x-text="cmykLabel(productColorSecondary).short"></div>
                                    <div class="text-[9px] font-mono text-slate-400 uppercase" x-text="productColorSecondary"></div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Solid Color Swatches -->
                    <div x-show="colorMode === 'solid'" class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Solid CMYK Swatches</span>
                            <span class="text-[10px] font-mono font-bold text-cyan-600 dark:text-cyan-400" x-text="cmykLabel(productColor).formatted"></span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <template x-for="c in colorOptions" :key="c.hex">
                                <button type="button" @click="setSolidColor(c.hex)" :title="c.name + ' (' + cmykLabel(c.hex).formatted + ')'"
                                        :class="productColor.toLowerCase() === c.hex.toLowerCase() ? 'ring-2 ring-violet-500 scale-110' : 'opacity-85 hover:opacity-100'"
                                        class="w-7 h-7 rounded-full border border-slate-300 dark:border-slate-700 transition"
                                        :style="'background-color:' + c.hex"></button>
                            </template>
                            <label class="w-7 h-7 rounded-full border-2 border-slate-400 cursor-pointer overflow-hidden flex items-center justify-center shadow-sm" :style="'background-color:' + productColor" title="Custom Color">
                                <input type="color" :value="productColor" @input="setSolidColor($event.target.value)" class="opacity-0 w-0 h-0 absolute cursor-pointer">
                                <span class="text-[10px] text-white mix-blend-difference font-bold">+</span>
                            </label>
                        </div>
                    </div>

                    <!-- Direct Primary CMYK Inputs (C, M, Y, K 0-100) -->
                    <div class="p-2 rounded-2xl bg-slate-100/90 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-1.5" x-data="{ get bc(){ return cmykLabel(productColor); } }">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Primary Body CMYK Code</span>
                            <span class="text-[9px] font-mono font-bold text-cyan-600 dark:text-cyan-400" x-text="bc.formatted + ' • ' + bc.hex"></span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5">
                            <label class="text-center">
                                <span class="block text-[8px] font-black text-cyan-600 dark:text-cyan-400">C%</span>
                                <input type="number" min="0" max="100" :value="bc.c" @change="applyPrimaryCmyk($event.target.value, bc.m, bc.y, bc.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg py-1 text-slate-900 dark:text-white">
                            </label>
                            <label class="text-center">
                                <span class="block text-[8px] font-black text-pink-600 dark:text-pink-400">M%</span>
                                <input type="number" min="0" max="100" :value="bc.m" @change="applyPrimaryCmyk(bc.c, $event.target.value, bc.y, bc.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg py-1 text-slate-900 dark:text-white">
                            </label>
                            <label class="text-center">
                                <span class="block text-[8px] font-black text-amber-500">Y%</span>
                                <input type="number" min="0" max="100" :value="bc.y" @change="applyPrimaryCmyk(bc.c, bc.m, $event.target.value, bc.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg py-1 text-slate-900 dark:text-white">
                            </label>
                            <label class="text-center">
                                <span class="block text-[8px] font-black text-slate-500 dark:text-slate-400">K%</span>
                                <input type="number" min="0" max="100" :value="bc.k" @change="applyPrimaryCmyk(bc.c, bc.m, bc.y, $event.target.value)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg py-1 text-slate-900 dark:text-white">
                            </label>
                        </div>
                    </div>

                    <!-- Body Pattern & Accent Trim -->
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Body Pattern & Accent CMYK</span>
                            <label class="flex items-center gap-1.5 cursor-pointer" title="Accent Trim Color">
                                <span class="text-[9px] font-mono text-cyan-600 dark:text-cyan-400 font-bold" x-text="cmykLabel(jerseyAccentColor).short"></span>
                                <input type="color" x-model="jerseyAccentColor" class="w-5 h-5 rounded-md border border-slate-300 dark:border-slate-700 bg-transparent cursor-pointer">
                            </label>
                        </div>
                        <select x-model="jerseyPattern" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-900 dark:text-white focus:outline-none">
                            <template x-for="p in patternOptions" :key="p.id">
                                <option :value="p.id" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Collar & Sleeve Trim Controls (Pro Cut-and-Sew) -->
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-600 dark:text-amber-400">Collar, Sleeve &amp; Cuff Trim</span>
                            <label class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-600 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" x-model="sleeveStripe" class="rounded accent-violet-600">
                                <span>Sleeve Trim</span>
                            </label>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5">
                            <select x-model="collarStyle" class="px-2 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-[10px] font-bold text-slate-900 dark:text-white">
                                <option value="vneck">V-Neck</option>
                                <option value="crew">Crew Neck</option>
                                <option value="mandarin">Mandarin</option>
                            </select>
                            <label class="flex items-center gap-1.5 px-2 py-1 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 cursor-pointer">
                                <input type="color" x-model="collarColor" class="w-4 h-4 rounded border-0 bg-transparent cursor-pointer shrink-0">
                                <span class="text-[9px] font-mono text-slate-600 dark:text-slate-300 truncate">Collar</span>
                            </label>
                            <label class="flex items-center gap-1.5 px-2 py-1 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 cursor-pointer">
                                <input type="color" x-model="cuffColor" class="w-4 h-4 rounded border-0 bg-transparent cursor-pointer shrink-0">
                                <span class="text-[9px] font-mono text-slate-600 dark:text-slate-300 truncate">Cuff</span>
                            </label>
                        </div>
                        <input type="text" x-model="sleeveText" maxlength="12" placeholder="Sleeve Patch / Batch Text (e.g. CSE 26)" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-900 dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Fabric Grade Capsule (Visible on PC & laptops: lg:flex) -->
            <div class="flex items-center gap-1.5 bg-slate-100 dark:bg-slate-900/90 px-2.5 py-1.5 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-sm shrink-0">
                <span class="text-[10px] font-bold text-slate-400">Fabric:</span>
                <select x-model="selectedFabricId" @change="onFabricSelect()" class="bg-transparent text-xs font-black text-violet-700 dark:text-cyan-300 focus:outline-none cursor-pointer max-w-[125px] xl:max-w-[150px] truncate" title="Select Fabric Quality & GSM">
                    <template x-for="f in currentGarmentFabrics" :key="f.id">
                        <option :value="f.id" x-text="f.name" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white"></option>
                    </template>
                </select>
            </div>
        </div>

        <!-- Row 2 Right (Center-Right on ultra-wide): History, Cost, 3D Preview -->
        <div class="studio-header-tools flex flex-wrap items-center justify-between lg:justify-end w-full lg:w-auto gap-1.5 sm:gap-2 shrink-0">
            
            <div class="flex items-center gap-1.5">
                <!-- Mobile Front/Back/Sleeves/All switcher (< lg) -->
                <div class="lg:hidden flex items-center bg-slate-100 dark:bg-slate-900 p-0.5 rounded-xl border border-slate-200 dark:border-white/10 shrink-0">
                    <button type="button" @click="switchView('front')" :class="activeView === 'front' ? 'bg-violet-600 text-white font-bold' : 'text-slate-600 dark:text-slate-400'" class="px-1.5 py-1 rounded-lg text-[10px] transition">F</button>
                    <button type="button" @click="switchView('back')" :class="activeView === 'back' ? 'bg-violet-600 text-white font-bold' : 'text-slate-600 dark:text-slate-400'" class="px-1.5 py-1 rounded-lg text-[10px] transition">B</button>
                    <button type="button" @click="switchView('left_sleeve')" :class="activeView === 'left_sleeve' ? 'bg-cyan-600 text-white font-bold' : 'text-cyan-600 dark:text-cyan-400'" class="px-1.5 py-1 rounded-lg text-[10px] transition">LS</button>
                    <button type="button" @click="switchView('right_sleeve')" :class="activeView === 'right_sleeve' ? 'bg-cyan-600 text-white font-bold' : 'text-cyan-600 dark:text-cyan-400'" class="px-1.5 py-1 rounded-lg text-[10px] transition">RS</button>
                    <button type="button" @click="switchView('all_sections')" :class="activeView === 'all_sections' ? 'bg-amber-500 text-white font-bold' : 'text-amber-600 dark:text-amber-400'" class="px-1.5 py-1 rounded-lg text-[10px] transition">All</button>
                </div>

                <!-- History Controls (Undo / Redo / Reset) -->
                <div class="flex items-center gap-0.5 bg-slate-100 dark:bg-slate-900/90 p-1 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-inner shrink-0">
                    <button type="button" 
                            @click="undo()" 
                            :disabled="!canUndo" 
                            title="Undo (Ctrl+Z)" 
                            class="p-1.5 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-white dark:hover:bg-slate-800 disabled:opacity-30 disabled:pointer-events-none transition-all hover:scale-105 active:scale-95 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </button>
                    <button type="button" 
                            @click="redo()" 
                            :disabled="!canRedo" 
                            title="Redo (Ctrl+Y)" 
                            class="p-1.5 rounded-xl text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-white dark:hover:bg-slate-800 disabled:opacity-30 disabled:pointer-events-none transition-all hover:scale-105 active:scale-95 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                    </button>
                    <div class="h-3.5 w-px bg-slate-200 dark:bg-slate-800 my-auto hidden md:block"></div>
                    <button type="button" 
                            @click="resetDesign()" 
                            title="Clear Canvas" 
                            class="hidden md:inline-block px-1.5 py-0.5 text-[10px] font-bold text-slate-500 hover:text-rose-500 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition">
                        Reset
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <!-- Live Price & Print Cost Calculator Button (Visible on PC: md:flex) -->
                <button type="button" 
                        @click="openCostModal()" 
                        class="hidden md:flex items-center gap-1.5 px-2.5 py-1.5 rounded-2xl bg-emerald-500/10 hover:bg-emerald-500/20 dark:bg-emerald-500/15 dark:hover:bg-emerald-500/25 border border-emerald-500/30 text-xs font-black text-emerald-700 dark:text-emerald-400 transition-all hover:scale-105 shadow-sm shrink-0"
                        title="Click to view detailed Print Pricing Breakdown">
                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-show="costCalculation?.unit_price" x-text="costCalculation?.unit_price ? '৳' + costCalculation.unit_price : ''"></span>
                    <span x-show="!costCalculation?.unit_price">Print Cost</span>
                    <span x-show="costCalculation?.unit_price" class="hidden md:inline text-[10px] font-bold text-emerald-600/70 dark:text-emerald-400/70">/ unit</span>
                </button>

                <!-- 3D Orbit Preview Pill (Glow Cyan) -->
                <button type="button" 
                        @click="open3DPreview()" 
                        class="flex items-center gap-1 px-2.5 py-1.5 rounded-2xl bg-cyan-500/10 hover:bg-cyan-500/20 dark:bg-cyan-500/20 dark:hover:bg-cyan-500/30 border border-cyan-500/40 text-xs font-black text-cyan-700 dark:text-cyan-300 transition-all hover:scale-105 shadow-sm shrink-0">
                    <span class="px-1.5 py-0.5 rounded-md text-[9px] bg-gradient-to-r from-cyan-500 to-teal-400 text-slate-950 font-black">3D</span>
                    <span class="hidden sm:inline">Preview</span>
                </button>
            </div>
        </div>

        <!-- Row 1 Right: Theme Toggle, Saved, Save, Export, Order Now -->
        <div class="studio-header-actions flex items-center gap-1 sm:gap-1.5 shrink-0">

            <!-- Instant Dark / Light Theme Capsule Toggle -->
            <button type="button" 
                    @click="switchTheme()"
                    title="Switch Dark / Light Theme" 
                    class="p-1.5 sm:p-2 rounded-2xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-900/90 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-white/10 text-slate-700 dark:text-slate-300 transition-all hover:scale-105 active:scale-95 shadow-sm group shrink-0">
                <!-- Sun Icon (Active in Dark Mode -> click to switch to light) -->
                <svg x-show="currentTheme === 'dark'" class="w-4 h-4 text-amber-400 group-hover:rotate-90 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <!-- Moon Icon (Active in Light Mode -> click to switch to dark) -->
                <svg x-show="currentTheme !== 'dark'" class="w-4 h-4 text-violet-600 group-hover:-rotate-45 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <!-- My Saved Designs Button -->
            <button type="button" 
                    @click="openSavedDesignsModal()" 
                    class="flex items-center gap-1.5 px-2 sm:px-3 py-1.5 rounded-2xl bg-violet-500/10 hover:bg-violet-500/20 dark:bg-violet-500/20 dark:hover:bg-violet-500/30 border border-violet-500/30 text-xs font-black text-violet-700 dark:text-violet-300 transition-all hover:scale-105 shadow-sm shrink-0" 
                    title="Open My Saved Designs">
                <svg class="w-3.5 h-3.5 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                </svg>
                <span class="hidden md:inline">Saved</span>
                <span class="px-1.5 py-0.2 rounded-full bg-violet-600 text-white text-[9px] font-black" x-text="savedDesignsList ? savedDesignsList.length : {{ $userSavedDesigns->count() }}"></span>
            </button>

            <!-- Save Button with Dropdown options -->
            <div class="relative shrink-0" x-data="{ saveMenuOpen: false }">
                <div class="flex items-center rounded-2xl bg-slate-100 dark:bg-slate-900/90 border border-slate-200/80 dark:border-white/10 shadow-sm overflow-hidden">
                    <button type="button" 
                            @click="saveDesign(false)" 
                            :disabled="saving" 
                            class="flex items-center gap-1 px-2 sm:px-3 py-1.5 hover:bg-slate-200 dark:hover:bg-slate-800 text-xs font-black text-slate-900 dark:text-white transition-all">
                        <span x-show="!saving">💾 <span class="hidden sm:inline">Save</span></span>
                        <span x-show="saving" class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 border-2 border-violet-500 border-t-transparent rounded-full animate-spin"></span>
                            <span class="hidden sm:inline">Saving...</span>
                        </span>
                    </button>
                    <button type="button" 
                            @click="saveMenuOpen = !saveMenuOpen" 
                            class="px-1.5 py-1.5 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400 border-l border-slate-200 dark:border-slate-800 transition"
                            title="Save Options">
                        <svg class="w-3 h-3 transition-transform" :class="saveMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Floating Save Options -->
                <div x-show="saveMenuOpen" 
                     @click.outside="saveMenuOpen = false" 
                     x-transition 
                     class="absolute right-0 mt-2 w-56 rounded-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-2 z-50 text-xs space-y-1">
                    <button type="button" @click="saveDesign(false); saveMenuOpen = false" class="w-full text-left px-3 py-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold transition flex items-center gap-2">
                        <span>💾</span>
                        <span>Update Existing Design</span>
                    </button>
                    <button type="button" @click="saveDesign(true); saveMenuOpen = false" class="w-full text-left px-3 py-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-violet-600 dark:text-violet-400 font-bold transition flex items-center gap-2">
                        <span>✨</span>
                        <span>Save As New Copy</span>
                    </button>
                    <button type="button" @click="openSavedDesignsModal(); saveMenuOpen = false" class="w-full text-left px-3 py-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold transition flex items-center gap-2 border-t border-slate-100 dark:border-slate-800 pt-1">
                        <span>📂</span>
                        <span>Browse Saved Vault</span>
                    </button>
                </div>
            </div>

            <!-- Export / Download Dropdown -->
            <div class="relative shrink-0" x-data="{ exportOpen: false }">
                <button type="button" 
                        @click="exportOpen = !exportOpen" 
                        class="flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-xs font-black text-white shadow-md shadow-violet-600/30 transition-all hover:scale-105 active:scale-95">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span class="hidden md:inline">Export</span>
                    <svg class="w-3 h-3 transition-transform" :class="exportOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Floating Glass Export Menu -->
                <div x-show="exportOpen" 
                     @click.outside="exportOpen = false" 
                     x-transition:enter="transition ease-out duration-200 transform" 
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2" 
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                     class="absolute right-0 mt-2.5 w-72 rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-2xl p-2.5 z-50 text-xs divide-y divide-slate-100 dark:divide-slate-800">
                    <div class="pb-2 space-y-1.5">
                        <!-- Adobe Illustrator Vector Print Pack (.AI CMYK) -->
                        <button type="button" @click="exportAI(); exportOpen = false" class="w-full text-left p-2.5 rounded-2xl bg-gradient-to-r from-amber-500/15 via-orange-500/10 to-rose-500/10 dark:from-amber-600/25 dark:via-orange-600/20 dark:to-rose-600/20 hover:from-amber-500/25 hover:to-orange-500/25 border border-amber-500/40 text-slate-900 dark:text-white flex items-center justify-between group transition-all">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-white font-black text-xs shadow-md">.AI</div>
                                <div>
                                    <div class="font-black text-amber-700 dark:text-amber-300 flex items-center gap-1.5">
                                        Adobe Illustrator Print
                                        <span class="text-[8px] px-1.5 py-0.2 rounded-full bg-amber-600 text-white font-black uppercase">.AI CMYK</span>
                                    </div>
                                    <div class="text-[9px] text-slate-500 dark:text-slate-400">All cut panels + CMYK vectors</div>
                                </div>
                            </div>
                        </button>

                        <!-- All-Sections Pattern Sheet (PNG) -->
                        <button type="button" @click="exportAllSectionsPNG(); exportOpen = false" class="w-full text-left p-2 rounded-2xl bg-cyan-500/10 hover:bg-cyan-500/20 border border-cyan-500/30 text-slate-900 dark:text-white flex items-center justify-between transition-all">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-cyan-500 to-teal-500 flex items-center justify-center text-white font-black text-[10px] shadow">⊞</div>
                                <div>
                                    <div class="font-bold text-cyan-700 dark:text-cyan-300 text-[11px]">All-Sections Cut Sheet</div>
                                    <div class="text-[9px] text-slate-500 dark:text-slate-400">Front + Back + Sleeves + Collar</div>
                                </div>
                            </div>
                            <span class="text-[9px] font-mono font-bold text-cyan-600 dark:text-cyan-400">PNG</span>
                        </button>

                        <!-- Primary Combined Mockup (Front + Back JPG) -->
                        <button type="button" @click="exportCombinedMockup(); exportOpen = false" class="w-full text-left p-2.5 rounded-2xl bg-gradient-to-r from-violet-500/10 via-indigo-500/10 to-purple-500/10 dark:from-violet-600/25 dark:via-indigo-600/25 dark:to-purple-600/25 hover:from-violet-500/20 hover:to-purple-500/20 border border-violet-500/30 text-slate-900 dark:text-white flex items-center justify-between group transition-all">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-violet-600 to-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-md">2-in-1</div>
                                <div>
                                    <div class="font-black text-violet-700 dark:text-violet-200 flex items-center gap-1.5">
                                        Front & Back Merged
                                        <span class="text-[8px] px-1.5 py-0.2 rounded-full bg-violet-600 text-white font-black uppercase">JPG</span>
                                    </div>
                                    <div class="text-[9px] text-slate-500 dark:text-slate-400">1 single composite image</div>
                                </div>
                            </div>
                        </button>

                        <!-- PDF Presentation Spec Sheet (Front + Back) -->
                        <button type="button" @click="exportPDF(); exportOpen = false" class="w-full text-left p-2.5 rounded-2xl bg-gradient-to-r from-rose-500/10 via-pink-500/10 to-purple-500/10 dark:from-rose-600/20 dark:via-pink-600/20 dark:to-purple-600/20 hover:from-rose-500/20 hover:to-pink-500/20 border border-rose-500/30 text-slate-900 dark:text-white flex items-center justify-between group transition-all">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-rose-500 to-red-600 flex items-center justify-center text-white font-black text-xs shadow-md">PDF</div>
                                <div>
                                    <div class="font-black text-rose-600 dark:text-rose-200 flex items-center gap-1.5">
                                        PDF Spec Sheet (Front + Back)
                                        <span class="text-[8px] px-1.5 py-0.2 rounded-full bg-rose-600 text-white font-black uppercase">NEW</span>
                                    </div>
                                    <div class="text-[9px] text-slate-500 dark:text-slate-400">High-res vector & raster spec deck</div>
                                </div>
                            </div>
                        </button>
                    </div>

                    <div class="py-2 space-y-1">
                        <!-- Individual Front Mockup -->
                        <button type="button" @click="exportMockupPNG('front'); exportOpen = false" class="w-full text-left px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2 font-bold">
                                <span class="w-2 h-2 rounded-full bg-violet-500"></span>
                                Front Mockup
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono">PNG</span>
                        </button>

                        <!-- Individual Back Mockup -->
                        <button type="button" @click="exportMockupPNG('back'); exportOpen = false" class="w-full text-left px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2 font-bold">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Back Mockup
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono">PNG</span>
                        </button>

                        <!-- Download Both Separate -->
                        <button type="button" @click="exportBothSeparateMockups(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2 font-bold">
                                <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                                Both Views Separate
                            </span>
                            <span class="text-[10px] text-cyan-600 dark:text-cyan-400 font-bold">2 Files</span>
                        </button>
                    </div>

                    <div class="pt-2 space-y-1">
                        <!-- Print File -->
                        <button type="button" @click="exportPrintPNG(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white flex items-center justify-between transition">
                            <span class="font-bold">Transparent Print File</span>
                            <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-black">300 DPI</span>
                        </button>

                        <!-- JSON Project -->
                        <button type="button" @click="exportJSON(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white flex items-center justify-between transition">
                            <span class="font-bold">Project Data</span>
                            <span class="text-[10px] text-violet-600 dark:text-violet-400 font-mono font-black">.json</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Direct Order Now CTA Button -->
            <button type="button" 
                    @click="proceedToOrder()" 
                    :disabled="ordering || saving" 
                    class="btn-shimmer flex items-center gap-1 sm:gap-1.5 px-3 sm:px-4 py-1.5 rounded-2xl bg-gradient-to-r from-emerald-500 via-teal-400 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-xs font-black text-slate-950 shadow-md shadow-emerald-500/30 transition-all hover:scale-105 active:scale-95 shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span x-show="!ordering" class="hidden sm:inline">Order Now</span>
                <span x-show="!ordering" class="sm:hidden">Order</span>
                <span x-show="ordering">...</span>
            </button>
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- 2. MAIN STUDIO BODY (Floating Tool Dock + Stage + Inspector) -->
    <!-- ======================================================== -->
    <div class="flex-1 flex overflow-hidden relative">
        
        <!-- LEFT: TOOL DOCK & ASSET FLYOUT DRAWER (Desktop) -->
        <div class="hidden lg:flex shrink-0 z-20 h-full relative">
            
            <!-- Slim Floating Tool Dock -->
            <div class="w-16 bg-white/90 dark:bg-[#0B0F17]/90 backdrop-blur-2xl border-r border-slate-200/80 dark:border-white/10 flex flex-col items-center py-3 gap-2 shrink-0 z-20 transition-colors shadow-sm">
                <!-- Upload Tab -->
                <button type="button" 
                        @click="toggleDockTab('upload')" 
                        :class="desktopDockOpen && activeSidebarTab === 'upload' ? 'bg-gradient-to-b from-violet-600 to-indigo-600 text-white shadow-lg shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-white'" 
                        class="w-11 h-11 rounded-2xl flex flex-col items-center justify-center transition-all group"
                        title="Upload Custom Image / AI Studio">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-[8px] font-bold mt-0.5">Upload</span>
                </button>

                <!-- Text Tab -->
                <button type="button" 
                        @click="toggleDockTab('text')" 
                        :class="desktopDockOpen && activeSidebarTab === 'text' ? 'bg-gradient-to-b from-violet-600 to-indigo-600 text-white shadow-lg shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-white'" 
                        class="w-11 h-11 rounded-2xl flex flex-col items-center justify-center transition-all group"
                        title="Add Typography">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                    <span class="text-[8px] font-bold mt-0.5">Text</span>
                </button>

                <!-- Shapes Tab -->
                <button type="button" 
                        @click="toggleDockTab('shapes')" 
                        :class="desktopDockOpen && activeSidebarTab === 'shapes' ? 'bg-gradient-to-b from-violet-600 to-indigo-600 text-white shadow-lg shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-white'" 
                        class="w-11 h-11 rounded-2xl flex flex-col items-center justify-center transition-all group"
                        title="Insert Shapes & Badges">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    <span class="text-[8px] font-bold mt-0.5">Shapes</span>
                </button>

                <!-- Themes Tab -->
                <button type="button" 
                        @click="toggleDockTab('templates')" 
                        :class="desktopDockOpen && activeSidebarTab === 'templates' ? 'bg-gradient-to-b from-violet-600 to-indigo-600 text-white shadow-lg shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-white'" 
                        class="w-11 h-11 rounded-2xl flex flex-col items-center justify-center transition-all group"
                        title="Campus Ready Themes">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span class="text-[8px] font-bold mt-0.5">Themes</span>
                </button>

                <!-- Layers Tab -->
                <button type="button" 
                        @click="toggleDockTab('layers')" 
                        :class="desktopDockOpen && activeSidebarTab === 'layers' ? 'bg-gradient-to-b from-violet-600 to-indigo-600 text-white shadow-lg shadow-violet-600/30' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-white'" 
                        class="w-11 h-11 rounded-2xl flex flex-col items-center justify-center transition-all relative group"
                        title="Canvas Layers">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                    <span x-show="layersList.length > 0" class="absolute top-1 right-1 px-1 rounded-full bg-violet-600 text-white text-[8px] font-black" x-text="layersList.length"></span>
                    <span class="text-[8px] font-bold mt-0.5">Layers</span>
                </button>
            </div>

            <!-- Slide-out Flyout Drawer Panel -->
            <div x-show="desktopDockOpen" 
                 x-transition:enter="transition ease-out duration-250 transform" 
                 x-transition:enter-start="-translate-x-full opacity-0" 
                 x-transition:enter-end="translate-x-0 opacity-100" 
                 x-transition:leave="transition ease-in duration-200 transform" 
                 x-transition:leave-start="translate-x-0 opacity-100" 
                 x-transition:leave-end="-translate-x-full opacity-0" 
                 class="w-80 bg-white/95 dark:bg-[#0B0F17]/95 backdrop-blur-2xl border-r border-slate-200/80 dark:border-white/10 flex flex-col shrink-0 z-10 transition-all shadow-2xl h-full">
                
                <!-- Drawer Header with Tab Title and Close (✕) -->
                <div class="px-4 py-3 border-b border-slate-200/80 dark:border-white/10 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-800 dark:text-white">
                        <span x-show="activeSidebarTab === 'upload'">🎨 Upload & Media</span>
                        <span x-show="activeSidebarTab === 'text'">✍️ Typography</span>
                        <span x-show="activeSidebarTab === 'shapes'">🔷 Shapes & Badges</span>
                        <span x-show="activeSidebarTab === 'templates'">✨ Campus Themes</span>
                        <span x-show="activeSidebarTab === 'layers'">📚 Canvas Layers</span>
                    </div>
                    <button type="button" 
                            @click="desktopDockOpen = false; $nextTick(() => calcResponsiveScale())" 
                            class="p-1 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition" 
                            title="Collapse Drawer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Drawer Content -->
                <div class="flex-1 overflow-y-auto studio-scroll p-4 space-y-4">
                    @include('editor.partials.tab-content')
                </div>
            </div>

        </div>

        <!-- CENTER: CREATIVE VIRTUAL STUDIO STAGE -->
        <div class="flex-1 bg-slate-100/60 dark:bg-[#07090E] flex flex-col relative overflow-hidden transition-colors pb-14 lg:pb-0"
             id="stage-viewport">
            <!-- Shared Reactive SVG Pattern Definitions for all 5 Garments & All-Sections Board -->
            <svg class="w-0 h-0 absolute pointer-events-none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="cdHexPat" width="24" height="41.569" patternUnits="userSpaceOnUse" patternTransform="scale(0.85)">
                        <path d="M12,0 L24,6.928 L24,20.785 L12,27.713 L0,20.785 L0,6.928 Z" fill="none" :stroke="jerseyAccentColor" stroke-width="1.5" opacity="0.48"/>
                        <path d="M0,41.569 L12,34.641 L24,41.569" fill="none" :stroke="jerseyAccentColor" stroke-width="1.5" opacity="0.48"/>
                    </pattern>
                    <pattern id="cdShardsPat" width="80" height="80" patternUnits="userSpaceOnUse">
                        <polygon points="0,0 40,20 20,60" :fill="jerseyAccentColor" opacity="0.20"/>
                        <polygon points="40,20 80,0 80,45" fill="#000000" opacity="0.16"/>
                        <polygon points="20,60 60,40 80,80 0,80" :fill="jerseyAccentColor" opacity="0.12"/>
                        <polygon points="40,20 60,40 20,60" fill="#FFFFFF" opacity="0.09"/>
                    </pattern>
                    <pattern id="cdWebPat" width="90" height="90" patternUnits="userSpaceOnUse">
                        <path d="M0,20 L35,5 L70,30 L90,15 M15,0 L40,45 L10,85 M40,45 L85,60 L60,90 M35,5 L40,45" fill="none" :stroke="jerseyAccentColor" stroke-width="1.6" opacity="0.45"/>
                        <polygon points="35,5 70,30 40,45" :fill="jerseyAccentColor" opacity="0.12"/>
                    </pattern>
                    <pattern id="cdCamoPat" width="110" height="110" patternUnits="userSpaceOnUse">
                        <path d="M10,20 C30,5 50,25 42,48 C30,62 5,50 10,20 Z" :fill="jerseyAccentColor" opacity="0.30"/>
                        <path d="M65,10 C90,15 100,45 80,60 C60,65 55,35 65,10 Z" fill="#000000" opacity="0.28"/>
                        <path d="M25,75 C50,62 75,80 65,102 C42,108 18,95 25,75 Z" :fill="jerseyAccentColor" opacity="0.22"/>
                    </pattern>
                    <pattern id="cdCircuitPat" width="100" height="100" patternUnits="userSpaceOnUse">
                        <path d="M0,25 H32 L48,42 H80 M20,80 H55 L72,62 H100 M48,0 V20" fill="none" :stroke="jerseyAccentColor" stroke-width="1.8" opacity="0.48"/>
                        <circle cx="80" cy="42" r="3" :fill="jerseyAccentColor" opacity="0.7"/>
                        <circle cx="20" cy="80" r="3" :fill="jerseyAccentColor" opacity="0.7"/>
                    </pattern>
                    <linearGradient id="cdSpeedGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" :stop-color="jerseyAccentColor" stop-opacity="0.92" />
                        <stop offset="100%" :stop-color="jerseyAccentColor" stop-opacity="0.16" />
                    </linearGradient>
                </defs>
            </svg>
            
            <!-- Ambient Spotlight Glows behind garment -->
            <div class="absolute inset-0 studio-glow-violet pointer-events-none"></div>
            <div class="absolute inset-0 studio-glow-cyan pointer-events-none"></div>

            <!-- Subtle Studio Matrix Background Grid -->
            <div class="absolute inset-0 bg-[radial-gradient(rgba(100,116,139,0.18)_1.2px,transparent_1.2px)] dark:bg-[radial-gradient(rgba(255,255,255,0.06)_1.2px,transparent_1.2px)] [background-size:28px_28px] pointer-events-none"></div>

            <!-- Warning Banner: Artwork Outside Print Area -->
            <div x-show="!isWithinBounds" 
                 x-transition:enter="transition ease-out duration-200" 
                 x-transition:enter-start="-translate-y-4 opacity-0" 
                 x-transition:enter-end="translate-y-0 opacity-100" 
                 class="absolute top-3 left-4 right-4 z-30 p-3 rounded-2xl bg-rose-500/15 dark:bg-rose-500/20 border border-rose-500/50 backdrop-blur-xl text-rose-700 dark:text-rose-200 text-xs flex items-center justify-between shadow-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-500 shrink-0 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-[11px] sm:text-xs font-semibold"><strong>Warning:</strong> Artwork elements extend outside the printable area and will be clipped during manufacture.</span>
                </div>
                <button type="button" @click="fitArtworkWithinBounds()" class="px-3 py-1 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-[11px] font-black shadow-md transition shrink-0 ml-2">
                    Auto-Fit Inside
                </button>
            </div>

            <!-- ALL-SECTIONS PRODUCTION PATTERN BOARD (Front, Back, Left/Right Sleeves, Collar + Assembled Mockups) -->
            <div x-show="activeView === 'all_sections'" x-cloak
                 class="flex-1 overflow-y-auto studio-scroll p-3 sm:p-5 relative z-10">
                <div class="max-w-6xl mx-auto space-y-4">
                    <!-- Board Header & Quick Actions -->
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-white/10 shadow-xl flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded-lg bg-amber-500/20 text-amber-600 dark:text-amber-300 border border-amber-500/30 text-[10px] font-black uppercase">Cut &amp; Sew Pattern Sheet</span>
                                <h2 class="text-sm sm:text-base font-black text-slate-900 dark:text-white" x-text="designTitle || 'Custom Campus Apparel'"></h2>
                            </div>
                            <div class="text-[11px] font-mono text-cyan-600 dark:text-cyan-400 mt-0.5 flex flex-wrap items-center gap-2">
                                <span x-text="'Primary: ' + cmykLabel(productColor).formatted"></span>
                                <span x-show="colorMode === 'gradient'" x-text="'• Gradient End: ' + cmykLabel(productColorSecondary).short"></span>
                                <span x-text="'• Accent: ' + cmykLabel(jerseyAccentColor).short"></span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="switchView('front')" class="px-2.5 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold shadow transition">Edit Front</button>
                            <button type="button" @click="switchView('back')" class="px-2.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow transition">Edit Back</button>
                            <button type="button" @click="switchView('left_sleeve')" class="px-2.5 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold shadow transition">Edit L Sleeve</button>
                            <button type="button" @click="switchView('right_sleeve')" class="px-2.5 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold shadow transition">Edit R Sleeve</button>
                            <button type="button" @click="exportAllSectionsPNG()" class="px-3 py-1.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold shadow transition">⬇ Sheet PNG</button>
                            <button type="button" @click="exportAI()" class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-black shadow transition">⬇ .AI Print File</button>
                        </div>
                    </div>

                    <!-- Main Grid: Flat Cut Panels Left (8 cols) + Assembled Mockups & CMYK Table Right (4 cols) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                        <!-- LEFT: Cut Panels -->
                        <div class="lg:col-span-8 bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-white/10 rounded-3xl p-4 shadow-xl space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- 01. Front Bodice Panel -->
                                <div @click="switchView('front')" class="cursor-pointer group p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 hover:border-violet-500 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-violet-600 dark:text-violet-400">01. Front Body Panel (21&quot;&times;29&quot;)</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-violet-500/15 text-violet-500 font-bold group-hover:bg-violet-600 group-hover:text-white transition">Click to Edit</span>
                                    </div>
                                    <div class="relative aspect-[3/4] max-h-80 mx-auto flex items-center justify-center">
                                        <svg class="w-full h-full drop-shadow-lg" viewBox="0 0 300 365" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <linearGradient id="sheetPanelGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                                    <stop offset="0%" :stop-color="productColor"/>
                                                    <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor"/>
                                                </linearGradient>
                                                <clipPath id="sheetFrontClip">
                                                    <path d="M95,4 L150,56 L205,4 L285,28 L285,358 L15,358 L15,28 Z"/>
                                                </clipPath>
                                                <pattern id="sheetHexPat" width="20" height="34" patternUnits="userSpaceOnUse">
                                                    <path d="M10,0 L20,6 L20,18 L10,24 L0,18 L0,6 Z" fill="none" :stroke="jerseyAccentColor" stroke-width="1.2" opacity="0.45"/>
                                                </pattern>
                                            </defs>
                                            <g clip-path="url(#sheetFrontClip)">
                                                <rect x="0" y="0" width="300" height="365" fill="url(#sheetPanelGrad)"/>
                                                <g x-show="jerseyPattern === 'diagonal_slash'"><line x1="15" y1="310" x2="285" y2="95" :stroke="jerseyAccentColor" stroke-width="16" opacity="0.85"/><line x1="35" y1="348" x2="285" y2="155" :stroke="jerseyAccentColor" stroke-width="7" opacity="0.65"/></g>
                                                <g x-show="jerseyPattern === 'cyber_stripes'"><path d="M25,40 L225,360" :stroke="jerseyAccentColor" stroke-width="24" opacity="0.45"/><path d="M68,25 L268,345" :stroke="jerseyAccentColor" stroke-width="10" opacity="0.65"/></g>
                                                <g x-show="jerseyPattern === 'geometric_shards'"><polygon points="0,0 140,90 40,220" :fill="jerseyAccentColor" opacity="0.18"/><polygon points="140,90 300,10 270,180" fill="#000000" opacity="0.16"/><polygon points="40,220 220,160 300,365 0,365" :fill="jerseyAccentColor" opacity="0.14"/></g>
                                                <g x-show="jerseyPattern === 'side_panels'"><rect x="15" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/><rect x="261" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/></g>
                                                <g x-show="jerseyPattern === 'polygonal_web'"><path d="M15,80 L110,45 L210,120 L285,75 M110,45 L140,210 L20,330 M140,210 L270,285" fill="none" :stroke="jerseyAccentColor" stroke-width="1.8" opacity="0.45"/></g>
                                                <g x-show="jerseyPattern === 'camo_splash'"><path d="M25,110 C80,65 130,115 110,175 C70,210 20,180 25,110 Z" :fill="jerseyAccentColor" opacity="0.3"/><path d="M180,60 C240,80 265,150 220,210 C170,225 160,120 180,60 Z" fill="#000000" opacity="0.28"/></g>
                                                <g x-show="jerseyPattern === 'halftone_v'"><polygon points="30,70 150,190 270,70 270,115 150,235 30,115" :fill="jerseyAccentColor" opacity="0.28"/></g>
                                                <g x-show="jerseyPattern === 'hex_mesh'"><rect x="15" y="0" width="270" height="365" fill="url(#sheetHexPat)"/></g>
                                                <g x-show="jerseyPattern === 'varsity_split'"><rect x="150" y="0" width="150" height="365" :fill="jerseyAccentColor" opacity="0.5"/></g>
                                                <g x-show="jerseyPattern === 'chevron_rise'" fill="none" :stroke="jerseyAccentColor" stroke-width="9" opacity="0.8"><polyline points="55,215 150,155 245,215"/><polyline points="45,280 150,220 255,280"/></g>
                                                <g x-show="jerseyPattern === 'retro_hoops'"><rect x="15" y="135" width="270" height="24" :fill="jerseyAccentColor" opacity="0.82"/></g>
                                                <g x-show="jerseyPattern === 'minimal_crest'" fill="none"><rect x="42" y="60" width="216" height="260" rx="16" :stroke="jerseyAccentColor" stroke-width="2" stroke-dasharray="8 5" opacity="0.48"/></g>
                                                <g x-show="jerseyPattern === 'circuit'"><rect x="15" y="0" width="270" height="365" fill="url(#cdCircuitPat)"/></g>
                                            </g>
                                            <path d="M95,4 L150,56 L205,4 L285,28 L285,358 L15,358 L15,28 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3"/>
                                            <path d="M95,4 L150,56 L205,4" fill="none" :stroke="collarColor" stroke-width="5" stroke-linecap="round"/>
                                        </svg>
                                        <img x-show="sheetFrontPreview" :src="sheetFrontPreview" alt="Front Artwork Overlay" class="absolute inset-0 w-[68%] h-[76%] m-auto object-contain pointer-events-none">
                                    </div>
                                </div>

                                <!-- 02. Back Bodice Panel -->
                                <div @click="switchView('back')" class="cursor-pointer group p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 hover:border-emerald-500 transition">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400">02. Back Body Panel (21&quot;&times;29&quot;)</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-500 font-bold group-hover:bg-emerald-600 group-hover:text-white transition">Click to Edit</span>
                                    </div>
                                    <div class="relative aspect-[3/4] max-h-80 mx-auto flex items-center justify-center">
                                        <svg class="w-full h-full drop-shadow-lg" viewBox="0 0 300 365" xmlns="http://www.w3.org/2000/svg">
                                            <defs>
                                                <clipPath id="sheetBackClip">
                                                    <path d="M95,4 C120,24 180,24 205,4 L285,28 L285,358 L15,358 L15,28 Z"/>
                                                </clipPath>
                                            </defs>
                                            <g clip-path="url(#sheetBackClip)">
                                                <rect x="0" y="0" width="300" height="365" fill="url(#sheetPanelGrad)"/>
                                                <g x-show="jerseyPattern === 'diagonal_slash'"><line x1="15" y1="310" x2="285" y2="95" :stroke="jerseyAccentColor" stroke-width="16" opacity="0.85"/><line x1="35" y1="348" x2="285" y2="155" :stroke="jerseyAccentColor" stroke-width="7" opacity="0.65"/></g>
                                                <g x-show="jerseyPattern === 'cyber_stripes'"><path d="M25,40 L225,360" :stroke="jerseyAccentColor" stroke-width="24" opacity="0.45"/><path d="M68,25 L268,345" :stroke="jerseyAccentColor" stroke-width="10" opacity="0.65"/></g>
                                                <g x-show="jerseyPattern === 'geometric_shards'"><polygon points="0,0 140,90 40,220" :fill="jerseyAccentColor" opacity="0.18"/><polygon points="140,90 300,10 270,180" fill="#000000" opacity="0.16"/><polygon points="40,220 220,160 300,365 0,365" :fill="jerseyAccentColor" opacity="0.14"/></g>
                                                <g x-show="jerseyPattern === 'side_panels'"><rect x="15" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/><rect x="261" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/></g>
                                                <g x-show="jerseyPattern === 'polygonal_web'"><path d="M15,80 L110,45 L210,120 L285,75 M110,45 L140,210 L20,330 M140,210 L270,285" fill="none" :stroke="jerseyAccentColor" stroke-width="1.8" opacity="0.45"/></g>
                                                <g x-show="jerseyPattern === 'camo_splash'"><path d="M25,110 C80,65 130,115 110,175 C70,210 20,180 25,110 Z" :fill="jerseyAccentColor" opacity="0.3"/><path d="M180,60 C240,80 265,150 220,210 C170,225 160,120 180,60 Z" fill="#000000" opacity="0.28"/></g>
                                                <g x-show="jerseyPattern === 'halftone_v'"><polygon points="30,70 150,190 270,70 270,115 150,235 30,115" :fill="jerseyAccentColor" opacity="0.28"/></g>
                                                <g x-show="jerseyPattern === 'hex_mesh'"><rect x="15" y="0" width="270" height="365" fill="url(#sheetHexPat)"/></g>
                                                <g x-show="jerseyPattern === 'varsity_split'"><rect x="150" y="0" width="150" height="365" :fill="jerseyAccentColor" opacity="0.5"/></g>
                                                <g x-show="jerseyPattern === 'chevron_rise'" fill="none" :stroke="jerseyAccentColor" stroke-width="9" opacity="0.8"><polyline points="55,215 150,155 245,215"/><polyline points="45,280 150,220 255,280"/></g>
                                                <g x-show="jerseyPattern === 'retro_hoops'"><rect x="15" y="135" width="270" height="24" :fill="jerseyAccentColor" opacity="0.82"/></g>
                                                <g x-show="jerseyPattern === 'minimal_crest'" fill="none"><rect x="42" y="60" width="216" height="260" rx="16" :stroke="jerseyAccentColor" stroke-width="2" stroke-dasharray="8 5" opacity="0.48"/></g>
                                                <g x-show="jerseyPattern === 'circuit'"><rect x="15" y="0" width="270" height="365" fill="url(#cdCircuitPat)"/></g>
                                            </g>
                                            <path d="M95,4 C120,24 180,24 205,4 L285,28 L285,358 L15,358 L15,28 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3"/>
                                            <path d="M95,4 C120,24 180,24 205,4" fill="none" :stroke="collarColor" stroke-width="5" stroke-linecap="round"/>
                                        </svg>
                                        <img x-show="sheetBackPreview" :src="sheetBackPreview" alt="Back Artwork Overlay" class="absolute inset-0 w-[68%] h-[76%] m-auto object-contain pointer-events-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Row: Left Sleeve, Right Sleeve (Interactive Click-to-Edit) & Collar Ribbing Strip -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div @click="switchView('left_sleeve')" class="cursor-pointer group p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 hover:border-cyan-500 transition relative">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-cyan-600 dark:text-cyan-400">03. Left Sleeve (14.5&quot;&times;9.5&quot;)</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-500 font-bold group-hover:bg-cyan-600 group-hover:text-white transition">+ Add / Edit Logo</span>
                                    </div>
                                    <div class="relative h-32 flex items-center justify-center">
                                        <svg class="w-full h-32" viewBox="0 0 280 140" xmlns="http://www.w3.org/2000/svg">
                                            <defs><clipPath id="slClipL"><path d="M18,110 C55,14 225,14 262,110 L248,134 L32,134 Z"/></clipPath></defs>
                                            <g clip-path="url(#slClipL)">
                                                <rect x="0" y="0" width="280" height="140" fill="url(#sheetPanelGrad)"/>
                                                <rect x="0" y="114" width="280" height="22" :fill="cuffColor"/>
                                                <g x-show="sleeveStripe"><line x1="90" y1="15" x2="190" y2="15" :stroke="jerseyAccentColor" stroke-width="6" stroke-linecap="round"/></g>
                                            </g>
                                            <path d="M18,110 C55,14 225,14 262,110 L248,134 L32,134 Z" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-dasharray="5 3"/>
                                            <text x="140" y="84" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle" x-text="sleeveText"></text>
                                        </svg>
                                        <img x-show="sheetLeftSleevePreview" :src="sheetLeftSleevePreview" alt="Left Sleeve Logo" class="absolute inset-0 w-[62%] h-[68%] m-auto object-contain pointer-events-none">
                                    </div>
                                </div>
                                <div @click="switchView('right_sleeve')" class="cursor-pointer group p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 hover:border-cyan-500 transition relative">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-cyan-600 dark:text-cyan-400">04. Right Sleeve (14.5&quot;&times;9.5&quot;)</span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-500 font-bold group-hover:bg-cyan-600 group-hover:text-white transition">+ Add / Edit Logo</span>
                                    </div>
                                    <div class="relative h-32 flex items-center justify-center">
                                        <svg class="w-full h-32" viewBox="0 0 280 140" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#slClipL)">
                                                <rect x="0" y="0" width="280" height="140" fill="url(#sheetPanelGrad)"/>
                                                <rect x="0" y="114" width="280" height="22" :fill="cuffColor"/>
                                                <g x-show="sleeveStripe"><line x1="90" y1="15" x2="190" y2="15" :stroke="jerseyAccentColor" stroke-width="6" stroke-linecap="round"/></g>
                                            </g>
                                            <path d="M18,110 C55,14 225,14 262,110 L248,134 L32,134 Z" fill="none" stroke="#94A3B8" stroke-width="1.8" stroke-dasharray="5 3"/>
                                            <text x="140" y="84" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle" x-text="sleeveText"></text>
                                        </svg>
                                        <img x-show="sheetRightSleevePreview" :src="sheetRightSleevePreview" alt="Right Sleeve Logo" class="absolute inset-0 w-[62%] h-[68%] m-auto object-contain pointer-events-none">
                                    </div>
                                </div>
                            </div>

                            <!-- 05. Collar Band Cut Strip -->
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-600 dark:text-amber-400">05. Collar / Neckband Ribbing Strip (20&quot;&times;1.5&quot;)</span>
                                    <span class="text-[10px] font-mono text-slate-400" x-text="collarStyle.toUpperCase() + ' • ' + cmykLabel(collarColor).short"></span>
                                </div>
                                <div class="h-8 rounded-lg border border-dashed border-slate-400/60 overflow-hidden relative" :style="'background-color:' + collarColor">
                                    <div class="absolute inset-x-0 bottom-1 h-1.5" :style="'background-color:' + jerseyAccentColor"></div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT: Live Assembled Front/Back Mockups + CMYK Ink Breakdown -->
                        <div class="lg:col-span-4 space-y-4">
                            <div class="bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-white/10 rounded-3xl p-4 shadow-xl space-y-3">
                                <div class="text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Live Assembled Mockups</div>
                                <div class="grid grid-cols-2 lg:grid-cols-1 gap-3">
                                    <div class="p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-center">
                                        <img x-show="sheetFrontMockup" :src="sheetFrontMockup" alt="Assembled Front" class="w-full max-h-48 object-contain mx-auto">
                                        <div class="text-[10px] font-black text-violet-600 dark:text-violet-400 mt-1">ASSEMBLED FRONT</div>
                                    </div>
                                    <div class="p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-center">
                                        <img x-show="sheetBackMockup" :src="sheetBackMockup" alt="Assembled Back" class="w-full max-h-48 object-contain mx-auto">
                                        <div class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 mt-1">ASSEMBLED BACK</div>
                                    </div>
                                </div>
                            </div>

                            <!-- CMYK Color Swatch Matrix -->
                            <div class="bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-white/10 rounded-3xl p-4 shadow-xl space-y-2.5">
                                <div class="text-[10px] font-black uppercase tracking-wider text-cyan-600 dark:text-cyan-400">CMYK Production Separation Spec</div>
                                <template x-for="sw in [
                                    { label: 'Body Primary', hex: productColor },
                                    { label: 'Body Gradient End', hex: colorMode === 'gradient' ? productColorSecondary : productColor },
                                    { label: 'Pattern & Trim Accent', hex: jerseyAccentColor },
                                    { label: 'Collar Neckband', hex: collarColor },
                                    { label: 'Sleeve Cuff', hex: cuffColor }
                                ]" :key="sw.label">
                                    <div class="flex items-center gap-2.5 p-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                                        <span class="w-6 h-6 rounded-lg border border-white/30 shadow-xs shrink-0" :style="'background-color:' + sw.hex"></span>
                                        <div class="min-w-0 flex-1">
                                            <div class="text-[10px] font-bold text-slate-800 dark:text-slate-200 truncate" x-text="sw.label"></div>
                                            <div class="text-[10px] font-mono text-cyan-600 dark:text-cyan-400 font-bold truncate" x-text="cmykLabel(sw.hex).formatted + ' • ' + sw.hex"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Mockup Canvas Stage (Auto-Scaled Responsively) -->
            <div x-show="activeView !== 'all_sections'" class="flex-1 flex items-center justify-center p-2 sm:p-4 md:p-6 overflow-hidden relative">
                
                <!-- Mockup Scaler Wrapper -->
                <div class="transition-transform duration-200 ease-out origin-center"
                     :style="`transform: scale(${effectiveScale}); transform-origin: center center;`">
                    
                    <div class="mockup-container shadow-[0_25px_60px_-15px_rgba(0,0,0,0.25)] dark:shadow-[0_25px_70px_-10px_rgba(0,0,0,0.8)] rounded-3xl relative" :class="'garment-' + garmentType">
                        
                        <!-- 0. DEDICATED SLEEVE / HAND EDITING SILHOUETTE (Left Sleeve / Right Sleeve) -->
                        <template x-if="activeView === 'left_sleeve' || activeView === 'right_sleeve'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="sleeveEditGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <clipPath id="sleeveEditClip">
                                        <path d="M40,420 C115,105 505,105 580,420 L542,505 L78,505 Z" />
                                    </clipPath>
                                </defs>
                                <g clip-path="url(#sleeveEditClip)">
                                    <rect x="0" y="100" width="620" height="420" fill="url(#sleeveEditGrad)" />
                                    @include('editor.partials.pattern-layers')
                                    <rect x="40" y="458" width="540" height="48" :fill="cuffColor" />
                                    <g x-show="sleeveStripe">
                                        <line x1="210" y1="168" x2="410" y2="168" :stroke="jerseyAccentColor" stroke-width="10" stroke-linecap="round" opacity="0.9" />
                                    </g>
                                </g>
                                <path d="M40,420 C115,105 505,105 580,420 L542,505 L78,505 Z" fill="none" stroke="#94A3B8" stroke-width="3" stroke-dasharray="8 5" />
                                <text x="310" y="96" font-family="'Space Grotesk', sans-serif" font-size="14" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="3"
                                      x-text="activeView === 'left_sleeve' ? 'LEFT SLEEVE PANEL • SPONSOR &amp; ORG LOGO ZONE' : 'RIGHT SLEEVE PANEL • SPONSOR &amp; ORG LOGO ZONE'"></text>
                                <text x="310" y="488" font-family="'Space Grotesk', sans-serif" font-size="13" font-weight="900" fill="#FFFFFF" opacity="0.92" text-anchor="middle" x-text="sleeveText"></text>
                            </svg>
                        </template>

                        <!-- 1. APEX PRO ESPORTS JERSEY SILHOUETTE -->
                        <template x-if="activeView !== 'left_sleeve' && activeView !== 'right_sleeve' && garmentType === 'jersey'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="jerseyBodyGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <radialGradient id="jerseyBodyRadial" cx="50%" cy="42%" r="60%">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </radialGradient>
                                    <clipPath id="jerseyBodyClip">
                                        <path d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" />
                                    </clipPath>
                                    <pattern id="jerseyHexPattern" width="24" height="41.569" patternUnits="userSpaceOnUse" patternTransform="scale(0.85)">
                                        <path d="M12,0 L24,6.928 L24,20.785 L12,27.713 L0,20.785 L0,6.928 Z" fill="none" :stroke="jerseyAccentColor" stroke-width="1.4" opacity="0.45"/>
                                        <path d="M0,41.569 L12,34.641 L24,41.569" fill="none" :stroke="jerseyAccentColor" stroke-width="1.4" opacity="0.45"/>
                                    </pattern>
                                    <pattern id="jerseyShardsPattern" width="80" height="80" patternUnits="userSpaceOnUse">
                                        <polygon points="0,0 40,20 20,60" :fill="jerseyAccentColor" opacity="0.16"/>
                                        <polygon points="40,20 80,0 80,45" fill="#000000" opacity="0.14"/>
                                        <polygon points="20,60 60,40 80,80 0,80" :fill="jerseyAccentColor" opacity="0.10"/>
                                        <polygon points="40,20 60,40 20,60" fill="#FFFFFF" opacity="0.08"/>
                                    </pattern>
                                    <pattern id="jerseyWebPattern" width="90" height="90" patternUnits="userSpaceOnUse">
                                        <path d="M0,20 L35,5 L70,30 L90,15 M15,0 L40,45 L10,85 M40,45 L85,60 L60,90 M35,5 L40,45" fill="none" :stroke="jerseyAccentColor" stroke-width="1.4" opacity="0.38"/>
                                        <polygon points="35,5 70,30 40,45" :fill="jerseyAccentColor" opacity="0.10"/>
                                    </pattern>
                                    <pattern id="jerseyCamoPattern" width="110" height="110" patternUnits="userSpaceOnUse">
                                        <path d="M10,20 C30,5 50,25 42,48 C30,62 5,50 10,20 Z" :fill="jerseyAccentColor" opacity="0.28"/>
                                        <path d="M65,10 C90,15 100,45 80,60 C60,65 55,35 65,10 Z" fill="#000000" opacity="0.28"/>
                                        <path d="M25,75 C50,62 75,80 65,102 C42,108 18,95 25,75 Z" :fill="jerseyAccentColor" opacity="0.20"/>
                                        <circle cx="92" cy="88" r="14" fill="#FFFFFF" opacity="0.08"/>
                                    </pattern>
                                    <linearGradient id="jerseyShade" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                                        <stop offset="60%" stop-color="#000000" stop-opacity="0" />
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.28" />
                                    </linearGradient>
                                    <linearGradient id="speedStripeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" :stop-color="jerseyAccentColor" stop-opacity="0.92" />
                                        <stop offset="100%" :stop-color="jerseyAccentColor" stop-opacity="0.12" />
                                    </linearGradient>
                                </defs>
                                <path :fill="getBodyFill('jersey')" d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" stroke="#334155" stroke-width="2.5" />
                                <path fill="url(#jerseyShade)" d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" />

                                <g clip-path="url(#jerseyBodyClip)">
                                    @include('editor.partials.pattern-layers')
                                </g>

                                <path d="M190,68 C210,110 205,170 175,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />
                                <path d="M430,68 C410,110 415,170 445,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />
                                <path d="M175,230 C195,260 200,320 200,650 L175,650 Z" fill="rgba(0,0,0,0.32)" stroke="#475569" stroke-width="1.5" />
                                <path d="M445,230 C425,260 420,320 420,650 L445,650 Z" fill="rgba(0,0,0,0.32)" stroke="#475569" stroke-width="1.5" />
                                <g x-show="sleeveStripe">
                                    <line x1="190" y1="74" x2="80" y2="128" :stroke="jerseyAccentColor" stroke-width="5" stroke-linecap="round" opacity="0.85" />
                                    <line x1="430" y1="74" x2="540" y2="128" :stroke="jerseyAccentColor" stroke-width="5" stroke-linecap="round" opacity="0.85" />
                                </g>
                                <line x1="42" y1="140" x2="115" y2="265" :stroke="cuffColor" stroke-width="9" stroke-linecap="round" />
                                <line x1="578" y1="140" x2="505" y2="265" :stroke="cuffColor" stroke-width="9" stroke-linecap="round" />
                                <text x="96" y="185" transform="rotate(-24 96 185)" font-family="'Space Grotesk', sans-serif" font-size="11" font-weight="900" fill="#FFFFFF" opacity="0.9" text-anchor="middle" x-text="sleeveText"></text>
                                <text x="524" y="185" transform="rotate(24 524 185)" font-family="'Space Grotesk', sans-serif" font-size="11" font-weight="900" fill="#FFFFFF" opacity="0.9" text-anchor="middle" x-text="sleeveText"></text>

                                <g x-show="activeView === 'front'">
                                    <g x-show="collarStyle === 'vneck'">
                                        <path d="M260,112 L360,112 L310,172 Z" :fill="collarColor" stroke="#64748B" stroke-width="2.5" />
                                        <path d="M264,112 L310,165 L356,112" :stroke="jerseyAccentColor" stroke-width="4.5" fill="none" stroke-linecap="round" />
                                        <path d="M272,112 L310,154 L348,112" stroke="#FFFFFF" stroke-width="1.5" fill="none" opacity="0.6" />
                                    </g>
                                    <g x-show="collarStyle === 'crew'">
                                        <path d="M248,100 C275,152 345,152 372,100 C345,124 275,124 248,100 Z" :fill="collarColor" stroke="#64748B" stroke-width="2.5" />
                                        <path d="M254,104 C280,145 340,145 366,104" :stroke="jerseyAccentColor" stroke-width="3.5" fill="none" stroke-linecap="round" />
                                    </g>
                                    <g x-show="collarStyle === 'mandarin'">
                                        <path d="M252,92 L368,92 L356,128 L264,128 Z" :fill="collarColor" stroke="#64748B" stroke-width="2.5" />
                                        <line x1="258" y1="108" x2="362" y2="108" :stroke="jerseyAccentColor" stroke-width="3" />
                                    </g>
                                </g>
                                <g x-show="activeView === 'back'">
                                    <path d="M255,108 C280,128 340,128 365,108 C345,120 275,120 255,108 Z" fill="#0B132B" stroke="#64748B" stroke-width="2.5" />
                                    <line x1="220" y1="175" x2="400" y2="175" stroke="#38BDF8" stroke-dasharray="6 4" stroke-width="1.5" opacity="0.4" />
                                    <text x="310" y="195" font-family="'Space Grotesk', sans-serif" font-size="10" font-weight="bold" fill="#64748B" text-anchor="middle" letter-spacing="4">PLAYER NAME AREA</text>
                                </g>

                                <g transform="translate(182, 608)">
                                    <rect width="45" height="32" rx="3" fill="#0F172A" stroke="#38BDF8" stroke-width="1" />
                                    <text x="22.5" y="11" font-family="'Space Grotesk', sans-serif" font-size="6" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="1">AERO-TECH</text>
                                    <text x="22.5" y="20" font-family="'Space Grotesk', sans-serif" font-size="5" font-weight="bold" fill="#E2E8F0" text-anchor="middle" letter-spacing="0.5">CAMPUS PRO</text>
                                    <text x="22.5" y="28" font-family="'Courier New', monospace" font-size="5" fill="#64748B" text-anchor="middle">SPEC-2026</text>
                                </g>
                            </svg>
                        </template>

                        <!-- 2. CAMPUS CANVAS MINIMALIST TOTE (BAG) SILHOUETTE -->
                        <template x-if="activeView !== 'left_sleeve' && activeView !== 'right_sleeve' && garmentType === 'bag'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="bagBodyGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <radialGradient id="bagBodyRadial" cx="50%" cy="48%" r="60%">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </radialGradient>
                                    <clipPath id="bagBodyClip">
                                        <path d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" />
                                    </clipPath>
                                    <linearGradient id="canvasShade" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.22" />
                                    </linearGradient>
                                </defs>
                                <path d="M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215" fill="none" stroke="#1E293B" stroke-width="22" stroke-linecap="round" />
                                <path d="M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215" fill="none" stroke="#475569" stroke-width="14" stroke-linecap="round" />
                                <path :fill="getBodyFill('bag')" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" stroke="#334155" stroke-width="3" />
                                <path fill="url(#canvasShade)" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" />
                                <g clip-path="url(#bagBodyClip)">
                                    @include('editor.partials.pattern-layers')
                                </g>
                                <rect x="120" y="200" width="380" height="28" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="1.5" />
                                <line x1="120" y1="228" x2="500" y2="228" stroke="rgba(255,255,255,0.18)" stroke-width="2" />
                                <g stroke="#94A3B8" stroke-width="1.5" fill="none">
                                    <rect x="218" y="202" width="24" height="24" rx="2" fill="rgba(0,0,0,0.2)" />
                                    <line x1="218" y1="202" x2="242" y2="226" />
                                    <line x1="242" y1="202" x2="218" y2="226" />
                                    <rect x="378" y="202" width="24" height="24" rx="2" fill="rgba(0,0,0,0.2)" />
                                    <line x1="378" y1="202" x2="402" y2="226" />
                                    <line x1="402" y1="202" x2="378" y2="226" />
                                </g>
                                <line x1="145" y1="228" x2="160" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                                <line x1="475" y1="228" x2="460" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                                <line x1="160" y1="640" x2="460" y2="640" stroke="rgba(0,0,0,0.3)" stroke-width="2" />
                            </svg>
                        </template>

                        <!-- 3. AERODROP HEAVYWEIGHT HOODIE SILHOUETTE -->
                        <template x-if="activeView !== 'left_sleeve' && activeView !== 'right_sleeve' && garmentType === 'hoodie'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="hoodieBodyGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <radialGradient id="hoodieBodyRadial" cx="50%" cy="42%" r="60%">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </radialGradient>
                                    <clipPath id="hoodieBodyClip">
                                        <path d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" />
                                    </clipPath>
                                    <linearGradient id="hoodieShade" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.25" />
                                    </linearGradient>
                                    <linearGradient id="agletGrad" x1="0" y1="0" x2="1" y2="0">
                                        <stop offset="0%" stop-color="#94A3B8" />
                                        <stop offset="50%" stop-color="#F1F5F9" />
                                        <stop offset="100%" stop-color="#64748B" />
                                    </linearGradient>
                                </defs>
                                <path :fill="getBodyFill('hoodie')" d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" stroke="#334155" stroke-width="2.5" />
                                <path fill="url(#hoodieShade)" d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" />
                                <g clip-path="url(#hoodieBodyClip)">
                                    @include('editor.partials.pattern-layers')
                                </g>
                                <path d="M190,82 C200,10 420,10 430,82 C390,52 230,52 190,82 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="2" />
                                <path d="M205,78 C215,22 405,22 415,78 C380,62 240,62 205,78 Z" :fill="getBodyFill('hoodie')" />
                                <line x1="160" y1="210" x2="160" y2="375" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                                <line x1="460" y1="210" x2="460" y2="375" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                                <rect x="500" y="380" width="30" height="28" rx="3" transform="rotate(-30 500 380)" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                                <rect x="90" y="395" width="30" height="28" rx="3" transform="rotate(30 90 395)" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />

                                <g x-show="activeView === 'front'">
                                    <circle cx="282" cy="100" r="4" fill="#0F172A" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="338" cy="100" r="4" fill="#0F172A" stroke="#94A3B8" stroke-width="1.5" />
                                    <path d="M282,104 C280,150 275,190 272,240" fill="none" stroke="#E2E8F0" stroke-width="4.5" stroke-linecap="round" />
                                    <rect x="269.5" y="240" width="5" height="15" rx="1.5" fill="url(#agletGrad)" stroke="#475569" stroke-width="0.5" />
                                    <path d="M338,104 C340,150 345,190 348,240" fill="none" stroke="#E2E8F0" stroke-width="4.5" stroke-linecap="round" />
                                    <rect x="345.5" y="240" width="5" height="15" rx="1.5" fill="url(#agletGrad)" stroke="#475569" stroke-width="0.5" />
                                    <path d="M210,470 L410,470 L445,605 L175,605 Z" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="2" />
                                    <line x1="210" y1="470" x2="175" y2="605" stroke="rgba(255,255,255,0.18)" stroke-width="2.5" />
                                    <line x1="410" y1="470" x2="445" y2="605" stroke="rgba(255,255,255,0.18)" stroke-width="2.5" />
                                    <line x1="210" y1="470" x2="410" y2="470" stroke="rgba(0,0,0,0.35)" stroke-width="2.5" />
                                </g>

                                <g x-show="activeView === 'back'">
                                    <path d="M220,85 C250,150 370,150 400,85 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                </g>

                                <rect x="160" y="615" width="300" height="35" fill="rgba(0,0,0,0.28)" stroke="#475569" stroke-width="1.5" />
                                <line x1="160" y1="615" x2="460" y2="615" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" />
                            </svg>
                        </template>

                        <!-- 4. QUANTUM BOXY-FIT T-SHIRT SILHOUETTE -->
                        <template x-if="activeView !== 'left_sleeve' && activeView !== 'right_sleeve' && garmentType === 'tshirt'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="tshirtBodyGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <radialGradient id="tshirtBodyRadial" cx="50%" cy="42%" r="60%">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </radialGradient>
                                    <clipPath id="tshirtBodyClip">
                                        <path d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" />
                                    </clipPath>
                                    <linearGradient id="teeShade" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.22" />
                                    </linearGradient>
                                </defs>
                                <path :fill="getBodyFill('tshirt')" d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" stroke="#334155" stroke-width="2.5" />
                                <path fill="url(#teeShade)" d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" />
                                <g clip-path="url(#tshirtBodyClip)">
                                    @include('editor.partials.pattern-layers')
                                </g>
                                <g x-show="activeView === 'front'">
                                    <path d="M195,65 C225,115 395,115 425,65 C395,95 225,95 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                    <path d="M210,75 C240,118 380,118 410,75" :stroke="jerseyAccentColor" stroke-width="2" fill="none" opacity="0.55" />
                                </g>
                                <g x-show="activeView === 'back'">
                                    <path d="M195,65 C225,85 395,85 425,65 C395,78 225,78 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                    <line x1="220" y1="120" x2="400" y2="120" stroke="rgba(255,255,255,0.12)" stroke-dasharray="4 4" stroke-width="1.5" />
                                </g>
                                <line x1="178" y1="235" x2="160" y2="125" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                                <line x1="442" y1="235" x2="460" y2="125" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                                <line x1="178" y1="628" x2="442" y2="628" stroke="rgba(0,0,0,0.22)" stroke-width="2" />
                                <line x1="178" y1="634" x2="442" y2="634" stroke="rgba(255,255,255,0.1)" stroke-width="1.5" />
                            </svg>
                        </template>

                        <!-- 5. HERITAGE 6-PANEL SNAPBACK (CAP) SILHOUETTE -->
                        <template x-if="activeView !== 'left_sleeve' && activeView !== 'right_sleeve' && garmentType === 'cap'">
                            <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="capBodyGrad" :x1="gradCoords.x1" :y1="gradCoords.y1" :x2="gradCoords.x2" :y2="gradCoords.y2">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </linearGradient>
                                    <radialGradient id="capBodyRadial" cx="50%" cy="40%" r="60%">
                                        <stop offset="0%" :stop-color="productColor" />
                                        <stop offset="100%" :stop-color="colorMode === 'gradient' ? productColorSecondary : productColor" />
                                    </radialGradient>
                                    <linearGradient id="capVisorShadow" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#000000" stop-opacity="0.4" />
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.1" />
                                    </linearGradient>
                                    <radialGradient id="capCrownGlow" cx="50%" cy="40%" r="60%">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12"/>
                                        <stop offset="100%" stop-color="#000000" stop-opacity="0.3"/>
                                    </radialGradient>
                                    <clipPath id="capBodyClip">
                                        <path d="M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z" />
                                    </clipPath>
                                </defs>
                                <path :fill="getBodyFill('cap')" d="M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z" stroke="#334155" stroke-width="2.5" />
                                <g clip-path="url(#capBodyClip)">
                                    @include('editor.partials.pattern-layers')
                                </g>
                                <path fill="url(#capCrownGlow)" d="M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z" />
                                <line x1="310" y1="135" x2="310" y2="420" stroke="#475569" stroke-width="2" />
                                <path d="M310,135 C260,215 220,320 200,420" stroke="#475569" stroke-width="1.8" />
                                <path d="M310,135 C360,215 400,320 420,420" stroke="#475569" stroke-width="1.8" />
                                <circle cx="250" cy="250" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                                <circle cx="370" cy="250" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                                <circle cx="215" cy="330" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                                <circle cx="405" cy="330" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                                <ellipse cx="310" cy="135" rx="14" ry="9" :fill="jerseyAccentColor" stroke="#64748B" stroke-width="2" />
                                <ellipse cx="310" cy="134" rx="10" ry="6" :fill="getBodyFill('cap')" />

                                <g x-show="activeView === 'front'">
                                    <path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" :fill="getBodyFill('cap')" stroke="#334155" stroke-width="2.5" />
                                    <path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" fill="url(#capVisorShadow)" />
                                    <path d="M165,428 C195,490 425,490 455,428" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M175,438 C205,495 415,495 445,438" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M185,448 C215,500 405,500 435,448" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M195,458 C225,505 395,505 425,458" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                </g>

                                <g x-show="activeView === 'back'">
                                    <path d="M235,420 C250,360 370,360 385,420 Z" fill="#0B132B" stroke="#475569" stroke-width="2" />
                                    <path d="M245,420 C258,375 362,375 375,420" fill="none" stroke="#64748B" stroke-width="3" />
                                    <rect x="235" y="405" width="150" height="20" rx="4" fill="#1E293B" stroke="#475569" stroke-width="1.5" />
                                    <circle cx="255" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="273" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="291" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="310" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="328" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="346" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="365" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                </g>
                            </svg>
                        </template>

                        <!-- Dashed Printable Area Boundary Box with Laser Corner Accents -->
                        <div class="printable-boundary" :class="{'boundary-warning': !isWithinBounds}">
                            <div class="absolute -top-7 left-1/2 -translate-x-1/2 px-3 py-0.5 rounded-full text-[9px] font-black tracking-wide uppercase bg-white/95 dark:bg-slate-900/95 text-violet-700 dark:text-violet-300 border border-violet-500/40 whitespace-nowrap shadow-md pointer-events-none" x-text="getBoundaryLabel()">
                                Printable Area
                            </div>
                        </div>

                        <!-- Fabric.js Canvas Mount Point -->
                        <canvas id="fabric-canvas" width="360" height="460"></canvas>

                    </div>
                </div>

                <!-- Floating Mobile Quick-Action Pill for Selected Object -->
                <div x-show="selectedProps" 
                     x-transition:enter="transition ease-out duration-200" 
                     x-transition:enter-start="translate-y-6 opacity-0 scale-95" 
                     x-transition:enter-end="translate-y-0 opacity-100 scale-100" 
                     class="lg:hidden absolute bottom-16 left-1/2 -translate-x-1/2 z-25 flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-slate-200 dark:border-white/10 shadow-[0_10px_30px_rgba(0,0,0,0.3)]">
                    <span class="text-[10px] font-black text-violet-600 dark:text-violet-400 capitalize max-w-[85px] truncate" x-text="selectedProps ? selectedProps.name : ''"></span>
                    <div class="h-3.5 w-px bg-slate-200 dark:bg-slate-700"></div>
                    <button type="button" @click="openMobileSheet('props')" class="px-2.5 py-1 rounded-xl bg-violet-600 text-white text-[10px] font-black flex items-center gap-1 shadow-sm">
                        <span>Edit</span>
                    </button>
                    <button type="button" @click="centerArtwork()" title="Center Object" class="p-1.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                    </button>
                    <button type="button" @click="duplicateSelected()" title="Duplicate" class="p-1.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                    <button type="button" @click="deleteSelected()" title="Delete" class="p-1.5 rounded-xl text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>

            </div>

            <!-- Viewport Bottom Controls: Product Info & Zoom Controls -->
            <div class="h-11 border-t border-slate-200/80 dark:border-white/10 px-4 sm:px-6 flex items-center justify-between shrink-0 bg-white/70 dark:bg-slate-950/60 backdrop-blur-md z-20 transition-colors">
                <div class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 flex items-center gap-2 truncate">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0 animate-pulse"></span>
                    <span class="truncate">Product: <strong class="text-slate-900 dark:text-white">{{ $selectedProduct->name ?? 'Quantum Heavyweight Tee' }}</strong></span>
                    <span class="text-slate-300 dark:text-slate-700 hidden sm:inline">|</span>
                    <span class="capitalize hidden sm:inline font-medium" x-text="(activeView === 'all_sections' ? 'All Sections Pattern Sheet' : activeView + ' view') + ' active'"></span>
                    <span class="text-slate-300 dark:text-slate-700 hidden md:inline">|</span>
                    <span class="hidden md:inline font-mono text-[10px] font-bold text-cyan-600 dark:text-cyan-400" x-text="cmykLabel(productColor).formatted"></span>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Zoom Controls Capsule -->
                    <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-white/10 text-xs text-slate-600 dark:text-slate-400 shadow-inner">
                        <button type="button" @click="zoomOut()" title="Zoom Out" class="p-1 hover:text-slate-900 dark:hover:text-white rounded-lg transition hover:bg-white dark:hover:bg-slate-800">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                        </button>
                        <span class="px-2 font-mono text-[10px] sm:text-[11px] font-black" x-text="Math.round(zoomLevel * 100) + '%'">100%</span>
                        <button type="button" @click="zoomIn()" title="Zoom In" class="p-1 hover:text-slate-900 dark:hover:text-white rounded-lg transition hover:bg-white dark:hover:bg-slate-800">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        <button type="button" @click="resetZoom()" class="px-2 py-0.5 text-[10px] font-black hover:text-slate-900 dark:hover:text-white border-l border-slate-200 dark:border-slate-800 transition">
                            Fit
                        </button>
                    </div>

                    <!-- Inspector Toggle Button (Desktop) -->
                    <button type="button" 
                            @click="desktopRightOpen = !desktopRightOpen; $nextTick(() => calcResponsiveScale())" 
                            :title="desktopRightOpen ? 'Collapse Inspector' : 'Expand Inspector'" 
                            class="hidden lg:flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border border-slate-200/80 dark:border-white/10 text-[11px] font-bold transition-all shadow-sm"
                            :class="desktopRightOpen ? 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300' : 'bg-violet-600 text-white shadow-violet-600/30'">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        <span>Inspector</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- RIGHT: PRECISION INSPECTOR & PROPERTIES PANEL (Desktop) -->
        <div x-show="desktopRightOpen" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="translate-x-full opacity-0" 
             x-transition:enter-end="translate-x-0 opacity-100" 
             x-transition:leave="transition ease-in duration-150" 
             x-transition:leave-start="translate-x-0 opacity-100" 
             x-transition:leave-end="translate-x-full opacity-0" 
             class="hidden lg:flex w-80 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl border-l border-slate-200/80 dark:border-white/10 flex-col shrink-0 overflow-y-auto studio-scroll p-4 space-y-4 z-20 transition-all shadow-xl">
            @include('editor.partials.properties-content')
        </div>

    </div>

    <!-- ======================================================== -->
    <!-- 4. FLOATING MOBILE BOTTOM NAVIGATION DOCK (< 1024px) -->
    <!-- ======================================================== -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl border-t border-slate-200/80 dark:border-white/10 px-2 py-1.5 shadow-[0_-10px_25px_rgba(0,0,0,0.15)] flex items-center justify-around transition-colors">
        
        <!-- Tab 1: Add Elements -->
        <button type="button" @click="openMobileSheet('add')" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-2xl transition-all" :class="mobileSheetOpen && mobileTab === 'add' ? 'text-violet-600 dark:text-violet-400 font-black scale-105' : 'text-slate-600 dark:text-slate-400'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
            <span class="text-[10px] font-bold">Add</span>
        </button>

        <!-- Tab 2: Properties & Edit -->
        <button type="button" @click="openMobileSheet('props')" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-2xl transition-all relative" :class="mobileSheetOpen && mobileTab === 'props' ? 'text-violet-600 dark:text-violet-400 font-black scale-105' : 'text-slate-600 dark:text-slate-400'">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span x-show="selectedProps" class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-violet-600 animate-ping"></span>
            </div>
            <span class="text-[10px] font-bold">Edit</span>
        </button>

        <!-- Tab 3: Layers -->
        <button type="button" @click="openMobileSheet('layers')" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-2xl transition-all relative" :class="mobileSheetOpen && mobileTab === 'layers' ? 'text-violet-600 dark:text-violet-400 font-black scale-105' : 'text-slate-600 dark:text-slate-400'">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                <span x-show="layersList.length > 0" class="absolute -top-1 -right-2 px-1 rounded-full bg-violet-600 text-white text-[8px] font-black" x-text="layersList.length"></span>
            </div>
            <span class="text-[10px] font-bold">Layers</span>
        </button>

        <!-- Tab 4: Garment Specs -->
        <button type="button" @click="openMobileSheet('garment')" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-2xl transition-all" :class="mobileSheetOpen && mobileTab === 'garment' ? 'text-violet-600 dark:text-violet-400 font-black scale-105' : 'text-slate-600 dark:text-slate-400'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z"/></svg>
            <span class="text-[10px] font-bold">Garment</span>
        </button>

        <!-- Tab 5: Order & Cost -->
        <button type="button" @click="openMobileSheet('order')" class="flex flex-col items-center gap-0.5 py-1 px-3 rounded-2xl transition-all" :class="mobileSheetOpen && mobileTab === 'order' ? 'text-emerald-600 dark:text-emerald-400 font-black scale-105' : 'text-slate-600 dark:text-slate-400'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <span class="text-[10px] font-bold">Order</span>
        </button>

    </div>

    <!-- ======================================================== -->
    <!-- 5. MOBILE BOTTOM SHEET DRAWER (< 1024px) -->
    <!-- ======================================================== -->
    <div x-show="mobileSheetOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="lg:hidden fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-md"
         @click="closeMobileSheet()">
    </div>

    <div x-show="mobileSheetOpen"
         x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="lg:hidden fixed bottom-0 inset-x-0 z-50 bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-white/10 rounded-t-[32px] shadow-2xl flex flex-col max-h-[80vh] transition-colors">
        
        <!-- Drag Handle Indicator -->
        <div class="py-3 flex items-center justify-center cursor-pointer" @click="closeMobileSheet()">
            <div class="w-14 h-1.5 rounded-full bg-slate-300 dark:bg-slate-700"></div>
        </div>

        <!-- Sheet Header -->
        <div class="px-5 pb-3 border-b border-slate-100 dark:border-white/10 flex items-center justify-between">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                <span x-show="mobileTab === 'add'">🎨 Add Design Assets</span>
                <span x-show="mobileTab === 'props'">⚙️ Properties & Formatting</span>
                <span x-show="mobileTab === 'layers'">📚 Canvas Layers</span>
                <span x-show="mobileTab === 'garment'">👕 Garment & Color Specifications</span>
                <span x-show="mobileTab === 'order'">🛒 Order & Live Pricing</span>
            </h3>
            <button type="button" @click="closeMobileSheet()" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Sub-tabs when Mobile Tab is 'add' -->
        <template x-if="mobileTab === 'add'">
            <div class="grid grid-cols-4 p-1.5 bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-white/10 text-[11px] font-bold text-slate-500 dark:text-slate-400">
                <button type="button" @click="activeSidebarTab = 'upload'" :class="activeSidebarTab === 'upload' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl shadow font-black' : ''" class="py-1.5 text-center transition">Upload</button>
                <button type="button" @click="activeSidebarTab = 'text'" :class="activeSidebarTab === 'text' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl shadow font-black' : ''" class="py-1.5 text-center transition">Text</button>
                <button type="button" @click="activeSidebarTab = 'shapes'" :class="activeSidebarTab === 'shapes' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl shadow font-black' : ''" class="py-1.5 text-center transition">Shapes</button>
                <button type="button" @click="activeSidebarTab = 'templates'" :class="activeSidebarTab === 'templates' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl shadow font-black' : ''" class="py-1.5 text-center transition">Themes</button>
            </div>
        </template>

        <!-- Sheet Scrollable Content -->
        <div class="flex-1 overflow-y-auto studio-scroll p-4 space-y-4 pb-12">
            <template x-if="mobileTab === 'add'">
                <div>@include('editor.partials.tab-content')</div>
            </template>
            <template x-if="mobileTab === 'props'">
                <div>@include('editor.partials.properties-content')</div>
            </template>
            <template x-if="mobileTab === 'layers'">
                <div>@include('editor.partials.layers-content')</div>
            </template>
            <template x-if="mobileTab === 'garment'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Garment Silhouette</label>
                        <select x-model="garmentType" @change="switchGarmentType(garmentType)" class="w-full px-3 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-xs font-black text-slate-900 dark:text-white">
                            <option value="jersey">🎽 Apex Pro Esports Jersey</option>
                            <option value="bag">👜 Campus Minimalist Tote (Bag)</option>
                            <option value="tshirt">👕 Quantum Boxy Heavy Cotton Tee</option>
                            <option value="hoodie">🧥 AeroDrop Heavyweight Hoodie</option>
                            <option value="cap">🧢 Heritage 6-Panel Snapback Cap</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Garment View</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="switchView('front')" :class="activeView === 'front' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-black shadow-md' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300'" class="py-2.5 rounded-2xl border border-slate-200 dark:border-white/10 text-xs transition">
                                Front
                            </button>
                            <button type="button" @click="switchView('back')" :class="activeView === 'back' ? 'bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-black shadow-md' : 'bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300'" class="py-2.5 rounded-2xl border border-slate-200 dark:border-white/10 text-xs transition">
                                Back
                            </button>
                            <button type="button" @click="switchView('all_sections'); closeMobileSheet()" :class="activeView === 'all_sections' ? 'bg-gradient-to-r from-amber-500 to-orange-600 text-white font-black shadow-md' : 'bg-slate-100 dark:bg-slate-900 text-amber-600 dark:text-amber-400'" class="py-2.5 rounded-2xl border border-slate-200 dark:border-white/10 text-xs transition">
                                All Panels
                            </button>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Body Gradient & Colors</label>
                            <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-900 p-0.5 rounded-xl border border-slate-200 dark:border-white/10">
                                <button type="button" @click="colorMode = 'gradient'" :class="colorMode === 'gradient' ? 'bg-violet-600 text-white font-bold' : 'text-slate-500'" class="px-2.5 py-1 rounded-lg text-[10px] transition">Gradient</button>
                                <button type="button" @click="colorMode = 'solid'" :class="colorMode === 'solid' ? 'bg-violet-600 text-white font-bold' : 'text-slate-500'" class="px-2.5 py-1 rounded-lg text-[10px] transition">Solid</button>
                            </div>
                        </div>

                        <div x-show="colorMode === 'gradient'" class="space-y-2.5">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="g in gradientPresets" :key="g.id">
                                    <button type="button" @click="applyGradientPreset(g)" :class="productColor.toLowerCase() === g.c1.toLowerCase() && productColorSecondary.toLowerCase() === g.c2.toLowerCase() ? 'ring-2 ring-violet-500 scale-110' : 'opacity-85'" class="w-8 h-8 rounded-xl border border-white/30 shadow-sm transition" :style="`background: linear-gradient(135deg, ${g.c1}, ${g.c2});`" :title="g.name"></button>
                                </template>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="flex items-center gap-1.5 p-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-[10px] font-bold">
                                    <input type="color" x-model="productColor" @input="setProductColor($event.target.value)" class="w-5 h-5 rounded border-0 bg-transparent">
                                    <span>Start</span>
                                </label>
                                <label class="flex items-center gap-1.5 p-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-[10px] font-bold">
                                    <input type="color" x-model="productColorSecondary" class="w-5 h-5 rounded border-0 bg-transparent">
                                    <span>End</span>
                                </label>
                                <select x-model="gradientAngle" class="px-2 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-[10px] font-bold text-slate-900 dark:text-white">
                                    <option value="vertical">↓ Vertical</option>
                                    <option value="diagonal">↘ Diagonal</option>
                                    <option value="horizontal">→ Horizontal</option>
                                    <option value="radial">◎ Radial</option>
                                </select>
                            </div>
                        </div>

                        <div x-show="colorMode === 'solid'" class="flex flex-wrap gap-2.5">
                            <template x-for="c in colorOptions" :key="c.hex">
                                <button type="button" @click="setSolidColor(c.hex)" :class="productColor.toLowerCase() === c.hex.toLowerCase() ? 'scale-125 ring-2 ring-violet-500 ring-offset-2 dark:ring-offset-slate-950 shadow-md' : 'opacity-80'" class="w-8 h-8 rounded-full border border-slate-300 dark:border-slate-700 transition" :style="'background-color:' + c.hex" :title="c.name"></button>
                            </template>
                            <label class="w-8 h-8 rounded-full border-2 border-slate-400 cursor-pointer overflow-hidden flex items-center justify-center p-0 shadow-sm" :style="'background-color:' + productColor">
                                <input type="color" :value="productColor" @input="setSolidColor($event.target.value)" class="opacity-0 w-0 h-0 absolute cursor-pointer">
                                <svg class="w-4 h-4 text-white drop-shadow mix-blend-difference pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z"/></svg>
                            </label>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div class="col-span-2">
                                <label class="block text-[10px] font-bold text-slate-500 mb-1">Body Pattern</label>
                                <select x-model="jerseyPattern" class="w-full px-2.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-900 dark:text-white">
                                    <template x-for="p in patternOptions" :key="p.id">
                                        <option :value="p.id" x-text="p.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-1">Accent</label>
                                <input type="color" x-model="jerseyAccentColor" class="w-full h-9 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 cursor-pointer p-1">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Fabric Grade</label>
                            <select x-model="selectedFabricId" @change="onFabricSelect()" class="w-full px-2.5 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-900 dark:text-white">
                                <template x-for="f in currentGarmentFabrics" :key="f.id">
                                    <option :value="f.id" x-text="f.name" class="bg-white dark:bg-slate-900"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Garment Size</label>
                            <select x-model="garmentSize" class="w-full px-2.5 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-900 dark:text-white">
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                            </select>
                        </div>
                    </div>
                </div>
            </template>
            <template x-if="mobileTab === 'order'">
                @include('editor.partials.order-content')
            </template>
        </div>

    </div>

    <!-- ======================================================== -->
    <!-- 6. MODAL: 3D PRODUCT PREVIEW -->
    <!-- ======================================================== -->
    <div x-show="show3DModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-3 sm:p-4">
        <div class="w-full max-w-4xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl shadow-2xl overflow-hidden flex flex-col h-[82vh]">
            <div class="px-5 py-3.5 border-b border-slate-200 dark:border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-cyan-500/20 text-cyan-600 dark:text-cyan-300 border border-cyan-500/30">3D REAL-TIME</span>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Three.js Interactive Product Preview</h3>
                </div>
                <button type="button" @click="close3DPreview()" class="p-1.5 rounded-xl text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div id="modal-3d-viewport" class="flex-1 w-full bg-slate-950 relative cursor-grab active:cursor-grabbing">
                <!-- 3D Canvas mounts here -->
            </div>

            <div class="px-5 py-3 border-t border-slate-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="hidden sm:inline">Orbit 360° • Zoom with wheel / pinch</span>
                    <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 p-0.5 rounded-xl border border-slate-200 dark:border-white/10">
                        <button type="button" @click="threeEngine && threeEngine.spinTo('front')" class="px-2.5 py-1 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 font-bold text-[11px] transition shadow-xs">
                            Front
                        </button>
                        <button type="button" @click="threeEngine && threeEngine.spinTo('back')" class="px-2.5 py-1 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 font-bold text-[11px] transition shadow-xs">
                            Back
                        </button>
                    </div>
                    <button type="button" @click="threeEngine && threeEngine.resetAngle()" title="Reset Camera Angle" class="p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>
                <button type="button" @click="close3DPreview()" class="px-4 py-2 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-bold text-xs shadow-md shadow-violet-600/20 transition hover:scale-105 active:scale-95">
                    Back to 2D Editor
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 7. MODAL: PRINT COST & COMPATIBILITY CHECKER -->
    <!-- ======================================================== -->
    <div x-show="showCostModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-3 sm:p-4">
        <div class="w-full max-w-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="p-2 rounded-2xl bg-emerald-500/20 text-emerald-600 dark:text-emerald-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </span>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Print Cost & Compatibility Calculator</h3>
                </div>
                <button type="button" @click="showCostModal = false" class="p-1.5 rounded-xl text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto studio-scroll space-y-5">
                <!-- Calculator Inputs -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Order Quantity</label>
                        <input type="number" min="1" max="10000" x-model="costQty" @input="recalculateCost()" class="w-full px-3 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-xs font-bold focus:ring-2 focus:ring-violet-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Print Technology</label>
                        <select x-model="costMethod" @change="recalculateCost()" class="w-full px-3 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-xs font-bold focus:ring-2 focus:ring-violet-500">
                            <option value="dtf">DTF (Direct to Film)</option>
                            <option value="screen">Screen Printing (Bulk)</option>
                            <option value="dtg">DTG (Photographic)</option>
                            <option value="sublimation">Sublimation (Polyester)</option>
                            <option value="embroidery">Embroidery Crest</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Print Locations</label>
                        <select x-model="costLocations" @change="recalculateCost()" class="w-full px-3 py-2.5 rounded-2xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-xs font-bold focus:ring-2 focus:ring-violet-500">
                            <option value="1">Front Only (1 Location)</option>
                            <option value="2">Front & Back (2 Locations)</option>
                        </select>
                    </div>
                </div>

                <!-- Cost Breakdown Card -->
                <template x-if="costCalculation">
                    <div class="p-4 rounded-3xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-white/10 space-y-3.5">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-white/10">
                            <div>
                                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Estimated Cost</span>
                                <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400" x-text="'৳' + Number(costCalculation.total_estimated).toLocaleString()"></div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Unit Price</span>
                                <div class="text-lg font-black text-slate-900 dark:text-white" x-text="'৳' + costCalculation.unit_price + ' / unit'"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-xs text-slate-600 dark:text-slate-400 font-medium">
                            <div class="flex justify-between"><span>Base Garment:</span> <strong class="text-slate-900 dark:text-slate-200" x-text="'৳' + costCalculation.garment_unit_discounted"></strong></div>
                            <div class="flex justify-between"><span>Print Fee:</span> <strong class="text-slate-900 dark:text-slate-200" x-text="'৳' + costCalculation.printing_unit_cost"></strong></div>
                            <div class="flex justify-between"><span>Handling Fee:</span> <strong class="text-slate-900 dark:text-slate-200" x-text="'৳' + costCalculation.customization_unit_cost"></strong></div>
                            <div class="flex justify-between"><span>Volume Discount:</span> <strong class="text-violet-600 dark:text-violet-400 font-bold" x-text="costCalculation.volume_discount_percent + '% OFF'"></strong></div>
                            <div class="flex justify-between"><span>Delivery:</span> <strong class="text-slate-900 dark:text-slate-200" x-text="costCalculation.delivery_cost > 0 ? '৳' + costCalculation.delivery_cost : 'FREE'"></strong></div>
                            <div class="flex justify-between"><span>Platform Fee (5%):</span> <strong class="text-slate-900 dark:text-slate-200" x-text="'৳' + costCalculation.platform_margin"></strong></div>
                        </div>
                    </div>
                </template>

                <!-- Compatibility Warnings & Recommendations -->
                <template x-if="costWarnings.length > 0 || costRecommendations.length > 0">
                    <div class="space-y-2">
                        <template x-for="w in costWarnings" :key="w.title">
                            <div class="p-3 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-700 dark:text-rose-300">
                                <div class="font-bold flex items-center gap-1.5" x-text="'⚠️ ' + w.title"></div>
                                <div class="mt-0.5 text-[11px]" x-text="w.message"></div>
                            </div>
                        </template>

                        <template x-for="r in costRecommendations" :key="r.title">
                            <div class="p-3 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-xs text-cyan-700 dark:text-cyan-300">
                                <div class="font-bold flex items-center gap-1.5" x-text="'💡 ' + r.title"></div>
                                <div class="mt-0.5 text-[11px]" x-text="r.message"></div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 dark:border-white/10 flex items-center justify-between">
                <button type="button" @click="showCostModal = false" class="px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-bold text-xs transition">
                    Close
                </button>
                <button type="button" @click="proceedToBulkOrder()" class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-white font-black text-xs shadow-lg shadow-violet-600/30 transition hover:scale-105 active:scale-95">
                    Proceed to Order / Group Drop &rarr;
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 8. SAVED DESIGNS VAULT MODAL (Reload & Re-Edit)          -->
    <!-- ======================================================== -->
    <div x-show="showSavedDesignsModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md" 
         x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition ease-in duration-150" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
        
        <div class="relative w-full max-w-4xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[88vh]" 
             @click.outside="showSavedDesignsModal = false">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 dark:border-white/10 flex items-center justify-between shrink-0 bg-slate-50/70 dark:bg-slate-950/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-violet-500/10 border border-violet-500/30 flex items-center justify-center text-xl">
                        📂
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black font-display text-slate-900 dark:text-white flex items-center gap-2">
                            <span>My Saved Designs Vault</span>
                            <span class="px-2 py-0.5 rounded-full bg-violet-500/15 text-violet-600 dark:text-violet-400 text-xs font-black" x-text="(savedDesignsList ? savedDesignsList.length : 0) + ' Saved'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Open and reload your previous vector layouts, text customizations, and colorways.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="resetDesign(); showSavedDesignsModal = false" class="hidden sm:inline-flex px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 transition">
                        + New Blank Canvas
                    </button>
                    <button type="button" @click="showSavedDesignsModal = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body: Grid of Designs -->
            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                @guest
                    <div class="p-12 text-center rounded-3xl border border-dashed border-slate-300 dark:border-slate-800 space-y-3">
                        <div class="text-3xl">🔒</div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-base">Sign In to Save & Reload Designs</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Create an account or log in to sync your custom merchandise creations across sessions.</p>
                        <a href="{{ route('login') }}" class="inline-block px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-md transition">
                            Sign In / Register
                        </a>
                    </div>
                @else
                    <template x-if="!savedDesignsList || savedDesignsList.length === 0">
                        <div class="p-12 text-center rounded-3xl border border-dashed border-slate-300 dark:border-slate-800 space-y-3">
                            <div class="text-3xl">🎨</div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-base">No Saved Designs Yet</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Edit graphics or text on this garment and click "Save" in the top bar to store your design in the vault.</p>
                        </div>
                    </template>

                    <template x-if="savedDesignsList && savedDesignsList.length > 0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <template x-for="(d, idx) in savedDesignsList" :key="d.id">
                                <div class="glass-card rounded-2xl p-3 border border-slate-200 dark:border-slate-800/80 bg-white dark:bg-slate-950/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between group space-y-3"
                                     :class="customizationId == d.id ? 'ring-2 ring-violet-500' : ''">
                                    <div>
                                        <!-- Preview Thumbnail -->
                                        <div class="aspect-square rounded-xl bg-slate-100 dark:bg-slate-900 overflow-hidden relative border border-slate-200/60 dark:border-white/5 flex items-center justify-center">
                                            <img :src="d.preview_front_url" :alt="d.title" class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300">
                                            <div class="absolute top-2 left-2 flex items-center gap-1">
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase text-white" :class="d.is_2d ? 'bg-violet-600' : 'bg-cyan-600'" x-text="d.is_2d ? '2D' : '3D'"></span>
                                                <template x-if="customizationId == d.id">
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-600 text-white">Active</span>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="mt-2 space-y-0.5">
                                            <div class="text-[10px] font-bold text-violet-600 dark:text-violet-400 uppercase tracking-wider truncate" x-text="d.product_name"></div>
                                            <h4 class="font-bold text-slate-900 dark:text-white text-xs truncate" x-text="d.title" :title="d.title"></h4>
                                            <div class="text-[10px] text-slate-400 dark:text-slate-500" x-text="'Saved ' + d.created_at"></div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center gap-1.5">
                                        <button type="button" 
                                                @click="loadSavedDesign(d)" 
                                                class="flex-1 py-1.5 px-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-[11px] font-bold text-center transition flex items-center justify-center gap-1">
                                            <span>Open in Canvas</span>
                                            <span>&rarr;</span>
                                        </button>
                                        <button type="button" 
                                                @click="deleteSavedDesign(d.id, idx)" 
                                                class="p-1.5 rounded-xl hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition" 
                                                title="Delete Design">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                @endguest
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 border-t border-slate-200 dark:border-white/10 flex items-center justify-between shrink-0 bg-slate-50/70 dark:bg-slate-950/50">
                <div class="text-[11px] text-slate-500 dark:text-slate-400">
                    💡 Clicking "Open in Canvas" restores your exact vector placements, colors, and fonts.
                </div>
                <button type="button" @click="showSavedDesignsModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-bold text-xs transition">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function editorApp() {
    @php
        $resolvedType = $preloadedTemplate['product_type']
            ?? match($selectedProduct->default_model_type ?? '') {
                'tote' => 'bag',
                'jersey', 'tshirt', 'hoodie', 'cap' => $selectedProduct->default_model_type,
                default => str_contains(strtolower($selectedProduct->slug ?? ''), 'jersey') ? 'jersey'
                    : (str_contains(strtolower($selectedProduct->slug ?? ''), 'tote') || str_contains(strtolower($selectedProduct->slug ?? ''), 'bag') ? 'bag'
                    : (str_contains(strtolower($selectedProduct->slug ?? ''), 'hoodie') ? 'hoodie'
                    : (str_contains(strtolower($selectedProduct->slug ?? ''), 'snapback') ? 'cap' : 'tshirt')))
            };
    @endphp
    return {
        currentTheme: localStorage.getItem('theme') || (document.documentElement.classList.contains('dark') ? 'dark' : 'light'),
        customizationId: '{{ $customization->id ?? "" }}',
        productId: '{{ $selectedProduct->id ?? 1 }}',
        productIdMap: @json($productIdMap ?? []),
        garmentType: '{{ $resolvedType }}',
        designTitle: @json($customization->title ?? ($preloadedTemplate['name'] ?? ($importedTitle ?? 'My Custom Campus Merch'))),
        activeSidebarTab: 'upload',
        activeView: 'front',
        colorMode: @json($customization->config_json['color_mode'] ?? ($preloadedTemplate['color_mode'] ?? 'gradient')),
        productColor: @json($customization->config_json['product_color'] ?? ($preloadedTemplate['color_primary'] ?? '#0F172A')),
        productColorSecondary: @json($customization->config_json['product_color_secondary'] ?? ($preloadedTemplate['color_secondary'] ?? '#1D4ED8')),
        gradientAngle: @json($customization->config_json['gradient_angle'] ?? ($preloadedTemplate['gradient_angle'] ?? 'diagonal')),
        garmentSize: '{{ $customization->config_json["garment_size"] ?? "L" }}',
        allMaterials: @json($allMaterials ?? []),
        selectedFabricId: '{{ $customization->config_json["fabric_id"] ?? "" }}',
        selectedFabricName: '{{ $customization->config_json["fabric_name"] ?? "" }}',
        jerseyPattern: @json($customization->config_json['jersey_pattern'] ?? ($preloadedTemplate['pattern'] ?? 'solid')),
        jerseyAccentColor: @json($customization->config_json['jersey_accent_color'] ?? ($preloadedTemplate['accent_color'] ?? '#06B6D4')),
        collarStyle: @json($customization->config_json['collar_style'] ?? 'vneck'),
        collarColor: @json($customization->config_json['collar_color'] ?? '#0B132B'),
        cuffColor: @json($customization->config_json['cuff_color'] ?? ($preloadedTemplate['accent_color'] ?? '#06B6D4')),
        sleeveStripe: @json($customization->config_json['sleeve_stripe'] ?? true),
        sleeveText: @json($customization->config_json['sleeve_text'] ?? ''),
        sheetFrontPreview: '',
        sheetBackPreview: '',
        sheetLeftSleevePreview: '',
        sheetRightSleevePreview: '',
        sheetFrontMockup: '',
        sheetBackMockup: '',
        activeTemplateId: @json($customization->config_json['template_id'] ?? ($preloadedTemplate['id'] ?? null)),
        preloadedTemplate: @json($preloadedTemplate ?? null),
        templateCatalog: @json($templateCatalog ?? []),
        gradientPresets: @json($gradientPresets ?? []),
        patternOptions: [
            { id: 'solid', name: 'Clean Body (No Pattern)' },
            { id: 'geometric_shards', name: 'Geometric Shards' },
            { id: 'side_panels', name: 'Side & Shoulder Panels' },
            { id: 'polygonal_web', name: 'Polygonal Shatter Web' },
            { id: 'camo_splash', name: 'Athletic Camo Splash' },
            { id: 'diagonal_slash', name: 'Diagonal Speed Slash' },
            { id: 'halftone_v', name: 'Halftone Chevron V-Wave' },
            { id: 'cyber_stripes', name: 'Cyber Speed Stripes' },
            { id: 'hex_mesh', name: 'Honeycomb Hex Matrix' },
            { id: 'varsity_split', name: 'Varsity 50/50 Split' },
            { id: 'chevron_rise', name: 'Triple Rising Chevron' },
            { id: 'retro_hoops', name: 'Classic Chest Hoops' },
            { id: 'minimal_crest', name: 'Minimalist Heritage Frame' },
            { id: 'circuit', name: 'Tech Circuit Grid' },
        ],
        jerseyAccentColors: ['#06B6D4', '#7C3AED', '#F59E0B', '#E11D48', '#F8FAFC', '#10B981'],
        get gradCoords() {
            switch (this.gradientAngle) {
                case 'horizontal': return { x1: '0%', y1: '50%', x2: '100%', y2: '50%' };
                case 'diagonal': return { x1: '0%', y1: '0%', x2: '100%', y2: '100%' };
                default: return { x1: '0%', y1: '0%', x2: '0%', y2: '100%' };
            }
        },
        getBodyFill(prefix) {
            if (this.colorMode === 'gradient' && this.gradientAngle === 'radial') {
                return `url(#${prefix}BodyRadial)`;
            }
            return `url(#${prefix}BodyGrad)`;
        },
        aspectRatioLocked: false,
        ordering: false,
        autoScale: 1.0,
        zoomLevel: 1.0,
        dragOver: false,
        saving: false,
        canUndo: false,
        canRedo: false,
        isWithinBounds: true,
        selectedProps: null,
        layersList: [],
        show3DModal: false,
        showCostModal: false,
        showSavedDesignsModal: false,
        savedDesignsList: @json($formattedSavedDesigns ?? []),
        costQty: 50,
        costMethod: 'dtf',
        costLocations: 1,
        costCalculation: null,
        costWarnings: [],
        costRecommendations: [],
        get editor() {
            return window.CampusDropEditorInstance;
        },
        set editor(val) {
            window.CampusDropEditorInstance = (typeof window.Alpine !== 'undefined' && typeof window.Alpine.raw === 'function') ? window.Alpine.raw(val) : val;
        },
        threeEngine: null,
        
        // Mobile UI drawer state
        mobileSheetOpen: false,
        mobileTab: null,
        desktopDockOpen: true,
        desktopRightOpen: true,

        toggleDockTab(tab) {
            if (this.desktopDockOpen && this.activeSidebarTab === tab) {
                this.desktopDockOpen = false;
            } else {
                this.activeSidebarTab = tab;
                this.desktopDockOpen = true;
            }
            this.$nextTick(() => {
                this.calcResponsiveScale();
            });
        },

        switchTheme() {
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
            this.currentTheme = nextTheme;

            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
            }));
            document.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
            }));
        },

        get effectiveScale() {
            return (this.autoScale * this.zoomLevel).toFixed(3);
        },

        calcResponsiveScale() {
            const stage = document.getElementById('stage-viewport');
            if (!stage) return;
            const isMobile = window.innerWidth < 1024;
            const padX = isMobile ? 16 : 48;
            const padY = isMobile ? 72 : 48;
            const availW = stage.clientWidth - padX;
            const availH = stage.clientHeight - padY;
            if (availW <= 0 || availH <= 0) return;

            const scaleW = availW / 620;
            const scaleH = availH / 680;
            const fit = Math.min(scaleW, scaleH);
            this.autoScale = Math.max(0.35, Math.min(1.15, fit));
            
            this.$nextTick(() => {
                if (this.editor && this.editor.canvas) {
                    this.editor.canvas.calcOffset();
                    const active = this.editor.canvas.getActiveObject();
                    if (active) active.setCoords();
                }
            });
            setTimeout(() => {
                if (this.editor && this.editor.canvas) {
                    this.editor.canvas.calcOffset();
                    const active = this.editor.canvas.getActiveObject();
                    if (active) active.setCoords();
                }
            }, 250);
        },

        openMobileSheet(tab) {
            if (this.mobileSheetOpen && this.mobileTab === tab) {
                this.closeMobileSheet();
                return;
            }
            this.mobileTab = tab;
            this.mobileSheetOpen = true;
        },

        closeMobileSheet() {
            this.mobileSheetOpen = false;
            this.mobileTab = null;
            this.$nextTick(() => {
                this.calcResponsiveScale();
            });
        },

        // Color Swatches
        colorOptions: [
            { name: 'Obsidian Black', hex: '#0F172A' },
            { name: 'Arctic White', hex: '#F8FAFC' },
            { name: 'Electric Violet', hex: '#7C3AED' },
            { name: 'Midnight Indigo', hex: '#1E1B4B' },
            { name: 'Forest Emerald', hex: '#064E3B' },
            { name: 'Crimson Ruby', hex: '#881337' },
            { name: 'Heather Charcoal', hex: '#374151' },
        ],

        readyThemes: window.READY_THEMES || {},

        sampleGraphics: [
            { name: 'NUB CSE Day 2026', svg: window.READY_THEMES?.nub_cseday?.graphicSvg },
            { name: 'NUB Robotics Society', svg: window.READY_THEMES?.nub_robotics?.graphicSvg },
            { name: 'Northern Varsity 2002', svg: window.READY_THEMES?.nub_varsity?.graphicSvg },
            { name: 'NUB Wildcats Athletics', svg: window.READY_THEMES?.nub_wildcats?.graphicSvg },
            { name: 'NUB ACM Coding Guild', svg: window.READY_THEMES?.nub_acm?.graphicSvg },
            { name: 'NUB Apex Champions', svg: window.READY_THEMES?.nub_esports?.graphicSvg },
            { name: 'NUB Textile & Fashion', svg: window.READY_THEMES?.nub_textile?.graphicSvg },
            { name: 'NUB Pharmacy Guild', svg: window.READY_THEMES?.nub_pharmacy?.graphicSvg },
            { name: 'NUB Debating Club', svg: window.READY_THEMES?.nub_debate?.graphicSvg },
            { name: 'Cyber Mecha 2026', svg: window.READY_THEMES?.cyber_mecha?.graphicSvg },
            { name: 'Apex Esports Pro', svg: window.READY_THEMES?.apex_esports?.graphicSvg },
            { name: 'DU 1921 Heritage', svg: window.READY_THEMES?.du_varsity?.graphicSvg },
            { name: 'NSU CyberFest', svg: window.READY_THEMES?.nsu_cyberfest?.graphicSvg },
            { name: 'Urban Minimal', svg: window.READY_THEMES?.urban_minimal?.graphicSvg },
            { name: 'CSE Matrix', svg: window.READY_THEMES?.cse_matrix?.graphicSvg },
        ],

        activeBoundaryLabel: 'Printable Area',

        layoutConfigs: {
            cap: {
                front: { width: 260, height: 180, top: 195, left: 180, label: 'Crown Embroidery Area • 4.5" x 2.5"' },
                back: { width: 220, height: 130, top: 210, left: 200, label: 'Rear Arch Embroidery • 4.0" x 1.5"' }
            },
            bag: {
                front: { width: 300, height: 350, top: 255, left: 160, label: 'Canvas Print Area • 10" x 12"' },
                back: { width: 300, height: 350, top: 255, left: 160, label: 'Canvas Print Area • 10" x 12"' }
            },
            hoodie: {
                front: { width: 280, height: 280, top: 185, left: 170, label: 'Chest Print Area • 10" x 10"' },
                back: { width: 300, height: 420, top: 160, left: 160, label: 'Full Back Area • 12" x 16"' }
            },
            jersey: {
                front: { width: 270, height: 400, top: 180, left: 175, label: 'Jersey Torso • 11" x 15"' },
                back: { width: 280, height: 420, top: 160, left: 170, label: 'Name & Number Area • 12" x 16"' }
            },
            tshirt: {
                front: { width: 300, height: 440, top: 145, left: 160, label: 'Printable Chest Area • 12" x 16"' },
                back: { width: 300, height: 440, top: 145, left: 160, label: 'Printable Back Area • 12" x 16"' }
            }
        },

        applyGarmentLayout() {
            const gType = this.garmentType || 'tshirt';
            const view = this.activeView || 'front';
            const confs = this.layoutConfigs[gType] || this.layoutConfigs.tshirt;
            const cfg = (view === 'left_sleeve' || view === 'right_sleeve')
                ? {
                    width: 340,
                    height: 190,
                    top: 235,
                    left: 140,
                    label: (view === 'left_sleeve' ? 'Left Hand Sleeve' : 'Right Hand Sleeve') + ' • Sponsor / Org Logo (5" × 3.2")',
                }
                : (confs[view] || confs.front || this.layoutConfigs.tshirt.front);

            this.activeBoundaryLabel = cfg.label;

            const boundary = document.querySelector('.printable-boundary');
            if (boundary) {
                boundary.style.top = cfg.top + 'px';
                boundary.style.left = cfg.left + 'px';
                boundary.style.width = cfg.width + 'px';
                boundary.style.height = cfg.height + 'px';
            }

            const container = document.querySelector('.canvas-container');
            if (container) {
                container.style.top = cfg.top + 'px';
                container.style.left = cfg.left + 'px';
                container.style.width = cfg.width + 'px';
                container.style.height = cfg.height + 'px';
            }

            if (this.editor && typeof this.editor.setDimensions === 'function') {
                this.editor.setDimensions(cfg.width, cfg.height);
            }
            this.$nextTick(() => {
                if (this.editor && this.editor.canvas) {
                    this.editor.canvas.calcOffset();
                    const active = this.editor.canvas.getActiveObject();
                    if (active) active.setCoords();
                    this.editor.canvas.requestRenderAll();
                }
            });
        },

        get currentGarmentFabrics() {
            return (this.allMaterials || []).filter(m => m.product_id == this.productId);
        },

        onFabricSelect() {
            const fab = (this.allMaterials || []).find(m => m.id == this.selectedFabricId);
            if (fab) {
                this.selectedFabricName = fab.name;
            }
            this.recalculateCost();
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Fabric: ' + (this.selectedFabricName || 'Standard'));
            }
        },

        getBoundaryLabel() {
            return this.activeBoundaryLabel || 'Printable Area';
        },

        init() {
            const startEditor = () => {
                if (typeof window.fabric === 'undefined' || typeof window.CampusDropEditor === 'undefined') {
                    setTimeout(startEditor, 40);
                    return;
                }
                if (window.CampusDropEditorInstance) {
                    return;
                }

                if (window.READY_THEMES) {
                    this.readyThemes = window.READY_THEMES;
                    this.sampleGraphics = [
                        { name: 'NUB CSE Day 2026', svg: window.READY_THEMES.nub_cseday?.graphicSvg },
                        { name: 'NUB Robotics Society', svg: window.READY_THEMES.nub_robotics?.graphicSvg },
                        { name: 'Northern Varsity 2002', svg: window.READY_THEMES.nub_varsity?.graphicSvg },
                        { name: 'NUB Wildcats Athletics', svg: window.READY_THEMES.nub_wildcats?.graphicSvg },
                        { name: 'NUB ACM Coding Guild', svg: window.READY_THEMES.nub_acm?.graphicSvg },
                        { name: 'NUB Apex Champions', svg: window.READY_THEMES.nub_esports?.graphicSvg },
                        { name: 'NUB Textile & Fashion', svg: window.READY_THEMES.nub_textile?.graphicSvg },
                        { name: 'NUB Pharmacy Guild', svg: window.READY_THEMES.nub_pharmacy?.graphicSvg },
                        { name: 'NUB Debating Club', svg: window.READY_THEMES.nub_debate?.graphicSvg },
                        { name: 'Cyber Mecha 2026', svg: window.READY_THEMES.cyber_mecha?.graphicSvg },
                        { name: 'Apex Esports Pro', svg: window.READY_THEMES.apex_esports?.graphicSvg },
                        { name: 'DU 1921 Heritage', svg: window.READY_THEMES.du_varsity?.graphicSvg },
                        { name: 'NSU CyberFest', svg: window.READY_THEMES.nsu_cyberfest?.graphicSvg },
                        { name: 'Urban Minimal', svg: window.READY_THEMES.urban_minimal?.graphicSvg },
                        { name: 'CSE Matrix', svg: window.READY_THEMES.cse_matrix?.graphicSvg },
                    ];
                }

                const initialConf = (this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt).front;

                // Instantiate 2D Fabric Engine
                window.CampusDropEditorInstance = new window.CampusDropEditor('fabric-canvas', {
                    width: initialConf.width,
                    height: initialConf.height,
                    productColor: this.productColor,
                    garmentSize: this.garmentSize,
                    onSelectionChange: (props) => {
                        if (!props) {
                            this.selectedProps = null;
                            return;
                        }
                        if (this.selectedProps) {
                            Object.assign(this.selectedProps, props);
                        } else {
                            this.selectedProps = { ...props };
                        }
                    },
                    onHistoryChange: (historyState) => {
                        this.canUndo = historyState.canUndo;
                        this.canRedo = historyState.canRedo;
                    },
                    onBoundsChange: (withinBounds) => {
                        this.isWithinBounds = withinBounds;
                    },
                    onLayersChange: (layers) => {
                        this.layersList = layers;
                    }
                });

                if (typeof this.editor.setAspectLocked === 'function') {
                    this.editor.setAspectLocked(this.aspectRatioLocked);
                }

                this.applyGarmentLayout();
                this.calcResponsiveScale();

                const initialFabs = this.currentGarmentFabrics;
                if (!this.selectedFabricId && initialFabs.length > 0) {
                    if (this.preloadedTemplate && this.preloadedTemplate.recommended_fabric) {
                        const matchFab = initialFabs.find(f => f.name === this.preloadedTemplate.recommended_fabric);
                        if (matchFab) {
                            this.selectedFabricId = matchFab.id;
                            this.selectedFabricName = matchFab.name;
                        }
                    }
                    if (!this.selectedFabricId) {
                        this.selectedFabricId = initialFabs[0].id;
                        this.selectedFabricName = initialFabs[0].name;
                    }
                }

                @if(!empty($customization) && !empty($customization->config_json))
                    this.editor.loadDesignJSON(@json($customization->config_json));
                @elseif(!empty($preloadedTemplate))
                    this.applyRichTemplate(this.preloadedTemplate);
                @elseif(!empty($importedArtwork))
                    this.editor.addImageFromUrl('{{ $importedArtwork }}');
                @else
                    if (this.sampleGraphics[0] && this.sampleGraphics[0].svg) {
                        this.insertGraphic(this.sampleGraphics[0].svg);
                    }
                @endif

                this.recalculateCost();
            };

            this.$nextTick(() => {
                startEditor();
            });
        },

        toggleAspectLock() {
            this.aspectRatioLocked = !this.aspectRatioLocked;
            if (this.editor && typeof this.editor.setAspectLocked === 'function') {
                this.editor.setAspectLocked(this.aspectRatioLocked);
            }
            if (typeof window.showToast === 'function') {
                window.showToast('info', this.aspectRatioLocked ? 'Aspect Ratio Locked (Proportional)' : 'Freeform Scaling (Width & Height Independent)');
            }
        },

        fitWidth() {
            if (this.editor && typeof this.editor.fitWidth === 'function') {
                this.editor.fitWidth();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to width.');
                }
            }
        },

        fitHeight() {
            if (this.editor && typeof this.editor.fitHeight === 'function') {
                this.editor.fitHeight();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to height.');
                }
            }
        },

        centerArtwork() {
            if (this.editor && typeof this.editor.alignObject === 'function') {
                this.editor.alignObject('center_h');
                this.editor.alignObject('center_v');
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Centered on printable area.');
                }
            }
        },

        scaleStep(factor) {
            if (this.editor && typeof this.editor.scaleStep === 'function') {
                this.editor.scaleStep(factor);
            }
        },

        fitPrintArea() {
            if (this.editor && typeof this.editor.fitPrintArea === 'function') {
                this.editor.fitPrintArea();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to printable area.');
                }
            }
        },

        resetAspectRatio() {
            if (this.editor && typeof this.editor.resetAspectRatio === 'function') {
                this.editor.resetAspectRatio();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Restored 1:1 aspect ratio.');
                }
            }
        },

        /* ==================== WORKSPACE CONTROLS ==================== */
        switchGarmentType(type, silent = false) {
            this.garmentType = type;
            const fallbackMap = {
                'hoodie': 3,
                'tshirt': 4,
                'jersey': 5,
                'cap': 6,
                'bag': 7,
            };
            const resolvedId = (this.productIdMap && this.productIdMap[type]) || fallbackMap[type];
            if (resolvedId) {
                this.productId = resolvedId;
            }
            const fabs = this.currentGarmentFabrics;
            if (fabs && fabs.length > 0) {
                this.selectedFabricId = fabs[0].id;
                this.selectedFabricName = fabs[0].name;
            } else {
                this.selectedFabricId = '';
                this.selectedFabricName = '';
            }
            this.applyGarmentLayout();
            this.calcResponsiveScale();
            this.recalculateCost();
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
            if (!silent && typeof window.showToast === 'function') {
                const names = {
                    'jersey': 'Apex Pro Esports Jersey',
                    'bag': 'Campus Minimalist Tote (Bag)',
                    'tshirt': 'Quantum Boxy Cotton Tee',
                    'hoodie': 'AeroDrop Heavyweight Hoodie',
                    'cap': 'Heritage 6-Panel Snapback Cap',
                };
                window.showToast('info', 'Garment: ' + (names[type] || type));
            }
        },

        cmykLabel(hex) {
            return window.cdHexToCmyk ? window.cdHexToCmyk(hex) : { c: 0, m: 0, y: 0, k: 100, formatted: 'CMYK(0, 0, 0, 100)', short: 'C0 M0 Y0 K100', hex: hex || '#000000' };
        },

        applyPrimaryCmyk(c, m, y, k) {
            if (!window.cdCmykToHex) return;
            const hex = window.cdCmykToHex(c, m, y, k);
            this.setProductColor(hex);
        },

        async refreshAllSectionsBoard() {
            if (!this.editor) return;
            try {
                const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                const fCfg = confs.front || this.layoutConfigs.tshirt.front;
                const bCfg = confs.back || fCfg;
                const [frontArt, backArt, leftSleeveArt, rightSleeveArt] = await Promise.all([
                    this.editor.getViewArtworkAsync('front', 'png', 1.5, fCfg.width, fCfg.height),
                    this.editor.getViewArtworkAsync('back', 'png', 1.5, bCfg.width, bCfg.height),
                    this.editor.getViewArtworkAsync('left_sleeve', 'png', 1.5, 340, 190),
                    this.editor.getViewArtworkAsync('right_sleeve', 'png', 1.5, 340, 190),
                ]);
                this.sheetFrontPreview = frontArt || '';
                this.sheetBackPreview = backArt || '';
                this.sheetLeftSleevePreview = leftSleeveArt || '';
                this.sheetRightSleevePreview = rightSleeveArt || '';
                const frontMock = await this.renderSingleMockupCanvas('front', frontArt, leftSleeveArt, rightSleeveArt);
                const backMock = await this.renderSingleMockupCanvas('back', backArt, leftSleeveArt, rightSleeveArt);
                this.sheetFrontMockup = frontMock.toDataURL('image/png');
                this.sheetBackMockup = backMock.toDataURL('image/png');
            } catch (e) {
                console.warn('All sections preview refresh skipped:', e);
            }
        },

        switchView(v) {
            this.activeView = v;
            if (v === 'all_sections') {
                this.refreshAllSectionsBoard();
                return;
            }
            if (this.editor) this.editor.switchView(v);
            this.applyGarmentLayout();
            this.calcResponsiveScale();
        },

        setProductColor(hex) {
            this.productColor = hex;
            if (this.editor) this.editor.productColor = hex;
            this.recalculateCost();
        },

        setSolidColor(hex) {
            this.colorMode = 'solid';
            this.setProductColor(hex);
        },

        applyGradientPreset(preset) {
            if (!preset) return;
            this.colorMode = 'gradient';
            this.productColor = preset.c1;
            this.productColorSecondary = preset.c2;
            if (preset.angle) this.gradientAngle = preset.angle;
            if (this.editor) this.editor.productColor = preset.c1;
            this.recalculateCost();
        },

        async applyRichTemplate(tpl) {
            if (!tpl || !this.editor || !window.fabric) return;

            if (tpl.product_type && tpl.product_type !== this.garmentType) {
                this.switchGarmentType(tpl.product_type, true);
            }

            this.activeTemplateId = tpl.id;
            this.designTitle = tpl.name;
            this.colorMode = tpl.color_mode || 'gradient';
            this.productColor = tpl.color_primary || '#0F172A';
            this.productColorSecondary = tpl.color_secondary || '#1D4ED8';
            this.gradientAngle = tpl.gradient_angle || 'vertical';
            this.jerseyPattern = tpl.pattern || 'solid';
            this.jerseyAccentColor = tpl.accent_color || '#06B6D4';
            this.cuffColor = tpl.accent_color || '#06B6D4';
            this.editor.productColor = this.productColor;

            const fabs = this.currentGarmentFabrics;
            if (fabs && fabs.length > 0 && tpl.recommended_fabric) {
                const matchFab = fabs.find(f => f.name === tpl.recommended_fabric);
                if (matchFab) {
                    this.selectedFabricId = matchFab.id;
                    this.selectedFabricName = matchFab.name;
                }
            }

            const gType = this.garmentType || 'jersey';
            const confs = this.layoutConfigs[gType] || this.layoutConfigs.tshirt;
            const fCfg = confs.front || { width: 300, height: 400 };
            const bCfg = confs.back || fCfg;

            const buildSideJson = (side) => new Promise((resolve) => {
                const cfg = side === 'front' ? fCfg : bCfg;
                const el = document.createElement('canvas');
                el.width = cfg.width;
                el.height = cfg.height;
                const sc = new window.fabric.StaticCanvas(el, { width: cfg.width, height: cfg.height, backgroundColor: 'transparent' });

                const finish = () => {
                    const json = sc.toJSON(['id', 'name', 'locked', 'lockMovementX', 'lockMovementY', 'lockRotation', 'lockScalingX', 'lockScalingY']);
                    try { sc.dispose(); } catch (e) {}
                    resolve(json);
                };

                if (side === 'front') {
                    const fSpec = tpl.front || {};
                    const textColor = fSpec.text_color || '#FFFFFF';
                    const fontFamily = fSpec.font_family || "'Space Grotesk', sans-serif";
                    const isCap = gType === 'cap';
                    const isBag = gType === 'bag';

                    const addFrontTexts = () => {
                        if (fSpec.team_text) {
                            const teamFontSize = isCap ? 20 : (fSpec.team_text.length > 13 ? 21 : 25);
                            const teamTop = isCap ? Math.round(cfg.height * 0.62) : (isBag ? Math.round(cfg.height * 0.50) : Math.round(cfg.height * 0.34));
                            const teamObj = new window.fabric.IText(fSpec.team_text, {
                                left: Math.round(cfg.width / 2),
                                top: teamTop,
                                originX: 'center',
                                originY: 'top',
                                fontSize: teamFontSize,
                                fontFamily: fontFamily,
                                fontWeight: 'bold',
                                fill: textColor,
                                textAlign: 'center',
                                name: 'Team / Brand Title',
                            });
                            sc.add(teamObj);
                        }

                        if (fSpec.number_text && !isCap) {
                            const numObj = new window.fabric.IText(String(fSpec.number_text), {
                                left: Math.round(cfg.width / 2),
                                top: Math.round(cfg.height * 0.45),
                                originX: 'center',
                                originY: 'top',
                                fontSize: 64,
                                fontFamily: 'Impact, sans-serif',
                                fontWeight: 'bold',
                                fill: textColor,
                                textAlign: 'center',
                                name: 'Front Number',
                            });
                            sc.add(numObj);
                        }

                        if (fSpec.sponsor_text) {
                            const spTop = isCap ? Math.round(cfg.height * 0.78) : (isBag ? Math.round(cfg.height * 0.64) : (fSpec.number_text ? Math.round(cfg.height * 0.68) : Math.round(cfg.height * 0.48)));
                            const spObj = new window.fabric.IText(fSpec.sponsor_text, {
                                left: Math.round(cfg.width / 2),
                                top: spTop,
                                originX: 'center',
                                originY: 'top',
                                fontSize: isCap ? 12 : 14,
                                fontFamily: "'Space Grotesk', sans-serif",
                                fontWeight: 'bold',
                                fill: textColor,
                                opacity: 0.9,
                                textAlign: 'center',
                                name: 'Sponsor / Tagline',
                            });
                            sc.add(spObj);
                        }
                        finish();
                    };

                    if (tpl.crest_svg) {
                        window.fabric.Image.fromURL(tpl.crest_svg, (img) => {
                            if (img && img.width) {
                                const logoSize = isCap ? 74 : (fSpec.logo_pos === 'chest_left' ? 58 : 102);
                                img.scaleToWidth(logoSize);
                                const leftPos = (fSpec.logo_pos === 'chest_left' && !isCap && !isBag)
                                    ? Math.round(cfg.width * 0.65)
                                    : Math.round((cfg.width - img.getScaledWidth()) / 2);
                                const topPos = isCap
                                    ? 14
                                    : (fSpec.logo_pos === 'chest_left' ? 28 : Math.round(cfg.height * 0.14));
                                img.set({
                                    originX: 'left',
                                    originY: 'top',
                                    left: leftPos,
                                    top: topPos,
                                    name: 'Swap Crest Logo',
                                });
                                sc.add(img);
                            }
                            addFrontTexts();
                        });
                    } else {
                        addFrontTexts();
                    }
                } else {
                    const bSpec = tpl.back || {};
                    const textColor = bSpec.text_color || '#FFFFFF';
                    const fontFamily = bSpec.font_family || "'Space Grotesk', sans-serif";
                    const isCap = gType === 'cap';

                    if (bSpec.player_name) {
                        const nameObj = new window.fabric.IText(bSpec.player_name, {
                            left: Math.round(cfg.width / 2),
                            top: isCap ? 26 : Math.round(cfg.height * 0.08),
                            originX: 'center',
                            originY: 'top',
                            fontSize: isCap ? 18 : (bSpec.player_name.length > 12 ? 22 : 26),
                            fontFamily: fontFamily,
                            fontWeight: 'bold',
                            fill: textColor,
                            textAlign: 'center',
                            name: 'Player / Member Name',
                        });
                        sc.add(nameObj);
                    }

                    if (bSpec.player_number) {
                        const numObj = new window.fabric.IText(String(bSpec.player_number), {
                            left: Math.round(cfg.width / 2),
                            top: isCap ? 56 : Math.round(cfg.height * 0.22),
                            originX: 'center',
                            originY: 'top',
                            fontSize: isCap ? 34 : 112,
                            fontFamily: 'Impact, sans-serif',
                            fontWeight: 'bold',
                            fill: textColor,
                            textAlign: 'center',
                            name: 'Back Number / Year',
                        });
                        sc.add(numObj);
                    }

                    if (bSpec.sub_text && !isCap) {
                        const subObj = new window.fabric.IText(bSpec.sub_text, {
                            left: Math.round(cfg.width / 2),
                            top: Math.round(cfg.height * 0.56),
                            originX: 'center',
                            originY: 'top',
                            fontSize: 15,
                            fontFamily: "'Space Grotesk', sans-serif",
                            fontWeight: 'bold',
                            fill: textColor,
                            opacity: 0.85,
                            textAlign: 'center',
                            name: 'Back Sub Label',
                        });
                        sc.add(subObj);
                    }

                    finish();
                }
            });

            const [frontJson, backJson] = await Promise.all([buildSideJson('front'), buildSideJson('back')]);
            this.sheetLeftSleevePreview = '';
            this.sheetRightSleevePreview = '';
            this.editor.loadDesignJSON({
                product_color: this.productColor,
                garment_size: this.garmentSize,
                front_canvas: frontJson,
                back_canvas: backJson,
            });
            this.recalculateCost();

            if (this.mobileSheetOpen) this.closeMobileSheet();
            if (typeof window.showToast === 'function') {
                window.showToast('success', 'Loaded "' + tpl.name + '" — swap logo or edit text & order!');
            }
        },

        zoomIn() {
            this.zoomLevel = Math.min(1.5, Math.round((this.zoomLevel + 0.1) * 10) / 10);
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
        },

        zoomOut() {
            this.zoomLevel = Math.max(0.6, Math.round((this.zoomLevel - 0.1) * 10) / 10);
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
        },

        resetZoom() {
            this.zoomLevel = 1.0;
            this.calcResponsiveScale();
        },

        undo() {
            if (this.editor) this.editor.undo();
        },

        redo() {
            if (this.editor) this.editor.redo();
        },

        resetDesign() {
            if (!this.editor) return;
            this.editor.canvas.clear();
            this.editor.canvas.backgroundColor = 'transparent';
            this.editor.canvas.renderAll();
            this.editor.pushHistory();
            this.editor.updateLayers();
            this.editor.checkBounds();
            this.selectedProps = null;
        },

        fitArtworkWithinBounds() {
            if (!this.editor) return;
            const objects = this.editor.canvas.getObjects();
            const cw = this.editor.canvas.width;
            const ch = this.editor.canvas.height;

            objects.forEach(obj => {
                const bound = obj.getBoundingRect(true, true);
                if (bound.width > cw - 20) {
                    obj.scaleToWidth(cw - 30);
                }
                if (bound.height > ch - 20) {
                    obj.scaleToHeight(ch - 30);
                }
                obj.center();
                obj.setCoords();
            });

            this.editor.canvas.renderAll();
            this.editor.checkBounds();
            this.editor.pushHistory();
        },

        /* ==================== ASSET INSERTION ==================== */
        handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.uploadFile(file);
        },

        handleDrop(e) {
            this.dragOver = false;
            const file = e.dataTransfer.files[0];
            if (!file) return;
            this.uploadFile(file);
        },

        uploadFile(file) {
            if (!this.editor) {
                let attempts = 0;
                const checkInterval = setInterval(() => {
                    attempts++;
                    if (this.editor) {
                        clearInterval(checkInterval);
                        this.uploadFile(file);
                    } else if (attempts > 20) {
                        clearInterval(checkInterval);
                        if (typeof window.showToast === 'function') {
                            window.showToast('error', 'Editor is initializing. Please try again.');
                        }
                    }
                }, 100);
                return;
            }
            this.editor.uploadImage(file)
                .then(() => {
                    if (this.mobileSheetOpen) this.closeMobileSheet();
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', 'Image uploaded to canvas successfully!');
                    }
                })
                .catch((err) => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', err.message || 'Image upload failed');
                    }
                });
        },

        insertGraphic(svgUrl) {
            if (!this.editor || !svgUrl) return;
            this.editor.addImageFromUrl(svgUrl);
            if (this.mobileSheetOpen) this.closeMobileSheet();
        },

        addText(type) {
            if (this.editor) {
                this.editor.addText(type);
                if (this.mobileSheetOpen) this.closeMobileSheet();
            }
        },

        addShape(type) {
            if (this.editor) {
                this.editor.addShape(type);
                if (this.mobileSheetOpen) this.closeMobileSheet();
            }
        },

        applyTemplate(key) {
            const theme = this.readyThemes[key];
            if (!theme || !this.editor) return;

            this.setProductColor(theme.color);
            this.designTitle = theme.name + ' Edition';
            this.resetDesign();
            this.editor.addImageFromUrl(theme.graphicSvg);
            
            setTimeout(() => {
                this.editor.addText('subheading');
                const activeObj = this.editor.canvas.getActiveObject();
                if (activeObj) {
                    activeObj.set({
                        text: theme.defaultText,
                        fontFamily: theme.fontFamily,
                        fill: theme.textColor,
                        top: 360,
                    });
                    this.editor.canvas.renderAll();
                    this.editor.pushHistory();
                }
            }, 100);

            if (this.mobileSheetOpen) this.closeMobileSheet();
            if (typeof window.showToast === 'function') {
                window.showToast('success', 'Applied template: ' + theme.name);
            }
        },

        /* ==================== PROPERTY UPDATES ==================== */
        updateWidth(val) {
            if (this.editor) {
                this.editor.setObjectProperty('width', val);
                const obj = this.editor.canvas ? this.editor.canvas.getActiveObject() : null;
                if (obj && this.selectedProps) {
                    this.selectedProps.width = Math.round(obj.getScaledWidth());
                    this.selectedProps.height = Math.round(obj.getScaledHeight());
                }
            }
        },

        updateHeight(val) {
            if (this.editor) {
                this.editor.setObjectProperty('height', val);
                const obj = this.editor.canvas ? this.editor.canvas.getActiveObject() : null;
                if (obj && this.selectedProps) {
                    this.selectedProps.width = Math.round(obj.getScaledWidth());
                    this.selectedProps.height = Math.round(obj.getScaledHeight());
                }
            }
        },

        updateLeft(val) {
            if (this.editor) this.editor.setObjectProperty('left', val);
        },

        updateTop(val) {
            if (this.editor) this.editor.setObjectProperty('top', val);
        },

        updateAngle(val) {
            if (this.editor) this.editor.setObjectProperty('angle', val);
        },

        updateOpacity(val) {
            if (this.editor) this.editor.setObjectProperty('opacity', val);
        },

        align(mode) {
            if (this.editor) this.editor.alignObject(mode);
        },

        duplicateSelected() {
            if (this.editor) this.editor.duplicateSelected();
        },

        deleteSelected() {
            if (this.editor) this.editor.deleteSelected();
        },

        bringForward() {
            if (this.editor) this.editor.bringForward();
        },

        sendBackward() {
            if (this.editor) this.editor.sendBackward();
        },

        bringToFront() {
            if (this.editor) this.editor.bringToFront();
        },

        sendToBack() {
            if (this.editor) this.editor.sendToBack();
        },

        updateTextContent() {
            if (this.editor && this.selectedProps) {
                this.editor.setTextProperty('text', this.selectedProps.text);
            }
        },

        updateTextProperty(prop, val) {
            if (this.editor) this.editor.setTextProperty(prop, val);
        },

        toggleBold() {
            if (!this.selectedProps) return;
            const isBold = this.selectedProps.fontWeight === 'bold';
            this.selectedProps.fontWeight = isBold ? 'normal' : 'bold';
            this.updateTextProperty('fontWeight', this.selectedProps.fontWeight);
        },

        toggleItalic() {
            if (!this.selectedProps) return;
            const isItalic = this.selectedProps.fontStyle === 'italic';
            this.selectedProps.fontStyle = isItalic ? 'normal' : 'italic';
            this.updateTextProperty('fontStyle', this.selectedProps.fontStyle);
        },

        toggleUnderline() {
            if (!this.selectedProps) return;
            this.selectedProps.underline = !this.selectedProps.underline;
            this.updateTextProperty('underline', this.selectedProps.underline);
        },

        updateShapeProperty(prop, val) {
            if (this.editor) this.editor.setObjectProperty(prop, val);
        },

        /* ==================== LAYERS ==================== */
        selectLayer(idx) {
            if (this.editor) this.editor.selectLayerByIndex(idx);
        },

        toggleLayerVisibility(idx) {
            if (this.editor) this.editor.toggleLayerVisibility(idx);
        },

        toggleLayerLock(idx) {
            if (this.editor) this.editor.toggleLayerLock(idx);
        },

        deleteLayer(idx) {
            if (this.editor) this.editor.deleteLayerByIndex(idx);
        },

        /* ==================== SAVE & PERSISTENCE ==================== */
        openSavedDesignsModal() {
            this.showSavedDesignsModal = true;
            this.refreshSavedDesigns();
        },

        async refreshSavedDesigns() {
            try {
                const res = await fetch("{{ route('editor.my-designs') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.success && data.designs) {
                        this.savedDesignsList = data.designs;
                    }
                }
            } catch (e) {
                console.error('Failed to fetch saved designs', e);
            }
        },

        loadSavedDesign(design) {
            if (design.product_id != this.productId) {
                // Navigate to product page with loaded customization
                window.location.href = "{{ route('editor.index') }}?customization_id=" + design.id;
                return;
            }

            // Same product: load instantly into canvas without full reload!
            this.customizationId = design.id;
            this.designTitle = design.title;
            if (design.config) {
                if (design.config.color_mode) {
                    this.colorMode = design.config.color_mode;
                }
                if (design.config.product_color) {
                    this.setProductColor(design.config.product_color);
                }
                if (design.config.product_color_secondary) {
                    this.productColorSecondary = design.config.product_color_secondary;
                }
                if (design.config.gradient_angle) {
                    this.gradientAngle = design.config.gradient_angle;
                }
                if (design.config.garment_size) {
                    this.garmentSize = design.config.garment_size;
                }
                if (design.config.fabric_id) {
                    this.selectedFabricId = design.config.fabric_id;
                    this.selectedFabricName = design.config.fabric_name || '';
                }
                if (design.config.jersey_pattern) {
                    this.jerseyPattern = design.config.jersey_pattern;
                }
                if (design.config.jersey_accent_color) {
                    this.jerseyAccentColor = design.config.jersey_accent_color;
                }
                if (design.config.collar_style) {
                    this.collarStyle = design.config.collar_style;
                }
                if (design.config.collar_color) {
                    this.collarColor = design.config.collar_color;
                }
                if (design.config.cuff_color) {
                    this.cuffColor = design.config.cuff_color;
                }
                if (typeof design.config.sleeve_stripe !== 'undefined') {
                    this.sleeveStripe = !!design.config.sleeve_stripe;
                }
                if (typeof design.config.sleeve_text !== 'undefined') {
                    this.sleeveText = design.config.sleeve_text;
                }
                if (design.config.template_id) {
                    this.activeTemplateId = design.config.template_id;
                }
                if (this.editor && typeof this.editor.loadDesignJSON === 'function') {
                    this.editor.loadDesignJSON(design.config);
                }
            }
            window.history.replaceState({}, '', '?customization_id=' + design.id);
            this.showSavedDesignsModal = false;
            if (typeof window.showToast === 'function') {
                window.showToast('success', 'Design "' + design.title + '" loaded onto canvas!');
            }
        },

        async deleteSavedDesign(id, idx) {
            if (!confirm('Are you sure you want to delete this saved design?')) return;
            try {
                const res = await fetch("{{ url('editor/delete') }}/" + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    }
                });
                const data = await res.json();
                if (data.success) {
                    if (this.savedDesignsList) {
                        this.savedDesignsList.splice(idx, 1);
                    }
                    if (this.customizationId == id) {
                        this.customizationId = '';
                        window.history.replaceState({}, '', "{{ route('editor.index') }}");
                    }
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', data.message);
                    }
                }
            } catch (err) {
                console.error('Failed to delete design', err);
            }
        },

        async saveDesign(saveAsNew = false) {
            if (!this.editor) return;
            this.saving = true;

            const fullConfig = this.editor.exportDesignJSON();
            let previewFront = null;
            let previewBack = null;
            let previewLeftSleeve = null;
            let previewRightSleeve = null;

            if (typeof this.editor.getViewArtworkAsync === 'function') {
                previewFront = await this.editor.getViewArtworkAsync('front', 'png', 1.5);
                previewBack = await this.editor.getViewArtworkAsync('back', 'png', 1.5);
                previewLeftSleeve = await this.editor.getViewArtworkAsync('left_sleeve', 'png', 1.5, 340, 190);
                previewRightSleeve = await this.editor.getViewArtworkAsync('right_sleeve', 'png', 1.5, 340, 190);
            } else {
                previewFront = this.editor.exportPrintArtwork('png', 1.5);
            }

            try {
                const res = await fetch("{{ route('editor.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        garment_type: this.garmentType,
                        customization_id: saveAsNew ? '' : (this.customizationId || ''),
                        save_as_new: saveAsNew,
                        title: this.designTitle,
                        product_color: this.productColor,
                        color_mode: this.colorMode,
                        product_color_secondary: this.productColorSecondary,
                        gradient_angle: this.gradientAngle,
                        garment_size: this.garmentSize,
                        current_view: this.activeView === 'all_sections' ? 'front' : this.activeView,
                        fabric_id: this.selectedFabricId,
                        fabric_name: this.selectedFabricName,
                        jersey_pattern: this.jerseyPattern,
                        jersey_accent_color: this.jerseyAccentColor,
                        collar_style: this.collarStyle,
                        collar_color: this.collarColor,
                        cuff_color: this.cuffColor,
                        sleeve_stripe: this.sleeveStripe,
                        sleeve_text: this.sleeveText,
                        template_id: this.activeTemplateId,
                        front_canvas: fullConfig.front_canvas,
                        back_canvas: fullConfig.back_canvas,
                        left_sleeve_canvas: fullConfig.left_sleeve_canvas || { version: '6.0.0', objects: [] },
                        right_sleeve_canvas: fullConfig.right_sleeve_canvas || { version: '6.0.0', objects: [] },
                        preview_front: previewFront,
                        preview_back: previewBack,
                        preview_left_sleeve: previewLeftSleeve,
                        preview_right_sleeve: previewRightSleeve,
                    })
                });

                const data = await res.json();
                this.saving = false;

                if (data.success) {
                    if (data.customization_id) {
                        this.customizationId = data.customization_id;
                        window.history.replaceState({}, '', '?customization_id=' + data.customization_id);
                    }
                    await this.refreshSavedDesigns();
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', data.message || 'Design saved successfully!');
                    }
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', data.message || 'Error saving design.');
                    }
                }
            } catch (err) {
                this.saving = false;
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Network error while saving design.');
                }
            }
        },

        /* ==================== VECTOR SILHOUETTE GENERATORS ==================== */
        getGarmentSvgString(type, view, color) {
            const c1 = color || this.productColor || '#1E1B4B';
            const c2 = (this.colorMode === 'gradient' && this.productColorSecondary) ? this.productColorSecondary : c1;
            const coords = this.gradCoords;
            const accent = this.jerseyAccentColor || '#06B6D4';
            const pat = this.jerseyPattern || 'solid';
            const isRadial = (this.colorMode === 'gradient' && this.gradientAngle === 'radial');
            const bodyFill = isRadial ? 'url(#expBodyRadial)' : 'url(#expBodyGrad)';

            const gradDefs = `
                <linearGradient id="expBodyGrad" x1="${coords.x1}" y1="${coords.y1}" x2="${coords.x2}" y2="${coords.y2}">
                    <stop offset="0%" stop-color="${c1}" />
                    <stop offset="100%" stop-color="${c2}" />
                </linearGradient>
                <radialGradient id="expBodyRadial" cx="50%" cy="44%" r="60%">
                    <stop offset="0%" stop-color="${c1}" />
                    <stop offset="100%" stop-color="${c2}" />
                </radialGradient>
                <pattern id="expHex" width="24" height="41.569" patternUnits="userSpaceOnUse" patternTransform="scale(0.85)">
                    <path d="M12,0 L24,6.928 L24,20.785 L12,27.713 L0,20.785 L0,6.928 Z" fill="none" stroke="${accent}" stroke-width="1.4" opacity="0.45"/>
                    <path d="M0,41.569 L12,34.641 L24,41.569" fill="none" stroke="${accent}" stroke-width="1.4" opacity="0.45"/>
                </pattern>
                <pattern id="expShards" width="80" height="80" patternUnits="userSpaceOnUse">
                    <polygon points="0,0 40,20 20,60" fill="${accent}" opacity="0.16"/>
                    <polygon points="40,20 80,0 80,45" fill="#000000" opacity="0.14"/>
                    <polygon points="20,60 60,40 80,80 0,80" fill="${accent}" opacity="0.10"/>
                </pattern>
                <pattern id="expWeb" width="90" height="90" patternUnits="userSpaceOnUse">
                    <path d="M0,20 L35,5 L70,30 L90,15 M15,0 L40,45 L10,85 M40,45 L85,60 L60,90 M35,5 L40,45" fill="none" stroke="${accent}" stroke-width="1.4" opacity="0.38"/>
                </pattern>
                <pattern id="expCamo" width="110" height="110" patternUnits="userSpaceOnUse">
                    <path d="M10,20 C30,5 50,25 42,48 C30,62 5,50 10,20 Z" fill="${accent}" opacity="0.28"/>
                    <path d="M65,10 C90,15 100,45 80,60 C60,65 55,35 65,10 Z" fill="#000000" opacity="0.28"/>
                </pattern>
                <pattern id="expCircuit" width="100" height="100" patternUnits="userSpaceOnUse">
                    <path d="M0,25 H32 L48,42 H80 M20,80 H55 L72,62 H100 M48,0 V20" fill="none" stroke="${accent}" stroke-width="1.8" opacity="0.48"/>
                    <circle cx="80" cy="42" r="3" fill="${accent}" opacity="0.7"/>
                    <circle cx="20" cy="80" r="3" fill="${accent}" opacity="0.7"/>
                </pattern>
                <linearGradient id="expSpeedGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="${accent}" stop-opacity="0.92" />
                    <stop offset="100%" stop-color="${accent}" stop-opacity="0.16" />
                </linearGradient>`;

            const patternOverlay = () => {
                if (pat === 'geometric_shards') return `<rect x="0" y="0" width="620" height="680" fill="url(#expShards)" />`;
                if (pat === 'polygonal_web') return `<rect x="0" y="0" width="620" height="680" fill="url(#expWeb)" />`;
                if (pat === 'camo_splash') return `<rect x="0" y="0" width="620" height="680" fill="url(#expCamo)" />`;
                if (pat === 'hex_mesh') return `<rect x="0" y="0" width="620" height="680" fill="url(#expHex)" />`;
                if (pat === 'circuit') return `<rect x="0" y="0" width="620" height="680" fill="url(#expCircuit)" />`;
                if (pat === 'minimal_crest') return `<rect x="195" y="160" width="230" height="390" rx="22" fill="none" stroke="${accent}" stroke-width="2" stroke-dasharray="10 6" opacity="0.45" />`;
                if (pat === 'diagonal_slash') return `<line x1="120" y1="470" x2="495" y2="185" stroke="${accent}" stroke-width="18" opacity="0.85" /><line x1="140" y1="535" x2="490" y2="270" stroke="${accent}" stroke-width="7" opacity="0.65" />`;
                if (pat === 'halftone_v') return `<polygon points="175,135 310,285 445,135 445,195 310,345 175,195" fill="${accent}" opacity="0.28" /><path d="M185,90 L310,205 L435,90" fill="none" stroke="${accent}" stroke-width="9" stroke-linecap="round" opacity="0.85"/>`;
                if (pat === 'cyber_stripes') return `<path d="M100,160 L380,640" stroke="url(#expSpeedGrad)" stroke-width="42" opacity="0.88" /><path d="M150,140 L430,620" stroke="url(#expSpeedGrad)" stroke-width="16" opacity="0.65" />`;
                if (pat === 'chevron_rise') return `<g fill="none" stroke="${accent}" stroke-width="10" opacity="0.78"><polyline points="220,350 310,295 400,350" /><polyline points="205,435 310,375 415,435" /></g>`;
                if (pat === 'retro_hoops') return `<rect x="130" y="255" width="360" height="26" fill="${accent}" opacity="0.82" />`;
                if (pat === 'side_panels') return `<rect x="165" y="210" width="32" height="440" fill="${accent}" opacity="0.82" /><rect x="423" y="210" width="32" height="440" fill="${accent}" opacity="0.82" />`;
                if (pat === 'varsity_split') return `<rect x="310" y="60" width="280" height="595" fill="${accent}" opacity="0.55" />`;
                return '';
            };

            if (view === 'left_sleeve' || view === 'right_sleeve') {
                const slPath = `M40,420 C115,105 505,105 580,420 L542,505 L78,505 Z`;
                const slCuff = this.cuffColor || accent;
                return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                    <defs>${gradDefs}<clipPath id="expSleeveClip"><path d="${slPath}"/></clipPath></defs>
                    <path fill="${bodyFill}" d="${slPath}" stroke="#475569" stroke-width="2.5"/>
                    <g clip-path="url(#expSleeveClip)">${patternOverlay()}</g>
                    <path d="M52,442 L568,442 L542,505 L78,505 Z" fill="${slCuff}" opacity="0.92" clip-path="url(#expSleeveClip)"/>
                </svg>`;
            }

            switch (type) {
                case 'jersey': {
                    const bodyPath = `M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z`;
                    const cStyle = this.collarStyle || 'vneck';
                    const colCol = this.collarColor || '#0B132B';
                    const cuffCol = this.cuffColor || accent;
                    let collar = `<path d="M255,108 C280,128 340,128 365,108 C345,120 275,120 255,108 Z" fill="${colCol}" stroke="#64748B" stroke-width="2.5" />`;
                    if (view !== 'back') {
                        if (cStyle === 'crew') {
                            collar = `<path d="M248,100 C275,152 345,152 372,100 C345,124 275,124 248,100 Z" fill="${colCol}" stroke="#64748B" stroke-width="2.5" /><path d="M254,104 C280,145 340,145 366,104" stroke="${accent}" stroke-width="3.5" fill="none" stroke-linecap="round" />`;
                        } else if (cStyle === 'mandarin') {
                            collar = `<path d="M252,92 L368,92 L356,128 L264,128 Z" fill="${colCol}" stroke="#64748B" stroke-width="2.5" /><line x1="258" y1="108" x2="362" y2="108" stroke="${accent}" stroke-width="3" />`;
                        } else {
                            collar = `<path d="M260,112 L360,112 L310,172 Z" fill="${colCol}" stroke="#64748B" stroke-width="2.5" /><path d="M264,112 L310,165 L356,112" stroke="${accent}" stroke-width="4.5" fill="none" stroke-linecap="round" />`;
                        }
                    }
                    const sStripes = this.sleeveStripe ? `<line x1="190" y1="74" x2="80" y2="128" stroke="${accent}" stroke-width="5" stroke-linecap="round" opacity="0.85" /><line x1="430" y1="74" x2="540" y2="128" stroke="${accent}" stroke-width="5" stroke-linecap="round" opacity="0.85" />` : '';
                    const sText = this.sleeveText ? `<text x="96" y="185" transform="rotate(-24 96 185)" font-family="'Space Grotesk', sans-serif" font-size="11" font-weight="900" fill="#FFFFFF" opacity="0.9" text-anchor="middle">${String(this.sleeveText).replace(/</g,'&lt;')}</text><text x="524" y="185" transform="rotate(24 524 185)" font-family="'Space Grotesk', sans-serif" font-size="11" font-weight="900" fill="#FFFFFF" opacity="0.9" text-anchor="middle">${String(this.sleeveText).replace(/</g,'&lt;')}</text>` : '';
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <defs>${gradDefs}<clipPath id="expClip"><path d="${bodyPath}"/></clipPath></defs>
                        <path fill="${bodyFill}" d="${bodyPath}" stroke="#334155" stroke-width="2.5" />
                        <g clip-path="url(#expClip)">${patternOverlay()}</g>
                        <path d="M175,230 C195,260 200,320 200,650 L175,650 Z" fill="rgba(0,0,0,0.3)" />
                        <path d="M445,230 C425,260 420,320 420,650 L445,650 Z" fill="rgba(0,0,0,0.3)" />
                        ${sStripes}
                        <line x1="42" y1="140" x2="115" y2="265" stroke="${cuffCol}" stroke-width="9" stroke-linecap="round" />
                        <line x1="578" y1="140" x2="505" y2="265" stroke="${cuffCol}" stroke-width="9" stroke-linecap="round" />
                        ${sText}
                        ${collar}
                    </svg>`;
                }

                case 'bag': {
                    const bagPath = `M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z`;
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <defs>${gradDefs}<clipPath id="expClip"><path d="${bagPath}"/></clipPath></defs>
                        <path d="M235,210 C235,40 250,25 310,25 C370,25 385,40 385,210" fill="none" stroke="#1E293B" stroke-width="20" stroke-linecap="round" />
                        <path d="M235,210 C235,40 250,25 310,25 C370,25 385,40 385,210" fill="none" stroke="#475569" stroke-width="12" stroke-linecap="round" />
                        <path fill="${bodyFill}" d="${bagPath}" stroke="#334155" stroke-width="3" />
                        <g clip-path="url(#expClip)">${patternOverlay()}</g>
                        <rect x="120" y="200" width="380" height="25" fill="rgba(0,0,0,0.2)" stroke="#475569" stroke-width="1.5" />
                    </svg>`;
                }

                case 'hoodie': {
                    const hoodiePath = `M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z`;
                    const frontDetails = view === 'back'
                        ? `<path d="M220,85 C250,150 370,150 400,85 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />`
                        : `<line x1="285" y1="110" x2="280" y2="230" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round" /><line x1="335" y1="110" x2="340" y2="230" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round" /><path d="M210,470 L410,470 L445,605 L175,605 Z" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="2" />`;
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <defs>${gradDefs}<clipPath id="expClip"><path d="${hoodiePath}"/></clipPath></defs>
                        <path fill="${bodyFill}" d="${hoodiePath}" stroke="#334155" stroke-width="2.5" />
                        <g clip-path="url(#expClip)">${patternOverlay()}</g>
                        <path d="M190,82 C200,10 420,10 430,82 C390,52 230,52 190,82 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="2" />
                        <path d="M205,78 C215,22 405,22 415,78 C380,62 240,62 205,78 Z" fill="${bodyFill}" />
                        ${frontDetails}
                        <rect x="160" y="615" width="300" height="35" fill="rgba(0,0,0,0.25)" stroke="#475569" stroke-width="1.5" />
                    </svg>`;
                }

                case 'cap': {
                    const crownPath = `M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z`;
                    const extra = view === 'back'
                        ? `<path d="M235,420 C250,360 370,360 385,420 Z" fill="#0B132B" stroke="#475569" stroke-width="2" /><rect x="235" y="405" width="150" height="20" rx="4" fill="#1E293B" stroke="#475569" stroke-width="1.5" />`
                        : `<path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" fill="${bodyFill}" stroke="#334155" stroke-width="2.5" />`;
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <defs>${gradDefs}<clipPath id="expClip"><path d="${crownPath}"/></clipPath></defs>
                        <path fill="${bodyFill}" d="${crownPath}" stroke="#334155" stroke-width="2.5" />
                        <g clip-path="url(#expClip)">${patternOverlay()}</g>
                        <line x1="310" y1="135" x2="310" y2="420" stroke="#475569" stroke-width="2" />
                        <ellipse cx="310" cy="135" rx="14" ry="9" fill="${accent}" stroke="#64748B" stroke-width="2" />
                        ${extra}
                    </svg>`;
                }

                case 'tshirt':
                default: {
                    const teePath = `M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z`;
                    const collar = view === 'back'
                        ? `<path d="M195,65 C225,85 395,85 425,65 C395,78 225,78 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />`
                        : `<path d="M195,65 C225,115 395,115 425,65 C395,95 225,95 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />`;
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <defs>${gradDefs}<clipPath id="expClip"><path d="${teePath}"/></clipPath></defs>
                        <path fill="${bodyFill}" d="${teePath}" stroke="#334155" stroke-width="2.5" />
                        <g clip-path="url(#expClip)">${patternOverlay()}</g>
                        ${collar}
                        <line x1="178" y1="628" x2="442" y2="628" stroke="rgba(0,0,0,0.22)" stroke-width="2" />
                    </svg>`;
                }
            }
        },

        loadSvgImage(svgString) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('Failed to render SVG garment silhouette'));
                img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svgString);
            });
        },

        loadImage(src) {
            return new Promise((resolve) => {
                if (!src) return resolve(null);
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        },

        drawCanvasRoundRect(ctx, x, y, width, height, radius, fill, stroke) {
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
            if (fill) ctx.fill();
            if (stroke) ctx.stroke();
        },

        async renderSingleMockupCanvas(view, artworkDataUrl, leftSleeveUrl = null, rightSleeveUrl = null) {
            const canvas = document.createElement('canvas');
            canvas.width = 620;
            canvas.height = 680;
            const ctx = canvas.getContext('2d');

            const svgStr = this.getGarmentSvgString(this.garmentType, view, this.productColor);
            const garmentImg = await this.loadSvgImage(svgStr);
            ctx.drawImage(garmentImg, 0, 0, 620, 680);

            if (artworkDataUrl) {
                const artImg = await this.loadImage(artworkDataUrl);
                if (artImg) {
                    if (view === 'left_sleeve' || view === 'right_sleeve') {
                        ctx.drawImage(artImg, 140, 235, 340, 190);
                    } else {
                        const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                        const cfg = confs[view] || confs.front || this.layoutConfigs.tshirt.front;
                        ctx.drawImage(artImg, cfg.left, cfg.top, cfg.width, cfg.height);
                    }
                }
            }

            if ((view === 'front' || view === 'back') && (this.garmentType === 'jersey' || this.garmentType === 'tshirt' || this.garmentType === 'hoodie')) {
                const lUrl = leftSleeveUrl ?? this.sheetLeftSleevePreview;
                const rUrl = rightSleeveUrl ?? this.sheetRightSleevePreview;
                const [lImg, rImg] = await Promise.all([
                    lUrl ? this.loadImage(lUrl) : Promise.resolve(null),
                    rUrl ? this.loadImage(rUrl) : Promise.resolve(null),
                ]);
                const drawRotatedSleeve = (img, cx, cy, deg, w, h) => {
                    if (!img) return;
                    ctx.save();
                    ctx.translate(cx, cy);
                    ctx.rotate((deg * Math.PI) / 180);
                    ctx.drawImage(img, -w / 2, -h / 2, w, h);
                    ctx.restore();
                };
                const isHoodie = this.garmentType === 'hoodie';
                const lx = isHoodie ? 98 : 112;
                const rx = isHoodie ? 522 : 508;
                const sy = isHoodie ? 255 : 185;
                const deg = isHoodie ? 15 : 26;
                if (view === 'front') {
                    drawRotatedSleeve(lImg, lx, sy, -deg, 76, 44);
                    drawRotatedSleeve(rImg, rx, sy, deg, 76, 44);
                } else {
                    drawRotatedSleeve(rImg, lx, sy, -deg, 76, 44);
                    drawRotatedSleeve(lImg, rx, sy, deg, 76, 44);
                }
            }
            return canvas;
        },

        async renderCombinedStudioMockup(frontArtUrl, backArtUrl, leftSleeveUrl = null, rightSleeveUrl = null) {
            const canvas = document.createElement('canvas');
            canvas.width = 1440;
            canvas.height = 820;
            const ctx = canvas.getContext('2d');

            const bgGrad = ctx.createLinearGradient(0, 0, 1440, 820);
            bgGrad.addColorStop(0, '#0B0F19');
            bgGrad.addColorStop(0.5, '#0F172A');
            bgGrad.addColorStop(1, '#111827');
            ctx.fillStyle = bgGrad;
            ctx.fillRect(0, 0, 1440, 820);

            const glowFront = ctx.createRadialGradient(380, 440, 40, 380, 440, 340);
            glowFront.addColorStop(0, 'rgba(124, 58, 237, 0.16)');
            glowFront.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = glowFront;
            ctx.fillRect(30, 90, 700, 700);

            const glowBack = ctx.createRadialGradient(1060, 440, 40, 1060, 440, 340);
            glowBack.addColorStop(0, 'rgba(6, 182, 212, 0.14)');
            glowBack.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = glowBack;
            ctx.fillRect(710, 90, 700, 700);

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.08)';
            ctx.lineWidth = 1;
            ctx.setLineDash([6, 6]);
            ctx.beginPath();
            ctx.moveTo(720, 110);
            ctx.lineTo(720, 750);
            ctx.stroke();
            ctx.setLineDash([]);

            const frontCanvas = await this.renderSingleMockupCanvas('front', frontArtUrl, leftSleeveUrl, rightSleeveUrl);
            ctx.drawImage(frontCanvas, 70, 95, 580, 636);

            const backCanvas = await this.renderSingleMockupCanvas('back', backArtUrl, leftSleeveUrl, rightSleeveUrl);
            ctx.drawImage(backCanvas, 790, 95, 580, 636);

            ctx.fillStyle = '#A78BFA';
            ctx.font = 'bold 20px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('CAMPUSDROP', 60, 48);

            ctx.fillStyle = '#64748B';
            ctx.font = '600 13px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('• 3D DIGITAL MERCH STUDIO', 215, 48);

            ctx.fillStyle = '#F8FAFC';
            ctx.font = 'bold 22px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText(this.designTitle || 'Custom Campus Merch', 60, 80);

            const pillX = 1090;
            const pillY = 38;
            ctx.fillStyle = 'rgba(30, 41, 59, 0.85)';
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
            ctx.lineWidth = 1;
            this.drawCanvasRoundRect(ctx, pillX, pillY, 290, 36, 18, true, true);

            ctx.fillStyle = this.productColor;
            ctx.beginPath();
            ctx.arc(pillX + 22, pillY + 18, 9, 0, Math.PI * 2);
            ctx.fill();
            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 1.5;
            ctx.stroke();

            ctx.fillStyle = '#E2E8F0';
            ctx.font = 'bold 11px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText(`SIZE: ${(this.garmentSize || 'M').toUpperCase()}  •  ${this.cmykLabel(this.productColor).short} (${this.productColor.toUpperCase()})`, pillX + 40, pillY + 22);

            const fBadgeX = 290;
            const fBadgeY = 746;
            ctx.fillStyle = 'rgba(124, 58, 237, 0.25)';
            ctx.strokeStyle = '#7C3AED';
            ctx.lineWidth = 1.5;
            this.drawCanvasRoundRect(ctx, fBadgeX, fBadgeY, 140, 32, 16, true, true);
            ctx.fillStyle = '#DDD6FE';
            ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('FRONT VIEW', fBadgeX + 28, fBadgeY + 21);

            const bBadgeX = 1010;
            const bBadgeY = 746;
            ctx.fillStyle = 'rgba(16, 185, 129, 0.25)';
            ctx.strokeStyle = '#10B981';
            ctx.lineWidth = 1.5;
            this.drawCanvasRoundRect(ctx, bBadgeX, bBadgeY, 140, 32, 16, true, true);
            ctx.fillStyle = '#A7F3D0';
            ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('BACK VIEW', bBadgeX + 32, bBadgeY + 21);

            ctx.fillStyle = '#475569';
            ctx.font = '500 11px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('CampusDrop Studio Edition • High Definition Commercial Apparel Render • 300 DPI Ready', 60, 796);

            const dateStr = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            ctx.fillText(`Rendered on ${dateStr}`, 1260, 796);

            return canvas;
        },

        /* ==================== EXPORT ENGINE & DOWNLOAD HELPERS ==================== */
        downloadCanvasAsFile(canvas, filename, mimeType = 'image/png', quality = 0.95) {
            if (canvas && typeof canvas.toBlob === 'function') {
                canvas.toBlob((blob) => {
                    if (!blob) {
                        this.downloadDataUrl(canvas.toDataURL(mimeType, quality), filename);
                        return;
                    }
                    this.triggerBlobDownload(blob, filename);
                }, mimeType, quality);
            } else {
                this.downloadDataUrl(canvas.toDataURL(mimeType, quality), filename);
            }
        },

        triggerBlobDownload(blob, filename) {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                try {
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                } catch (e) {}
            }, 1500);
        },

        async downloadDataUrl(dataUrl, filename) {
            try {
                const res = await fetch(dataUrl);
                const blob = await res.blob();
                this.triggerBlobDownload(blob, filename);
            } catch (e) {
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = dataUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                setTimeout(() => {
                    try { document.body.removeChild(a); } catch (err) {}
                }, 800);
            }
        },

        async exportCombinedMockup() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Generating combined Front & Back mockup...');
            }

            try {
                const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                const frontCfg = confs.front || this.layoutConfigs.tshirt.front;
                const backCfg = confs.back || confs.front || this.layoutConfigs.tshirt.back;

                const [frontArt, backArt, leftSleeveArt, rightSleeveArt] = await Promise.all([
                    this.editor.getViewArtworkAsync('front', 'png', 2, frontCfg.width, frontCfg.height),
                    this.editor.getViewArtworkAsync('back', 'png', 2, backCfg.width, backCfg.height),
                    this.editor.getViewArtworkAsync('left_sleeve', 'png', 2, 340, 190),
                    this.editor.getViewArtworkAsync('right_sleeve', 'png', 2, 340, 190),
                ]);
                const composite = await this.renderCombinedStudioMockup(frontArt, backArt, leftSleeveArt, rightSleeveArt);

                const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_FRONT_BACK_MOCKUP.jpg';
                this.downloadCanvasAsFile(composite, filename, 'image/jpeg', 0.95);

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded Front & Back combined mockup!');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to generate combined mockup: ' + err.message);
                }
            }
        },

        async exportMockupPNG(view = null) {
            if (!this.editor) return;
            let targetView = view || this.activeView;
            if (targetView === 'all_sections') targetView = 'front';

            try {
                const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                const cfg = (targetView === 'left_sleeve' || targetView === 'right_sleeve')
                    ? { width: 340, height: 190 }
                    : (confs[targetView] || confs.front || this.layoutConfigs.tshirt.front);

                const [artworkUrl, leftSleeveArt, rightSleeveArt] = await Promise.all([
                    this.editor.getViewArtworkAsync(targetView, 'png', 2, cfg.width, cfg.height),
                    this.editor.getViewArtworkAsync('left_sleeve', 'png', 1.5, 340, 190),
                    this.editor.getViewArtworkAsync('right_sleeve', 'png', 1.5, 340, 190),
                ]);
                const canvas = await this.renderSingleMockupCanvas(targetView, artworkUrl, leftSleeveArt, rightSleeveArt);

                const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_' + targetView.toUpperCase() + '_MOCKUP.png';
                this.downloadCanvasAsFile(canvas, filename, 'image/png');

                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Downloaded ' + targetView.toUpperCase() + ' ' + this.garmentType.toUpperCase() + ' mockup.');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to export mockup: ' + err.message);
                }
            }
        },

        async exportBothSeparateMockups() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Exporting Front and Back mockups...');
            }
            await this.exportMockupPNG('front');
            setTimeout(async () => {
                await this.exportMockupPNG('back');
            }, 600);
        },

        async exportPDF() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Generating High-Res Spec Sheet PDF...');
            }

            try {
                const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                const frontCfg = confs.front || this.layoutConfigs.tshirt.front;
                const backCfg = confs.back || confs.front || this.layoutConfigs.tshirt.back;

                const [frontArt, backArt, leftSleeveArt, rightSleeveArt] = await Promise.all([
                    this.editor.getViewArtworkAsync('front', 'png', 2, frontCfg.width, frontCfg.height),
                    this.editor.getViewArtworkAsync('back', 'png', 2, backCfg.width, backCfg.height),
                    this.editor.getViewArtworkAsync('left_sleeve', 'png', 1.5, 340, 190),
                    this.editor.getViewArtworkAsync('right_sleeve', 'png', 1.5, 340, 190),
                ]);

                const frontCanvas = await this.renderSingleMockupCanvas('front', frontArt, leftSleeveArt, rightSleeveArt);
                const backCanvas = await this.renderSingleMockupCanvas('back', backArt, leftSleeveArt, rightSleeveArt);

                const frontDataUrl = frontCanvas.toDataURL('image/jpeg', 0.95);
                const backDataUrl = backCanvas.toDataURL('image/jpeg', 0.95);

                const jsPDFConstructor = window.jsPDF || (typeof jsPDF !== 'undefined' ? jsPDF : null);
                if (!jsPDFConstructor) {
                    throw new Error('PDF generator library not loaded. Please refresh the page.');
                }

                // Landscape A4: 297mm x 210mm
                const doc = new jsPDFConstructor({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4'
                });

                // Background color #0B0F19
                doc.setFillColor(11, 15, 25);
                doc.rect(0, 0, 297, 210, 'F');

                // Decorative top gradient strip / accent line
                doc.setFillColor(124, 58, 237);
                doc.rect(0, 0, 297, 3, 'F');

                // Brand Header
                doc.setTextColor(167, 139, 250); // violet-400
                doc.setFontSize(14);
                doc.setFont('helvetica', 'bold');
                doc.text('CAMPUSDROP', 16, 16);

                doc.setTextColor(148, 163, 184); // slate-400
                doc.setFontSize(9);
                doc.setFont('helvetica', 'normal');
                doc.text('•  OFFICIAL MERCH SPEC SHEET & TECH PACK', 57, 16);

                // Design Title
                doc.setTextColor(248, 250, 252); // slate-50
                doc.setFontSize(15);
                doc.setFont('helvetica', 'bold');
                const titleText = this.designTitle || 'Custom Campus Apparel';
                doc.text(titleText, 16, 24);

                // Meta Pill on Top Right (CMYK + HEX)
                doc.setFillColor(30, 41, 59);
                doc.roundedRect(172, 10, 109, 17, 3, 3, 'F');
                
                doc.setTextColor(226, 232, 240);
                doc.setFontSize(7.8);
                doc.setFont('helvetica', 'bold');
                const gLabel = (this.garmentType || 'merch').toUpperCase();
                const sz = (this.garmentSize || 'M').toUpperCase();
                const colHex = (this.productColor || '#0F172A').toUpperCase();
                const colCmyk = this.cmykLabel(colHex).formatted;
                doc.text(`PRODUCT: ${gLabel}   |   SIZE: ${sz}   |   HEX: ${colHex}`, 176, 16);
                doc.text(`${colCmyk}   |   DATE: ${new Date().toLocaleDateString()}`, 176, 22);

                // Divider line below header
                doc.setDrawColor(51, 65, 85);
                doc.setLineWidth(0.3);
                doc.line(16, 29, 281, 29);

                // Left Panel: Front Mockup
                // Card background
                doc.setFillColor(15, 23, 42);
                doc.roundedRect(16, 33, 128, 155, 4, 4, 'F');
                doc.setDrawColor(30, 41, 59);
                doc.roundedRect(16, 33, 128, 155, 4, 4, 'S');

                // Image in Left Panel: width 114mm, height = 125mm
                const imgW = 114;
                const imgH = 125;
                doc.addImage(frontDataUrl, 'JPEG', 23, 40, imgW, imgH);

                // Badge: FRONT VIEW
                doc.setFillColor(124, 58, 237);
                doc.roundedRect(56, 172, 48, 8, 4, 4, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'bold');
                doc.text('FRONT VIEW', 80, 177.5, { align: 'center' });

                // Right Panel: Back Mockup
                // Card background
                doc.setFillColor(15, 23, 42);
                doc.roundedRect(153, 33, 128, 155, 4, 4, 'F');
                doc.setDrawColor(30, 41, 59);
                doc.roundedRect(153, 33, 128, 155, 4, 4, 'S');

                doc.addImage(backDataUrl, 'JPEG', 160, 40, imgW, imgH);

                // Badge: BACK VIEW
                doc.setFillColor(16, 185, 129);
                doc.roundedRect(193, 172, 48, 8, 4, 4, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'bold');
                doc.text('BACK VIEW', 217, 177.5, { align: 'center' });

                // Footer note
                doc.setTextColor(100, 116, 139);
                doc.setFontSize(7.5);
                doc.setFont('helvetica', 'normal');
                doc.text('High-Resolution Vector & Raster Production Spec Sheet • Generated by CampusDrop AI 3D Engine • Commercial Ready', 16, 198);
                doc.text('Confidential apparel design file. All placement dimensions relative to 620x680 garment master canvas.', 16, 202);

                const cleanName = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_SPEC_SHEET.pdf';
                doc.save(cleanName);

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded Front & Back Spec Sheet PDF!');
                }
            } catch (err) {
                console.error('PDF Export Error:', err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to generate PDF: ' + err.message);
                }
            }
        },

        async exportAI() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Generating Adobe Illustrator (.ai) CMYK Vector Pack...');
            }

            try {
                const fullConfig = this.editor.exportDesignJSON();
                const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                const fCfg = confs.front || this.layoutConfigs.tshirt.front;
                const bCfg = confs.back || fCfg;

                const [frontArt, backArt, leftSleeveArt, rightSleeveArt] = await Promise.all([
                    this.editor.getViewArtworkAsync('front', 'png', 2, fCfg.width, fCfg.height),
                    this.editor.getViewArtworkAsync('back', 'png', 2, bCfg.width, bCfg.height),
                    this.editor.getViewArtworkAsync('left_sleeve', 'png', 2, 340, 190),
                    this.editor.getViewArtworkAsync('right_sleeve', 'png', 2, 340, 190),
                ]);

                const res = await fetch("{{ route('editor.export-ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        title: this.designTitle,
                        garment_type: this.garmentType,
                        garment_size: this.garmentSize,
                        fabric_name: this.selectedFabricName,
                        color_mode: this.colorMode,
                        product_color: this.productColor,
                        product_color_secondary: this.productColorSecondary,
                        gradient_angle: this.gradientAngle,
                        jersey_pattern: this.jerseyPattern,
                        jersey_accent_color: this.jerseyAccentColor,
                        collar_style: this.collarStyle,
                        collar_color: this.collarColor,
                        cuff_color: this.cuffColor,
                        sleeve_stripe: this.sleeveStripe,
                        sleeve_text: this.sleeveText,
                        front_canvas: fullConfig.front_canvas,
                        back_canvas: fullConfig.back_canvas,
                        left_sleeve_canvas: fullConfig.left_sleeve_canvas || { version: '6.0.0', objects: [] },
                        right_sleeve_canvas: fullConfig.right_sleeve_canvas || { version: '6.0.0', objects: [] },
                        preview_front: frontArt,
                        preview_back: backArt,
                        preview_left_sleeve: leftSleeveArt,
                        preview_right_sleeve: rightSleeveArt,
                    })
                });

                if (!res.ok) {
                    throw new Error('Server returned HTTP ' + res.status);
                }
                const blob = await res.blob();
                const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_CMYK_PRINT.ai';
                this.triggerBlobDownload(blob, filename);

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded Adobe Illustrator (.ai) CMYK print file!');
                }
            } catch (err) {
                console.error('AI Export Error:', err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to generate .AI file: ' + err.message);
                }
            }
        },

        getFlatSectionSvgString(panelType) {
            const c1 = this.productColor || '#0F172A';
            const c2 = (this.colorMode === 'gradient' && this.productColorSecondary) ? this.productColorSecondary : c1;
            const coords = this.gradCoords;
            const accent = this.jerseyAccentColor || '#06B6D4';
            const colCol = this.collarColor || '#0B132B';
            const cuffCol = this.cuffColor || accent;
            const pat = this.jerseyPattern || 'solid';
            const cStyle = this.collarStyle || 'vneck';
            const sText = String(this.sleeveText || '').replace(/</g, '&lt;');

            const defs = `
                <linearGradient id="fpGrad" x1="${coords.x1}" y1="${coords.y1}" x2="${coords.x2}" y2="${coords.y2}">
                    <stop offset="0%" stop-color="${c1}" />
                    <stop offset="100%" stop-color="${c2}" />
                </linearGradient>
                <pattern id="fpHex" width="20" height="34" patternUnits="userSpaceOnUse">
                    <path d="M10,0 L20,6 L20,18 L10,24 L0,18 L0,6 Z" fill="none" stroke="${accent}" stroke-width="1.3" opacity="0.45"/>
                </pattern>
                <pattern id="fpShards" width="60" height="60" patternUnits="userSpaceOnUse">
                    <polygon points="0,0 30,15 15,45" fill="${accent}" opacity="0.2"/>
                    <polygon points="30,15 60,0 60,34" fill="#000000" opacity="0.16"/>
                </pattern>
                <pattern id="fpWeb" width="70" height="70" patternUnits="userSpaceOnUse">
                    <path d="M0,15 L28,4 L55,22 L70,12 M12,0 L30,36 L8,66" fill="none" stroke="${accent}" stroke-width="1.4" opacity="0.45"/>
                </pattern>
                <pattern id="fpCamo" width="85" height="85" patternUnits="userSpaceOnUse">
                    <path d="M8,16 C24,4 40,20 34,38 C24,48 4,40 8,16 Z" fill="${accent}" opacity="0.30"/>
                    <path d="M50,8 C70,12 78,36 62,48 C48,52 44,28 50,8 Z" fill="#000000" opacity="0.28"/>
                </pattern>
                <pattern id="fpCircuit" width="75" height="75" patternUnits="userSpaceOnUse">
                    <path d="M0,18 H24 L36,30 H62 M15,60 H42 L56,46 H75" fill="none" stroke="${accent}" stroke-width="1.6" opacity="0.48"/>
                </pattern>`;

            const patSvg = () => {
                if (pat === 'diagonal_slash') return `<line x1="15" y1="310" x2="285" y2="95" stroke="${accent}" stroke-width="16" opacity="0.85"/><line x1="35" y1="348" x2="285" y2="155" stroke="${accent}" stroke-width="7" opacity="0.65"/>`;
                if (pat === 'cyber_stripes') return `<path d="M25,40 L225,360" stroke="${accent}" stroke-width="24" opacity="0.45"/><path d="M68,25 L268,345" stroke="${accent}" stroke-width="10" opacity="0.65"/>`;
                if (pat === 'geometric_shards') return `<rect x="0" y="0" width="300" height="365" fill="url(#fpShards)"/>`;
                if (pat === 'polygonal_web') return `<rect x="0" y="0" width="300" height="365" fill="url(#fpWeb)"/>`;
                if (pat === 'camo_splash') return `<rect x="0" y="0" width="300" height="365" fill="url(#fpCamo)"/>`;
                if (pat === 'hex_mesh') return `<rect x="0" y="0" width="300" height="365" fill="url(#fpHex)"/>`;
                if (pat === 'circuit') return `<rect x="0" y="0" width="300" height="365" fill="url(#fpCircuit)"/>`;
                if (pat === 'halftone_v') return `<polygon points="30,70 150,190 270,70 270,115 150,235 30,115" fill="${accent}" opacity="0.28"/>`;
                if (pat === 'side_panels') return `<rect x="15" y="0" width="24" height="365" fill="${accent}" opacity="0.85"/><rect x="261" y="0" width="24" height="365" fill="${accent}" opacity="0.85"/>`;
                if (pat === 'varsity_split') return `<rect x="150" y="0" width="150" height="365" fill="${accent}" opacity="0.5"/>`;
                if (pat === 'chevron_rise') return `<g fill="none" stroke="${accent}" stroke-width="9" opacity="0.8"><polyline points="55,215 150,155 245,215"/><polyline points="45,280 150,220 255,280"/></g>`;
                if (pat === 'retro_hoops') return `<rect x="15" y="135" width="270" height="24" fill="${accent}" opacity="0.82"/>`;
                if (pat === 'minimal_crest') return `<rect x="42" y="60" width="216" height="260" rx="16" fill="none" stroke="${accent}" stroke-width="2" stroke-dasharray="8 5" opacity="0.48"/>`;
                return '';
            };

            if (panelType === 'front_panel' || panelType === 'back_panel') {
                const isFront = panelType === 'front_panel';
                const pathD = (isFront && cStyle === 'vneck')
                    ? 'M95,4 L150,56 L205,4 L285,28 L285,358 L15,358 L15,28 Z'
                    : (isFront && cStyle === 'crew'
                        ? 'M95,4 C115,40 185,40 205,4 L285,28 L285,358 L15,358 L15,28 Z'
                        : 'M95,4 C120,24 180,24 205,4 L285,28 L285,358 L15,358 L15,28 Z');
                const neckStroke = (isFront && cStyle === 'vneck')
                    ? `<path d="M95,4 L150,56 L205,4" fill="none" stroke="${colCol}" stroke-width="5" stroke-linecap="round"/>`
                    : `<path d="M95,4 C120,28 180,28 205,4" fill="none" stroke="${colCol}" stroke-width="5" stroke-linecap="round"/>`;
                return `<svg xmlns="http://www.w3.org/2000/svg" width="300" height="365" viewBox="0 0 300 365">
                    <defs>${defs}<clipPath id="fpClip"><path d="${pathD}"/></clipPath></defs>
                    <g clip-path="url(#fpClip)"><rect x="0" y="0" width="300" height="365" fill="url(#fpGrad)"/>${patSvg()}</g>
                    <path d="${pathD}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3"/>${neckStroke}
                </svg>`;
            }

            // Bell-shaped Sleeve panel (Left / Right)
            const sPath = 'M18,110 C55,14 225,14 262,110 L248,134 L32,134 Z';
            const stripe = this.sleeveStripe ? `<line x1="90" y1="15" x2="190" y2="15" stroke="${accent}" stroke-width="6" stroke-linecap="round"/>` : '';
            return `<svg xmlns="http://www.w3.org/2000/svg" width="280" height="140" viewBox="0 0 280 140">
                <defs>${defs}<clipPath id="slClip"><path d="${sPath}"/></clipPath></defs>
                <g clip-path="url(#slClip)">
                    <rect x="0" y="0" width="280" height="140" fill="url(#fpGrad)"/>
                    <rect x="0" y="114" width="280" height="22" fill="${cuffCol}"/>
                    ${stripe}
                </g>
                <path d="${sPath}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3"/>
                ${sText ? `<text x="140" y="84" fill="#FFFFFF" font-family="sans-serif" font-size="14" font-weight="900" text-anchor="middle">${sText}</text>` : ''}
            </svg>`;
        },

        async exportAllSectionsPNG() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Rendering All-Sections Cut & Sew PNG Sheet...');
            }

            try {
                await this.refreshAllSectionsBoard();
                const canvas = document.createElement('canvas');
                canvas.width = 1440;
                canvas.height = 900;
                const ctx = canvas.getContext('2d');

                ctx.fillStyle = '#0B0F19';
                ctx.fillRect(0, 0, 1440, 900);

                // Top Header Bar
                ctx.fillStyle = '#111827';
                ctx.fillRect(0, 0, 1440, 68);
                ctx.fillStyle = this.jerseyAccentColor || '#06B6D4';
                ctx.fillRect(0, 0, 1440, 4);

                ctx.fillStyle = '#F8FAFC';
                ctx.font = 'bold 20px sans-serif';
                ctx.fillText((this.designTitle || 'CampusDrop Custom Merch') + ' — ALL-SECTIONS CUT & SEW PATTERN SHEET', 32, 34);
                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 12px monospace';
                ctx.fillText(`PRODUCT: ${this.garmentType.toUpperCase()}  |  SIZE: ${this.garmentSize}  |  ${this.cmykLabel(this.productColor).formatted} (${this.productColor})`, 32, 54);

                const [frontPanelImg, backPanelImg, leftSlImg, rightSlImg, frontMock, backMock] = await Promise.all([
                    this.loadSvgImage(this.getFlatSectionSvgString('front_panel')),
                    this.loadSvgImage(this.getFlatSectionSvgString('back_panel')),
                    this.loadSvgImage(this.getFlatSectionSvgString('left_sleeve')),
                    this.loadSvgImage(this.getFlatSectionSvgString('right_sleeve')),
                    this.renderSingleMockupCanvas('front', this.sheetFrontPreview, this.sheetLeftSleevePreview, this.sheetRightSleevePreview),
                    this.renderSingleMockupCanvas('back', this.sheetBackPreview, this.sheetLeftSleevePreview, this.sheetRightSleevePreview),
                ]);

                // 01 Front Bodice Curved Cut Piece + Live Artwork
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 32, 90, 430, 470, 16, true, false);
                ctx.fillStyle = '#A78BFA';
                ctx.font = 'bold 12px sans-serif';
                ctx.fillText('01. FRONT BODY PANEL (21" x 29")', 52, 114);
                ctx.drawImage(frontPanelImg, 72, 126, 350, 422);
                if (this.sheetFrontPreview) {
                    const fi = await this.loadImage(this.sheetFrontPreview);
                    if (fi) ctx.drawImage(fi, 112, 180, 270, 325);
                }

                // 02 Back Bodice Curved Cut Piece + Live Artwork
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 486, 90, 430, 470, 16, true, false);
                ctx.fillStyle = '#34D399';
                ctx.font = 'bold 12px sans-serif';
                ctx.fillText('02. BACK BODY PANEL (21" x 29")', 506, 114);
                ctx.drawImage(backPanelImg, 526, 126, 350, 422);
                if (this.sheetBackPreview) {
                    const bi = await this.loadImage(this.sheetBackPreview);
                    if (bi) ctx.drawImage(bi, 566, 180, 270, 325);
                }

                // 03 Left Sleeve Curved Bell Panel + Live Sleeve Logo/Badge
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 32, 578, 430, 210, 16, true, false);
                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 12px sans-serif';
                ctx.fillText('03. LEFT SLEEVE (14.5" x 9.5")', 52, 602);
                ctx.drawImage(leftSlImg, 77, 610, 340, 168);
                if (this.sheetLeftSleevePreview) {
                    const lsi = await this.loadImage(this.sheetLeftSleevePreview);
                    if (lsi) ctx.drawImage(lsi, 147, 650, 200, 110);
                }

                // 04 Right Sleeve Curved Bell Panel + Live Sleeve Logo/Badge
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 486, 578, 430, 210, 16, true, false);
                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 12px sans-serif';
                ctx.fillText('04. RIGHT SLEEVE (14.5" x 9.5")', 506, 602);
                ctx.drawImage(rightSlImg, 531, 610, 340, 168);
                if (this.sheetRightSleevePreview) {
                    const rsi = await this.loadImage(this.sheetRightSleevePreview);
                    if (rsi) ctx.drawImage(rsi, 601, 650, 200, 110);
                }

                // 05 Collar Neckband Strip
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 32, 804, 884, 72, 14, true, false);
                ctx.fillStyle = '#FBBF24';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText(`05. COLLAR / NECKBAND STRIP (${this.collarStyle.toUpperCase()} • ${this.cmykLabel(this.collarColor).short})`, 50, 824);
                ctx.fillStyle = this.collarColor || '#0B132B';
                ctx.fillRect(50, 834, 848, 28);
                ctx.fillStyle = this.jerseyAccentColor || '#06B6D4';
                ctx.fillRect(50, 856, 848, 6);

                // Right Column: Live Assembled Front + Back Mockups + CMYK Swatch Matrix
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 944, 90, 464, 515, 18, true, false);
                ctx.fillStyle = '#94A3B8';
                ctx.font = 'bold 12px sans-serif';
                ctx.fillText('LIVE ASSEMBLED MOCKUPS', 968, 114);
                ctx.drawImage(frontMock, 962, 130, 210, 232);
                ctx.drawImage(backMock, 1180, 130, 210, 232);
                ctx.fillStyle = '#A78BFA';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('ASSEMBLED FRONT', 1018, 378);
                ctx.fillStyle = '#34D399';
                ctx.fillText('ASSEMBLED BACK', 1242, 378);

                // CMYK Color Specs Card Bottom Right
                ctx.fillStyle = '#111827';
                this.drawCanvasRoundRect(ctx, 944, 622, 464, 254, 18, true, false);
                ctx.fillStyle = '#38BDF8';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('CMYK PRODUCTION SEPARATION SPEC', 968, 646);
                const cmykRows = [
                    ['Body Primary', this.productColor],
                    ['Gradient End', this.colorMode === 'gradient' ? this.productColorSecondary : this.productColor],
                    ['Pattern & Trim Accent', this.jerseyAccentColor],
                    ['Collar Neckband', this.collarColor],
                    ['Sleeve Cuff', this.cuffColor],
                ];
                let ry = 666;
                for (const [lbl, hex] of cmykRows) {
                    const info = this.cmykLabel(hex);
                    ctx.fillStyle = hex;
                    this.drawCanvasRoundRect(ctx, 968, ry, 24, 24, 6, true, false);
                    ctx.fillStyle = '#E2E8F0';
                    ctx.font = 'bold 11px sans-serif';
                    ctx.fillText(lbl, 1002, ry + 11);
                    ctx.fillStyle = '#38BDF8';
                    ctx.font = 'bold 10px monospace';
                    ctx.fillText(`${info.formatted} • ${info.hex}`, 1002, ry + 23);
                    ry += 40;
                }

                const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_ALL_SECTIONS.png';
                this.downloadCanvasAsFile(canvas, filename, 'image/png');

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded All-Sections Cut & Sew PNG Sheet!');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to export Pattern Sheet: ' + err.message);
                }
            }
        },

        exportPrintPNG() {
            if (!this.editor) return;
            const dataUrl = this.editor.exportPrintArtwork('png', 3);
            const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop_design') + '_PRINT_300DPI.png';
            this.downloadDataUrl(dataUrl, filename);
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Downloaded print-ready transparent PNG.');
            }
        },

        exportJSON() {
            if (!this.editor) return;
            const fullJson = this.editor.exportDesignJSON();
            const blob = new Blob([JSON.stringify(fullJson, null, 2)], { type: 'application/json' });
            const filename = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '.campusdrop.json';
            this.triggerBlobDownload(blob, filename);
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Downloaded editable project JSON.');
            }
        },

        /* ==================== 3D PREVIEW MODAL ==================== */
        open3DPreview() {
            if (!this.editor) return;
            this.show3DModal = true;
            setTimeout(async () => {
                const container = document.getElementById('modal-3d-viewport');
                if (!container) return;

                const target3dType = this.garmentType || 'hoodie';

                if (!this.threeEngine) {
                    this.threeEngine = new window.Customizer3D('modal-3d-viewport', {
                        productType: target3dType,
                        defaultColor: this.productColor,
                        accentColor: this.jerseyAccentColor || '#06B6D4',
                    });
                } else {
                    if (typeof this.threeEngine.setProductType === 'function') {
                        this.threeEngine.setProductType(target3dType);
                    }
                    if (typeof this.threeEngine.setAccentColor === 'function' && this.jerseyAccentColor) {
                        this.threeEngine.setAccentColor(this.jerseyAccentColor);
                    }
                }

                if (this.colorMode === 'gradient' && typeof this.threeEngine.setProductGradient === 'function') {
                    this.threeEngine.setProductGradient(this.productColor, this.productColorSecondary, this.gradientAngle);
                } else {
                    this.threeEngine.setProductColor(this.productColor);
                }

                if (typeof this.threeEngine.onWindowResize === 'function') {
                    this.threeEngine.onWindowResize();
                }

                try {
                    const confs = this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt;
                    const frontCfg = confs.front || this.layoutConfigs.tshirt.front;
                    const backCfg = confs.back || confs.front || this.layoutConfigs.tshirt.back;

                    const frontData = await this.editor.getViewArtworkAsync('front', 'png', 2, frontCfg.width, frontCfg.height);
                    if (frontData && this.threeEngine) {
                        this.threeEngine.setArtwork(frontData, 'front');
                    }
                    const backData = await this.editor.getViewArtworkAsync('back', 'png', 2, backCfg.width, backCfg.height);
                    if (backData && this.threeEngine) {
                        this.threeEngine.setArtwork(backData, 'back');
                    }
                } catch (err) {
                    console.warn('Fallback to active view decal:', err);
                    const currentArtworkDataUrl = this.editor.exportPrintArtwork('png', 2);
                    if (currentArtworkDataUrl && this.threeEngine) {
                        this.threeEngine.setArtwork(currentArtworkDataUrl, this.activeView);
                    }
                }
            }, 80);
        },

        close3DPreview() {
            this.show3DModal = false;
        },

        /* ==================== PRINT COST CALCULATOR ==================== */
        openCostModal() {
            this.showCostModal = true;
            this.recalculateCost();
        },

        async recalculateCost() {
            try {
                const res = await fetch("{{ route('api.editor.calculate-cost') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        quantity: this.costQty,
                        print_method: this.costMethod,
                        print_locations: this.costLocations,
                        product_color: this.productColor,
                        fabric_id: this.selectedFabricId,
                        is_within_bounds: this.isWithinBounds,
                        estimated_dpi: 300,
                    })
                });

                const data = await res.json();
                if (data.success) {
                    this.costCalculation = data.calculation;
                    this.costWarnings = data.warnings;
                    this.costRecommendations = data.recommendations;
                }
            } catch (err) {
                console.error('Cost calculation error:', err);
            }
        },

        /* ==================== DIRECT ORDERING ENGINE ==================== */
        async proceedToOrder(customQty = null) {
            if (!this.editor) return;
            this.ordering = true;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Saving your custom design for checkout...');
            }

            try {
                const fullConfig = this.editor.exportDesignJSON();
                let previewFront = null;
                let previewBack = null;
                let previewLeftSleeve = null;
                let previewRightSleeve = null;

                if (typeof this.editor.getViewArtworkAsync === 'function') {
                    previewFront = await this.editor.getViewArtworkAsync('front', 'png', 1.5);
                    previewBack = await this.editor.getViewArtworkAsync('back', 'png', 1.5);
                    previewLeftSleeve = await this.editor.getViewArtworkAsync('left_sleeve', 'png', 1.5, 340, 190);
                    previewRightSleeve = await this.editor.getViewArtworkAsync('right_sleeve', 'png', 1.5, 340, 190);
                } else {
                    previewFront = this.editor.exportPrintArtwork('png', 1.5);
                }

                const res = await fetch("{{ route('editor.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        garment_type: this.garmentType,
                        customization_id: this.customizationId || '',
                        title: this.designTitle,
                        product_color: this.productColor,
                        color_mode: this.colorMode,
                        product_color_secondary: this.productColorSecondary,
                        gradient_angle: this.gradientAngle,
                        garment_size: this.garmentSize,
                        current_view: this.activeView === 'all_sections' ? 'front' : this.activeView,
                        fabric_id: this.selectedFabricId,
                        fabric_name: this.selectedFabricName,
                        jersey_pattern: this.jerseyPattern,
                        jersey_accent_color: this.jerseyAccentColor,
                        collar_style: this.collarStyle,
                        collar_color: this.collarColor,
                        cuff_color: this.cuffColor,
                        sleeve_stripe: this.sleeveStripe,
                        sleeve_text: this.sleeveText,
                        template_id: this.activeTemplateId,
                        front_canvas: fullConfig.front_canvas,
                        back_canvas: fullConfig.back_canvas,
                        left_sleeve_canvas: fullConfig.left_sleeve_canvas || { version: '6.0.0', objects: [] },
                        right_sleeve_canvas: fullConfig.right_sleeve_canvas || { version: '6.0.0', objects: [] },
                        preview_front: previewFront,
                        preview_back: previewBack,
                        preview_left_sleeve: previewLeftSleeve,
                        preview_right_sleeve: previewRightSleeve,
                    })
                });

                const data = await res.json();
                this.ordering = false;

                if (data.success && data.customization_id) {
                    this.customizationId = data.customization_id;
                    const targetQty = customQty || this.costQty || 1;
                    const checkoutUrl = "{{ route('checkout') }}?customization_id=" + data.customization_id +
                        "&product_id=" + this.productId +
                        "&size=" + encodeURIComponent(this.garmentSize) +
                        "&color=" + encodeURIComponent(this.productColor) +
                        "&fabric=" + encodeURIComponent(this.selectedFabricName || '') +
                        "&quantity=" + targetQty;

                    window.location.href = checkoutUrl;
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', data.message || 'Could not prepare order.');
                    }
                }
            } catch (err) {
                this.ordering = false;
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Error preparing order: ' + err.message);
                }
            }
        },

        async proceedToBulkOrder() {
            this.showCostModal = false;
            await this.proceedToOrder(this.costQty);
        }
    };
}
</script>
@endpush
@endsection
