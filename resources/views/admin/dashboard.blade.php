@extends('layouts.admin')

@section('title', 'Admin Command Center — CampusDrop')
@section('page-title', 'Command Center')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">
                <span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span>
                <span>Platform Operations</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white mt-0.5">Command Center</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Real-time marketplace metrics, order throughput, factory verifications, and revenue velocity.</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition">
                <span>Manage Orders</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                <span>+ New Product</span>
            </a>
        </div>
    </div>

    <!-- KPI Bento Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Users</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">👥</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-slate-900 dark:text-white mt-2">{{ number_format($metrics['total_users']) }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Registered accounts</div>
        </div>

        <a href="{{ route('admin.finance') }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-emerald-400 dark:hover:border-emerald-500/50 shadow-xs transition-all block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Net Platform Profit</span>
                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 group-hover:translate-x-0.5 transition">&rarr;</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">৳{{ number_format($metrics['net_profit'] ?? 0) }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Paid GMV: ৳{{ number_format($metrics['total_revenue']) }}</div>
        </a>

        <a href="{{ route('admin.orders') }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-violet-400 dark:hover:border-violet-500/50 shadow-xs transition-all block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Orders</span>
                <span class="text-xs font-bold text-violet-600 dark:text-violet-400 group-hover:translate-x-0.5 transition">&rarr;</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-violet-600 dark:text-violet-400 mt-2">{{ $metrics['total_orders'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">View fulfillment table</div>
        </a>

        <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="group bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 hover:border-amber-400 dark:hover:border-amber-500/50 shadow-xs transition-all block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pending Actions</span>
                <span class="text-xs font-bold text-amber-600 dark:text-amber-400 group-hover:translate-x-0.5 transition">&rarr;</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-amber-600 dark:text-amber-400 mt-2">{{ $metrics['pending_orders'] }}</div>
            <div class="text-[11px] text-amber-600/80 dark:text-amber-400/70 font-medium mt-0.5">Orders awaiting review</div>
        </a>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Active Group Drops</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-sm">⚡</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $metrics['active_campaigns'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Live campus batches</div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Verified Factories</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-sm">🏭</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-indigo-600 dark:text-indigo-400 mt-2">{{ $metrics['verified_suppliers'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Certified partner hubs</div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">AI Artwork Renders</span>
                <span class="w-8 h-8 rounded-lg bg-pink-50 dark:bg-pink-500/15 text-pink-600 dark:text-pink-400 flex items-center justify-center text-sm">✨</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-pink-600 dark:text-pink-400 mt-2">{{ $metrics['ai_generations'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Studio vector generations</div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Community Designs</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">🎨</span>
            </div>
            <div class="text-2xl font-display font-extrabold text-slate-900 dark:text-white mt-2">{{ $metrics['total_designs'] }}</div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Saved student presets</div>
        </div>
    </div>

    <!-- Pending Factory Verifications Banner (If any) -->
    @if(isset($pendingSuppliers) && $pendingSuppliers->isNotEmpty())
    <div class="bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/25 rounded-2xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                <h3 class="font-display font-bold text-amber-900 dark:text-amber-300 text-sm">Supplier Verification Queue ({{ $pendingSuppliers->count() }})</h3>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($pendingSuppliers as $ps)
            <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-amber-200/80 dark:border-amber-500/20 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="font-bold text-slate-900 dark:text-white text-xs truncate">{{ $ps->company_name }}</div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $ps->city ?? 'Dhaka' }} &bull; Rep: {{ $ps->user->name ?? 'N/A' }}</div>
                </div>
                <form action="{{ route('admin.verify-supplier', $ps->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold transition cursor-pointer shrink-0">
                        Verify Partner
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Analytics Chart & Categories Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Monthly Revenue & Order Velocity</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Platform GMV across all university clubs and direct checkouts.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-cyan-50 text-cyan-700 border border-cyan-200 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/30">
                    LIVE ANALYTICS
                </span>
            </div>

            <div class="h-64 relative">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white dark:bg-[#111827] p-6 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs flex flex-col">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Catalog Categories</h3>
                <a href="{{ route('admin.categories') }}" class="text-xs font-semibold text-violet-600 dark:text-violet-400 hover:underline">Manage &rarr;</a>
            </div>
            <div class="space-y-2.5 mt-4 flex-1 overflow-y-auto max-h-60 admin-scrollbar pr-1">
                @foreach($categories as $cat)
                <div class="flex items-center justify-between text-xs p-3 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-slate-800">
                    <span class="font-semibold text-slate-800 dark:text-slate-200 truncate pr-2">{{ $cat->name }}</span>
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30 shrink-0">
                        {{ $cat->products_count }} items
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Platform Orders -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-4">
            <div>
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Recent Platform Orders</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Latest incoming student & campus club merchandise orders</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline shrink-0">
                View All ({{ $metrics['total_orders'] }}) &rarr;
            </a>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4 whitespace-nowrap">Order Ref</th>
                        <th class="py-3 px-4">Item & Artwork</th>
                        <th class="py-3 px-4">Client</th>
                        <th class="py-3 px-4 whitespace-nowrap">Total & Payment</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @foreach($recentOrders as $ord)
                    @php
                        $firstItem = $ord->items->first();
                        $previewUrl = $firstItem?->preview_image_url ?? $firstItem?->product?->featured_image_url;
                        $isCustom = $firstItem && ($firstItem->customization_data || ($firstItem->preview_image_url && $firstItem->preview_image_url !== ($firstItem->product->featured_image ?? null)));
                        $sAddr = is_array($ord->shipping_address) ? $ord->shipping_address : (json_decode($ord->shipping_address, true) ?: []);
                        $clientName = $sAddr['full_name'] ?? $ord->user->name ?? 'Student';
                    @endphp
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3 px-4 whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $ord->id) }}" class="font-mono font-bold text-violet-700 dark:text-cyan-400 hover:underline">
                                {{ $ord->order_number }}
                            </a>
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $ord->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($previewUrl)
                                        <img src="{{ $previewUrl }}" class="w-full h-full object-contain p-0.5" onerror="this.src='{{ $firstItem?->product?->featured_image ?? '' }}'">
                                    @else
                                        <span class="text-xs">📦</span>
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-[180px]">
                                    <div class="font-semibold text-slate-900 dark:text-white truncate">{{ $firstItem?->display_title ?? 'Merch Item' }}</div>
                                    @if($isCustom)
                                        <span class="text-[10px] text-cyan-600 dark:text-cyan-400 font-bold">🎨 Custom Art</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-200">{{ $clientName }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 dark:text-white">৳{{ number_format($ord->total) }}</div>
                            <div class="text-[10px] uppercase font-semibold {{ $ord->payment_status === 'paid' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ $ord->payment_method ?? 'COD' }} &bull; {{ $ord->payment_status }}
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                {{ $ord->formatted_status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-[11px] shadow-xs transition">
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
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(15, 23, 42, 0.06)';
        const tickColor = isDark ? '#94A3B8' : '#64748B';

        const chart = new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyLabels) !!},
                datasets: [{
                    label: 'Revenue (BDT)',
                    data: {!! json_encode($monthlyRevenue) !!},
                    borderColor: '#7C3AED',
                    backgroundColor: isDark ? 'rgba(124, 58, 237, 0.16)' : 'rgba(124, 58, 237, 0.10)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#7C3AED',
                    pointBorderColor: isDark ? '#111827' : '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#0F172A' : '#1E293B',
                        titleColor: '#F8FAFC',
                        bodyColor: '#E2E8F0',
                        padding: 10,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    y: {
                        grid: { color: gridColor },
                        border: { display: false },
                        ticks: { color: tickColor, font: { size: 11 } }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: tickColor, font: { size: 11 } }
                    }
                }
            }
        });

        window.addEventListener('theme-changed', (e) => {
            const darkNow = e.detail.isDark;
            chart.options.scales.y.grid.color = darkNow ? 'rgba(255, 255, 255, 0.06)' : 'rgba(15, 23, 42, 0.06)';
            chart.options.scales.y.ticks.color = darkNow ? '#94A3B8' : '#64748B';
            chart.options.scales.x.ticks.color = darkNow ? '#94A3B8' : '#64748B';
            chart.data.datasets[0].backgroundColor = darkNow ? 'rgba(124, 58, 237, 0.16)' : 'rgba(124, 58, 237, 0.10)';
            chart.data.datasets[0].pointBorderColor = darkNow ? '#111827' : '#FFFFFF';
            chart.update();
        });
    }
});
</script>
@endpush
@endsection
