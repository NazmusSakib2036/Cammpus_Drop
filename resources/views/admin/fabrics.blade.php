@extends('layouts.app')

@section('title', 'Manage Fabric & Material Types — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Garment Fabrics & Material Specifications</h1>
                <p class="text-xs text-slate-400">Manage fabric grades, GSM weights, breathability, and material surcharges for jerseys, bags, caps, hoodies, and tees.</p>
            </div>
        </div>

        @include('admin.nav', ['active' => 'fabrics'])

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Add New Fabric Form -->
            <div class="lg:col-span-4">
                <form action="{{ route('admin.fabrics.store') }}" method="POST" class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                    @csrf
                    <h3 class="font-bold text-white text-sm flex items-center gap-2">
                        <span>🧵 Add New Fabric / Material</span>
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Apply to Product *</label>
                        <select name="product_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} ({{ strtoupper($prod->default_model_type) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Fabric Grade Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Dri-Fit Diamond Mesh or Organic Canvas" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">GSM / Weight</label>
                            <input type="number" name="gsm" placeholder="180, 280, 340" min="50" max="1000" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Cost Addon (BDT)</label>
                            <input type="number" step="0.01" name="additional_cost" value="0.00" min="0" required class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Material Description</label>
                        <textarea name="description" rows="3" placeholder="Explain texture, handfeel, sweat absorption, yarn type..." class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500"></textarea>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer pt-1">
                        <input type="checkbox" name="eco_certified" value="1" checked class="w-4 h-4 rounded text-violet-600 bg-slate-900 border-slate-700">
                        <span class="text-xs font-semibold text-slate-300">Eco-Friendly & OEKO-TEX Certified</span>
                    </label>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition shadow-lg shadow-violet-600/30">
                        Save Fabric Type
                    </button>
                </form>
            </div>

            <!-- Right: Available Fabrics List -->
            <div class="lg:col-span-8 glass-panel rounded-3xl border border-slate-800 overflow-hidden">
                <div class="p-4 border-b border-slate-800 bg-slate-900/60 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-white text-sm">Configured Garment Fabrics ({{ $fabrics->total() }})</h3>
                        <p class="text-xs text-slate-400">These fabric options appear dynamically inside the 2D Studio & Product Pages.</p>
                    </div>
                </div>

                <div class="divide-y divide-slate-800/80">
                    @forelse($fabrics as $fab)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-900/40 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-cyan-300 border border-cyan-500/30">
                                    {{ $fab->product->name ?? 'Universal' }}
                                </span>
                                <span class="font-bold text-white text-sm">{{ $fab->name }}</span>
                                @if($fab->gsm)
                                    <span class="text-[11px] font-mono text-violet-400 font-bold">{{ $fab->gsm }} GSM</span>
                                @endif
                                @if($fab->eco_certified)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">ECO</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400">{{ $fab->description }}</p>
                            <div class="text-[11px] text-slate-400 font-medium">
                                Price Adjustment: 
                                @if($fab->additional_cost > 0)
                                    <span class="text-amber-400 font-bold">+BDT {{ number_format($fab->additional_cost) }}</span>
                                @else
                                    <span class="text-emerald-400 font-bold">Standard (Included)</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <form action="{{ route('admin.fabrics.destroy', $fab->id) }}" method="POST" onsubmit="return confirm('Remove fabric {{ $fab->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950/50 hover:bg-rose-900 text-rose-300 text-xs font-bold transition">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center text-xs text-slate-500">
                        No custom fabrics configured yet. Add one using the form on the left!
                    </div>
                    @endforelse
                </div>

                <div class="p-4 border-t border-slate-800">
                    {{ $fabrics->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

