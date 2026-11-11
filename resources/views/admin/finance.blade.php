@extends('layouts.admin')

@section('title', 'Finance & Profit Ledger — Admin CampusDrop')
@section('page-title', 'Finance & Revenue')

@section('content')
<div class="space-y-6">

    <!-- Page Header + CSV Accounting Exports -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">Finance & Profit Ledger</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Track gross GMV, net platform commissions, AI credit SaaS sales, creator royalties, and factory settlements.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('admin.export.orders') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 dark:bg-slate-800/80 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs border border-slate-200 dark:border-slate-700 shadow-xs transition">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Export Orders CSV</span>
            </a>
            <a href="{{ route('admin.export.finance') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs shadow-sm shadow-violet-600/25 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Ledger CSV</span>
            </a>
        </div>
    </div>

    <!-- Financial KPI Split Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Net Platform Profit</span>
            <div class="text-2xl font-display font-extrabold text-emerald-600 dark:text-emerald-400 mt-1.5">৳{{ number_format($netPlatformProfit, 2) }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                Commissions (৳{{ number_format($commissionEarned) }}) + AI Credits (৳{{ number_format($aiTopupRevenue) }})
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Order GMV</span>
            <div class="text-2xl font-display font-extrabold text-slate-900 dark:text-white mt-1.5">৳{{ number_format($grossGmv, 2) }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                Collected: <strong class="text-cyan-600 dark:text-cyan-400">৳{{ number_format($paidGmv) }}</strong> &bull; COD Due: ৳{{ number_format($unpaidCodGmv) }}
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Factory Payable Pool</span>
            <div class="text-2xl font-display font-extrabold text-violet-600 dark:text-violet-400 mt-1.5">৳{{ number_format(max(0, $supplierPayables - $payoutsSettled), 2) }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                Settled: ৳{{ number_format($payoutsSettled) }} / Total ৳{{ number_format($supplierPayables) }}
            </div>
        </div>

        <div class="bg-white dark:bg-[#111827] p-5 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Creator Royalties</span>
            <div class="text-2xl font-display font-extrabold text-amber-600 dark:text-amber-400 mt-1.5">৳{{ number_format($creatorRoyalties, 2) }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                Earned by student community designers
            </div>
        </div>
    </div>

    <!-- Gateway Payments Ledger -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-display font-bold text-slate-900 dark:text-white">Payment Gateway Transactions</h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">All verified bKash, Nagad, SSLCommerz & Digital Credit Pack payments.</p>
            </div>

            <form action="{{ route('admin.finance') }}" method="GET" class="flex items-center gap-2">
                <select name="provider" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold">
                    <option value="">All Gateways</option>
                    <option value="bkash" {{ request('provider') === 'bkash' ? 'selected' : '' }}>bKash</option>
                    <option value="nagad" {{ request('provider') === 'nagad' ? 'selected' : '' }}>Nagad</option>
                    <option value="sslcommerz" {{ request('provider') === 'sslcommerz' ? 'selected' : '' }}>SSLCommerz</option>
                </select>
                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold">
                    <option value="">All Statuses</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
                @if(request('provider') || request('status'))
                    <a href="{{ route('admin.finance') }}" class="px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-5 whitespace-nowrap">Transaction ID</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Stream / Reference</th>
                        <th class="py-3 px-4 whitespace-nowrap">Gateway</th>
                        <th class="py-3 px-4 whitespace-nowrap">Amount</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-5 text-right whitespace-nowrap">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($payments as $pay)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35 transition-colors">
                        <td class="py-3.5 px-5 font-mono font-bold text-violet-700 dark:text-cyan-400 whitespace-nowrap">
                            {{ $pay->transaction_id }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-900 dark:text-white">{{ $pay->user->name ?? 'Customer' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $pay->user->email ?? '' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($pay->order)
                                <a href="{{ route('admin.orders.show', $pay->order_id) }}" class="font-mono font-bold text-slate-800 dark:text-slate-200 hover:underline">
                                    Order {{ $pay->order->order_number }}
                                </a>
                            @elseif(($pay->payload['type'] ?? '') === 'ai_credit_topup')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:border-violet-500/30">
                                    ⚡ AI Top-Up: {{ $pay->payload['pack_name'] ?? 'Pro Pack' }} (+{{ $pay->payload['credits'] ?? 0 }} cr)
                                </span>
                            @else
                                <span class="text-slate-500">Platform Payment</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 uppercase font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                            {{ $pay->provider }}
                        </td>
                        <td class="py-3.5 px-4 font-display font-extrabold text-slate-900 dark:text-white whitespace-nowrap">
                            ৳{{ number_format($pay->amount, 2) }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $pay->status === 'success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30' }}">
                                {{ strtoupper($pay->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right text-slate-500 dark:text-slate-400 whitespace-nowrap">
                            {{ $pay->created_at->format('M d, Y • h:i A') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-14 px-4 text-center text-slate-500 dark:text-slate-400">
                            No online gateway or digital credit pack transactions recorded yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

    <!-- Recent Factory Payout Settlements -->
    <div class="bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-display font-bold text-slate-900 dark:text-white">Recent Supplier Payout Settlements</h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Disbursements recorded to manufacturing partners.</p>
            </div>
            <a href="{{ route('admin.suppliers') }}" class="text-xs font-bold text-violet-600 dark:text-violet-400 hover:underline">Manage Payouts &rarr;</a>
        </div>
        <div class="overflow-x-auto admin-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-5">Payout Ref</th>
                        <th class="py-3 px-4">Manufacturer</th>
                        <th class="py-3 px-4">Method & Account</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-5 text-right">Settled Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800/80 text-xs">
                    @forelse($payoutHistory as $ph)
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/35">
                        <td class="py-3 px-5 font-mono font-bold text-slate-800 dark:text-slate-200">{{ $ph->payout_reference }}</td>
                        <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">{{ $ph->supplier->company_name ?? 'N/A' }}</td>
                        <td class="py-3 px-4 text-slate-600 dark:text-slate-300 uppercase">{{ $ph->payment_method }} {{ $ph->account_details ? '• ' . $ph->account_details : '' }}</td>
                        <td class="py-3 px-4 font-bold text-emerald-600 dark:text-emerald-400">৳{{ number_format($ph->amount, 2) }}</td>
                        <td class="py-3 px-5 text-right text-slate-500">{{ ($ph->paid_at ?? $ph->created_at)->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-slate-500 dark:text-slate-400">
                            No factory payouts settled yet. Visit Suppliers & Payouts to disburse funds.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
