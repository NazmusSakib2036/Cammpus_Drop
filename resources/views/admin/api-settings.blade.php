@extends('layouts.admin')

@section('title', 'API Settings & Gemini AI — Admin CampusDrop')
@section('page-title', 'API Settings')

@section('content')
<div class="space-y-6 max-w-5xl" x-data="apiSettingsApp()">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-violet-500/10 border border-violet-500/25 text-[11px] font-bold text-violet-600 dark:text-violet-300 mb-2">
                🤖 AI Studio & Automation Engine
            </div>
            <h1 class="text-2xl font-display font-extrabold tracking-tight text-slate-900 dark:text-white">API Settings &amp; Google Gemini Setup</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Configure your Google Gemini API key, image/concept synthesis models, and AI Studio provider routing directly from the Admin Panel.</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            @if(!empty($config['gemini_api_key']) && $config['gemini_api_enabled'])
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Gemini Live Ready ({{ $maskedGemini }})</span>
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Local Procedural Vector Mode</span>
                </span>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.api-settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 1. Google Gemini AI Configuration Card -->
        <div class="bg-white dark:bg-[#111827] p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-800 pb-4">
                <div>
                    <h3 class="text-base font-display font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span>✨ Google Gemini AI Integration</span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-cyan-500/15 text-cyan-600 dark:text-cyan-300 border border-cyan-500/25">RECOMMENDED</span>
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Powers real-time image generation, custom SVG vector synthesis, and AI Club Slogan Advisor on <code class="font-mono text-violet-500">/ai-studio</code>.</p>
                </div>

                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    <input type="checkbox" name="gemini_api_enabled" value="1" {{ old('gemini_api_enabled', $config['gemini_api_enabled']) ? 'checked' : '' }} class="w-4 h-4 accent-violet-600 rounded">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Enable Gemini API</span>
                </label>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Gemini API Key -->
                <div class="lg:col-span-2 space-y-2 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between gap-2">
                        <label for="gemini_api_key" class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                            🔑 Google Gemini API Key
                        </label>
                        <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener" class="text-[11px] font-semibold text-violet-600 dark:text-violet-400 hover:underline">
                            Get Key from Google AI Studio ↗
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <input :type="showGeminiKey ? 'text' : 'password'"
                                   id="gemini_api_key"
                                   name="gemini_api_key"
                                   x-model="geminiKey"
                                   placeholder="AIzaSy... (Paste your Google Gemini API key)"
                                   autocomplete="off"
                                   class="w-full pl-3.5 pr-16 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/15">
                            <button type="button" @click="showGeminiKey = !showGeminiKey" class="absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-1 rounded-lg text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-violet-500 transition">
                                <span x-text="showGeminiKey ? 'HIDE' : 'SHOW'"></span>
                            </button>
                        </div>

                        <button type="button"
                                @click="testGeminiConnection()"
                                :disabled="testing"
                                class="px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold shadow-sm transition flex items-center justify-center gap-2 shrink-0">
                            <span x-show="!testing">⚡ Test Gemini Connection</span>
                            <span x-show="testing" class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                <span>Testing...</span>
                            </span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Stored encrypted/safely in platform settings. Leave as-is to keep current key, or paste a new key.</p>
                        @if(!empty($config['gemini_api_key']))
                            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600 dark:text-rose-400 cursor-pointer">
                                <input type="checkbox" name="clear_gemini_key" value="1" class="accent-rose-600 rounded">
                                <span>Clear saved key</span>
                            </label>
                        @endif
                    </div>

                    <!-- Live Test Feedback Banner -->
                    <div x-show="testMessage" x-cloak
                         :class="testSuccess ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/10 border-rose-500/30 text-rose-700 dark:text-rose-300'"
                         class="mt-2 p-3 rounded-xl border text-xs font-semibold flex flex-col gap-1">
                        <span x-text="testMessage"></span>
                    </div>
                </div>

                <!-- Gemini Image Model -->
                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label for="gemini_image_model" class="block text-xs font-bold text-slate-800 dark:text-slate-200">🖼️ Gemini Image Generation Model</label>
                    <select id="gemini_image_model" name="gemini_image_model" class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500">
                        @foreach([
                            'gemini-2.5-flash-image' => 'Gemini 2.5 Flash Image (Recommended)',
                            'gemini-2.0-flash-exp-image-generation' => 'Gemini 2.0 Flash Image Exp',
                            'imagen-3.0-generate-002' => 'Imagen 3.0 Generate 002',
                        ] as $mKey => $mLabel)
                            <option value="{{ $mKey }}" {{ old('gemini_image_model', $config['gemini_image_model']) === $mKey ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Synthesizes bespoke print-ready artwork variations for user prompts.</p>
                </div>

                <!-- Gemini Text / Vector SVG Model -->
                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label for="gemini_text_model" class="block text-xs font-bold text-slate-800 dark:text-slate-200">🧠 Gemini Text &amp; SVG Concept Model</label>
                    <select id="gemini_text_model" name="gemini_text_model" class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500">
                        @foreach([
                            'gemini-2.5-flash' => 'Gemini 2.5 Flash (Fast & Creative)',
                            'gemini-2.5-pro' => 'Gemini 2.5 Pro (Complex Vector Design)',
                            'gemini-2.0-flash' => 'Gemini 2.0 Flash',
                            'gemini-1.5-flash' => 'Gemini 1.5 Flash',
                        ] as $mKey => $mLabel)
                            <option value="{{ $mKey }}" {{ old('gemini_text_model', $config['gemini_text_model']) === $mKey ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Generates crisp layered vector SVGs, slogans, and color palettes when image quota is busy.</p>
                </div>
            </div>
        </div>

        <!-- 2. Routing Strategy & Optional OpenAI Fallback -->
        <div class="bg-white dark:bg-[#111827] p-6 sm:p-7 rounded-2xl border border-slate-200 dark:border-slate-800/90 shadow-xs space-y-5">
            <div class="border-b border-slate-200 dark:border-slate-800 pb-3.5">
                <h3 class="text-base font-display font-bold text-slate-900 dark:text-white">⚙️ Provider Routing &amp; Fallback</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Choose how AI Studio routes requests when generating merchandise artwork.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <label for="ai_provider" class="block text-xs font-bold text-slate-800 dark:text-slate-200">Primary AI Engine Mode</label>
                    <select id="ai_provider" name="ai_provider" class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-violet-500">
                        <option value="auto" {{ old('ai_provider', $config['ai_provider']) === 'auto' ? 'selected' : '' }}>Auto (Gemini Live First → Prompt Vector Fallback)</option>
                        <option value="gemini" {{ old('ai_provider', $config['ai_provider']) === 'gemini' ? 'selected' : '' }}>Google Gemini AI</option>
                        <option value="openai" {{ old('ai_provider', $config['ai_provider']) === 'openai' ? 'selected' : '' }}>OpenAI DALL-E 3</option>
                        <option value="procedural" {{ old('ai_provider', $config['ai_provider']) === 'procedural' ? 'selected' : '' }}>Offline Prompt-Driven Vector Engine Only</option>
                    </select>
                </div>

                <div class="space-y-1.5 p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <label for="openai_api_key" class="block text-xs font-bold text-slate-800 dark:text-slate-200">Optional OpenAI DALL-E Key</label>
                        @if(!empty($config['openai_api_key']))
                            <label class="inline-flex items-center gap-1 text-[10px] font-semibold text-rose-500 cursor-pointer">
                                <input type="checkbox" name="clear_openai_key" value="1" class="accent-rose-600 rounded">
                                <span>Clear</span>
                            </label>
                        @endif
                    </div>
                    <input type="password" id="openai_api_key" name="openai_api_key" value="{{ $config['openai_api_key'] }}" placeholder="sk-..." autocomplete="off"
                           class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-mono focus:outline-none focus:border-violet-500">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('ai-studio.index') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                🎨 Open AI Studio ↗
            </a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-sm shadow-lg shadow-violet-600/25 transition">
                💾 Save API Settings
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function apiSettingsApp() {
    return {
        geminiKey: @json($config['gemini_api_key']),
        showGeminiKey: false,
        testing: false,
        testSuccess: false,
        testMessage: '',

        async testGeminiConnection() {
            this.testing = true;
            this.testMessage = '';
            try {
                const res = await fetch("{{ route('admin.api-settings.test-gemini') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ gemini_api_key: this.geminiKey }),
                });
                const data = await res.json();
                this.testSuccess = !!data.success;
                this.testMessage = data.message || 'Done';
            } catch (e) {
                this.testSuccess = false;
                this.testMessage = 'Network error while verifying Gemini API.';
            } finally {
                this.testing = false;
            }
        }
    };
}
</script>
@endpush
@endsection
