@extends('layouts.admin')

@section('title', 'Promotional Coupons — Admin CampusDrop')
@section('page-title', 'Discount Coupons')

@section('content')
<div class="space-y-6" x-data="{ showCreateModal: false }">

    <!-- Page Header with Top-Right CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Promotional Coupons</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Generate campaign discount codes for campus batch drops, events, and student clubs.</p>
        </div>
        <div class="shrink-0">
            <button type="button" @click="showCreateModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Create Coupon</span>
            </button>
        </div>
    </div>

    <!-- Coupons Table -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Coupon Code</th>
                        <th class="py-3.5 px-4">Type</th>
                        <th class="py-3.5 px-4">Discount</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Min Order</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Usage</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($coupons as $c)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-violet-700 dark:text-cyan-400 text-sm">{{ $c->code }}</span>
                                <button type="button"
                                        @click="navigator.clipboard.writeText('{{ $c->code }}'); if(window.showToast) { window.showToast('success', 'Copied {{ $c->code }}'); }"
                                        title="Copy Code"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 capitalize text-slate-700 dark:text-slate-300 font-medium">{{ $c->type }}</td>
                        <td class="py-3.5 px-4 font-display font-extrabold text-slate-900 dark:text-white text-sm whitespace-nowrap">
                            {{ $c->type === 'percentage' ? $c->value . '%' : '৳' . number_format($c->value) }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400 whitespace-nowrap">৳{{ number_format($c->min_order_amount) }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-violet-700 dark:text-violet-400">{{ $c->times_used }}</span>
                            <span class="text-slate-400">/ {{ $c->usage_limit }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($c->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    ACTIVE
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                                    INACTIVE
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right space-x-1.5 whitespace-nowrap">
                            <form action="{{ route('admin.coupons.toggle', $c->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition cursor-pointer {{ $c->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:hover:bg-amber-500/20 dark:text-amber-300 dark:border-amber-500/25' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:hover:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/25' }}">
                                    {{ $c->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete coupon {{ $c->code }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 dark:text-rose-400 dark:border-rose-500/25 text-xs font-bold transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 px-4 text-center">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl mb-3">🏷️</div>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">No discount coupons yet</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Click "+ Create Coupon" above to create a campaign promo code.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($coupons->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $coupons->links() }}
        </div>
        @endif
    </div>

    <!-- Create Coupon Modal -->
    <div x-show="showCreateModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="showCreateModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Generate Promotional Coupon</h3>
                <button type="button" @click="showCreateModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <form action="{{ route('admin.store-coupon') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Coupon Code *</label>
                    <input type="text" name="code" required placeholder="e.g. NUBFEST20"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white uppercase font-mono font-bold focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Discount Type</label>
                        <select name="type" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold focus:outline-none focus:border-violet-500">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (BDT)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Value *</label>
                        <input type="number" name="value" required value="15"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold focus:outline-none focus:border-violet-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Min Order (BDT)</label>
                        <input type="number" name="min_order_amount" value="500"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold focus:outline-none focus:border-violet-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">Usage Limit</label>
                        <input type="number" name="usage_limit" value="100"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold focus:outline-none focus:border-violet-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition cursor-pointer">
                        Activate Coupon
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
