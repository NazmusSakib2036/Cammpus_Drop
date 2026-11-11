@extends('layouts.app')

@section('title', 'Confirm Credit Top-Up Payment — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-2xl space-y-6">

        <div class="text-center space-y-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-violet-500/15 text-violet-600 dark:text-violet-300 border border-violet-500/30">
                {{ strtoupper($payment->provider) }} Digital Gateway
            </span>
            <h1 class="text-2xl font-display font-black text-slate-900 dark:text-white">Authorize AI Credit Top-Up</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">TRX: {{ $payment->transaction_id }}</p>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-slate-500">Package Selected</span>
                <span class="font-bold text-slate-900 dark:text-white">{{ $payment->payload['pack_name'] ?? 'AI Credit Pack' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Credits to Unlock</span>
                <span class="font-bold text-violet-600 dark:text-cyan-400">+{{ $payment->payload['credits'] ?? 50 }} AI Credits</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-slate-200 dark:border-slate-800 text-sm">
                <span class="font-bold text-slate-900 dark:text-white">Payable Amount</span>
                <span class="font-display font-black text-emerald-600 dark:text-emerald-400">৳{{ number_format($payment->amount, 2) }}</span>
            </div>
        </div>

        <form action="{{ route('credits.gateway.callback', $payment->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">
                    {{ strtoupper($payment->provider) }} Wallet / Card Reference
                </label>
                <input type="text" required value="01711000001" placeholder="Enter wallet or mobile number"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-mono">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition cursor-pointer">
                Confirm & Credit Wallet Immediately &rarr;
            </button>

            <a href="{{ route('pricing') }}" class="block text-center text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 font-semibold pt-1">
                Cancel Payment
            </a>
        </form>

    </div>
</div>
@endsection
