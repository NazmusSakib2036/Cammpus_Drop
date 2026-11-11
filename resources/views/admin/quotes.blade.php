@extends('layouts.admin')

@section('title', 'Bulk Quotes & B2B Leads — Admin CampusDrop')
@section('page-title', 'Bulk Quotes & Leads')

@section('content')
<div class="space-y-6" x-data="{
    quoteModal: false,
    quoteAction: '',
    quoteRef: '',
    orgName: '',
    form: { quoted_unit_price: '', status: 'quoted', admin_response: '' },
    openRespond(q, actionUrl) {
        this.quoteAction = actionUrl;
        this.quoteRef = q.quote_number;
        this.orgName = q.organization_name + ' (' + q.university + ')';
        this.form = {
            quoted_unit_price: q.quoted_unit_price ?? q.estimated_unit_price,
            status: q.status === 'pending' ? 'quoted' : q.status,
            admin_response: q.admin_response ?? ''
        };
        this.quoteModal = true;
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Bulk Merch Quotes & Club Leads</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Respond to high-volume university club, Rag Day, and department apparel RFQs.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('bulk-quote') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                Public Quote Form ↗
            </a>
        </div>
    </div>

    <!-- Quotes Table -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sm font-display font-bold text-slate-900 dark:text-white">Active Quote Requests</span>
                @if($pendingCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                        {{ $pendingCount }} Pending
                    </span>
                @endif
            </div>

            <form action="{{ route('admin.quotes') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold">
                    <option value="all">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="quoted" {{ request('status') === 'quoted' ? 'selected' : '' }}>Quoted</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="converted" {{ request('status') === 'converted' ? 'selected' : '' }}>Converted</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search club, university, ref..."
                       class="px-3.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400">
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5 whitespace-nowrap">Quote Ref</th>
                        <th class="py-3.5 px-4">Organization & Contact</th>
                        <th class="py-3.5 px-4">Order Specs</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Est / Quoted Total</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($quotes as $q)
                    @php
                        $unit = $q->quoted_unit_price ?? $q->estimated_unit_price;
                        $estTotal = $unit * $q->quantity;
                    @endphp
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="font-mono font-bold text-violet-700 dark:text-cyan-400">{{ $q->quote_number }}</span>
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $q->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $q->organization_name }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $q->university }} &bull; {{ $q->contact_name }} ({{ $q->phone }})</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-800 dark:text-slate-200 capitalize">{{ $q->product_type }} &bull; <strong class="text-violet-700 dark:text-violet-400">{{ $q->quantity }} pcs</strong></div>
                            <div class="text-[11px] text-slate-500">{{ $q->fabric_preference }} @if($q->event_date) &bull; Target: {{ $q->event_date->format('M d') }} @endif</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-display font-extrabold text-slate-900 dark:text-white text-sm">৳{{ number_format($estTotal) }}</div>
                            <div class="text-[11px] text-slate-500">৳{{ number_format($unit) }}/pc {{ $q->quoted_unit_price ? '(Official)' : '(Est.)' }}</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $q->status_badge }}">
                                {{ $q->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button type="button"
                                    @click='openRespond(@json($q), "{{ route('admin.quotes.respond', $q->id) }}")'
                                    class="px-3.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs transition cursor-pointer">
                                Send Quote
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center text-slate-500 dark:text-slate-400">
                            No bulk quote requests submitted yet. Share <strong>/bulk-quote</strong> with campus clubs to capture B2B leads!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotes->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">{{ $quotes->links() }}</div>
        @endif
    </div>

    <!-- Respond to Quote Modal -->
    <div x-show="quoteModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="quoteModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Quote <span x-text="quoteRef"></span></h3>
                    <p class="text-[11px] text-slate-500" x-text="orgName"></p>
                </div>
                <button type="button" @click="quoteModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <form :action="quoteAction" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Quoted Unit Price (৳) *</label>
                        <input type="number" step="0.01" name="quoted_unit_price" x-model="form.quoted_unit_price" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Quote Status</label>
                        <select name="status" x-model="form.status" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="pending">Pending</option>
                            <option value="quoted">Quoted (Sent)</option>
                            <option value="approved">Approved</option>
                            <option value="converted">Converted to Order</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1.5">Official Quote Message / Terms</label>
                    <textarea name="admin_response" rows="3" x-model="form.admin_response" placeholder="Include fabric GSM confirmation, turnaround timeline, advance deposit instructions..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="quoteModal = false" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">Save & Send Quote</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
