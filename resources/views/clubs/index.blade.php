@extends('layouts.app')

@section('title', 'University Clubs & Societies Directory — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-slate-200 dark:border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Campus Ecosystem</span>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-slate-900 dark:text-white mt-1">
                    University Clubs & Societies
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm mt-1 max-w-xl">
                    Discover official university organizations, explore custom batch collections, and join active merchandise voting hubs.
                </p>
            </div>
            <div>
                <a href="{{ route('clubs.event-planner') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-900 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-cyan-300 font-bold text-xs border border-slate-200 dark:border-slate-700 transition">
                    🎪 Event Merch Planner Tool &rarr;
                </a>
            </div>
        </div>

        <!-- Clubs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($clubs as $club)
            <div class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between border border-slate-200 dark:border-slate-800/80 group">
                <div>
                    <!-- Banner & Logo -->
                    <div class="relative h-32 bg-slate-200 dark:bg-slate-900 overflow-hidden">
                        @if($club->banner)
                            <img src="{{ $club->banner }}" alt="{{ $club->name }}" class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition duration-500">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
                        <div class="absolute -bottom-5 left-6 w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 p-1 border-2 border-violet-500 shadow-xl overflow-hidden">
                            <img src="{{ $club->logo ?? 'https://ui-avatars.com/api/?name=' . urlencode($club->name) }}" class="w-full h-full object-cover rounded-xl">
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 pt-8 space-y-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">{{ $club->university->name }}</span>
                            <h3 class="text-lg font-black font-display text-slate-900 dark:text-white group-hover:text-cyan-600 dark:group-hover:text-cyan-300 transition">
                                <a href="{{ route('clubs.show', $club->slug) }}">{{ $club->name }}</a>
                            </h3>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3 leading-relaxed">
                            {{ $club->description }}
                        </p>
                    </div>
                </div>

                <div class="p-6 pt-0 grid grid-cols-2 gap-2">
                    <a href="{{ route('clubs.show', $club->slug) }}" class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-semibold dark:text-slate-300 text-center transition">
                        Club Profile
                    </a>
                    <a href="{{ route('clubs.workspace', $club->slug) }}" class="py-2.5 px-3 rounded-xl bg-violet-600/10 hover:bg-violet-600 text-violet-600 hover:text-white dark:bg-violet-600/20 dark:text-violet-300 dark:hover:text-white border border-violet-500/30 text-xs font-bold text-center transition">
                        Workspace &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="pt-6">
            {{ $clubs->links() }}
        </div>
    </div>
</div>
@endsection

