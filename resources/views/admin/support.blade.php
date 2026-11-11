@extends('layouts.admin')

@section('title', 'Support Tickets & Refunds — Admin CampusDrop')
@section('page-title', 'Support & Refunds')

@section('content')
<div class="space-y-6" x-data="{
    tab: '{{ request('tab', 'tickets') }}',
    replyModal: false,
    replyAction: '',
    activeTicket: null,
    ticketStatus: 'in_progress',
    openReply(t, actionUrl) {
        this.activeTicket = t;
        this.replyAction = actionUrl;
        this.ticketStatus = t.status === 'open' ? 'in_progress' : t.status;
        this.replyModal = true;
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Support Desk & Refunds</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Resolve customer inquiries, artwork revision requests, and order refund disputes.</p>
        </div>

        <!-- Tabs -->
        <div class="inline-flex p-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs shrink-0">
            <button type="button" @click="tab = 'tickets'"
                    :class="tab === 'tickets' ? 'bg-violet-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer flex items-center gap-1.5">
                <span>Support Tickets</span>
                @if($openTicketsCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-400 text-slate-950 font-extrabold">{{ $openTicketsCount }}</span>
                @endif
            </button>
            <button type="button" @click="tab = 'refunds'"
                    :class="tab === 'refunds' ? 'bg-violet-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer flex items-center gap-1.5">
                <span>Refund Claims</span>
                @if($pendingRefundsCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-500 text-white font-extrabold">{{ $pendingRefundsCount }}</span>
                @endif
            </button>
        </div>
    </div>

    <!-- Tab 1: Support Tickets Table -->
    <div x-show="tab === 'tickets'" class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5 whitespace-nowrap">Ticket #</th>
                        <th class="py-3.5 px-4">Subject & Category</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Priority</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($tickets as $t)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35">
                        <td class="py-3.5 px-5 font-mono font-bold text-violet-700 dark:text-cyan-400 whitespace-nowrap">
                            {{ $t->ticket_number }}
                            <div class="text-[10px] font-sans font-normal text-slate-400">{{ $t->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $t->subject }}</div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $t->category }} &bull; {{ count($t->messages ?? []) }} message(s)</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800 dark:text-slate-200">
                            {{ $t->user->name ?? 'Customer' }}
                            <div class="text-[11px] font-normal text-slate-500">{{ $t->user->email ?? '' }}</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $t->priority === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                {{ $t->priority }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $t->status === 'resolved' || $t->status === 'closed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30' }}">
                                {{ str_replace('_', ' ', $t->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <button type="button"
                                    @click='openReply(@json($t), "{{ route('admin.support.tickets.reply', $t->id) }}")'
                                    class="px-3.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs transition cursor-pointer">
                                Inspect & Reply
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-16 px-4 text-center text-slate-500 dark:text-slate-400">
                            All caught up — zero support tickets in the queue!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">{{ $tickets->links() }}</div>
        @endif
    </div>

    <!-- Tab 2: Refund Requests Table -->
    <div x-show="tab === 'refunds'" x-cloak class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-5 whitespace-nowrap">Order Ref</th>
                        <th class="py-3.5 px-4">Customer & Reason</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Claim Amount</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">Resolution</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($refunds as $r)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @if($r->order)
                                <a href="{{ route('admin.orders.show', $r->order_id) }}" class="font-mono font-bold text-violet-700 dark:text-cyan-400 hover:underline">
                                    {{ $r->order->order_number }}
                                </a>
                            @else
                                <span class="text-slate-400">N/A</span>
                            @endif
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $r->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $r->user->name ?? 'Customer' }}</div>
                            <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-0.5 max-w-md">{{ $r->reason }}</p>
                        </td>
                        <td class="py-3.5 px-4 font-display font-extrabold text-slate-900 dark:text-white text-sm whitespace-nowrap">
                            ৳{{ number_format($r->amount, 2) }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $r->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : ($r->status === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30') }}">
                                {{ $r->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1.5">
                            @if($r->status === 'pending')
                                <form action="{{ route('admin.support.refunds.process', $r->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="action" value="approved">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs cursor-pointer">
                                        Approve Refund
                                    </button>
                                </form>
                                <form action="{{ route('admin.support.refunds.process', $r->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="action" value="rejected">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/25 font-bold text-xs cursor-pointer">
                                        Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] text-slate-400">
                                    Processed {{ $r->processed_at?->diffForHumans() }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-16 px-4 text-center text-slate-500 dark:text-slate-400">
                            No refund claims requested.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reply Ticket Modal -->
    <div x-show="replyModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#111827] max-w-lg w-full p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 shadow-2xl" @click.outside="replyModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base" x-text="activeTicket?.subject"></h3>
                    <p class="text-[11px] font-mono text-slate-500" x-text="activeTicket?.ticket_number"></p>
                </div>
                <button type="button" @click="replyModal = false" class="p-1 text-slate-400 hover:text-slate-700">&times;</button>
            </div>

            <!-- Thread History -->
            <div class="max-h-56 overflow-y-auto admin-scrollbar space-y-2.5 pr-1">
                <template x-for="(msg, i) in (activeTicket?.messages || [])" :key="i">
                    <div :class="msg.sender === 'admin' ? 'bg-violet-50 dark:bg-violet-500/10 border-violet-200 dark:border-violet-500/25 ml-6' : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-800 mr-6'"
                         class="p-3 rounded-xl border text-xs">
                        <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                            <span :class="msg.sender === 'admin' ? 'text-violet-700 dark:text-violet-300' : 'text-slate-700 dark:text-slate-300'" x-text="msg.name"></span>
                            <span class="text-slate-400 font-mono" x-text="msg.at"></span>
                        </div>
                        <p class="text-slate-700 dark:text-slate-200" x-text="msg.body"></p>
                    </div>
                </template>
            </div>

            <form :action="replyAction" method="POST" class="space-y-3 text-xs pt-2 border-t border-slate-200 dark:border-slate-800">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase mb-1">Admin Response</label>
                    <textarea name="message" rows="3" placeholder="Write helpful reply to the customer..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <select name="status" x-model="ticketStatus" class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">Send Reply</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
