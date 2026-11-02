@extends('layouts.app')

@section('title', $club->name . ' — Collaborative Design Workspace')

@section('content')
<div class="min-h-screen bg-slate-950 py-10" x-data="workspaceApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Workspace Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold text-violet-400 uppercase tracking-wider">{{ $club->name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-cyan-500/20 text-cyan-300">
                        Collaborative Hub
                    </span>
                </div>
                <h1 class="text-3xl font-black font-display text-white">
                    Merchandise Review & Voting Studio
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('customizer.studio') }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 font-bold text-white text-xs shadow-md shadow-violet-600/30 transition">
                    + New 3D Proposal
                </a>
            </div>
        </div>

        <!-- Collaborative Designs Review Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Designs List Left -->
            <div class="lg:col-span-7 space-y-6">
                <h3 class="text-lg font-bold text-white">Submitted Proposals & Concepts</h3>

                @forelse($club->designs as $design)
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-5">
                    
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $design->user->avatar_url }}" alt="{{ $design->user->name }}" class="w-10 h-10 rounded-xl border border-violet-500/40">
                            <div>
                                <h4 class="font-bold text-white text-base">{{ $design->title }}</h4>
                                <div class="text-xs text-slate-400">Proposed by <span class="text-slate-200">{{ $design->user->name }}</span></div>
                            </div>
                        </div>

                        <!-- Upvote / Downvote Controls -->
                        <div class="flex items-center gap-2 p-1 bg-slate-900 rounded-xl border border-slate-800">
                            <button type="button" @click="castVote({{ $design->id }}, 'up')" class="px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-800 text-emerald-400 flex items-center gap-1 transition">
                                <span>▲</span>
                                <span id="up-count-{{ $design->id }}">{{ $design->upvotes_count }}</span>
                            </button>
                            <span class="text-slate-700">|</span>
                            <button type="button" @click="castVote({{ $design->id }}, 'down')" class="px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-800 text-rose-400 flex items-center gap-1 transition">
                                <span>▼</span>
                                <span id="down-count-{{ $design->id }}">{{ $design->downvotes_count }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Visual Preview -->
                    <div class="aspect-[16/9] rounded-2xl overflow-hidden bg-slate-900 border border-slate-800/80">
                        <img src="{{ $design->preview_image }}" class="w-full h-full object-cover">
                    </div>

                    <p class="text-xs text-slate-300 leading-relaxed">
                        {{ $design->description }}
                    </p>

                    <!-- Feedback Stream & Comments -->
                    <div class="space-y-3 pt-3 border-t border-slate-800">
                        <span class="text-xs font-bold text-slate-400 block">Member Feedback ({{ $design->comments->count() }})</span>
                        
                        <div class="space-y-2">
                            @foreach($design->comments->take(4) as $comm)
                            <div class="p-2.5 rounded-xl bg-slate-900/70 border border-slate-800/80 text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-slate-300">{{ $comm->user->name }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $comm->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-400">{{ $comm->content }}</p>
                            </div>
                            @endforeach
                        </div>

                        <!-- Post Comment Form -->
                        <form action="{{ route('designs.comment', $design->id) }}" method="POST" class="flex gap-2 pt-1">
                            @csrf
                            <input type="text" name="content" required placeholder="Add constructive design review feedback..." class="flex-1 px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-xs transition">
                                Post
                            </button>
                        </form>
                    </div>

                    <!-- Direct Action Links -->
                    <div class="flex items-center justify-between pt-3 border-t border-slate-800 text-xs">
                        <a href="{{ route('customizer.studio') }}?design_id={{ $design->id }}" class="text-cyan-400 hover:text-cyan-300 font-bold">
                            Inspect in 3D Customizer &rarr;
                        </a>
                        @if($isLeader)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            LEADER VERIFIED
                        </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="glass-panel p-12 text-center rounded-3xl border border-slate-800">
                    <p class="text-slate-400 text-sm">No collaborative designs uploaded for this club yet.</p>
                </div>
                @endforelse
            </div>

            <!-- Right Sidebar: Members & Approval Guidelines -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Roster -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-sm">Committee & Reviewers</h3>
                    <div class="space-y-2.5">
                        @foreach($club->members as $mem)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 text-xs">
                            <div class="flex items-center gap-2.5">
                                <img src="{{ $mem->user->avatar_url }}" class="w-7 h-7 rounded-lg">
                                <div>
                                    <div class="font-bold text-white">{{ $mem->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 capitalize">{{ $mem->role }}</div>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-emerald-400">ACTIVE</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Approval Checklist -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-3 text-xs text-slate-400 leading-relaxed">
                    <h4 class="font-bold text-white text-sm">Production Approval Checklist</h4>
                    <p>&bull; Minimum 15 positive upvotes from verified club members.</p>
                    <p>&bull; High-resolution vector placement verified on front and back.</p>
                    <p>&bull; Supplier sample quotation reviewed and approved by treasurer.</p>
                </div>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
function workspaceApp() {
    return {
        async castVote(designId, voteType) {
            try {
                const res = await fetch(`/designs/${designId}/vote`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ vote_type: voteType })
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById(`up-count-${designId}`).innerText = data.upvotes;
                    document.getElementById(`down-count-${designId}`).innerText = data.downvotes;
                    window.showToast('success', data.message);
                } else {
                    window.showToast('error', data.message);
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

