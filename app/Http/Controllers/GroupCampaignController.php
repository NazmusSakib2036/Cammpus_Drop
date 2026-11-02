<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\GroupCampaignMember;
use App\Models\Product;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GroupCampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = GroupCampaign::with(['club.university', 'product', 'design', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'active');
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
            ->with(['club.university', 'product.variants', 'design', 'creator', 'members.user'])
            ->firstOrFail();

        $participantCount = $campaign->members->count();
        $totalQuantity = $campaign->members->sum('quantity');

        // Dynamic price based on tier reached
        $currentTierPrice = $campaign->current_tier_price;

        return view('campaigns.show', compact('campaign', 'participantCount', 'totalQuantity', 'currentTierPrice'));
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

        if ($campaign->isExpired() || $campaign->status !== 'active') {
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

