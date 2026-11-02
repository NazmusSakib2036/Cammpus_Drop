@extends('layouts.app')

@section('title', 'Event Merchandise Planner & Budget Engine — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-12" x-data="plannerApp()">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Campus Event Engineering</span>
            <h1 class="text-3xl sm:text-4xl font-black font-display text-white mt-1">
                Event Merchandise Budget & Preorder Planner
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Plan apparel requirements for tech fests, convocation batches, sports tournaments, and club orientations.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            
            <!-- Config Form -->
            <div class="md:col-span-7 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Event Name</label>
                    <input type="text" x-model="eventName" placeholder="e.g. National Hackathon 2026" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Estimated Attendee Count</label>
                    <input type="number" x-model.number="attendees" @input="calculate()" min="50" step="25" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm font-bold focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Target Merch Package</label>
                    <select x-model="packageType" @change="calculate()" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs">
                        <option value="tee">Standard Participant Combed Cotton Tee (220 GSM)</option>
                        <option value="hoodie">Premium Organizer & Winner Fleece Hoodie (320 GSM)</option>
                        <option value="bundle">Full Hackathon Kit (Tee + Lanyard + Cap + Tote)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Estimated Preorder Uptake</label>
                    <div class="flex items-center gap-3">
                        <input type="range" min="30" max="95" step="5" x-model.number="uptakeRate" @input="calculate()" class="flex-1 accent-violet-500">
                        <span class="text-xs font-bold text-violet-400 w-12 text-right" x-text="uptakeRate + '%'">75%</span>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('campaigns.create') }}" class="w-full py-3 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs text-center block transition">
                        Convert into Live Campus Campaign &rarr;
                    </a>
                </div>
            </div>

            <!-- Calculated Summary Card -->
            <div class="md:col-span-5 space-y-6">
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6 sticky top-28">
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Estimated Budget Forecast</span>

                    <div class="space-y-4 text-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                            <span class="text-slate-400">Total Recommended Units:</span>
                            <span class="font-bold text-white text-base" x-text="recommendedUnits + ' pcs'"></span>
                        </div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                            <span class="text-slate-400">Unlocked Tier Unit Cost:</span>
                            <span class="font-bold text-cyan-300 text-base" x-text="'BDT ' + unitCost"></span>
                        </div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                            <span class="text-slate-400">Total Production Budget:</span>
                            <span class="font-black text-white text-lg" x-text="'BDT ' + totalBudget"></span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-cyan-950/30 border border-cyan-500/40 text-xs space-y-1">
                        <div class="font-bold text-cyan-400">Estimated Volume Savings:</div>
                        <div class="text-slate-300">You save approx <strong class="text-white" x-text="'BDT ' + savings"></strong> by ordering in batch via CampusDrop verified suppliers.</div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
function plannerApp() {
    return {
        eventName: 'National TechFest 2026',
        attendees: 300,
        packageType: 'tee',
        uptakeRate: 75,
        recommendedUnits: 225,
        unitCost: 380,
        totalBudget: 85500,
        savings: 22500,

        calculate() {
            this.recommendedUnits = Math.round(this.attendees * (this.uptakeRate / 100));
            
            let base = 580;
            if (this.packageType === 'hoodie') base = 1250;
            if (this.packageType === 'bundle') base = 950;

            // Volume discount
            let discount = 0.28;
            if (this.recommendedUnits < 50) discount = 0.10;
            else if (this.recommendedUnits < 100) discount = 0.18;

            this.unitCost = Math.round(base * (1 - discount));
            this.totalBudget = this.unitCost * this.recommendedUnits;
            this.savings = (base * this.recommendedUnits) - this.totalBudget;
        }
    };
}
</script>
@endpush
@endsection

