<!-- TAB 1: UPLOAD IMAGE -->
<div x-show="activeSidebarTab === 'upload'" class="space-y-4">
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Upload Custom Image</h3>
        
        <!-- Drag & Drop Zone -->
        <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="handleDrop($event)"
            :class="dragOver ? 'border-violet-500 bg-violet-500/10' : 'border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/60 hover:border-violet-400 dark:hover:border-slate-600'"
            class="border-2 border-dashed rounded-2xl p-5 text-center cursor-pointer transition flex flex-col items-center justify-center gap-2 group">
            
            <input type="file" id="file-uploader" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" @change="handleFileSelect($event)" class="hidden">
            
            <label for="file-uploader" class="cursor-pointer flex flex-col items-center gap-2 w-full">
                <div class="w-12 h-12 rounded-2xl bg-violet-500/10 dark:bg-violet-500/20 text-violet-600 dark:text-violet-400 flex items-center justify-center transition group-hover:scale-110 shadow-sm">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-800 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-300 transition">Click to Browse File</span>
                <span class="text-[11px] text-slate-500 dark:text-slate-400">or Drag and drop image here</span>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">PNG, JPG, WEBP, SVG (Max 15MB)</span>
            </label>
        </div>
    </div>

    <!-- AI Studio Shortcut -->
    <div class="p-3.5 rounded-2xl bg-gradient-to-r from-violet-500/10 to-indigo-500/10 dark:from-violet-950/50 dark:to-indigo-950/50 border border-violet-500/30 flex items-center justify-between">
        <div>
            <div class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                <span>✨ AI Design Studio</span>
            </div>
            <div class="text-[10px] text-slate-500 dark:text-slate-400">Generate custom campus art</div>
        </div>
        <a href="{{ route('ai-studio.index') }}" class="px-3 py-1 rounded-xl bg-violet-600 hover:bg-violet-500 text-xs font-bold text-white shadow-sm transition">
            Open AI
        </a>
    </div>

    <!-- Curated Sample Graphics -->
    <div>
        <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-2">Sample Graphics (1-Click Insert)</div>
        <div class="grid grid-cols-3 gap-2">
            <template x-for="(sample, key) in sampleGraphics" :key="key">
                <button type="button" @click="insertGraphic(sample.svg)" class="p-2 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 hover:border-violet-500/50 flex flex-col items-center gap-1.5 transition group shadow-sm">
                    <img :src="sample.svg" :alt="sample.name" class="w-10 h-10 object-contain group-hover:scale-110 transition">
                    <span class="text-[9px] font-semibold text-slate-600 dark:text-slate-400 truncate w-full text-center" x-text="sample.name"></span>
                </button>
            </template>
        </div>
    </div>
</div>

<!-- TAB 2: TEXT TYPOGRAPHY -->
<div x-show="activeSidebarTab === 'text'" class="space-y-4">
    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Add Typography</h3>
    
    <div class="space-y-2">
        <button type="button" @click="addText('heading')" class="w-full p-3 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-left transition flex items-center justify-between group shadow-sm">
            <div>
                <div class="text-lg font-black text-slate-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-300 font-display">Add Heading</div>
                <div class="text-[10px] text-slate-500">Bold statement text (48px)</div>
            </div>
            <span class="w-6 h-6 rounded-lg bg-violet-600/10 text-violet-600 dark:text-violet-400 font-bold flex items-center justify-center text-sm group-hover:bg-violet-600 group-hover:text-white transition">+</span>
        </button>

        <button type="button" @click="addText('subheading')" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-left transition flex items-center justify-between group shadow-sm">
            <div>
                <div class="text-sm font-bold text-slate-800 dark:text-slate-200 group-hover:text-violet-600 dark:group-hover:text-violet-300">Add Subheading</div>
                <div class="text-[10px] text-slate-500">Department / Event tag (28px)</div>
            </div>
            <span class="w-6 h-6 rounded-lg bg-violet-600/10 text-violet-600 dark:text-violet-400 font-bold flex items-center justify-center text-sm group-hover:bg-violet-600 group-hover:text-white transition">+</span>
        </button>

        <button type="button" @click="addText('body')" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-left transition flex items-center justify-between group shadow-sm">
            <div>
                <div class="text-xs font-semibold text-slate-700 dark:text-slate-300 group-hover:text-violet-600 dark:group-hover:text-violet-300">Add Body Text</div>
                <div class="text-[10px] text-slate-500">Motto / Details (20px)</div>
            </div>
            <span class="w-6 h-6 rounded-lg bg-violet-600/10 text-violet-600 dark:text-violet-400 font-bold flex items-center justify-center text-sm group-hover:bg-violet-600 group-hover:text-white transition">+</span>
        </button>
    </div>

    <div class="p-3.5 rounded-xl bg-violet-500/10 dark:bg-slate-950 border border-violet-500/20 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-400 flex items-start gap-2">
        <span class="text-base">💡</span>
        <div class="text-[11px] leading-relaxed">
            <strong>Pro Tip:</strong> Double-click any text on the garment to edit inline, or format font, size and color in the Properties panel.
        </div>
    </div>
</div>

<!-- TAB 3: SHAPES -->
<div x-show="activeSidebarTab === 'shapes'" class="space-y-4">
    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Insert Shapes & Badges</h3>
    <div class="grid grid-cols-2 gap-2">
        <button type="button" @click="addShape('rect')" class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 flex flex-col items-center gap-2 transition group shadow-sm">
            <div class="w-10 h-7 rounded bg-violet-600 group-hover:scale-110 transition shadow-sm"></div>
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Rectangle</span>
        </button>

        <button type="button" @click="addShape('circle')" class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 flex flex-col items-center gap-2 transition group shadow-sm">
            <div class="w-8 h-8 rounded-full bg-cyan-500 group-hover:scale-110 transition shadow-sm"></div>
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Circle</span>
        </button>

        <button type="button" @click="addShape('triangle')" class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 flex flex-col items-center gap-2 transition group shadow-sm">
            <div class="w-0 h-0 border-l-[16px] border-l-transparent border-r-[16px] border-r-transparent border-b-[28px] border-b-amber-500 group-hover:scale-110 transition"></div>
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Triangle</span>
        </button>

        <button type="button" @click="addShape('star')" class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 flex flex-col items-center gap-2 transition group shadow-sm">
            <svg class="w-8 h-8 text-yellow-400 group-hover:scale-110 transition drop-shadow" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Star Badge</span>
        </button>

        <button type="button" @click="addShape('line')" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 flex flex-col items-center gap-2 transition group col-span-2 shadow-sm">
            <div class="w-28 h-1.5 bg-slate-400 dark:bg-slate-300 rounded group-hover:scale-105 transition"></div>
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Divider Line</span>
        </button>
    </div>
</div>

<!-- TAB 4: TEMPLATES (100+ Editable Pro Templates) -->
<div x-show="activeSidebarTab === 'templates'" class="space-y-3" x-data="{ tplFilter: 'current', tplSearch: '' }">
    <div class="flex items-center justify-between">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pro Merch Templates</h3>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-violet-500/15 text-violet-600 dark:text-violet-300" x-text="(templateCatalog || []).length + ' Designs'"></span>
    </div>

    <!-- Filter Pills & Search -->
    <div class="flex items-center gap-1.5">
        <button type="button" @click="tplFilter = 'current'" :class="tplFilter === 'current' ? 'bg-violet-600 text-white font-black shadow-sm' : 'bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400'" class="flex-1 py-1.5 px-2 rounded-xl text-[10px] transition capitalize" x-text="'This ' + garmentType + ' (20)'"></button>
        <button type="button" @click="tplFilter = 'all'" :class="tplFilter === 'all' ? 'bg-violet-600 text-white font-black shadow-sm' : 'bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400'" class="flex-1 py-1.5 px-2 rounded-xl text-[10px] transition">All Products (100)</button>
    </div>

    <input type="text" x-model="tplSearch" placeholder="Search template, club, sport..." class="w-full px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-violet-500">

    <div class="space-y-2">
        <template x-for="tpl in (templateCatalog || []).filter(t => (tplFilter === 'all' || t.product_type === garmentType) && (!tplSearch || (t.name + ' ' + t.subtitle + ' ' + t.category_tag).toLowerCase().includes(tplSearch.toLowerCase())))" :key="tpl.id">
            <button type="button" @click="applyRichTemplate(tpl)" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 hover:border-violet-500/50 text-left transition flex items-center gap-3 group shadow-sm">
                <div class="w-11 h-11 rounded-xl p-1.5 border border-slate-200 dark:border-slate-700 shrink-0 flex items-center justify-center shadow-inner"
                     :style="`background: linear-gradient(135deg, ${tpl.color_primary}, ${tpl.color_secondary});`">
                    <img :src="tpl.crest_svg" :alt="tpl.name" class="w-full h-full object-contain drop-shadow">
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-300 transition truncate" x-text="tpl.name"></span>
                    </div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate" x-text="tpl.subtitle"></div>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-violet-500/10 text-violet-600 dark:text-violet-300 uppercase" x-text="tpl.product_type"></span>
                        <span class="text-[9px] text-slate-400 truncate" x-text="tpl.category_tag"></span>
                    </div>
                </div>
                <span class="w-5 h-5 rounded-full border border-white/40 shrink-0 shadow-sm" :style="`background: linear-gradient(135deg, ${tpl.color_primary}, ${tpl.color_secondary});`"></span>
            </button>
        </template>
    </div>
</div>

<!-- TAB 5: LAYERS -->
<div x-show="activeSidebarTab === 'layers'" class="space-y-3">
    @include('editor.partials.layers-content')
</div>
