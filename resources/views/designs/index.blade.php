@extends('layouts.app')

@section('title', 'Campus Community Designs & Streetwear Gallery — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-slate-200 dark:border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-pink-600 dark:text-pink-400">Creator Marketplace</span>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    Campus Community Designs
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm mt-1 max-w-xl">
                    Discover artwork created by university graphic designers and AI studio creators. Like, vote, or launch them in 3D.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('ai-studio.index') }}" class="px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition">
                    ✨ Create with AI Studio
                </a>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2">
                <a href="{{ route('designs.index', ['sort' => 'popular']) }}" class="px-3.5 py-2 rounded-xl font-bold transition {{ request('sort', 'popular') === 'popular' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    🔥 Most Popular
                </a>
                <a href="{{ route('designs.index', ['sort' => 'newest']) }}" class="px-3.5 py-2 rounded-xl font-bold transition {{ request('sort') === 'newest' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    ✨ Newest First
                </a>
                <a href="{{ route('designs.index', ['sort' => 'sales']) }}" class="px-3.5 py-2 rounded-xl font-bold transition {{ request('sort') === 'sales' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    👕 Top Produced
                </a>
            </div>

            <form action="{{ route('designs.index') }}" method="GET" class="w-full sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search designs..." class="w-full px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:border-violet-500 focus:outline-none">
            </form>
        </div>

        <!-- Designs Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($designs as $design)
            <div class="glass-card rounded-2xl overflow-hidden p-4 space-y-3 group flex flex-col justify-between border border-slate-200 dark:border-slate-800">
                <div>
                    <div class="relative aspect-square rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-900 mb-3">
                        <img src="{{ $design->preview_image }}" alt="{{ $design->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-lg bg-white/90 dark:bg-slate-950/80 backdrop-blur-md text-[11px] font-bold text-pink-600 dark:text-pink-400 flex items-center gap-1 shadow-sm">
                            <span>❤️</span>
                            <span>{{ $design->likes_count }}</span>
                        </div>
                    </div>

                    <span class="text-[10px] text-violet-600 dark:text-violet-400 font-bold uppercase tracking-wider block">
                        {{ $design->club?->name ?? 'Independent Creator' }}
                    </span>
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm line-clamp-1 group-hover:text-cyan-600 dark:group-hover:text-cyan-300 transition">
                        <a href="{{ route('designs.show', $design->slug) }}">{{ $design->title }}</a>
                    </h3>
                    <p class="text-[11px] text-slate-600 dark:text-slate-400 line-clamp-2 mt-1 leading-relaxed">
                        {{ $design->description }}
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800/80 flex items-center justify-between text-xs">
                    <span class="text-slate-500 dark:text-slate-400">{{ $design->sales_count }} sold</span>
                    <a href="{{ route('customizer.studio') }}?design_id={{ $design->id }}" class="px-3 py-1.5 rounded-lg bg-violet-600/10 hover:bg-violet-600 text-violet-600 dark:text-violet-300 hover:text-white dark:hover:text-white font-bold transition">
                        Customize in 3D &rarr;
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full glass-panel p-12 text-center rounded-3xl border border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-sm">
                No community designs found under this search query.
            </div>
            @endforelse
        </div>

        <div class="pt-6">
            {{ $designs->links() }}
        </div>
    </div>
</div>
@endsection

