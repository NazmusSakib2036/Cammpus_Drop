@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' — Tracking & Details')

@section('content')
<div class="min-h-screen bg-slate-950 py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs text-slate-400">Order Reference:</span>
                    <span class="font-mono font-bold text-cyan-400 text-sm">{{ $order->order_number }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_color }}">
                        {{ $order->formatted_status }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black font-display text-white">
                    Order Production & Dispatch Tracking
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition flex items-center gap-1.5">
                    <span>🖨️ Printable Invoice</span>
                </a>
            </div>
        </div>

        <!-- ============================================== -->
        <!-- STEPPER TIMELINE                               -->
        <!-- ============================================== -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <h3 class="font-bold text-white text-sm">Live Production Lifecycle</h3>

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
                        <div class="w-9 h-9 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ $idx <= $currentIdx ? 'bg-violet-600 text-white shadow-lg shadow-violet-600/40' : 'bg-slate-900 text-slate-600 border border-slate-800' }}">
                            {{ $idx + 1 }}
                        </div>
                        <div class="text-[11px] font-medium {{ $idx <= $currentIdx ? 'text-white font-semibold' : 'text-slate-600' }}">
                            {{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>

            @if($order->shipment)
            <div class="p-4 rounded-2xl bg-cyan-950/30 border border-cyan-500/30 flex items-center justify-between text-xs">
                <div class="space-y-0.5">
                    <span class="text-slate-400 block">Courier Tracking:</span>
                    <span class="font-bold text-white">{{ $order->shipment->courier_name }} &bull; <span class="font-mono text-cyan-300">{{ $order->shipment->tracking_number }}</span></span>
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
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-sm">Ordered Merchandise Items</h3>

                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-start justify-between gap-4 p-4 rounded-2xl bg-slate-900 border border-slate-800 text-xs">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-950 border border-slate-700 shrink-0">
                                    <img src="{{ $item->product->featured_image }}" class="w-full h-full object-cover">
                                </div>
                                <div class="space-y-1">
                                    <h4 class="font-bold text-white text-sm">{{ $item->product->name }}</h4>
                                    <div class="text-slate-400">
                                        Size: <strong class="text-white">{{ $item->size }}</strong> &bull; Color: <strong class="text-white">{{ $item->color }}</strong>
                                    </div>
                                    <div class="text-cyan-400 font-bold">
                                        {{ $item->quantity }} &times; BDT {{ number_format($item->unit_price, 2) }}
                                    </div>
                                </div>
                            </div>
                            <div class="font-bold text-white text-sm">
                                BDT {{ number_format($item->total_price, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Financial Summary -->
                    <div class="space-y-2 pt-4 border-t border-slate-800 text-xs text-slate-400">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="text-white font-semibold">BDT {{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-400">
                            <span>Discount:</span>
                            <span>- BDT {{ number_format($order->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Campus Delivery:</span>
                            <span class="text-white font-semibold">BDT {{ number_format($order->shipping_fee, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-black text-white pt-2 border-t border-slate-800">
                            <span>Total Paid:</span>
                            <span class="text-cyan-300">BDT {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Status Activity Logs -->
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-sm">Production Activity History</h3>
                    <div class="space-y-3">
                        @foreach($order->statusHistories as $hist)
                        <div class="flex items-start gap-3 text-xs">
                            <span class="w-2 h-2 rounded-full bg-violet-400 mt-1.5 shrink-0"></span>
                            <div>
                                <div class="font-semibold text-slate-200 capitalize">{{ str_replace('_', ' ', $hist->status) }}</div>
                                <div class="text-slate-400 text-[11px]">{{ $hist->comment }}</div>
                                <div class="text-slate-500 text-[10px]">{{ $hist->created_at->format('M d, Y - h:i A') }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: QR Authenticity & Delivery Address -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Digital QR Authenticity Badge -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4 text-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-violet-400 block">Garment Authenticity QR</span>
                    
                    <div class="p-4 rounded-2xl bg-white inline-block shadow-xl">
                        <img src="{{ $order->qr_code_url }}" alt="Order QR" class="w-36 h-36 mx-auto">
                    </div>

                    <div class="text-xs text-slate-400">
                        Scan with your smartphone camera to verify authentic university production.
                    </div>
                    
                    <a href="{{ route('orders.verify', $order->order_number) }}" target="_blank" class="text-xs text-cyan-400 hover:text-cyan-300 font-semibold block">
                        Verify Authenticity Page &rarr;
                    </a>
                </div>

                <!-- Delivery Address Card -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-3 text-xs">
                    <h4 class="font-bold text-white text-sm">Delivery Address</h4>
                    @if($order->shipping_address)
                    <div class="space-y-1 text-slate-300">
                        <div class="font-bold text-white">{{ $order->shipping_address['full_name'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['university'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['hall_or_hostel'] ?? '' }}</div>
                        <div>{{ $order->shipping_address['city'] ?? '' }}</div>
                        <div class="text-slate-400">📞 {{ $order->shipping_address['phone'] ?? '' }}</div>
                    </div>
                    @endif
                </div>

            </div>

        </div>

    </div>
</div>
@endsection

