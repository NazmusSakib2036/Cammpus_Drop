@extends('layouts.app')

@section('title', 'My Orders — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between pb-6 border-b border-slate-800">
            <div>
                <h1 class="text-2xl font-black font-display text-white">My Orders & Shipments</h1>
                <p class="text-xs text-slate-400 mt-1">Track garment production, verify delivery statuses, and download tax invoices.</p>
            </div>
        </div>

        <div class="glass-panel rounded-3xl border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-900/60 border-b border-slate-800">
                        <tr>
                            <th class="p-4">Order Ref</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Items</th>
                            <th class="p-4">Total (BDT)</th>
                            <th class="p-4">Payment</th>
                            <th class="p-4">Production Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($orders as $ord)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="p-4 font-mono font-bold text-cyan-400">
                                <a href="{{ route('orders.show', $ord->id) }}">{{ $ord->order_number }}</a>
                            </td>
                            <td class="p-4 text-slate-400">{{ $ord->created_at->format('M d, Y') }}</td>
                            <td class="p-4 text-white font-medium">
                                @foreach($ord->items as $it)
                                    <div>{{ $it->display_title }} ({{ $it->size }}) &times; {{ $it->quantity }}</div>
                                @endforeach
                            </td>
                            <td class="p-4 font-black text-white">৳{{ number_format($ord->total) }}</td>
                            <td class="p-4">
                                <span class="capitalize text-slate-300 font-semibold">{{ $ord->payment_method ?? 'COD' }}</span>
                                <span class="block text-[10px] {{ $ord->payment_status === 'paid' ? 'text-emerald-400' : 'text-amber-400' }}">({{ strtoupper($ord->payment_status) }})</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                    {{ $ord->formatted_status }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('orders.show', $ord->id) }}" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-[11px] transition">
                                    Track
                                </a>
                                <a href="{{ route('orders.invoice', $ord->id) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-medium text-[11px] transition">
                                    Invoice
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500 italic">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

