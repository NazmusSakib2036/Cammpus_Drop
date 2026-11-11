@extends('layouts.app')

@section('title', 'Support & Refunds Center — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">Customer Concierge</span>
                <h1 class="text-2xl sm:text-3xl font-display font-black text-slate-900 dark:text-white mt-0.5">Helpdesk & Order Refunds</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Need artwork tweaks, delivery updates, or an order refund? Open a direct ticket with our team.</p>
            </div>
            <a href="{{ route('dashboard.orders') }}" class="px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0">
                My Orders &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left: Open Ticket & Request Refund Forms -->
            <div class="lg:col-span-5 space-y-6">
                <!-- New Ticket Form -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">Create Support Ticket</h3>
                    <form action="{{ route('support.tickets.store') }}" method="POST" class="space-y-3 text-xs">
                        @csrf
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Subject *</label>
                            <input type="text" name="subject" required placeholder="e.g. Need size adjustment on batch order"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Category</label>
                                <select name="category" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                                    <option value="Order">Order Issue</option>
                                    <option value="Design">Custom Design</option>
                                    <option value="Payment">Payment & Billing</option>
                                    <option value="Supplier">Quality / Print</option>
                                    <option value="General">General</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Priority</label>
                                <select name="priority" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                                    <option value="medium">Medium</option>
                                    <option value="high">High (Urgent)</option>
                                    <option value="low">Low</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Message *</label>
                            <textarea name="message" rows="3" required placeholder="Describe how we can help..."
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold cursor-pointer">
                            Submit Support Ticket
                        </button>
                    </form>
                </div>

                <!-- Refund Request Form -->
                @if($orders->isNotEmpty())
                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">Request Order Refund</h3>
                    <form action="{{ route('support.refunds.store') }}" method="POST" class="space-y-3 text-xs">
                        @csrf
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Select Order *</label>
                            <select name="order_id" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                                @foreach($orders as $o)
                                    <option value="{{ $o->id }}">{{ $o->order_number }} — ৳{{ number_format($o->total) }} ({{ $o->formatted_status }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Refund Reason *</label>
                            <textarea name="reason" rows="2" required minlength="10" placeholder="Explain reason for return or refund..."
                                      class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold cursor-pointer">
                            Submit Refund Claim
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <!-- Right: Ticket Conversations & Refunds -->
            <div class="lg:col-span-7 space-y-6">

                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Your Support Tickets ({{ $tickets->count() }})</h3>
                    <div class="space-y-4">
                        @forelse($tickets as $t)
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 space-y-3 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-mono font-bold text-violet-600 dark:text-cyan-400">{{ $t->ticket_number }}</span>
                                    <span class="font-bold text-slate-900 dark:text-white ml-2">{{ $t->subject }}</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $t->status === 'resolved' || $t->status === 'closed' ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300' : 'bg-amber-500/15 text-amber-600 dark:text-amber-300' }}">
                                    {{ str_replace('_', ' ', $t->status) }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                @foreach(($t->messages ?? []) as $msg)
                                <div class="p-2.5 rounded-xl {{ ($msg['sender'] ?? 'customer') === 'admin' ? 'bg-violet-500/10 border border-violet-500/20 ml-4' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 mr-4' }}">
                                    <div class="flex justify-between text-[10px] font-bold mb-0.5">
                                        <span class="{{ ($msg['sender'] ?? 'customer') === 'admin' ? 'text-violet-600 dark:text-violet-300' : 'text-slate-700 dark:text-slate-300' }}">{{ $msg['name'] ?? 'User' }}</span>
                                        <span class="text-slate-400">{{ $msg['at'] ?? '' }}</span>
                                    </div>
                                    <p class="text-slate-700 dark:text-slate-300">{{ $msg['body'] ?? '' }}</p>
                                </div>
                                @endforeach
                            </div>

                            <form action="{{ route('support.tickets.reply', $t->id) }}" method="POST" class="flex gap-2 pt-1">
                                @csrf
                                <input type="text" name="message" required placeholder="Write a follow-up reply..."
                                       class="flex-1 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-violet-600 text-white font-bold cursor-pointer">Reply</button>
                            </form>
                        </div>
                        @empty
                        <div class="text-center py-6 text-xs text-slate-500">No support tickets yet.</div>
                        @endforelse
                    </div>
                </div>

                @if($refunds->isNotEmpty())
                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Refund Claims ({{ $refunds->count() }})</h3>
                    <div class="space-y-2.5">
                        @foreach($refunds as $r)
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="font-bold text-slate-900 dark:text-white">{{ $r->order->order_number ?? 'Order' }} &bull; ৳{{ number_format($r->amount, 2) }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $r->reason }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $r->status === 'approved' ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300' : ($r->status === 'rejected' ? 'bg-rose-500/15 text-rose-600 dark:text-rose-300' : 'bg-amber-500/15 text-amber-600 dark:text-amber-300') }}">
                                {{ $r->status }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
