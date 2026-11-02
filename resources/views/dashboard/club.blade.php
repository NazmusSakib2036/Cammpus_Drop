@extends('layouts.app')

@section('title', 'Club Representative Dashboard — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <span class="text-xs font-bold text-violet-400 uppercase tracking-wider">{{ $club->university?->name ?? 'University Organization' }}</span>
                <h1 class="text-3xl font-black font-display text-white mt-1">{{ $club->name }}</h1>
                <p class="text-xs text-slate-400 mt-1">Manage bulk merchandise campaigns, approve community designs, and track preorders.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('campaigns.create') }}" class="px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
                    + Launch New Drop
                </a>
                <a href="{{ route('clubs.workspace', $club->slug) }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                    Review Hub
                </a>
            </div>
        </div>

        <!-- Active Drops Section -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-white">Active Campus Drops</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($campaigns as $camp)
                <div class="glass-card rounded-2xl p-5 border border-slate-800 space-y-3 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-bold text-white truncate">{{ $camp->title }}</span>
                            <span class="text-cyan-400 font-mono">{{ $camp->current_quantity }}/{{ $camp->target_quantity }} pcs</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-900 overflow-hidden mb-3">
                            <div class="h-full rounded-full bg-gradient-to-r from-violet-500 to-cyan-400" style="width: {{ $camp->progress_percentage }}%"></div>
                        </div>
                        <p class="text-xs text-slate-400 line-clamp-2">{{ $camp->description }}</p>
                    </div>

                    <a href="{{ route('campaigns.show', $camp->slug) }}" class="w-full py-2 rounded-xl bg-slate-800 hover:bg-violet-600 text-white text-xs font-bold text-center block transition">
                        Manage Campaign &rarr;
                    </a>
                </div>
                @empty
                <div class="col-span-full glass-panel p-8 rounded-2xl text-center text-xs text-slate-500">
                    No campaigns launched for this club yet.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Members Roster -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
            <h3 class="font-bold text-white text-base">Club Members & Reviewers ({{ $members->count() }})</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($members as $mem)
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-xs">
                    <img src="{{ $mem->user->avatar_url }}" class="w-8 h-8 rounded-lg object-cover">
                    <div>
                        <div class="font-bold text-white">{{ $mem->user->name }}</div>
                        <div class="text-[10px] text-slate-400 capitalize">{{ $mem->role }} &bull; {{ $mem->user->student_id ?? 'Member' }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection

