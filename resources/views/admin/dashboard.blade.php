@extends('layouts.admin')

@section('title', 'Admin Command Center — CampusDrop')
@section('page-title', 'Platform Command Center')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <span class="text-xs font-bold text-violet-600 dark:text-violet-400 uppercase tracking-wider">Super Administrator</span>
            <h1 class="text-3xl font-black font-display text-slate-900 dark:text-white mt-1">Platform Command Center</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Real-time marketplace oversight, supplier certifications, order throughput & analytics.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders') }}" class="px-3.5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition flex items-center gap-1.5">
                <span>📦 Manage Orders</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition">
                + Post Demo Product
            </a>
            <a href="{{ route('admin.settings') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 transition">
                ⚙️ Shipping & Pricing
            </a>
        </div>
    </div>

        <!-- 8 Core Metrics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">Total Users</span>
                <div class="text-2xl font-black text-slate-900 dark:text-white">{{ $metrics['total_users'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">Gross Merchandise Value</span>
                <div class="text-2xl font-black text-cyan-600 dark:text-cyan-400">৳{{ number_format($metrics['total_revenue']) }}</div>
            </div>
            <a href="{{ route('admin.orders') }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-violet-500/50 transition space-y-1 block group">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Total Orders</span>
                    <span class="text-[10px] text-violet-500 font-bold group-hover:translate-x-0.5 transition">&rarr;</span>
                </div>
                <div class="text-2xl font-black text-violet-600 dark:text-purple-400">{{ $metrics['total_orders'] }}</div>
            </a>
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 hover:border-amber-500/50 transition space-y-1 block group">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Pending Actions</span>
                    <span class="text-[10px] text-amber-500 font-bold group-hover:translate-x-0.5 transition">&rarr;</span>
                </div>
                <div class="text-2xl font-black text-amber-500 dark:text-amber-400">{{ $metrics['pending_orders'] }}</div>
            </a>

            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">Active Group Drops</span>
                <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ $metrics['active_campaigns'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">Verified Factories</span>
                <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $metrics['verified_suppliers'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">AI Vector Generations</span>
                <div class="text-2xl font-black text-pink-600 dark:text-pink-400">{{ $metrics['ai_generations'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-1">
                <span class="text-xs text-slate-500 dark:text-slate-400">Community Designs</span>
                <div class="text-2xl font-black text-slate-900 dark:text-white">{{ $metrics['total_designs'] }}</div>
            </div>
        </div>

        <!-- Sales Analytics Chart with Chart.js -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white text-base">Monthly Revenue & Order Velocity</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Platform GMV across all university clubs and direct orders.</p>
                    </div>
                    <span class="text-xs font-mono text-cyan-600 dark:text-cyan-400 font-bold">LIVE ENGINE</span>
                </div>

                <div class="h-64 relative">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Categories Breakdown -->
            <div class="lg:col-span-4 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                <h3 class="font-bold text-slate-900 dark:text-white text-base">Product Categories</h3>
                <div class="space-y-3">
                    @foreach($categories as $cat)
                    <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $cat->name }}</span>
                        <span class="font-bold text-violet-600 dark:text-violet-400">{{ $cat->products_count }} Products</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Platform Orders -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-base">Recent Platform Orders</h3>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Real-time incoming student merchandise orders</span>
                </div>
                <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline flex items-center gap-1">
                    <span>View All Orders ({{ $metrics['total_orders'] }})</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-50 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <tr>
                            <th class="p-3.5">Custom Artwork</th>
                            <th class="p-3.5">Order Number</th>
                            <th class="p-3.5">Client</th>
                            <th class="p-3.5">Total</th>
                            <th class="p-3.5">Payment</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                        @foreach($recentOrders as $ord)
                        @php
                            $firstItem = $ord->items->first();
                            $previewUrl = $firstItem?->preview_image_url ?? $firstItem?->product?->featured_image_url;
                            $isCustom = $firstItem && ($firstItem->customization_data || $firstItem->preview_image_url !== ($firstItem->product->featured_image_url ?? $firstItem->product->featured_image));
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition">
                            <td class="p-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($previewUrl)
                                            <img src="{{ $previewUrl }}" class="w-full h-full object-contain p-0.5" onerror="this.src='{{ $firstItem?->product?->featured_image ?? '' }}'">
                                        @else
                                            <span class="text-xs">📦</span>
                                        @endif
                                    </div>
                                    <div class="truncate max-w-[140px]">
                                        <div class="font-bold text-slate-900 dark:text-white truncate">{{ $firstItem?->display_title ?? 'Merch Item' }}</div>
                                        @if($isCustom)
                                            <span class="text-[9px] text-cyan-600 dark:text-cyan-400 font-bold">🎨 Custom Art</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5 font-mono font-bold text-cyan-600 dark:text-cyan-400">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="hover:underline">
                                    {{ $ord->order_number }}
                                </a>
                            </td>
                            <td class="p-3.5 text-slate-800 dark:text-white font-medium">{{ $ord->user->name }}</td>
                            <td class="p-3.5 font-bold text-slate-900 dark:text-white">৳{{ number_format($ord->total) }}</td>
                            <td class="p-3.5">
                                <span class="capitalize text-slate-700 dark:text-slate-300 font-medium">{{ $ord->payment_method ?? 'COD' }}</span>
                                <span class="text-[10px] font-bold {{ $ord->payment_status === 'paid' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-500 dark:text-amber-400' }}">({{ $ord->payment_status }})</span>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                    {{ $ord->formatted_status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-[11px] shadow-sm transition">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('salesChart');
    if (ctx && window.Chart) {
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';
        const tickColor = isDark ? '#94A3B8' : '#64748B';

        const chart = new window.Chart(ctx, {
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
                        grid: { color: gridColor },
                        ticks: { color: tickColor }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: tickColor }
                    }
                }
            }
        });

        // Re-color chart on theme change
        window.addEventListener('theme-changed', (e) => {
            const darkNow = e.detail.isDark;
            chart.options.scales.y.grid.color = darkNow ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';
            chart.options.scales.y.ticks.color = darkNow ? '#94A3B8' : '#64748B';
            chart.options.scales.x.ticks.color = darkNow ? '#94A3B8' : '#64748B';
            chart.update();
        });
    }
});
</script>
@endpush
@endsection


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

