@extends('layouts.app')

@section('title', 'Bulk & Club Merch Quote Estimator — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 py-12" x-data="{
    productType: 'hoodie',
    quantity: 60,
    basePrices: { hoodie: 1150, jersey: 580, tshirt: 450, cap: 360, tote: 320, combo: 1650 },
    get discountRate() {
        if (this.quantity >= 100) return 0.25;
        if (this.quantity >= 50) return 0.18;
        return 0.10;
    },
    get estimatedUnit() {
        const base = this.basePrices[this.productType] || 650;
        return Math.round(base * (1 - this.discountRate));
    },
    get estimatedTotal() {
        return this.estimatedUnit * (parseInt(this.quantity) || 15);
    }
}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <div class="max-w-2xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Club & Batch Procurement</span>
            <h1 class="text-3xl sm:text-4xl font-display font-black text-slate-900 dark:text-white">Instant Bulk Merchandise Quote</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400">Ordering Rag Day hoodies, departmental jerseys, or orientation tees for 15 to 5,000 students? Get instant tier pricing and lock factory capacity.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Quote Request Form -->
            <form action="{{ route('bulk-quote.store') }}" method="POST"
                  class="lg:col-span-7 bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl space-y-5 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Your Full Name *</label>
                        <input type="text" name="contact_name" required value="{{ old('contact_name', Auth::user()?->name ? trim(preg_replace('/\s*\([^)]*\)/', '', Auth::user()->name)) : '') }}" placeholder="e.g. Rafiq Islam"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">WhatsApp / Phone *</label>
                        <input type="text" name="phone" required value="{{ old('phone', Auth::user()?->phone) }}" placeholder="+88017..."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">University Campus *</label>
                        <input type="text" name="university" required value="{{ old('university', Auth::user()?->university?->name) }}" placeholder="e.g. BUET / NUB / DU"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Club / Department / Batch *</label>
                        <input type="text" name="organization_name" required value="{{ old('organization_name') }}" placeholder="e.g. CSE Batch 64 / Robotics Club"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Apparel Silhouette *</label>
                        <select name="product_type" x-model="productType" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-semibold">
                            <option value="hoodie">Heavyweight Streetwear Hoodie</option>
                            <option value="jersey">Sublimated Sports Jersey</option>
                            <option value="tshirt">Boxy Heavy Cotton T-Shirt</option>
                            <option value="cap">6-Panel Structured Snapback Cap</option>
                            <option value="tote">Canvas Tote Bag</option>
                            <option value="combo">Fest Combo (Hoodie + Tee + Tote)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Estimated Quantity (Min 15) *</label>
                        <input type="number" name="quantity" x-model="quantity" min="15" max="5000" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Preferred Fabric Grade</label>
                        <input type="text" name="fabric_preference" placeholder="e.g. 340 GSM Fleece / 180 GSM Dri-Fit"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Event / Delivery Deadline</label>
                        <input type="date" name="event_date"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1.5">Customization / Print Notes</label>
                    <textarea name="notes" rows="3" placeholder="Tell us about front/back DTF print, embroidery logos, individual names/numbers..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-violet-600/25 transition cursor-pointer">
                    Submit Bulk Quote Request &rarr;
                </button>
            </form>

            <!-- Live Volume Estimate Sidebar -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl space-y-4">
                    <h3 class="font-display font-bold text-slate-900 dark:text-white text-base">Live Volume Price Estimate</h3>

                    <div class="p-4 rounded-2xl bg-violet-50 dark:bg-violet-500/10 border border-violet-200 dark:border-violet-500/25 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold uppercase text-violet-700 dark:text-violet-300">Automatic Volume Tier</div>
                            <div class="text-2xl font-display font-black text-violet-600 dark:text-white mt-0.5"><span x-text="Math.round(discountRate * 100)"></span>% OFF</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">Est. Unit Cost</div>
                            <div class="text-xl font-display font-extrabold text-slate-900 dark:text-cyan-400">৳<span x-text="estimatedUnit.toLocaleString()"></span>/pc</div>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs pt-2">
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Quantity</span>
                            <span class="font-bold text-slate-900 dark:text-white"><span x-text="quantity"></span> pcs</span>
                        </div>
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Sample Lead Time</span>
                            <span class="font-bold text-emerald-600 dark:text-emerald-400">3–5 Working Days</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-slate-200 dark:border-slate-800 text-sm">
                            <span class="font-bold text-slate-900 dark:text-white">Estimated Total Budget</span>
                            <span class="font-display font-black text-violet-600 dark:text-cyan-400">৳<span x-text="estimatedTotal.toLocaleString()"></span></span>
                        </div>
                    </div>

                    <div class="text-[11px] text-slate-500 dark:text-slate-400 pt-2">
                        • 15–49 pcs: <strong>10% off</strong> &bull; 50–99 pcs: <strong>18% off</strong> &bull; 100+ pcs: <strong>25% off</strong>
                    </div>
                </div>

                @if($myQuotes->isNotEmpty())
                <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 space-y-3">
                    <h4 class="font-bold text-slate-900 dark:text-white text-sm">Your Submitted Quotes</h4>
                    <div class="space-y-2.5">
                        @foreach($myQuotes as $mq)
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-violet-600 dark:text-cyan-400">{{ $mq->quote_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $mq->status_badge }}">{{ $mq->status }}</span>
                            </div>
                            <div class="text-slate-700 dark:text-slate-300 font-semibold">{{ $mq->quantity }} pcs {{ ucfirst($mq->product_type) }} &bull; ৳{{ number_format($mq->quoted_unit_price ?? $mq->estimated_unit_price) }}/pc</div>
                            @if($mq->admin_response)
                                <p class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-1">Admin Note: {{ $mq->admin_response }}</p>
                            @endif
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
