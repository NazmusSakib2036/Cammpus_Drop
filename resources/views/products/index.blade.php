@extends('layouts.app')

@section('title', 'Explore Campus Merchandise Catalog — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-8 sm:py-12 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-slate-200 dark:border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Apparel Architecture</span>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    University Merchandise Catalog
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm mt-1 max-w-xl">
                    Engineered with premium fabric weights (220-360 GSM), boxy streetwear cuts, and full 3D customizer support.
                </p>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('products.index') }}" method="GET" class="w-full md:w-80 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hoodie, tee, jersey..." class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700/80 text-slate-900 dark:text-white text-sm focus:border-violet-500 focus:outline-none placeholder-slate-400 dark:placeholder-slate-500 shadow-xs">
                <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar">
            <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ !request('category') ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-800' }}">
                All Products
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('category') === $cat->slug ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-slate-800' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
            <div class="glass-card card-tilt rounded-3xl overflow-hidden p-5 flex flex-col justify-between border border-slate-200 dark:border-slate-800/80 group">
                <div>
                    <!-- Image with customizable badge -->
                    <div class="relative aspect-square rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 mb-4 border border-slate-200 dark:border-slate-800 flex items-center justify-center">
                        <img src="{{ $product->featured_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-3 group-hover:scale-105 transition duration-500" onerror="this.onerror=null; this.src='{{ $product->fallback_image_url }}';">
                        @if($product->is_customizable)
                            <div class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-cyan-500/20 text-cyan-700 dark:text-cyan-300 border border-cyan-500/30 backdrop-blur-md">
                                ⚡ 3D CUSTOMIZABLE
                            </div>
                        @endif
                        <div class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg text-xs font-black bg-white/90 dark:bg-slate-950/90 text-slate-900 dark:text-white backdrop-blur-md border border-slate-200 dark:border-transparent">
                            ৳{{ number_format($product->base_price) }}
                        </div>
                    </div>

                    <!-- Category & Title -->
                    <div class="space-y-1">
                        <span class="text-[11px] font-semibold text-violet-600 dark:text-violet-400 uppercase tracking-wider">
                            {{ $product->category->name }}
                        </span>
                        <h3 class="font-display font-bold text-base text-slate-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-cyan-300 transition line-clamp-1">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Min Bulk MOQ & Rating -->
                    <div class="flex items-center justify-between text-xs pt-3 mt-3 border-t border-slate-200 dark:border-slate-800/80 text-slate-500 dark:text-slate-400">
                        <span>Bulk MOQ: <strong class="text-slate-900 dark:text-white">{{ $product->min_bulk_quantity }} pcs</strong></span>
                        <span class="text-amber-500 dark:text-amber-400 font-bold">★ {{ $product->average_rating }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-2 pt-4">
                    <a href="{{ route('customizer.studio') }}?product_id={{ $product->id }}" class="py-2.5 px-3 rounded-xl bg-violet-600/10 hover:bg-violet-600 text-violet-700 dark:text-violet-300 hover:text-white border border-violet-500/30 text-xs font-bold text-center transition flex items-center justify-center gap-1">
                        <span>Customize 3D</span>
                    </a>
                    <a href="{{ route('products.show', $product->slug) }}" class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white text-xs font-semibold text-center border border-slate-200 dark:border-slate-700 transition">
                        View Details
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-3xl border border-slate-200 dark:border-slate-800">
                <p class="text-slate-600 dark:text-slate-400 text-sm">No merchandise found in this category.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block px-4 py-2 rounded-xl bg-violet-600 text-white text-xs font-bold shadow-md">
                    Clear Filters
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
