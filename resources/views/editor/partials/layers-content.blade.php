<div class="space-y-3">
    <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Canvas Layers</h3>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-500/10 text-violet-700 dark:text-violet-300 border border-violet-500/20" x-text="layersList.length + ' objects'"></span>
    </div>

    <div class="space-y-1.5">
        <template x-if="layersList.length === 0">
            <div class="p-8 text-center text-xs text-slate-400 dark:text-slate-500 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl">
                <div class="text-2xl mb-1">🎨</div>
                <div class="font-bold text-slate-700 dark:text-slate-300">No objects on canvas</div>
                <div class="text-[11px] mt-0.5">Add an image, typography, or shape.</div>
            </div>
        </template>

        <template x-for="(layer, rIdx) in layersList" :key="rIdx">
            <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 hover:border-violet-500/40 flex items-center justify-between gap-2 text-xs transition shadow-sm">
                <div class="flex items-center gap-2.5 truncate cursor-pointer flex-1" @click="selectLayer(rIdx)">
                    <span class="text-slate-400 dark:text-slate-500 text-[10px] font-mono font-bold" x-text="'#' + (layersList.length - rIdx)"></span>
                    <span class="font-bold text-slate-800 dark:text-slate-200 truncate" x-text="layer.name"></span>
                </div>

                <div class="flex items-center gap-1 shrink-0">
                    <!-- Visibility Toggle -->
                    <button type="button" @click="toggleLayerVisibility(rIdx)" :class="layer.visible ? 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' : 'text-slate-300 dark:text-slate-600'" class="p-1 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-800 transition" title="Toggle Visibility">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                    <!-- Lock Toggle -->
                    <button type="button" @click="toggleLayerLock(rIdx)" :class="layer.locked ? 'text-amber-500' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white'" class="p-1 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-800 transition" title="Toggle Lock">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </button>
                    <!-- Delete Layer -->
                    <button type="button" @click="deleteLayer(rIdx)" class="p-1 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition" title="Delete Layer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
