@extends('layouts.app')

@section('title', '3D Apparel Studio Pro — CampusDrop')

@section('content')
<div class="min-h-[calc(100vh-76px)] bg-slate-100 dark:bg-[#070B14] text-slate-900 dark:text-slate-100 flex flex-col lg:flex-row relative overflow-hidden" x-data="customizerApp()">

    <!-- ============================================================ -->
    <!-- LEFT / MAIN: INTERACTIVE 3D STAGE                            -->
    <!-- ============================================================ -->
    <div class="flex-1 flex flex-col relative min-h-[54vh] lg:min-h-[calc(100vh-76px)] border-b lg:border-b-0 lg:border-r border-slate-200 dark:border-slate-800/80 overflow-hidden bg-gradient-to-br from-slate-900 via-[#090E1A] to-[#0B1221]">

        <!-- Background Studio Spotlight Glows -->
        <div class="absolute inset-0 pointer-events-none bg-[radial-gradient(circle_at_50%_40%,rgba(124,58,237,0.16),transparent_60%)]"></div>
        <div class="absolute inset-0 pointer-events-none bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:26px_26px]"></div>

        <!-- Top Studio Bar (Responsive 2-row friendly) -->
        <div class="relative z-20 p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2 bg-slate-950/60 backdrop-blur-md border-b border-white/10">
            <!-- Camera Presets -->
            <div class="flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-slate-900/90 border border-white/10 shadow-lg">
                <button type="button" @click="setView('hero')" :class="view === 'hero' ? 'bg-violet-600 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-xl text-[11px] transition">
                    3/4 Hero
                </button>
                <button type="button" @click="setView('front')" :class="view === 'front' ? 'bg-violet-600 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-xl text-[11px] transition">
                    Front
                </button>
                <button type="button" @click="setView('back')" :class="view === 'back' ? 'bg-violet-600 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-xl text-[11px] transition">
                    Back
                </button>
                <button type="button" x-show="supportsSleeves()" @click="setView('left_sleeve')" :class="view === 'left_sleeve' ? 'bg-cyan-600 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-xl text-[11px] transition">
                    L Sleeve
                </button>
                <button type="button" x-show="supportsSleeves()" @click="setView('right_sleeve')" :class="view === 'right_sleeve' ? 'bg-cyan-600 text-white font-bold shadow-sm' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-xl text-[11px] transition">
                    R Sleeve
                </button>
            </div>

            <!-- Lighting, Turntable, Undo/Redo, Snapshot -->
            <div class="flex flex-wrap items-center gap-1.5">
                <!-- Studio Lighting Mode -->
                <div class="hidden sm:flex items-center gap-1 p-1 rounded-xl bg-slate-900/90 border border-white/10 text-[10px] font-bold">
                    <button type="button" @click="setLighting('runway')" :class="lightingMode === 'runway' ? 'bg-slate-700 text-white' : 'text-slate-400 hover:text-white'" class="px-2 py-1 rounded-lg transition">Runway</button>
                    <button type="button" @click="setLighting('daylight')" :class="lightingMode === 'daylight' ? 'bg-slate-700 text-white' : 'text-slate-400 hover:text-white'" class="px-2 py-1 rounded-lg transition">Daylight</button>
                    <button type="button" @click="setLighting('neon')" :class="lightingMode === 'neon' ? 'bg-violet-600 text-white' : 'text-slate-400 hover:text-white'" class="px-2 py-1 rounded-lg transition">Cyber</button>
                </div>

                <button type="button" @click="toggleAutoSpin()"
                        :class="autoSpin ? 'bg-emerald-600 text-white border-emerald-500' : 'bg-slate-900/90 text-slate-300 border-white/10 hover:text-white'"
                        class="px-2.5 py-1.5 rounded-xl border text-[11px] font-bold transition flex items-center gap-1">
                    <span>🔄</span>
                    <span class="hidden sm:inline" x-text="autoSpin ? 'Spinning' : 'Turntable'">Turntable</span>
                </button>

                <div class="flex items-center gap-1 p-1 rounded-xl bg-slate-900/90 border border-white/10">
                    <button type="button" @click="undo()" title="Undo" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </button>
                    <button type="button" @click="redo()" title="Redo" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6m6-6l-6-6"/></svg>
                    </button>
                    <button type="button" @click="downloadSnapshot()" title="Download 3D PNG Snapshot" class="px-2 py-1 rounded-lg bg-violet-600/80 hover:bg-violet-500 text-white text-[10px] font-bold transition">
                        📷 PNG
                    </button>
                </div>
            </div>
        </div>

        <!-- 3D Three.js Canvas Container -->
        <div id="customizer-3d-viewport" class="flex-1 w-full min-h-[340px] cursor-grab active:cursor-grabbing flex items-center justify-center relative">
            <div class="text-center text-xs text-slate-400 space-y-2 pointer-events-none">
                <div class="w-8 h-8 mx-auto border-2 border-violet-500 border-t-transparent rounded-full animate-spin"></div>
                <div>Initializing Sculpted 3D Garment Engine...</div>
            </div>
        </div>

        <!-- Bottom Status Pill -->
        <div class="relative z-20 p-3 flex flex-wrap items-center justify-between gap-2 bg-slate-950/50 backdrop-blur-md border-t border-white/10 text-[11px] text-slate-300">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Garment: <strong class="text-white uppercase" x-text="productType"></strong></span>
                <span class="text-slate-600">|</span>
                <span class="font-mono text-cyan-300" x-text="(window.cdHexToCmyk ? window.cdHexToCmyk(currentColor).formatted : currentColor)"></span>
                <span class="hidden sm:inline text-slate-500">&bull; OrbitControls 360° Drag &bull; Scroll Zoom</span>
            </div>
            <div class="font-bold text-emerald-400 font-mono">
                ৳<span x-text="estimatedUnitPrice().toFixed(0)"></span> / unit
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- RIGHT: PRO DESIGN & ORDER CONTROL DOCK                       -->
    <!-- ============================================================ -->
    <div class="w-full lg:w-[460px] xl:w-[500px] flex flex-col bg-white dark:bg-[#0D1320] border-l border-slate-200 dark:border-slate-800 max-h-[85vh] lg:max-h-[calc(100vh-76px)] overflow-hidden">

        <!-- Studio Panel Tabs -->
        <div class="p-3 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 shrink-0">
            <div class="grid grid-cols-3 gap-1.5 p-1 rounded-2xl bg-slate-200/70 dark:bg-slate-900 border border-slate-300 dark:border-slate-800">
                <button type="button" @click="panelTab = 'style'"
                        :class="panelTab === 'style' ? 'bg-violet-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="py-2 px-2 rounded-xl text-xs font-bold transition">
                    1. Model &amp; Style
                </button>
                <button type="button" @click="panelTab = 'artwork'"
                        :class="panelTab === 'artwork' ? 'bg-violet-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="py-2 px-2 rounded-xl text-xs font-bold transition">
                    2. Print &amp; Sleeves
                </button>
                <button type="button" @click="panelTab = 'export'"
                        :class="panelTab === 'export' ? 'bg-violet-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="py-2 px-2 rounded-xl text-xs font-bold transition">
                    3. Export &amp; Order
                </button>
            </div>
        </div>

        <!-- Scrollable Tab Content -->
        <div class="flex-1 overflow-y-auto p-5 space-y-5">

            <!-- ========== TAB 1: MODEL, THEMES, COLORS, FABRICS & PATTERNS ========== -->
            <div x-show="panelTab === 'style'" class="space-y-5">
                <!-- Garment Silhouette Picker -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">Select Garment Silhouette</label>
                    <select x-model="productType" @change="switchProductType()" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-semibold focus:border-violet-500 focus:outline-none">
                        <option value="hoodie">AeroDrop Heavyweight Hoodie (Sculpted 3D)</option>
                        <option value="jersey">Apex Pro Esports Jersey (Athletic V/Crew)</option>
                        <option value="tshirt">Quantum Boxy Cotton Tee (Crewneck)</option>
                        <option value="cap">Heritage 6-Panel Snapback Cap (Curved Visor)</option>
                        <option value="tote">Campus Heavy Canvas Tote Bag (Bevel Gusset)</option>
                    </select>
                </div>

                <!-- 1-Click Ready Themes -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 dark:text-white">🎨 1-Click Campus &amp; NUB Themes</span>
                        <span class="text-[10px] font-semibold text-cyan-500" x-text="activeThemeName"></span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach([
                            ['key' => 'nub_cseday', 'tag' => 'NUB', 'name' => 'NUB CSE Day', 'sub' => 'Batch 64', 'dot' => '#38BDF8'],
                            ['key' => 'cyber_mecha', 'tag' => 'BUET', 'name' => 'Cyber Mecha', 'sub' => 'Robotics', 'dot' => '#06B6D4'],
                            ['key' => 'du_varsity', 'tag' => 'DU', 'name' => 'DU Heritage', 'sub' => 'Varsity 1921', 'dot' => '#881337'],
                            ['key' => 'nsu_cyberfest', 'tag' => 'NSU', 'name' => 'NSU CyberFest', 'sub' => 'ACM Hack', 'dot' => '#C084FC'],
                            ['key' => 'apex_esports', 'tag' => 'PRO', 'name' => 'Apex Esports', 'sub' => 'Gaming Crest', 'dot' => '#F59E0B'],
                            ['key' => 'cse_matrix', 'tag' => 'CSE', 'name' => 'CSE Matrix', 'sub' => 'Neural Chip', 'dot' => '#10B981'],
                        ] as $th)
                            <button type="button" @click="applyTheme('{{ $th['key'] }}')"
                                    :class="selectedThemeKey === '{{ $th['key'] }}' ? 'border-violet-500 bg-violet-500/15 ring-1 ring-violet-500' : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/70 hover:border-slate-400 dark:hover:border-slate-700'"
                                    class="p-2.5 rounded-xl border text-left transition">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="w-3 h-3 rounded-full border border-white/40" style="background:{{ $th['dot'] }}"></span>
                                    <span class="text-[9px] font-mono font-bold text-cyan-500">{{ $th['tag'] }}</span>
                                </div>
                                <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $th['name'] }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate">{{ $th['sub'] }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Color Mode, Primary/Secondary Swatches & CMYK -->
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 dark:text-white">CMYK Color &amp; Gradient Engine</span>
                        <div class="inline-flex rounded-lg p-0.5 bg-slate-200 dark:bg-slate-900 text-[10px] font-bold">
                            <button type="button" @click="setColorMode('solid')" :class="colorMode === 'solid' ? 'bg-violet-600 text-white' : 'text-slate-500'" class="px-2 py-1 rounded-md transition">Solid</button>
                            <button type="button" @click="setColorMode('gradient')" :class="colorMode === 'gradient' ? 'bg-violet-600 text-white' : 'text-slate-500'" class="px-2 py-1 rounded-md transition">Gradient</button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        @foreach(['#0F172A', '#1E1B4B', '#7C3AED', '#064E3B', '#881337', '#0D9488', '#374151', '#F8FAFC'] as $sw)
                            <button type="button" @click="setColor('{{ $sw }}')" class="w-7 h-7 rounded-full border-2 transition"
                                    style="background:{{ $sw }}"
                                    :class="currentColor === '{{ $sw }}' ? 'border-cyan-400 scale-110 shadow-md' : 'border-slate-300 dark:border-slate-700'"></button>
                        @endforeach
                        <input type="color" x-model="currentColor" @input="setColor(currentColor)" class="w-7 h-7 rounded-lg border border-slate-600 cursor-pointer bg-transparent" title="Custom Primary">
                    </div>

                    <div x-show="colorMode === 'gradient'" class="grid grid-cols-2 gap-2.5 pt-1">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Secondary Blend</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="secondaryColor" @input="updateSurface()" class="w-8 h-8 rounded-lg border border-slate-600 cursor-pointer">
                                <span class="text-[10px] font-mono text-cyan-500 truncate" x-text="window.cdHexToCmyk ? window.cdHexToCmyk(secondaryColor).short : secondaryColor"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-1">Gradient Direction</label>
                            <select x-model="gradientAngle" @change="updateSurface()" class="w-full px-2.5 py-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs">
                                <option value="diagonal">Diagonal 45°</option>
                                <option value="vertical">Top → Bottom</option>
                                <option value="horizontal">Left → Right</option>
                                <option value="radial">Radial Glow</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-[10px] font-mono text-cyan-600 dark:text-cyan-400 pt-1">
                        Primary: <span x-text="window.cdHexToCmyk ? window.cdHexToCmyk(currentColor).formatted : currentColor"></span> (<span x-text="currentColor"></span>)
                    </div>
                </div>

                <!-- Graphic Body Pattern + Accent -->
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Sublimation Pattern</label>
                        <select x-model="jerseyPattern" @change="updateSurface()" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs font-semibold">
                            <option value="solid">Clean Solid Body</option>
                            <option value="polygonal_web">Polygonal Shatter Web</option>
                            <option value="geometric_shards">Geometric Shards</option>
                            <option value="diagonal_slash">Diagonal Speed Slash</option>
                            <option value="cyber_stripes">Cyber Speed Stripes</option>
                            <option value="hex_mesh">Honeycomb Hex Matrix</option>
                            <option value="circuit">Tech Circuit Grid</option>
                            <option value="camo_splash">Athletic Camo Splash</option>
                            <option value="halftone_v">Halftone Chevron V</option>
                            <option value="side_panels">Side Seam Panels</option>
                            <option value="varsity_split">Varsity 50/50 Split</option>
                            <option value="chevron_rise">Triple Rising Chevron</option>
                            <option value="retro_hoops">Classic Chest Hoops</option>
                            <option value="minimal_crest">Heritage Crest Frame</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Accent Trim</label>
                        <input type="color" x-model="accentColor" @input="updateSurface()" class="w-full h-9 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 cursor-pointer">
                    </div>
                </div>

                <!-- Fabric Texture & Material -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">Fabric Weave &amp; GSM Spec</label>
                    <select x-model="selectedFabricName" @change="onFabricChange()" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs font-semibold">
                        <template x-for="fab in currentProductMaterials()" :key="fab.id">
                            <option :value="fab.name" x-text="fab.name + (fab.price_modifier > 0 ? ' (+৳' + fab.price_modifier + ')' : '')"></option>
                        </template>
                        <option x-show="currentProductMaterials().length === 0" value="Combed Cotton (220 GSM)">Combed Cotton (220 GSM)</option>
                    </select>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="setFinish('standard')" :class="fabricFinish === 'standard' ? 'border-violet-500 bg-violet-500/15 text-violet-600 dark:text-white' : 'border-slate-200 dark:border-slate-800 text-slate-500'" class="p-2 rounded-xl border text-[11px] font-bold transition">Cotton Knit</button>
                        <button type="button" @click="setFinish('fleece')" :class="fabricFinish === 'fleece' ? 'border-violet-500 bg-violet-500/15 text-violet-600 dark:text-white' : 'border-slate-200 dark:border-slate-800 text-slate-500'" class="p-2 rounded-xl border text-[11px] font-bold transition">French Terry</button>
                        <button type="button" @click="setFinish('dryfit')" :class="fabricFinish === 'dryfit' ? 'border-violet-500 bg-violet-500/15 text-violet-600 dark:text-white' : 'border-slate-200 dark:border-slate-800 text-slate-500'" class="p-2 rounded-xl border text-[11px] font-bold transition">DryFit Mesh</button>
                    </div>
                </div>
            </div>

            <!-- ========== TAB 2: PRINT ARTWORK, TEXT & SLEEVE LOGOS ========== -->
            <div x-show="panelTab === 'artwork'" class="space-y-4">
                <!-- Placement Zone Tabs -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Active 3D Print Zone</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 p-1 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                        <button type="button" @click="setSide('front')" :class="activeSide === 'front' ? 'bg-violet-600 text-white font-bold' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-lg text-[11px] transition">Front</button>
                        <button type="button" @click="setSide('back')" :class="activeSide === 'back' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-lg text-[11px] transition">Back</button>
                        <button type="button" x-show="supportsSleeves()" @click="setSide('left_sleeve')" :class="activeSide === 'left_sleeve' ? 'bg-cyan-600 text-white font-bold' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-lg text-[11px] transition">L Sleeve</button>
                        <button type="button" x-show="supportsSleeves()" @click="setSide('right_sleeve')" :class="activeSide === 'right_sleeve' ? 'bg-cyan-600 text-white font-bold' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-lg text-[11px] transition">R Sleeve</button>
                    </div>
                </div>

                <!-- Upload Artwork + AI Studio -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Upload Graphic / Sponsor Logo (<span class="uppercase text-cyan-500" x-text="activeSide.replace('_', ' ')"></span>)
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="file" id="artwork-upload-3d" accept="image/*" @change="uploadImage($event)" class="hidden">
                        <label for="artwork-upload-3d" class="flex-1 py-2.5 px-3 rounded-xl bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-dashed border-slate-400 dark:border-slate-700 hover:border-violet-500 text-xs text-center font-bold cursor-pointer transition">
                            📁 Upload PNG / SVG / JPG
                        </label>
                        <a href="{{ route('ai-studio.index') }}" class="px-3 py-2.5 rounded-xl bg-violet-600/15 hover:bg-violet-600 border border-violet-500/40 text-violet-600 dark:text-violet-300 hover:text-white text-xs font-bold transition">
                            ✨ AI Gen
                        </a>
                    </div>

                    <div x-show="hasArtwork" class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <img :src="artworkPreviewUrl" alt="Active Logo" class="w-10 h-10 object-contain rounded-lg bg-slate-900 border border-slate-700 p-0.5 shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-bold truncate">Artwork Applied</div>
                                <div class="text-[10px] text-slate-500 uppercase font-mono" x-text="activeSide.replace('_', ' ')"></div>
                            </div>
                        </div>
                        <button type="button" @click="clearArtwork()" class="px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white text-[11px] font-bold transition">Remove</button>
                    </div>
                </div>

                <!-- Typography -->
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold">Custom Typography / Player Name</label>
                        <button type="button" x-show="customText.length > 0" @click="clearText()" class="text-[11px] font-semibold text-rose-500 hover:underline">Clear</button>
                    </div>
                    <input type="text" x-model="customText" @input="updateText()" placeholder="e.g. CAMPUS DROP // 2026" class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs font-bold focus:border-violet-500 focus:outline-none">

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-1">Font Family</label>
                            <select x-model="fontFamily" @change="updateFont()" class="w-full px-2 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs">
                                <option value="'Space Grotesk', sans-serif">Space Grotesk</option>
                                <option value="'Plus Jakarta Sans', sans-serif">Jakarta Sans</option>
                                <option value="'Courier New', monospace">Cyber Mono</option>
                                <option value="'Times New Roman', serif">Collegiate Serif</option>
                                <option value="Impact, 'Arial Black', sans-serif">Impact Display</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-1">Ink Color (CMYK)</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="textColor" @input="updateTextColor()" class="w-8 h-7 rounded border border-slate-600 cursor-pointer">
                                <span class="text-[10px] font-mono text-cyan-500 truncate" x-text="window.cdHexToCmyk ? window.cdHexToCmyk(textColor).short : textColor"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-1">Position</label>
                            <select x-model="textPosition" @change="updateTextPosition()" class="w-full px-2 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs">
                                <option value="below">Below Graphic</option>
                                <option value="above">Above Graphic</option>
                                <option value="center">Center</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500 mb-1">Size</label>
                            <select x-model="fontSize" @change="updateFontSize()" class="w-full px-2 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs">
                                <option value="52">Small (52px)</option>
                                <option value="72">Medium (72px)</option>
                                <option value="92">Large (92px)</option>
                                <option value="112">XL (112px)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Fine Placement Sliders -->
                <div class="space-y-2.5 p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800">
                    <div class="text-xs font-bold mb-1">Transform Controls</div>
                    <div>
                        <div class="flex justify-between text-[11px] text-slate-500 mb-0.5"><span>Scale</span><span class="font-mono" x-text="artworkScale + 'x'"></span></div>
                        <input type="range" min="0.25" max="1.05" step="0.03" x-model="artworkScale" @input="updateScale()" class="w-full accent-violet-600 cursor-pointer">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <div class="flex justify-between text-[11px] text-slate-500 mb-0.5"><span>Horizontal (X)</span><span class="font-mono" x-text="artworkX"></span></div>
                            <input type="range" min="-0.35" max="0.35" step="0.02" x-model="artworkX" @input="updateX()" class="w-full accent-violet-600 cursor-pointer">
                        </div>
                        <div>
                            <div class="flex justify-between text-[11px] text-slate-500 mb-0.5"><span>Vertical (Y)</span><span class="font-mono" x-text="artworkY"></span></div>
                            <input type="range" min="-0.35" max="0.35" step="0.02" x-model="artworkY" @input="updateY()" class="w-full accent-violet-600 cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-[11px] text-slate-500 mb-0.5"><span>Rotation</span><span class="font-mono" x-text="artworkRotation + '°'"></span></div>
                        <input type="range" min="-180" max="180" step="5" x-model="artworkRotation" @input="updateRotation()" class="w-full accent-cyan-500 cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- ========== TAB 3: EXPORT PACKS, SPECS & CHECKOUT ========== -->
            <div x-show="panelTab === 'export'" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Project Name</label>
                    <input type="text" x-model="designTitle" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-sm font-semibold focus:border-violet-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Garment Size</label>
                        <select x-model="garmentSize" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs font-bold">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', '2XL'] as $sz)
                                <option value="{{ $sz }}">{{ $sz }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Quantity (pcs)</label>
                        <input type="number" min="1" max="5000" x-model.number="quantity" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-xs font-mono font-bold">
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2 text-xs">
                    <div class="flex justify-between"><span class="text-slate-500">Unit Price</span><span class="font-bold font-mono">৳<span x-text="estimatedUnitPrice().toFixed(2)"></span></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Total Estimate (<span x-text="quantity"></span> pcs)</span><span class="font-black text-emerald-500 font-mono text-sm">৳<span x-text="(estimatedUnitPrice() * (quantity || 1)).toFixed(0)"></span></span></div>
                </div>

                <!-- Pro Print Exports & 2D Studio Handoff -->
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="downloadSnapshot()" class="py-2.5 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-bold transition">
                        📷 Download 3D PNG
                    </button>
                    <button type="button" @click="exportAiPrintFile()" class="py-2.5 px-3 rounded-xl bg-amber-500/15 hover:bg-amber-500 text-amber-600 dark:text-amber-300 hover:text-white border border-amber-500/30 text-xs font-bold transition">
                        📐 Export .AI CMYK
                    </button>
                </div>

                <a :href="'{{ route('editor.index') }}?product_id=' + productId + '&color=' + encodeURIComponent(currentColor) + (artworkPreviewUrl ? '&imported_artwork=' + encodeURIComponent(artworkPreviewUrl) : '') + '&imported_title=' + encodeURIComponent(designTitle)"
                   class="w-full py-2.5 rounded-xl bg-cyan-600/15 hover:bg-cyan-600 border border-cyan-500/30 text-cyan-600 dark:text-cyan-300 hover:text-white text-xs font-bold flex items-center justify-center gap-2 transition">
                    <span>🎨 Edit Flat Patterns &amp; Layers in 2D Studio</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Sticky Bottom Save & Order Bar -->
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/80 grid grid-cols-2 gap-3 shrink-0">
            <button type="button" @click="saveCustomization()" :disabled="saving" class="py-3 rounded-xl bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-900 dark:text-white font-bold text-xs transition flex items-center justify-center gap-1.5">
                <span x-show="!saving">💾 Save Design</span>
                <span x-show="saving">Saving...</span>
            </button>

            <button type="button" @click="proceedToOrder()" :disabled="saving" class="py-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition flex items-center justify-center gap-1.5">
                <span>Order Now</span>
                <span>&rarr;</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function customizerApp() {
    const initialCatalog = @json($productsCatalog ?? []);
    const initialProductId = {{ (int) ($selectedProduct->id ?? ($products->first()?->id ?? 1)) }};
    const initialType = '{{ $selectedProduct->default_model_type ?? "hoodie" }}';

    return {
        catalog: initialCatalog,
        productId: initialProductId,
        customizationId: @json($preloadedCustomization->id ?? null),
        productType: initialType,
        panelTab: 'style',
        view: 'hero',
        activeSide: 'front',
        lightingMode: 'runway',
        autoSpin: false,

        colorMode: @json($preloadedCustomization->config_json['color_mode'] ?? 'gradient'),
        currentColor: @json($preloadedCustomization->config_json['product_color'] ?? '#0F172A'),
        secondaryColor: @json($preloadedCustomization->config_json['product_color_secondary'] ?? '#1D4ED8'),
        gradientAngle: @json($preloadedCustomization->config_json['gradient_angle'] ?? 'diagonal'),
        jerseyPattern: @json($preloadedCustomization->config_json['jersey_pattern'] ?? 'polygonal_web'),
        accentColor: @json($preloadedCustomization->config_json['jersey_accent_color'] ?? '#06B6D4'),
        fabricFinish: 'standard',
        selectedFabricName: @json($preloadedCustomization->config_json['fabric_name'] ?? ''),
        garmentSize: @json($preloadedCustomization->config_json['garment_size'] ?? 'L'),
        quantity: 10,

        customText: '',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: '72',
        textColor: '#FFFFFF',
        textPosition: 'below',
        artworkScale: 0.72,
        artworkX: 0,
        artworkY: 0.04,
        artworkRotation: 0,
        designTitle: @json($preloadedCustomization->title ?? ($importedTitle ?? 'Campus Custom 3D Drop')),
        selectedThemeKey: '',
        activeThemeName: 'Custom Studio',
        hasArtwork: false,
        artworkPreviewUrl: '',
        saving: false,
        engine: null,

        supportsSleeves() {
            return ['hoodie', 'jersey', 'tshirt'].includes(this.productType);
        },

        currentProductRecord() {
            return (this.catalog || []).find(p => p.id == this.productId) || (this.catalog || [])[0] || null;
        },

        currentProductMaterials() {
            const p = this.currentProductRecord();
            return p && p.materials ? p.materials : [];
        },

        estimatedUnitPrice() {
            const p = this.currentProductRecord();
            const base = p ? parseFloat(p.base_price || 650) : 650;
            const mat = this.currentProductMaterials().find(m => m.name === this.selectedFabricName);
            return base + (mat ? parseFloat(mat.price_modifier || 0) : 0);
        },

        init() {
            const mats = this.currentProductMaterials();
            if (!this.selectedFabricName && mats.length > 0) {
                this.selectedFabricName = mats[0].name;
            }

            const startEngine = () => {
                if (typeof window.Customizer3D === 'undefined') {
                    setTimeout(startEngine, 40);
                    return;
                }
                if (this.engine) return;

                this.engine = new window.Customizer3D('customizer-3d-viewport', {
                    productType: this.productType,
                    defaultColor: this.currentColor,
                    secondaryColor: this.secondaryColor,
                    colorMode: this.colorMode,
                    gradientAngle: this.gradientAngle,
                    pattern: this.jerseyPattern,
                    accentColor: this.accentColor,
                    fabricFinish: this.fabricFinish,
                    onStateChange: (surface) => {
                        if (surface) {
                            this.currentColor = surface.primaryColor || this.currentColor;
                            this.secondaryColor = surface.secondaryColor || this.secondaryColor;
                            this.colorMode = surface.colorMode || this.colorMode;
                            this.jerseyPattern = surface.pattern || this.jerseyPattern;
                            this.accentColor = surface.accentColor || this.accentColor;
                        }
                        this.syncControlsFromLayer();
                    }
                });

                this.engine.setView('hero');

                @if(!empty($importedArtwork))
                    this.hasArtwork = true;
                    this.artworkPreviewUrl = @json($importedArtwork);
                    this.engine.setArtwork(this.artworkPreviewUrl, 'front');
                @elseif(!empty($preloadedDesign) && !empty($preloadedDesign->print_file_url))
                    this.hasArtwork = true;
                    this.artworkPreviewUrl = @json($preloadedDesign->print_file_url);
                    this.engine.setArtwork(this.artworkPreviewUrl, 'front');
                @elseif(!empty($preloadedCustomization))
                    const savedFront = @json($preloadedCustomization->preview_front);
                    const savedBack = @json($preloadedCustomization->preview_back);
                    const savedLS = @json($preloadedCustomization->config_json['preview_left_sleeve'] ?? null);
                    const savedRS = @json($preloadedCustomization->config_json['preview_right_sleeve'] ?? null);
                    if (savedFront) {
                        this.hasArtwork = true;
                        this.artworkPreviewUrl = savedFront;
                        this.engine.setArtwork(savedFront, 'front');
                    }
                    if (savedBack) this.engine.setArtwork(savedBack, 'back');
                    if (savedLS) this.engine.setArtwork(savedLS, 'left_sleeve');
                    if (savedRS) this.engine.setArtwork(savedRS, 'right_sleeve');
                @else
                    this.applyTheme('nub_cseday');
                @endif
            };

            this.$nextTick(() => startEngine());
        },

        switchProductType() {
            const match = (this.catalog || []).find(p => p.model_type === this.productType);
            if (match) {
                this.productId = match.id;
                const mats = match.materials || [];
                this.selectedFabricName = mats.length > 0 ? mats[0].name : 'Standard Campus Grade';
            }
            if (!this.supportsSleeves() && (this.activeSide === 'left_sleeve' || this.activeSide === 'right_sleeve')) {
                this.activeSide = 'front';
            }
            if (this.engine) {
                this.engine.setProductType(this.productType);
                this.updateSurface();
            }
        },

        onFabricChange() {
            const low = (this.selectedFabricName || '').toLowerCase();
            if (low.includes('terry') || low.includes('fleece')) this.setFinish('fleece');
            else if (low.includes('mesh') || low.includes('honeycomb') || low.includes('jacquard') || low.includes('dry')) this.setFinish('dryfit');
            else this.setFinish('standard');
        },

        setColorMode(mode) {
            this.colorMode = mode;
            this.updateSurface();
        },

        setColor(hex) {
            this.currentColor = hex;
            this.updateSurface();
        },

        updateSurface() {
            if (!this.engine) return;
            this.engine.setSurfaceStyle({
                colorMode: this.colorMode,
                primaryColor: this.currentColor,
                secondaryColor: this.secondaryColor,
                gradientAngle: this.gradientAngle,
                pattern: this.jerseyPattern,
                accentColor: this.accentColor,
                cuffColor: this.accentColor,
            });
        },

        setFinish(finish) {
            this.fabricFinish = finish;
            if (this.engine) this.engine.setMaterialFinish(finish);
        },

        setView(v) {
            this.view = v;
            if (this.engine) this.engine.setView(v);
        },

        setLighting(mode) {
            this.lightingMode = mode;
            if (this.engine) this.engine.setLightingMode(mode);
        },

        toggleAutoSpin() {
            this.autoSpin = !this.autoSpin;
            if (this.engine) this.engine.setAutoRotate(this.autoSpin);
        },

        setSide(s) {
            this.activeSide = s;
            this.setView(s);
            this.syncControlsFromLayer();
        },

        syncControlsFromLayer() {
            if (!this.engine || !this.engine.layers[this.activeSide]) return;
            const layer = this.engine.layers[this.activeSide];
            this.customText = layer.text || '';
            this.textColor = layer.textColor || '#FFFFFF';
            this.fontFamily = layer.fontFamily || "'Space Grotesk', sans-serif";
            this.fontSize = (layer.fontSize || 72).toString();
            this.textPosition = layer.textPosition || 'below';
            this.artworkScale = layer.scale ?? 0.72;
            this.artworkX = layer.x ?? 0;
            this.artworkY = layer.y ?? 0.04;
            this.artworkRotation = layer.rotation ?? 0;
            this.hasArtwork = !!layer.image;
            this.artworkPreviewUrl = layer.image?.src || '';
        },

        applyTheme(themeKey) {
            this.selectedThemeKey = themeKey;
            const themes = window.READY_THEMES;
            if (!themes || !themes[themeKey]) return;

            const theme = themes[themeKey];
            this.activeThemeName = theme.name;
            this.designTitle = theme.name + ' 3D Edition';
            this.currentColor = theme.color;
            this.secondaryColor = theme.secondaryColor || theme.color;
            this.colorMode = theme.secondaryColor ? 'gradient' : 'solid';
            this.jerseyPattern = theme.pattern || 'solid';
            this.accentColor = theme.accentColor || '#06B6D4';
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
                    window.showToast('success', 'Applied graphic to ' + this.activeSide.replace('_', ' '));
                }
            };
            reader.readAsDataURL(file);
        },

        clearArtwork() {
            this.hasArtwork = false;
            this.artworkPreviewUrl = '';
            if (this.engine) this.engine.clearArtwork(this.activeSide);
        },

        updateText() { if (this.engine) this.engine.setText(this.customText, this.activeSide); },
        clearText() { this.customText = ''; if (this.engine) this.engine.clearText(this.activeSide); },
        updateFont() { if (this.engine) this.engine.setFontFamily(this.fontFamily, this.activeSide); },
        updateFontSize() { if (this.engine) this.engine.setFontSize(this.fontSize, this.activeSide); },
        updateTextColor() { if (this.engine) this.engine.setTextColor(this.textColor, this.activeSide); },
        updateTextPosition() { if (this.engine) this.engine.setTextPosition(this.textPosition, this.activeSide); },
        updateScale() { if (this.engine) this.engine.setArtworkScale(this.artworkScale, this.activeSide); },
        updateX() { if (this.engine) this.engine.setArtworkX(this.artworkX, this.activeSide); },
        updateY() { if (this.engine) this.engine.setArtworkY(this.artworkY, this.activeSide); },
        updateRotation() { if (this.engine) this.engine.setArtworkRotation(this.artworkRotation, this.activeSide); },
        undo() { if (this.engine) this.engine.undo(); },
        redo() { if (this.engine) this.engine.redo(); },

        downloadSnapshot() {
            if (!this.engine) return;
            const url = this.engine.getSnapshotDataUrl();
            const a = document.createElement('a');
            a.href = url;
            a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop_3d') + '_' + this.productType.toUpperCase() + '_3D.png';
            a.click();
        },

        async exportAiPrintFile() {
            if (!this.engine) return;
            const exportData = this.engine.getExportData();
            try {
                const res = await fetch("{{ route('editor.export-ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        title: this.designTitle,
                        garment_type: this.productType === 'tote' ? 'bag' : this.productType,
                        garment_size: this.garmentSize,
                        fabric_name: this.selectedFabricName || 'Standard Campus Grade',
                        color_mode: this.colorMode,
                        product_color: this.currentColor,
                        product_color_secondary: this.secondaryColor,
                        gradient_angle: this.gradientAngle,
                        jersey_pattern: this.jerseyPattern,
                        jersey_accent_color: this.accentColor,
                        cuff_color: this.accentColor,
                        preview_front: exportData.preview_front_layer || exportData.snapshot,
                        preview_back: exportData.preview_back_layer,
                        preview_left_sleeve: exportData.preview_left_sleeve_layer,
                        preview_right_sleeve: exportData.preview_right_sleeve_layer,
                    })
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const blob = await res.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = (this.designTitle.replace(/\s+/g, '_') || 'campusdrop_3d') + '_CMYK_PRINT.ai';
                a.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Downloaded Adobe Illustrator (.ai) CMYK Pack!');
                }
            } catch (err) {
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Failed to export .AI file.');
                }
            }
        },

        async saveCustomization() {
            if (!this.engine) return;
            this.saving = true;
            const exportData = this.engine.getExportData();
            exportData.garment_size = this.garmentSize;
            exportData.fabric_name = this.selectedFabricName || 'Standard Campus Grade';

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
                        customization_id: this.customizationId,
                        title: this.designTitle,
                        config_json: exportData,
                        preview_front: exportData.preview_front_layer || exportData.snapshot,
                        preview_back: exportData.preview_back_layer,
                        preview_left_sleeve: exportData.preview_left_sleeve_layer,
                        preview_right_sleeve: exportData.preview_right_sleeve_layer,
                    })
                });
                const data = await res.json();
                this.saving = false;
                if (data.success) {
                    this.customizationId = data.customization_id;
                    if (typeof window.showToast === 'function') window.showToast('success', data.message);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (typeof window.showToast === 'function') {
                    window.showToast('error', data.message || 'Error saving design');
                }
            } catch (err) {
                this.saving = false;
                if (typeof window.showToast === 'function') window.showToast('error', 'Network error saving 3D design');
            }
        },

        async proceedToOrder() {
            if (!this.engine) return;
            this.saving = true;
            const exportData = this.engine.getExportData();
            exportData.garment_size = this.garmentSize;
            exportData.fabric_name = this.selectedFabricName || 'Standard Campus Grade';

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
                        customization_id: this.customizationId,
                        title: this.designTitle,
                        config_json: exportData,
                        preview_front: exportData.preview_front_layer || exportData.snapshot,
                        preview_back: exportData.preview_back_layer,
                        preview_left_sleeve: exportData.preview_left_sleeve_layer,
                        preview_right_sleeve: exportData.preview_right_sleeve_layer,
                    })
                });
                const data = await res.json();
                this.saving = false;
                if (data.customization_id) {
                    window.location.href = "{{ route('checkout') }}?customization_id=" + data.customization_id +
                        "&product_id=" + this.productId +
                        "&size=" + encodeURIComponent(this.garmentSize) +
                        "&color=" + encodeURIComponent(this.currentColor) +
                        "&fabric=" + encodeURIComponent(this.selectedFabricName || '') +
                        "&quantity=" + (this.quantity || 1);
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (typeof window.showToast === 'function') {
                    window.showToast('error', data.message || 'Could not prepare order');
                }
            } catch (e) {
                this.saving = false;
                window.location.href = "{{ route('checkout') }}?product_id=" + this.productId;
            }
        }
    };
}
</script>
@endpush
@endsection
