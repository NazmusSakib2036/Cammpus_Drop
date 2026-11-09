@extends('layouts.app')

@section('title', 'Privacy Policy — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-slate-300 text-xs leading-relaxed">
        <h1 class="text-3xl font-black font-display text-white mb-6">Privacy Policy</h1>

        <div class="glass-panel p-8 rounded-3xl border border-slate-800 space-y-4">
            <h3 class="text-white font-bold text-sm">1. Information Collection</h3>
            <p>CampusDrop collects basic student registration information (name, university, department, student ID, email address, phone number) purely to coordinate accurate campus order delivery and batch fulfillment.</p>

            <h3 class="text-white font-bold text-sm">2. AI Studio Data</h3>
            <p>Prompts entered in the AI Studio are processed through secure server-side API calls. We do not expose API secrets or sell custom user graphics to third-party advertisers.</p>

            <h3 class="text-white font-bold text-sm">3. Financial Security</h3>
            <p>We do not store credit card numbers or mobile banking PINs. All financial transactions are verified securely via provider gateways (bKash, Nagad, SSLCommerz).</p>
        </div>
    </div>
</div>
@endsection

