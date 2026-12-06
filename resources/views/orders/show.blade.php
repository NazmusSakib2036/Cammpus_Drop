@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' — Tracking & Details')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-8 sm:py-12 transition-colors duration-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200 dark:border-slate-800">
            <div>
                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Order Reference:</span>
                    <span class="font-mono font-bold text-violet-600 dark:text-cyan-400 text-sm tracking-wider">{{ $order->order_number }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_color }}">
                        {{ $order->formatted_status }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black font-display text-slate-900 dark:text-white">
                    Order Production & Dispatch Tracking
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-semibold text-xs border border-slate-200 dark:border-slate-700 transition flex items-center gap-1.5 shadow-sm">
                    <span>🖨️ Printable Invoice</span>
                </a>
            </div>
        </div>

        <!-- ============================================== -->
        <!-- STEPPER TIMELINE                               -->
        <!-- ============================================== -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-6 shadow-sm">
            <h3 class="font-bold text-slate-900 dark:text-white text-sm">Live Production Lifecycle</h3>

            @php
                $steps = [
                    'pending_confirmation' => 'Order Placed',
                    'payment_confirmed' => 'Payment Confirmed',
                    'supplier_assigned' => 'Supplier Assigned',
                    'production_started' => 'Fabric & Print',
                    'quality_check' => 'Quality Check',
                    'ready_for_dispatch' => 'Ready for Dispatch',
                    'shipped' => 'Shipped',
                    'delivered' => 'Delivered',
                ];

                $stepKeys = array_keys($steps);
                $currentIdx = array_search($order->status, $stepKeys);
                if ($currentIdx === false) $currentIdx = 1;
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 text-center">
                @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $stepKeys); @endphp
                    <div class="space-y-2">
                        <div class="w-9 h-9 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ $idx <= $currentIdx ? 'bg-violet-600 text-white shadow-lg shadow-violet-600/40' : 'bg-slate-100 dark:bg-slate-900 text-slate-400 dark:text-slate-600 border border-slate-200 dark:border-slate-800' }}">
                            {{ $idx + 1 }}
                        </div>
                        <div class="text-[11px] font-medium {{ $idx <= $currentIdx ? 'text-slate-900 dark:text-white font-semibold' : 'text-slate-400 dark:text-slate-600' }}">
                            {{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>

            @if($order->shipment)
            <div class="p-4 rounded-2xl bg-cyan-50 dark:bg-cyan-950/30 border border-cyan-200 dark:border-cyan-500/30 flex items-center justify-between text-xs">
                <div class="space-y-0.5">
                    <span class="text-slate-500 dark:text-slate-400 block">Courier Tracking:</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ $order->shipment->courier_name }} &bull; <span class="font-mono text-cyan-600 dark:text-cyan-300">{{ $order->shipment->tracking_number }}</span></span>
                </div>
                @if($order->shipment->tracking_url)
                <a href="{{ $order->shipment->tracking_url }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-xs transition">
                    Track Live &rarr;
                </a>
                @endif
            </div>
            @endif
        </div>

        <!-- ============================================== -->
        <!-- ORDER DETAILS & QR VERIFICATION                -->
        <!-- ============================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Items Left -->
            <div class="lg:col-span-8 space-y-6">
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-sm">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm">Ordered Merchandise Items</h3>

                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-start justify-between gap-4 p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs shadow-xs">
                            <div class="flex items-center gap-4">
                                <!-- Customized Front Artwork Thumbnail with Badge -->
                                <div class="w-18 h-18 sm:w-20 sm:h-20 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-950 border-2 border-violet-500/40 shadow-md shrink-0 relative group">
                                    <img src="{{ $item->preview_image_url }}" 
                                         alt="{{ $item->display_title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                         onerror="this.onerror=null; this.src='{{ $item->product->featured_image_url ?? $item->product->featured_image }}';">
                                    @if(!empty($item->customization_data))
                                    <div class="absolute bottom-0 inset-x-0 bg-slate-950/80 backdrop-blur-xs py-0.5 text-center text-[9px] text-violet-300 font-bold uppercase tracking-wider">
                                        Custom Art
                                    </div>
                                    @endif
                                </div>

                                <div class="space-y-1">
                                    <h4 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-2">
                                        <span>{{ $item->display_title }}</span>
                                        @if(!empty($item->customization_data) && $item->display_title !== $item->product->name)
                                            <span class="text-[10px] text-slate-500 font-normal">({{ $item->product->name }})</span>
                                        @endif
                                    </h4>
                                    <div class="text-slate-600 dark:text-slate-400 text-xs flex items-center gap-1.5 flex-wrap">
                                        <span>Size: <strong class="text-slate-900 dark:text-white">{{ $item->size }}</strong></span>
                                        <span>&bull;</span>
                                        <span class="flex items-center gap-1">
                                            Color: 
                                            <span class="inline-block w-2.5 h-2.5 rounded-full border border-slate-400 dark:border-slate-600" style="background-color: {{ $item->color_hex }}"></span>
                                            <strong class="text-slate-900 dark:text-white font-mono">{{ $item->color_cmyk }}</strong>
                                            <span class="text-[10px] text-slate-400 font-mono">({{ $item->color_hex }})</span>
                                        </span>
                                        @if(!empty($item->fabric_name))
                                            <span>&bull;</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] bg-cyan-100 dark:bg-cyan-950/40 border border-cyan-300 dark:border-cyan-800/40 text-cyan-800 dark:text-cyan-300 font-medium">
                                                🧵 {{ $item->fabric_name }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-violet-600 dark:text-cyan-400 font-bold font-mono text-xs">
                                        {{ $item->quantity }} &times; BDT {{ number_format($item->unit_price, 2) }}
                                    </div>
                                </div>
                            </div>
                            <div class="font-bold text-slate-900 dark:text-white font-mono text-sm shrink-0">
                                BDT {{ number_format($item->total_price, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Financial Summary -->
                    <div class="space-y-2 pt-4 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-400">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="text-slate-900 dark:text-white font-semibold font-mono">BDT {{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-600 dark:text-emerald-400 font-semibold font-mono">
                            <span>Discount:</span>
                            <span>- BDT {{ number_format($order->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Campus Delivery:</span>
                            <span class="text-slate-900 dark:text-white font-semibold font-mono">
                                @if((float)$order->shipping_fee == 0)
                                    <span class="text-emerald-600 dark:text-emerald-400 font-bold">FREE</span>
                                @else
                                    BDT {{ number_format($order->shipping_fee, 2) }}
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between text-sm font-black text-slate-900 dark:text-white pt-2 border-t border-slate-200 dark:border-slate-800">
                            <span>Total Paid:</span>
                            <span class="text-violet-600 dark:text-cyan-300 font-mono text-lg">BDT {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Status Activity Logs -->
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-sm">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm">Production Activity History</h3>
                    <div class="space-y-3">
                        @foreach($order->statusHistories as $hist)
                        <div class="flex items-start gap-3 text-xs">
                            <span class="w-2 h-2 rounded-full bg-violet-500 mt-1.5 shrink-0"></span>
                            <div>
                                <div class="font-semibold text-slate-900 dark:text-slate-200 capitalize">{{ str_replace('_', ' ', $hist->status) }}</div>
                                <div class="text-slate-600 dark:text-slate-400 text-[11px]">{{ $hist->comment }}</div>
                                <div class="text-slate-400 dark:text-slate-500 text-[10px]">{{ $hist->created_at->format('M d, Y - h:i A') }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: QR Authenticity & Delivery Address -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Digital QR Authenticity Badge -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4 text-center shadow-sm">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400 block">Garment Authenticity QR</span>
                    
                    <div class="p-4 rounded-2xl bg-white inline-block shadow-md border border-slate-200 dark:border-transparent">
                        <img src="{{ $order->qr_code_url }}" alt="Order QR" class="w-36 h-36 mx-auto">
                    </div>

                    <div class="text-xs text-slate-600 dark:text-slate-400">
                        Scan with your smartphone camera to verify authentic university production.
                    </div>
                    
                    <a href="{{ route('orders.verify', $order->order_number) }}" target="_blank" class="text-xs text-violet-600 dark:text-cyan-400 hover:underline font-semibold block">
                        Verify Authenticity Page &rarr;
                    </a>
                </div>

                <!-- Delivery Address Card -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-3 text-xs shadow-sm">
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Delivery Address</h4>
                    @if($order->shipping_address)
                    <div class="space-y-1 text-slate-600 dark:text-slate-300">
                        <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->shipping_address['full_name'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['university'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['hall_or_hostel'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['city'] ?? '' }}</div>
                        @if(!empty($order->shipping_address['delivery_zone']))
                            <div class="text-violet-600 dark:text-violet-400 font-semibold text-[11px] pt-1">
                                📍 {{ $order->shipping_address['delivery_zone'] }}
                            </div>
                        @endif
                        <div class="text-slate-500 dark:text-slate-400 pt-1">📞 {{ $order->shipping_address['phone'] ?? '' }}</div>
                    </div>
                    @endif
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
