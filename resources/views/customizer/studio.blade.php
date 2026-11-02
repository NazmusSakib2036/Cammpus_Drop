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

            <!-- Undo / Redo / Reset -->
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
                <div>Loading 3D Canvas Studio...</div>
            </div>
        </div>

        <!-- Bottom Viewport Information -->
        <div class="absolute bottom-4 left-4 z-20 pointer-events-none">
            <div class="glass-panel px-3.5 py-1.5 rounded-xl text-xs text-slate-400 backdrop-blur-md shadow-lg flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Active Model: <strong class="text-white capitalize" x-text="productType">Hoodie</strong></span>
                <span class="text-slate-600">|</span>
                <span>Scroll to Zoom &bull; Drag to Rotate 360°</span>
            </div>
        </div>
    </div>

    <!-- RIGHT: CUSTOMIZATION CONTROL PANEL -->
    <div class="w-full lg:w-[460px] xl:w-[500px] flex flex-col bg-slate-900/90 border-l border-slate-800 overflow-y-auto max-h-[85vh] lg:max-h-[calc(100vh-140px)] p-6 space-y-6">
        
        <!-- Header & Product Switcher -->
        <div class="space-y-3 pb-4 border-b border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Interactive Studio</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-500/20 text-violet-300">
                    Real-Time 3D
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
        </div>

        <!-- Color & Fabric Material Selection -->
        <div class="space-y-3 pb-4 border-b border-slate-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-white">Fabric Color & Finish</span>
                <span class="text-xs font-mono text-slate-400" x-text="currentColor">#0F172A</span>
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
                        ✨ AI
                    </a>
                </div>
            </div>

            <!-- Add Custom Typography -->
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-400">Custom Typography / Name</label>
                <input type="text" x-model="customText" @input="updateText()" placeholder="e.g. BUET ROBOTICS // 2026" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Font Family</label>
                        <select x-model="fontFamily" @change="updateFont()" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            <option value="sans-serif">Modern Sans</option>
                            <option value="monospace">Cyber Monospace</option>
                            <option value="serif">Heritage Serif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Text Color</label>
                        <input type="color" x-model="textColor" @change="updateTextColor()" class="w-full h-8 rounded-lg bg-slate-950 border border-slate-700 cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Scale & Position Sliders -->
            <div class="space-y-3 pt-2">
                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span>Artwork Scale</span>
                        <span x-text="artworkScale + 'x'">0.65x</span>
                    </div>
                    <input type="range" min="0.2" max="1.0" step="0.05" x-model="artworkScale" @input="updateScale()" class="w-full accent-violet-500">
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span>Vertical Position (Y)</span>
                        <span x-text="artworkY">0.1</span>
                    </div>
                    <input type="range" min="-0.3" max="0.3" step="0.02" x-model="artworkY" @input="updateY()" class="w-full accent-violet-500">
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
        fontFamily: 'sans-serif',
        textColor: '#FFFFFF',
        artworkScale: 0.65,
        artworkY: 0.1,
        designTitle: '{{ $importedTitle ?? "My Campus Custom Design" }}',
        saving: false,
        engine: null,

        init() {
            this.$nextTick(() => {
                // Initialize 3D Engine
                this.engine = new window.Customizer3D('customizer-3d-viewport', {
                    productType: this.productType,
                    defaultColor: this.currentColor,
                });

                // Auto-load imported artwork from AI Studio or Design record
                @if(!empty($importedArtwork))
                    this.engine.setArtwork('{{ $importedArtwork }}', 'front');
                @elseif(!empty($preloadedDesign) && !empty($preloadedDesign->print_file_url))
                    this.engine.setArtwork('{{ $preloadedDesign->print_file_url }}', 'front');
                @endif
            });
        },

        switchProductType() {
            this.engine.buildModel(this.productType);
            this.engine.setProductColor(this.currentColor);
        },

        setColor(hex) {
            this.currentColor = hex;
            this.engine.setProductColor(hex);
        },

        setFinish(finish) {
            this.fabricFinish = finish;
            this.engine.setMaterialFinish(finish);
        },

        setView(v) {
            this.view = v;
            this.engine.setView(v);
        },

        setSide(s) {
            this.activeSide = s;
            this.view = s;
            this.engine.setView(s);
        },

        uploadImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (event) => {
                this.engine.setArtwork(event.target.result, this.activeSide);
            };
            reader.readAsDataURL(file);
        },

        updateText() {
            this.engine.setText(this.customText, this.activeSide);
        },

        updateFont() {
            this.engine.setFontFamily(this.fontFamily, this.activeSide);
        },

        updateTextColor() {
            this.engine.setTextColor(this.textColor, this.activeSide);
        },

        updateScale() {
            this.engine.setArtworkScale(this.artworkScale, this.activeSide);
        },

        updateY() {
            this.engine.setArtworkY(this.artworkY, this.activeSide);
        },

        undo() {
            this.engine.undo();
        },

        redo() {
            this.engine.redo();
        },

        resetCamera() {
            this.setView('front');
        },

        async saveCustomization() {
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
            // First save design, then redirect to checkout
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

