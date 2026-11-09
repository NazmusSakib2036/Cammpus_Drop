@extends('layouts.app')

@section('title', $campaign->title . ' — CampusDrop')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Breadcrumb & Club Header -->
        <div class="flex items-center justify-between text-xs text-slate-400">
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span>/</span>
                <a href="{{ route('campaigns.index') }}" class="hover:text-white">Campaigns</a>
                <span>/</span>
                <span class="text-white font-medium">{{ $campaign->title }}</span>
            </div>
            <div class="text-xs font-mono text-cyan-400">
                DEADLINE: {{ $campaign->deadline->format('M d, Y') }} ({{ $campaign->deadline->diffForHumans() }})
            </div>
        </div>

        <!-- Main Campaign Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left Column: Media & Campaign Narrative -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Cover Image -->
                <div class="relative aspect-[16/10] rounded-3xl overflow-hidden glass-panel border border-slate-800 bg-slate-900">
                    <img src="{{ $campaign->cover_image }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1.5 rounded-full text-xs font-bold bg-violet-600/90 text-white backdrop-blur-md">
                        {{ $campaign->club?->name ?? 'Verified Campus Drop' }}
                    </div>
                </div>

                <!-- Story & Overview -->
                <div class="space-y-4">
                    <h1 class="text-3xl sm:text-4xl font-black font-display text-white">
                        {{ $campaign->title }}
                    </h1>
                    <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                        {{ $campaign->description }}
                    </p>
                </div>

                <!-- Volume Price Milestones & Rules -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                    <h3 class="font-bold text-white text-base">Automatic Volume Price Unlocks</h3>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800">
                            <div class="text-xs text-slate-400">Tier 1 ({{ $campaign->tier_1_qty }}+ pcs)</div>
                            <div class="text-lg font-black text-white mt-1">৳{{ number_format($campaign->tier_1_price) }}</div>
                            <div class="text-[10px] text-slate-500 mt-1">Squad Milestone</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800">
                            <div class="text-xs text-slate-400">Tier 2 ({{ $campaign->tier_2_qty }}+ pcs)</div>
                            <div class="text-lg font-black text-white mt-1">৳{{ number_format($campaign->tier_2_price) }}</div>
                            <div class="text-[10px] text-slate-500 mt-1">Club Milestone</div>
                        </div>
                        <div class="p-4 rounded-2xl bg-cyan-950/30 border border-cyan-500/40">
                            <div class="text-xs text-cyan-400 font-bold">Tier 3 ({{ $campaign->tier_3_qty }}+ pcs)</div>
                            <div class="text-lg font-black text-cyan-300 mt-1">৳{{ number_format($campaign->tier_3_price) }}</div>
                            <div class="text-[10px] text-cyan-500 mt-1">Maximum Discount</div>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400 italic">
                        * Note: When higher volume tiers are reached, final unit prices are adjusted and any excess balance refunded or credited.
                    </p>
                </div>

                <!-- ======================================================== -->
                <!-- COLLABORATIVE DESIGN VOTING & LEADERBOARD (PRIORITY 5)   -->
                <!-- ======================================================== -->
                <div id="voting" class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-800 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30">
                                    DEMOCRATIC DROP
                                </span>
                                <h3 class="font-bold text-white text-base">Collaborative Design Voting</h3>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">
                                Rank your top 3 choices. Points: 1st (+3 pts), 2nd (+2 pts), 3rd (+1 pt). 1 vote per member.
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-mono text-cyan-400 font-bold">{{ $totalVotesCount }} Total Ballots</span>
                        </div>
                    </div>

                    <!-- Live Ranked Leaderboard -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                            <span>🏆 Live Design Standings</span>
                        </h4>

                        <div class="grid grid-cols-1 gap-2.5">
                            @forelse($candidates as $idx => $cand)
                            @php
                                $maxScore = max(1, $candidates->first()?->score ?? 1);
                                $percent = round(($cand->score / $maxScore) * 100);
                            @endphp
                            <div class="p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center justify-between gap-4 transition hover:border-slate-700">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-xs shrink-0
                                        {{ $idx === 0 ? 'bg-amber-500/20 text-amber-400 border border-amber-500/40' : '' }}
                                        {{ $idx === 1 ? 'bg-slate-300/20 text-slate-200 border border-slate-300/40' : '' }}
                                        {{ $idx === 2 ? 'bg-amber-700/20 text-amber-600 border border-amber-700/40' : '' }}
                                        {{ $idx > 2 ? 'bg-slate-800 text-slate-400' : '' }}">
                                        #{{ $idx + 1 }}
                                    </div>
                                    <div class="w-12 h-12 rounded-xl bg-slate-950 border border-slate-800 overflow-hidden shrink-0 flex items-center justify-center">
                                        <img src="{{ $cand->design->preview_image ?? $campaign->cover_image }}" alt="{{ $cand->design->title }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-white truncate">{{ $cand->design->title }}</div>
                                        <div class="text-[11px] text-slate-400">By {{ $cand->design->user->name ?? 'Campus Creator' }}</div>
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <div class="text-sm font-black text-violet-400">{{ $cand->score }} <span class="text-[10px] font-normal text-slate-400">pts</span></div>
                                    <div class="text-[10px] text-slate-500">{{ $cand->vote_count }} mentions</div>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-slate-500 italic">No candidate designs registered yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Voting Action Area -->
                    <div class="pt-4 border-t border-slate-800">
                        @if($userVote)
                        <!-- Already Voted Card -->
                        <div class="p-4 rounded-2xl bg-emerald-950/20 border border-emerald-500/40 space-y-2">
                            <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Your Ranked Ballot Has Been Cast</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs text-slate-300 pt-1">
                                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                                    <span class="text-[10px] text-amber-400 font-bold block">1st Choice (+3 pts)</span>
                                    <strong class="text-white">{{ $userVote->rank1Design->title ?? 'Design #' . $userVote->rank_1_design_id }}</strong>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                                    <span class="text-[10px] text-slate-300 font-bold block">2nd Choice (+2 pts)</span>
                                    <strong class="text-white">{{ $userVote->rank2Design->title ?? ($userVote->rank_2_design_id ? 'Design #' . $userVote->rank_2_design_id : 'None') }}</strong>
                                </div>
                                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                                    <span class="text-[10px] text-amber-600 font-bold block">3rd Choice (+1 pt)</span>
                                    <strong class="text-white">{{ $userVote->rank3Design->title ?? ($userVote->rank_3_design_id ? 'Design #' . $userVote->rank_3_design_id : 'None') }}</strong>
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-400 italic">
                                * Your vote is sealed. Exactly 1 vote per member is enforced to prevent ballot stuffing.
                            </p>
                        </div>

                        @elseif($campaign->isExpired() || in_array($campaign->status, ['in_production', 'completed', 'cancelled']))
                        <!-- Voting Closed -->
                        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 text-xs text-slate-400 text-center">
                            Voting is closed for this campaign drop as the deadline has passed or production has begun.
                        </div>

                        @elseif(Auth::check())
                        <!-- Voting Ballot Form -->
                        <form action="{{ route('campaigns.vote', $campaign->slug) }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-white uppercase tracking-wider">Cast Your Ranked Ballot</span>
                                <span class="text-[10px] text-violet-400">1 Vote Limit</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <!-- Rank 1 -->
                                <div>
                                    <label class="block text-xs font-semibold text-amber-400 mb-1">🥇 1st Choice (Required)</label>
                                    <select name="rank_1_design_id" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                                        <option value="">Select #1 Design...</option>
                                        @foreach($candidates as $cand)
                                        <option value="{{ $cand->design_id }}">{{ $cand->design->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Rank 2 -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1">🥈 2nd Choice (Optional)</label>
                                    <select name="rank_2_design_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                                        <option value="">Select #2 Design...</option>
                                        @foreach($candidates as $cand)
                                        <option value="{{ $cand->design_id }}">{{ $cand->design->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Rank 3 -->
                                <div>
                                    <label class="block text-xs font-semibold text-amber-600 mb-1">🥉 3rd Choice (Optional)</label>
                                    <select name="rank_3_design_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500">
                                        <option value="">Select #3 Design...</option>
                                        @foreach($candidates as $cand)
                                        <option value="{{ $cand->design_id }}">{{ $cand->design->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-400 mb-1">Feedback / Suggested Refinements (Optional)</label>
                                <textarea name="feedback" rows="2" placeholder="e.g. Love the typography, maybe use reflective silver ink..." class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none"></textarea>
                            </div>

                            <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-violet-600/30 transition">
                                🗳️ Submit Ranked Choices (Points Applied Instantly)
                            </button>
                        </form>

                        @else
                        <!-- Guest Call to Action -->
                        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Sign in with your university account to participate in this vote.</span>
                            <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-bold transition">
                                Sign In &rarr;
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Participants Roster -->
                <div class="glass-panel p-6 rounded-3xl border border-slate-800 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-white text-sm">Recent Drop Participants</h3>
                        <span class="text-xs text-slate-400">{{ $participantCount }} members joined</span>
                    </div>

                    <div class="space-y-2">
                        @forelse($campaign->members->take(6) as $m)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/60 border border-slate-800/80 text-xs">
                            <div class="flex items-center gap-2.5">
                                <img src="{{ $m->user->avatar_url }}" alt="{{ $m->user->name }}" class="w-6 h-6 rounded-full border border-violet-500/30">
                                <span class="font-semibold text-slate-200">{{ $m->user->name }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-400">
                                <span>Size: <strong class="text-white">{{ $m->size }}</strong></span>
                                <span>Qty: <strong class="text-cyan-400">{{ $m->quantity }}</strong></span>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-slate-500 italic">Be the first to join this campaign drop!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Status & Join Box -->
            <div class="lg:col-span-5 space-y-6">
                
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6 sticky top-28 shadow-2xl">
                    
                    <!-- Progress Card -->
                    <div class="space-y-3 pb-6 border-b border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-400">Total Campaign Progress</span>
                            <span class="text-lg font-black text-cyan-400">{{ $campaign->progress_percentage }}%</span>
                        </div>
                        <div class="w-full h-3 rounded-full bg-slate-900 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-violet-500 via-purple-500 to-cyan-400 transition-all duration-700" style="width: {{ $campaign->progress_percentage }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Current: <strong class="text-white">{{ $campaign->current_quantity }} units</strong></span>
                            <span>Target: <strong class="text-white">{{ $campaign->target_quantity }} units</strong></span>
                        </div>
                    </div>

                    <!-- Current Price Display -->
                    <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Current Unlocked Price</span>
                            <span class="text-2xl font-black text-white">BDT {{ number_format($currentTierPrice) }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-emerald-400 font-bold block uppercase tracking-wider">Tier Active</span>
                            <span class="text-xs text-slate-400">Per Garment</span>
                        </div>
                    </div>

                    <!-- Join Campaign Form -->
                    <form action="{{ route('campaigns.join', $campaign->slug) }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Size Selector -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Select Garment Size</label>
                            <select name="size" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                                <option value="S">Small (S) — Chest 38"</option>
                                <option value="M">Medium (M) — Chest 40"</option>
                                <option value="L" selected>Large (L) — Chest 42"</option>
                                <option value="XL">Extra Large (XL) — Chest 44"</option>
                                <option value="XXL">Double Extra Large (XXL) — Chest 46"</option>
                            </select>
                        </div>

                        <!-- Color Selector -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Color Variation</label>
                            <select name="color" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs focus:border-violet-500 focus:outline-none">
                                <option value="Obsidian Black">Obsidian Black</option>
                                <option value="Electric Violet">Electric Violet</option>
                                <option value="Arctic White">Arctic White</option>
                                <option value="Midnight Indigo">Midnight Indigo</option>
                            </select>
                        </div>

                        <!-- Quantity Selector -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Your Order Quantity</label>
                            <input type="number" name="quantity" min="1" max="20" value="1" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm font-bold focus:border-violet-500 focus:outline-none">
                        </div>

                        <!-- Payment Method Provider -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Payment Method</label>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <label class="p-2.5 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer flex items-center gap-2 hover:border-violet-500">
                                    <input type="radio" name="payment_method" value="bkash" checked class="text-violet-600">
                                    <span class="font-bold text-pink-400">bKash Pay</span>
                                </label>
                                <label class="p-2.5 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer flex items-center gap-2 hover:border-violet-500">
                                    <input type="radio" name="payment_method" value="nagad" class="text-violet-600">
                                    <span class="font-bold text-orange-400">Nagad Pay</span>
                                </label>
                                <label class="p-2.5 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer flex items-center gap-2 hover:border-violet-500">
                                    <input type="radio" name="payment_method" value="sslcommerz" class="text-violet-600">
                                    <span class="font-bold text-blue-400">Card / Banking</span>
                                </label>
                                <label class="p-2.5 rounded-xl bg-slate-900 border border-slate-700 cursor-pointer flex items-center gap-2 hover:border-violet-500">
                                    <input type="radio" name="payment_method" value="cod" class="text-violet-600">
                                    <span class="font-bold text-slate-300">Campus Pickup COD</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 via-purple-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 font-bold text-white text-sm shadow-xl shadow-violet-600/30 transition duration-200">
                            Confirm & Join Campaign Drop
                        </button>
                    </form>

                </div>

            </div>
        </div>

    </div>
</div>
@endsection

