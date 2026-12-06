@extends('layouts.app')

@section('title', '3D Product Customizer Studio — CampusDrop')

@section('content')
<div class="min-h-[calc(100vh-140px)] bg-slate-950 flex flex-col lg:flex-row relative overflow-hidden" x-data="customizerApp()">
    
    <!-- LEFT / MAIN: 3D VIEWPORT -->
    <div class="flex-1 flex flex-col relative h-[55vh] lg:h-auto border-b lg:border-b-0 lg:border-r border-slate-800/80 bg-grid-pattern">
        
        <!-- Top Studio Toolbar -->
        <div class="absolute top-4 left-4 right-4 z-20 flex items-center justify-between pointer-events-none">
            <!-- View Controls -->
            <div class="pointer-events-auto flex items-center gap-1.5 p-1.5 rounded-2xl glass-panel shadow-xl">
                <button type="button" @click="setView('front')" :class="view === 'front' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-xl text-xs transition">
                    Front
                </button>
                <button type="button" @click="setView('back')" :class="view === 'back' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-xl text-xs transition">
                    Back
                </button>
                <button type="button" @click="setView('left')" :class="view === 'left' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-xl text-xs transition">
                    Left Side
                </button>
                <button type="button" @click="setView('right')" :class="view === 'right' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-xl text-xs transition">
                    Right Side
                </button>
            </div>

            <!-- Undo / Redo / Reset Camera -->
            <div class="pointer-events-auto flex items-center gap-1.5 p-1.5 rounded-2xl glass-panel shadow-xl">
                <button type="button" @click="undo()" title="Undo" class="p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                </button>
                <button type="button" @click="redo()" title="Redo" class="p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                </button>
                <button type="button" @click="resetCamera()" title="Reset Camera View" class="p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>
        </div>

        <!-- 3D Three.js Canvas Container -->
        <div id="customizer-3d-viewport" class="w-full h-full cursor-grab active:cursor-grabbing flex items-center justify-center relative">
            <div class="text-center text-xs text-slate-500 space-y-2 pointer-events-none">
                <div class="w-8 h-8 mx-auto border-2 border-violet-500 border-t-transparent rounded-full animate-spin"></div>
                <div>Loading Interactive 3D Canvas...</div>
            </div>
        </div>

        <!-- Bottom Viewport Information -->
        <div class="absolute bottom-4 left-4 z-20 pointer-events-none">
            <div class="glass-panel px-3.5 py-1.5 rounded-xl text-xs text-slate-400 backdrop-blur-md shadow-lg flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Model: <strong class="text-white capitalize" x-text="productType">Hoodie</strong></span>
                <span class="text-slate-600">|</span>
                <span>Drag to Rotate 360° &bull; Scroll to Zoom</span>
            </div>
        </div>
    </div>

    <!-- RIGHT: CUSTOMIZATION CONTROL PANEL -->
    <div class="w-full lg:w-[480px] xl:w-[520px] flex flex-col bg-slate-900/90 border-l border-slate-800 overflow-y-auto max-h-[85vh] lg:max-h-[calc(100vh-140px)] p-6 space-y-6">
        
        <!-- Header & Product Switcher -->
        <div class="space-y-3 pb-4 border-b border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Interactive Studio</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-500/20 text-violet-300">
                    Real-Time 3D Engine
                </span>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Select Garment Silhouette</label>
                <select x-model="productType" @change="switchProductType()" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                    <option value="hoodie">AeroDrop Heavyweight Hoodie (320 GSM)</option>
                    <option value="tshirt">Quantum Boxy-Fit Heavy Cotton Tee (220 GSM)</option>
                    <option value="jersey">Apex Pro Esports Honeycomb Jersey</option>
                    <option value="cap">Heritage 6-Panel Structured Snapback</option>
                    <option value="tote">Campus Minimalist Heavy Canvas Tote (16 oz)</option>
                </select>
            </div>

            <!-- 🎨 2D Design Studio Direct Switcher -->
            <div class="mt-3 p-3 rounded-2xl bg-gradient-to-r from-violet-950/70 via-indigo-950/70 to-slate-900 border border-violet-500/30 flex items-center justify-between gap-3 shadow-lg">
                <div class="space-y-0.5">
                    <div class="text-xs font-bold text-white flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-violet-400 animate-pulse"></span>
                        <span>Full Cursor Controls (Move, Resize, Text)</span>
                    </div>
                    <div class="text-[11px] text-slate-300">
                        Design on this <strong class="text-violet-300 uppercase" x-text="productType"></strong> using cursor handles, typography, and layers in the 2D Studio.
                    </div>
                </div>
                <a :href="'{{ route('editor.index') }}?product_id=' + (productType === 'jersey' ? 3 : (productType === 'tote' ? 5 : (productType === 'hoodie' ? 1 : (productType === 'cap' ? 4 : 2)))) + '&color=' + encodeURIComponent(currentColor)" 
                   class="px-3.5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs whitespace-nowrap shadow-md shadow-violet-600/30 transition shrink-0 flex items-center gap-1">
                    <span>2D Studio</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- 🎨 READY THEME DESIGNS (1-CLICK PRESETS) -->
        <div class="space-y-3 pb-4 border-b border-slate-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-white">🎨 Ready Theme Designs</span>
                    <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">1-Click Apply</span>
                </div>
                <span class="text-[11px] text-slate-400" x-text="activeThemeName">Select Theme</span>
            </div>

            <!-- Ready Themes Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                <!-- Theme 1: Cyber Mecha -->
                <button type="button" @click="applyTheme('cyber_mecha')" 
                    :class="selectedThemeKey === 'cyber_mecha' ? 'border-cyan-400 bg-cyan-950/40 shadow-lg shadow-cyan-500/20 ring-1 ring-cyan-400' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#0F172A] border border-cyan-400"></span>
                        <span class="text-[10px] font-mono text-cyan-400 font-bold">BUET</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-cyan-300 transition">Cyber Mecha</div>
                        <div class="text-[10px] text-slate-400 truncate">Robotics // 2026</div>
                    </div>
                </button>

                <!-- Theme 2: DU 1921 Varsity -->
                <button type="button" @click="applyTheme('du_varsity')" 
                    :class="selectedThemeKey === 'du_varsity' ? 'border-rose-400 bg-rose-950/40 shadow-lg shadow-rose-500/20 ring-1 ring-rose-400' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#881337] border border-rose-300"></span>
                        <span class="text-[10px] font-mono text-rose-300 font-bold">DU</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-rose-300 transition">DU Heritage</div>
                        <div class="text-[10px] text-slate-400 truncate">Varsity // 1921</div>
                    </div>
                </button>

                <!-- Theme 3: NSU CyberFest -->
                <button type="button" @click="applyTheme('nsu_cyberfest')" 
                    :class="selectedThemeKey === 'nsu_cyberfest' ? 'border-purple-400 bg-purple-950/40 shadow-lg shadow-purple-500/20 ring-1 ring-purple-400' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#1E1B4B] border border-purple-400"></span>
                        <span class="text-[10px] font-mono text-purple-400 font-bold">NSU</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-purple-300 transition">NSU CyberFest</div>
                        <div class="text-[10px] text-slate-400 truncate">ACM // Hackathon</div>
                    </div>
                </button>

                <!-- Theme 4: Apex Esports -->
                <button type="button" @click="applyTheme('apex_esports')" 
                    :class="selectedThemeKey === 'apex_esports' ? 'border-amber-400 bg-amber-950/40 shadow-lg shadow-amber-500/20 ring-1 ring-amber-400' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#172033] border border-amber-400"></span>
                        <span class="text-[10px] font-mono text-amber-400 font-bold">PRO</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-amber-300 transition">Apex Esports</div>
                        <div class="text-[10px] text-slate-400 truncate">Gaming // Crest</div>
                    </div>
                </button>

                <!-- Theme 5: Urban Minimal -->
                <button type="button" @click="applyTheme('urban_minimal')" 
                    :class="selectedThemeKey === 'urban_minimal' ? 'border-slate-200 bg-slate-800/80 shadow-lg shadow-slate-500/20 ring-1 ring-slate-200' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#F8FAFC] border border-slate-400"></span>
                        <span class="text-[10px] font-mono text-slate-300 font-bold">URBAN</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-slate-200 transition">AeroDrop Minimal</div>
                        <div class="text-[10px] text-slate-400 truncate">Studio // Barcode</div>
                    </div>
                </button>

                <!-- Theme 6: CSE Matrix -->
                <button type="button" @click="applyTheme('cse_matrix')" 
                    :class="selectedThemeKey === 'cse_matrix' ? 'border-emerald-400 bg-emerald-950/40 shadow-lg shadow-emerald-500/20 ring-1 ring-emerald-400' : 'border-slate-800 bg-slate-950/80 hover:border-slate-700 hover:bg-slate-800/60'"
                    class="p-2.5 rounded-xl border text-left transition flex flex-col justify-between group">
                    <div class="flex items-center justify-between w-full mb-1">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#064E3B] border border-emerald-400"></span>
                        <span class="text-[10px] font-mono text-emerald-400 font-bold">CSE</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white group-hover:text-emerald-300 transition">CSE Matrix</div>
                        <div class="text-[10px] text-slate-400 truncate">Chip // Binary</div>
                    </div>
                </button>
            </div>
        </div>

        <!-- Color & Fabric Material Selection -->
        <div class="space-y-3 pb-4 border-b border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-white">Fabric Color & Finish</span>
                <span class="text-[11px] font-mono text-cyan-300" x-text="(window.cdHexToCmyk ? window.cdHexToCmyk(currentColor).formatted : currentColor) + ' • ' + currentColor">CMYK(64, 45, 0, 84) • #0F172A</span>
            </div>

            <!-- Color Swatches -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" @click="setColor('#0F172A')" class="w-8 h-8 rounded-full bg-[#0F172A] border-2 transition" :class="currentColor === '#0F172A' ? 'border-violet-400 scale-110 shadow-lg shadow-violet-500/30' : 'border-slate-700'" title="Obsidian Black"></button>
                <button type="button" @click="setColor('#7C3AED')" class="w-8 h-8 rounded-full bg-[#7C3AED] border-2 transition" :class="currentColor === '#7C3AED' ? 'border-white scale-110 shadow-lg shadow-violet-500/30' : 'border-slate-700'" title="Electric Violet"></button>
                <button type="button" @click="setColor('#F8FAFC')" class="w-8 h-8 rounded-full bg-[#F8FAFC] border-2 transition" :class="currentColor === '#F8FAFC' ? 'border-cyan-400 scale-110 shadow-lg shadow-cyan-500/30' : 'border-slate-700'" title="Arctic White"></button>
                <button type="button" @click="setColor('#1E1B4B')" class="w-8 h-8 rounded-full bg-[#1E1B4B] border-2 transition" :class="currentColor === '#1E1B4B' ? 'border-indigo-400 scale-110 shadow-lg shadow-indigo-500/30' : 'border-slate-700'" title="Midnight Indigo"></button>
                <button type="button" @click="setColor('#064E3B')" class="w-8 h-8 rounded-full bg-[#064E3B] border-2 transition" :class="currentColor === '#064E3B' ? 'border-emerald-400 scale-110 shadow-lg shadow-emerald-500/30' : 'border-slate-700'" title="Forest Green"></button>
                <button type="button" @click="setColor('#881337')" class="w-8 h-8 rounded-full bg-[#881337] border-2 transition" :class="currentColor === '#881337' ? 'border-rose-400 scale-110 shadow-lg shadow-rose-500/30' : 'border-slate-700'" title="Crimson Ruby"></button>
                <button type="button" @click="setColor('#374151')" class="w-8 h-8 rounded-full bg-[#374151] border-2 transition" :class="currentColor === '#374151' ? 'border-slate-300 scale-110' : 'border-slate-700'" title="Heather Charcoal"></button>
            </div>

            <!-- Fabric Texture Finish -->
            <div class="grid grid-cols-3 gap-2 pt-2">
                <button type="button" @click="setFinish('standard')" :class="fabricFinish === 'standard' ? 'border-violet-500 bg-violet-500/20 text-white' : 'border-slate-700 bg-slate-950 text-slate-400'" class="p-2 rounded-xl border text-xs font-semibold text-center transition">
                    Combed Cotton
                </button>
                <button type="button" @click="setFinish('fleece')" :class="fabricFinish === 'fleece' ? 'border-violet-500 bg-violet-500/20 text-white' : 'border-slate-700 bg-slate-950 text-slate-400'" class="p-2 rounded-xl border text-xs font-semibold text-center transition">
                    French Terry
                </button>
                <button type="button" @click="setFinish('dryfit')" :class="fabricFinish === 'dryfit' ? 'border-violet-500 bg-violet-500/20 text-white' : 'border-slate-700 bg-slate-950 text-slate-400'" class="p-2 rounded-xl border text-xs font-semibold text-center transition">
                    DryFit Mesh
                </button>
            </div>
        </div>

        <!-- Artwork & Layer Controls -->
        <div class="space-y-4 pb-4 border-b border-slate-800">
            <!-- Active Placement Side Tab -->
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-white">Active Placement Zone</span>
                <div class="flex items-center gap-1 p-1 bg-slate-950 rounded-xl border border-slate-800">
                    <button type="button" @click="setSide('front')" :class="activeSide === 'front' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-2.5 py-1 rounded-lg text-xs transition">
                        Front
                    </button>
                    <button type="button" @click="setSide('back')" :class="activeSide === 'back' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-2.5 py-1 rounded-lg text-xs transition">
                        Back
                    </button>
                </div>
            </div>

            <!-- Upload Custom Artwork -->
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5">Upload Custom Logo / Artwork</label>
                <div class="flex items-center gap-3">
                    <input type="file" id="artwork-upload" accept="image/*" @change="uploadImage($event)" class="hidden">
                    <label for="artwork-upload" class="flex-1 py-2.5 px-4 rounded-xl bg-slate-950 hover:bg-slate-800 border border-slate-700 hover:border-violet-500 text-xs text-center font-semibold text-slate-300 cursor-pointer transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Choose PNG / SVG / JPG</span>
                    </label>
                    <a href="{{ route('ai-studio.index') }}" title="Generate with AI Studio" class="p-2.5 rounded-xl bg-violet-600/20 hover:bg-violet-600 border border-violet-500/40 text-violet-300 hover:text-white transition">
                        ✨ AI Studio
                    </a>
                </div>

                <!-- Active Artwork Preview & Remove Button -->
                <div x-show="hasArtwork" class="mt-2.5 p-2 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <img :src="artworkPreviewUrl" alt="Artwork Preview" class="w-10 h-10 object-contain rounded-lg bg-slate-900 border border-slate-700 p-0.5">
                        <div>
                            <div class="text-xs font-semibold text-white">Active Graphic Applied</div>
                            <div class="text-[10px] text-slate-400">Positioned on <span class="capitalize font-bold text-violet-400" x-text="activeSide">front</span></div>
                        </div>
                    </div>
                    <button type="button" @click="clearArtwork()" class="px-2.5 py-1 text-[11px] font-semibold text-rose-400 hover:text-white hover:bg-rose-950/60 rounded-lg border border-rose-900/60 transition">
                        Remove
                    </button>
                </div>
            </div>

            <!-- Add Custom Typography -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-semibold text-slate-400">Custom Typography / Name</label>
                    <button type="button" x-show="customText.length > 0" @click="clearText()" class="text-[11px] text-slate-500 hover:text-rose-400 transition">
                        Clear Text
                    </button>
                </div>
                <input type="text" x-model="customText" @input="updateText()" placeholder="e.g. BUET ROBOTICS // 2026" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Font Family</label>
                        <select x-model="fontFamily" @change="updateFont()" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            <option value="'Space Grotesk', sans-serif">Space Grotesk (Tech)</option>
                            <option value="'Plus Jakarta Sans', sans-serif">Jakarta Sans (Clean)</option>
                            <option value="'Courier New', monospace">Cyber Monospace</option>
                            <option value="'Times New Roman', serif">Collegiate Varsity</option>
                            <option value="Impact, 'Arial Black', sans-serif">Streetwear Impact</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Text Color (CMYK)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="textColor" @input="updateTextColor()" class="w-8 h-8 rounded-lg bg-slate-950 border border-slate-700 cursor-pointer shrink-0">
                            <span class="text-[10px] font-mono text-cyan-300 truncate" x-text="window.cdHexToCmyk ? window.cdHexToCmyk(textColor).short : textColor">C0 M0 Y0 K0</span>
                        </div>
                    </div>
                </div>

                <!-- Text Placement & Size Option -->
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Text Position</label>
                        <select x-model="textPosition" @change="updateTextPosition()" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            <option value="below">Below Graphic</option>
                            <option value="above">Above Graphic</option>
                            <option value="center">Chest Center</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Font Size</label>
                        <select x-model="fontSize" @change="updateFontSize()" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            <option value="56">Small (56px)</option>
                            <option value="72">Medium (72px)</option>
                            <option value="88">Large (88px)</option>
                            <option value="104">X-Large (104px)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Scale & Position Sliders -->
            <div class="space-y-3 pt-2">
                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span>Graphic & Text Scale</span>
                        <span x-text="artworkScale + 'x'">0.65x</span>
                    </div>
                    <input type="range" min="0.25" max="0.95" step="0.05" x-model="artworkScale" @input="updateScale()" class="w-full accent-violet-500 cursor-pointer">
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span>Vertical Position (Y)</span>
                        <span x-text="artworkY">0.05</span>
                    </div>
                    <input type="range" min="-0.25" max="0.25" step="0.02" x-model="artworkY" @input="updateY()" class="w-full accent-violet-500 cursor-pointer">
                </div>
            </div>
        </div>

        <!-- Action CTAs: Save & Checkout -->
        <div class="space-y-3 pt-2">
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1">Customization Project Title</label>
                <input type="text" x-model="designTitle" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="saveCustomization()" :disabled="saving" class="w-full py-3 rounded-xl bg-slate-800 hover:bg-slate-700 font-bold text-xs text-white border border-slate-700 transition flex items-center justify-center gap-1.5">
                    <span x-show="!saving">💾 Save Design</span>
                    <span x-show="saving">Saving...</span>
                </button>

                <button type="button" @click="proceedToOrder()" class="w-full py-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-xs text-white shadow-lg shadow-violet-600/30 transition flex items-center justify-center gap-1.5">
                    <span>Order / Bulk Drop</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
function customizerApp() {
    return {
        productType: '{{ $selectedProduct->default_model_type ?? "hoodie" }}',
        productId: '{{ $selectedProduct->id ?? 1 }}',
        currentColor: '#0F172A',
        fabricFinish: 'standard',
        view: 'front',
        activeSide: 'front',
        customText: '',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: '72',
        textColor: '#FFFFFF',
        textPosition: 'below',
        artworkScale: 0.65,
        artworkY: 0.05,
        designTitle: '{{ $importedTitle ?? "My Campus Custom Design" }}',
        selectedThemeKey: '',
        activeThemeName: 'Custom Mode',
        hasArtwork: false,
        artworkPreviewUrl: '',
        saving: false,
        engine: null,

        init() {
            const startEngine = () => {
                if (typeof window.Customizer3D === 'undefined') {
                    setTimeout(startEngine, 40);
                    return;
                }
                if (this.engine) return;

                this.engine = new window.Customizer3D('customizer-3d-viewport', {
                    productType: this.productType,
                    defaultColor: this.currentColor,
                });

                // Auto-load imported artwork from AI Studio or Design record
                @if(!empty($importedArtwork))
                    this.hasArtwork = true;
                    this.artworkPreviewUrl = '{{ $importedArtwork }}';
                    this.engine.setArtwork('{{ $importedArtwork }}', 'front');
                @elseif(!empty($preloadedDesign) && !empty($preloadedDesign->print_file_url))
                    this.hasArtwork = true;
                    this.artworkPreviewUrl = '{{ $preloadedDesign->print_file_url }}';
                    this.engine.setArtwork('{{ $preloadedDesign->print_file_url }}', 'front');
                @else
                    // Default to Cyber Mecha ready preset so user immediately sees a high-end 3D garment
                    this.applyTheme('cyber_mecha');
                @endif
            };

            this.$nextTick(() => {
                startEngine();
            });
        },

        switchProductType() {
            if (!this.engine) return;
            this.engine.buildModel(this.productType);
            this.engine.setProductColor(this.currentColor);
        },

        setColor(hex) {
            this.currentColor = hex;
            if (this.engine) this.engine.setProductColor(hex);
        },

        setFinish(finish) {
            this.fabricFinish = finish;
            if (this.engine) this.engine.setMaterialFinish(finish);
        },

        setView(v) {
            this.view = v;
            if (this.engine) this.engine.setView(v);
        },

        setSide(s) {
            this.activeSide = s;
            this.view = s;
            if (this.engine) {
                this.engine.setView(s);
                const layer = this.engine.layers[s];
                if (layer) {
                    this.customText = layer.text || '';
                    this.textColor = layer.textColor || '#FFFFFF';
                    this.fontFamily = layer.fontFamily || "'Space Grotesk', sans-serif";
                    this.fontSize = (layer.fontSize || 72).toString();
                    this.textPosition = layer.textPosition || 'below';
                    this.artworkScale = layer.scale || 0.65;
                    this.artworkY = layer.y || 0.05;
                    this.hasArtwork = !!layer.image;
                    this.artworkPreviewUrl = layer.image?.src || '';
                }
            }
        },

        applyTheme(themeKey) {
            this.selectedThemeKey = themeKey;
            const themes = window.READY_THEMES;
            if (!themes || !themes[themeKey]) return;

            const theme = themes[themeKey];
            this.activeThemeName = theme.name;
            this.designTitle = theme.name + ' Edition';
            this.currentColor = theme.color;
            this.customText = theme.defaultText;
            this.textColor = theme.textColor;
            this.fontFamily = theme.fontFamily;
            this.fontSize = theme.fontSize.toString();
            this.textPosition = theme.textPosition;
            this.artworkScale = theme.scale;
            this.artworkY = theme.y;
            this.hasArtwork = true;
            this.artworkPreviewUrl = theme.graphicSvg;

            if (this.engine) {
                this.engine.applyTheme(themeKey, this.activeSide);
            }

            if (typeof window.showToast === 'function') {
                window.showToast('success', 'Applied Theme: ' + theme.name);
            }
        },

        uploadImage(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                const dataUrl = event.target.result;
                this.hasArtwork = true;
                this.artworkPreviewUrl = dataUrl;
                this.selectedThemeKey = '';
                this.activeThemeName = 'Custom Upload';

                if (this.engine) {
                    this.engine.setArtwork(dataUrl, this.activeSide);
                }

                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Custom graphic applied to 3D garment!');
                }
            };
            reader.readAsDataURL(file);
        },

        clearArtwork() {
            this.hasArtwork = false;
            this.artworkPreviewUrl = '';
            this.selectedThemeKey = '';
            if (this.engine) {
                this.engine.clearArtwork(this.activeSide);
            }
        },

        updateText() {
            if (this.engine) {
                this.engine.setText(this.customText, this.activeSide);
            }
        },

        clearText() {
            this.customText = '';
            if (this.engine) {
                this.engine.clearText(this.activeSide);
            }
        },

        updateFont() {
            if (this.engine) {
                this.engine.setFontFamily(this.fontFamily, this.activeSide);
            }
        },

        updateFontSize() {
            if (this.engine) {
                this.engine.setFontSize(this.fontSize, this.activeSide);
            }
        },

        updateTextColor() {
            if (this.engine) {
                this.engine.setTextColor(this.textColor, this.activeSide);
            }
        },

        updateTextPosition() {
            if (this.engine) {
                this.engine.setTextPosition(this.textPosition, this.activeSide);
            }
        },

        updateScale() {
            if (this.engine) {
                this.engine.setArtworkScale(this.artworkScale, this.activeSide);
            }
        },

        updateY() {
            if (this.engine) {
                this.engine.setArtworkY(this.artworkY, this.activeSide);
            }
        },

        undo() {
            if (this.engine) this.engine.undo();
        },

        redo() {
            if (this.engine) this.engine.redo();
        },

        resetCamera() {
            this.setView('front');
        },

        async saveCustomization() {
            if (!this.engine) return;
            this.saving = true;
            const exportData = this.engine.getExportData();

            try {
                const res = await fetch("{{ route('customizer.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        title: this.designTitle,
                        config_json: exportData,
                        preview_front: exportData.snapshot,
                    })
                });

                const data = await res.json();
                this.saving = false;

                if (data.success) {
                    window.showToast('success', data.message);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.showToast('error', data.message || 'Error saving design');
                }
            } catch (err) {
                this.saving = false;
                window.showToast('error', 'Network error saving design');
            }
        },

        async proceedToOrder() {
            if (!this.engine) return;
            this.saving = true;
            const exportData = this.engine.getExportData();

            try {
                const res = await fetch("{{ route('customizer.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: this.productId,
                        title: this.designTitle,
                        config_json: exportData,
                        preview_front: exportData.snapshot,
                    })
                });

                const data = await res.json();
                if (data.customization_id) {
                    window.location.href = "{{ route('checkout') }}?customization_id=" + data.customization_id;
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } catch(e) {
                window.location.href = "{{ route('checkout') }}?product_id=" + this.productId;
            }
        }
    };
}
</script>
@endpush
@endsection
