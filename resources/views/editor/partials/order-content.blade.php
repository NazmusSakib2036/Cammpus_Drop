<div class="space-y-4">
    <!-- Live Order Card -->
    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-emerald-500/30 space-y-3.5 shadow-sm">
        <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-slate-800">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Direct Bulk & Campus Order
                </span>
                <div class="text-xl font-black text-slate-900 dark:text-white mt-0.5" x-text="costCalculation ? '৳' + costCalculation.unit_price + ' / unit' : '৳450 - ৳650 / pc'"></div>
            </div>
            <div class="text-right">
                <span class="text-[10px] text-slate-500 dark:text-slate-400 uppercase font-semibold">Estimated Total</span>
                <div class="text-base font-bold text-emerald-600 dark:text-emerald-400" x-text="costCalculation ? '৳' + Number(costCalculation.total_estimated).toLocaleString() : '—'"></div>
            </div>
        </div>

        <div class="space-y-2 text-xs">
            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                <span>Selected Garment:</span>
                <strong class="text-slate-900 dark:text-white capitalize" x-text="garmentType + ' (' + garmentSize + ')'"></strong>
            </div>
            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                <span>Fabric Grade:</span>
                <strong class="text-slate-900 dark:text-white" x-text="selectedFabricName || 'Standard Heavyweight'"></strong>
            </div>
            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                <span>Body CMYK Code:</span>
                <strong class="text-cyan-600 dark:text-cyan-400 font-mono text-[11px]" x-text="cmykLabel(productColor).formatted"></strong>
            </div>
            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                <span>Print Zones:</span>
                <strong class="text-violet-600 dark:text-violet-400 font-bold">All Panels + .AI Ready</strong>
            </div>
        </div>

        <!-- Quantity Input with Quick Preset Chips -->
        <div class="space-y-1.5 pt-1">
            <div class="flex items-center justify-between text-xs">
                <label class="font-bold text-slate-700 dark:text-slate-300">Order Quantity:</label>
                <div class="flex items-center gap-1">
                    <input type="number" min="1" max="1000" x-model.number="costQty" @input="recalculateCost()" class="w-20 px-2 py-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white text-center font-bold">
                    <span class="text-[11px] text-slate-500 font-semibold">pcs</span>
                </div>
            </div>
            <div class="flex items-center gap-1.5 pt-1">
                <button type="button" @click="costQty = 20; recalculateCost()" :class="costQty === 20 ? 'bg-violet-600 text-white font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300'" class="flex-1 py-1 rounded-lg text-[10px] transition font-semibold">20 pcs</button>
                <button type="button" @click="costQty = 50; recalculateCost()" :class="costQty === 50 ? 'bg-violet-600 text-white font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300'" class="flex-1 py-1 rounded-lg text-[10px] transition font-semibold">50 pcs</button>
                <button type="button" @click="costQty = 100; recalculateCost()" :class="costQty === 100 ? 'bg-violet-600 text-white font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300'" class="flex-1 py-1 rounded-lg text-[10px] transition font-semibold">100 pcs</button>
                <button type="button" @click="costQty = 250; recalculateCost()" :class="costQty === 250 ? 'bg-violet-600 text-white font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300'" class="flex-1 py-1 rounded-lg text-[10px] transition font-semibold">250 pcs</button>
            </div>
        </div>

        <!-- Buttons -->
        <div class="pt-2 space-y-2">
            <button type="button" @click="proceedToOrder(costQty)" :disabled="ordering || saving" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white font-black text-xs shadow-lg shadow-emerald-500/25 transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span x-show="!ordering">Proceed to Checkout &rarr;</span>
                <span x-show="ordering">Preparing Checkout...</span>
            </button>

            <button type="button" @click="closeMobileSheet(); openCostModal()" class="w-full py-2 rounded-xl bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-bold text-xs transition flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>View Full Cost Breakdown</span>
            </button>
        </div>
    </div>
</div>
