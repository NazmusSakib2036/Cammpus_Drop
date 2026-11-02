@extends('layouts.app')

@section('title', 'Payment Gateway — ' . strtoupper($provider) . ' Checkout')

@section('content')
<div class="min-h-[calc(100vh-160px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full glass-panel p-8 sm:p-10 rounded-3xl border border-slate-800 shadow-2xl space-y-6">
        
        <!-- Gateway Header Branding -->
        <div class="text-center space-y-2">
            @if($provider === 'bkash')
                <div class="inline-block px-4 py-2 rounded-2xl bg-pink-600 text-white font-black text-xl shadow-lg shadow-pink-600/30">
                    bKash
                </div>
            @elseif($provider === 'nagad')
                <div class="inline-block px-4 py-2 rounded-2xl bg-orange-600 text-white font-black text-xl shadow-lg shadow-orange-600/30">
                    Nagad
                </div>
            @else
                <div class="inline-block px-4 py-2 rounded-2xl bg-blue-600 text-white font-black text-xl shadow-lg shadow-blue-600/30">
                    SSLCommerz
                </div>
            @endif

            <h2 class="text-xl font-bold text-white font-display mt-2">
                Merchant Payment Gateway Simulation
            </h2>
            <p class="text-xs text-slate-400">
                Official encrypted server-side sandbox checkout.
            </p>
        </div>

        <!-- Payment Details Card -->
        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 space-y-2 text-xs">
            <div class="flex justify-between text-slate-400">
                <span>Order Reference:</span>
                <span class="font-mono text-white font-bold">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between text-slate-400">
                <span>Simulated Trx ID:</span>
                <span class="font-mono text-cyan-400">{{ $trx }}</span>
            </div>
            <div class="flex justify-between text-slate-400 pt-2 border-t border-slate-800 text-sm">
                <span class="font-bold text-white">Amount Due:</span>
                <span class="font-black text-white">BDT {{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <!-- Verification Form -->
        <form action="{{ route('checkout.gateway.callback', $order->id) }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="provider" value="{{ $provider }}">
            <input type="hidden" name="trx_id" value="{{ $trx }}">

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Mobile / Card Account</label>
                <input type="text" readonly value="+880 1711-000006 (Zubair Hossain)" class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">OTP / Sandbox PIN</label>
                <input type="password" value="1234" readonly class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-300 text-xs text-center tracking-widest font-mono">
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl font-bold text-white text-sm shadow-xl transition duration-200 {{ $provider === 'bkash' ? 'bg-pink-600 hover:bg-pink-500 shadow-pink-600/30' : ($provider === 'nagad' ? 'bg-orange-600 hover:bg-orange-500 shadow-orange-600/30' : 'bg-blue-600 hover:bg-blue-500 shadow-blue-600/30') }}">
                Confirm & Verify BDT {{ number_format($order->total, 2) }} &rarr;
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('orders.show', $order->id) }}" class="text-xs text-slate-500 hover:text-slate-400">
                Cancel & Return to Order
            </a>
        </div>
    </div>
</div>
@endsection

