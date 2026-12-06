@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' — Admin CampusDrop')
@section('page-title', 'Order ' . $order->order_number)

@section('content')
<div class="space-y-6" x-data="{ previewModal: null, aiPreviewModal: null, aiDownloadUrl: null, aiTitle: '' }">

    <!-- Top Action & Breadcrumb Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition shrink-0">
                <span>&larr;</span>
                <span>Orders</span>
            </a>
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $order->order_number }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_color }}">
                        {{ $order->formatted_status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Placed by <strong class="text-slate-800 dark:text-slate-200">{{ $order->user->name ?? 'Customer' }}</strong> on {{ $order->created_at->format('M d, Y • h:i A') }} ({{ $order->created_at->diffForHumans() }})
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('orders.show', $order->id) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition inline-flex items-center gap-1.5">
                <span>Client Tracker</span>
                <span class="opacity-60">↗</span>
            </a>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Print Invoice</span>
            </a>
            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Permanently delete Order #{{ $order->order_number }} and its items? This action cannot be undone.');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 text-rose-600 dark:text-rose-400 font-bold text-xs border border-rose-200 dark:border-rose-500/30 transition inline-flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Delete Order</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main 2-Column Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN: Line Items, Lifecycle & Timeline (8 Cols) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Ordered Merchandise Artwork & Specs -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                        <span>👕 Ordered Merchandise Artwork & Specs</span>
                    </h3>
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-mono font-semibold">{{ $order->items->count() }} item(s)</span>
                </div>

                <div class="space-y-3.5">
                    @foreach($order->items as $item)
                    @php
                        $previewUrl = $item->preview_image_url;
                        $isCustom = $item->customization_data || ($item->preview_image_url && $item->preview_image_url !== ($item->product->featured_image ?? null));
                    @endphp
                    <div class="p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <!-- Click-to-zoom Thumbnail -->
                            <button type="button" @click="previewModal = '{{ $previewUrl }}'"
                                    class="relative w-20 h-20 rounded-xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0 shadow-xs flex items-center justify-center group cursor-zoom-in">
                                <img src="{{ $previewUrl }}" alt="Merch Art" class="w-full h-full object-contain p-1" onerror="this.src='{{ $item->product->featured_image ?? '' }}'">
                                @if($previewUrl)
                                <span class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-[10px] font-bold">
                                    Zoom
                                </span>
                                @endif
                            </button>

                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $item->display_title }}</h4>
                                    @if($isCustom)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-cyan-50 text-cyan-700 border border-cyan-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                                            🎨 Custom Artwork
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-200/70 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            Standard Catalog
                                        </span>
                                    @endif
                                </div>

                                <div class="text-xs text-slate-600 dark:text-slate-300 flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <span>Size: <strong class="text-violet-700 dark:text-violet-400">{{ $item->size }}</strong></span>
                                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        Color:
                                        <span class="inline-block w-2.5 h-2.5 rounded-full border border-slate-300 dark:border-slate-600" style="background-color: {{ $item->color_hex }}"></span>
                                        <strong class="text-slate-800 dark:text-slate-200 font-mono">{{ $item->color_cmyk }}</strong>
                                        <span class="text-[10px] text-slate-400 font-mono">({{ $item->color_hex }})</span>
                                    </span>
                                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                                    <span>Qty: <strong class="text-slate-900 dark:text-white">{{ $item->quantity }} pcs</strong></span>
                                </div>

                                <div class="text-[11px] text-slate-500 dark:text-slate-400">
                                    🧵 Fabric: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $item->fabric_name }}</span> &bull; DTF / Sublimation CMYK Ready
                                </div>

                                <!-- Adobe Illustrator (.ai) Production Actions -->
                                @php
                                    $aiPreviewRoute = route('admin.orders.items.ai-preview', ['order' => $order->id, 'item' => $item->id]);
                                    $aiDownloadRoute = route('admin.orders.items.ai-download', ['order' => $order->id, 'item' => $item->id]);
                                @endphp
                                <div class="pt-1.5 flex flex-wrap items-center gap-2">
                                    <button type="button"
                                            @click="aiPreviewModal = '{{ $aiPreviewRoute }}'; aiDownloadUrl = '{{ $aiDownloadRoute }}'; aiTitle = {{ Js::from($item->display_title) }};"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-500/30 text-[11px] font-bold transition cursor-pointer">
                                        <span>👁️</span>
                                        <span>Direct View (.AI Sheet)</span>
                                    </button>
                                    <a href="{{ $aiDownloadRoute }}"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-[11px] font-bold shadow-xs transition">
                                        <span>⬇️</span>
                                        <span>Download .AI Print File</span>
                                    </a>
                                    @if($item->ai_file_url)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 text-[10px] font-mono font-bold">.AI Archived</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="sm:text-right shrink-0 flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-2">
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">Unit: ৳{{ number_format($item->unit_price) }}</div>
                                <div class="text-base font-display font-extrabold text-slate-900 dark:text-white mt-0.5">৳{{ number_format($item->total_price) }}</div>
                            </div>
                            <form action="{{ route('admin.orders.items.destroy', ['order' => $order->id, 'item' => $item->id]) }}" method="POST" onsubmit="return confirm('Remove this merchandise item from Order #{{ $order->order_number }}? Order total will be recalculated.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Remove item from order" class="px-2 py-1 rounded-lg text-rose-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Delete Item</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- 8-Stage Production Lifecycle -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">
                    🚀 Production & Fulfillment Lifecycle
                </h3>

                @php
                    $stages = [
                        'order_placed' => ['num' => 1, 'label' => 'Placed'],
                        'payment_confirmed' => ['num' => 2, 'label' => 'Confirmed'],
                        'supplier_assigned' => ['num' => 3, 'label' => 'Assigned'],
                        'fabric_sourcing' => ['num' => 4, 'label' => 'Fabric & Print'],
                        'quality_check' => ['num' => 5, 'label' => 'QC Check'],
                        'ready_for_dispatch' => ['num' => 6, 'label' => 'Dispatch'],
                        'shipped' => ['num' => 7, 'label' => 'Shipped'],
                        'delivered' => ['num' => 8, 'label' => 'Delivered'],
                    ];
                    $currentIdx = 1;
                    if ($order->status === 'payment_confirmed') $currentIdx = 2;
                    elseif ($order->status === 'supplier_assigned') $currentIdx = 3;
                    elseif (in_array($order->status, ['in_production', 'production_started', 'fabric_sourcing'])) $currentIdx = 4;
                    elseif ($order->status === 'quality_check') $currentIdx = 5;
                    elseif ($order->status === 'ready_for_dispatch') $currentIdx = 6;
                    elseif ($order->status === 'shipped') $currentIdx = 7;
                    elseif ($order->status === 'delivered') $currentIdx = 8;
                @endphp

                <div class="grid grid-cols-4 sm:grid-cols-8 gap-2.5 pt-2">
                    @foreach($stages as $key => $st)
                    <div class="flex flex-col items-center text-center space-y-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition {{ $st['num'] <= $currentIdx ? 'bg-violet-600 text-white shadow-sm shadow-violet-600/30 ring-4 ring-violet-500/15' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700' }}">
                            @if($st['num'] < $currentIdx)
                                ✓
                            @else
                                {{ $st['num'] }}
                            @endif
                        </div>
                        <span class="text-[11px] leading-tight {{ $st['num'] <= $currentIdx ? 'text-slate-900 dark:text-white font-bold' : 'text-slate-400 dark:text-slate-500 font-medium' }}">
                            {{ $st['label'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Audit & Dispatch Activity History -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">
                    📜 Production Audit & Activity Log
                </h3>

                <div class="space-y-3">
                    @forelse($order->statusHistories as $log)
                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs">
                        <div class="w-2.5 h-2.5 rounded-full bg-violet-500 mt-1 shrink-0 ring-4 ring-violet-500/15"></div>
                        <div class="flex-1 space-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-slate-900 dark:text-white capitalize">
                                    {{ ucwords(str_replace('_', ' ', $log->status)) }}
                                </span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">{{ $log->created_at->format('M d, Y • h:i A') }}</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 text-xs leading-relaxed">{{ $log->comment }}</p>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">Logged by: {{ $log->user->name ?? 'System Engine' }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-slate-400 py-6 text-center">No status logs recorded yet.</div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Quick Actions & Metadata (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Update Order Status -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
                <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">⚡ Update Order Status</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Advance lifecycle phase or confirm payment.</p>
                </div>

                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Lifecycle Status
                        </label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                            <option value="pending_confirmation" {{ $order->status === 'pending_confirmation' ? 'selected' : '' }}>Pending Confirmation</option>
                            <option value="payment_confirmed" {{ $order->status === 'payment_confirmed' ? 'selected' : '' }}>Payment Confirmed</option>
                            <option value="supplier_assigned" {{ $order->status === 'supplier_assigned' ? 'selected' : '' }}>Supplier Assigned</option>
                            <option value="in_production" {{ $order->status === 'in_production' ? 'selected' : '' }}>In Production (Printing/Cutting)</option>
                            <option value="quality_check" {{ $order->status === 'quality_check' ? 'selected' : '' }}>Quality Check Passed</option>
                            <option value="ready_for_dispatch" {{ $order->status === 'ready_for_dispatch' ? 'selected' : '' }}>Ready for Dispatch</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped / On The Way</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered Successfully</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Payment Status
                        </label>
                        <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Audit Note
                        </label>
                        <textarea name="comment" rows="2" placeholder="Optional dispatch note or status explanation..."
                                  class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Save Status Changes
                    </button>
                </form>
            </div>

            <!-- Assign Manufacturer -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
                <div class="border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">🏭 Allocate Factory Hub</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Delegate production to a verified manufacturer.</p>
                </div>

                @if($order->supplier)
                <div class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/25 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-bold text-emerald-700 dark:text-emerald-300">
                        <span>✓ Assigned Partner</span>
                        <span>★ {{ $order->supplier->rating }}</span>
                    </div>
                    <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->supplier->company_name }}</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-400">{{ $order->supplier->city ?? 'Dhaka Hub' }} &bull; Lead: {{ $order->supplier->avg_lead_days }} days</div>
                </div>
                @endif

                <form action="{{ route('admin.orders.assign-supplier', $order->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Factory Partner
                        </label>
                        <select name="supplier_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15">
                            <option value="">-- Select Verified Factory --</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ $order->supplier_id == $sup->id ? 'selected' : '' }}>
                                {{ $sup->company_name }} ({{ $sup->city }} • MOQ: {{ $sup->min_order_qty }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Production Instructions
                        </label>
                        <textarea name="comment" rows="2" placeholder="Fabric spec, print instructions..."
                                  class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm shadow-emerald-600/25 transition cursor-pointer">
                        Assign Manufacturer
                    </button>
                </form>
            </div>

            <!-- Destination & Campus Contact -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-3.5">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm border-b border-slate-200 dark:border-slate-800 pb-2.5">
                    📍 Destination & Contact
                </h3>

                @php
                    $sAddr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address, true) ?: []);
                    $recipientName = $sAddr['full_name'] ?? $order->user->name ?? 'Student';
                    $recipientPhone = $sAddr['phone'] ?? $order->user->phone ?? 'N/A';
                    $recipientUni = $sAddr['university'] ?? 'Campus Drop Zone';
                    $recipientHall = $sAddr['hall_or_hostel'] ?? null;
                    $recipientZone = $sAddr['delivery_zone'] ?? null;
                    $recipientCity = $sAddr['city'] ?? 'Dhaka';
                @endphp

                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px]">Recipient Name</span>
                        <span class="font-bold text-slate-900 dark:text-white text-sm">{{ $recipientName }}</span>
                    </div>

                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px]">Phone Contact</span>
                        <a href="tel:{{ $recipientPhone }}" class="font-mono font-bold text-violet-700 dark:text-cyan-400 hover:underline">
                            {{ $recipientPhone }}
                        </a>
                    </div>

                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px]">University & Address</span>
                        <span class="text-slate-800 dark:text-slate-200 font-semibold">{{ $recipientUni }}</span>
                        @if($recipientHall)
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $recipientHall }}</div>
                        @endif
                    </div>

                    @if($recipientZone)
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px] mb-1">Delivery Zone</span>
                        <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                            {{ $recipientZone }}
                        </span>
                    </div>
                    @endif

                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px]">City</span>
                        <span class="text-slate-800 dark:text-slate-200 font-medium">{{ $recipientCity }}</span>
                    </div>

                    @if($order->notes)
                    <div class="pt-2.5 border-t border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 dark:text-slate-400 block text-[11px]">Client Delivery Notes</span>
                        <p class="text-slate-700 dark:text-slate-300 italic text-xs mt-0.5">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-3.5">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm border-b border-slate-200 dark:border-slate-800 pb-2.5">
                    💳 Payment Breakdown
                </h3>

                @php
                    $shippingCost = $order->shipping_fee ?? 0;
                    $discountAmt = $order->discount ?? 0;
                @endphp

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">৳{{ number_format($order->subtotal ?? ($order->total - $shippingCost + $discountAmt)) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Shipping Fee</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">
                            {{ $shippingCost > 0 ? '৳' . number_format($shippingCost) : 'FREE' }}
                        </span>
                    </div>
                    @if($discountAmt > 0)
                    <div class="flex justify-between text-emerald-600 dark:text-emerald-400">
                        <span>Coupon Discount</span>
                        <span class="font-bold">-৳{{ number_format($discountAmt) }}</span>
                    </div>
                    @endif
                    <div class="pt-2.5 border-t border-slate-200 dark:border-slate-800 flex justify-between items-center text-sm">
                        <span class="font-bold text-slate-900 dark:text-white">Total Amount</span>
                        <span class="font-display font-extrabold text-violet-700 dark:text-cyan-400 text-base">৳{{ number_format($order->total) }}</span>
                    </div>

                    <div class="pt-2 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 dark:text-slate-400">Method: <strong class="text-slate-800 dark:text-slate-200 uppercase">{{ $order->payment_method ?? 'COD' }}</strong></span>
                        <span class="px-2 py-0.5 rounded-full font-bold border {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30' }}">
                            {{ strtoupper($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Artwork Zoom Modal -->
    <div x-show="previewModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm"
         @click="previewModal = null">
        <div class="relative max-w-2xl w-full bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-2xl" @click.stop>
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800 mb-3">
                <span class="text-sm font-bold text-slate-900 dark:text-white">Custom Print Inspection</span>
                <button type="button" @click="previewModal = null" class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700">Close &times;</button>
            </div>
            <div class="bg-slate-100 dark:bg-slate-950 rounded-xl p-4 flex items-center justify-center max-h-[70vh]">
                <img :src="previewModal" alt="Full Preview" class="max-h-[60vh] object-contain">
            </div>
        </div>
    </div>

    <!-- Adobe Illustrator (.AI) All-Section Pattern Sheet Direct Viewer Modal -->
    <div x-show="aiPreviewModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md"
         @click="aiPreviewModal = null">
        <div class="relative max-w-6xl w-full bg-white dark:bg-[#0B0F17] rounded-3xl border border-slate-200 dark:border-slate-800 p-5 shadow-2xl space-y-4" @click.stop>
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-2.5">
                    <span class="px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-400 border border-amber-500/40 text-xs font-black">AI VECTOR PACK</span>
                    <div>
                        <div class="text-sm font-black text-slate-900 dark:text-white" x-text="aiTitle || 'Production Pattern Sheet'"></div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">Front Panel &bull; Back Panel &bull; Left &amp; Right Sleeves &bull; Collar &bull; CMYK Separations</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a :href="aiDownloadUrl" class="px-3.5 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                        <span>⬇️ Download .AI File</span>
                    </a>
                    <button type="button" @click="aiPreviewModal = null" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700">Close &times;</button>
                </div>
            </div>
            <div class="bg-[#0B0F19] rounded-2xl p-3 border border-slate-800 flex items-center justify-center max-h-[75vh] overflow-auto">
                <img :src="aiPreviewModal" alt="Adobe Illustrator Pattern Sheet" class="w-full h-auto max-h-[70vh] object-contain rounded-xl">
            </div>
        </div>
    </div>

</div>
@endsection
