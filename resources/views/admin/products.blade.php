@extends('layouts.admin')

@section('title', 'Products & Demo Catalog — Admin CampusDrop')
@section('page-title', 'Products & Demos')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Products & Demo Catalog</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage apparel posts, base pricing, bulk MOQs, fabric presets, and interactive 2D/3D studio toggles.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.fabrics') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                <span>🧵 Manage Fabrics</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Post New Product</span>
            </a>
        </div>
    </div>

    <!-- Products Master Table Card -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">

        <!-- Filter Bar -->
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Catalog Inventory</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-mono">
                    {{ $products->total() }}
                </span>
            </div>

            <form action="{{ route('admin.products') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="category_id" onchange="this.form.submit()"
                        class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold focus:outline-none focus:border-violet-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name or slug..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if(request('search') || request('category_id'))
                    <a href="{{ route('admin.products') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-semibold transition">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Product Demo</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Base Price</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Model & Fabrics</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Studio & Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($products as $prod)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $prod->featured_image_url }}"
                                     alt="{{ $prod->name }}"
                                     class="w-12 h-12 rounded-xl object-contain p-1 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shrink-0"
                                     onerror="this.onerror=null; this.src='{{ $prod->fallback_image_url }}';">
                                <div class="min-w-0 max-w-[240px]">
                                    <div class="font-bold text-slate-900 dark:text-white text-sm truncate">{{ $prod->name }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 font-mono truncate">{{ $prod->slug }} &bull; MOQ: {{ $prod->min_bulk_quantity }} pcs</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-3.5 px-4 font-medium text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $prod->category->name ?? 'Uncategorized' }}
                        </td>

                        <td class="py-3.5 px-4 font-display font-extrabold text-violet-700 dark:text-cyan-400 text-sm whitespace-nowrap">
                            ৳{{ number_format($prod->base_price) }}
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                                    {{ $prod->default_model_type }}
                                </span>
                                <a href="{{ route('admin.fabrics', ['product_id' => $prod->id]) }}" class="text-[11px] text-slate-500 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 underline">
                                    {{ $prod->materials()->count() }} fabrics
                                </a>
                            </div>
                        </td>

                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                @if($prod->is_customizable)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                                        STUDIO ON
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                        STATIC
                                    </span>
                                @endif

                                @if($prod->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                        Draft
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1">
                            <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 text-xs font-semibold inline-block transition">
                                View
                            </a>
                            <a href="{{ route('editor.index', ['product_id' => $prod->id]) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/15 dark:hover:bg-indigo-500/25 dark:text-indigo-300 dark:border-indigo-500/30 text-xs font-bold inline-block transition">
                                2D Studio
                            </a>
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="px-2.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold inline-block transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Remove {{ addslashes($prod->name) }} from catalog?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 dark:text-rose-400 dark:border-rose-500/25 text-xs font-bold transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">👕</div>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">No products found</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Click "+ Post New Product" to create an apparel product.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $products->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
