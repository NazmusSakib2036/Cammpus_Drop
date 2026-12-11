@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' — Admin CampusDrop')
@section('page-title', 'Edit Product')

@php
    $specs = is_array($product->specifications) ? $product->specifications : [];
    $mConfig = $specs['mockup_config'] ?? [];
    $initGarmentType = old('default_model_type', $product->default_model_type ?? 'jersey');
    $initColor = old('mockup_garment_color', $mConfig['garment_color'] ?? '#0F172A');
    $initFrontArt = \App\Models\Product::normalizeImageUrl(old('front_artwork', $mConfig['front_artwork'] ?? ($product->gallery_images[1] ?? ''))) ?? '';
    $initBackArt = \App\Models\Product::normalizeImageUrl(old('back_artwork', $mConfig['back_artwork'] ?? ($product->gallery_images[2] ?? ''))) ?? '';
    $initFrontScale = (int) ($mConfig['front_scale'] ?? 100);
    $initFrontX = (int) ($mConfig['front_x'] ?? 0);
    $initFrontY = (int) ($mConfig['front_y'] ?? 0);
    $initBackScale = (int) ($mConfig['back_scale'] ?? 100);
    $initBackX = (int) ($mConfig['back_x'] ?? 0);
    $initBackY = (int) ($mConfig['back_y'] ?? 0);
    $initFrontText = (string) ($mConfig['front_text'] ?? '');
    $initFrontTextFont = (string) ($mConfig['front_text_font'] ?? 'Space Grotesk');
    $initFrontTextSize = (int) ($mConfig['front_text_size'] ?? 22);
    $initFrontTextColor = (string) ($mConfig['front_text_color'] ?? '#FFFFFF');
    $initFrontTextY = (int) ($mConfig['front_text_y'] ?? -65);
    $initBackText = (string) ($mConfig['back_text'] ?? '');
    $initBackTextFont = (string) ($mConfig['back_text_font'] ?? 'Space Grotesk');
    $initBackTextSize = (int) ($mConfig['back_text_size'] ?? 28);
    $initBackTextColor = (string) ($mConfig['back_text_color'] ?? '#FFFFFF');
    $initBackTextY = (int) ($mConfig['back_text_y'] ?? -75);
@endphp

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="adminProductEditApp()">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-1 text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline">&larr; Back to Products Catalog</a>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white mt-1.5">Edit Product: {{ $product->name }}</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Update pricing, mockup graphics, text positions, or active storefront visibility.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold transition">
                <span>View on Storefront ↗</span>
            </a>
            <a href="{{ route('editor.index', ['product_id' => $product->id]) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-violet-50 hover:bg-violet-100 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:hover:bg-violet-500/25 dark:text-violet-300 dark:border-violet-500/30 text-xs font-bold transition">
                <span>Open in 2D Studio ↗</span>
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-300 text-xs space-y-1">
        <div class="font-bold">Please resolve the following validation errors:</div>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="mockup_config" :value="mockupConfigJson">
        <input type="hidden" name="mockup_garment_color" :value="productColor">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT COLUMN: Form Controls (Col 7) -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- 1. Catalog Essentials Card -->
                <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
                    <h2 class="font-display font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                        <span>🏷️</span>
                        <span>Product Identity & Pricing</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Product Title *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15 font-semibold">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Category *</label>
                            <select name="category_id" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Base Retail Price (BDT) *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                                <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $product->base_price) }}" required
                                       class="w-full pl-8 pr-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-bold focus:outline-none focus:border-violet-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Garment Silhouette Preset *</label>
                            <select name="default_model_type" x-model="garmentType" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-violet-500 font-semibold">
                                <option value="jersey">🎽 Esports / Sports Jersey (Apex Raglan)</option>
                                <option value="hoodie">🧥 Heavyweight Streetwear Hoodie</option>
                                <option value="tshirt">👕 Boxy-Fit Heavy Cotton T-Shirt</option>
                                <option value="cap">🧢 6-Panel Structured Snapback Cap</option>
                                <option value="tote">👜 Minimalist Canvas Tote Bag</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Min Bulk Batch MOQ *</label>
                            <input type="number" name="min_bulk_quantity" value="{{ old('min_bulk_quantity', $product->min_bulk_quantity) }}" min="1" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-bold focus:outline-none focus:border-violet-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">URL Slug *</label>
                            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-mono focus:outline-none focus:border-violet-500">
                        </div>
                    </div>

                    <!-- Garment Color Picker Swatches -->
                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">Garment Color Palette</label>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="button" @click="productColor = '#0F172A'" class="w-8 h-8 rounded-full bg-[#0F172A] border-2 transition transform hover:scale-110" :class="productColor === '#0F172A' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Obsidian Black"></button>
                            <button type="button" @click="productColor = '#F8FAFC'" class="w-8 h-8 rounded-full bg-[#F8FAFC] border-2 transition transform hover:scale-110" :class="productColor === '#F8FAFC' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300'" title="Arctic White"></button>
                            <button type="button" @click="productColor = '#1E1B4B'" class="w-8 h-8 rounded-full bg-[#1E1B4B] border-2 transition transform hover:scale-110" :class="productColor === '#1E1B4B' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Midnight Navy"></button>
                            <button type="button" @click="productColor = '#7C3AED'" class="w-8 h-8 rounded-full bg-[#7C3AED] border-2 transition transform hover:scale-110" :class="productColor === '#7C3AED' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Electric Violet"></button>
                            <button type="button" @click="productColor = '#064E3B'" class="w-8 h-8 rounded-full bg-[#064E3B] border-2 transition transform hover:scale-110" :class="productColor === '#064E3B' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Forest Emerald"></button>
                            <button type="button" @click="productColor = '#881337'" class="w-8 h-8 rounded-full bg-[#881337] border-2 transition transform hover:scale-110" :class="productColor === '#881337' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Crimson Red"></button>
                            <button type="button" @click="productColor = '#334155'" class="w-8 h-8 rounded-full bg-[#334155] border-2 transition transform hover:scale-110" :class="productColor === '#334155' ? 'border-violet-500 ring-2 ring-violet-500/40' : 'border-slate-300 dark:border-slate-700'" title="Slate Grey"></button>
                            <div class="flex items-center gap-1.5 ml-2">
                                <input type="color" x-model="productColor" class="w-8 h-8 rounded-xl border border-slate-300 dark:border-slate-700 cursor-pointer bg-transparent p-0.5">
                                <span class="text-xs font-mono font-bold text-slate-500" x-text="productColor"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Description & Specifications</label>
                        <textarea name="description" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <!-- 2. Dual Artwork Uploads (Front & Back) Card -->
                <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                            <span>🎨</span>
                            <span>Custom Artwork Uploads (Front & Back)</span>
                        </h2>
                        <span class="text-[11px] text-cyan-600 dark:text-cyan-400 font-bold">Auto-centers onto mockup</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Front Artwork -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-violet-600"></span>
                                    <span>Front Side Artwork</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-400">Primary</span>
                            </div>

                            <input type="file" name="front_artwork_file" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                   @change="handleArtworkFile($event, 'front')"
                                   class="w-full text-xs text-slate-600 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-violet-600 file:text-white hover:file:bg-violet-500 cursor-pointer">

                            <div>
                                <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Front Artwork URL</label>
                                <input type="url" name="front_artwork" x-model="frontArtwork" placeholder="https://... logo.png"
                                       class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs">
                            </div>
                        </div>

                        <!-- Back Artwork (Optional) -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                                    <span>Back Side Artwork</span>
                                </span>
                                <span class="text-[10px] font-semibold text-cyan-600 dark:text-cyan-400">Optional 4th View</span>
                            </div>

                            <input type="file" name="back_artwork_file" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                   @change="handleArtworkFile($event, 'back')"
                                   class="w-full text-xs text-slate-600 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-cyan-600 file:text-white hover:file:bg-cyan-500 cursor-pointer">

                            <div>
                                <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Back Artwork URL</label>
                                <input type="url" name="back_artwork" x-model="backArtwork" placeholder="https://... back_art.png"
                                       class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Move, Resize & Custom Text Controls Card -->
                <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <button type="button" @click="controlSide = 'front'; activeView = 'front'"
                                    :class="controlSide === 'front' ? 'bg-violet-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs transition cursor-pointer">
                                Front Studio Controls
                            </button>
                            <button type="button" @click="controlSide = 'back'; activeView = 'back'"
                                    :class="controlSide === 'back' ? 'bg-cyan-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs transition cursor-pointer">
                                Back Studio Controls
                            </button>
                        </div>

                        <div class="flex items-center gap-1 text-[11px]">
                            <button type="button" @click="activeControlTab = 'artwork'" :class="activeControlTab === 'artwork' ? 'text-violet-600 dark:text-cyan-400 font-bold border-b-2 border-violet-600' : 'text-slate-400'" class="pb-0.5">Move/Scale Art</button>
                            <span class="text-slate-300">&bull;</span>
                            <button type="button" @click="activeControlTab = 'text'" :class="activeControlTab === 'text' ? 'text-violet-600 dark:text-cyan-400 font-bold border-b-2 border-violet-600' : 'text-slate-400'" class="pb-0.5">Custom Text</button>
                        </div>
                    </div>

                    <!-- TAB A: MOVE & RESIZE ARTWORK -->
                    <div x-show="activeControlTab === 'artwork'" class="space-y-4 text-xs">
                        <!-- Front Artwork Controls -->
                        <div x-show="controlSide === 'front'" class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">Front Artwork Scale</span>
                                    <span class="font-mono font-bold text-violet-600 dark:text-cyan-400" x-text="frontScale + '%'"></span>
                                </div>
                                <input type="range" min="20" max="180" x-model.number="frontScale" class="w-full accent-violet-600">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">Horizontal (X Offset)</span>
                                        <span class="font-mono text-slate-500" x-text="frontX + 'px'"></span>
                                    </div>
                                    <input type="range" min="-120" max="120" x-model.number="frontX" class="w-full accent-violet-600">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">Vertical (Y Offset)</span>
                                        <span class="font-mono text-slate-500" x-text="frontY + 'px'"></span>
                                    </div>
                                    <input type="range" min="-150" max="150" x-model.number="frontY" class="w-full accent-violet-600">
                                </div>
                            </div>

                            <!-- Position Presets for Front -->
                            <div>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Quick Position Presets</span>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" @click="setPreset('front', 'center')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🎯 Center Auto</button>
                                    <button type="button" @click="setPreset('front', 'left_chest')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🫀 Left Chest</button>
                                    <button type="button" @click="setPreset('front', 'pocket')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">📦 Pocket</button>
                                    <button type="button" @click="setPreset('front', 'full_front')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-violet-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🌟 Full Front</button>
                                </div>
                            </div>
                        </div>

                        <!-- Back Artwork Controls -->
                        <div x-show="controlSide === 'back'" class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">Back Artwork Scale</span>
                                    <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400" x-text="backScale + '%'"></span>
                                </div>
                                <input type="range" min="20" max="180" x-model.number="backScale" class="w-full accent-cyan-600">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">Horizontal (X Offset)</span>
                                        <span class="font-mono text-slate-500" x-text="backX + 'px'"></span>
                                    </div>
                                    <input type="range" min="-120" max="120" x-model.number="backX" class="w-full accent-cyan-600">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">Vertical (Y Offset)</span>
                                        <span class="font-mono text-slate-500" x-text="backY + 'px'"></span>
                                    </div>
                                    <input type="range" min="-150" max="150" x-model.number="backY" class="w-full accent-cyan-600">
                                </div>
                            </div>

                            <!-- Position Presets for Back -->
                            <div>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Quick Position Presets</span>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" @click="setPreset('back', 'center')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-cyan-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🎯 Center Auto</button>
                                    <button type="button" @click="setPreset('back', 'upper_back')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-cyan-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🔝 Upper Shoulder</button>
                                    <button type="button" @click="setPreset('back', 'full_back')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-cyan-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold">🌟 Full Back</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB B: CUSTOM TEXT TYPOGRAPHY -->
                    <div x-show="activeControlTab === 'text'" class="space-y-4 text-xs">
                        <!-- Front Text -->
                        <div x-show="controlSide === 'front'" class="space-y-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Front Custom Text</label>
                                <input type="text" x-model="frontText" placeholder="e.g. CSE BATCH 64 or VORTEX"
                                       class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Font Family</label>
                                    <select x-model="frontTextFont" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-semibold">
                                        <option value="Space Grotesk">Space Grotesk</option>
                                        <option value="Inter">Inter Clean</option>
                                        <option value="Impact">Impact Bold</option>
                                        <option value="Courier New">Courier Tech</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Font Size</label>
                                    <input type="number" min="10" max="60" x-model.number="frontTextSize" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Text Color</label>
                                    <input type="color" x-model="frontTextColor" class="w-full h-8 rounded-lg cursor-pointer bg-transparent border border-slate-300 dark:border-slate-700 p-0.5">
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">Text Vertical Position</span>
                                    <span class="font-mono text-slate-500" x-text="frontTextY + 'px'"></span>
                                </div>
                                <input type="range" min="-140" max="140" x-model.number="frontTextY" class="w-full accent-violet-600">
                            </div>
                        </div>

                        <!-- Back Text -->
                        <div x-show="controlSide === 'back'" class="space-y-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Back Custom Text (Player / Club Name)</label>
                                <input type="text" x-model="backText" placeholder="e.g. N. SAKIB #07"
                                       class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Font Family</label>
                                    <select x-model="backTextFont" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-semibold">
                                        <option value="Space Grotesk">Space Grotesk</option>
                                        <option value="Inter">Inter Clean</option>
                                        <option value="Impact">Impact Bold</option>
                                        <option value="Courier New">Courier Tech</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Font Size</label>
                                    <input type="number" min="10" max="60" x-model.number="backTextSize" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-bold">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 uppercase font-bold mb-1">Text Color</label>
                                    <input type="color" x-model="backTextColor" class="w-full h-8 rounded-lg cursor-pointer bg-transparent border border-slate-300 dark:border-slate-700 p-0.5">
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">Text Vertical Position</span>
                                    <span class="font-mono text-slate-500" x-text="backTextY + 'px'"></span>
                                </div>
                                <input type="range" min="-140" max="140" x-model.number="backTextY" class="w-full accent-cyan-600">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Publishing & Catalog Visibility -->
                <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_customizable" value="1" {{ old('is_customizable', $product->is_customizable) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Interactive 3D Studio</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-violet-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Storefront Visible</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.products') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                            Update Product & Mockups
                        </button>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: STICKY LIVE MOCKUP STUDIO (Col 5) -->
            <div class="lg:col-span-5 sticky top-6 space-y-4">
                
                <div class="bg-white dark:bg-[#111827] p-5 rounded-3xl border border-slate-200 dark:border-slate-800/90 shadow-xl overflow-hidden space-y-4">
                    
                    <!-- Studio Top Bar: Front/Back Toggle & Badge -->
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex items-center gap-1.5 p-1 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                            <button type="button" @click="activeView = 'front'; controlSide = 'front'"
                                    :class="activeView === 'front' ? 'bg-white dark:bg-slate-800 text-violet-600 dark:text-cyan-400 font-bold shadow-xs' : 'text-slate-500'"
                                    class="px-3 py-1 rounded-lg text-xs transition">
                                Front View
                            </button>
                            <button type="button" @click="activeView = 'back'; controlSide = 'back'"
                                    :class="activeView === 'back' ? 'bg-white dark:bg-slate-800 text-violet-600 dark:text-cyan-400 font-bold shadow-xs' : 'text-slate-500'"
                                    class="px-3 py-1 rounded-lg text-xs transition">
                                Back View
                            </button>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Live Mockup</span>
                        </div>
                    </div>

                    <!-- MOCKUP CANVAS VIEWPORT -->
                    <div class="relative aspect-[4/5] rounded-2xl bg-gradient-to-b from-slate-100 to-slate-200 dark:from-[#0B132B]/90 dark:to-[#070D1E] border border-slate-200 dark:border-slate-800 overflow-hidden flex items-center justify-center p-4 shadow-inner">
                        
                        <!-- GARMENT SVG SILHOUETTES -->
                        <div class="relative w-full h-full flex items-center justify-center">

                            <!-- 1. JERSEY SILHOUETTE -->
                            <template x-if="garmentType === 'jersey'">
                                <svg class="w-full h-full drop-shadow-xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path :fill="productColor" d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" stroke="#334155" stroke-width="2.5" />
                                    <path d="M260,112 L360,112 L310,172 Z" fill="#0B132B" stroke="#64748B" stroke-width="2.5" x-show="activeView === 'front'" />
                                    <path d="M255,108 C280,128 340,128 365,108 C345,120 275,120 255,108 Z" fill="#0B132B" stroke="#64748B" stroke-width="2.5" x-show="activeView === 'back'" />
                                    <path d="M190,68 C210,110 205,170 175,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />
                                    <path d="M430,68 C410,110 415,170 445,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />
                                </svg>
                            </template>

                            <!-- 2. HOODIE SILHOUETTE -->
                            <template x-if="garmentType === 'hoodie'">
                                <svg class="w-full h-full drop-shadow-xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path :fill="productColor" d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" stroke="#334155" stroke-width="2.5" />
                                    <path d="M190,82 C200,10 420,10 430,82 C390,52 230,52 190,82 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="2" />
                                    <path d="M205,78 C215,22 405,22 415,78 C380,62 240,62 205,78 Z" :fill="productColor" />
                                    <path d="M210,470 L410,470 L445,605 L175,605 Z" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="2" x-show="activeView === 'front'" />
                                </svg>
                            </template>

                            <!-- 3. T-SHIRT SILHOUETTE -->
                            <template x-if="garmentType === 'tshirt'">
                                <svg class="w-full h-full drop-shadow-xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path :fill="productColor" d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" stroke="#334155" stroke-width="2.5" />
                                    <path d="M195,65 C225,115 395,115 425,65 C395,95 225,95 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" x-show="activeView === 'front'" />
                                    <path d="M195,65 C225,85 395,85 425,65 C395,78 225,78 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" x-show="activeView === 'back'" />
                                </svg>
                            </template>

                            <!-- 4. CAP SILHOUETTE -->
                            <template x-if="garmentType === 'cap'">
                                <svg class="w-full h-full drop-shadow-xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path :fill="productColor" d="M130,420 C140,240 210,130 310,130 C410,130 480,240 490,420 Z" stroke="#334155" stroke-width="2.5" />
                                    <path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" :fill="productColor" stroke="#334155" stroke-width="2.5" x-show="activeView === 'front'" />
                                    <path d="M235,420 C250,360 370,360 385,420 Z" fill="#0B132B" stroke="#475569" stroke-width="2" x-show="activeView === 'back'" />
                                </svg>
                            </template>

                            <!-- 5. TOTE BAG SILHOUETTE -->
                            <template x-if="garmentType === 'tote'">
                                <svg class="w-full h-full drop-shadow-xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215" fill="none" stroke="#475569" stroke-width="14" stroke-linecap="round" />
                                    <path :fill="productColor" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" stroke="#334155" stroke-width="3" />
                                    <rect x="120" y="200" width="380" height="28" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="1.5" />
                                </svg>
                            </template>

                            <!-- PRINTABLE AREA BOUNDARY (AUTO-CENTERING OVERLAY) -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="relative w-44 h-56 sm:w-52 sm:h-64 border border-dashed border-violet-400/40 rounded-xl flex items-center justify-center overflow-visible">
                                    
                                    <!-- FRONT VIEW OVERLAY -->
                                    <div x-show="activeView === 'front'" class="relative w-full h-full flex items-center justify-center">
                                        <!-- Custom Front Typography -->
                                        <template x-if="frontText">
                                            <div class="absolute left-1/2 -translate-x-1/2 whitespace-nowrap font-bold tracking-wider uppercase text-center select-none"
                                                 :style="`top: calc(50% + ${frontTextY}px); font-family: ${frontTextFont}; font-size: ${frontTextSize}px; color: ${frontTextColor}; text-shadow: 0 2px 8px rgba(0,0,0,0.6);`"
                                                 x-text="frontText"></div>
                                        </template>

                                        <!-- Front Artwork Graphic -->
                                        <template x-if="frontArtwork">
                                            <img :src="frontArtwork" alt="Front Art"
                                                 class="max-w-full max-h-full object-contain pointer-events-none transition-transform"
                                                 :style="`transform: translate(${frontX}px, ${frontY}px) scale(${frontScale / 100});`">
                                        </template>
                                        <template x-if="!frontArtwork && !frontText">
                                            <div class="text-[11px] font-bold text-slate-400/80 text-center p-3 border border-slate-300/30 dark:border-slate-700/50 rounded-xl bg-white/20 dark:bg-black/20 backdrop-blur-xs">
                                                <span>Center Printable Zone</span>
                                                <div class="text-[9px] font-normal text-slate-400 mt-0.5">Upload front artwork or type text</div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- BACK VIEW OVERLAY -->
                                    <div x-show="activeView === 'back'" class="relative w-full h-full flex items-center justify-center">
                                        <!-- Custom Back Typography -->
                                        <template x-if="backText">
                                            <div class="absolute left-1/2 -translate-x-1/2 whitespace-nowrap font-bold tracking-wider uppercase text-center select-none"
                                                 :style="`top: calc(50% + ${backTextY}px); font-family: ${backTextFont}; font-size: ${backTextSize}px; color: ${backTextColor}; text-shadow: 0 2px 8px rgba(0,0,0,0.6);`"
                                                 x-text="backText"></div>
                                        </template>

                                        <!-- Back Artwork Graphic -->
                                        <template x-if="backArtwork">
                                            <img :src="backArtwork" alt="Back Art"
                                                 class="max-w-full max-h-full object-contain pointer-events-none transition-transform"
                                                 :style="`transform: translate(${backX}px, ${backY}px) scale(${backScale / 100});`">
                                        </template>
                                        <template x-if="!backArtwork && !backText">
                                            <div class="text-[11px] font-bold text-slate-400/80 text-center p-3 border border-slate-300/30 dark:border-slate-700/50 rounded-xl bg-white/20 dark:bg-black/20 backdrop-blur-xs">
                                                <span>Back Full-Frame Zone</span>
                                                <div class="text-[9px] font-normal text-slate-400 mt-0.5">Add player name or back artwork</div>
                                            </div>
                                        </template>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- Side Indicator Watermark -->
                        <div class="absolute bottom-3 left-3 px-2.5 py-1 rounded-lg bg-black/50 backdrop-blur-md text-[10px] font-mono font-bold text-white uppercase" x-text="activeView + ' view'"></div>
                    </div>

                    <!-- Storefront Presentation Preview Card -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs space-y-1.5">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Storefront Gallery Output:</span>
                        <div class="flex items-center gap-2 text-slate-700 dark:text-slate-300 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-violet-600"></span>
                            <span>1. Auto-Set Front Mockup (Main Cover)</span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-700 dark:text-slate-300 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                            <span>2. Auto-Set Back Mockup (Full-Frame)</span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-700 dark:text-slate-300 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>3. Standalone Front Graphic</span>
                        </div>
                        <template x-if="backArtwork">
                            <div class="flex items-center gap-2 text-cyan-600 dark:text-cyan-400 font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                                <span>4. Standalone Back Graphic (Active)</span>
                            </div>
                        </template>
                    </div>

                </div>

            </div>

        </div>
    </form>

</div>

@push('scripts')
<script>
function adminProductEditApp() {
    return {
        garmentType: @json($initGarmentType),
        productColor: @json($initColor),
        activeView: 'front',
        activeControlTab: 'artwork',
        controlSide: 'front',

        frontArtwork: @json($initFrontArt),
        backArtwork: @json($initBackArt),
        frontScale: {{ $initFrontScale }},
        frontX: {{ $initFrontX }},
        frontY: {{ $initFrontY }},
        backScale: {{ $initBackScale }},
        backX: {{ $initBackX }},
        backY: {{ $initBackY }},

        frontText: @json($initFrontText),
        frontTextFont: @json($initFrontTextFont),
        frontTextSize: {{ $initFrontTextSize }},
        frontTextColor: @json($initFrontTextColor),
        frontTextY: {{ $initFrontTextY }},
        backText: @json($initBackText),
        backTextFont: @json($initBackTextFont),
        backTextSize: {{ $initBackTextSize }},
        backTextColor: @json($initBackTextColor),
        backTextY: {{ $initBackTextY }},

        handleArtworkFile(e, side) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (event) => {
                if (side === 'front') {
                    this.frontArtwork = event.target.result;
                    this.frontScale = 100;
                    this.frontX = 0;
                    this.frontY = 0;
                    this.activeView = 'front';
                    this.controlSide = 'front';
                } else {
                    this.backArtwork = event.target.result;
                    this.backScale = 100;
                    this.backX = 0;
                    this.backY = 0;
                    this.activeView = 'back';
                    this.controlSide = 'back';
                }
            };
            reader.readAsDataURL(file);
        },

        setPreset(side, preset) {
            if (side === 'front') {
                if (preset === 'center') { this.frontX = 0; this.frontY = 0; this.frontScale = 100; }
                if (preset === 'left_chest') { this.frontX = -50; this.frontY = -60; this.frontScale = 50; }
                if (preset === 'pocket') { this.frontX = -50; this.frontY = -35; this.frontScale = 45; }
                if (preset === 'full_front') { this.frontX = 0; this.frontY = 0; this.frontScale = 135; }
            } else {
                if (preset === 'center') { this.backX = 0; this.backY = 0; this.backScale = 100; }
                if (preset === 'upper_back') { this.backX = 0; this.backY = -70; this.backScale = 85; }
                if (preset === 'full_back') { this.backX = 0; this.backY = 10; this.backScale = 135; }
            }
        },

        get mockupConfigJson() {
            return JSON.stringify({
                garment_type: this.garmentType,
                garment_color: this.productColor,
                front_artwork: this.frontArtwork,
                back_artwork: this.backArtwork,
                front_scale: this.frontScale,
                front_x: this.frontX,
                front_y: this.frontY,
                back_scale: this.backScale,
                back_x: this.backX,
                back_y: this.backY,
                front_text: this.frontText,
                front_text_font: this.frontTextFont,
                front_text_size: this.frontTextSize,
                front_text_color: this.frontTextColor,
                front_text_y: this.frontTextY,
                back_text: this.backText,
                back_text_font: this.backTextFont,
                back_text_size: this.backTextSize,
                back_text_color: this.backTextColor,
                back_text_y: this.backTextY
            });
        }
    };
}
</script>
@endpush
@endsection