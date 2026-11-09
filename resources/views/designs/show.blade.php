@extends('layouts.app')

@section('title', $design->title . ' — Campus Community Design')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12" x-data="designDetailApp()">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>/</span>
            <a href="{{ route('designs.index') }}" class="hover:text-white">Designs</a>
            <span>/</span>
            <span class="text-white font-medium">{{ $design->title }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left: Artwork Visual -->
            <div class="lg:col-span-7 space-y-4">
                <div class="relative aspect-square rounded-3xl overflow-hidden glass-panel border border-slate-800 bg-slate-900 p-6 flex items-center justify-center">
                    <img src="{{ $design->preview_image }}" alt="{{ $design->title }}" class="w-full h-full object-contain">
                </div>
            </div>

            <!-- Right: Details, Creator & Order -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-400">
                        {{ $design->club?->name ?? 'Campus Creator Community' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black font-display text-white mt-1">
                        {{ $design->title }}
                    </h1>
                    <div class="flex items-center gap-4 mt-2 text-xs text-slate-400">
                        <span class="flex items-center gap-1 text-pink-400 font-bold">
                            <span>❤️</span>
                            <span id="design-likes">{{ $design->likes_count }}</span> likes
                        </span>
                        <span>&bull;</span>
                        <span>{{ $design->views_count }} views</span>
                        <span>&bull;</span>
                        <span class="text-emerald-400 font-semibold">{{ $design->sales_count }} units produced</span>
                    </div>
                </div>

                <!-- Creator Card -->
                <div class="glass-panel p-4 rounded-2xl border border-slate-800 flex items-center gap-3">
                    <img src="{{ $design->user->avatar_url }}" alt="{{ $design->user->name }}" class="w-10 h-10 rounded-xl border border-violet-500/30">
                    <div>
                        <div class="font-bold text-white text-xs">{{ $design->user->name }}</div>
                        <div class="text-[10px] text-slate-400">{{ $design->user->university?->name ?? 'Design Contributor' }}</div>
                    </div>
                </div>

                <p class="text-slate-300 text-xs leading-relaxed">
                    {{ $design->description }}
                </p>

                <!-- Actions: 3D Studio & Direct Order -->
                <div class="space-y-3 pt-4 border-t border-slate-800">
                    <a href="{{ route('customizer.studio') }}?design_id={{ $design->id }}" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-xs text-center shadow-lg shadow-violet-600/30 flex items-center justify-center gap-2 transition">
                        <span>⚡ Launch in 3D Customizer Studio</span>
                        <span>&rarr;</span>
                    </a>

                    <button type="button" @click="likeDesign()" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 font-semibold text-xs text-slate-300 hover:text-white transition flex items-center justify-center gap-2">
                        <span>❤️ Upvote & Support Creator</span>
                    </button>
                </div>

                <!-- Comments & Community Feedback -->
                <div class="glass-panel p-5 rounded-2xl border border-slate-800 space-y-3 text-xs">
                    <h4 class="font-bold text-white text-xs">Discussion & Reviews ({{ $design->comments->count() }})</h4>
                    <div class="space-y-2 max-h-40 overflow-y-auto">
                        @foreach($design->comments as $c)
                        <div class="p-2 rounded-lg bg-slate-900 border border-slate-800">
                            <span class="font-bold text-slate-300">{{ $c->user->name }}:</span>
                            <span class="text-slate-400">{{ $c->content }}</span>
                        </div>
                        @endforeach
                    </div>

                    <form action="{{ route('designs.comment', $design->id) }}" method="POST" class="flex gap-2 pt-2">
                        @csrf
                        <input type="text" name="content" required placeholder="Leave feedback..." class="flex-1 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs">
                            Send
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function designDetailApp() {
    return {
        async likeDesign() {
            try {
                const res = await fetch("{{ route('designs.vote', $design->id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ vote_type: 'up' })
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById('design-likes').innerText = data.upvotes;
                    window.showToast('success', data.message);
                } else {
                    window.showToast('warning', data.message);
                }
            } catch(e) {
                window.showToast('error', 'Error casting vote.');
            }
        }
    };
}
</script>
@endpush
@endsection

