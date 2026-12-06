@extends('layouts.app')

@section('title', $product->name . ' — CampusDrop')

@php
    $specs = is_array($product->specifications) ? $product->specifications : [];
    $mConfig = $specs['mockup_config'] ?? [];

    $frontMockup = $product->featured_image_url;

    // Back mockup full frame
    $backMockup = null;
    if (!empty($product->gallery_images[0])) {
        $backMockup = \App\Models\Product::normalizeImageUrl($product->gallery_images[0], $product->default_model_type);
    } elseif (!empty($mConfig['back_mockup_url'])) {
        $backMockup = \App\Models\Product::normalizeImageUrl($mConfig['back_mockup_url'], $product->default_model_type);
    } else {
        $backMockup = $frontMockup;
    }

    // Front Standalone Artwork
    $frontArt = null;
    if (!empty($mConfig['front_artwork'])) {
        $frontArt = \App\Models\Product::normalizeImageUrl($mConfig['front_artwork']) ?? $frontMockup;
    } elseif (!empty($product->gallery_images[1])) {
        $frontArt = \App\Models\Product::normalizeImageUrl($product->gallery_images[1]) ?? $frontMockup;
    } else {
        $frontArt = $frontMockup;
    }

    // Back Standalone Artwork (optional 4th image)
    $backArt = null;
    if (!empty($mConfig['back_artwork']) && $mConfig['back_artwork'] !== $frontArt) {
        $backArt = \App\Models\Product::normalizeImageUrl($mConfig['back_artwork']);
    } elseif (!empty($product->gallery_images[2])) {
        $backArt = \App\Models\Product::normalizeImageUrl($product->gallery_images[2]);
    }

    $galleryItems = [
        [
            'url' => $frontMockup,
            'title' => 'Front Mockup',
            'subtitle' => 'Auto-Set Apparel Silhouette',
            'badge' => '👕 Front View',
            'type' => 'mockup_front',
        ],
        [
            'url' => $backMockup,
            'title' => 'Back Mockup (Full Frame)',
            'subtitle' => 'Full-Frame Rear Production Spec',
            'badge' => '🧥 Back View',
            'type' => 'mockup_back',
        ],
        [
            'url' => $frontArt,
            'title' => 'Custom Front Artwork',
            'subtitle' => 'High-Definition Graphic',
            'badge' => '🎨 Front Graphic',
            'type' => 'artwork_front',
        ],
    ];

    if (!empty($backArt)) {
        $galleryItems[] = [
            'url' => $backArt,
            'title' => 'Custom Back Artwork',
            'subtitle' => 'Back Typography & Print Graphic',
            'badge' => '✨ Back Graphic',
            'type' => 'artwork_back',
        ];
    }
@endphp

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12" x-data="productDetailApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-slate-900 dark:hover:text-white">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-slate-900 dark:hover:text-white">Products</a>
            <span>/</span>
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-slate-900 dark:hover:text-white">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-slate-900 dark:text-white font-medium">{{ $product->name }}</span>
        </nav>

        <!-- Main Product Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left Column: Multi-Angle Gallery (Front Mockup, Back Mockup, Front Graphic, Back Graphic) -->
            <div class="lg:col-span-7 space-y-4">
                
                <!-- Main Featured Viewport with Zoom Lightbox -->
                <div class="relative aspect-square rounded-3xl overflow-hidden glass-panel border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 group shadow-lg flex items-center justify-center p-4">
                    <img :src="selectedImage" :alt="selectedTitle"
                         @click="lightboxOpen = true"
                         class="w-full h-full object-contain cursor-zoom-in transition-transform duration-300 group-hover:scale-[1.02]">
                    
                    <!-- View Badge -->
                    <div class="absolute top-4 left-4 flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-900/80 dark:bg-black/70 text-white backdrop-blur-md border border-white/10 shadow-md" x-text="selectedBadge"></span>
                        <span class="text-[10px] text-slate-500 dark:text-slate-400 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xs px-2 py-0.5 rounded-md font-semibold hidden sm:inline" x-text="totalGalleryCount + ' angles'"></span>
                    </div>

                    <!-- Click to Enlarge Pill -->
                    <button type="button" @click="lightboxOpen = true" class="absolute top-4 right-4 p-2 rounded-xl bg-white/80 dark:bg-slate-900/80 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 backdrop-blur-md border border-slate-200 dark:border-slate-700 shadow-md transition opacity-0 group-hover:opacity-100" title="Zoom full frame">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                    </button>

                    @if($product->is_customizable)
                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between p-3 rounded-2xl bg-white/95 dark:bg-slate-950/90 backdrop-blur-md border border-slate-200 dark:border-slate-700/80 shadow-md">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-pulse"></span>
                            <span class="text-slate-800 dark:text-slate-200 font-semibold">Live 3D & 2D Merch Studio Enabled</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('editor.index', ['product_id' => $product->id]) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 font-bold text-slate-700 dark:text-slate-200 text-xs transition">
                                2D Studio
                            </a>
                            <a href="{{ route('customizer.studio') }}?product_id={{ $product->id }}" class="px-3.5 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-md shadow-violet-600/30 transition flex items-center gap-1">
                                <span>3D Studio</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- 3 to 4 Multi-Image Gallery Switcher Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-{{ count($galleryItems) }} gap-3">
                    @foreach($galleryItems as $idx => $gItem)
                    <button type="button"
                            @click="selectGalleryItem('{{ $gItem['url'] }}', '{{ $gItem['badge'] }}', '{{ $gItem['title'] }}')"
                            class="p-2.5 rounded-2xl text-left border-2 transition flex items-center gap-3 cursor-pointer group"
                            :class="selectedImage === '{{ $gItem['url'] }}' ? 'border-violet-500 bg-violet-50/50 dark:bg-violet-950/20 shadow-sm' : 'border-slate-200 dark:border-slate-800 hover:border-slate-400 bg-white dark:bg-slate-900/60 opacity-80 hover:opacity-100'">
                        
                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shrink-0 p-1 flex items-center justify-center">
                            <img src="{{ $gItem['url'] }}" alt="{{ $gItem['title'] }}" class="w-full h-full object-contain">
                        </div>

                        <div class="min-w-0">
                            <div class="text-[10px] font-bold text-violet-600 dark:text-cyan-400 uppercase tracking-wider truncate">
                                {{ $gItem['badge'] }}
                            </div>
                            <div class="text-xs font-bold text-slate-900 dark:text-white truncate mt-0.5">
                                {{ $gItem['title'] }}
                            </div>
                            <div class="text-[10px] text-slate-500 truncate hidden sm:block">
                                {{ $gItem['subtitle'] }}
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>

            </div>

            <!-- Right Column: Specs, Sizing, Bulk Estimator & Order -->
            <div class="lg:col-span-5 space-y-6">
                
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">{{ $product->category->name }}</span>
                    <h1 class="text-2xl sm:text-3xl font-black font-display text-slate-900 dark:text-white mt-1">
                        {{ $product->name }}
                    </h1>
                    <div class="flex items-center gap-4 mt-2 text-xs">
                        <span class="text-amber-500 dark:text-amber-400 font-bold flex items-center gap-1">
                            ★ {{ $product->average_rating }}
                            <span class="text-slate-500 dark:text-slate-400">({{ $product->reviews_count }} reviews)</span>
                        </span>
                        <span class="text-slate-400 dark:text-slate-500">&bull;</span>
                        <span class="text-emerald-600 dark:text-emerald-400 font-medium">In Stock for Custom Production</span>
                    </div>
                </div>

                <!-- Price & Base Info -->
                <div class="p-4 rounded-2xl glass-panel border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-xs block">Standard Sample Price</span>
                        <span class="text-2xl font-black text-slate-900 dark:text-white">BDT {{ number_format($product->base_price) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-500 dark:text-slate-400 text-xs block">Bulk Discounts</span>
                        <span class="text-xs font-bold text-cyan-600 dark:text-cyan-400">Up to 28% off (50+ pcs)</span>
                    </div>
                </div>

                <p class="text-slate-600 dark:text-slate-400 text-xs leading-relaxed">
                    {{ $product->description }}
                </p>

                <!-- Color Swatches Selection (with Live CMYK Code) -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        Choose Color: <span class="text-violet-600 dark:text-violet-400" x-text="selectedColor">Obsidian Black</span>
                        <span class="ml-1.5 px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 font-mono text-[10px] text-cyan-600 dark:text-cyan-400"
                              x-text="({
                                  'Obsidian Black': 'CMYK(64, 45, 0, 84) • #0F172A',
                                  'Electric Violet': 'CMYK(48, 76, 0, 7) • #7C3AED',
                                  'Arctic White': 'CMYK(2, 1, 0, 1) • #F8FAFC',
                                  'Midnight Indigo': 'CMYK(60, 64, 0, 71) • #1E1B4B',
                                  'Forest Emerald': 'CMYK(92, 0, 24, 69) • #064E3B'
                              }[selectedColor] || selectedColor)"></span>
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="selectedColor = 'Obsidian Black'" class="w-8 h-8 rounded-full bg-[#0F172A] border-2 transition" :class="selectedColor === 'Obsidian Black' ? 'border-violet-400 scale-110 shadow-lg' : 'border-slate-700'"></button>
                        <button type="button" @click="selectedColor = 'Electric Violet'" class="w-8 h-8 rounded-full bg-[#7C3AED] border-2 transition" :class="selectedColor === 'Electric Violet' ? 'border-white scale-110 shadow-lg' : 'border-slate-700'"></button>
                        <button type="button" @click="selectedColor = 'Arctic White'" class="w-8 h-8 rounded-full bg-[#F8FAFC] border-2 transition" :class="selectedColor === 'Arctic White' ? 'border-cyan-400 scale-110 shadow-lg' : 'border-slate-400'" style="box-shadow: 0 0 0 1px #cbd5e1;"></button>
                        <button type="button" @click="selectedColor = 'Midnight Indigo'" class="w-8 h-8 rounded-full bg-[#1E1B4B] border-2 transition" :class="selectedColor === 'Midnight Indigo' ? 'border-indigo-400 scale-110 shadow-lg' : 'border-slate-700'"></button>
                        <button type="button" @click="selectedColor = 'Forest Emerald'" class="w-8 h-8 rounded-full bg-[#064E3B] border-2 transition" :class="selectedColor === 'Forest Emerald' ? 'border-emerald-400 scale-110 shadow-lg' : 'border-slate-700'"></button>
                    </div>
                </div>

                <!-- Size Selection & Smart Size Recommendation Tool -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-slate-700 dark:text-slate-300">Select Size</label>
                        <button type="button" @click="showSizeModal = true" class="text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:text-cyan-500 dark:hover:text-cyan-300 flex items-center gap-1">
                            <span>📏 Smart Size Recommendation</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-5 gap-2">
                        <template x-for="sz in ['S', 'M', 'L', 'XL', 'XXL']" :key="sz">
                            <button type="button" @click="selectedSize = sz" :class="selectedSize === sz ? 'bg-violet-600 text-white font-bold border-violet-500' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border-slate-200 dark:border-slate-700 hover:border-slate-400'" class="py-2.5 rounded-xl border text-xs text-center transition">
                                <span x-text="sz"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Quantity & Order Actions -->
                <div class="space-y-4 pt-2">
                    <div class="flex items-center gap-3">
                        <div class="w-32">
                            <label class="block text-[11px] text-slate-500 dark:text-slate-400 mb-1">Quantity</label>
                            <input type="number" min="1" max="500" x-model.number="quantity" @input="updateEstimatedPrice()" class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm text-center font-bold focus:border-violet-500 focus:outline-none">
                        </div>
                        <div class="flex-1">
                            <label class="block text-[11px] text-slate-500 dark:text-slate-400 mb-1">Estimated Unit Price</label>
                            <div class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-cyan-600 dark:text-cyan-400 font-bold text-sm">
                                ৳<span x-text="estimatedUnitPrice">{{ number_format($product->base_price) }}</span> / pc
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a :href="'{{ route('customizer.studio') }}?product_id={{ $product->id }}&color=' + encodeURIComponent(selectedColor)" class="py-3.5 px-4 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs text-center shadow-lg shadow-violet-600/30 transition flex items-center justify-center gap-2">
                            <span>⚡ Customize in 3D</span>
                        </a>

                        <a :href="'{{ route('checkout') }}?product_id={{ $product->id }}&size=' + selectedSize + '&color=' + encodeURIComponent(selectedColor) + '&quantity=' + quantity" class="py-3.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-900 dark:bg-slate-800 dark:hover:bg-slate-700 font-bold dark:text-white text-xs text-center border border-slate-200 dark:border-slate-700 transition flex items-center justify-center gap-2">
                            <span>Direct Checkout</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Specifications Accordion -->
                @php
                    $displaySpecs = collect(is_array($product->specifications) ? $product->specifications : [])
                        ->reject(fn ($val, $key) => $key === 'mockup_config' || empty($val))
                        ->map(fn ($val) => is_array($val) ? implode(', ', array_filter($val, 'is_scalar')) : (string) $val)
                        ->filter();
                @endphp
                @if($displaySpecs->isNotEmpty())
                <div class="p-4 rounded-2xl glass-panel border border-slate-200 dark:border-slate-800 space-y-2 text-xs">
                    <span class="font-bold text-slate-900 dark:text-white block uppercase tracking-wider text-[11px]">Technical Specifications</span>
                    <div class="grid grid-cols-2 gap-2 text-slate-500 dark:text-slate-400 pt-1">
                        @foreach($displaySpecs as $key => $val)
                        <div>
                            <span class="text-slate-400 dark:text-slate-500 block text-[10px]">{{ $key }}</span>
                            <span class="text-slate-800 dark:text-slate-200 font-medium">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>

        <!-- SMART SIZE RECOMMENDATION MODAL -->
        <div x-show="showSizeModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="glass-panel max-w-md w-full p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-5 shadow-2xl relative" @click.outside="showSizeModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                    <h3 class="font-bold text-slate-900 dark:text-white text-base">Smart Garment Size Estimator</h3>
                    <button type="button" @click="showSizeModal = false" class="text-slate-500 hover:text-slate-900 dark:hover:text-white">&times;</button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Your Height (cm)</label>
                        <input type="number" x-model.number="sizeForm.height" placeholder="e.g. 175" class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:border-violet-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Your Weight (kg)</label>
                        <input type="number" x-model.number="sizeForm.weight" placeholder="e.g. 68" class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm focus:border-violet-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Preferred Fit</label>
                        <select x-model="sizeForm.fit" class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm">
                            <option value="regular">Regular Fit (Standard)</option>
                            <option value="oversized">Oversized Streetwear (Baggy Drop-Shoulder)</option>
                            <option value="slim">Athletic / Slim Fit</option>
                        </select>
                    </div>

                    <button type="button" @click="calculateSize()" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition">
                        Calculate Recommendation
                    </button>

                    <template x-if="sizeResult">
                        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-violet-500/40 text-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500 dark:text-slate-400">Recommended Size:</span>
                                <span class="text-xl font-black text-cyan-600 dark:text-cyan-300" x-text="sizeResult.recommended_size"></span>
                            </div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed" x-text="sizeResult.disclaimer"></div>
                            <button type="button" @click="selectedSize = sizeResult.recommended_size; showSizeModal = false" class="w-full py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs mt-2">
                                Apply This Size
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Full-Screen Lightbox Zoom Modal -->
        <div x-show="lightboxOpen" x-cloak x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-md"
             @keydown.escape.window="lightboxOpen = false">
            <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center">
                <button type="button" @click="lightboxOpen = false" class="absolute -top-12 right-0 text-white/80 hover:text-white text-sm font-bold py-1 px-3 rounded-lg bg-white/10 hover:bg-white/20 transition cursor-pointer">&times; Close</button>
                <div class="p-3 bg-white/5 rounded-2xl border border-white/10 max-h-[85vh] overflow-hidden flex items-center justify-center">
                    <img :src="selectedImage" :alt="selectedTitle" class="max-h-[75vh] w-auto object-contain rounded-xl shadow-2xl">
                </div>
                <div class="mt-3 text-center text-xs font-bold text-white tracking-wider uppercase" x-text="selectedBadge + ' — ' + selectedTitle"></div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function productDetailApp() {
    return {
        selectedImage: '{{ $galleryItems[0]['url'] }}',
        selectedBadge: '{{ $galleryItems[0]['badge'] }}',
        selectedTitle: '{{ $galleryItems[0]['title'] }}',
        totalGalleryCount: {{ count($galleryItems) }},
        lightboxOpen: false,
        selectedColor: 'Obsidian Black',
        selectedSize: 'L',
        quantity: 1,
        estimatedUnitPrice: {{ $product->base_price }},
        showSizeModal: false,
        sizeForm: { height: 175, weight: 68, fit: 'regular' },
        sizeResult: null,

        selectGalleryItem(url, badge, title) {
            this.selectedImage = url;
            this.selectedBadge = badge;
            this.selectedTitle = title;
        },

        async updateEstimatedPrice() {
            if (this.quantity < 1) this.quantity = 1;
            try {
                const res = await fetch("{{ route('api.products.estimate-price') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        base_price: {{ $product->base_price }},
                        quantity: this.quantity,
                    })
                });
                const data = await res.json();
                this.estimatedUnitPrice = data.final_per_unit_price;
            } catch(e) {}
        },

        async calculateSize() {
            try {
                const res = await fetch("{{ route('api.products.recommend-size') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.sizeForm)
                });
                const data = await res.json();
                this.sizeResult = data;
            } catch(e) {}
        }
    };
}
</script>
@endpush
@endsection

