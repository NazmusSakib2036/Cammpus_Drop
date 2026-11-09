@extends('layouts.admin')

@section('title', 'Order Fulfillment & Production Hub — Admin CampusDrop')
@section('page-title', 'Orders & Production')

@section('content')
<div class="space-y-6">

    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <h1 class="text-2xl font-black font-display text-slate-900 dark:text-white">Order Fulfillment & Factory Dispatch</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400">Track incoming student bulk orders, verify custom 3D artwork, allocate textile manufacturers, and log delivery statuses.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.settings') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition">
                🚚 Delivery Rates
            </a>
            <a href="{{ route('admin.coupons') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition">
                🏷️ Coupons
            </a>
        </div>
    </div>

    <!-- 4 High-Level Summary Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.orders') }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-violet-500/50 transition space-y-1 block">
            <span class="text-xs text-slate-500 dark:text-slate-400">Total Orders Placed</span>
            <div class="text-2xl font-black text-slate-900 dark:text-white">{{ $counts['all'] }}</div>
            <div class="text-[10px] text-slate-400">All registered checkout batches</div>
        </a>
        <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-amber-500/50 transition space-y-1 block">
            <span class="text-xs text-slate-500 dark:text-slate-400">Pending Actions</span>
            <div class="text-2xl font-black text-amber-500 dark:text-amber-400">{{ $counts['pending'] }}</div>
            <div class="text-[10px] text-amber-600 dark:text-amber-400/80 font-medium">Awaiting verification / approval</div>
        </a>
        <a href="{{ route('admin.orders', ['status' => 'production']) }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-cyan-500/50 transition space-y-1 block">
            <span class="text-xs text-slate-500 dark:text-slate-400">In Production / Sourcing</span>
            <div class="text-2xl font-black text-cyan-600 dark:text-cyan-400">{{ $counts['production'] }}</div>
            <div class="text-[10px] text-cyan-600 dark:text-cyan-400/80 font-medium">Textile hubs actively cutting/printing</div>
        </a>
        <a href="{{ route('admin.orders', ['status' => 'delivered']) }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 transition space-y-1 block">
            <span class="text-xs text-slate-500 dark:text-slate-400">Completed & Delivered</span>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ $counts['delivered'] }}</div>
            <div class="text-[10px] text-emerald-600 dark:text-emerald-400/80 font-medium">Dispatched & verified on campus</div>
        </a>
    </div>

    <!-- Filters, Tabs & Search -->
    <div class="glass-panel p-4 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            
            <!-- Filter Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs no-scrollbar">
                <a href="{{ route('admin.orders') }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ empty(request('status')) || request('status') === 'all' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>All Orders</span>
                    <span class="text-[10px] opacity-80 font-mono">({{ $counts['all'] }})</span>
                </a>
                <a href="{{ route('admin.orders', ['status' => 'pending']) }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ request('status') === 'pending' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>Pending</span>
                    <span class="text-[10px] px-1.5 rounded-full bg-amber-500/20 text-amber-600 dark:text-amber-300 font-mono">({{ $counts['pending'] }})</span>
                </a>
                <a href="{{ route('admin.orders', ['status' => 'production']) }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ request('status') === 'production' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>In Production</span>
                    <span class="text-[10px] opacity-80 font-mono">({{ $counts['production'] }})</span>
                </a>
                <a href="{{ route('admin.orders', ['status' => 'shipped']) }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ request('status') === 'shipped' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>Shipped / Dispatch</span>
                    <span class="text-[10px] opacity-80 font-mono">({{ $counts['shipped'] }})</span>
                </a>
                <a href="{{ route('admin.orders', ['status' => 'delivered']) }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ request('status') === 'delivered' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>Delivered</span>
                    <span class="text-[10px] opacity-80 font-mono">({{ $counts['delivered'] }})</span>
                </a>
                <a href="{{ route('admin.orders', ['status' => 'cancelled']) }}" 
                   class="px-3.5 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 shrink-0 {{ request('status') === 'cancelled' ? 'bg-violet-600 text-white shadow-md shadow-violet-600/30' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 text-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                    <span>Cancelled</span>
                    <span class="text-[10px] opacity-80 font-mono">({{ $counts['cancelled'] }})</span>
                </a>
            </div>

            <!-- Search Box & Payment Status Filter -->
            <form action="{{ route('admin.orders') }}" method="GET" class="flex items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <select name="payment_status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500">
                    <option value="">All Payments</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>

                <div class="relative w-48 sm:w-60">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search order#, client, phone..." 
                           class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if(request('search') || request('payment_status'))
                    <a href="{{ route('admin.orders', ['status' => request('status')]) }}" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-white" title="Clear Filters">
                        ✕
                    </a>
                @endif
            </form>

        </div>
    </div>

    <!-- Orders Master Table -->
    <div class="glass-panel rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-50 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="p-4">Custom Artwork & Item</th>
                        <th class="p-4">Order Ref</th>
                        <th class="p-4">Client / Campus</th>
                        <th class="p-4">Specs & Qty</th>
                        <th class="p-4">Total & Payment</th>
                        <th class="p-4">Lifecycle Status</th>
                        <th class="p-4">Assigned Factory</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                    @forelse($orders as $ord)
                    @php
                        $firstItem = $ord->items->first();
                        $previewUrl = $firstItem?->preview_image_url ?? $firstItem?->product?->featured_image_url;
                        $isCustom = $firstItem && ($firstItem->customization_data || $firstItem->preview_image_url !== ($firstItem->product->featured_image_url ?? $firstItem->product->featured_image));
                    @endphp
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition">
                        
                        <!-- Thumbnail & Item Title -->
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="relative w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shrink-0 shadow-sm flex items-center justify-center">
                                    @if($previewUrl)
                                        <img src="{{ $previewUrl }}" alt="Art Preview" class="w-full h-full object-contain p-1" onerror="this.src='{{ $firstItem?->product?->featured_image ?? '' }}'">
                                    @else
                                        <span class="text-xs text-slate-400 font-mono">📦</span>
                                    @endif

                                    @if($isCustom)
                                        <div class="absolute top-0.5 right-0.5 w-2 h-2 rounded-full bg-cyan-400 ring-2 ring-white dark:ring-slate-950" title="Customized Design Artwork"></div>
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-[200px]">
                                    <div class="font-bold text-slate-900 dark:text-white truncate text-xs">
                                        {{ $firstItem?->display_title ?? $firstItem?->product?->name ?? 'Merchandise Item' }}
                                    </div>
                                    @if($isCustom)
                                        <span class="inline-flex items-center gap-1 text-[10px] text-cyan-600 dark:text-cyan-400 font-semibold">
                                            <span>🎨 Custom Print</span>
                                        </span>
                                    @else
                                        <span class="text-[10px] text-slate-500">Standard Catalog</span>
                                    @endif
                                    @if($ord->items->count() > 1)
                                        <div class="text-[10px] text-violet-500 font-semibold">+{{ $ord->items->count() - 1 }} more item(s)</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Order Ref & Date -->
                        <td class="p-4">
                            <div class="font-mono font-black text-cyan-600 dark:text-cyan-400 text-xs">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="hover:underline">
                                    {{ $ord->order_number }}
                                </a>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                {{ $ord->created_at->format('M d, Y • h:i A') }}
                            </div>
                            <div class="text-[10px] text-slate-500 font-mono">
                                {{ $ord->created_at->diffForHumans() }}
                            </div>
                        </td>

                        <!-- Client Details -->
                        <td class="p-4">
                            @php
                                $sAddr = is_array($ord->shipping_address) ? $ord->shipping_address : (json_decode($ord->shipping_address, true) ?: []);
                                $displayCity = !empty($sAddr['university']) ? $sAddr['university'] : (!empty($sAddr['city']) ? $sAddr['city'] : 'Campus Delivery');
                                $displayPhone = $sAddr['phone'] ?? $ord->user->phone ?? 'N/A';
                            @endphp
                            <div class="font-bold text-slate-900 dark:text-white">{{ $ord->user->name ?? 'Student' }}</div>
                            <div class="text-[10px] text-slate-500 truncate max-w-[150px]" title="{{ is_string($displayCity) ? $displayCity : '' }}">
                                📍 {{ is_string($displayCity) ? $displayCity : 'Campus Delivery' }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-mono">
                                📞 {{ is_string($displayPhone) ? $displayPhone : 'N/A' }}
                            </div>
                        </td>

                        <!-- Specs (Size, Color, Fabric, Qty) -->
                        <td class="p-4">
                            <div class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                                Size: <span class="font-bold text-violet-600 dark:text-violet-400">{{ $firstItem?->size ?? 'L' }}</span> • Color: <span class="capitalize">{{ $firstItem?->color ?? 'Obsidian' }}</span>
                            </div>
                            <div class="text-[11px] font-bold text-slate-900 dark:text-white mt-0.5">
                                Qty: {{ $firstItem?->quantity ?? 1 }} pcs
                            </div>
                            <div class="text-[10px] text-slate-500 truncate max-w-[160px]">
                                {{ $firstItem?->fabric_name ?? 'Standard Combed Fleece' }}
                            </div>
                        </td>

                        <!-- Total & Payment -->
                        <td class="p-4">
                            <div class="font-black text-slate-900 dark:text-white text-sm">
                                ৳{{ number_format($ord->total) }}
                            </div>
                            <div class="flex items-center gap-1.5 mt-0.5 text-[11px]">
                                <span class="font-medium text-slate-700 dark:text-slate-300 uppercase">{{ $ord->payment_method ?? 'COD' }}</span>
                                <span class="px-1.5 py-0.2 rounded text-[10px] font-bold {{ $ord->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-300' : 'bg-amber-500/20 text-amber-600 dark:text-amber-300' }}">
                                    {{ strtoupper($ord->payment_status) }}
                                </span>
                            </div>
                        </td>

                        <!-- Order Lifecycle Status -->
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                {{ $ord->formatted_status }}
                            </span>
                        </td>

                        <!-- Assigned Factory -->
                        <td class="p-4">
                            @if($ord->supplier)
                                <div class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                                    <span>🏭</span>
                                    <span class="truncate max-w-[120px]">{{ $ord->supplier->company_name }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400">{{ $ord->supplier->city ?? 'Dhaka Hub' }}</div>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-700">
                                    Not Assigned
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="p-4 text-right space-y-1">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-[11px] shadow-sm transition inline-flex items-center gap-1">
                                    <span>Inspect</span>
                                    <span>&rarr;</span>
                                </a>
                                <a href="{{ route('orders.invoice', $ord->id) }}" target="_blank" class="p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 transition" title="Print Invoice">
                                    🧾
                                </a>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-12 text-center text-slate-500 dark:text-slate-400">
                            <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">📦</div>
                            <div class="font-bold text-slate-700 dark:text-slate-300 text-sm">No orders found matching this query</div>
                            <div class="text-xs text-slate-400 mt-1">Try clearing the search or changing the status filter tab.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            {{ $orders->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
