@extends('layouts.app')

@section('title', $club->name . ' — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Club Banner Header -->
        <div class="relative rounded-3xl overflow-hidden glass-panel border border-slate-800 bg-slate-900">
            <div class="h-48 sm:h-64 relative overflow-hidden">
                @if($club->banner)
                    <img src="{{ $club->banner }}" class="w-full h-full object-cover opacity-60">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
            </div>

            <div class="p-6 sm:p-8 relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6 -mt-16 sm:-mt-20">
                <div class="flex items-end gap-5">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-slate-950 p-1.5 border-4 border-violet-500 shadow-2xl overflow-hidden shrink-0">
                        <img src="{{ $club->logo ?? 'https://ui-avatars.com/api/?name=' . urlencode($club->name) }}" class="w-full h-full object-cover rounded-2xl">
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-violet-400 uppercase tracking-wider">{{ $club->university->name }}</span>
                            @if($club->is_verified)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">VERIFIED CLUB</span>
                            @endif
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black font-display text-white">{{ $club->name }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('clubs.workspace', $club->slug) }}" class="px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
                        ⚡ Enter Collaborative Studio
                    </a>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-3">
            <h3 class="font-bold text-white text-base">About the Organization</h3>
            <p class="text-slate-300 text-sm leading-relaxed max-w-4xl">
                {{ $club->description }}
            </p>
        </div>

        <!-- Official Merchandise Campaigns -->
        <div class="space-y-6">
            <h2 class="text-2xl font-black font-display text-white">Active Club Drops & Campaigns</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($club->campaigns as $camp)
                <div class="glass-card rounded-2xl overflow-hidden p-4 border border-slate-800 flex flex-col justify-between">
                    <div>
                        <div class="aspect-[16/9] rounded-xl overflow-hidden bg-slate-950 mb-3">
                            <img src="{{ $camp->cover_image }}" class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-white text-sm line-clamp-1">{{ $camp->title }}</h4>
                        <div class="text-xs text-slate-400 mt-1">{{ $camp->current_quantity }} / {{ $camp->target_quantity }} pcs ordered</div>
                    </div>
                    <a href="{{ route('campaigns.show', $camp->slug) }}" class="mt-4 py-2 rounded-xl bg-violet-600/20 hover:bg-violet-600 text-violet-300 hover:text-white font-bold text-xs text-center border border-violet-500/30 transition">
                        Join Drop &rarr;
                    </a>
                </div>
                @empty
                <p class="col-span-full text-slate-500 text-sm italic">No active campaigns right now.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection

