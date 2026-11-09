@extends('layouts.app')

@section('title', 'Frequently Asked Questions & Size Guides — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="text-center space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Knowledge Base</span>
            <h1 class="text-4xl font-black font-display text-white">
                Frequently Asked Questions
            </h1>
            <p class="text-slate-400 text-sm max-w-xl mx-auto">
                Everything you need to know about 3D customization, AI generation credits, group order deadlines, and fabric weights.
            </p>
        </div>

        <div class="space-y-4">
            <div class="glass-panel p-6 rounded-2xl border border-slate-800 space-y-2">
                <h4 class="font-bold text-white text-base">How does group volume pricing work?</h4>
                <p class="text-xs text-slate-300 leading-relaxed">
                    When an organizer creates a Group Drop, they establish milestones (e.g. 10 pcs, 30 pcs, 50+ pcs). As campus members join, the unit price drops. If the final tier is reached when the campaign closes, all participants are billed at the discounted rate, and any overpayment is automatically credited.
                </p>
            </div>

            <div class="glass-panel p-6 rounded-2xl border border-slate-800 space-y-2">
                <h4 class="font-bold text-white text-base">What fabric weight do you use for hoodies and tees?</h4>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Our standard streetwear hoodies use heavy 320 GSM French Terry brushed fleece, pre-shrunk with zero pillings. Our boxy tees are manufactured from 220 GSM 100% combed ring-spun organic cotton with reinforced collar ribbing.
                </p>
            </div>

            <div class="glass-panel p-6 rounded-2xl border border-slate-800 space-y-2">
                <h4 class="font-bold text-white text-base">How does the 3D Customizer export for printing?</h4>
                <p class="text-xs text-slate-300 leading-relaxed">
                    The 3D studio preserves vector coordinates, DPI, scaling factors, and placement zones (front chest, back statement, and sleeves). When an order is placed, these dimensions are automatically converted into factory-accurate tech packs for direct screen or DTF printing.
                </p>
            </div>

            <div class="glass-panel p-6 rounded-2xl border border-slate-800 space-y-2">
                <h4 class="font-bold text-white text-base">What payment methods are supported?</h4>
                <p class="text-xs text-slate-300 leading-relaxed">
                    We support bKash Merchant Gateway, Nagad, Visa, Mastercard, and Net Banking via SSLCommerz, as well as Cash on Campus Pickup where organized by club representatives.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

