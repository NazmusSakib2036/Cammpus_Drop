@extends('layouts.app')

@section('title', 'Marketplace Pricing & Shipping Settings — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Shipping & Platform Pricing Engine</h1>
                <p class="text-xs text-slate-400">Configure logistics fees, campus booth pickup rules, base print charges, and bulk volume discount percentages.</p>
            </div>
        </div>

        @include('admin.nav', ['active' => 'settings'])

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- 1. SHIPPING & LOGISTICS CONFIGURATION -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
                <div class="border-b border-slate-800 pb-3">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <span>🚚 Delivery & Campus Logistics</span>
                    </h3>
                    <p class="text-xs text-slate-400">Set direct checkout shipping rates for Dhaka city, national couriers, and campus booths.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($shippingSettings as $s)
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-300">{{ $s->label ?? ucwords(str_replace('_', ' ', $s->key)) }}</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                            <input type="number" step="0.01" name="{{ $s->key }}" value="{{ old($s->key, $s->value) }}" required class="w-full pl-7 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500">
                        </div>
                        <p class="text-[10px] text-slate-500 leading-tight">{{ $s->description }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- 2. BASE CUSTOMIZATION & PRINT FEES -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
                <div class="border-b border-slate-800 pb-3">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <span>🖨️ Production Print Surcharges & Bulk Tiers</span>
                    </h3>
                    <p class="text-xs text-slate-400">Control base print costs per placement and tier quantity thresholds used in the 2D Studio Cost Calculator.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($pricingSettings as $p)
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-300">{{ $p->label ?? ucwords(str_replace('_', ' ', $p->key)) }}</label>
                        <div class="relative">
                            @if(str_contains($p->key, 'discount'))
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">%</span>
                                <input type="number" step="1" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required class="w-full pl-3 pr-7 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500">
                            @elseif(str_contains($p->key, 'fee'))
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                                <input type="number" step="0.01" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required class="w-full pl-7 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500">
                            @else
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">pcs</span>
                                <input type="number" step="1" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required class="w-full pl-3 pr-8 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500">
                            @endif
                        </div>
                        <p class="text-[10px] text-slate-500 leading-tight">{{ $p->description }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-4">
                <button type="submit" class="px-8 py-3 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-600 hover:from-violet-500 hover:to-cyan-500 text-white font-black text-xs shadow-xl shadow-violet-600/30 transition transform hover:-translate-y-0.5">
                    Save Pricing & Shipping Configuration
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

