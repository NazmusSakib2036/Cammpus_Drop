@extends('layouts.app')

@section('title', 'Group Order Campaigns & Volume Tiers — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-slate-200 dark:border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Campus Volume Pricing</span>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    Active Group Order Drops
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm mt-1 max-w-xl">
                    Join live campus batches. As orders accumulate towards milestone tiers, the unit price automatically reduces for every participant!
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('campaigns.create') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition">
                    + Launch New Drop
                </a>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar text-xs">
            <a href="{{ route('campaigns.index') }}" class="px-4 py-2 rounded-xl font-bold transition {{ !request('status') || request('status') === 'active' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                Active Live Drops
            </a>
            <a href="{{ route('campaigns.index', ['status' => 'target_reached']) }}" class="px-4 py-2 rounded-xl font-bold transition {{ request('status') === 'target_reached' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                Target Reached
            </a>
            <a href="{{ route('campaigns.index', ['status' => 'in_production']) }}" class="px-4 py-2 rounded-xl font-bold transition {{ request('status') === 'in_production' ? 'bg-violet-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                In Production
            </a>
        </div>

        <!-- Campaigns Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($campaigns as $camp)
            <div class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between border border-slate-200 dark:border-slate-800/80">
                <div>
                    <!-- Image -->
                    <div class="relative aspect-[16/9] overflow-hidden bg-slate-100 dark:bg-slate-950">
                        <img src="{{ $camp->cover_image }}" alt="{{ $camp->title }}" class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-violet-600/90 text-white backdrop-blur-md">
                            {{ $camp->club?->name ?? 'Campus Special' }}
                        </div>
                        <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-900/80 text-cyan-300 backdrop-blur-md">
                            From BDT {{ number_format($camp->current_tier_price) }}
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-6 space-y-4">
                        <h3 class="font-display font-black text-lg text-slate-900 dark:text-white line-clamp-1">
                            <a href="{{ route('campaigns.show', $camp->slug) }}" class="hover:text-cyan-600 dark:hover:text-cyan-300 transition">{{ $camp->title }}</a>
                        </h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $camp->description }}
                        </p>

                        <!-- Progress Bar -->
                        <div class="space-y-1.5 pt-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $camp->current_quantity }} / {{ $camp->target_quantity }} pcs</span>
                                <span class="font-bold text-violet-600 dark:text-violet-400">{{ $camp->progress_percentage }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-violet-500 to-cyan-400 transition-all duration-700" style="width: {{ $camp->progress_percentage }}%"></div>
                            </div>
                        </div>

                        <!-- Tiers -->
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

                <div class="p-6 pt-0">
                    <a href="{{ route('campaigns.show', $camp->slug) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-violet-600 text-slate-900 hover:text-white dark:bg-slate-800 dark:hover:bg-violet-600 font-bold dark:text-white text-xs flex items-center justify-center gap-1.5 transition">
                        <span>View Drop & Select Size</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-3xl border border-slate-200 dark:border-slate-800">
                <p class="text-slate-500 dark:text-slate-400 text-sm">No campaigns found under this filter.</p>
            </div>
            @endforelse
        </div>

        <div class="pt-6">
            {{ $campaigns->links() }}
        </div>
    </div>
</div>
@endsection

