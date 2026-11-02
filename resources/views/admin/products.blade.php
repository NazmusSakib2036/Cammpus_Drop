@extends('layouts.app')

@section('title', 'Manage Products — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between pb-6 border-b border-slate-800">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Catalog Merchandise Products</h1>
            </div>
            <a href="{{ route('customizer.studio') }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs transition">
                + Launch 3D Studio Test
            </a>
        </div>

        <div class="glass-panel rounded-3xl border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-900/60 border-b border-slate-800">
                        <tr>
                            <th class="p-4">Product</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Base Price</th>
                            <th class="p-4">Model Type</th>
                            <th class="p-4">3D Customizer</th>
                            <th class="p-4">Min MOQ</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($products as $prod)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ $prod->featured_image }}" class="w-10 h-10 rounded-xl object-cover bg-slate-900">
                                <div>
                                    <div class="font-bold text-white">{{ $prod->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $prod->slug }}</div>
                                </div>
                            </td>
                            <td class="p-4 text-slate-300">{{ $prod->category->name }}</td>
                            <td class="p-4 font-bold text-white">BDT {{ number_format($prod->base_price) }}</td>
                            <td class="p-4 capitalize text-cyan-400 font-medium">{{ $prod->default_model_type }}</td>
                            <td class="p-4">
                                @if($prod->is_customizable)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300">ACTIVE</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-500">DISABLED</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-300">{{ $prod->min_bulk_quantity }} pcs</td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('products.show', $prod->slug) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold">
                                    View
                                </a>
                                <a href="{{ route('customizer.studio') }}?product_id={{ $prod->id }}" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold">
                                    Customize
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

