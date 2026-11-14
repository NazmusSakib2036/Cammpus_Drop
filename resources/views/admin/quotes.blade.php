@extends('layouts.admin')

@section('title', 'Bulk Quotes & B2B Leads — Admin CampusDrop')
@section('page-title', 'Bulk Quotes & Leads')

@section('content')
<div class="space-y-6" x-data="{
    quoteModal: false,
    viewModal: false,
    editModal: false,
    quoteAction: '',
    editAction: '',
    selectedQuote: {},
    quoteRef: '',
    orgName: '',
    form: { quoted_unit_price: '', status: 'quoted', admin_response: '' },
    editForm: {
        organization_name: '',
        university: '',
        contact_name: '',
        phone: '',
        email: '',
        product_type: 'tshirt',
        quantity: 50,
        fabric_preference: '',
        quoted_unit_price: '',
        status: 'pending',
        admin_response: '',
        notes: ''
    },
    openView(q) {
        this.selectedQuote = q;
        this.viewModal = true;
    },
    openEdit(q, updateUrl) {
        this.selectedQuote = q;
        this.editAction = updateUrl;
        this.editForm = {
            organization_name: q.organization_name,
            university: q.university,
            contact_name: q.contact_name,
            phone: q.phone,
            email: q.email ?? '',
            product_type: q.product_type,
            quantity: q.quantity,
            fabric_preference: q.fabric_preference ?? '',
            quoted_unit_price: q.quoted_unit_price ?? q.estimated_unit_price,
            status: q.status,
            admin_response: q.admin_response ?? '',
            notes: q.notes ?? ''
        };
        this.editModal = true;
    },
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
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search club, university, ref..."
                       class="px-3.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs placeholder:text-slate-400">
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5">Quote Ref</th>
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
                            <div class="flex items-center justify-end gap-1.5">
                                <!-- View Lead Details Button -->
                                <button type="button"
                                        @click='openView(@json($q))'
                                        title="View Full RFQ Details"
                                        class="px-2.5 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-700 border border-cyan-200 dark:bg-cyan-500/10 dark:hover:bg-cyan-500/20 dark:text-cyan-300 dark:border-cyan-500/30 font-bold text-xs transition cursor-pointer">
                                    View
                                </button>

                                <!-- Edit Lead Button -->
                                <button type="button"
                                        @click='openEdit(@json($q), "{{ route('admin.quotes.update', $q->id) }}")'
                                        title="Edit Quote Details"
                                        class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/10 dark:hover:bg-indigo-500/20 dark:text-indigo-300 dark:border-indigo-500/30 font-bold text-xs transition cursor-pointer">
                                    Edit
                                </button>

                                <!-- Send / Respond Quote Button -->
                                <button type="button"
                                        @click='openRespond(@json($q), "{{ route('admin.quotes.respond', $q->id) }}")'
                                        title="Send Official Rate Quote"
                                        class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs transition cursor-pointer">
                                    Send Quote
                                </button>

                                <!-- Delete Lead Button -->
                                <form action="{{ route('admin.quotes.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Permanently delete Bulk Quote {{ $q->quote_number }} for {{ addslashes($q->organization_name) }}? This cannot be undone.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Quote Lead"
                                            class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30 transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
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

    <!-- 1. VIEW FULL RFQ DETAILS MODAL -->
    <div x-show="viewModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-2xl w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-5 shadow-2xl overflow-y-auto max-h-[90vh]" @click.outside="viewModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-cyan-50 dark:bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-500/20 flex items-center justify-center text-lg">
                        📋
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-display font-extrabold text-slate-900 dark:text-white text-base">Quote Details: <span class="font-mono text-cyan-600 dark:text-cyan-400" x-text="selectedQuote.quote_number"></span></h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300" x-text="selectedQuote.status"></span>
                        </div>
                        <p class="text-[11px] text-slate-500" x-text="'Submitted on ' + (selectedQuote.created_at ? new Date(selectedQuote.created_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) : '')"></p>
                    </div>
                </div>
                <button type="button" @click="viewModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition">&times;</button>
            </div>

            <!-- Organization & Contact Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Organization / Club</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white" x-text="selectedQuote.organization_name"></span>
                    <div class="text-[11px] text-slate-500 mt-0.5" x-text="'🏛️ ' + selectedQuote.university"></div>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Lead Contact</span>
                    <span class="text-sm font-bold text-slate-900 dark:text-white" x-text="selectedQuote.contact_name"></span>
                    <div class="text-[11px] text-slate-500 mt-0.5 font-mono" x-text="'📞 ' + selectedQuote.phone + (selectedQuote.email ? ' • ✉️ ' + selectedQuote.email : '')"></div>
                </div>
            </div>

            <!-- Merch Specifications & Quantities -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Product Type</span>
                    <span class="font-bold text-slate-900 dark:text-white capitalize text-sm" x-text="selectedQuote.product_type"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Volume</span>
                    <span class="font-bold text-violet-600 dark:text-cyan-400 text-sm" x-text="selectedQuote.quantity + ' Pcs'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Fabric Choice</span>
                    <span class="font-bold text-slate-900 dark:text-white text-xs truncate block" x-text="selectedQuote.fabric_preference || 'Standard Studio'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800">
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Event Date</span>
                    <span class="font-bold text-slate-900 dark:text-white text-xs" x-text="selectedQuote.event_date ? new Date(selectedQuote.event_date).toLocaleDateString() : 'Flexible'"></span>
                </div>
            </div>

            <!-- Financials Summary -->
            <div class="p-4 rounded-xl bg-violet-50/60 dark:bg-violet-950/20 border border-violet-200 dark:border-violet-500/20 flex flex-wrap items-center justify-between gap-4 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-violet-700 dark:text-violet-300 uppercase block">Estimated Rate / Pc</span>
                    <span class="font-display font-extrabold text-slate-900 dark:text-white text-sm" x-text="'৳' + Number(selectedQuote.estimated_unit_price || 0).toLocaleString()"></span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-violet-700 dark:text-violet-300 uppercase block">Official Quoted Rate</span>
                    <span class="font-display font-extrabold text-violet-600 dark:text-cyan-400 text-sm" x-text="selectedQuote.quoted_unit_price ? '৳' + Number(selectedQuote.quoted_unit_price).toLocaleString() + ' / pc' : 'Pending Rate'"></span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-violet-700 dark:text-violet-300 uppercase block">Total Batch Estimate</span>
                    <span class="font-display font-black text-slate-900 dark:text-white text-base" x-text="'৳' + (Number(selectedQuote.quoted_unit_price || selectedQuote.estimated_unit_price || 0) * Number(selectedQuote.quantity || 1)).toLocaleString()"></span>
                </div>
            </div>

            <!-- Artwork & Client Notes -->
            <template x-if="selectedQuote.custom_artwork">
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-2">Attached Client Artwork / Logo</span>
                    <div class="flex items-center gap-3">
                        <img :src="selectedQuote.custom_artwork" alt="Artwork" class="w-16 h-16 rounded-xl object-contain bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 p-1">
                        <a :href="selectedQuote.custom_artwork" target="_blank" class="text-xs font-bold text-violet-600 dark:text-cyan-400 hover:underline">
                            Download / Open Full Artwork ↗
                        </a>
                    </div>
                </div>
            </template>

            <template x-if="selectedQuote.notes">
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-xs">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Client Special Instructions & Notes</span>
                    <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line" x-text="selectedQuote.notes"></p>
                </div>
            </template>

            <template x-if="selectedQuote.admin_response">
                <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-500/20 text-xs">
                    <span class="text-[10px] font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider block mb-1">Official Admin Quotation Terms</span>
                    <p class="text-emerald-900 dark:text-emerald-200 whitespace-pre-line" x-text="selectedQuote.admin_response"></p>
                </div>
            </template>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs">Close</button>
                <button type="button" @click="viewModal = false; openEdit(selectedQuote, '{{ url('admin-panel/quotes') }}/' + selectedQuote.id)" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs cursor-pointer">Edit This Lead</button>
            </div>
        </div>
    </div>

    <!-- 2. EDIT FULL RFQ LEAD MODAL -->
    <div x-show="editModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-xl w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl overflow-y-auto max-h-[90vh]" @click.outside="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/20 flex items-center justify-center text-sm font-bold">
                        ✏️
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Edit Lead <span x-text="selectedQuote.quote_number"></span></h3>
                        <p class="text-[11px] text-slate-500">Update lead specs, quoted rate, or status.</p>
                    </div>
                </div>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <form :action="editAction" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Organization / Club *</label>
                        <input type="text" name="organization_name" x-model="editForm.organization_name" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">University *</label>
                        <input type="text" name="university" x-model="editForm.university" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Contact Person *</label>
                        <input type="text" name="contact_name" x-model="editForm.contact_name" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Phone Number *</label>
                        <input type="text" name="phone" x-model="editForm.phone" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Email</label>
                        <input type="email" name="email" x-model="editForm.email"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Product Type *</label>
                        <select name="product_type" x-model="editForm.product_type" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white capitalize">
                            <option value="tshirt">T-Shirt</option>
                            <option value="hoodie">Hoodie</option>
                            <option value="jersey">Jersey</option>
                            <option value="cap">Cap</option>
                            <option value="tote">Tote Bag</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Quantity (Pcs) *</label>
                        <input type="number" name="quantity" x-model.number="editForm.quantity" min="1" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Fabric Preference</label>
                        <input type="text" name="fabric_preference" x-model="editForm.fabric_preference" placeholder="e.g. 220 GSM Cotton"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Quoted Unit Price (৳)</label>
                        <input type="number" step="0.01" name="quoted_unit_price" x-model="editForm.quoted_unit_price"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Status</label>
                        <select name="status" x-model="editForm.status" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="pending">Pending</option>
                            <option value="quoted">Quoted (Sent)</option>
                            <option value="approved">Approved</option>
                            <option value="converted">Converted to Order</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Official Quote Message / Terms</label>
                    <textarea name="admin_response" rows="2" x-model="editForm.admin_response"
                              class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Internal Notes</label>
                    <textarea name="notes" rows="2" x-model="editForm.notes"
                              class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. QUICK RESPOND TO QUOTE MODAL -->
    <div x-show="quoteModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-md w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="quoteModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Send Quote <span x-text="quoteRef"></span></h3>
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