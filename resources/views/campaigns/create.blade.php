@extends('layouts.app')

@section('title', 'Launch Group Order Campaign — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Campaign Creation</span>
            <h1 class="text-3xl font-black font-display text-white mt-1">
                Launch a Campus Group Merchandise Drop
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Collect batch preorders for your club, fest, or graduating cohort with tiered volume discounts.
            </p>
        </div>

        <form action="{{ route('campaigns.store') }}" method="POST" class="glass-panel p-8 sm:p-10 rounded-3xl border border-slate-800 space-y-6 shadow-2xl">
            @csrf

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Campaign Title -->
            <div>
                <label class="block text-xs font-bold text-white mb-1">Campaign Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. BUET RoboCarnival 2026 Official Batch Hoodie Drop" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
            </div>

            <!-- Club & Product Selection -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Host Club / Organization</label>
                    <select name="club_id" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                        <option value="">Select Club (or General Drop)</option>
                        @foreach($clubs as $club)
                            <option value="{{ $club->id }}">{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Base Garment Product</label>
                    <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (BDT {{ number_format($p->base_price) }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Campaign Story & Details</label>
                <textarea name="description" rows="3" required placeholder="Describe the occasion, fabric specifications, pickup location, or size chart notes..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none"></textarea>
            </div>

            <!-- Target Quantities & Minimum Threshold -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Target Quantity Goal (Units)</label>
                    <input type="number" name="target_quantity" value="100" min="20" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm font-bold focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Minimum Order to Trigger Production (MOQ)</label>
                    <input type="number" name="min_order_qty" value="25" min="10" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm font-bold focus:border-violet-500 focus:outline-none">
                </div>
            </div>

            <!-- Base Price & Tier Prices -->
            <div class="space-y-3 p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
                <span class="text-xs font-bold text-white block uppercase tracking-wider">Volume Discount Tier Structure</span>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Base Price (1-9 pcs)</label>
                        <input type="number" name="base_price" value="1250" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Campaign Deadline</label>
                        <input type="date" name="deadline" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div>
                        <label class="block text-[10px] text-slate-400 mb-1">Tier 1 (Qty / Price)</label>
                        <div class="flex gap-1.5">
                            <input type="number" name="tier_1_qty" value="30" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-slate-700 text-white text-xs text-center" title="Qty Threshold">
                            <input type="number" name="tier_1_price" value="1100" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-slate-700 text-white text-xs text-center" title="Price">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-400 mb-1">Tier 2 (Qty / Price)</label>
                        <div class="flex gap-1.5">
                            <input type="number" name="tier_2_qty" value="60" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-slate-700 text-white text-xs text-center">
                            <input type="number" name="tier_2_price" value="980" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-slate-700 text-white text-xs text-center">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] text-cyan-400 mb-1 font-bold">Tier 3 (Qty / Price)</label>
                        <div class="flex gap-1.5">
                            <input type="number" name="tier_3_qty" value="100" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-cyan-500/40 text-cyan-300 text-xs text-center font-bold">
                            <input type="number" name="tier_3_price" value="890" class="w-1/2 p-2 rounded-lg bg-slate-950 border border-cyan-500/40 text-cyan-300 text-xs text-center font-bold">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-sm shadow-xl shadow-violet-600/30 transition duration-200">
                Launch Campaign Drop
            </button>
        </form>

    </div>
</div>
@endsection

