@extends('layouts.app')

@section('title', 'Supplier Portal & Production Queue — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold text-cyan-400 uppercase tracking-wider">{{ $supplier->company_name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300">
                        FACTORY PORTAL
                    </span>
                </div>
                <h1 class="text-3xl font-black font-display text-white">
                    Apparel Production & Dispatch Hub
                </h1>
            </div>
        </div>

        <!-- Metrics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Total Factory Orders</span>
                <div class="text-2xl font-black text-white">{{ $metrics['total_orders'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">In Active Production</span>
                <div class="text-2xl font-black text-purple-400">{{ $metrics['in_production'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Delivered Orders</span>
                <div class="text-2xl font-black text-emerald-400">{{ $metrics['completed'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Production Revenue</span>
                <div class="text-2xl font-black text-cyan-400">৳{{ number_format($metrics['revenue_est']) }}</div>
            </div>
        </div>

        <!-- Assigned Production Orders Queue -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <h3 class="text-lg font-bold text-white">Assigned Manufacturing Orders</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-800">
                        <tr>
                            <th class="pb-3">Order Number</th>
                            <th class="pb-3">Client</th>
                            <th class="pb-3">Product / Customization</th>
                            <th class="pb-3">Total (BDT)</th>
                            <th class="pb-3">Current Status</th>
                            <th class="pb-3 text-right">Update Milestone</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($assignedOrders as $order)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="py-4 font-mono font-bold text-cyan-400">
                                <a href="{{ route('orders.show', $order->id) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="py-4 text-slate-200 font-semibold">{{ $order->user->name }}</td>
                            <td class="py-4 text-slate-300">
                                @foreach($order->items as $it)
                                    <div>{{ $it->product->name }} ({{ $it->size }} / {{ $it->color }}) &times; {{ $it->quantity }}</div>
                                @endforeach
                            </td>
                            <td class="py-4 font-bold text-white">৳{{ number_format($order->total) }}</td>
                            <td class="py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_color }}">
                                    {{ $order->formatted_status }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <form action="{{ route('supplier.update-order-status', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <select name="status" class="px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-white text-[11px] focus:outline-none">
                                        <option value="production_started" {{ $order->status === 'production_started' ? 'selected' : '' }}>Production Started</option>
                                        <option value="quality_check" {{ $order->status === 'quality_check' ? 'selected' : '' }}>Quality Check (QA)</option>
                                        <option value="ready_for_dispatch" {{ $order->status === 'ready_for_dispatch' ? 'selected' : '' }}>Ready for Dispatch</option>
                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped (Dispatched)</option>
                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered to Campus</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 font-bold text-white text-[11px] transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500 italic">No assigned orders in queue right now.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

