@extends('layouts.app')

@section('title', 'My Campus Overview — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Profile Banner -->
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="relative shrink-0">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl border-2 border-amber-500/70 shadow-xl object-cover">
                    <span class="absolute -bottom-1.5 -right-1.5 w-6 h-6 rounded-full bg-black overflow-hidden ring-2 ring-amber-500 shadow">
                        <img src="{{ asset('images/logo-icon.jpg') }}" alt="CD" class="w-full h-full object-cover scale-[1.06]">
                    </span>
                </div>
                <div>
                    <h1 class="text-2xl font-black font-display text-white">{{ $user->name }}</h1>
                    <div class="text-xs text-slate-400 mt-0.5">
                        {{ $user->university?->name ?? 'Campus Innovator' }} &bull; <span class="capitalize text-violet-400 font-semibold">{{ str_replace('_', ' ', $user->role) }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('pricing') }}" class="px-4 py-2.5 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 font-bold text-amber-300 text-xs transition">
                    ⚡ Top Up AI Credits
                </a>
                <a href="{{ route('support.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 font-bold text-slate-200 text-xs transition">
                    🎧 Helpdesk ({{ $metrics['open_tickets'] ?? 0 }})
                </a>
                <a href="{{ route('customizer.studio') }}" class="px-5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
                    + New 3D Customizer
                </a>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Total Orders</span>
                <div class="text-2xl font-black text-white">{{ $metrics['total_orders'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">AI Studio Credits ({{ strtoupper($metrics['ai_tier'] ?? 'standard') }})</span>
                <div class="text-2xl font-black text-violet-400">{{ $metrics['ai_credits'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Creator Royalties</span>
                <div class="text-2xl font-black text-emerald-400">৳{{ number_format($metrics['creator_earnings'] ?? 0) }}</div>
                <div class="text-[10px] text-slate-500">{{ $metrics['published_designs'] ?? 0 }} published designs</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Saved 3D Designs</span>
                <div class="text-2xl font-black text-cyan-400">{{ $metrics['saved_customizations'] }}</div>
            </div>
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-1">
                <span class="text-xs text-slate-400">Joined Group Drops</span>
                <div class="text-2xl font-black text-amber-400">{{ $metrics['active_campaigns'] }}</div>
            </div>
        </div>

        <!-- Recent Orders & Saved Customizations -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left: Orders -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Recent Orders</h3>
                    <a href="{{ route('dashboard.orders') }}" class="text-xs font-semibold text-violet-400 hover:text-violet-300">
                        View All &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($orders as $ord)
                    <div class="glass-panel p-4 rounded-2xl border border-slate-800 flex items-center justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <div class="font-mono font-bold text-cyan-400">{{ $ord->order_number }}</div>
                            <div class="text-slate-300 font-medium">
                                {{ $ord->items->first()?->product->name ?? 'Merchandise' }}
                                @if($ord->items->count() > 1) <span class="text-slate-500">+{{ $ord->items->count() - 1 }} more</span> @endif
                            </div>
                            <div class="text-slate-500 text-[11px]">{{ $ord->created_at->format('M d, Y') }}</div>
                        </div>

                        <div class="text-right space-y-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_color }}">
                                {{ $ord->formatted_status }}
                            </span>
                            <div class="font-black text-white">BDT {{ number_format($ord->total) }}</div>
                            <a href="{{ route('orders.show', $ord->id) }}" class="text-[11px] font-bold text-violet-400 hover:underline block">
                                Track Order &rarr;
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="glass-panel p-8 rounded-2xl text-center text-xs text-slate-500">
                        No orders placed yet. <a href="{{ route('products.index') }}" class="text-violet-400 underline ml-1">Explore Products</a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Right: Saved Customizations -->
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Saved Designs & Customizations</h3>
                    <a href="{{ route('dashboard.customizations') }}" class="text-xs font-semibold text-violet-400 hover:text-violet-300">
                        View All &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @forelse($customizations as $cust)
                    <div class="glass-card rounded-2xl p-3 border border-slate-800 space-y-2 flex flex-col justify-between group">
                        <div>
                            <div class="aspect-square rounded-xl bg-slate-900 overflow-hidden relative">
                                <img src="{{ $cust->preview_front_url ?? ($cust->preview_front ? (request()->getBaseUrl() . '/' . ltrim($cust->preview_front, '/')) : ($cust->product?->featured_image_url ?? $cust->product?->featured_image)) }}" class="w-full h-full object-contain p-1" onerror="this.onerror=null; this.src='{{ $cust->product?->featured_image_url ?? $cust->product?->featured_image }}';">
                                <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded text-[9px] font-black {{ $cust->is2D() ? 'bg-violet-600 text-white' : 'bg-cyan-600 text-white' }}">
                                    {{ $cust->is2D() ? '2D' : '3D' }}
                                </span>
                            </div>
                            <h4 class="font-bold text-white text-xs truncate mt-2">{{ $cust->title }}</h4>
                        </div>
                        <div class="grid grid-cols-2 gap-1.5 pt-1">
                            <a href="{{ $cust->getEditUrl() }}" class="py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-center font-bold text-[10px] block transition">
                                Edit
                            </a>
                            <a href="{{ route('checkout') }}?customization_id={{ $cust->id }}" class="py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-center font-bold text-[10px] block transition">
                                Order
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 glass-panel p-8 rounded-2xl text-center text-xs text-slate-500">
                        No saved designs yet.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

