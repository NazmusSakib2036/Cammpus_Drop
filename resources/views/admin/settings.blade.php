@extends('layouts.admin')

@section('title', 'Marketplace Pricing & Shipping Settings — Admin CampusDrop')
@section('page-title', 'Pricing & Shipping Rules')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <h1 class="text-2xl font-black font-display text-white">Shipping & Platform Pricing Engine</h1>
            <p class="text-xs text-slate-400">Configure delivery charges (Campus, Inside Dhaka, Outside Dhaka, Full Free Delivery Promo), print surcharges, and bulk tiers.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center gap-2">
        <span>✓</span>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- 1. SHIPPING & LOGISTICS CONFIGURATION -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <div class="border-b border-slate-800 pb-3 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <span>🚚 Delivery Charges & Campus Logistics</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Control delivery fees applied on the checkout page for students and customer orders.</p>
                </div>
                @php
                    $isFullFree = \App\Models\Setting::get('free_shipping_enabled', false);
                @endphp
                <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $isFullFree ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
                    {{ $isFullFree ? '🎁 Full Free Promo Active' : '📦 Standard Delivery Rates' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($shippingSettings as $s)
                <div class="space-y-2 p-4 rounded-2xl bg-slate-900/50 border border-slate-800/80 hover:border-slate-700 transition">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-200">
                            @if(str_contains($s->key, 'campus'))
                                🎓 {{ $s->label }}
                            @elseif(str_contains($s->key, 'inside'))
                                🏠 {{ $s->label }}
                            @elseif(str_contains($s->key, 'outside'))
                                🚚 {{ $s->label }}
                            @elseif(str_contains($s->key, 'enabled'))
                                🎁 {{ $s->label }}
                            @elseif(str_contains($s->key, 'threshold'))
                                🛒 {{ $s->label }}
                            @else
                                📍 {{ $s->label ?? ucwords(str_replace('_', ' ', $s->key)) }}
                            @endif
                        </label>
                    </div>

                    @if($s->type === 'boolean' || str_contains($s->key, 'enabled'))
                        <select name="{{ $s->key }}" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-bold focus:outline-none focus:border-violet-500">
                            <option value="0" {{ old($s->key, $s->value) == '0' ? 'selected' : '' }}>Disabled (Use standard delivery rates)</option>
                            <option value="1" {{ old($s->key, $s->value) == '1' ? 'selected' : '' }}>Active (100% Full Free Delivery for All Orders)</option>
                        </select>
                    @else
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                            <input type="number" step="0.01" name="{{ $s->key }}" value="{{ old($s->key, $s->value) }}" required class="w-full pl-7 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500">
                        </div>
                    @endif
                    <p class="text-[10px] text-slate-400 leading-relaxed">{{ $s->description }}</p>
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
                <p class="text-xs text-slate-400 mt-0.5">Control base print costs per placement and tier quantity thresholds used in the 2D Studio Cost Calculator.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($pricingSettings as $p)
                <div class="space-y-1.5 p-3 rounded-2xl bg-slate-900/40 border border-slate-800/60">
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
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-600 hover:from-violet-500 hover:to-cyan-500 text-white font-black text-xs shadow-xl shadow-violet-600/30 transition transform hover:-translate-y-0.5">
                Save Pricing & Shipping Configuration
            </button>
        </div>
    </form>
</div>
@endsection
