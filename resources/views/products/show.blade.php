@extends('layouts.app')

@section('title', $product->name . ' — CampusDrop')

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
            
            <!-- Left Column: Gallery & 3D Teaser -->
            <div class="lg:col-span-7 space-y-4">
                <div class="relative aspect-square rounded-3xl overflow-hidden glass-panel border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 group">
                    <img :src="selectedImage" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    
                    @if($product->is_customizable)
                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between p-3 rounded-2xl bg-white/90 dark:bg-slate-950/85 backdrop-blur-md border border-slate-200 dark:border-slate-700/80 shadow-md">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400 animate-pulse"></span>
                            <span class="text-slate-800 dark:text-slate-300 font-semibold">Available for full 360° 3D Customization</span>
                        </div>
                        <a href="{{ route('customizer.studio') }}?product_id={{ $product->id }}" class="px-4 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-md shadow-violet-600/30 transition">
                            Open in 3D Studio &rarr;
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Gallery Thumbnails -->
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    <button type="button" @click="selectedImage = '{{ $product->featured_image }}'" class="w-20 h-20 rounded-2xl overflow-hidden border-2 transition" :class="selectedImage === '{{ $product->featured_image }}' ? 'border-violet-500' : 'border-slate-200 dark:border-slate-800 opacity-60'">
                        <img src="{{ $product->featured_image }}" class="w-full h-full object-cover">
                    </button>
                    @if($product->gallery_images)
                        @foreach($product->gallery_images as $gImg)
                        <button type="button" @click="selectedImage = '{{ $gImg }}'" class="w-20 h-20 rounded-2xl overflow-hidden border-2 transition" :class="selectedImage === '{{ $gImg }}' ? 'border-violet-500' : 'border-slate-200 dark:border-slate-800 opacity-60'">
                            <img src="{{ $gImg }}" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    @endif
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

                <!-- Color Swatches Selection -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        Choose Color: <span class="text-violet-600 dark:text-violet-400" x-text="selectedColor">Obsidian Black</span>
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
                @if($product->specifications)
                <div class="p-4 rounded-2xl glass-panel border border-slate-200 dark:border-slate-800 space-y-2 text-xs">
                    <span class="font-bold text-slate-900 dark:text-white block uppercase tracking-wider text-[11px]">Technical Specifications</span>
                    <div class="grid grid-cols-2 gap-2 text-slate-500 dark:text-slate-400 pt-1">
                        @foreach($product->specifications as $key => $val)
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

    </div>
</div>

@push('scripts')
<script>
function productDetailApp() {
    return {
        selectedImage: '{{ $product->featured_image }}',
        selectedColor: 'Obsidian Black',
        selectedSize: 'L',
        quantity: 1,
        estimatedUnitPrice: {{ $product->base_price }},
        showSizeModal: false,
        sizeForm: { height: 175, weight: 68, fit: 'regular' },
        sizeResult: null,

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

