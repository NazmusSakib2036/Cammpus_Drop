@extends('layouts.admin')

@section('title', 'Shipping & Pricing Rules — Admin CampusDrop')
@section('page-title', 'Shipping & Pricing')

@section('content')
<div class="space-y-6 max-w-5xl">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Shipping & Pricing Engine</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Configure campus/city delivery charges, full free shipping promos, print surcharges, and bulk order tiers.</p>
        </div>
        @php
            $isFullFree = \App\Models\Setting::get('free_shipping_enabled', false);
        @endphp
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border shrink-0 {{ $isFullFree ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : 'bg-white text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700' }}">
            {{ $isFullFree ? '🎁 Free Delivery Promo Active' : '📦 Standard Delivery Rates' }}
        </span>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. Delivery Charges & Logistics -->
        <div class="bg-white dark:bg-[#111827] p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
            <div class="border-b border-slate-200 dark:border-slate-800 pb-3.5">
                <h3 class="text-base font-display font-bold text-slate-900 dark:text-white">🚚 Delivery Charges & Campus Logistics</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Live delivery fees automatically calculated at checkout for each delivery zone.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($shippingSettings as $s)
                <div class="space-y-2 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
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

                    @if($s->type === 'boolean' || str_contains($s->key, 'enabled'))
                        <select name="{{ $s->key }}"
                                class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                            <option value="0" {{ old($s->key, $s->value) == '0' ? 'selected' : '' }}>Disabled (Use standard rates)</option>
                            <option value="1" {{ old($s->key, $s->value) == '1' ? 'selected' : '' }}>Active (100% Free Delivery)</option>
                        </select>
                    @else
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                            <input type="number" step="0.01" name="{{ $s->key }}" value="{{ old($s->key, $s->value) }}" required
                                   class="w-full pl-7 pr-3 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        </div>
                    @endif
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">{{ $s->description }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Print Surcharges & Bulk Tiers -->
        <div class="bg-white dark:bg-[#111827] p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
            <div class="border-b border-slate-200 dark:border-slate-800 pb-3.5">
                <h3 class="text-base font-display font-bold text-slate-900 dark:text-white">🖨️ Print Surcharges & Bulk Tier Discounts</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Placement print costs and automatic bulk discounts applied in the 2D Studio calculator.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($pricingSettings as $p)
                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">{{ $p->label ?? ucwords(str_replace('_', ' ', $p->key)) }}</label>
                    <div class="relative">
                        @if(str_contains($p->key, 'discount'))
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">%</span>
                            <input type="number" step="1" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required
                                   class="w-full pl-3 pr-7 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        @elseif(str_contains($p->key, 'fee'))
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">৳</span>
                            <input type="number" step="0.01" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required
                                   class="w-full pl-7 pr-3 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        @else
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">pcs</span>
                            <input type="number" step="1" name="{{ $p->key }}" value="{{ old($p->key, $p->value) }}" required
                                   class="w-full pl-3 pr-9 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">{{ $p->description }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 3. MONETIZATION & COMMISSION SPLITS -->
        @if(isset($monetizationSettings) && $monetizationSettings->isNotEmpty())
        <div class="bg-white dark:bg-[#111827] p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
            <div class="border-b border-slate-200 dark:border-slate-800 pb-3.5">
                <h3 class="text-base font-display font-bold text-slate-900 dark:text-white">💰 Platform Commission & Creator Royalty Splits</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Configure automated profit splits deducted per order and royalties credited to community designers.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($monetizationSettings as $m)
                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">{{ $m->label ?? ucwords(str_replace('_', ' ', $m->key)) }}</label>
                    <div class="relative">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500">%</span>
                        <input type="number" step="0.5" min="0" max="60" name="{{ $m->key }}" value="{{ old($m->key, $m->value) }}" required
                               class="w-full pl-3 pr-7 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">{{ $m->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex items-center justify-end">
            <button type="submit" class="px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                Save Pricing & Shipping Rules
            </button>
        </div>
    </form>

</div>
@endsection
