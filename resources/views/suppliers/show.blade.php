@extends('layouts.app')

@section('title', $supplier->company_name . ' — CampusDrop Supplier')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Header Profile Card -->
        <div class="glass-panel p-8 sm:p-10 rounded-3xl border border-slate-800 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            ✓ VERIFIED PARTNER
                        </span>
                        <span class="text-xs text-slate-400">Reg: {{ $supplier->registration_no }}</span>
                    </div>
                    <h1 class="text-3xl font-black font-display text-white">{{ $supplier->company_name }}</h1>
                    <p class="text-slate-400 text-xs mt-1">📍 {{ $supplier->address }}, {{ $supplier->city }}</p>
                </div>

                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-black text-amber-400">★ {{ $supplier->rating }}</div>
                        <div class="text-[10px] text-slate-400">Overall Score</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-black text-white">{{ $supplier->avg_lead_days }}</div>
                        <div class="text-[10px] text-slate-400">Days Turnaround</div>
                    </div>
                </div>
            </div>

            <p class="text-slate-300 text-sm leading-relaxed max-w-4xl pt-2 border-t border-slate-800/80">
                {{ $supplier->bio }}
            </p>

            @if($supplier->certifications)
            <div class="flex items-center gap-2 pt-2">
                <span class="text-xs text-slate-400 font-semibold">Certifications:</span>
                @foreach($supplier->certifications as $cert)
                    <span class="px-2.5 py-1 rounded-lg text-xs bg-slate-900 border border-slate-700 text-slate-200">{{ $cert }}</span>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Portfolio Gallery -->
        <div class="space-y-6">
            <h2 class="text-2xl font-black font-display text-white">Factory Portfolio & Production Samples</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($supplier->portfolios as $port)
                <div class="glass-card rounded-3xl overflow-hidden p-6 border border-slate-800 space-y-4">
                    <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-slate-900">
                        <img src="{{ $port->image_url }}" alt="{{ $port->title }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-base">{{ $port->title }}</h4>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $port->description }}</p>
                    </div>
                </div>
                @empty
                <p class="col-span-full text-slate-500 text-sm italic">No portfolio samples uploaded yet.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection

