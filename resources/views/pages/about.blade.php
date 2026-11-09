@extends('layouts.app')

@section('title', 'About CampusDrop — The Story & Architecture')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Our Mission</span>
            <h1 class="text-4xl font-black font-display text-white">
                Redefining University Merchandise Architecture
            </h1>
            <p class="text-slate-400 text-sm max-w-2xl mx-auto leading-relaxed">
                CampusDrop was founded to bridge the gap between creative campus clubs, neural design intelligence, interactive 3D visualization, and audited ethical garment manufacturing.
            </p>
        </div>

        <div class="glass-panel p-8 sm:p-10 rounded-3xl border border-slate-800 space-y-6 text-sm text-slate-300 leading-relaxed">
            <h3 class="text-xl font-black font-display text-white">Why CampusDrop Exists</h3>
            <p>
                Every year, university departments, sports squads, and engineering societies face the same frustrating hurdles: coordinating size sheets on disorganized messaging threads, collecting cash physically, dealing with unvetted print shops, and receiving low-grade, paper-thin garments with peeling logos.
            </p>
            <p>
                CampusDrop replaces that chaos with a unified, high-technology SaaS platform. Using real-time WebGL/Three.js rendering, our users can see exactly how decals and embroideries appear on 320 GSM heavyweight fleece before a single thread is spun.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="glass-card p-6 rounded-2xl border border-slate-800 space-y-2">
                <div class="text-2xl font-black text-cyan-400">100%</div>
                <div class="text-xs font-bold text-white">Quality Guarantee</div>
                <p class="text-[11px] text-slate-400">All materials tested for grade-4 color fastness and zero shrinkage.</p>
            </div>
            <div class="glass-card p-6 rounded-2xl border border-slate-800 space-y-2">
                <div class="text-2xl font-black text-violet-400">Smart AI</div>
                <div class="text-xs font-bold text-white">Vector Synthesizer</div>
                <p class="text-[11px] text-slate-400">Generates isolated apparel artwork tailored for DTF and screen printing.</p>
            </div>
            <div class="glass-card p-6 rounded-2xl border border-slate-800 space-y-2">
                <div class="text-2xl font-black text-emerald-400">Fair MOQ</div>
                <div class="text-xs font-bold text-white">Volume Tier Pricing</div>
                <p class="text-[11px] text-slate-400">Unlocks factory-direct savings as more students join each campaign drop.</p>
            </div>
        </div>

    </div>
</div>
@endsection

