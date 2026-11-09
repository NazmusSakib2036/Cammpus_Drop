@extends('layouts.admin')

@section('title', 'Manage Promotional Coupons — Admin CampusDrop')
@section('page-title', 'Discount Coupons')

@section('content')
<div class="space-y-6" x-data="{ showCreateModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <h1 class="text-2xl font-black font-display text-white">Promotional Coupons & Campus Discounts</h1>
            <p class="text-xs text-slate-400">Create promotional discount codes for campus batch orders, festival drops, and clubs.</p>
        </div>
        <button type="button" @click="showCreateModal = true" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-lg shadow-violet-600/30 transition">
            + Create Coupon
        </button>
    </div>

        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
            {{ session('success') }}
        </div>
        @endif

        <div class="glass-panel rounded-3xl border border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 bg-slate-900/60 border-b border-slate-800">
                        <tr>
                            <th class="p-4">Coupon Code</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Discount Value</th>
                            <th class="p-4">Min Order</th>
                            <th class="p-4">Usage Limit</th>
                            <th class="p-4">Times Redeemed</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($coupons as $c)
                        <tr class="hover:bg-slate-900/50 transition">
                            <td class="p-4 font-mono font-bold text-cyan-400 text-sm">
                                <div class="flex items-center gap-2">
                                    <span>{{ $c->code }}</span>
                                    <button type="button" @click="navigator.clipboard.writeText('{{ $c->code }}'); if(window.showToast) { window.showToast('success', 'Copied coupon code {{ $c->code }}'); } else { alert('Copied {{ $c->code }}'); }" title="Copy coupon code for sharing" class="p-1 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    </button>
                                </div>
                            </td>
                            <td class="p-4 capitalize text-slate-300">{{ $c->type }}</td>
                            <td class="p-4 font-black text-white">
                                {{ $c->type === 'percentage' ? $c->value . '%' : 'BDT ' . number_format($c->value) }}
                            </td>
                            <td class="p-4 text-slate-400">BDT {{ number_format($c->min_order_amount) }}</td>
                            <td class="p-4 text-slate-400">{{ $c->usage_limit }}</td>
                            <td class="p-4 font-bold text-violet-400">{{ $c->times_used }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $c->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30' }}">
                                    {{ $c->is_active ? 'ACTIVE' : 'DEACTIVATED' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <form action="{{ route('admin.coupons.toggle', $c->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg {{ $c->is_active ? 'bg-amber-950/60 text-amber-300 hover:bg-amber-900' : 'bg-emerald-950/60 text-emerald-300 hover:bg-emerald-900' }} text-xs font-semibold transition">
                                        {{ $c->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete coupon {{ $c->code }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 text-xs font-bold transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $coupons->links() }}
        </div>

        <!-- Create Coupon Modal -->
        <div x-show="showCreateModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="glass-panel max-w-md w-full p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-4 shadow-2xl relative" @click.outside="showCreateModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h3 class="font-bold text-white text-base">Generate Promotional Coupon</h3>
                    <button type="button" @click="showCreateModal = false" class="text-slate-500 hover:text-white">&times;</button>
                </div>

                <form action="{{ route('admin.store-coupon') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Coupon Code (Uppercase)</label>
                        <input type="text" name="code" required placeholder="e.g. NUBFEST20" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white uppercase font-mono font-bold focus:border-violet-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Discount Type</label>
                            <select name="type" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (BDT)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Discount Value</label>
                            <input type="number" name="value" required value="15" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-bold">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Min Order Amount (BDT)</label>
                            <input type="number" name="min_order_amount" value="500" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-bold">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Usage Limit</label>
                            <input type="number" name="usage_limit" value="100" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-bold">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs mt-3 shadow-lg shadow-violet-600/30 transition">
                        Save & Activate Coupon
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection
