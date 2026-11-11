@extends('layouts.app')

@section('title', 'Become a Partner Factory — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <div class="max-w-2xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Manufacturing Network Onboarding</span>
            <h1 class="text-3xl sm:text-4xl font-display font-black text-slate-900 dark:text-white">Partner With CampusDrop</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400">Receive direct bulk production orders from 40+ universities across Bangladesh. Keep <strong>{{ 100 - $commissionRate }}% net payout</strong> on fulfilled batches with zero marketing costs.</p>
        </div>

        @if($existingSupplier)
        <div class="p-5 rounded-2xl border {{ $existingSupplier->is_verified ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-500/10 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-300' : 'bg-amber-50 border-amber-200 dark:bg-amber-500/10 dark:border-amber-500/30 text-amber-800 dark:text-amber-300' }} text-xs flex items-center justify-between gap-4">
            <div>
                <div class="font-bold text-sm">Partner Profile: {{ $existingSupplier->company_name }}</div>
                <p class="mt-0.5">
                    Status: <strong>{{ $existingSupplier->is_verified ? 'Verified & Active' : 'Pending Admin Verification' }}</strong>
                </p>
            </div>
            @if($existingSupplier->is_verified)
                <a href="{{ route('supplier.portal') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold">Open Supplier Portal &rarr;</a>
            @endif
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-4">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-sm">Why Join CampusDrop?</h3>
                    <ul class="space-y-3 text-xs text-slate-600 dark:text-slate-400">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-lg bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold shrink-0">1</span>
                            <span><strong>Pre-Verified Club Orders:</strong> Receive consolidated size specs and print-ready files.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-lg bg-violet-500/15 text-violet-600 dark:text-violet-400 flex items-center justify-center font-bold shrink-0">2</span>
                            <span><strong>Transparent Payouts:</strong> Automated commission accounting and direct bank/bKash settlements.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-lg bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold shrink-0">3</span>
                            <span><strong>Live Production Portal:</strong> Update milestones and dispatch tracking seamlessly.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-8 bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl">
                @auth
                    <form action="{{ route('suppliers.apply.store') }}" method="POST" class="space-y-4 text-xs">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Company / Factory Name *</label>
                                <input type="text" name="company_name" required value="{{ old('company_name', $existingSupplier?->company_name) }}" placeholder="e.g. Vertex Premium Apparels"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Trade License / Reg No.</label>
                                <input type="text" name="registration_no" value="{{ old('registration_no', $existingSupplier?->registration_no) }}" placeholder="Optional"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Business Phone *</label>
                                <input type="text" name="phone" required value="{{ old('phone', $existingSupplier?->phone ?? Auth::user()->phone) }}" placeholder="+88017..."
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Business Email *</label>
                                <input type="email" name="email" required value="{{ old('email', $existingSupplier?->email ?? Auth::user()->email) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">City / Industrial Zone *</label>
                                <input type="text" name="city" required value="{{ old('city', $existingSupplier?->city ?? 'Dhaka') }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Minimum Order Qty (MOQ) *</label>
                                <input type="number" name="min_order_qty" required min="1" value="{{ old('min_order_qty', $existingSupplier?->min_order_qty ?? 20) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Avg Lead Time (Days) *</label>
                                <input type="number" name="avg_lead_days" required min="1" value="{{ old('avg_lead_days', $existingSupplier?->avg_lead_days ?? 7) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Weekly Capacity (Pcs) *</label>
                                <input type="number" name="capacity_per_week" required min="10" value="{{ old('capacity_per_week', $existingSupplier?->capacity_per_week ?? 1500) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Factory Address *</label>
                            <input type="text" name="address" required value="{{ old('address', $existingSupplier?->address) }}" placeholder="Full street address, Gazipur / Mirpur / Narayanganj..."
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Capabilities (DTF, Screen Print, Sublimation, Embroidery)</label>
                            <textarea name="bio" rows="3" placeholder="Describe printing machinery, sewing lines, and fabric sourcing strength..."
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">{{ old('bio', $existingSupplier?->bio) }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-lg shadow-emerald-600/25 transition cursor-pointer">
                            Submit Partner Verification Application &rarr;
                        </button>
                    </form>
                @else
                    <div class="text-center py-8 space-y-4">
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-semibold">Please sign in or register an account to submit your factory application.</p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-violet-600 text-white font-bold text-xs">Sign In</a>
                            <a href="{{ route('register') }}?role=supplier" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-xs">Register Account</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
