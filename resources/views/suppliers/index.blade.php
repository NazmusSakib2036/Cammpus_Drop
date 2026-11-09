@extends('layouts.app')

@section('title', 'Verified Campus Merchandise Suppliers & Factories — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Audited Manufacturing</span>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-white mt-1">
                    Verified Campus Apparel Manufacturers
                </h1>
                <p class="text-slate-400 text-sm mt-1 max-w-xl">
                    Strict quality controls, guaranteed 320 GSM fleece standards, certified screenprinting & DTF hubs across Bangladesh.
                </p>
            </div>
            <div>
                <a href="{{ route('register') }}?role=supplier" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 transition">
                    + Apply to Become a Partner
                </a>
            </div>
        </div>

        <!-- Suppliers Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($suppliers as $sup)
            <div class="glass-card rounded-3xl p-7 border border-slate-800 flex flex-col justify-between space-y-5">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            ✓ VERIFIED PARTNER
                        </span>
                        <span class="text-amber-400 font-bold text-xs">★ {{ $sup->rating }}</span>
                    </div>

                    <h3 class="font-display font-black text-xl text-white mt-3">{{ $sup->company_name }}</h3>
                    <div class="text-xs text-slate-400 flex items-center gap-1.5 mt-0.5">
                        <span>📍 {{ $sup->city }}, Bangladesh</span>
                    </div>

                    <p class="text-xs text-slate-300 mt-3 line-clamp-3 leading-relaxed">
                        {{ $sup->bio }}
                    </p>

                    <!-- Metrics -->
                    <div class="grid grid-cols-3 gap-2 text-center text-xs pt-4 border-t border-slate-800/80 mt-4">
                        <div class="p-2 rounded-xl bg-slate-900 border border-slate-800">
                            <div class="text-[10px] text-slate-500">Min MOQ</div>
                            <div class="font-bold text-white">{{ $sup->min_order_qty }} pcs</div>
                        </div>
                        <div class="p-2 rounded-xl bg-slate-900 border border-slate-800">
                            <div class="text-[10px] text-slate-500">Lead Time</div>
                            <div class="font-bold text-white">{{ $sup->avg_lead_days }} Days</div>
                        </div>
                        <div class="p-2 rounded-xl bg-slate-900 border border-slate-800">
                            <div class="text-[10px] text-slate-500">Capacity</div>
                            <div class="font-bold text-cyan-400">{{ $sup->capacity_per_week }}/wk</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('suppliers.show', $sup->slug) }}" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs text-center shadow-md shadow-violet-600/30 transition">
                    View Portfolio & Request Quotation &rarr;
                </a>
            </div>
            @endforeach
        </div>

        <div class="pt-6">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection

