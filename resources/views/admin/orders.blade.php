@extends('layouts.admin')

@section('title', 'Orders & Factory Dispatch — Admin CampusDrop')
@section('page-title', 'Orders & Dispatch')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Orders & Factory Dispatch</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Track customer checkout orders, inspect 2D/3D custom artwork, assign factories, and manage delivery status.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.settings') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Delivery Settings</span>
            </a>
        </div>
    </div>

    <!-- 4 High-Level KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.orders') }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-violet-400 dark:hover:border-violet-500/50 shadow-xs transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Orders</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">📦</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-slate-900 dark:text-white mt-2">{{ $counts['all'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">All checkout batches</div>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-amber-400 dark:hover:border-amber-500/50 shadow-xs transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pending Review</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center text-sm">⏳</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-amber-600 dark:text-amber-400 mt-2">{{ $counts['pending'] }}</div>
            <div class="text-[11px] text-amber-600/80 dark:text-amber-400/70 font-medium mt-0.5">Awaiting confirmation / approval</div>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'production']) }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-cyan-400 dark:hover:border-cyan-500/50 shadow-xs transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">In Production</span>
                <span class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-sm">🏭</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-cyan-600 dark:text-cyan-400 mt-2">{{ $counts['production'] }}</div>
            <div class="text-[11px] text-cyan-600/80 dark:text-cyan-400/70 font-medium mt-0.5">Cutting, printing & QC</div>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'delivered']) }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-emerald-400 dark:hover:border-emerald-500/50 shadow-xs transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Delivered</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-sm">✓</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $counts['delivered'] }}</div>
            <div class="text-[11px] text-emerald-600/80 dark:text-emerald-400/70 font-medium mt-0.5">Completed campus handoffs</div>
        </a>
    </div>

    <!-- Master Table Card with Integrated Toolbar -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">

        <!-- Filter & Search Bar -->
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <!-- Status Filter Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 xl:pb-0">
                @php
                    $tabs = [
                        ['key' => 'all', 'label' => 'All Orders', 'count' => $counts['all']],
                        ['key' => 'pending', 'label' => 'Pending', 'count' => $counts['pending']],
                        ['key' => 'production', 'label' => 'In Production', 'count' => $counts['production']],
                        ['key' => 'shipped', 'label' => 'Shipped', 'count' => $counts['shipped']],
                        ['key' => 'delivered', 'label' => 'Delivered', 'count' => $counts['delivered']],
                        ['key' => 'cancelled', 'label' => 'Cancelled', 'count' => $counts['cancelled']],
                    ];
                    $activeStatus = request('status', 'all');
                @endphp

                @foreach($tabs as $tab)
                @php $isActive = $activeStatus === $tab['key']; @endphp
                <a href="{{ $tab['key'] === 'all' ? route('admin.orders') : route('admin.orders', ['status' => $tab['key']]) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-semibold transition flex items-center gap-1.5 shrink-0 {{ $isActive ? 'bg-violet-600 text-white shadow-sm shadow-violet-600/25' : 'bg-slate-100 hover:bg-slate-200 text-slate-600 dark:bg-slate-800/80 dark:hover:bg-slate-800 dark:text-slate-300' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="text-[10px] font-mono px-1.5 py-0.2 rounded-full {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-200/80 dark:bg-slate-700 text-slate-700 dark:text-slate-300' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
                @endforeach
            </div>

            <!-- Payment Dropdown & Search -->
            <form action="{{ route('admin.orders') }}" method="GET" class="flex flex-wrap items-center gap-2 shrink-0">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <select name="payment_status" onchange="this.form.submit()"
                        class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold focus:outline-none focus:border-violet-500">
                    <option value="">All Payments</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Unpaid / Pending</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>

                <div class="relative w-full sm:w-56">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search order#, client, campus..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if(request('search') || request('payment_status'))
                    <a href="{{ route('admin.orders', ['status' => request('status')]) }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300 text-xs font-bold transition" title="Clear Filters">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Clean 6-Column Non-Crushed Data Table -->
        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-4 whitespace-nowrap">Order Ref</th>
                        <th class="py-3.5 px-4">Artwork & Item</th>
                        <th class="py-3.5 px-4">Customer / Campus</th>
                        <th class="py-3.5 px-4">Specs & Factory</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Total & Payment</th>
                        <th class="py-3.5 px-4 whitespace-nowrap text-right">Status & Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($orders as $ord)
                    @php
                        $firstItem = $ord->items->first();
                        $previewUrl = $firstItem?->preview_image_url ?? $firstItem?->product?->featured_image_url;
                        $isCustom = $firstItem && ($firstItem->customization_data || ($firstItem->preview_image_url && $firstItem->preview_image_url !== ($firstItem->product->featured_image ?? null)));
                        $sAddr = is_array($ord->shipping_address) ? $ord->shipping_address : (json_decode($ord->shipping_address, true) ?: []);
                        $clientName = $sAddr['full_name'] ?? $ord->user->name ?? 'Student';
                        $displayCampus = !empty($sAddr['university']) ? $sAddr['university'] : (!empty($sAddr['city']) ? $sAddr['city'] : 'Campus Delivery');
                        $displayPhone = $sAddr['phone'] ?? $ord->user->phone ?? 'N/A';
                    @endphp
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">

                        <!-- 1. Order Reference & Timestamp (Never wraps!) -->
                        <td class="py-3.5 px-4 whitespace-nowrap align-top">
                            <a href="{{ route('admin.orders.show', $ord->id) }}" class="inline-flex items-center font-mono font-bold text-violet-700 dark:text-cyan-400 hover:underline text-[13px]">
                                {{ $ord->order_number }}
                            </a>
                            <div class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">
                                {{ $ord->created_at->format('M d, Y • h:i A') }}
                            </div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-500">
                                {{ $ord->created_at->diffForHumans() }}
                            </div>
                        </td>

                        <!-- 2. Thumbnail + Merchandise Title -->
                        <td class="py-3.5 px-4 align-top">
                            <div class="flex items-center gap-3 min-w-[200px]">
                                <div class="relative w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($previewUrl)
                                        <img src="{{ $previewUrl }}" alt="Artwork" class="w-full h-full object-contain p-0.5" onerror="this.src='{{ $firstItem?->product?->featured_image ?? '' }}'">
                                    @else
                                        <span class="text-base">📦</span>
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-[190px]">
                                    <div class="font-bold text-slate-900 dark:text-white truncate text-xs" title="{{ $firstItem?->display_title ?? 'Merchandise Item' }}">
                                        {{ $firstItem?->display_title ?? $firstItem?->product?->name ?? 'Merchandise Item' }}
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        @if($isCustom)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-cyan-50 text-cyan-700 border border-cyan-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                                                🎨 Custom Art
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                                Catalog
                                            </span>
                                        @endif
                                        @if($firstItem)
                                            <a href="{{ route('admin.orders.items.ai-download', ['order' => $ord->id, 'item' => $firstItem->id]) }}"
                                               title="Download Adobe Illustrator (.AI) CMYK Print File"
                                               class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-md text-[10px] font-mono font-bold bg-amber-500/10 hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-500/30 transition">
                                                ⬇ .AI
                                            </a>
                                        @endif
                                        @if($ord->items->count() > 1)
                                            <span class="text-[10px] font-bold text-violet-600 dark:text-violet-400">+{{ $ord->items->count() - 1 }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- 3. Client & Delivery Location -->
                        <td class="py-3.5 px-4 align-top min-w-[170px]">
                            <div class="font-bold text-slate-900 dark:text-white truncate max-w-[180px]">{{ $clientName }}</div>
                            <div class="text-[11px] text-slate-600 dark:text-slate-400 truncate max-w-[180px] mt-0.5" title="{{ $displayCampus }}">
                                📍 {{ $displayCampus }}
                            </div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-500 font-mono mt-0.5">
                                {{ $displayPhone }}
                            </div>
                        </td>

                        <!-- 4. Garment Specs & Assigned Factory -->
                        <td class="py-3.5 px-4 align-top min-w-[175px]">
                            <div class="text-slate-800 dark:text-slate-200 font-semibold">
                                Size <span class="text-violet-700 dark:text-violet-400 font-bold">{{ $firstItem?->size ?? 'L' }}</span> &bull; {{ $firstItem?->quantity ?? 1 }} pcs
                            </div>
                            @if($firstItem)
                            <div class="text-[10px] font-mono text-slate-500 dark:text-slate-400 mt-0.5">
                                {{ $firstItem->color_cmyk }}
                            </div>
                            @endif
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[175px] mt-0.5">
                                {{ $firstItem?->fabric_name ?? 'Standard Fleece' }}
                            </div>
                            <div class="mt-1">
                                @if($ord->supplier)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30 truncate max-w-[165px]">
                                        🏭 {{ $ord->supplier->company_name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-500 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                        Factory Unassigned
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- 5. Total & Payment Status -->
                        <td class="py-3.5 px-4 whitespace-nowrap align-top">
                            <div class="font-display font-extrabold text-slate-900 dark:text-white text-sm">
                                ৳{{ number_format($ord->total) }}
                            </div>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="text-[10px] font-bold uppercase text-slate-600 dark:text-slate-400">{{ $ord->payment_method ?? 'COD' }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $ord->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30' }}">
                                    {{ strtoupper($ord->payment_status) }}
                                </span>
                            </div>
                        </td>

                        <!-- 6. Lifecycle Status + Quick Actions -->
                        <td class="py-3.5 px-4 whitespace-nowrap align-top text-right">
                            <div class="flex flex-col items-end gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                    {{ $ord->formatted_status }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-[11px] shadow-xs transition inline-flex items-center gap-1">
                                        <span>Inspect</span>
                                        <span>&rarr;</span>
                                    </a>
                                    <a href="{{ route('orders.invoice', $ord->id) }}" target="_blank" title="Print Invoice"
                                       class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $ord->id) }}" method="POST" onsubmit="return confirm('Permanently delete Order #{{ $ord->order_number }}? This cannot be undone.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Order"
                                                class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">📦</div>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">No orders matched your filter</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Try switching tabs or clearing your search query.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $orders->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
