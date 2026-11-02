@extends('layouts.app')

@section('title', 'Admin Command Center — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <span class="text-xs font-bold text-violet-400 uppercase tracking-wider">Super Administrator</span>
                <h1 class="text-3xl font-black font-display text-white mt-1">Platform Command Center</h1>
                <p class="text-xs text-slate-400 mt-1">Real-time marketplace oversight, supplier certifications, order throughput & analytics.</p>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                    Products
                </a>
                <a href="{{ route('admin.users') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                    Users
                </a>
                <a href="{{ route('admin.coupons') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                    Coupons
                </a>
            </div>
        </div>

        <!-- 8 Core Metrics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Total Users</span>
                <div class="text-2xl font-black text-white">{{ $metrics['total_users'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Gross Merchandise Value</span>
                <div class="text-2xl font-black text-cyan-400">৳{{ number_format($metrics['total_revenue']) }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Total Orders</span>
                <div class="text-2xl font-black text-purple-400">{{ $metrics['total_orders'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Pending Actions</span>
                <div class="text-2xl font-black text-amber-400">{{ $metrics['pending_orders'] }}</div>
            </div>

            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Active Group Drops</span>
                <div class="text-2xl font-black text-emerald-400">{{ $metrics['active_campaigns'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Verified Factories</span>
                <div class="text-2xl font-black text-indigo-400">{{ $metrics['verified_suppliers'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">AI Vector Generations</span>
                <div class="text-2xl font-black text-pink-400">{{ $metrics['ai_generations'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Community Designs</span>
                <div class="text-2xl font-black text-white">{{ $metrics['total_designs'] }}</div>
            </div>
        </div>

        <!-- Sales Analytics Chart with Chart.js -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-white text-base">Monthly Revenue & Order Velocity</h3>
                        <p class="text-xs text-slate-400">Platform GMV across all university clubs and direct orders.</p>
                    </div>
                    <span class="text-xs font-mono text-cyan-400">LIVE ENGINE</span>
                </div>

                <div class="h-64 relative">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Categories Breakdown -->
            <div class="lg:col-span-4 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
                <h3 class="font-bold text-white text-base">Product Categories</h3>
                <div class="space-y-3">
                    @foreach($categories as $cat)
                    <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-900 border border-slate-800">
                        <span class="font-semibold text-white">{{ $cat->name }}</span>
                        <span class="font-bold text-violet-400">{{ $cat->products_count }} Products</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Platform Orders -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base">Recent Platform Orders</h3>
                <span class="text-xs text-slate-400">Showing latest 8 orders</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-800">
                        <tr>
                            <th class="pb-3">Order Number</th>
                            <th class="pb-3">Client</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Payment</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($recentOrders as $ord)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="py-3.5 font-mono font-bold text-cyan-400">{{ $ord->order_number }}</td>
                            <td class="py-3.5 text-white font-medium">{{ $ord->user->name }}</td>
                            <td class="py-3.5 font-bold text-white">৳{{ number_format($ord->total) }}</td>
                            <td class="py-3.5">
                                <span class="capitalize text-slate-300">{{ $ord->payment_method ?? 'COD' }}</span>
                                <span class="text-[10px] {{ $ord->payment_status === 'paid' ? 'text-emerald-400' : 'text-amber-400' }}">({{ $ord->payment_status }})</span>
                            </td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                    {{ $ord->formatted_status }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right">
                                <a href="{{ route('orders.show', $ord->id) }}" class="px-3 py-1 rounded-lg bg-violet-600/30 hover:bg-violet-600 text-violet-300 hover:text-white font-bold text-[11px] transition">
                                    Inspect &rarr;
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('salesChart');
    if (ctx && window.Chart) {
        new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyLabels) !!},
                datasets: [{
                    label: 'Revenue (BDT)',
                    data: {!! json_encode($monthlyRevenue) !!},
                    borderColor: '#7C3AED',
                    backgroundColor: 'rgba(124, 58, 237, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94A3B8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94A3B8' }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection

