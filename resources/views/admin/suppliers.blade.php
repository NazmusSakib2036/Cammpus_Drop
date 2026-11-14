@extends('layouts.admin')

@section('title', 'Suppliers & Payouts — Admin CampusDrop')
@section('page-title', 'Suppliers & Payouts')

@section('content')
<div class="space-y-6" x-data="{
    payoutModal: false,
    profileModal: false,
    payoutAction: '',
    supplierName: '',
    dueAmount: 0,
    selectedSupplier: {},
    selectedEarned: 0,
    selectedPaid: 0,
    selectedDue: 0,
    openPayout(id, name, due, actionUrl) {
        this.payoutAction = actionUrl;
        this.supplierName = name;
        this.dueAmount = due > 0 ? due : 1000;
        this.payoutModal = true;
    },
    openProfile(sup, earned, paid, due) {
        this.selectedSupplier = sup;
        this.selectedEarned = earned;
        this.selectedPaid = paid;
        this.selectedDue = due;
        this.profileModal = true;
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Partner Factories & Payouts</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Verify partner textile mills, audit capacity, and settle net production payables.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('suppliers.apply') }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                <span>Partner Application Page ↗</span>
            </a>
        </div>
    </div>

    <!-- Suppliers Master Table -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Manufacturing Partners</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 font-mono">
                    {{ $suppliers->total() }}
                </span>
            </div>

            <form action="{{ route('admin.suppliers') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search factory name or city..."
                       class="px-3.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400 focus:outline-none focus:border-violet-500">
                @if(request('search'))
                    <a href="{{ route('admin.suppliers') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Factory / Company</th>
                        <th class="py-3.5 px-4">Capacity & MOQ</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Orders Fulfilled</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Payable Balance</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Verification</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($suppliers as $sup)
                    @php
                        $earnedTotal = (float) $sup->orders->where('status', '!=', 'cancelled')->sum('supplier_payout');
                        $paidTotal = (float) $sup->payouts->where('status', 'completed')->sum('amount');
                        $dueBalance = max(0, round($earnedTotal - $paidTotal, 2));
                    @endphp
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $sup->company_name }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                📍 {{ $sup->city }} &bull; {{ $sup->phone ?? $sup->user->phone ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-800 dark:text-slate-200">MOQ: {{ $sup->min_order_qty }} pcs</div>
                            <div class="text-[11px] text-slate-500">{{ number_format($sup->capacity_per_week) }} pcs/wk &bull; {{ $sup->avg_lead_days }}d lead</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 dark:text-white">{{ $sup->orders->count() }}</span>
                            <span class="text-slate-400">batches</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-display font-extrabold text-violet-700 dark:text-cyan-400 text-sm">৳{{ number_format($dueBalance, 2) }}</div>
                            <div class="text-[10px] text-slate-500">Settled: ৳{{ number_format($paidTotal) }}</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($sup->is_verified)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    ✓ VERIFIED PARTNER
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                                    PENDING AUDIT
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                            <!-- View Profile / Details Button -->
                            <button type="button"
                                    @click='openProfile(@json($sup), {{ $earnedTotal }}, {{ $paidTotal }}, {{ $dueBalance }})'
                                    title="View Factory Profile & Capacity Specs"
                                    class="px-2.5 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-700 border border-cyan-200 dark:bg-cyan-500/10 dark:hover:bg-cyan-500/20 dark:text-cyan-300 dark:border-cyan-500/30 text-xs font-bold transition cursor-pointer">
                                Profile
                            </button>

                            <form action="{{ route('admin.suppliers.toggle-verify', $sup->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border text-xs font-bold transition cursor-pointer {{ $sup->is_verified ? 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:border-slate-700' : 'bg-emerald-600 hover:bg-emerald-500 text-white border-emerald-600' }}">
                                    {{ $sup->is_verified ? 'Suspend' : 'Approve & Verify' }}
                                </button>
                            </form>
                            <button type="button"
                                    @click='openPayout({{ $sup->id }}, @json($sup->company_name), {{ $dueBalance }}, "{{ route('admin.suppliers.payout', $sup->id) }}")'
                                    class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition cursor-pointer">
                                Settle Payout
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center text-slate-500 dark:text-slate-400">
                            No factory suppliers registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $suppliers->links() }}
        </div>
        @endif
    </div>

    <!-- 1. SUPPLIER PROFILE & FACILITY INFORMATION MODAL -->
    <div x-show="profileModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-2xl w-full p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-5 shadow-2xl overflow-y-auto max-h-[90vh]" @click.outside="profileModal = false">
            <div class="flex items-start justify-between pb-4 border-b border-slate-200 dark:border-slate-800 gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white flex items-center justify-center font-display font-extrabold text-xl shadow-md">
                        🏭
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-display font-extrabold text-slate-900 dark:text-white text-lg" x-text="selectedSupplier.company_name"></h3>
                            <template x-if="selectedSupplier.is_verified">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                                    ✓ VERIFIED PARTNER
                                </span>
                            </template>
                            <template x-if="!selectedSupplier.is_verified">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                                    PENDING VERIFICATION
                                </span>
                            </template>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-2">
                            <span x-text="'📍 ' + (selectedSupplier.city || 'Dhaka, Bangladesh')"></span>
                            <span>&bull;</span>
                            <span class="text-amber-500 font-bold" x-text="'★ ' + (selectedSupplier.rating ? Number(selectedSupplier.rating).toFixed(1) : '5.0') + ' Rating'"></span>
                        </p>
                    </div>
                </div>
                <button type="button" @click="profileModal = false" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <!-- Key Production Capabilities Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Minimum Order (MOQ)</span>
                    <span class="font-display font-extrabold text-slate-900 dark:text-white text-base mt-0.5 block" x-text="(selectedSupplier.min_order_qty || 15) + ' pcs'"></span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Weekly Output</span>
                    <span class="font-display font-extrabold text-violet-600 dark:text-cyan-400 text-base mt-0.5 block" x-text="Number(selectedSupplier.capacity_per_week || 2500).toLocaleString() + ' pcs/wk'"></span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Avg Turnaround Lead</span>
                    <span class="font-display font-extrabold text-slate-900 dark:text-white text-base mt-0.5 block" x-text="(selectedSupplier.avg_lead_days || 5) + ' Days'"></span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Batches Done</span>
                    <span class="font-display font-extrabold text-emerald-600 dark:text-emerald-400 text-base mt-0.5 block" x-text="(selectedSupplier.orders ? selectedSupplier.orders.length : 0) + ' Batches'"></span>
                </div>
            </div>

            <!-- Financials Balance Ledger Card -->
            <div class="p-4 rounded-xl bg-slate-100/70 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Lifetime Production Earnings</span>
                    <span class="font-display font-bold text-slate-900 dark:text-white text-sm" x-text="'৳' + Number(selectedEarned || 0).toLocaleString()"></span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Settled Payouts</span>
                    <span class="font-display font-bold text-emerald-600 dark:text-emerald-400 text-sm" x-text="'৳' + Number(selectedPaid || 0).toLocaleString()"></span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Current Outstanding Balance</span>
                    <span class="font-display font-extrabold text-violet-700 dark:text-cyan-400 text-base" x-text="'৳' + Number(selectedDue || 0).toLocaleString()"></span>
                </div>
            </div>

            <!-- Contact & Facility Address Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 space-y-1.5">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Contact & Authorization</span>
                    <div>
                        <span class="text-slate-500">Contact Person:</span>
                        <strong class="text-slate-900 dark:text-white ml-1" x-text="selectedSupplier.user ? selectedSupplier.user.name : 'Authorized Factory Manager'"></strong>
                    </div>
                    <div>
                        <span class="text-slate-500">Direct Phone:</span>
                        <strong class="text-slate-900 dark:text-white ml-1 font-mono" x-text="selectedSupplier.phone || (selectedSupplier.user ? selectedSupplier.user.phone : 'N/A')"></strong>
                    </div>
                    <div>
                        <span class="text-slate-500">Email:</span>
                        <strong class="text-slate-900 dark:text-white ml-1 font-mono" x-text="selectedSupplier.email || (selectedSupplier.user ? selectedSupplier.user.email : 'N/A')"></strong>
                    </div>
                    <div x-show="selectedSupplier.registration_no">
                        <span class="text-slate-500">Trade License / Reg No:</span>
                        <strong class="text-slate-900 dark:text-white ml-1 font-mono" x-text="selectedSupplier.registration_no"></strong>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 space-y-1.5">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Facility Address</span>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed" x-text="selectedSupplier.address || (selectedSupplier.city + ', Bangladesh')"></p>
                    <template x-if="selectedSupplier.certifications && selectedSupplier.certifications.length">
                        <div class="pt-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1">Certifications:</span>
                            <div class="flex flex-wrap gap-1">
                                <template x-for="cert in selectedSupplier.certifications" :key="cert">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-violet-50 text-violet-700 dark:bg-violet-500/10 dark:text-cyan-300 border border-violet-200 dark:border-violet-500/20" x-text="cert"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Factory Bio -->
            <template x-if="selectedSupplier.bio">
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 text-xs">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Factory Background & Machinery Overview</span>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line" x-text="selectedSupplier.bio"></p>
                </div>
            </template>

            <!-- Portfolios Gallery (if any) -->
            <template x-if="selectedSupplier.portfolios && selectedSupplier.portfolios.length">
                <div class="space-y-2 text-xs">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Production Portfolio & Samples</span>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <template x-for="item in selectedSupplier.portfolios" :key="item.id">
                            <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900">
                                <img :src="item.image_url" :alt="item.title" class="w-full h-24 object-cover">
                                <div class="p-2">
                                    <div class="font-bold text-slate-900 dark:text-white truncate" x-text="item.title"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                <button type="button" @click="profileModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs">Close</button>
                <button type="button" @click="profileModal = false; openPayout(selectedSupplier.id, selectedSupplier.company_name, selectedDue, '{{ url('admin-panel/suppliers') }}/' + selectedSupplier.id + '/payout')" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs cursor-pointer">
                    Settle Payout
                </button>
            </div>
        </div>
    </div>

    <!-- 2. RECORD PAYOUT MODAL -->
    <div x-show="payoutModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="payoutModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Record Supplier Payout</h3>
                    <p class="text-[11px] text-slate-500" x-text="supplierName"></p>
                </div>
                <button type="button" @click="payoutModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white">&times;</button>
            </div>

            <form :action="payoutAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Payout Amount (BDT) *</label>
                        <input type="number" step="0.01" name="amount" x-model="dueAmount" required min="1"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Method *</label>
                        <select name="payment_method" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="bank_transfer">Bank Transfer / BEFTN</option>
                            <option value="bkash">bKash Merchant</option>
                            <option value="nagad">Nagad Business</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Account / Wallet Number</label>
                    <input type="text" name="account_details" placeholder="e.g. City Bank A/C ****1234 or bKash 017..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Settlement Note</label>
                    <textarea name="notes" rows="2" placeholder="Batch payout reference..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="payoutModal = false" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold cursor-pointer">Confirm Payout</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection