<?php

namespace App\Http\Controllers;

use App\Models\CampaignCandidate;
use App\Models\CampaignVote;
use App\Models\Club;
use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\GroupCampaignMember;
use App\Models\Product;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GroupCampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = GroupCampaign::with(['club.university', 'product', 'design', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['active', 'target_reached']);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $campaigns = $query->latest()->paginate(9)->withQueryString();

        return view('campaigns.index', compact('campaigns'));
    }

    public function show(string $slug)
    {
        $campaign = GroupCampaign::where('slug', $slug)
            ->with(['club.university', 'product.variants', 'design', 'creator', 'members.user', 'candidates.design.user'])
            ->firstOrFail();

        // If candidates are empty, automatically attach public designs as candidates
        if ($campaign->candidates->isEmpty()) {
            $candidateQuery = Design::where('is_public', true);
            if ($campaign->club_id) {
                $clubDesigns = (clone $candidateQuery)->where('club_id', $campaign->club_id)->get();
                $designs = $clubDesigns->isNotEmpty() ? $clubDesigns : $candidateQuery->take(6)->get();
            } else {
                $designs = $candidateQuery->take(6)->get();
            }

            foreach ($designs as $d) {
                CampaignCandidate::firstOrCreate([
                    'group_campaign_id' => $campaign->id,
                    'design_id' => $d->id,
                ]);
            }

            $campaign->load('candidates.design.user');
        }

        // Sort candidates by score descending, then vote_count descending
        $candidates = $campaign->candidates->sortByDesc(fn($c) => $c->score * 1000 + $c->vote_count)->values();

        $userVote = Auth::check() ? CampaignVote::where('group_campaign_id', $campaign->id)
            ->where('user_id', Auth::id())
            ->with(['rank1Design', 'rank2Design', 'rank3Design'])
            ->first() : null;

        $totalVotesCount = $campaign->votes()->count();
        $participantCount = $campaign->members->count();
        $totalQuantity = $campaign->members->sum('quantity');

        // Dynamic price based on tier reached
        $currentTierPrice = $campaign->current_tier_price;

        return view('campaigns.show', compact('campaign', 'participantCount', 'totalQuantity', 'currentTierPrice', 'candidates', 'userVote', 'totalVotesCount'));
    }

    /**
     * Submit Ranked Choice Vote (Top 3) for Campaign Candidates.
     */
    public function vote(Request $request, string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in to vote on campaign designs.');
        }

        $campaign = GroupCampaign::where('slug', $slug)->firstOrFail();

        if ($campaign->isExpired() || in_array($campaign->status, ['in_production', 'completed', 'cancelled'])) {
            return back()->with('error', 'Voting is closed for this campaign as the deadline has passed or production has begun.');
        }

        // Duplicate vote check
        $existingVote = CampaignVote::where('group_campaign_id', $campaign->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingVote) {
            return back()->with('error', 'You have already cast your vote for this campaign. Duplicate voting is rejected.');
        }

        $validated = $request->validate([
            'rank_1_design_id' => 'required|exists:designs,id',
            'rank_2_design_id' => 'nullable|exists:designs,id|different:rank_1_design_id',
            'rank_3_design_id' => 'nullable|exists:designs,id|different:rank_1_design_id|different:rank_2_design_id',
            'feedback' => 'nullable|string|max:500',
        ], [
            'rank_2_design_id.different' => 'Rank 2 choice must be different from Rank 1.',
            'rank_3_design_id.different' => 'Rank 3 choice must be different from Rank 1 and Rank 2.',
        ]);

        DB::transaction(function () use ($campaign, $validated) {
            CampaignVote::create([
                'group_campaign_id' => $campaign->id,
                'user_id' => Auth::id(),
                'rank_1_design_id' => $validated['rank_1_design_id'],
                'rank_2_design_id' => $validated['rank_2_design_id'] ?? null,
                'rank_3_design_id' => $validated['rank_3_design_id'] ?? null,
                'feedback' => $validated['feedback'] ?? null,
            ]);

            // Borda count points: Rank 1 = 3 pts, Rank 2 = 2 pts, Rank 3 = 1 pt
            $c1 = CampaignCandidate::firstOrCreate([
                'group_campaign_id' => $campaign->id,
                'design_id' => $validated['rank_1_design_id'],
            ]);
            $c1->increment('score', 3);
            $c1->increment('vote_count', 1);

            if (!empty($validated['rank_2_design_id'])) {
                $c2 = CampaignCandidate::firstOrCreate([
                    'group_campaign_id' => $campaign->id,
                    'design_id' => $validated['rank_2_design_id'],
                ]);
                $c2->increment('score', 2);
                $c2->increment('vote_count', 1);
            }

            if (!empty($validated['rank_3_design_id'])) {
                $c3 = CampaignCandidate::firstOrCreate([
                    'group_campaign_id' => $campaign->id,
                    'design_id' => $validated['rank_3_design_id'],
                ]);
                $c3->increment('score', 1);
                $c3->increment('vote_count', 1);
            }
        });

        return redirect()->to(route('campaigns.show', $campaign->slug) . '#voting')
            ->with('success', 'Your ranked votes have been successfully recorded! Live leaderboard updated.');
    }

    public function create()
    {
        $user = Auth::user();
        $clubs = Club::where('leader_id', $user->id)->get();
        if ($user->isAdmin() && $clubs->isEmpty()) {
            $clubs = Club::all();
        }
        $products = Product::where('is_active', true)->where('is_customizable', true)->get();
        $designs = Design::where('user_id', $user->id)->get();

        return view('campaigns.create', compact('clubs', 'products', 'designs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'club_id' => 'nullable|exists:clubs,id',
            'product_id' => 'required|exists:products,id',
            'design_id' => 'nullable|exists:designs,id',
            'description' => 'required|string',
            'target_quantity' => 'required|integer|min:20',
            'min_order_qty' => 'required|integer|min:10',
            'base_price' => 'required|numeric|min:100',
            'tier_1_qty' => 'required|integer|min:10',
            'tier_1_price' => 'required|numeric|min:50',
            'tier_2_qty' => 'required|integer|min:20',
            'tier_2_price' => 'required|numeric|min:50',
            'tier_3_qty' => 'required|integer|min:30',
            'tier_3_price' => 'required|numeric|min:50',
            'deadline' => 'required|date|after:today',
            'cover_image' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $campaign = GroupCampaign::create([
            'creator_id' => Auth::id(),
            'club_id' => $validated['club_id'] ?? null,
            'product_id' => $validated['product_id'],
            'design_id' => $validated['design_id'] ?? null,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . rand(100, 999),
            'description' => $validated['description'],
            'target_quantity' => $validated['target_quantity'],
            'current_quantity' => 0,
            'min_order_qty' => $validated['min_order_qty'],
            'base_price' => $validated['base_price'],
            'tier_1_qty' => $validated['tier_1_qty'],
            'tier_1_price' => $validated['tier_1_price'],
            'tier_2_qty' => $validated['tier_2_qty'],
            'tier_2_price' => $validated['tier_2_price'],
            'tier_3_qty' => $validated['tier_3_qty'],
            'tier_3_price' => $validated['tier_3_price'],
            'deadline' => Carbon::parse($validated['deadline']),
            'status' => 'active',
            'cover_image' => $validated['cover_image'] ?? $product->featured_image,
        ]);

        return redirect()->route('campaigns.show', $campaign->slug)
            ->with('success', 'Group Order Campaign launched successfully! Share the campaign link with campus members.');
    }

    /**
     * Join Campaign with size selection and payment.
     */
    public function join(Request $request, string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in to join this campaign.');
        }

        $campaign = GroupCampaign::where('slug', $slug)->firstOrFail();

        if ($campaign->isExpired() || in_array($campaign->status, ['in_production', 'completed', 'cancelled'])) {
            return back()->with('error', 'This campaign is no longer accepting new orders.');
        }

        $validated = $request->validate([
            'size' => 'required|string',
            'color' => 'required|string',
            'quantity' => 'required|integer|min:1|max:20',
            'payment_method' => 'required|in:bkash,nagad,sslcommerz,cod',
        ]);

        $unitPrice = $campaign->current_tier_price;
        $totalAmount = $unitPrice * $validated['quantity'];

        $trxId = strtoupper($validated['payment_method']) . '-' . rand(10000000, 99999999);

        $member = GroupCampaignMember::create([
            'group_campaign_id' => $campaign->id,
            'user_id' => Auth::id(),
            'size' => $validated['size'],
            'color' => $validated['color'],
            'quantity' => $validated['quantity'],
            'unit_price' => $unitPrice,
            'total_amount' => $totalAmount,
            'payment_status' => $validated['payment_method'] === 'cod' ? 'pending' : 'paid',
            'trx_id' => $trxId,
            'payment_method' => $validated['payment_method'],
        ]);

        // Increment campaign quantity
        $campaign->increment('current_quantity', $validated['quantity']);

        // Check if target reached
        if ($campaign->current_quantity >= $campaign->target_quantity && $campaign->status === 'active') {
            $campaign->status = 'target_reached';
            $campaign->save();
        }

        return redirect()->route('campaigns.show', $campaign->slug)
            ->with('success', "You have successfully joined {$campaign->title}! Quantity updated.");
    }
}

