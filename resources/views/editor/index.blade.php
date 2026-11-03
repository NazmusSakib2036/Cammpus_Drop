@extends('layouts.app')

@section('title', '2D Design Studio & T-Shirt Editor — CampusDrop')

@push('styles')
<style>
    /* Custom Styling for Canvas Area */
    .mockup-container {
        position: relative;
        width: 620px;
        height: 680px;
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease-out;
    }

    .printable-boundary {
        position: absolute;
        border: 2px dashed rgba(167, 139, 250, 0.55);
        border-radius: 8px;
        pointer-events: none;
        z-index: 10;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .printable-boundary.boundary-warning {
        border-color: rgba(244, 63, 94, 0.95);
        box-shadow: 0 0 18px rgba(244, 63, 94, 0.35);
    }

    .canvas-container {
        position: absolute !important;
        z-index: 15 !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
</style>
@endpush

@section('content')
<!-- Fabric.js Library Check -->
<script>
    if (typeof window.fabric === 'undefined') {
        document.write('<script src="{{ asset("js/fabric.min.js") }}"><\/script>');
    }
</script>

<div class="h-[calc(100vh-65px)] bg-slate-950 flex flex-col overflow-hidden text-slate-100" x-data="editorApp()">
    
    <!-- ======================================================== -->
    <!-- 1. TOP TOOLBAR -->
    <!-- ======================================================== -->
    <header class="h-14 bg-slate-900 border-b border-slate-800 px-4 flex items-center justify-between shrink-0 z-30">
        <!-- Left: Back & Project Title -->
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Back to Catalog">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            
            <div class="h-5 w-px bg-slate-800"></div>

            <div class="flex items-center gap-2">
                <input type="text" x-model="designTitle" class="bg-transparent border border-transparent hover:border-slate-700 focus:border-violet-500 rounded-lg px-2 py-1 text-sm font-bold text-white focus:outline-none transition w-48 sm:w-64" placeholder="Untitled Campus Design">
                <span class="hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30">
                    2D Print Studio
                </span>
            </div>
        </div>

        <!-- Center: Undo / Redo / History Controls -->
        <div class="flex items-center gap-1 bg-slate-950 p-1 rounded-xl border border-slate-800">
            <button type="button" @click="undo()" :disabled="!canUndo" title="Undo (Ctrl+Z)" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 disabled:opacity-30 disabled:pointer-events-none transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
            </button>
            <button type="button" @click="redo()" :disabled="!canRedo" title="Redo (Ctrl+Y)" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 disabled:opacity-30 disabled:pointer-events-none transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
            </button>
            <div class="h-4 w-px bg-slate-800 my-auto"></div>
            <button type="button" @click="resetDesign()" title="Clear Canvas" class="px-2 py-1 text-xs text-slate-400 hover:text-rose-400 transition">
                Reset
            </button>
        </div>

        <!-- Right: Actions (Save, 3D Preview, Cost Checker, Export) -->
        <div class="flex items-center gap-2">
            <!-- Cost Checker Trigger -->
            <button type="button" @click="openCostModal()" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 border border-slate-700 transition">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>Print Cost</span>
            </button>

            <!-- 3D Preview Trigger -->
            <button type="button" @click="open3DPreview()" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-cyan-600/20 hover:bg-cyan-600 border border-cyan-500/30 text-xs font-bold text-cyan-300 hover:text-white transition">
                <span class="px-1 py-0.2 rounded text-[9px] bg-cyan-500 text-slate-950 font-black">3D</span>
                <span>Preview</span>
            </button>

            <!-- Save Design -->
            <button type="button" @click="saveDesign()" :disabled="saving" class="flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-white border border-slate-700 transition">
                <span x-show="!saving">💾 Save</span>
                <span x-show="saving">Saving...</span>
            </button>

            <!-- Export Dropdown -->
            <div class="relative" x-data="{ exportOpen: false }">
                <button type="button" @click="exportOpen = !exportOpen" class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-xs font-bold text-white shadow-md shadow-violet-600/30 transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export / Download</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="exportOpen" @click.outside="exportOpen = false" x-transition class="absolute right-0 mt-2 w-72 rounded-2xl bg-slate-900 border border-slate-800 shadow-2xl py-2.5 z-50 text-xs divide-y divide-slate-800/70">
                    <div class="px-2 pb-2">
                        <!-- Primary Combined Mockup (Front + Back) -->
                        <button type="button" @click="exportCombinedMockup(); exportOpen = false" class="w-full text-left p-2.5 rounded-xl bg-gradient-to-r from-violet-600/25 to-indigo-600/25 hover:from-violet-600/35 hover:to-indigo-600/35 border border-violet-500/40 text-white flex items-center justify-between group transition">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-violet-600 flex items-center justify-center text-white font-extrabold text-[11px] shadow-sm">2-in-1</div>
                                <div>
                                    <div class="font-bold text-violet-200 group-hover:text-white flex items-center gap-1.5">
                                        Front & Back Merged Mockup
                                        <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-violet-500/40 text-violet-200 font-extrabold uppercase">Top</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400">1 single image with both views</div>
                                </div>
                            </div>
                        </button>
                    </div>

                    <div class="px-2 py-1.5 space-y-1">
                        <!-- Individual Front Mockup -->
                        <button type="button" @click="exportMockupPNG('front'); exportOpen = false" class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-violet-400"></span>
                                Front View Mockup
                            </span>
                            <span class="text-[10px] text-slate-400">PNG</span>
                        </button>

                        <!-- Individual Back Mockup -->
                        <button type="button" @click="exportMockupPNG('back'); exportOpen = false" class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                Back View Mockup
                            </span>
                            <span class="text-[10px] text-slate-400">PNG</span>
                        </button>

                        <!-- Download Both Views -->
                        <button type="button" @click="exportBothSeparateMockups(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between transition">
                            <span class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                                Download Both Views (2 Files)
                            </span>
                            <span class="text-[10px] text-cyan-400">Separate</span>
                        </button>
                    </div>

                    <div class="px-2 pt-1.5 space-y-1">
                        <!-- Print File -->
                        <button type="button" @click="exportPrintPNG(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between transition">
                            <span>Print-Ready Transparent Artwork</span>
                            <span class="text-[10px] text-emerald-400 font-semibold">300 DPI</span>
                        </button>

                        <!-- JSON Project -->
                        <button type="button" @click="exportJSON(); exportOpen = false" class="w-full text-left px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white flex items-center justify-between transition">
                            <span>Editable Project JSON</span>
                            <span class="text-[10px] text-violet-400 font-semibold">.json</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Direct Order Now Button -->
            <button type="button" @click="proceedToOrder()" :disabled="ordering || saving" class="flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 hover:from-emerald-500 hover:to-cyan-500 text-xs font-black text-white shadow-lg shadow-emerald-600/30 transition transform hover:-translate-y-0.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span x-show="!ordering">Order Now</span>
                <span x-show="ordering">Preparing...</span>
            </button>
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- 2. MAIN 3-PANEL STUDIO BODY -->
    <!-- ======================================================== -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- LEFT: TOOLBAR & ASSET DRAWER -->
        <div class="w-80 bg-slate-900 border-r border-slate-800 flex flex-col shrink-0">
            <!-- Sidebar Tab Navigation -->
            <div class="grid grid-cols-5 p-1.5 bg-slate-950 border-b border-slate-800 text-[11px] font-semibold text-slate-400">
                <button type="button" @click="activeSidebarTab = 'upload'" :class="activeSidebarTab === 'upload' ? 'bg-violet-600 text-white rounded-lg shadow' : 'hover:text-white'" class="py-2 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Upload</span>
                </button>
                <button type="button" @click="activeSidebarTab = 'text'" :class="activeSidebarTab === 'text' ? 'bg-violet-600 text-white rounded-lg shadow' : 'hover:text-white'" class="py-2 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                    <span>Text</span>
                </button>
                <button type="button" @click="activeSidebarTab = 'shapes'" :class="activeSidebarTab === 'shapes' ? 'bg-violet-600 text-white rounded-lg shadow' : 'hover:text-white'" class="py-2 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    <span>Shapes</span>
                </button>
                <button type="button" @click="activeSidebarTab = 'templates'" :class="activeSidebarTab === 'templates' ? 'bg-violet-600 text-white rounded-lg shadow' : 'hover:text-white'" class="py-2 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Themes</span>
                </button>
                <button type="button" @click="activeSidebarTab = 'layers'" :class="activeSidebarTab === 'layers' ? 'bg-violet-600 text-white rounded-lg shadow' : 'hover:text-white'" class="py-2 flex flex-col items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                    <span>Layers</span>
                </button>
            </div>

            <!-- Tab Content Body -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                
                <!-- TAB 1: UPLOAD IMAGE -->
                <div x-show="activeSidebarTab === 'upload'" class="space-y-4">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Upload Custom Image</h3>
                        
                        <!-- Drag & Drop Zone -->
                        <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="handleDrop($event)"
                            :class="dragOver ? 'border-violet-400 bg-violet-950/30' : 'border-slate-700 bg-slate-950/60 hover:border-slate-600'"
                            class="border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer transition flex flex-col items-center justify-center gap-2 group">
                            
                            <input type="file" id="file-uploader" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" @change="handleFileSelect($event)" class="hidden">
                            
                            <label for="file-uploader" class="cursor-pointer flex flex-col items-center gap-2">
                                <div class="w-12 h-12 rounded-full bg-violet-500/10 group-hover:bg-violet-500/20 text-violet-400 flex items-center justify-center transition">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                </div>
                                <span class="text-xs font-bold text-white group-hover:text-violet-300 transition">Click to Browse File</span>
                                <span class="text-[11px] text-slate-400">or Drag and drop image here</span>
                                <span class="text-[10px] text-slate-500">PNG, JPG, WEBP, SVG (Max 15MB)</span>
                            </label>
                        </div>
                    </div>

                    <!-- AI Studio Shortcut -->
                    <div class="p-3.5 rounded-2xl bg-gradient-to-r from-violet-950/50 to-indigo-950/50 border border-violet-500/30 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-white flex items-center gap-1.5">
                                <span>✨ AI Design Studio</span>
                            </div>
                            <div class="text-[10px] text-slate-400">Generate custom campus art</div>
                        </div>
                        <a href="{{ route('ai-studio.index') }}" class="px-2.5 py-1 rounded-lg bg-violet-600 hover:bg-violet-500 text-xs font-bold text-white transition">
                            Open AI
                        </a>
                    </div>

                    <!-- Curated Sample Graphics -->
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 mb-2">Sample Graphics (1-Click Insert)</div>
                        <div class="grid grid-cols-3 gap-2">
                            <template x-for="(sample, key) in sampleGraphics" :key="key">
                                <button type="button" @click="insertGraphic(sample.svg)" class="p-2 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 hover:border-violet-500/50 flex flex-col items-center gap-1.5 transition group">
                                    <img :src="sample.svg" :alt="sample.name" class="w-10 h-10 object-contain group-hover:scale-105 transition">
                                    <span class="text-[9px] text-slate-400 truncate w-full text-center" x-text="sample.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: TEXT TYPOGRAPHY -->
                <div x-show="activeSidebarTab === 'text'" class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Add Typography</h3>
                    
                    <div class="space-y-2">
                        <button type="button" @click="addText('heading')" class="w-full p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 text-left transition flex items-center justify-between group">
                            <div>
                                <div class="text-lg font-black text-white group-hover:text-violet-300 font-display">Add Heading</div>
                                <div class="text-[10px] text-slate-500">Bold statement text (48px)</div>
                            </div>
                            <span class="text-xs text-violet-400 font-bold">+</span>
                        </button>

                        <button type="button" @click="addText('subheading')" class="w-full p-2.5 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 text-left transition flex items-center justify-between group">
                            <div>
                                <div class="text-sm font-bold text-slate-200 group-hover:text-violet-300">Add Subheading</div>
                                <div class="text-[10px] text-slate-500">Department / Event tag (28px)</div>
                            </div>
                            <span class="text-xs text-violet-400 font-bold">+</span>
                        </button>

                        <button type="button" @click="addText('body')" class="w-full p-2.5 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 text-left transition flex items-center justify-between group">
                            <div>
                                <div class="text-xs text-slate-300 group-hover:text-violet-300">Add Body Text</div>
                                <div class="text-[10px] text-slate-500">Motto / Details (20px)</div>
                            </div>
                            <span class="text-xs text-violet-400 font-bold">+</span>
                        </button>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 text-xs text-slate-400">
                        💡 <em>Tip: Double-click any text on the T-shirt to edit directly on canvas, or adjust formatting in the right properties panel.</em>
                    </div>
                </div>

                <!-- TAB 3: SHAPES -->
                <div x-show="activeSidebarTab === 'shapes'" class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Insert Shapes & Badges</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="addShape('rect')" class="p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 flex flex-col items-center gap-2 transition group">
                            <div class="w-10 h-7 rounded bg-violet-600 group-hover:scale-105 transition"></div>
                            <span class="text-xs font-semibold text-slate-300">Rectangle</span>
                        </button>

                        <button type="button" @click="addShape('circle')" class="p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 flex flex-col items-center gap-2 transition group">
                            <div class="w-8 h-8 rounded-full bg-cyan-500 group-hover:scale-105 transition"></div>
                            <span class="text-xs font-semibold text-slate-300">Circle</span>
                        </button>

                        <button type="button" @click="addShape('triangle')" class="p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 flex flex-col items-center gap-2 transition group">
                            <div class="w-0 h-0 border-l-[16px] border-l-transparent border-r-[16px] border-r-transparent border-b-[28px] border-b-amber-500 group-hover:scale-105 transition"></div>
                            <span class="text-xs font-semibold text-slate-300">Triangle</span>
                        </button>

                        <button type="button" @click="addShape('star')" class="p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 flex flex-col items-center gap-2 transition group">
                            <svg class="w-8 h-8 text-yellow-400 group-hover:scale-105 transition" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-xs font-semibold text-slate-300">Star Badge</span>
                        </button>

                        <button type="button" @click="addShape('line')" class="p-3 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 flex flex-col items-center gap-2 transition group col-span-2">
                            <div class="w-24 h-1.5 bg-slate-300 rounded group-hover:scale-105 transition"></div>
                            <span class="text-xs font-semibold text-slate-300">Divider Line</span>
                        </button>
                    </div>
                </div>

                <!-- TAB 4: TEMPLATES -->
                <div x-show="activeSidebarTab === 'templates'" class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Ready Campus Themes</h3>
                    
                    <div class="space-y-2">
                        <template x-for="(theme, key) in readyThemes" :key="key">
                            <button type="button" @click="applyTemplate(key)" class="w-full p-2.5 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-800 hover:border-violet-500/50 text-left transition flex items-center gap-3 group">
                                <div class="w-10 h-10 rounded-lg p-1 bg-slate-900 border border-slate-800 shrink-0 flex items-center justify-center">
                                    <img :src="theme.graphicSvg" :alt="theme.name" class="w-full h-full object-contain">
                                </div>
                                <div class="flex-1 truncate">
                                    <div class="text-xs font-bold text-white group-hover:text-violet-300 transition" x-text="theme.name"></div>
                                    <div class="text-[10px] text-slate-400 truncate" x-text="theme.subtitle"></div>
                                </div>
                                <span class="w-3.5 h-3.5 rounded-full border border-slate-600" :style="'background-color:' + theme.color"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- TAB 5: LAYERS -->
                <div x-show="activeSidebarTab === 'layers'" class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Canvas Layers</h3>
                        <span class="text-[11px] text-slate-500" x-text="layersList.length + ' objects'"></span>
                    </div>

                    <div class="space-y-1.5">
                        <template x-if="layersList.length === 0">
                            <div class="p-6 text-center text-xs text-slate-500">
                                No objects on canvas.<br>Add an image, text, or shape.
                            </div>
                        </template>

                        <template x-for="(layer, rIdx) in layersList" :key="rIdx">
                            <div class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2 truncate cursor-pointer flex-1" @click="selectLayer(rIdx)">
                                    <span class="text-slate-500 text-[10px] font-mono" x-text="'#' + (layersList.length - rIdx)"></span>
                                    <span class="font-semibold text-slate-200 truncate" x-text="layer.name"></span>
                                </div>

                                <div class="flex items-center gap-1">
                                    <!-- Visibility Toggle -->
                                    <button type="button" @click="toggleLayerVisibility(rIdx)" :class="layer.visible ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-400'" class="p-1 rounded hover:bg-slate-800 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <!-- Lock Toggle -->
                                    <button type="button" @click="toggleLayerLock(rIdx)" :class="layer.locked ? 'text-amber-400' : 'text-slate-400 hover:text-white'" class="p-1 rounded hover:bg-slate-800 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </button>
                                    <!-- Delete Layer -->
                                    <button type="button" @click="deleteLayer(rIdx)" class="p-1 rounded text-slate-500 hover:text-rose-400 hover:bg-rose-950/40 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

            </div>
        </div>

        <!-- CENTER: WORKSPACE & T-SHIRT MOCKUP -->
        <div class="flex-1 bg-slate-950 flex flex-col relative overflow-hidden bg-grid-pattern">
            
            <!-- Viewport Top Bar: Garment Silhouette, Front / Back Switcher & Fabric Color/Size -->
            <div class="h-12 border-b border-slate-800/80 px-4 sm:px-6 flex items-center justify-between shrink-0 bg-slate-900/60 backdrop-blur-md z-20 gap-2 overflow-x-auto">
                
                <!-- Garment Silhouette Selector -->
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-xs text-slate-400 font-semibold hidden md:inline">Garment:</span>
                    <select x-model="garmentType" @change="switchGarmentType(garmentType)" class="px-2.5 py-1 rounded-xl bg-slate-950 border border-slate-700 text-xs font-bold text-white focus:outline-none focus:border-violet-500 cursor-pointer">
                        <option value="jersey">🎽 Apex Pro Esports Jersey</option>
                        <option value="bag">👜 Campus Minimalist Tote (Bag)</option>
                        <option value="tshirt">👕 Quantum Boxy Heavy Cotton Tee</option>
                        <option value="hoodie">🧥 AeroDrop Heavyweight Hoodie</option>
                        <option value="cap">🧢 Heritage 6-Panel Snapback Cap</option>
                    </select>
                </div>

                <!-- Front / Back Switcher -->
                <div class="flex items-center gap-1 bg-slate-950 p-1 rounded-xl border border-slate-800 shrink-0">
                    <button type="button" @click="switchView('front')" :class="activeView === 'front' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-2.5 sm:px-3 py-1 rounded-lg text-xs transition">
                        Front
                    </button>
                    <button type="button" @click="switchView('back')" :class="activeView === 'back' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-2.5 sm:px-3 py-1 rounded-lg text-xs transition">
                        Back
                    </button>
                </div>

                <!-- Product Color Swatches & Custom Color Picker -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="text-xs text-slate-400 hidden lg:inline">Fabric Color:</span>
                    <div class="flex items-center gap-1.5">
                        <template x-for="c in colorOptions" :key="c.hex">
                            <button type="button" @click="setProductColor(c.hex)" :class="productColor.toLowerCase() === c.hex.toLowerCase() ? 'scale-110 ring-2 ring-violet-400 shadow-md' : 'opacity-80 hover:opacity-100'" class="w-6 h-6 rounded-full border border-slate-700 transition" :style="'background-color:' + c.hex" :title="c.name"></button>
                        </template>

                        <!-- Custom Color Picker Tool -->
                        <div class="relative flex items-center group ml-1" title="Pick Any Custom Fabric Color">
                            <label class="w-6 h-6 rounded-full border-2 border-slate-500 cursor-pointer overflow-hidden flex items-center justify-center p-0 shadow-md transition hover:scale-110 hover:border-violet-400 ring-1 ring-slate-800" :style="'background-color:' + productColor">
                                <input type="color" :value="productColor" @input="setProductColor($event.target.value)" class="opacity-0 w-0 h-0 absolute cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-white drop-shadow mix-blend-difference pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z"/>
                                </svg>
                            </label>
                            <span class="ml-1.5 text-[10px] font-mono text-cyan-400 uppercase tracking-wider hidden xl:inline" x-text="productColor"></span>
                        </div>
                    </div>
                </div>

                <!-- Fabric Grade Selector (Admin Controlled & Dynamic) -->
                <div class="flex items-center gap-1.5 shrink-0 bg-slate-950 px-2.5 py-1 rounded-xl border border-slate-800">
                    <span class="text-[11px] text-slate-400 font-semibold hidden xl:inline">Fabric:</span>
                    <select x-model="selectedFabricId" @change="onFabricSelect()" class="bg-transparent text-xs font-bold text-cyan-300 focus:outline-none cursor-pointer">
                        <template x-for="f in currentGarmentFabrics" :key="f.id">
                            <option :value="f.id" x-text="f.name + (f.additional_cost > 0 ? ' (+৳' + Math.round(f.additional_cost) + ')' : '')" class="bg-slate-900 text-white"></option>
                        </template>
                    </select>
                </div>

                <!-- Jersey Sublimation Pattern / Style (When Jersey is selected) -->
                <div x-show="garmentType === 'jersey'" class="flex items-center gap-2 shrink-0 bg-violet-950/40 px-2.5 py-1 rounded-xl border border-violet-500/30">
                    <span class="text-[11px] font-bold text-violet-300">Kit Style:</span>
                    <select x-model="jerseyPattern" class="bg-slate-950 px-2 py-0.5 rounded-lg border border-slate-700 text-[11px] font-semibold text-white focus:outline-none focus:border-cyan-400 cursor-pointer">
                        <option value="solid">Solid Minimal</option>
                        <option value="cyber_stripes">⚡ Speed Racing Stripes</option>
                        <option value="hex_mesh">🔷 Tech Hex Grid</option>
                        <option value="varsity_split">🌓 Split Two-Tone</option>
                        <option value="chevron_rise">🔺 Chevron Rise</option>
                    </select>
                    <!-- Accent Color for Pattern -->
                    <div class="flex items-center gap-1" title="Kit Accent Color">
                        <template x-for="ac in jerseyAccentColors" :key="ac">
                            <button type="button" @click="jerseyAccentColor = ac" :class="jerseyAccentColor === ac ? 'scale-125 ring-2 ring-white shadow' : 'opacity-70 hover:opacity-100'" class="w-3.5 h-3.5 rounded-full border border-slate-700 transition" :style="'background-color:' + ac"></button>
                        </template>
                    </div>
                </div>

                <!-- Garment Size Selector (Distinct from artwork size) -->
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-xs text-slate-400 hidden lg:inline">Garment Size:</span>
                    <select x-model="garmentSize" class="px-2 py-1 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-violet-500">
                        <option value="XS">XS (Chest 36")</option>
                        <option value="S">S (Chest 38")</option>
                        <option value="M">M (Chest 40")</option>
                        <option value="L">L (Chest 42")</option>
                        <option value="XL">XL (Chest 44")</option>
                        <option value="XXL">XXL (Chest 46")</option>
                    </select>
                </div>
            </div>

            <!-- Warning Banner: Artwork Outside Print Area -->
            <div x-show="!isWithinBounds" x-transition class="absolute top-14 left-6 right-6 z-30 p-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs flex items-center justify-between shadow-xl">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span><strong>Warning:</strong> Artwork elements extend outside the printable area! They will be clipped during production.</span>
                </div>
                <button type="button" @click="fitArtworkWithinBounds()" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-[11px] font-bold transition">
                    Auto-Fit Inside
                </button>
            </div>

            <!-- Center Mockup Stage -->
            <div class="flex-1 flex items-center justify-center p-6 overflow-auto">
                
                <!-- Mockup Wrapper (Scales with Zoom and Garment Class) -->
                <div class="mockup-container shadow-2xl" :class="'garment-' + garmentType" :style="'transform: scale(' + zoomLevel + ')'">
                    
                    <!-- 1. APEX PRO ESPORTS JERSEY SILHOUETTE -->
                    <template x-if="garmentType === 'jersey'">
                        <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="jerseyHexPattern" width="24" height="41.569" patternUnits="userSpaceOnUse" patternTransform="scale(0.8)">
                                    <path d="M12,0 L24,6.928 L24,20.785 L12,27.713 L0,20.785 L0,6.928 Z" fill="none" :stroke="jerseyAccentColor" stroke-width="1.2" opacity="0.35"/>
                                    <path d="M0,41.569 L12,34.641 L24,41.569" fill="none" :stroke="jerseyAccentColor" stroke-width="1.2" opacity="0.35"/>
                                </pattern>
                                <linearGradient id="jerseyShade" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                    <stop offset="60%" stop-color="#000000" stop-opacity="0" />
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.28" />
                                </linearGradient>
                                <linearGradient id="speedStripeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" :stop-color="jerseyAccentColor" stop-opacity="0.9" />
                                    <stop offset="100%" :stop-color="jerseyAccentColor" stop-opacity="0.1" />
                                </linearGradient>
                            </defs>

                            <!-- Jersey Body Silhouette (Curved Ergonomic Athletic Cut) -->
                            <path :fill="productColor" d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" stroke="#334155" stroke-width="2.5" />
                            <path fill="url(#jerseyShade)" d="M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z" />

                            <!-- Dynamic Jersey Sublimation Styles -->
                            <template x-if="jerseyPattern === 'cyber_stripes'">
                                <g fill="none" stroke-linecap="round">
                                    <path d="M100,160 L380,640" stroke="url(#speedStripeGrad)" stroke-width="42" opacity="0.85" />
                                    <path d="M150,140 L430,620" stroke="url(#speedStripeGrad)" stroke-width="16" opacity="0.6" />
                                    <path d="M60,200 L280,640" stroke="url(#speedStripeGrad)" stroke-width="10" opacity="0.4" />
                                </g>
                            </template>

                            <template x-if="jerseyPattern === 'hex_mesh'">
                                <rect x="175" y="125" width="270" height="520" fill="url(#jerseyHexPattern)" />
                            </template>

                            <template x-if="jerseyPattern === 'varsity_split'">
                                <path :fill="jerseyAccentColor" opacity="0.8" d="M310,122 L430,68 L578,140 L505,265 L445,230 L445,650 L310,650 Z" />
                            </template>

                            <template x-if="jerseyPattern === 'chevron_rise'">
                                <g fill="none" :stroke="jerseyAccentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" opacity="0.75">
                                    <polyline points="230,360 310,310 390,360" />
                                    <polyline points="220,440 310,385 400,440" />
                                    <polyline points="210,520 310,460 410,520" />
                                </g>
                            </template>

                            <!-- Raglan Sleeve Seam Flatlock Stitching -->
                            <path d="M190,68 C210,110 205,170 175,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />
                            <path d="M430,68 C410,110 415,170 445,230" fill="none" stroke="#64748B" stroke-width="2" stroke-dasharray="4 3" />

                            <!-- Side Ventilation Mesh Panels (Honeycomb Airflow) -->
                            <path d="M175,230 C195,260 200,320 200,650 L175,650 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="1.5" />
                            <path d="M445,230 C425,260 420,320 420,650 L445,650 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="1.5" />

                            <!-- Sleeve Cuffs with Contrast Varsity Trim -->
                            <line x1="42" y1="140" x2="115" y2="265" :stroke="jerseyAccentColor" stroke-width="6" stroke-linecap="round" />
                            <line x1="578" y1="140" x2="505" y2="265" :stroke="jerseyAccentColor" stroke-width="6" stroke-linecap="round" />

                            <!-- Authentic V-Neck Collar (Front) or High Athletic Collar (Back) -->
                            <template x-if="activeView === 'front'">
                                <g>
                                    <path d="M260,112 L360,112 L310,172 Z" fill="#0B132B" stroke="#64748B" stroke-width="2.5" />
                                    <path d="M264,112 L310,165 L356,112" :stroke="jerseyAccentColor" stroke-width="4.5" fill="none" stroke-linecap="round" />
                                    <path d="M272,112 L310,154 L348,112" stroke="#FFFFFF" stroke-width="1.5" fill="none" opacity="0.6" />
                                </g>
                            </template>
                            <template x-if="activeView === 'back'">
                                <g>
                                    <path d="M255,108 C280,128 340,128 365,108 C345,120 275,120 255,108 Z" fill="#0B132B" stroke="#64748B" stroke-width="2.5" />
                                    <line x1="220" y1="175" x2="400" y2="175" stroke="#38BDF8" stroke-dasharray="6 4" stroke-width="1.5" opacity="0.4" />
                                    <text x="310" y="195" font-family="'Space Grotesk', sans-serif" font-size="10" font-weight="bold" fill="#64748B" text-anchor="middle" letter-spacing="4">PLAYER NAME AREA</text>
                                </g>
                            </template>

                            <!-- Authentic Woven Athletic Hem Jock Tag (Bottom Left) -->
                            <g transform="translate(182, 608)">
                                <rect width="45" height="32" rx="3" fill="#0F172A" stroke="#38BDF8" stroke-width="1" />
                                <text x="22.5" y="11" font-family="'Space Grotesk', sans-serif" font-size="6" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="1">AERO-TECH</text>
                                <text x="22.5" y="20" font-family="'Space Grotesk', sans-serif" font-size="5" font-weight="bold" fill="#E2E8F0" text-anchor="middle" letter-spacing="0.5">NUB COMBAT</text>
                                <text x="22.5" y="28" font-family="'Courier New', monospace" font-size="5" fill="#64748B" text-anchor="middle">SPEC-2026</text>
                            </g>
                        </svg>
                    </template>

                    <!-- 2. CAMPUS CANVAS MINIMALIST TOTE (BAG) SILHOUETTE -->
                    <template x-if="garmentType === 'bag'">
                        <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="canvasShade" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.22" />
                                </linearGradient>
                            </defs>

                            <!-- Carrying Webbing Straps -->
                            <path d="M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215" fill="none" stroke="#1E293B" stroke-width="22" stroke-linecap="round" />
                            <path d="M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215" fill="none" stroke="#475569" stroke-width="14" stroke-linecap="round" />

                            <!-- Heavyweight Canvas Tote Body Base -->
                            <path :fill="productColor" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" stroke="#334155" stroke-width="3" />
                            <path fill="url(#canvasShade)" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" />

                            <!-- Top Hem Fold & Double Stitched Lines -->
                            <rect x="120" y="200" width="380" height="28" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="1.5" />
                            <line x1="120" y1="228" x2="500" y2="228" stroke="rgba(255,255,255,0.18)" stroke-width="2" />

                            <!-- Reinforced X-Box Strap Stitches -->
                            <g stroke="#94A3B8" stroke-width="1.5" fill="none">
                                <rect x="218" y="202" width="24" height="24" rx="2" fill="rgba(0,0,0,0.2)" />
                                <line x1="218" y1="202" x2="242" y2="226" />
                                <line x1="242" y1="202" x2="218" y2="226" />

                                <rect x="378" y="202" width="24" height="24" rx="2" fill="rgba(0,0,0,0.2)" />
                                <line x1="378" y1="202" x2="402" y2="226" />
                                <line x1="402" y1="202" x2="378" y2="226" />
                            </g>

                            <!-- Canvas Side Folds & Bottom Gusset Seams -->
                            <line x1="145" y1="228" x2="160" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                            <line x1="475" y1="228" x2="460" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                            <line x1="160" y1="640" x2="460" y2="640" stroke="rgba(0,0,0,0.3)" stroke-width="2" />
                        </svg>
                    </template>

                    <!-- 3. AERODROP HEAVYWEIGHT HOODIE SILHOUETTE -->
                    <template x-if="garmentType === 'hoodie'">
                        <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="hoodieShade" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.07" />
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.25" />
                                </linearGradient>
                                <linearGradient id="agletGrad" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#94A3B8" />
                                    <stop offset="50%" stop-color="#F1F5F9" />
                                    <stop offset="100%" stop-color="#64748B" />
                                </linearGradient>
                            </defs>

                            <!-- Hoodie Body Base (Ergonomic Heavyweight Streetwear Drop Shoulder) -->
                            <path :fill="productColor" d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" stroke="#334155" stroke-width="2.5" />
                            <path fill="url(#hoodieShade)" d="M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z" />

                            <!-- Crossover Hood Silhouette -->
                            <path d="M190,82 C200,10 420,10 430,82 C390,52 230,52 190,82 Z" fill="rgba(0,0,0,0.35)" stroke="#475569" stroke-width="2" />
                            <path d="M205,78 C215,22 405,22 415,78 C380,62 240,62 205,78 Z" :fill="productColor" />

                            <!-- Drop-Shoulder Seams -->
                            <line x1="160" y1="210" x2="160" y2="375" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                            <line x1="460" y1="210" x2="460" y2="375" stroke="rgba(0,0,0,0.25)" stroke-width="2" />

                            <!-- 2x2 Ribbed Sleeve Cuffs -->
                            <rect x="500" y="380" width="30" height="28" rx="3" transform="rotate(-30 500 380)" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                            <rect x="90" y="395" width="30" height="28" rx="3" transform="rotate(30 90 395)" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />

                            <!-- FRONT VIEW: Drawstrings & Kangaroo Pouch -->
                            <template x-if="activeView === 'front'">
                                <g>
                                    <!-- Hood Eyelet Grommets -->
                                    <circle cx="282" cy="100" r="4" fill="#0F172A" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="338" cy="100" r="4" fill="#0F172A" stroke="#94A3B8" stroke-width="1.5" />

                                    <!-- Left Drawstring with Metallic Aglet -->
                                    <path d="M282,104 C280,150 275,190 272,240" fill="none" stroke="#E2E8F0" stroke-width="4.5" stroke-linecap="round" />
                                    <rect x="269.5" y="240" width="5" height="15" rx="1.5" fill="url(#agletGrad)" stroke="#475569" stroke-width="0.5" />

                                    <!-- Right Drawstring with Metallic Aglet -->
                                    <path d="M338,104 C340,150 345,190 348,240" fill="none" stroke="#E2E8F0" stroke-width="4.5" stroke-linecap="round" />
                                    <rect x="345.5" y="240" width="5" height="15" rx="1.5" fill="url(#agletGrad)" stroke="#475569" stroke-width="0.5" />

                                    <!-- Kangaroo Pocket with Curved Hand Entries & Shadow -->
                                    <path d="M210,470 L410,470 L445,605 L175,605 Z" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="2" />
                                    <line x1="210" y1="470" x2="175" y2="605" stroke="rgba(255,255,255,0.18)" stroke-width="2.5" />
                                    <line x1="410" y1="470" x2="445" y2="605" stroke="rgba(255,255,255,0.18)" stroke-width="2.5" />
                                    <line x1="210" y1="470" x2="410" y2="470" stroke="rgba(0,0,0,0.35)" stroke-width="2.5" />
                                </g>
                            </template>

                            <!-- BACK VIEW: Hood Drape Outline -->
                            <template x-if="activeView === 'back'">
                                <g>
                                    <path d="M220,85 C250,150 370,150 400,85 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                </g>
                            </template>

                            <!-- Thick 2x2 Ribbed Hem Band -->
                            <rect x="160" y="615" width="300" height="35" fill="rgba(0,0,0,0.28)" stroke="#475569" stroke-width="1.5" />
                            <line x1="160" y1="615" x2="460" y2="615" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" />
                        </svg>
                    </template>

                    <!-- 4. QUANTUM BOXY-FIT T-SHIRT SILHOUETTE -->
                    <template x-if="garmentType === 'tshirt'">
                        <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="teeShade" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.08" />
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.22" />
                                </linearGradient>
                            </defs>
                            <!-- T-Shirt Body Base -->
                            <path :fill="productColor" d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" stroke="#334155" stroke-width="2.5" />
                            <path fill="url(#teeShade)" d="M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z" />

                            <!-- Collar Ribbing -->
                            <template x-if="activeView === 'front'">
                                <g>
                                    <path d="M195,65 C225,115 395,115 425,65 C395,95 225,95 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                    <path d="M210,75 C240,118 380,118 410,75" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" fill="none" />
                                </g>
                            </template>
                            <template x-if="activeView === 'back'">
                                <g>
                                    <path d="M195,65 C225,85 395,85 425,65 C395,78 225,78 195,65 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="2" />
                                    <line x1="220" y1="120" x2="400" y2="120" stroke="rgba(255,255,255,0.12)" stroke-dasharray="4 4" stroke-width="1.5" />
                                </g>
                            </template>

                            <!-- Sleeve Stitch Lines -->
                            <line x1="178" y1="235" x2="160" y2="125" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                            <line x1="442" y1="235" x2="460" y2="125" stroke="rgba(255,255,255,0.12)" stroke-width="2" />

                            <!-- Double-Needle Bottom Hem Line -->
                            <line x1="178" y1="628" x2="442" y2="628" stroke="rgba(0,0,0,0.22)" stroke-width="2" />
                            <line x1="178" y1="634" x2="442" y2="634" stroke="rgba(255,255,255,0.1)" stroke-width="1.5" />
                        </svg>
                    </template>

                    <!-- 5. HERITAGE 6-PANEL SNAPBACK (CAP) SILHOUETTE -->
                    <template x-if="garmentType === 'cap'">
                        <svg class="w-full h-full drop-shadow-2xl" viewBox="0 0 620 680" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="capVisorShadow" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#000000" stop-opacity="0.4" />
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.1" />
                                </linearGradient>
                                <radialGradient id="capCrownGlow" cx="50%" cy="40%" r="60%">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12"/>
                                    <stop offset="100%" stop-color="#000000" stop-opacity="0.3"/>
                                </radialGradient>
                            </defs>

                            <!-- Crown Dome Base (Smooth Natural Anatomical Curvature) -->
                            <path :fill="productColor" d="M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z" stroke="#334155" stroke-width="2.5" />
                            <path fill="url(#capCrownGlow)" d="M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z" />

                            <!-- 6-Panel Structural Seams -->
                            <line x1="310" y1="135" x2="310" y2="420" stroke="#475569" stroke-width="2" />
                            <path d="M310,135 C260,215 220,320 200,420" stroke="#475569" stroke-width="1.8" />
                            <path d="M310,135 C360,215 400,320 420,420" stroke="#475569" stroke-width="1.8" />

                            <!-- Embroidered Ventilation Eyelet Grommets -->
                            <circle cx="250" cy="250" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                            <circle cx="370" cy="250" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                            <circle cx="215" cy="330" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />
                            <circle cx="405" cy="330" r="5" fill="#0F172A" stroke="#64748B" stroke-width="2" />

                            <!-- Top Squatchee Button -->
                            <ellipse cx="310" cy="135" rx="14" ry="9" fill="#0B132B" stroke="#64748B" stroke-width="2" />
                            <ellipse cx="310" cy="134" rx="10" ry="6" :fill="productColor" />

                            <!-- FRONT VIEW: Curved Structured Visor (Brim) with 4 Concentric Topstitch Rows -->
                            <template x-if="activeView === 'front'">
                                <g>
                                    <!-- Visor Base -->
                                    <path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" :fill="productColor" stroke="#334155" stroke-width="2.5" />
                                    <path d="M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z" fill="url(#capVisorShadow)" />
                                    
                                    <!-- 4 Rows of Visor Stitching -->
                                    <path d="M165,428 C195,490 425,490 455,428" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M175,438 C205,495 415,495 445,438" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M185,448 C215,500 405,500 435,448" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                    <path d="M195,458 C225,505 395,505 425,458" stroke="rgba(255,255,255,0.22)" stroke-width="1.5" stroke-dasharray="6 3" fill="none" />
                                </g>
                            </template>

                            <!-- BACK VIEW: Keyhole Opening & Snapback Adjustable Strap -->
                            <template x-if="activeView === 'back'">
                                <g>
                                    <!-- Keyhole Arch Cutout -->
                                    <path d="M235,420 C250,360 370,360 385,420 Z" fill="#0B132B" stroke="#475569" stroke-width="2" />
                                    
                                    <!-- Inner Sweatband Arch -->
                                    <path d="M245,420 C258,375 362,375 375,420" fill="none" stroke="#64748B" stroke-width="3" />

                                    <!-- Snapback Plastic Strap Base -->
                                    <rect x="235" y="405" width="150" height="20" rx="4" fill="#1E293B" stroke="#475569" stroke-width="1.5" />
                                    
                                    <!-- 7 Snap Holes & Studs -->
                                    <circle cx="255" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="273" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="291" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="310" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="328" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="346" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                    <circle cx="365" cy="415" r="3.5" fill="#0B132B" stroke="#94A3B8" stroke-width="1.5" />
                                </g>
                            </template>
                        </svg>
                    </template>

                    <!-- Dashed Printable Area Boundary Box -->
                    <div class="printable-boundary" :class="{'boundary-warning': !isWithinBounds}">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full text-[9px] font-bold bg-slate-900/95 text-violet-300 border border-violet-500/40 whitespace-nowrap shadow-md" x-text="getBoundaryLabel()">
                            Printable Area
                        </div>
                    </div>

                    <!-- Fabric.js Canvas Mount Point -->
                    <canvas id="fabric-canvas" width="360" height="460"></canvas>

                </div>
            </div>

            <!-- Viewport Bottom Controls: Zoom & View Helper -->
            <div class="h-12 border-t border-slate-800/80 px-6 flex items-center justify-between shrink-0 bg-slate-900/40 backdrop-blur-md z-20">
                <div class="text-xs text-slate-400 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Product: <strong class="text-white">{{ $selectedProduct->name ?? 'Quantum Heavyweight Tee' }}</strong></span>
                    <span class="text-slate-600">|</span>
                    <span class="capitalize" x-text="activeView + ' view active'"></span>
                </div>

                <!-- Zoom Controls -->
                <div class="flex items-center gap-1 bg-slate-950 p-1 rounded-xl border border-slate-800 text-xs text-slate-400">
                    <button type="button" @click="zoomOut()" title="Zoom Out" class="p-1 hover:text-white rounded transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <span class="px-2 font-mono text-[11px]" x-text="Math.round(zoomLevel * 100) + '%'">100%</span>
                    <button type="button" @click="zoomIn()" title="Zoom In" class="p-1 hover:text-white rounded transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <button type="button" @click="resetZoom()" class="px-2 py-0.5 text-[10px] hover:text-white border-l border-slate-800 transition">
                        Fit
                    </button>
                </div>
            </div>

        </div>

        <!-- RIGHT: TRANSFORMATION & PROPERTIES PANEL -->
        <div class="w-80 bg-slate-900 border-l border-slate-800 flex flex-col shrink-0 overflow-y-auto p-4 space-y-4">
            
            <!-- Dynamic Properties Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Properties Panel</h3>
                    <div class="text-[11px] font-semibold text-violet-400 capitalize" x-text="selectedProps ? selectedProps.name : 'No Selection'"></div>
                </div>
                <template x-if="selectedProps">
                    <div class="flex items-center gap-1">
                        <button type="button" @click="duplicateSelected()" title="Duplicate" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </button>
                        <button type="button" @click="deleteSelected()" title="Delete" class="p-1.5 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            <!-- WHEN AN OBJECT IS SELECTED -->
            <template x-if="selectedProps">
                <div class="space-y-4">
                    
                    <!-- TEXT SPECIFIC CONTROLS -->
                    <template x-if="selectedProps.type === 'text'">
                        <div class="space-y-3 pb-3 border-b border-slate-800">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Text Content</label>
                                <textarea x-model="selectedProps.text" @input="updateTextContent()" rows="2" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:outline-none focus:border-violet-500 resize-none"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Font Family</label>
                                    <select x-model="selectedProps.fontFamily" @change="updateTextProperty('fontFamily', selectedProps.fontFamily)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                        <option value="'Space Grotesk', sans-serif">Space Grotesk</option>
                                        <option value="'Plus Jakarta Sans', sans-serif">Jakarta Sans</option>
                                        <option value="'Courier New', monospace">Monospace</option>
                                        <option value="'Times New Roman', serif">Varsity Serif</option>
                                        <option value="Impact, sans-serif">Streetwear Impact</option>
                                        <option value="Arial, sans-serif">Clean Arial</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Font Size</label>
                                    <input type="number" min="12" max="140" x-model="selectedProps.fontSize" @input="updateTextProperty('fontSize', parseInt(selectedProps.fontSize, 10))" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                </div>
                            </div>

                            <!-- Formatting Buttons & Text Color -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1 bg-slate-950 p-1 rounded-lg border border-slate-800">
                                    <button type="button" @click="toggleBold()" :class="selectedProps.fontWeight === 'bold' ? 'bg-violet-600 text-white font-black' : 'text-slate-400 hover:text-white'" class="w-7 h-7 rounded text-xs transition">B</button>
                                    <button type="button" @click="toggleItalic()" :class="selectedProps.fontStyle === 'italic' ? 'bg-violet-600 text-white italic' : 'text-slate-400 hover:text-white'" class="w-7 h-7 rounded text-xs transition">I</button>
                                    <button type="button" @click="toggleUnderline()" :class="selectedProps.underline ? 'bg-violet-600 text-white underline' : 'text-slate-400 hover:text-white'" class="w-7 h-7 rounded text-xs transition">U</button>
                                </div>

                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="selectedProps.fill" @input="updateTextProperty('fill', selectedProps.fill)" class="w-8 h-8 rounded-lg bg-slate-950 border border-slate-700 cursor-pointer">
                                    <span class="text-xs font-mono text-slate-400" x-text="selectedProps.fill"></span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- SHAPE SPECIFIC CONTROLS -->
                    <template x-if="selectedProps.type === 'shape'">
                        <div class="space-y-3 pb-3 border-b border-slate-800">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Fill Color</label>
                                    <div class="flex items-center gap-2">
                                        <input type="color" x-model="selectedProps.fill" @input="updateShapeProperty('fill', selectedProps.fill)" class="w-8 h-8 rounded-lg bg-slate-950 border border-slate-700 cursor-pointer">
                                        <span class="text-xs font-mono text-slate-400 uppercase" x-text="selectedProps.fill"></span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Stroke Width</label>
                                    <input type="number" min="0" max="20" x-model="selectedProps.strokeWidth" @input="updateShapeProperty('strokeWidth', selectedProps.strokeWidth)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- SIZE & POSITION INPUTS -->
                    <div class="space-y-3 pb-3 border-b border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Dimensions & Sizing</span>
                            <!-- Aspect Ratio Lock / Unlock Toggle Button -->
                            <button type="button" @click="toggleAspectLock()" class="flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold transition border" :class="aspectRatioLocked ? 'bg-violet-600/20 text-violet-300 border-violet-500/40' : 'bg-amber-500/10 text-amber-300 border-amber-500/40'">
                                <span x-show="aspectRatioLocked">🔒 Locked</span>
                                <span x-show="!aspectRatioLocked">🔓 Freeform</span>
                            </button>
                        </div>
                        
                        <!-- Width & Height Inputs -->
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 mb-0.5">
                                    <span>Width (px)</span>
                                    <span class="text-slate-500 font-mono" x-text="selectedProps ? selectedProps.width : ''"></span>
                                </div>
                                <input type="number" min="10" max="1000" x-model.number="selectedProps.width" @input="updateWidth(selectedProps.width)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:border-violet-500">
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 mb-0.5">
                                    <span>Height (px)</span>
                                    <span class="text-slate-500 font-mono" x-text="selectedProps ? selectedProps.height : ''"></span>
                                </div>
                                <input type="number" min="10" max="1000" x-model.number="selectedProps.height" @input="updateHeight(selectedProps.height)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:border-violet-500">
                            </div>
                        </div>

                        <!-- Range Sliders for Instant Drag Sizing -->
                        <div class="space-y-1.5 pt-0.5">
                            <div>
                                <div class="flex items-center justify-between text-[9px] text-slate-500">
                                    <span>Width Drag Slider</span>
                                    <span class="font-mono" x-text="(selectedProps ? selectedProps.width : 0) + 'px'"></span>
                                </div>
                                <input type="range" min="20" max="420" step="2" x-model.number="selectedProps.width" @input="updateWidth(selectedProps.width)" class="w-full accent-violet-500 cursor-pointer h-1 bg-slate-800 rounded">
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[9px] text-slate-500">
                                    <span>Height Drag Slider</span>
                                    <span class="font-mono" x-text="(selectedProps ? selectedProps.height : 0) + 'px'"></span>
                                </div>
                                <input type="range" min="20" max="500" step="2" x-model.number="selectedProps.height" @input="updateHeight(selectedProps.height)" class="w-full accent-violet-500 cursor-pointer h-1 bg-slate-800 rounded">
                            </div>
                        </div>

                        <!-- Quick Presets -->
                        <div class="pt-1">
                            <div class="text-[9px] text-slate-500 uppercase font-semibold mb-1">Quick Scale & Fit Actions</div>
                            <div class="grid grid-cols-3 gap-1 text-[10px]">
                                <button type="button" @click="scaleStep(1.15)" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-slate-700 text-slate-300 transition text-center font-bold">+15% Bigger</button>
                                <button type="button" @click="scaleStep(0.85)" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-slate-700 text-slate-300 transition text-center font-bold">-15% Smaller</button>
                                <button type="button" @click="centerArtwork()" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-slate-700 text-white transition text-center font-bold">🎯 Center</button>
                                <button type="button" @click="fitWidth()" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-cyan-500/40 text-cyan-300 transition text-center font-bold">Fit Width</button>
                                <button type="button" @click="fitHeight()" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-cyan-500/40 text-cyan-300 transition text-center font-bold">Fit Height</button>
                                <button type="button" @click="fitPrintArea()" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-violet-500/40 text-violet-300 transition text-center font-bold">Fit All Area</button>
                                <button type="button" @click="resetAspectRatio()" class="py-1 px-1 rounded bg-slate-950 hover:bg-slate-800 border border-emerald-500/40 text-emerald-300 transition text-center font-bold col-span-3" title="Restore natural 1:1 proportions">↺ Reset Proportions (1:1)</button>
                            </div>
                        </div>

                        <!-- Position X & Y -->
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Position X</label>
                                <input type="number" x-model.number="selectedProps.left" @input="updateLeft(selectedProps.left)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Position Y</label>
                                <input type="number" x-model.number="selectedProps.top" @input="updateTop(selectedProps.top)" class="w-full px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            </div>
                        </div>
                    </div>

                    <!-- ROTATION & OPACITY CONTROLS -->
                    <div class="space-y-3 pb-3 border-b border-slate-800">
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                                <span>Rotation</span>
                                <div class="flex items-center gap-1">
                                    <input type="number" min="0" max="360" x-model="selectedProps.angle" @input="updateAngle(selectedProps.angle)" class="w-12 px-1.5 py-0.5 rounded bg-slate-950 border border-slate-700 text-white text-[11px] text-right">
                                    <span class="text-[11px] text-slate-400">°</span>
                                </div>
                            </div>
                            <input type="range" min="0" max="360" step="1" x-model="selectedProps.angle" @input="updateAngle(selectedProps.angle)" class="w-full accent-violet-500 cursor-pointer">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                                <span>Opacity</span>
                                <div class="flex items-center gap-1">
                                    <input type="number" min="10" max="100" x-model="selectedProps.opacity" @input="updateOpacity(selectedProps.opacity)" class="w-12 px-1.5 py-0.5 rounded bg-slate-950 border border-slate-700 text-white text-[11px] text-right">
                                    <span class="text-[11px] text-slate-400">%</span>
                                </div>
                            </div>
                            <input type="range" min="10" max="100" step="5" x-model="selectedProps.opacity" @input="updateOpacity(selectedProps.opacity)" class="w-full accent-violet-500 cursor-pointer">
                        </div>
                    </div>

                    <!-- QUICK ALIGNMENT -->
                    <div class="space-y-2 pb-3 border-b border-slate-800">
                        <div class="text-[11px] font-bold text-slate-400 uppercase">Alignment</div>
                        <div class="grid grid-cols-3 gap-1.5 text-xs">
                            <button type="button" @click="align('center_h')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Center H</button>
                            <button type="button" @click="align('center_v')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Center V</button>
                            <button type="button" @click="align('left')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Left</button>
                            <button type="button" @click="align('right')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Right</button>
                            <button type="button" @click="align('top')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Top</button>
                            <button type="button" @click="align('bottom')" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Bottom</button>
                        </div>
                    </div>

                    <!-- LAYER ORDERING -->
                    <div class="space-y-2">
                        <div class="text-[11px] font-bold text-slate-400 uppercase">Layer Stacking</div>
                        <div class="grid grid-cols-2 gap-1.5 text-xs">
                            <button type="button" @click="bringForward()" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Bring Forward</button>
                            <button type="button" @click="sendBackward()" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Send Backward</button>
                            <button type="button" @click="bringToFront()" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Bring to Front</button>
                            <button type="button" @click="sendToBack()" class="p-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-700 transition">Send to Back</button>
                        </div>
                    </div>

                </div>
            </template>

            <!-- WHEN NOTHING IS SELECTED -->
            <template x-if="!selectedProps">
                <div class="space-y-4 text-xs text-slate-400">
                    <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800 space-y-2 text-center">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-violet-500/10 text-violet-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                        </div>
                        <div class="font-bold text-white">Select Any Element</div>
                        <p class="text-[11px] text-slate-400 leading-relaxed">
                            Click on any uploaded graphic, text, or shape on the T-shirt to adjust position, size, rotation, or typography.
                        </p>
                    </div>

                    <!-- Garment Spec Summary -->
                    <div class="p-3.5 rounded-2xl bg-slate-950 border border-slate-800 space-y-2">
                        <div class="font-bold text-white text-[11px] uppercase tracking-wider">Garment Specifications</div>
                        <ul class="space-y-1.5 text-[11px]">
                            <li class="flex justify-between"><span>Fabric:</span> <strong class="text-slate-200">100% Combed Cotton</strong></li>
                            <li class="flex justify-between"><span>Weight:</span> <strong class="text-slate-200">220 GSM Heavyweight</strong></li>
                            <li class="flex justify-between"><span>Print Method:</span> <strong class="text-violet-400">DTF & Screen Ready</strong></li>
                            <li class="flex justify-between"><span>Print Zone:</span> <strong class="text-slate-200">12" x 16" (Front/Back)</strong></li>
                        </ul>
                    </div>

                    <!-- Direct Campus Order Card -->
                    <div class="p-3.5 rounded-2xl bg-gradient-to-b from-slate-900 to-slate-950 border border-emerald-500/30 space-y-3 shadow-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-400 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Direct Production Order
                            </span>
                            <span class="text-xs font-black text-cyan-300" x-text="costCalculation ? '৳' + costCalculation.unit_price + '/pc' : '৳450 - ৳650'"></span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span>Garment:</span>
                            <strong class="text-slate-200 capitalize" x-text="garmentType + ' (' + garmentSize + ')'"></strong>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-[11px] text-slate-400">Order Quantity:</label>
                            <div class="flex items-center gap-1">
                                <input type="number" min="1" max="500" x-model.number="costQty" class="w-16 px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white text-center font-bold">
                                <span class="text-[10px] text-slate-500">pcs</span>
                            </div>
                        </div>
                        <button type="button" @click="proceedToOrder(costQty)" :disabled="ordering || saving" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 hover:from-emerald-500 hover:to-cyan-500 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                            <span x-show="!ordering">Order This Design &rarr;</span>
                            <span x-show="ordering">Preparing Checkout...</span>
                        </button>
                    </div>
                </div>
            </template>

        </div>

    </div>

    <!-- ======================================================== -->
    <!-- 3. MODAL: 3D PRODUCT PREVIEW -->
    <!-- ======================================================== -->
    <div x-show="show3DModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
        <div class="w-full max-w-4xl bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden flex flex-col h-[75vh]">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">3D REAL-TIME</span>
                    <h3 class="text-sm font-bold text-white">Three.js Interactive Product Preview</h3>
                </div>
                <button type="button" @click="close3DPreview()" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div id="modal-3d-viewport" class="flex-1 w-full bg-slate-950 relative cursor-grab active:cursor-grabbing">
                <!-- 3D Canvas mounts here -->
            </div>

            <div class="px-6 py-3 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span>Drag to Rotate 360° • Scroll to Zoom</span>
                <button type="button" @click="close3DPreview()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition">
                    Back to 2D Editor
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 4. MODAL: PRINT COST & COMPATIBILITY CHECKER -->
    <!-- ======================================================== -->
    <div x-show="showCostModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
        <div class="w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="p-1 rounded-lg bg-emerald-500/20 text-emerald-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </span>
                    <h3 class="text-sm font-bold text-white">Print Cost & Compatibility Calculator</h3>
                </div>
                <button type="button" @click="showCostModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <!-- Calculator Inputs -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Order Quantity</label>
                        <input type="number" min="1" max="10000" x-model="costQty" @input="recalculateCost()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Print Technology</label>
                        <select x-model="costMethod" @change="recalculateCost()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                            <option value="dtf">DTF (Direct to Film)</option>
                            <option value="screen">Screen Printing (Bulk)</option>
                            <option value="dtg">DTG (Photographic)</option>
                            <option value="sublimation">Sublimation (Polyester)</option>
                            <option value="embroidery">Embroidery Crest</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Print Locations</label>
                        <select x-model="costLocations" @change="recalculateCost()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                            <option value="1">Front Only (1 Location)</option>
                            <option value="2">Front & Back (2 Locations)</option>
                        </select>
                    </div>
                </div>

                <!-- Cost Breakdown Card -->
                <template x-if="costCalculation">
                    <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800 space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                            <div>
                                <span class="text-xs text-slate-400">Total Estimated Cost</span>
                                <div class="text-2xl font-black text-emerald-400" x-text="'৳' + Number(costCalculation.total_estimated).toLocaleString()"></div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-slate-400">Unit Price</span>
                                <div class="text-lg font-bold text-white" x-text="'৳' + costCalculation.unit_price + ' / unit'"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs text-slate-400">
                            <div class="flex justify-between"><span>Base Garment:</span> <strong class="text-slate-200" x-text="'৳' + costCalculation.garment_unit_discounted"></strong></div>
                            <div class="flex justify-between"><span>Print Fee:</span> <strong class="text-slate-200" x-text="'৳' + costCalculation.printing_unit_cost"></strong></div>
                            <div class="flex justify-between"><span>Handling Fee:</span> <strong class="text-slate-200" x-text="'৳' + costCalculation.customization_unit_cost"></strong></div>
                            <div class="flex justify-between"><span>Volume Discount:</span> <strong class="text-violet-400" x-text="costCalculation.volume_discount_percent + '% OFF'"></strong></div>
                            <div class="flex justify-between"><span>Delivery:</span> <strong class="text-slate-200" x-text="costCalculation.delivery_cost > 0 ? '৳' + costCalculation.delivery_cost : 'FREE'"></strong></div>
                            <div class="flex justify-between"><span>Platform Fee (5%):</span> <strong class="text-slate-200" x-text="'৳' + costCalculation.platform_margin"></strong></div>
                        </div>
                    </div>
                </template>

                <!-- Compatibility Warnings & Recommendations -->
                <template x-if="costWarnings.length > 0 || costRecommendations.length > 0">
                    <div class="space-y-2">
                        <template x-for="w in costWarnings" :key="w.title">
                            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300">
                                <div class="font-bold flex items-center gap-1.5" x-text="'⚠️ ' + w.title"></div>
                                <div class="mt-0.5 text-[11px]" x-text="w.message"></div>
                            </div>
                        </template>

                        <template x-for="r in costRecommendations" :key="r.title">
                            <div class="p-3 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-xs text-cyan-300">
                                <div class="font-bold flex items-center gap-1.5" x-text="'💡 ' + r.title"></div>
                                <div class="mt-0.5 text-[11px]" x-text="r.message"></div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <div class="px-6 py-3 border-t border-slate-800 flex items-center justify-between">
                <button type="button" @click="showCostModal = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition">
                    Close
                </button>
                <button type="button" @click="proceedToBulkOrder()" class="px-5 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg transition">
                    Proceed to Order / Group Drop &rarr;
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function editorApp() {
    return {
        customizationId: '{{ $customization->id ?? "" }}',
        productId: '{{ $selectedProduct->id ?? 1 }}',
        garmentType: '{{ str_contains(strtolower($selectedProduct->slug ?? ""), "jersey") ? "jersey" : (str_contains(strtolower($selectedProduct->slug ?? ""), "tote") || str_contains(strtolower($selectedProduct->slug ?? ""), "bag") ? "bag" : (str_contains(strtolower($selectedProduct->slug ?? ""), "hoodie") ? "hoodie" : (str_contains(strtolower($selectedProduct->slug ?? ""), "snapback") ? "cap" : "tshirt"))) }}',
        designTitle: '{{ $customization->title ?? ($importedTitle ?? "My Custom Campus Merch") }}',
        activeSidebarTab: 'upload',
        activeView: 'front',
        productColor: '{{ $customization->config_json["product_color"] ?? "#0F172A" }}',
        garmentSize: '{{ $customization->config_json["garment_size"] ?? "L" }}',
        allMaterials: @json($allMaterials ?? []),
        selectedFabricId: '{{ $customization->config_json["fabric_id"] ?? "" }}',
        selectedFabricName: '{{ $customization->config_json["fabric_name"] ?? "" }}',
        jerseyPattern: '{{ $customization->config_json["jersey_pattern"] ?? "solid" }}',
        jerseyAccentColor: '#06B6D4',
        jerseyAccentColors: ['#06B6D4', '#7C3AED', '#F59E0B', '#E11D48', '#F8FAFC', '#10B981'],
        aspectRatioLocked: false,
        ordering: false,
        zoomLevel: 1.0,
        dragOver: false,
        saving: false,
        canUndo: false,
        canRedo: false,
        isWithinBounds: true,
        selectedProps: null,
        layersList: [],
        show3DModal: false,
        showCostModal: false,
        costQty: 50,
        costMethod: 'dtf',
        costLocations: 1,
        costCalculation: null,
        costWarnings: [],
        costRecommendations: [],
        editor: null,
        threeEngine: null,

        // Color Swatches
        colorOptions: [
            { name: 'Obsidian Black', hex: '#0F172A' },
            { name: 'Arctic White', hex: '#F8FAFC' },
            { name: 'Electric Violet', hex: '#7C3AED' },
            { name: 'Midnight Indigo', hex: '#1E1B4B' },
            { name: 'Forest Emerald', hex: '#064E3B' },
            { name: 'Crimson Ruby', hex: '#881337' },
            { name: 'Heather Charcoal', hex: '#374151' },
        ],

        readyThemes: window.READY_THEMES || {},

        sampleGraphics: [
            { name: 'NUB CSE Day 2026', svg: window.READY_THEMES?.nub_cseday?.graphicSvg },
            { name: 'NUB Robotics Society', svg: window.READY_THEMES?.nub_robotics?.graphicSvg },
            { name: 'Northern Varsity 2002', svg: window.READY_THEMES?.nub_varsity?.graphicSvg },
            { name: 'NUB Wildcats Athletics', svg: window.READY_THEMES?.nub_wildcats?.graphicSvg },
            { name: 'NUB ACM Coding Guild', svg: window.READY_THEMES?.nub_acm?.graphicSvg },
            { name: 'NUB Apex Champions', svg: window.READY_THEMES?.nub_esports?.graphicSvg },
            { name: 'NUB Textile & Fashion', svg: window.READY_THEMES?.nub_textile?.graphicSvg },
            { name: 'NUB Pharmacy Guild', svg: window.READY_THEMES?.nub_pharmacy?.graphicSvg },
            { name: 'NUB Debating Club', svg: window.READY_THEMES?.nub_debate?.graphicSvg },
            { name: 'Cyber Mecha 2026', svg: window.READY_THEMES?.cyber_mecha?.graphicSvg },
            { name: 'Apex Esports Pro', svg: window.READY_THEMES?.apex_esports?.graphicSvg },
            { name: 'DU 1921 Heritage', svg: window.READY_THEMES?.du_varsity?.graphicSvg },
            { name: 'NSU CyberFest', svg: window.READY_THEMES?.nsu_cyberfest?.graphicSvg },
            { name: 'Urban Minimal', svg: window.READY_THEMES?.urban_minimal?.graphicSvg },
            { name: 'CSE Matrix', svg: window.READY_THEMES?.cse_matrix?.graphicSvg },
        ],

        activeBoundaryLabel: 'Printable Area',

        layoutConfigs: {
            cap: {
                front: { width: 260, height: 180, top: 195, left: 180, label: 'Crown Embroidery Area • 4.5" x 2.5"' },
                back: { width: 220, height: 130, top: 210, left: 200, label: 'Rear Arch Embroidery • 4.0" x 1.5"' }
            },
            bag: {
                front: { width: 300, height: 350, top: 255, left: 160, label: 'Canvas Print Area • 10" x 12"' },
                back: { width: 300, height: 350, top: 255, left: 160, label: 'Canvas Print Area • 10" x 12"' }
            },
            hoodie: {
                front: { width: 280, height: 280, top: 185, left: 170, label: 'Chest Print Area • 10" x 10"' },
                back: { width: 300, height: 420, top: 160, left: 160, label: 'Full Back Area • 12" x 16"' }
            },
            jersey: {
                front: { width: 270, height: 400, top: 180, left: 175, label: 'Jersey Torso • 11" x 15"' },
                back: { width: 280, height: 420, top: 160, left: 170, label: 'Name & Number Area • 12" x 16"' }
            },
            tshirt: {
                front: { width: 300, height: 440, top: 145, left: 160, label: 'Printable Chest Area • 12" x 16"' },
                back: { width: 300, height: 440, top: 145, left: 160, label: 'Printable Back Area • 12" x 16"' }
            }
        },

        applyGarmentLayout() {
            const gType = this.garmentType || 'tshirt';
            const view = this.activeView || 'front';
            const confs = this.layoutConfigs[gType] || this.layoutConfigs.tshirt;
            const cfg = confs[view] || confs.front || this.layoutConfigs.tshirt.front;

            this.activeBoundaryLabel = cfg.label;

            const boundary = document.querySelector('.printable-boundary');
            if (boundary) {
                boundary.style.top = cfg.top + 'px';
                boundary.style.left = cfg.left + 'px';
                boundary.style.width = cfg.width + 'px';
                boundary.style.height = cfg.height + 'px';
            }

            const container = document.querySelector('.canvas-container');
            if (container) {
                container.style.top = cfg.top + 'px';
                container.style.left = cfg.left + 'px';
                container.style.width = cfg.width + 'px';
                container.style.height = cfg.height + 'px';
            }

            if (this.editor && typeof this.editor.setDimensions === 'function') {
                this.editor.setDimensions(cfg.width, cfg.height);
            }
        },

        get currentGarmentFabrics() {
            return (this.allMaterials || []).filter(m => m.product_id == this.productId);
        },

        onFabricSelect() {
            const fab = (this.allMaterials || []).find(m => m.id == this.selectedFabricId);
            if (fab) {
                this.selectedFabricName = fab.name;
            }
            this.recalculateCost();
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Fabric selected: ' + (this.selectedFabricName || 'Standard'));
            }
        },

        getBoundaryLabel() {
            return this.activeBoundaryLabel || 'Printable Area';
        },

        init() {
            const startEditor = () => {
                if (typeof window.fabric === 'undefined' || typeof window.CampusDropEditor === 'undefined') {
                    setTimeout(startEditor, 40);
                    return;
                }
                if (this.editor) return;

                if (window.READY_THEMES) {
                    this.readyThemes = window.READY_THEMES;
                    this.sampleGraphics = [
                        { name: 'NUB CSE Day 2026', svg: window.READY_THEMES.nub_cseday?.graphicSvg },
                        { name: 'NUB Robotics Society', svg: window.READY_THEMES.nub_robotics?.graphicSvg },
                        { name: 'Northern Varsity 2002', svg: window.READY_THEMES.nub_varsity?.graphicSvg },
                        { name: 'NUB Wildcats Athletics', svg: window.READY_THEMES.nub_wildcats?.graphicSvg },
                        { name: 'NUB ACM Coding Guild', svg: window.READY_THEMES.nub_acm?.graphicSvg },
                        { name: 'NUB Apex Champions', svg: window.READY_THEMES.nub_esports?.graphicSvg },
                        { name: 'NUB Textile & Fashion', svg: window.READY_THEMES.nub_textile?.graphicSvg },
                        { name: 'NUB Pharmacy Guild', svg: window.READY_THEMES.nub_pharmacy?.graphicSvg },
                        { name: 'NUB Debating Club', svg: window.READY_THEMES.nub_debate?.graphicSvg },
                        { name: 'Cyber Mecha 2026', svg: window.READY_THEMES.cyber_mecha?.graphicSvg },
                        { name: 'Apex Esports Pro', svg: window.READY_THEMES.apex_esports?.graphicSvg },
                        { name: 'DU 1921 Heritage', svg: window.READY_THEMES.du_varsity?.graphicSvg },
                        { name: 'NSU CyberFest', svg: window.READY_THEMES.nsu_cyberfest?.graphicSvg },
                        { name: 'Urban Minimal', svg: window.READY_THEMES.urban_minimal?.graphicSvg },
                        { name: 'CSE Matrix', svg: window.READY_THEMES.cse_matrix?.graphicSvg },
                    ];
                }

                // Initial layout dimensions
                const initialConf = (this.layoutConfigs[this.garmentType] || this.layoutConfigs.tshirt).front;

                // Instantiate 2D Fabric Engine
                this.editor = new window.CampusDropEditor('fabric-canvas', {
                    width: initialConf.width,
                    height: initialConf.height,
                    productColor: this.productColor,
                    garmentSize: this.garmentSize,
                    onSelectionChange: (props) => {
                        if (!props) {
                            this.selectedProps = null;
                            return;
                        }
                        if (this.selectedProps) {
                            Object.assign(this.selectedProps, props);
                        } else {
                            this.selectedProps = { ...props };
                        }
                    },
                    onHistoryChange: (historyState) => {
                        this.canUndo = historyState.canUndo;
                        this.canRedo = historyState.canRedo;
                    },
                    onBoundsChange: (withinBounds) => {
                        this.isWithinBounds = withinBounds;
                    },
                    onLayersChange: (layers) => {
                        this.layersList = layers;
                    }
                });

                if (typeof this.editor.setAspectLocked === 'function') {
                    this.editor.setAspectLocked(this.aspectRatioLocked);
                }

                // Apply initial layout dimensions & bounds
                this.applyGarmentLayout();

                // Initial fabric assignment if not already set
                const initialFabs = this.currentGarmentFabrics;
                if (!this.selectedFabricId && initialFabs.length > 0) {
                    this.selectedFabricId = initialFabs[0].id;
                    this.selectedFabricName = initialFabs[0].name;
                }

                // Auto-load existing customization if opened for editing
                @if(!empty($customization) && !empty($customization->config_json))
                    this.editor.loadDesignJSON(@json($customization->config_json));
                @elseif(!empty($importedArtwork))
                    // Auto-load artwork passed from AI Studio
                    this.editor.addImageFromUrl('{{ $importedArtwork }}');
                @else
                    // Load starter template
                    if (this.sampleGraphics[0] && this.sampleGraphics[0].svg) {
                        this.insertGraphic(this.sampleGraphics[0].svg);
                    }
                @endif

                this.recalculateCost();
            };

            this.$nextTick(() => {
                startEditor();
            });
        },

        toggleAspectLock() {
            this.aspectRatioLocked = !this.aspectRatioLocked;
            if (this.editor && typeof this.editor.setAspectLocked === 'function') {
                this.editor.setAspectLocked(this.aspectRatioLocked);
            }
            if (typeof window.showToast === 'function') {
                window.showToast('info', this.aspectRatioLocked ? 'Aspect Ratio Locked (Proportional)' : 'Freeform Scaling (Width & Height Independent)');
            }
        },

        fitWidth() {
            if (this.editor && typeof this.editor.fitWidth === 'function') {
                this.editor.fitWidth();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to width.');
                }
            }
        },

        fitHeight() {
            if (this.editor && typeof this.editor.fitHeight === 'function') {
                this.editor.fitHeight();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to height.');
                }
            }
        },

        centerArtwork() {
            if (this.editor && typeof this.editor.alignObject === 'function') {
                this.editor.alignObject('center_h');
                this.editor.alignObject('center_v');
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Centered on printable area.');
                }
            }
        },

        scaleStep(factor) {
            if (this.editor && typeof this.editor.scaleStep === 'function') {
                this.editor.scaleStep(factor);
            }
        },

        fitPrintArea() {
            if (this.editor && typeof this.editor.fitPrintArea === 'function') {
                this.editor.fitPrintArea();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Fitted to printable area.');
                }
            }
        },

        resetAspectRatio() {
            if (this.editor && typeof this.editor.resetAspectRatio === 'function') {
                this.editor.resetAspectRatio();
                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Restored natural 1:1 aspect ratio.');
                }
            }
        },

        /* ==================== WORKSPACE CONTROLS ==================== */
        switchGarmentType(type) {
            this.garmentType = type;
            const productMap = {
                'jersey': 3,
                'bag': 5,
                'tshirt': 2,
                'hoodie': 1,
                'cap': 4,
            };
            if (productMap[type]) {
                this.productId = productMap[type];
            }
            const fabs = this.currentGarmentFabrics;
            if (fabs && fabs.length > 0) {
                this.selectedFabricId = fabs[0].id;
                this.selectedFabricName = fabs[0].name;
            }
            this.applyGarmentLayout();
            this.recalculateCost();
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
            if (typeof window.showToast === 'function') {
                const names = {
                    'jersey': 'Apex Pro Esports Jersey',
                    'bag': 'Campus Minimalist Tote (Bag)',
                    'tshirt': 'Quantum Boxy Cotton Tee',
                    'hoodie': 'AeroDrop Heavyweight Hoodie',
                    'cap': 'Heritage 6-Panel Snapback Cap',
                };
                window.showToast('info', 'Active Garment: ' + (names[type] || type));
            }
        },

        switchView(v) {
            this.activeView = v;
            if (this.editor) this.editor.switchView(v);
            this.applyGarmentLayout();
        },

        setProductColor(hex) {
            this.productColor = hex;
            if (this.editor) this.editor.productColor = hex;
            this.recalculateCost();
        },

        zoomIn() {
            this.zoomLevel = Math.min(1.4, Math.round((this.zoomLevel + 0.1) * 10) / 10);
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
        },

        zoomOut() {
            this.zoomLevel = Math.max(0.6, Math.round((this.zoomLevel - 0.1) * 10) / 10);
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
        },

        resetZoom() {
            this.zoomLevel = 1.0;
            this.$nextTick(() => {
                if (this.editor) this.editor.canvas.calcOffset();
            });
        },

        undo() {
            if (this.editor) this.editor.undo();
        },

        redo() {
            if (this.editor) this.editor.redo();
        },

        resetDesign() {
            if (!this.editor) return;
            this.editor.canvas.clear();
            this.editor.canvas.backgroundColor = 'transparent';
            this.editor.canvas.renderAll();
            this.editor.pushHistory();
            this.editor.updateLayers();
            this.editor.checkBounds();
            this.selectedProps = null;
        },

        fitArtworkWithinBounds() {
            if (!this.editor) return;
            const objects = this.editor.canvas.getObjects();
            const cw = this.editor.canvas.width;
            const ch = this.editor.canvas.height;

            objects.forEach(obj => {
                const bound = obj.getBoundingRect(true, true);
                if (bound.width > cw - 20) {
                    obj.scaleToWidth(cw - 30);
                }
                if (bound.height > ch - 20) {
                    obj.scaleToHeight(ch - 30);
                }
                obj.center();
                obj.setCoords();
            });

            this.editor.canvas.renderAll();
            this.editor.checkBounds();
            this.editor.pushHistory();
        },

        /* ==================== ASSET INSERTION ==================== */
        handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.uploadFile(file);
        },

        handleDrop(e) {
            this.dragOver = false;
            const file = e.dataTransfer.files[0];
            if (!file) return;
            this.uploadFile(file);
        },

        uploadFile(file) {
            if (!this.editor) {
                let attempts = 0;
                const checkInterval = setInterval(() => {
                    attempts++;
                    if (this.editor) {
                        clearInterval(checkInterval);
                        this.uploadFile(file);
                    } else if (attempts > 20) {
                        clearInterval(checkInterval);
                        if (typeof window.showToast === 'function') {
                            window.showToast('error', 'Editor is initializing. Please try again.');
                        }
                    }
                }, 100);
                return;
            }
            this.editor.uploadImage(file)
                .then(() => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', 'Image uploaded to canvas successfully!');
                    }
                })
                .catch((err) => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', err.message || 'Image upload failed');
                    }
                });
        },

        insertGraphic(svgUrl) {
            if (!this.editor || !svgUrl) return;
            this.editor.addImageFromUrl(svgUrl);
        },

        addText(type) {
            if (this.editor) this.editor.addText(type);
        },

        addShape(type) {
            if (this.editor) this.editor.addShape(type);
        },

        applyTemplate(key) {
            const theme = this.readyThemes[key];
            if (!theme || !this.editor) return;

            this.setProductColor(theme.color);
            this.designTitle = theme.name + ' Edition';
            this.resetDesign();
            this.editor.addImageFromUrl(theme.graphicSvg);
            
            setTimeout(() => {
                this.editor.addText('subheading');
                const activeObj = this.editor.canvas.getActiveObject();
                if (activeObj) {
                    activeObj.set({
                        text: theme.defaultText,
                        fontFamily: theme.fontFamily,
                        fill: theme.textColor,
                        top: 360,
                    });
                    this.editor.canvas.renderAll();
                    this.editor.pushHistory();
                }
            }, 100);

            if (typeof window.showToast === 'function') {
                window.showToast('success', 'Applied template: ' + theme.name);
            }
        },

        /* ==================== PROPERTY UPDATES ==================== */
        updateWidth(val) {
            if (this.editor) {
                this.editor.setObjectProperty('width', val);
                const obj = this.editor.canvas ? this.editor.canvas.getActiveObject() : null;
                if (obj && this.selectedProps) {
                    this.selectedProps.width = Math.round(obj.getScaledWidth());
                    this.selectedProps.height = Math.round(obj.getScaledHeight());
                }
            }
        },

        updateHeight(val) {
            if (this.editor) {
                this.editor.setObjectProperty('height', val);
                const obj = this.editor.canvas ? this.editor.canvas.getActiveObject() : null;
                if (obj && this.selectedProps) {
                    this.selectedProps.width = Math.round(obj.getScaledWidth());
                    this.selectedProps.height = Math.round(obj.getScaledHeight());
                }
            }
        },

        updateLeft(val) {
            if (this.editor) this.editor.setObjectProperty('left', val);
        },

        updateTop(val) {
            if (this.editor) this.editor.setObjectProperty('top', val);
        },

        updateAngle(val) {
            if (this.editor) this.editor.setObjectProperty('angle', val);
        },

        updateOpacity(val) {
            if (this.editor) this.editor.setObjectProperty('opacity', val);
        },

        align(mode) {
            if (this.editor) this.editor.alignObject(mode);
        },

        duplicateSelected() {
            if (this.editor) this.editor.duplicateSelected();
        },

        deleteSelected() {
            if (this.editor) this.editor.deleteSelected();
        },

        bringForward() {
            if (this.editor) this.editor.bringForward();
        },

        sendBackward() {
            if (this.editor) this.editor.sendBackward();
        },

        bringToFront() {
            if (this.editor) this.editor.bringToFront();
        },

        sendToBack() {
            if (this.editor) this.editor.sendToBack();
        },

        updateTextContent() {
            if (this.editor && this.selectedProps) {
                this.editor.setTextProperty('text', this.selectedProps.text);
            }
        },

        updateTextProperty(prop, val) {
            if (this.editor) this.editor.setTextProperty(prop, val);
        },

        toggleBold() {
            if (!this.selectedProps) return;
            const isBold = this.selectedProps.fontWeight === 'bold';
            this.selectedProps.fontWeight = isBold ? 'normal' : 'bold';
            this.updateTextProperty('fontWeight', this.selectedProps.fontWeight);
        },

        toggleItalic() {
            if (!this.selectedProps) return;
            const isItalic = this.selectedProps.fontStyle === 'italic';
            this.selectedProps.fontStyle = isItalic ? 'normal' : 'italic';
            this.updateTextProperty('fontStyle', this.selectedProps.fontStyle);
        },

        toggleUnderline() {
            if (!this.selectedProps) return;
            this.selectedProps.underline = !this.selectedProps.underline;
            this.updateTextProperty('underline', this.selectedProps.underline);
        },

        updateShapeProperty(prop, val) {
            if (this.editor) this.editor.setObjectProperty(prop, val);
        },

        /* ==================== LAYERS ==================== */
        selectLayer(idx) {
            if (this.editor) this.editor.selectLayerByIndex(idx);
        },

        toggleLayerVisibility(idx) {
            if (this.editor) this.editor.toggleLayerVisibility(idx);
        },

        toggleLayerLock(idx) {
            if (this.editor) this.editor.toggleLayerLock(idx);
        },

        deleteLayer(idx) {
            if (this.editor) this.editor.deleteLayerByIndex(idx);
        },

        /* ==================== SAVE & PERSISTENCE ==================== */
        async saveDesign() {
            if (!this.editor) return;
            this.saving = true;

            const fullConfig = this.editor.exportDesignJSON();
            let previewFront = null;
            let previewBack = null;

            if (typeof this.editor.getViewArtworkAsync === 'function') {
                previewFront = await this.editor.getViewArtworkAsync('front', 'png', 1.5);
                previewBack = await this.editor.getViewArtworkAsync('back', 'png', 1.5);
            } else {
                previewFront = this.editor.exportPrintArtwork('png', 1.5);
            }

            try {
                const res = await fetch("{{ route('editor.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        customization_id: this.customizationId || '',
                        title: this.designTitle,
                        product_color: this.productColor,
                        garment_size: this.garmentSize,
                        current_view: this.activeView,
                        fabric_id: this.selectedFabricId,
                        fabric_name: this.selectedFabricName,
                        jersey_pattern: this.jerseyPattern,
                        front_canvas: fullConfig.front_canvas,
                        back_canvas: fullConfig.back_canvas,
                        preview_front: previewFront,
                        preview_back: previewBack,
                    })
                });

                const data = await res.json();
                this.saving = false;

                if (data.success) {
                    if (data.customization_id) {
                        this.customizationId = data.customization_id;
                        window.history.replaceState({}, '', '?customization_id=' + data.customization_id);
                    }
                    if (typeof window.showToast === 'function') {
                        window.showToast('success', data.message);
                    }
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', data.message || 'Error saving design.');
                    }
                }
            } catch (err) {
                this.saving = false;
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Network error while saving design.');
                }
            }
        },

        /* ==================== VECTOR SILHOUETTE GENERATORS ==================== */
        getGarmentSvgString(type, view, color) {
            const c = color || '#1E1B4B';
            switch (type) {
                case 'jersey':
                    if (view === 'back') {
                        return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                            <path fill="${c}" d="M195,65 L270,120 L350,120 L425,65 L575,135 L510,250 L445,225 L445,640 L175,640 L175,225 L110,250 L45,135 Z" stroke="#334155" stroke-width="2" />
                            <path d="M195,65 L270,120 L175,225 L110,250 L45,135 Z" fill="rgba(255,255,255,0.08)" stroke="#475569" stroke-width="1.5" />
                            <path d="M425,65 L350,120 L445,225 L510,250 L575,135 Z" fill="rgba(255,255,255,0.08)" stroke="#475569" stroke-width="1.5" />
                            <path d="M175,225 L215,250 L215,640 L175,640 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                            <path d="M445,225 L405,250 L405,640 L445,640 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                            <path d="M260,115 C280,135 340,135 360,115 C340,125 280,125 260,115 Z" fill="rgba(0,0,0,0.35)" stroke="#64748B" stroke-width="2" />
                            <line x1="220" y1="180" x2="400" y2="180" stroke="rgba(124,58,237,0.4)" stroke-dasharray="4 4" stroke-width="2" />
                            <line x1="45" y1="135" x2="110" y2="250" stroke="#7C3AED" stroke-width="4" />
                            <line x1="575" y1="135" x2="510" y2="250" stroke="#7C3AED" stroke-width="4" />
                            <line x1="175" y1="630" x2="445" y2="630" stroke="rgba(0,0,0,0.25)" stroke-width="3" />
                        </svg>`;
                    }
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <path fill="${c}" d="M195,65 L270,120 L350,120 L425,65 L575,135 L510,250 L445,225 L445,640 L175,640 L175,225 L110,250 L45,135 Z" stroke="#334155" stroke-width="2" />
                        <path d="M195,65 L270,120 L175,225 L110,250 L45,135 Z" fill="rgba(255,255,255,0.08)" stroke="#475569" stroke-width="1.5" />
                        <path d="M425,65 L350,120 L445,225 L510,250 L575,135 Z" fill="rgba(255,255,255,0.08)" stroke="#475569" stroke-width="1.5" />
                        <path d="M175,225 L215,250 L215,640 L175,640 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                        <path d="M445,225 L405,250 L405,640 L445,640 Z" fill="rgba(0,0,0,0.3)" stroke="#475569" stroke-width="1.5" />
                        <path d="M268,120 L352,120 L310,165 Z" fill="rgba(0,0,0,0.35)" stroke="#64748B" stroke-width="2" />
                        <path d="M272,120 L310,158 L348,120" stroke="#7C3AED" stroke-width="4" fill="none" />
                        <line x1="45" y1="135" x2="110" y2="250" stroke="#7C3AED" stroke-width="4" />
                        <line x1="575" y1="135" x2="510" y2="250" stroke="#7C3AED" stroke-width="4" />
                        <line x1="175" y1="630" x2="445" y2="630" stroke="rgba(0,0,0,0.25)" stroke-width="3" />
                    </svg>`;

                case 'bag':
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <path d="M235,210 C235,40 250,25 310,25 C370,25 385,40 385,210" fill="none" stroke="#1E293B" stroke-width="20" stroke-linecap="round" />
                        <path d="M235,210 C235,40 250,25 310,25 C370,25 385,40 385,210" fill="none" stroke="#475569" stroke-width="12" stroke-linecap="round" />
                        <path fill="${c}" d="M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z" stroke="#334155" stroke-width="3" />
                        <rect x="120" y="200" width="380" height="25" fill="rgba(0,0,0,0.2)" stroke="#475569" stroke-width="1.5" />
                        <line x1="120" y1="225" x2="500" y2="225" stroke="rgba(255,255,255,0.15)" stroke-width="2" />
                        <g stroke="#94A3B8" stroke-width="1.5" fill="none">
                            <rect x="223" y="202" width="24" height="24" rx="2" />
                            <line x1="223" y1="202" x2="247" y2="226" />
                            <line x1="247" y1="202" x2="223" y2="226" />
                            <rect x="373" y="202" width="24" height="24" rx="2" />
                            <line x1="373" y1="202" x2="397" y2="226" />
                            <line x1="397" y1="202" x2="373" y2="226" />
                        </g>
                        <line x1="145" y1="225" x2="160" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                        <line x1="475" y1="225" x2="460" y2="640" stroke="rgba(0,0,0,0.25)" stroke-width="2" />
                        <line x1="160" y1="640" x2="460" y2="640" stroke="rgba(0,0,0,0.3)" stroke-width="2" />
                    </svg>`;

                case 'hoodie':
                    if (view === 'back') {
                        return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                            <path fill="${c}" d="M190,80 C230,120 390,120 430,80 L585,150 L520,380 L465,360 L465,640 L155,640 L155,360 L100,380 L35,150 Z" stroke="#334155" stroke-width="2" />
                            <path d="M190,80 C200,10 420,10 430,80 C390,105 230,105 190,80 Z" fill="${c}" stroke="#334155" stroke-width="2" />
                            <path d="M210,80 C230,35 390,35 410,80" stroke="rgba(0,0,0,0.25)" stroke-width="2" fill="none" />
                            <rect x="155" y="605" width="310" height="35" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="1.5" />
                        </svg>`;
                    }
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <path fill="${c}" d="M190,80 C230,120 390,120 430,80 L585,150 L520,380 L465,360 L465,640 L155,640 L155,360 L100,380 L35,150 Z" stroke="#334155" stroke-width="2" />
                        <path d="M195,85 C205,15 415,15 425,85 C390,55 230,55 195,85 Z" fill="rgba(0,0,0,0.25)" stroke="#475569" stroke-width="2" />
                        <path d="M210,80 C220,30 400,30 410,80 C380,65 240,65 210,80 Z" fill="${c}" />
                        <line x1="285" y1="110" x2="280" y2="230" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round" />
                        <circle cx="280" cy="235" r="5" fill="#94A3B8" />
                        <line x1="335" y1="110" x2="340" y2="230" stroke="#CBD5E1" stroke-width="4" stroke-linecap="round" />
                        <circle cx="340" cy="235" r="5" fill="#94A3B8" />
                        <path d="M215,480 L405,480 L435,595 L185,595 Z" fill="rgba(0,0,0,0.18)" stroke="#475569" stroke-width="2" />
                        <line x1="215" y1="480" x2="185" y2="595" stroke="rgba(255,255,255,0.15)" stroke-width="2" />
                        <line x1="405" y1="480" x2="435" y2="595" stroke="rgba(255,255,255,0.15)" stroke-width="2" />
                        <rect x="155" y="605" width="310" height="35" fill="rgba(0,0,0,0.22)" stroke="#475569" stroke-width="1.5" />
                    </svg>`;

                case 'cap':
                    if (view === 'back') {
                        return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                            <path fill="${c}" d="M140,430 C140,220 220,130 310,130 C400,130 480,220 480,430 Z" stroke="#334155" stroke-width="2" />
                            <line x1="310" y1="130" x2="310" y2="430" stroke="#475569" stroke-width="2" />
                            <ellipse cx="310" cy="130" rx="14" ry="10" fill="rgba(0,0,0,0.35)" stroke="#64748B" stroke-width="2" />
                            <path d="M250,430 C270,390 350,390 370,430 Z" fill="#0F172A" stroke="#475569" stroke-width="2" />
                            <rect x="260" y="420" width="100" height="18" rx="4" fill="#334155" />
                        </svg>`;
                    }
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <path fill="${c}" d="M140,430 C140,220 220,130 310,130 C400,130 480,220 480,430 Z" stroke="#334155" stroke-width="2" />
                        <line x1="310" y1="130" x2="310" y2="430" stroke="#475569" stroke-width="2" />
                        <path d="M310,130 C250,220 210,330 190,430" stroke="#475569" stroke-width="1.5" />
                        <path d="M310,130 C370,220 410,330 430,430" stroke="#475569" stroke-width="1.5" />
                        <ellipse cx="310" cy="130" rx="14" ry="10" fill="rgba(0,0,0,0.35)" stroke="#64748B" stroke-width="2" />
                        <path d="M120,430 C150,530 470,530 500,430 C420,470 200,470 120,430 Z" fill="rgba(0,0,0,0.3)" stroke="#334155" stroke-width="2" />
                        <path d="M140,435 C170,510 450,510 480,435" stroke="rgba(255,255,255,0.2)" stroke-width="1.5" fill="none" />
                    </svg>`;

                case 'tshirt':
                default:
                    if (view === 'back') {
                        return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                            <path fill="${c}" d="M200,60 C230,110 390,110 420,60 L570,140 L500,260 L440,230 L440,640 L180,640 L180,230 L120,260 L50,140 Z" stroke="#334155" stroke-width="2" />
                            <path d="M200,60 C230,85 390,85 420,60 C390,75 230,75 200,60 Z" fill="rgba(0,0,0,0.25)" stroke="#475569" stroke-width="2" />
                            <line x1="180" y1="230" x2="165" y2="120" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                            <line x1="440" y1="230" x2="455" y2="120" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                            <line x1="180" y1="620" x2="440" y2="620" stroke="rgba(0,0,0,0.18)" stroke-width="2" />
                        </svg>`;
                    }
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
                        <path fill="${c}" d="M200,60 C230,110 390,110 420,60 L570,140 L500,260 L440,230 L440,640 L180,640 L180,230 L120,260 L50,140 Z" stroke="#334155" stroke-width="2" />
                        <path d="M200,60 C230,115 390,115 420,60 C390,95 230,95 200,60 Z" fill="rgba(0,0,0,0.25)" stroke="#475569" stroke-width="2" />
                        <line x1="180" y1="230" x2="165" y2="120" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                        <line x1="440" y1="230" x2="455" y2="120" stroke="rgba(255,255,255,0.12)" stroke-width="2" />
                        <line x1="180" y1="620" x2="440" y2="620" stroke="rgba(0,0,0,0.18)" stroke-width="2" />
                    </svg>`;
            }
        },

        loadSvgImage(svgString) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('Failed to render SVG garment silhouette'));
                img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svgString);
            });
        },

        loadImage(src) {
            return new Promise((resolve) => {
                if (!src) return resolve(null);
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        },

        drawCanvasRoundRect(ctx, x, y, width, height, radius, fill, stroke) {
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
            if (fill) ctx.fill();
            if (stroke) ctx.stroke();
        },

        async renderSingleMockupCanvas(view, artworkDataUrl) {
            const canvas = document.createElement('canvas');
            canvas.width = 620;
            canvas.height = 680;
            const ctx = canvas.getContext('2d');

            const svgStr = this.getGarmentSvgString(this.garmentType, view, this.productColor);
            const garmentImg = await this.loadSvgImage(svgStr);
            ctx.drawImage(garmentImg, 0, 0, 620, 680);

            if (artworkDataUrl) {
                const artImg = await this.loadImage(artworkDataUrl);
                if (artImg) {
                    let artX = 130, artY = 130, artW = 360, artH = 460;
                    if (this.garmentType === 'cap') {
                        artX = 180; artY = 220; artW = 260; artH = 180;
                    }
                    ctx.drawImage(artImg, artX, artY, artW, artH);
                }
            }
            return canvas;
        },

        async renderCombinedStudioMockup(frontArtUrl, backArtUrl) {
            const canvas = document.createElement('canvas');
            canvas.width = 1440;
            canvas.height = 820;
            const ctx = canvas.getContext('2d');

            // 1. Studio Backdrop (Dark modern gradient)
            const bgGrad = ctx.createLinearGradient(0, 0, 1440, 820);
            bgGrad.addColorStop(0, '#0B0F19');
            bgGrad.addColorStop(0.5, '#0F172A');
            bgGrad.addColorStop(1, '#111827');
            ctx.fillStyle = bgGrad;
            ctx.fillRect(0, 0, 1440, 820);

            // Ambient spot glows behind mockups
            const glowFront = ctx.createRadialGradient(380, 440, 40, 380, 440, 340);
            glowFront.addColorStop(0, 'rgba(124, 58, 237, 0.16)');
            glowFront.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = glowFront;
            ctx.fillRect(30, 90, 700, 700);

            const glowBack = ctx.createRadialGradient(1060, 440, 40, 1060, 440, 340);
            glowBack.addColorStop(0, 'rgba(6, 182, 212, 0.14)');
            glowBack.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = glowBack;
            ctx.fillRect(710, 90, 700, 700);

            // Vertical Center Studio Divider
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.08)';
            ctx.lineWidth = 1;
            ctx.setLineDash([6, 6]);
            ctx.beginPath();
            ctx.moveTo(720, 110);
            ctx.lineTo(720, 750);
            ctx.stroke();
            ctx.setLineDash([]);

            // 2. Render Mockup Views
            const frontCanvas = await this.renderSingleMockupCanvas('front', frontArtUrl);
            ctx.drawImage(frontCanvas, 70, 95, 580, 636);

            const backCanvas = await this.renderSingleMockupCanvas('back', backArtUrl);
            ctx.drawImage(backCanvas, 790, 95, 580, 636);

            // 3. Top Header
            ctx.fillStyle = '#A78BFA';
            ctx.font = 'bold 20px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('CAMPUSDROP', 60, 48);

            ctx.fillStyle = '#64748B';
            ctx.font = '600 13px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('• 3D DIGITAL MERCH STUDIO', 215, 48);

            ctx.fillStyle = '#F8FAFC';
            ctx.font = 'bold 22px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText(this.designTitle || 'Custom Campus Merch', 60, 80);

            // Right header color & size pill
            const pillX = 1170;
            const pillY = 38;
            ctx.fillStyle = 'rgba(30, 41, 59, 0.85)';
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
            ctx.lineWidth = 1;
            this.drawCanvasRoundRect(ctx, pillX, pillY, 210, 36, 18, true, true);

            ctx.fillStyle = this.productColor;
            ctx.beginPath();
            ctx.arc(pillX + 22, pillY + 18, 9, 0, Math.PI * 2);
            ctx.fill();
            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 1.5;
            ctx.stroke();

            ctx.fillStyle = '#E2E8F0';
            ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText(`SIZE: ${(this.garmentSize || 'M').toUpperCase()}  •  ${this.productColor.toUpperCase()}`, pillX + 42, pillY + 23);

            // 4. View Indicator Badges
            // Front View Badge
            const fBadgeX = 290;
            const fBadgeY = 746;
            ctx.fillStyle = 'rgba(124, 58, 237, 0.25)';
            ctx.strokeStyle = '#7C3AED';
            ctx.lineWidth = 1.5;
            this.drawCanvasRoundRect(ctx, fBadgeX, fBadgeY, 140, 32, 16, true, true);
            ctx.fillStyle = '#DDD6FE';
            ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('FRONT VIEW', fBadgeX + 28, fBadgeY + 21);

            // Back View Badge
            const bBadgeX = 1010;
            const bBadgeY = 746;
            ctx.fillStyle = 'rgba(16, 185, 129, 0.25)';
            ctx.strokeStyle = '#10B981';
            ctx.lineWidth = 1.5;
            this.drawCanvasRoundRect(ctx, bBadgeX, bBadgeY, 140, 32, 16, true, true);
            ctx.fillStyle = '#A7F3D0';
            ctx.font = 'bold 12px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('BACK VIEW', bBadgeX + 32, bBadgeY + 21);

            // 5. Studio Footer
            ctx.fillStyle = '#475569';
            ctx.font = '500 11px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.fillText('CampusDrop Studio Edition • High Definition Commercial Apparel Render • 300 DPI Ready', 60, 796);

            const dateStr = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            ctx.fillText(`Rendered on ${dateStr}`, 1260, 796);

            return canvas;
        },

        /* ==================== EXPORT ENGINE ==================== */
        async exportCombinedMockup() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Generating combined Front & Back mockup...');
            }

            try {
                const frontArt = await this.editor.getViewArtworkAsync('front', 'png', 2);
                const backArt = await this.editor.getViewArtworkAsync('back', 'png', 2);
                const composite = await this.renderCombinedStudioMockup(frontArt, backArt);

                const dataUrl = composite.toDataURL('image/jpeg', 0.95);
                const a = document.createElement('a');
                a.href = dataUrl;
                a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_FRONT_BACK_MOCKUP.jpg';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded Front & Back combined mockup!');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to generate combined mockup: ' + err.message);
                }
            }
        },

        async exportMockupPNG(view = null) {
            if (!this.editor) return;
            const targetView = view || this.activeView;

            try {
                const artworkUrl = await this.editor.getViewArtworkAsync(targetView, 'png', 2);
                const canvas = await this.renderSingleMockupCanvas(targetView, artworkUrl);

                const dataUrl = canvas.toDataURL('image/png');
                const a = document.createElement('a');
                a.href = dataUrl;
                a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '_' + this.garmentType.toUpperCase() + '_' + targetView.toUpperCase() + '_MOCKUP.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);

                if (typeof window.showToast === 'function') {
                    window.showToast('info', 'Downloaded ' + targetView.toUpperCase() + ' ' + this.garmentType.toUpperCase() + ' mockup.');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to export mockup: ' + err.message);
                }
            }
        },

        async exportBothSeparateMockups() {
            if (!this.editor) return;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Exporting Front and Back mockups...');
            }
            await this.exportMockupPNG('front');
            setTimeout(async () => {
                await this.exportMockupPNG('back');
            }, 500);
        },

        exportPrintPNG() {
            if (!this.editor) return;
            const dataUrl = this.editor.exportPrintArtwork('png', 3);
            const a = document.createElement('a');
            a.href = dataUrl;
            a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop_design') + '_PRINT_300DPI.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Downloaded print-ready transparent PNG.');
            }
        },

        exportJSON() {
            if (!this.editor) return;
            const fullJson = this.editor.exportDesignJSON();
            const blob = new Blob([JSON.stringify(fullJson, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop') + '.campusdrop.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Downloaded editable project JSON.');
            }
        },

        /* ==================== 3D PREVIEW MODAL ==================== */
        open3DPreview() {
            if (!this.editor) return;
            this.show3DModal = true;
            setTimeout(async () => {
                const container = document.getElementById('modal-3d-viewport');
                if (!container) return;

                const target3dType = this.garmentType === 'bag' ? 'tote' : this.garmentType;

                if (!this.threeEngine) {
                    this.threeEngine = new window.Customizer3D('modal-3d-viewport', {
                        productType: target3dType,
                        defaultColor: this.productColor,
                    });
                } else {
                    if (typeof this.threeEngine.setProductType === 'function') {
                        this.threeEngine.setProductType(target3dType);
                    }
                    this.threeEngine.setProductColor(this.productColor);
                }

                if (typeof this.threeEngine.onWindowResize === 'function') {
                    this.threeEngine.onWindowResize();
                }

                // Apply current 2D canvas artwork for both sides directly as 3D garment decals
                try {
                    const frontData = await this.editor.getViewArtworkAsync('front', 'png', 2);
                    if (frontData && this.threeEngine) {
                        this.threeEngine.setArtwork(frontData, 'front');
                    }
                    const backData = await this.editor.getViewArtworkAsync('back', 'png', 2);
                    if (backData && this.threeEngine) {
                        this.threeEngine.setArtwork(backData, 'back');
                    }
                } catch (err) {
                    console.warn('Fallback to active view decal:', err);
                    const currentArtworkDataUrl = this.editor.exportPrintArtwork('png', 2);
                    if (currentArtworkDataUrl && this.threeEngine) {
                        this.threeEngine.setArtwork(currentArtworkDataUrl, this.activeView);
                    }
                }
            }, 80);
        },

        close3DPreview() {
            this.show3DModal = false;
        },

        /* ==================== PRINT COST CALCULATOR ==================== */
        openCostModal() {
            this.showCostModal = true;
            this.recalculateCost();
        },

        async recalculateCost() {
            try {
                const res = await fetch("{{ route('api.editor.calculate-cost') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        quantity: this.costQty,
                        print_method: this.costMethod,
                        print_locations: this.costLocations,
                        product_color: this.productColor,
                        fabric_id: this.selectedFabricId,
                        is_within_bounds: this.isWithinBounds,
                        estimated_dpi: 300,
                    })
                });

                const data = await res.json();
                if (data.success) {
                    this.costCalculation = data.calculation;
                    this.costWarnings = data.warnings;
                    this.costRecommendations = data.recommendations;
                }
            } catch (err) {
                console.error('Cost calculation error:', err);
            }
        },

        /* ==================== DIRECT ORDERING ENGINE ==================== */
        async proceedToOrder(customQty = null) {
            if (!this.editor) return;
            this.ordering = true;
            if (typeof window.showToast === 'function') {
                window.showToast('info', 'Saving your custom design for checkout...');
            }

            try {
                // Save design to database first to get customization_id
                const fullConfig = this.editor.exportDesignJSON();
                let previewFront = null;
                let previewBack = null;

                if (typeof this.editor.getViewArtworkAsync === 'function') {
                    previewFront = await this.editor.getViewArtworkAsync('front', 'png', 1.5);
                    previewBack = await this.editor.getViewArtworkAsync('back', 'png', 1.5);
                } else {
                    previewFront = this.editor.exportPrintArtwork('png', 1.5);
                }

                const res = await fetch("{{ route('editor.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        customization_id: this.customizationId || '',
                        title: this.designTitle,
                        product_color: this.productColor,
                        garment_size: this.garmentSize,
                        current_view: this.activeView,
                        fabric_id: this.selectedFabricId,
                        fabric_name: this.selectedFabricName,
                        jersey_pattern: this.jerseyPattern,
                        front_canvas: fullConfig.front_canvas,
                        back_canvas: fullConfig.back_canvas,
                        preview_front: previewFront,
                        preview_back: previewBack,
                    })
                });

                const data = await res.json();
                this.ordering = false;

                if (data.success && data.customization_id) {
                    this.customizationId = data.customization_id;
                    const targetQty = customQty || this.costQty || 1;
                    const checkoutUrl = "{{ route('checkout') }}?customization_id=" + data.customization_id +
                        "&product_id=" + this.productId +
                        "&size=" + encodeURIComponent(this.garmentSize) +
                        "&color=" + encodeURIComponent(this.productColor) +
                        "&fabric=" + encodeURIComponent(this.selectedFabricName || '') +
                        "&quantity=" + targetQty;

                    window.location.href = checkoutUrl;
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', data.message || 'Could not prepare order.');
                    }
                }
            } catch (err) {
                this.ordering = false;
                console.error(err);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Error preparing order: ' + err.message);
                }
            }
        },

        async proceedToBulkOrder() {
            this.showCostModal = false;
            await this.proceedToOrder(this.costQty);
        }
    };
}
</script>
@endpush
@endsection

