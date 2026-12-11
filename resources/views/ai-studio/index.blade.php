@extends('layouts.app')

@section('title', 'AI Merchandise Design Studio — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-950 py-10" x-data="aiStudioApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Studio Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-8 border-b border-slate-800">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-500/10 border border-violet-500/30 text-xs font-semibold text-violet-300">
                        ✨ Neural Vector Engine
                    </span>
                    @if($geminiReady ?? false)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-xs font-bold text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Gemini AI Connected
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-xs font-semibold text-cyan-300">
                            Prompt Vector Mode
                        </span>
                    @endif
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.api-settings') }}" class="px-2.5 py-1 rounded-full bg-slate-800 hover:bg-slate-700 border border-slate-700 text-[11px] font-bold text-slate-200 transition">
                            🔑 Admin API Settings
                        </a>
                    @endif
                </div>
                <h1 class="text-3xl sm:text-4xl font-black font-display text-white">
                    AI Merchandise Design Studio
                </h1>
                <p class="text-slate-400 text-sm mt-1">
                    Describe any mascot, club, or event theme to synthesize 4 distinct print-ready concepts tailored strictly to your prompt.
                </p>
            </div>

            <!-- Credits Pill + Top-Up CTA -->
            <div class="glass-panel px-5 py-3 rounded-2xl border border-violet-500/30 flex items-center gap-4 self-start md:self-auto">
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Studio Credits</div>
                    <div class="text-xl font-black text-violet-300 flex items-center gap-1.5">
                        <span x-text="credits">{{ $userCredits }}</span>
                        <span class="text-xs font-normal text-slate-400">Available</span>
                    </div>
                </div>
                <a href="{{ route('pricing') }}" class="px-3 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold shadow-md shadow-violet-600/30 transition">
                    + Top Up
                </a>
            </div>
        </div>

        <!-- Studio Navigation Tabs: [Prompt Studio] vs [Club Package Generator] vs [AI Advisor] -->
        <div class="flex items-center gap-2 p-1.5 rounded-2xl bg-slate-900 border border-slate-800 max-w-md">
            <button type="button" @click="activeTab = 'prompt'" :class="activeTab === 'prompt' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="flex-1 py-2 px-4 rounded-xl text-xs transition">
                Text-to-Design
            </button>
            <button type="button" @click="activeTab = 'club'" :class="activeTab === 'club' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="flex-1 py-2 px-4 rounded-xl text-xs transition">
                Club Merch Generator
            </button>
            <button type="button" @click="activeTab = 'advisor'" :class="activeTab === 'advisor' ? 'bg-violet-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="flex-1 py-2 px-4 rounded-xl text-xs transition">
                AI Advisor
            </button>
        </div>

        <!-- ============================================== -->
        <!-- TAB 1: TEXT-TO-DESIGN STUDIO                   -->
        <!-- ============================================== -->
        <div x-show="activeTab === 'prompt'" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Config Sidebar -->
            <div class="lg:col-span-5 space-y-6 glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-white mb-1.5">Apparel Prompt</label>
                        <textarea x-model="prompt" rows="3" placeholder="e.g. Golden Dragon Esports emblem, Cosmic Nebula Astronaut, Cybernetic Wolf Pack, or Varsity Crown..." class="w-full px-4 py-3 rounded-2xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none placeholder-slate-500 leading-relaxed"></textarea>
                        <div class="flex flex-wrap gap-1.5 mt-2">
                            <button type="button" @click="prompt = 'Golden Dragon Esports crest with lightning aura'; theme = 'Champions League 2026'" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-[10px] font-semibold text-slate-300 transition">🐉 Dragon Esports</button>
                            <button type="button" @click="prompt = 'Deep Space Nebula Astronomy Club rocket orbit'; theme = 'Cosmos Explorer'" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-[10px] font-semibold text-slate-300 transition">🚀 Space Astronomy</button>
                            <button type="button" @click="prompt = 'Apex Lion Varsity Athletics shield'; theme = 'Est 2026 Heritage'" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-[10px] font-semibold text-slate-300 transition">🦁 Apex Lion</button>
                            <button type="button" @click="prompt = 'Quantum Bio Pharmacy DNA molecule emblem'; theme = 'Life Science Summit'" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-700 text-[10px] font-semibold text-slate-300 transition">🧬 DNA Science</button>
                        </div>
                    </div>

                    <!-- Category & Style -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Target Garment</label>
                            <select x-model="category" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                                <option value="hoodie">Heavyweight Hoodie</option>
                                <option value="tshirt">Boxy Cotton Tee</option>
                                <option value="jersey">Esports Performance Jersey</option>
                                <option value="cap">6-Panel Snapback Cap</option>
                                <option value="tote">Canvas Tote Bag</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Visual Aesthetic</label>
                            <select x-model="style" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                                <option value="Cyberpunk / Futuristic">Cyberpunk / Futuristic</option>
                                <option value="Minimalist Varsity">Minimalist Varsity</option>
                                <option value="Retro Synthwave">Retro Synthwave 80s</option>
                                <option value="Anime Mecha">Anime Mecha Mascot</option>
                                <option value="Geometric Typographic">Geometric Typographic</option>
                            </select>
                        </div>
                    </div>

                    <!-- Colors -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Primary Color</label>
                            <input type="color" x-model="primaryColor" class="w-full h-10 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Secondary Color</label>
                            <input type="color" x-model="secondaryColor" class="w-full h-10 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer">
                        </div>
                    </div>

                    <!-- Complexity & Theme -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Graphic Complexity</label>
                            <select x-model="complexity" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs">
                                <option value="Simple / Clean">Simple / Clean Emblem</option>
                                <option value="Medium">Medium Balanced Detail</option>
                                <option value="High / Intricate">High / Intricate Vector</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Campus Theme</label>
                            <input type="text" x-model="theme" placeholder="e.g. RoboCarnival 2026" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- Generate CTA Button -->
                    <button type="button" @click="generateDesign()" :disabled="loading" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-sm shadow-xl shadow-violet-600/30 transition flex items-center justify-center gap-2">
                        <span x-show="!loading">✨ Generate 4 Concepts (1 Credit)</span>
                        <span x-show="loading" class="flex items-center gap-2">
                            <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            <span>Synthesizing Vector Artworks...</span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Right Concept Variations Output -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Status & Engine Notice -->
                <div class="glass-panel p-4 rounded-2xl border border-slate-800 flex items-center justify-between text-xs">
                    <span class="text-slate-300 font-medium" x-text="statusMessage">
                        Click 'Generate' to synthesize merchandise artworks.
                    </span>
                    <span class="px-2 py-0.5 rounded bg-violet-950 text-violet-300 font-mono text-[10px]">
                        AI ISOLATION: ACTIVE
                    </span>
                </div>

                <!-- 4 Concepts Grid -->
                <div x-show="generatedConcepts.length === 0" class="glass-panel rounded-3xl p-10 border border-dashed border-slate-700 text-center space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-500/15 border border-violet-500/30 flex items-center justify-center text-2xl">✨</div>
                    <h3 class="text-base font-bold text-white">Enter any prompt &amp; click Generate</h3>
                    <p class="text-xs text-slate-400 max-w-md mx-auto">Every prompt synthesizes 4 unique visual layouts, motifs, and typographic badges ready to drop into the 2D Studio or 3D Customizer.</p>
                </div>

                <div x-show="generatedConcepts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <template x-for="(img, idx) in generatedConcepts" :key="img + '-' + idx">
                        <div class="glass-card rounded-3xl p-5 border border-slate-800 space-y-4 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-2 text-xs">
                                    <span class="font-bold text-white" x-text="'Concept #' + (idx + 1)"></span>
                                    <span class="text-[10px] text-violet-400 font-mono uppercase" x-text="lastProvider || 'PRINT READY'">PRINT READY</span>
                                </div>
                                
                                <div class="aspect-square rounded-2xl bg-slate-950 border border-slate-800/80 p-4 flex items-center justify-center overflow-hidden relative">
                                    <img :src="img" alt="AI Generated Concept" class="w-full h-full object-contain group-hover:scale-105 transition duration-300">
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="space-y-2 pt-2">
                                <a :href="'{{ route('editor.index') }}?product_id=' + resolveProductId() + '&imported_artwork=' + encodeURIComponent(img) + '&imported_title=' + encodeURIComponent(prompt)" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-xs flex items-center justify-center gap-1.5 shadow-md shadow-violet-600/30 transition">
                                    <span>🎨 Send to 2D Design Studio</span>
                                    <span>&rarr;</span>
                                </a>

                                <div class="grid grid-cols-2 gap-2">
                                    <a :href="'{{ route('customizer.studio') }}?product_id=' + resolveProductId() + '&imported_artwork=' + encodeURIComponent(img) + '&imported_title=' + encodeURIComponent(prompt)" class="w-full py-2 rounded-xl bg-slate-800 hover:bg-slate-700 font-semibold text-slate-300 hover:text-white text-xs border border-slate-700 flex items-center justify-center gap-1 transition text-center">
                                        <span>👕 3D View</span>
                                    </a>

                                    <button type="button" @click="publishToCommunity(img)" class="w-full py-2 rounded-xl bg-slate-800 hover:bg-slate-700 font-semibold text-slate-300 hover:text-white text-xs border border-slate-700 transition">
                                        🌐 Publish
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

        </div>

        <!-- ============================================== -->
        <!-- TAB 2: CLUB MERCHANDISE GENERATOR              -->
        <!-- ============================================== -->
        <div x-show="activeTab === 'club'" class="glass-panel p-8 rounded-3xl border border-slate-800 max-w-3xl mx-auto space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-cyan-400">Club Automation</span>
                <h3 class="text-2xl font-black font-display text-white mt-1">
                    Generate Complete Club Merchandise Identity
                </h3>
                <p class="text-xs text-slate-400 mt-1">
                    Fill in your organization details to synthesize cohesive batch merchandise.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Club Name</label>
                    <input type="text" x-model="clubForm.name" placeholder="e.g. BUET Robotics Society" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">University Name</label>
                    <input type="text" x-model="clubForm.university" placeholder="e.g. BUET" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Event / Milestone</label>
                    <input type="text" x-model="clubForm.event" placeholder="e.g. RoboCarnival 2026" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1">Core Theme</label>
                    <input type="text" x-model="clubForm.theme" placeholder="e.g. Autonomous Intelligence" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm focus:border-violet-500 focus:outline-none">
                </div>
            </div>

            <button type="button" @click="generateClubPackage()" :disabled="loading" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-cyan-600 to-violet-600 hover:from-cyan-500 hover:to-violet-500 font-bold text-white text-sm shadow-xl shadow-cyan-600/30 transition flex items-center justify-center gap-2">
                <span x-show="!loading">🚀 Generate Club Merchandise Concept Suite</span>
                <span x-show="loading">Synthesizing...</span>
            </button>
        </div>

        <!-- ============================================== -->
        <!-- TAB 3: AI ADVISOR & SLOGAN GENERATOR           -->
        <!-- ============================================== -->
        <div x-show="activeTab === 'advisor'" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Slogans -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                <h4 class="font-bold text-white text-sm flex items-center gap-2">
                    <span>💡 Catchy Campus Slogans</span>
                </h4>
                <div class="space-y-2 text-xs">
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-300">
                        "Engineered in the Lab. Tested on the Campus."
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-300">
                        "Code. Create. Conquer."
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-300">
                        "Identity Worn Boldly."
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-300">
                        "Built for the Relentless."
                    </div>
                </div>
            </div>

            <!-- Color Harmony -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                <h4 class="font-bold text-white text-sm flex items-center gap-2">
                    <span>🎨 Recommended Color Palettes</span>
                </h4>
                <div class="space-y-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 space-y-2">
                        <div class="font-bold text-white">Cyber Neon</div>
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-[#7C3AED]"></span>
                            <span class="w-6 h-6 rounded-full bg-[#06B6D4]"></span>
                            <span class="w-6 h-6 rounded-full bg-[#0B0F17]"></span>
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 space-y-2">
                        <div class="font-bold text-white">Varsity Heritage</div>
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-[#991B1B]"></span>
                            <span class="w-6 h-6 rounded-full bg-[#F59E0B]"></span>
                            <span class="w-6 h-6 rounded-full bg-[#18181B]"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Placement Tips -->
            <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                <h4 class="font-bold text-white text-sm flex items-center gap-2">
                    <span>📐 Print Placement Guidance</span>
                </h4>
                <ul class="space-y-2.5 text-xs text-slate-400 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="text-violet-400 font-bold">&bull;</span>
                        <span><strong>Heavyweight Hoodies:</strong> Place a 10" x 12" center-chest graphic with an optional 3" coordinates vector on the left sleeve.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-violet-400 font-bold">&bull;</span>
                        <span><strong>Boxy T-Shirts:</strong> 3.5" pocket-position left chest crest with an oversized 14" statement typography layout on the back.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-violet-400 font-bold">&bull;</span>
                        <span><strong>Esports Jerseys:</strong> Sublimated diagonal geometry across shoulders to emphasize athletic posture.</span>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function aiStudioApp() {
    return {
        activeTab: 'prompt',
        prompt: 'Futuristic cybernetic mascot for BUET Robotics Society with glowing blue circuits and bold typography',
        category: 'hoodie',
        style: 'Cyberpunk / Futuristic',
        primaryColor: '#7C3AED',
        secondaryColor: '#06B6D4',
        complexity: 'Medium',
        theme: 'RoboCarnival 2026',
        credits: {{ $userCredits }},
        loading: false,
        lastProvider: '',
        statusMessage: 'Ready to synthesize unique artworks for your prompt.',
        productMap: @json($productMap ?? []),
        generatedConcepts: @json(($recentGenerations ?? collect())->first()?->generated_images ?? []),

        resolveProductId() {
            const key = (this.category || 'hoodie').toLowerCase();
            return this.productMap[key] || Object.values(this.productMap)[0] || 1;
        },

        clubForm: {
            name: 'BUET Robotics Society',
            university: 'BUET',
            event: 'RoboCarnival 2026',
            theme: 'Autonomous Intelligence',
        },

        async generateDesign() {
            if (!this.prompt || this.prompt.length < 3) {
                window.showToast('warning', 'Please enter a design prompt.');
                return;
            }

            this.loading = true;
            this.statusMessage = 'Communicating with Neural Vector Generator...';

            try {
                const res = await fetch("{{ route('api.ai-studio.generate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        prompt: this.prompt,
                        category: this.category,
                        style: this.style,
                        primary_color: this.primaryColor,
                        secondary_color: this.secondaryColor,
                        complexity: this.complexity,
                        theme: this.theme,
                    })
                });

                const data = await res.json();
                this.loading = false;

                if (data.success) {
                    this.generatedConcepts = data.images;
                    this.credits = data.remaining_credits;
                    this.lastProvider = data.provider || 'procedural';
                    this.statusMessage = data.message;
                    window.showToast('success', 'Generated 4 fresh design concepts!');
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    this.statusMessage = data.message || 'Generation failed.';
                    window.showToast('error', data.message || 'Generation failed.');
                }
            } catch(e) {
                this.loading = false;
                this.statusMessage = 'Network error during AI generation.';
                window.showToast('error', 'Network error. Please try again.');
            }
        },

        async generateClubPackage() {
            this.loading = true;
            try {
                const res = await fetch("{{ route('api.ai-studio.club-package') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        club_name: this.clubForm.name,
                        university: this.clubForm.university,
                        event_name: this.clubForm.event,
                        theme: this.clubForm.theme,
                        primary_color: this.primaryColor,
                        secondary_color: this.secondaryColor,
                    })
                });

                const data = await res.json();
                this.loading = false;

                if (data.success) {
                    this.generatedConcepts = data.images;
                    this.credits = data.remaining_credits;
                    this.lastProvider = data.provider || 'procedural';
                    this.statusMessage = data.message || 'Generated club package!';
                    this.activeTab = 'prompt';
                    window.showToast('success', 'Generated club merchandise package!');
                } else {
                    window.showToast('error', data.message || 'Error creating package.');
                }
            } catch(e) {
                this.loading = false;
                window.showToast('error', 'Network error.');
            }
        },

        async publishToCommunity(img) {
            try {
                const res = await fetch("{{ route('api.ai-studio.publish') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        title: this.prompt,
                        preview_image: img,
                        description: 'Generated with CampusDrop AI Studio (' + this.style + ')'
                    })
                });

                const data = await res.json();
                if (data.success) {
                    window.showToast('success', data.message);
                } else {
                    window.showToast('error', data.message || 'Could not publish design.');
                }
            } catch(e) {
                window.showToast('error', 'Network error.');
            }
        }
    };
}
</script>
@endpush
@endsection

