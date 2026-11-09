@extends('layouts.admin')

@section('title', 'Manage Order ' . $order->order_number . ' — Admin CampusDrop')
@section('page-title', 'Order ' . $order->order_number)

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders') }}" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition" title="Back to Orders List">
                &larr; Back
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-black font-display text-slate-900 dark:text-white">Order {{ $order->order_number }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_color }}">
                        {{ $order->formatted_status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Placed by <strong class="text-slate-800 dark:text-slate-200">{{ $order->user->name }}</strong> on {{ $order->created_at->format('M d, Y • h:i A') }} ({{ $order->created_at->diffForHumans() }})
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('orders.show', $order->id) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition flex items-center gap-1.5">
                <span>View Live Tracker</span>
                <span>↗</span>
            </a>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-md shadow-violet-600/20 transition flex items-center gap-1.5">
                <span>Print Official Invoice</span>
                <span>🧾</span>
            </a>
        </div>
    </div>

    <!-- 2-Column Master Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN: Items, Stepper & Timeline (8 Cols) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Ordered Merchandise Items Card -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                        <span>👕 Ordered Merchandise Artwork & Specs</span>
                    </h3>
                    <span class="text-xs text-slate-500 font-mono">{{ $order->items->count() }} line item(s)</span>
                </div>

                <div class="space-y-4">
                    @foreach($order->items as $item)
                    @php
                        $previewUrl = $item->preview_image_url;
                        $isCustom = $item->customization_data || $item->preview_image_url !== ($item->product->featured_image_url ?? $item->product->featured_image);
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <!-- Artwork Thumbnail -->
                            <div class="relative w-20 h-20 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0 shadow-md flex items-center justify-center group">
                                <img src="{{ $previewUrl }}" alt="Merch Art" class="w-full h-full object-contain p-1" onerror="this.src='{{ $item->product->featured_image ?? '' }}'">
                                @if($previewUrl)
                                <a href="{{ $previewUrl }}" target="_blank" class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-[10px] font-bold">
                                    Enlarge ↗
                                </a>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $item->display_title }}</h4>
                                    @if($isCustom)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-cyan-500/20 text-cyan-600 dark:text-cyan-300 border border-cyan-500/30">
                                            🎨 CUSTOM ARTWORK
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[9px] font-semibold bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400">Standard</span>
                                    @endif
                                </div>

                                <div class="text-xs text-slate-600 dark:text-slate-300">
                                    Size: <strong class="text-violet-600 dark:text-violet-400">{{ $item->size }}</strong> &bull; Color: <strong class="capitalize">{{ $item->color }}</strong> &bull; Qty: <strong class="text-slate-900 dark:text-white">{{ $item->quantity }} pcs</strong>
                                </div>

                                <div class="text-[11px] text-slate-500 flex items-center gap-2">
                                    <span>🧵 {{ $item->fabric_name }}</span>
                                    <span>&bull;</span>
                                    <span>DTF & Silk-Screen Ready</span>
                                </div>
                            </div>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="sm:text-right shrink-0">
                            <div class="text-xs text-slate-400">Unit: ৳{{ number_format($item->unit_price) }}</div>
                            <div class="text-base font-black text-slate-900 dark:text-white mt-0.5">৳{{ number_format($item->total_price) }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Live Production Lifecycle Stepper -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                <h3 class="font-bold text-slate-900 dark:text-white text-sm">
                    🚀 Production & Fulfillment Lifecycle Stages
                </h3>

                @php
                    $stages = [
                        'order_placed' => ['num' => 1, 'label' => 'Order Placed'],
                        'payment_confirmed' => ['num' => 2, 'label' => 'Payment Confirmed'],
                        'supplier_assigned' => ['num' => 3, 'label' => 'Factory Assigned'],
                        'fabric_sourcing' => ['num' => 4, 'label' => 'Fabric & Print'],
                        'quality_check' => ['num' => 5, 'label' => 'Quality Check'],
                        'ready_for_dispatch' => ['num' => 6, 'label' => 'Ready for Dispatch'],
                        'shipped' => ['num' => 7, 'label' => 'Shipped'],
                        'delivered' => ['num' => 8, 'label' => 'Delivered'],
                    ];
                    $currentIdx = 1;
                    if ($order->status === 'payment_confirmed') $currentIdx = 2;
                    elseif ($order->status === 'supplier_assigned') $currentIdx = 3;
                    elseif ($order->status === 'in_production' || $order->status === 'fabric_sourcing') $currentIdx = 4;
                    elseif ($order->status === 'quality_check') $currentIdx = 5;
                    elseif ($order->status === 'ready_for_dispatch') $currentIdx = 6;
                    elseif ($order->status === 'shipped') $currentIdx = 7;
                    elseif ($order->status === 'delivered') $currentIdx = 8;
                @endphp

                <div class="grid grid-cols-4 sm:grid-cols-8 gap-2 pt-2">
                    @foreach($stages as $key => $st)
                    <div class="flex flex-col items-center text-center space-y-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-xs transition {{ $st['num'] <= $currentIdx ? 'bg-gradient-to-tr from-violet-600 to-indigo-600 text-white shadow-md shadow-violet-600/30 ring-2 ring-violet-500/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 border border-slate-200 dark:border-slate-700' }}">
                            @if($st['num'] < $currentIdx)
                                ✓
                            @else
                                {{ $st['num'] }}
                            @endif
                        </div>
                        <span class="text-[10px] font-semibold leading-tight {{ $st['num'] <= $currentIdx ? 'text-slate-900 dark:text-white font-bold' : 'text-slate-400' }}">
                            {{ $st['label'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Activity & Audit History Timeline -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                <h3 class="font-bold text-slate-900 dark:text-white text-sm">
                    📜 Production Audit & Dispatch Activity Log
                </h3>

                <div class="space-y-3 pt-1">
                    @forelse($order->statusHistories as $log)
                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs">
                        <div class="w-2.5 h-2.5 rounded-full bg-violet-500 mt-1 shrink-0"></div>
                        <div class="flex-1 space-y-0.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-900 dark:text-white capitalize">
                                    {{ ucwords(str_replace('_', ' ', $log->status)) }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $log->created_at->format('M d, Y • h:i A') }}</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-300 text-xs leading-relaxed">{{ $log->comment }}</p>
                            <div class="text-[10px] text-slate-400 font-medium">Logged by: {{ $log->user->name ?? 'System Engine' }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-slate-400 py-4 text-center">No status logs recorded yet.</div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Quick Status Update & Assignment Controls (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card 1: Update Order Status -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-lg">
                <div class="border-b border-slate-200 dark:border-slate-800 pb-2">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                        <span>⚡ Quick Status Transition</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Push order to the next production or dispatch phase.</p>
                </div>

                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                            Order Lifecycle Status
                        </label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500">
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
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                            Payment Status
                        </label>
                        <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                            Audit Note / Client Comment
                        </label>
                        <textarea name="comment" rows="2" placeholder="e.g. Batch assigned to DTF printing department, expected completion in 48 hours..." 
                                  class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-md shadow-violet-600/30 transition">
                        Update Order Status
                    </button>
                </form>
            </div>

            <!-- Card 2: Assign Manufacturer / Supplier Hub -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-lg">
                <div class="border-b border-slate-200 dark:border-slate-800 pb-2">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                        <span>🏭 Allocate Verified Manufacturer</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Delegate batch manufacturing to an audited factory partner.</p>
                </div>

                @if($order->supplier)
                <div class="p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 space-y-1">
                    <div class="flex items-center justify-between text-xs font-bold text-emerald-600 dark:text-emerald-300">
                        <span>✓ Currently Assigned</span>
                        <span>★ {{ $order->supplier->rating }}</span>
                    </div>
                    <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->supplier->company_name }}</div>
                    <div class="text-[10px] text-slate-500">{{ $order->supplier->city ?? 'Dhaka Hub' }} &bull; Lead Time: {{ $order->supplier->avg_lead_days }} days</div>
                </div>
                @endif

                <form action="{{ route('admin.orders.assign-supplier', $order->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                            Select Factory Hub
                        </label>
                        <select name="supplier_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-violet-500">
                            <option value="">-- Choose Factory Partner --</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ $order->supplier_id == $sup->id ? 'selected' : '' }}>
                                {{ $sup->company_name }} ({{ $sup->city }} • MOQ: {{ $sup->min_order_qty }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                            Production Notes / Instructions
                        </label>
                        <textarea name="comment" rows="2" placeholder="e.g. Ensure 320 GSM French Terry and DTF print curing..." 
                                  class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition">
                        Assign to Manufacturer
                    </button>
                </form>
            </div>

            <!-- Card 3: Delivery & Client Destination -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-3">
                <h3 class="font-bold text-slate-900 dark:text-white text-sm border-b border-slate-200 dark:border-slate-800 pb-2 flex items-center gap-2">
                    <span>📍 Destination & Campus Contact</span>
                </h3>

                @php
                    $sAddr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address, true) ?: []);
                    $recipientName = $sAddr['full_name'] ?? $order->user->name ?? 'Student';
                    $recipientPhone = $sAddr['phone'] ?? $order->phone ?? $order->user->phone ?? 'N/A';
                    $recipientUni = $sAddr['university'] ?? 'Campus Drop Zone';
                    $recipientHall = $sAddr['hall_or_hostel'] ?? null;
                    $recipientZone = $sAddr['delivery_zone'] ?? null;
                    $recipientCity = $sAddr['city'] ?? $order->city ?? 'Dhaka';
                @endphp

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-500 block text-[11px]">Recipient Name</span>
                        <span class="font-bold text-slate-900 dark:text-white text-sm">{{ $recipientName }}</span>
                    </div>

                    <div>
                        <span class="text-slate-500 block text-[11px]">Phone Contact</span>
                        <a href="tel:{{ $recipientPhone }}" class="font-mono font-bold text-cyan-600 dark:text-cyan-400 hover:underline">
                            📞 {{ $recipientPhone }}
                        </a>
                    </div>

                    <div>
                        <span class="text-slate-500 block text-[11px]">University & Hall</span>
                        <span class="text-slate-800 dark:text-slate-200 font-semibold">{{ $recipientUni }}</span>
                        @if($recipientHall)
                            <div class="text-[10px] text-slate-400">{{ $recipientHall }}</div>
                        @endif
                    </div>

                    @if($recipientZone)
                    <div>
                        <span class="text-slate-500 block text-[11px]">Delivery Zone</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/10 text-violet-600 dark:text-violet-400 border border-violet-500/20">
                            {{ $recipientZone }}
                        </span>
                    </div>
                    @endif

                    <div>
                        <span class="text-slate-500 block text-[11px]">City / Region</span>
                        <span class="text-slate-800 dark:text-slate-200 font-medium">{{ $recipientCity }}</span>
                    </div>

                    @if($order->notes)
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block text-[10px]">Client Delivery Instructions</span>
                        <p class="text-slate-700 dark:text-slate-300 italic text-[11px] mt-0.5">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Card 4: Price & Financial Breakdown -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-3">
                <h3 class="font-bold text-slate-900 dark:text-white text-sm border-b border-slate-200 dark:border-slate-800 pb-2 flex items-center gap-2">
                    <span>💳 Payment Breakdown</span>
                </h3>

                @php
                    $shippingCost = $order->shipping_fee ?? 0;
                    $discountAmt = $order->discount ?? 0;
                @endphp

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Items Subtotal:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">৳{{ number_format($order->subtotal ?? ($order->total - $shippingCost + $discountAmt)) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500 dark:text-slate-400">
                        <span>Shipping Delivery:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">
                            {{ $shippingCost > 0 ? '৳' . number_format($shippingCost) : 'FREE' }}
                        </span>
                    </div>
                    @if($discountAmt > 0)
                    <div class="flex justify-between text-emerald-600 dark:text-emerald-400">
                        <span>Coupon Discount:</span>
                        <span class="font-bold">-৳{{ number_format($discountAmt) }}</span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex justify-between items-center text-sm">
                        <span class="font-bold text-slate-900 dark:text-white">Total Amount:</span>
                        <span class="font-black text-cyan-600 dark:text-cyan-400 text-base">৳{{ number_format($order->total) }}</span>
                    </div>

                    <div class="pt-2 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500">Method: <strong class="text-slate-700 dark:text-slate-300 uppercase">{{ $order->payment_method ?? 'COD' }}</strong></span>
                        <span class="px-2 py-0.5 rounded-full font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-300' : 'bg-amber-500/20 text-amber-600 dark:text-amber-300' }}">
                            {{ strtoupper($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
