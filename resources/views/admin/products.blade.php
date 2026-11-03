@extends('layouts.app')

@section('title', 'Catalog Products & Demo Management — Admin CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-violet-400 font-semibold hover:underline">&larr; Back to Command Center</a>
                <h1 class="text-2xl font-black font-display text-white mt-1">Merchandise Catalog & Demo Posts</h1>
                <p class="text-xs text-slate-400">Post products, manage base prices, minimum bulk MOQs, and interactive customizer settings.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.fabrics') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs border border-slate-700 transition">
                    🧵 Manage Fabrics
                </a>
                <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
                    + Post New Product
                </a>
            </div>
        </div>

        @include('admin.nav', ['active' => 'products'])

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <div class="glass-panel rounded-3xl border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-900/60 border-b border-slate-800">
                        <tr>
                            <th class="p-4">Product Demo</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Base Price</th>
                            <th class="p-4">Model Type</th>
                            <th class="p-4">Fabrics</th>
                            <th class="p-4">Customizer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($products as $prod)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ $prod->featured_image }}" class="w-12 h-12 rounded-xl object-cover bg-slate-900 border border-slate-800">
                                <div>
                                    <div class="font-bold text-white text-sm">{{ $prod->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $prod->slug }} &bull; MOQ: {{ $prod->min_bulk_quantity }} pcs</div>
                                </div>
                            </td>
                            <td class="p-4 text-slate-300 font-medium">{{ $prod->category->name }}</td>
                            <td class="p-4 font-black text-cyan-400">BDT {{ number_format($prod->base_price) }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-violet-300 border border-violet-500/30">
                                    {{ $prod->default_model_type }}
                                </span>
                            </td>
                            <td class="p-4">
                                <a href="{{ route('admin.fabrics') }}" class="text-xs text-slate-300 hover:text-white underline">
                                    {{ $prod->materials()->count() }} fabric options
                                </a>
                            </td>
                            <td class="p-4">
                                @if($prod->is_customizable)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">STUDIO READY</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-500">DISABLED</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($prod->is_active)
                                    <span class="w-2 h-2 inline-block rounded-full bg-emerald-400 mr-1"></span>
                                    <span class="text-emerald-400 font-semibold">Active</span>
                                @else
                                    <span class="w-2 h-2 inline-block rounded-full bg-slate-600 mr-1"></span>
                                    <span class="text-slate-500">Draft</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold inline-block">
                                    View
                                </a>
                                <a href="{{ route('editor.index', ['product_id' => $prod->id]) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-indigo-600/30 hover:bg-indigo-600 text-indigo-300 hover:text-white text-xs font-bold inline-block">
                                    2D Editor
                                </a>
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="px-2.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold inline-block">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to remove {{ $prod->name }} from the catalog?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 text-xs font-bold transition">
                                        Delete
                                    </button>
                                </form>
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
