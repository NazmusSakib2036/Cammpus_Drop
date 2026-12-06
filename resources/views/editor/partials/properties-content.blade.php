<!-- Dynamic Properties Header -->
<div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Properties Panel</h3>
        <div class="text-[11px] font-black text-violet-600 dark:text-violet-400 capitalize" x-text="selectedProps ? selectedProps.name : 'No Selection'"></div>
    </div>
    <template x-if="selectedProps">
        <div class="flex items-center gap-1.5">
            <button type="button" @click="duplicateSelected()" title="Duplicate" class="p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </button>
            <button type="button" @click="deleteSelected()" title="Delete" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-900 text-rose-600 dark:text-rose-300 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </div>
    </template>
</div>

<!-- WHEN AN OBJECT IS SELECTED -->
<template x-if="selectedProps">
    <div class="space-y-4">
        
        <!-- TEXT SPECIFIC CONTROLS -->
        <template x-if="selectedProps.type === 'text'">
            <div class="space-y-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">Text Content</label>
                    <textarea x-model="selectedProps.text" @input="updateTextContent()" rows="2" class="w-full px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:border-violet-500 resize-none font-medium"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">Font Family</label>
                        <select x-model="selectedProps.fontFamily" @change="updateTextProperty('fontFamily', selectedProps.fontFamily)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium">
                            <option value="'Space Grotesk', sans-serif">Space Grotesk</option>
                            <option value="'Plus Jakarta Sans', sans-serif">Jakarta Sans</option>
                            <option value="'Courier New', monospace">Monospace</option>
                            <option value="'Times New Roman', serif">Varsity Serif</option>
                            <option value="Impact, sans-serif">Streetwear Impact</option>
                            <option value="Arial, sans-serif">Clean Arial</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">Font Size</label>
                        <input type="number" min="12" max="140" x-model="selectedProps.fontSize" @input="updateTextProperty('fontSize', parseInt(selectedProps.fontSize, 10))" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium">
                    </div>
                </div>

                <!-- Formatting Buttons & Text Color (CMYK + HEX) -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-950 p-1 rounded-lg border border-slate-200 dark:border-slate-800 shadow-inner">
                            <button type="button" @click="toggleBold()" :class="selectedProps.fontWeight === 'bold' ? 'bg-violet-600 text-white font-black' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="w-7 h-7 rounded text-xs transition">B</button>
                            <button type="button" @click="toggleItalic()" :class="selectedProps.fontStyle === 'italic' ? 'bg-violet-600 text-white italic' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="w-7 h-7 rounded text-xs transition">I</button>
                            <button type="button" @click="toggleUnderline()" :class="selectedProps.underline ? 'bg-violet-600 text-white underline' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="w-7 h-7 rounded text-xs transition">U</button>
                        </div>

                        <div class="flex items-center gap-1.5 min-w-0">
                            <input type="color" x-model="selectedProps.fill" @input="updateTextProperty('fill', selectedProps.fill)" class="w-7 h-7 rounded-lg bg-transparent border border-slate-300 dark:border-slate-700 cursor-pointer shrink-0">
                            <div class="min-w-0">
                                <div class="text-[10px] font-mono font-bold text-cyan-600 dark:text-cyan-400 truncate" x-text="cmykLabel(selectedProps.fill).short"></div>
                                <div class="text-[9px] font-mono text-slate-400 uppercase" x-text="selectedProps.fill"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct CMYK Inputs for Text -->
                    <div class="grid grid-cols-4 gap-1 p-1.5 rounded-xl bg-slate-100/80 dark:bg-slate-950 border border-slate-200 dark:border-slate-800" x-data="{ get cm(){ return cmykLabel(selectedProps?.fill || '#FFFFFF'); } }">
                        <label class="text-center">
                            <span class="block text-[8px] font-black text-cyan-600 dark:text-cyan-400">C%</span>
                            <input type="number" min="0" max="100" :value="cm.c" @change="updateTextProperty('fill', window.cdCmykToHex($event.target.value, cm.m, cm.y, cm.k)); selectedProps.fill = window.cdCmykToHex($event.target.value, cm.m, cm.y, cm.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded py-0.5 text-slate-900 dark:text-white">
                        </label>
                        <label class="text-center">
                            <span class="block text-[8px] font-black text-pink-600 dark:text-pink-400">M%</span>
                            <input type="number" min="0" max="100" :value="cm.m" @change="updateTextProperty('fill', window.cdCmykToHex(cm.c, $event.target.value, cm.y, cm.k)); selectedProps.fill = window.cdCmykToHex(cm.c, $event.target.value, cm.y, cm.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded py-0.5 text-slate-900 dark:text-white">
                        </label>
                        <label class="text-center">
                            <span class="block text-[8px] font-black text-amber-500">Y%</span>
                            <input type="number" min="0" max="100" :value="cm.y" @change="updateTextProperty('fill', window.cdCmykToHex(cm.c, cm.m, $event.target.value, cm.k)); selectedProps.fill = window.cdCmykToHex(cm.c, cm.m, $event.target.value, cm.k)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded py-0.5 text-slate-900 dark:text-white">
                        </label>
                        <label class="text-center">
                            <span class="block text-[8px] font-black text-slate-500 dark:text-slate-400">K%</span>
                            <input type="number" min="0" max="100" :value="cm.k" @change="updateTextProperty('fill', window.cdCmykToHex(cm.c, cm.m, cm.y, $event.target.value)); selectedProps.fill = window.cdCmykToHex(cm.c, cm.m, cm.y, $event.target.value)" class="w-full text-center text-[10px] font-mono font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded py-0.5 text-slate-900 dark:text-white">
                        </label>
                    </div>
                </div>
            </div>
        </template>

        <!-- SHAPE SPECIFIC CONTROLS -->
        <template x-if="selectedProps.type === 'shape'">
            <div class="space-y-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">Fill Color (CMYK)</label>
                        <div class="flex items-center gap-1.5">
                            <input type="color" x-model="selectedProps.fill" @input="updateShapeProperty('fill', selectedProps.fill)" class="w-7 h-7 rounded-lg bg-transparent border border-slate-300 dark:border-slate-700 cursor-pointer shrink-0">
                            <div class="min-w-0">
                                <div class="text-[9px] font-mono font-bold text-cyan-600 dark:text-cyan-400 truncate" x-text="cmykLabel(selectedProps.fill).short"></div>
                                <div class="text-[9px] font-mono text-slate-400 uppercase" x-text="selectedProps.fill"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">Stroke Width</label>
                        <input type="number" min="0" max="20" x-model="selectedProps.strokeWidth" @input="updateShapeProperty('strokeWidth', selectedProps.strokeWidth)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium">
                    </div>
                </div>
            </div>
        </template>

        <!-- SIZE & POSITION INPUTS -->
        <div class="space-y-3 pb-3 border-b border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Dimensions & Sizing</span>
                <!-- Aspect Ratio Lock / Unlock Toggle Button -->
                <button type="button" @click="toggleAspectLock()" class="flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black transition border shadow-sm" :class="aspectRatioLocked ? 'bg-violet-500/10 dark:bg-violet-600/20 text-violet-700 dark:text-violet-300 border-violet-500/40' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/40'">
                    <span x-show="aspectRatioLocked">🔒 Locked</span>
                    <span x-show="!aspectRatioLocked">🔓 Freeform</span>
                </button>
            </div>
            
            <!-- Width & Height Inputs -->
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="flex items-center justify-between text-[10px] text-slate-500 dark:text-slate-400 mb-0.5">
                        <span class="font-bold">Width (px)</span>
                        <span class="font-mono text-slate-400" x-text="selectedProps ? selectedProps.width : ''"></span>
                    </div>
                    <input type="number" min="10" max="1000" x-model.number="selectedProps.width" @input="updateWidth(selectedProps.width)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium focus:border-violet-500">
                </div>
                <div>
                    <div class="flex items-center justify-between text-[10px] text-slate-500 dark:text-slate-400 mb-0.5">
                        <span class="font-bold">Height (px)</span>
                        <span class="font-mono text-slate-400" x-text="selectedProps ? selectedProps.height : ''"></span>
                    </div>
                    <input type="number" min="10" max="1000" x-model.number="selectedProps.height" @input="updateHeight(selectedProps.height)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium focus:border-violet-500">
                </div>
            </div>

            <!-- Range Sliders for Instant Drag Sizing -->
            <div class="space-y-1.5 pt-0.5">
                <div>
                    <div class="flex items-center justify-between text-[9px] text-slate-500 dark:text-slate-400 font-medium">
                        <span>Width Drag Slider</span>
                        <span class="font-mono" x-text="(selectedProps ? selectedProps.width : 0) + 'px'"></span>
                    </div>
                    <input type="range" min="20" max="420" step="2" x-model.number="selectedProps.width" @input="updateWidth(selectedProps.width)" class="w-full accent-violet-600 cursor-pointer h-1.5 bg-slate-200 dark:bg-slate-800 rounded">
                </div>
                <div>
                    <div class="flex items-center justify-between text-[9px] text-slate-500 dark:text-slate-400 font-medium">
                        <span>Height Drag Slider</span>
                        <span class="font-mono" x-text="(selectedProps ? selectedProps.height : 0) + 'px'"></span>
                    </div>
                    <input type="range" min="20" max="500" step="2" x-model.number="selectedProps.height" @input="updateHeight(selectedProps.height)" class="w-full accent-violet-600 cursor-pointer h-1.5 bg-slate-200 dark:bg-slate-800 rounded">
                </div>
            </div>

            <!-- Quick Presets -->
            <div class="pt-1">
                <div class="text-[9px] text-slate-500 dark:text-slate-400 uppercase font-black mb-1.5">Quick Scale & Fit Actions</div>
                <div class="grid grid-cols-3 gap-1.5 text-[10px]">
                    <button type="button" @click="scaleStep(1.15)" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 transition text-center font-bold shadow-sm">+15% Bigger</button>
                    <button type="button" @click="scaleStep(0.85)" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 transition text-center font-bold shadow-sm">-15% Smaller</button>
                    <button type="button" @click="centerArtwork()" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white transition text-center font-bold shadow-sm">🎯 Center</button>
                    <button type="button" @click="fitWidth()" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-cyan-500/40 text-cyan-700 dark:text-cyan-300 transition text-center font-bold shadow-sm">Fit Width</button>
                    <button type="button" @click="fitHeight()" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-cyan-500/40 text-cyan-700 dark:text-cyan-300 transition text-center font-bold shadow-sm">Fit Height</button>
                    <button type="button" @click="fitPrintArea()" class="py-1 px-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-violet-500/40 text-violet-700 dark:text-violet-300 transition text-center font-bold shadow-sm">Fit All Area</button>
                    <button type="button" @click="resetAspectRatio()" class="py-1.5 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-emerald-500/40 text-emerald-700 dark:text-emerald-300 transition text-center font-bold col-span-3 shadow-sm" title="Restore natural 1:1 proportions">↺ Reset Proportions (1:1)</button>
                </div>
            </div>

            <!-- Position X & Y -->
            <div class="grid grid-cols-2 gap-2 pt-1">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-0.5">Position X</label>
                    <input type="number" x-model.number="selectedProps.left" @input="updateLeft(selectedProps.left)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 mb-0.5">Position Y</label>
                    <input type="number" x-model.number="selectedProps.top" @input="updateTop(selectedProps.top)" class="w-full px-2 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white font-medium">
                </div>
            </div>
        </div>

        <!-- ROTATION & OPACITY CONTROLS -->
        <div class="space-y-3 pb-3 border-b border-slate-200 dark:border-slate-800">
            <div>
                <div class="flex items-center justify-between text-xs text-slate-600 dark:text-slate-400 mb-1">
                    <span class="font-bold">Rotation</span>
                    <div class="flex items-center gap-1">
                        <input type="number" min="0" max="360" x-model="selectedProps.angle" @input="updateAngle(selectedProps.angle)" class="w-12 px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-[11px] text-right font-medium">
                        <span class="text-[11px] text-slate-400">°</span>
                    </div>
                </div>
                <input type="range" min="0" max="360" step="1" x-model="selectedProps.angle" @input="updateAngle(selectedProps.angle)" class="w-full accent-violet-600 cursor-pointer h-1.5 bg-slate-200 dark:bg-slate-800 rounded">
            </div>

            <div>
                <div class="flex items-center justify-between text-xs text-slate-600 dark:text-slate-400 mb-1">
                    <span class="font-bold">Opacity</span>
                    <div class="flex items-center gap-1">
                        <input type="number" min="10" max="100" x-model="selectedProps.opacity" @input="updateOpacity(selectedProps.opacity)" class="w-12 px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-[11px] text-right font-medium">
                        <span class="text-[11px] text-slate-400">%</span>
                    </div>
                </div>
                <input type="range" min="10" max="100" step="5" x-model="selectedProps.opacity" @input="updateOpacity(selectedProps.opacity)" class="w-full accent-violet-600 cursor-pointer h-1.5 bg-slate-200 dark:bg-slate-800 rounded">
            </div>
        </div>

        <!-- QUICK ALIGNMENT -->
        <div class="space-y-2 pb-3 border-b border-slate-200 dark:border-slate-800">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase">Alignment</div>
            <div class="grid grid-cols-3 gap-1.5 text-xs">
                <button type="button" @click="align('center_h')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Center H</button>
                <button type="button" @click="align('center_v')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Center V</button>
                <button type="button" @click="align('left')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Left</button>
                <button type="button" @click="align('right')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Right</button>
                <button type="button" @click="align('top')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Top</button>
                <button type="button" @click="align('bottom')" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Bottom</button>
            </div>
        </div>

        <!-- LAYER ORDERING -->
        <div class="space-y-2">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase">Layer Stacking</div>
            <div class="grid grid-cols-2 gap-1.5 text-xs">
                <button type="button" @click="bringForward()" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Bring Forward</button>
                <button type="button" @click="sendBackward()" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Send Backward</button>
                <button type="button" @click="bringToFront()" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Bring to Front</button>
                <button type="button" @click="sendToBack()" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-950 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold transition shadow-sm">Send to Back</button>
            </div>
        </div>

    </div>
</template>

<!-- WHEN NOTHING IS SELECTED -->
<template x-if="!selectedProps">
    <div class="space-y-4 text-xs text-slate-500 dark:text-slate-400">
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2 text-center shadow-sm">
            <div class="w-10 h-10 mx-auto rounded-xl bg-violet-500/10 text-violet-600 dark:text-violet-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
            </div>
            <div class="font-bold text-slate-900 dark:text-white">Select Any Element</div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                Click on any graphic, typography, or shape on the canvas to adjust dimensions, alignment, layers, or styling.
            </p>
        </div>

        <!-- Garment Spec Summary -->
        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2 shadow-sm">
            <div class="font-bold text-slate-900 dark:text-white text-[11px] uppercase tracking-wider">Garment Specifications</div>
            <ul class="space-y-1.5 text-[11px]">
                <li class="flex justify-between"><span>Fabric:</span> <strong class="text-slate-800 dark:text-slate-200">100% Combed Cotton</strong></li>
                <li class="flex justify-between"><span>Weight:</span> <strong class="text-slate-800 dark:text-slate-200">220 GSM Heavyweight</strong></li>
                <li class="flex justify-between"><span>Print Method:</span> <strong class="text-violet-600 dark:text-violet-400 font-bold">DTF & Screen Ready</strong></li>
                <li class="flex justify-between"><span>Print Zone:</span> <strong class="text-slate-800 dark:text-slate-200">12" x 16" (Front/Back)</strong></li>
            </ul>
        </div>

        <!-- Direct Campus Order Card -->
        <div class="p-3.5 rounded-2xl bg-white dark:bg-slate-900 border border-emerald-500/30 space-y-3 shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Direct Production Order
                </span>
                <span class="text-xs font-black text-cyan-600 dark:text-cyan-300" x-text="costCalculation ? '৳' + costCalculation.unit_price + '/pc' : '৳450 - ৳650'"></span>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-600 dark:text-slate-400">
                <span>Garment:</span>
                <strong class="text-slate-800 dark:text-slate-200 capitalize font-bold" x-text="garmentType + ' (' + garmentSize + ')'"></strong>
            </div>
            <div class="flex items-center justify-between gap-2">
                <label class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">Order Quantity:</label>
                <div class="flex items-center gap-1">
                    <input type="number" min="1" max="500" x-model.number="costQty" class="w-16 px-2 py-1 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs text-slate-900 dark:text-white text-center font-bold">
                    <span class="text-[10px] text-slate-500 font-semibold">pcs</span>
                </div>
            </div>
            <button type="button" @click="proceedToOrder(costQty)" :disabled="ordering || saving" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white font-bold text-xs shadow-md shadow-emerald-500/25 transition flex items-center justify-center gap-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span x-show="!ordering">Order This Design &rarr;</span>
                <span x-show="ordering">Preparing Checkout...</span>
            </button>
        </div>
    </div>
</template>
