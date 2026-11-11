<?php

namespace App\Http\Controllers;

use App\Models\AiCredit;
use App\Models\BulkQuote;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CommercialController extends Controller
{
    /**
     * AI Credits Top-Up Commercial Packs (Single source of truth).
     */
    public static function creditPacks(): array
    {
        return [
            'starter' => [
                'id' => 'starter',
                'name' => 'Starter Spark',
                'credits' => 50,
                'price' => 99,
                'tier' => 'student',
                'badge' => 'Quick Top-Up',
                'description' => 'Ideal for solo designers or single custom hoodies and caps.',
                'features' => [
                    '50 Instant AI Vector/Artwork Credits',
                    'High-Resolution PNG Artwork Exports',
                    '2D & 3D Studio Canvas Sync',
                ],
            ],
            'pro' => [
                'id' => 'pro',
                'name' => 'Creator Pro Pack',
                'credits' => 150,
                'price' => 249,
                'tier' => 'pro',
                'badge' => 'Best Value',
                'popular' => true,
                'description' => 'Built for active campus merch designers & community sellers.',
                'features' => [
                    '150 AI Design Studio Generations',
                    '300 DPI Print-Ready PDF Tech-Pack Exports',
                    'Creator Royalty Payout Eligibility',
                    'Priority Generation Queue',
                ],
            ],
            'club' => [
                'id' => 'club',
                'name' => 'Campus Club Bundle',
                'credits' => 500,
                'price' => 699,
                'tier' => 'club',
                'badge' => 'Clubs & Depts',
                'description' => 'Complete creative suite for university clubs, fests & batch reps.',
                'features' => [
                    '500 AI Design Generations (Lowest Cost/Credit)',
                    'Full Club Merch Package Concepting',
                    'Dedicated Priority Support & Quotes',
                    'Commercial Merchandising License',
                ],
            ],
        ];
    }

    /**
     * Display Pricing & AI Credits Storefront.
     */
    public function pricingPlans()
    {
        $packs = self::creditPacks();
        $userCredit = Auth::check() ? (Auth::user()->aiCredit ?? null) : null;
        $commissionRate = (float) Setting::get('platform_commission_percent', 15.0);
        $royaltyRate = (float) Setting::get('creator_royalty_percent', 8.0);

        return view('commercial.pricing', compact('packs', 'userCredit', 'commissionRate', 'royaltyRate'));
    }

    /**
     * Initiate Purchase of an AI Credits Pack.
     */
    public function purchaseCredits(Request $request)
    {
        $validated = $request->validate([
            'pack' => 'required|in:starter,pro,club',
            'provider' => 'required|in:bkash,nagad,sslcommerz',
        ]);

        $packs = self::creditPacks();
        $pack = $packs[$validated['pack']];
        $trxId = 'CR-' . strtoupper($validated['provider']) . '-' . strtoupper(Str::random(7));

        $payment = Payment::create([
            'order_id' => null,
            'group_campaign_id' => null,
            'user_id' => Auth::id(),
            'provider' => $validated['provider'],
            'transaction_id' => $trxId,
            'amount' => $pack['price'],
            'currency' => 'BDT',
            'status' => 'pending',
            'payload' => [
                'type' => 'ai_credit_topup',
                'pack_id' => $pack['id'],
                'pack_name' => $pack['name'],
                'credits' => $pack['credits'],
                'tier' => $pack['tier'],
            ],
        ]);

        return redirect()->route('credits.gateway', $payment->id);
    }

    /**
     * Payment Gateway Simulation Screen for AI Credits.
     */
    public function creditGateway(Payment $payment)
    {
        if ($payment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('commercial.credit-gateway', compact('payment'));
    }

    /**
     * Complete AI Credit Top-Up Payment Verification.
     */
    public function creditGatewayCallback(Request $request, Payment $payment)
    {
        if ($payment->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($payment->status === 'success') {
            return redirect()->route('ai-studio.index')->with('info', 'This transaction has already been credited.');
        }

        $payload = $payment->payload ?? [];
        $creditsToAdd = (int) ($payload['credits'] ?? 50);
        $newTier = $payload['tier'] ?? 'pro';

        $payment->status = 'success';
        $payment->payload = array_merge($payload, ['confirmed_at' => now()->toDateTimeString()]);
        $payment->save();

        $aiCredit = AiCredit::firstOrCreate(
            ['user_id' => $payment->user_id],
            ['balance' => 25, 'total_used' => 0, 'tier' => 'standard']
        );
        $aiCredit->balance += $creditsToAdd;
        $aiCredit->tier = $newTier;
        $aiCredit->save();

        return redirect()->route('ai-studio.index')
            ->with('success', "Top-up verified! +{$creditsToAdd} AI Credits added to your wallet (Tier: " . strtoupper($newTier) . ").");
    }

    /**
     * Instant Bulk & Club Quote Builder Page.
     */
    public function bulkQuoteForm()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $myQuotes = Auth::check()
            ? BulkQuote::where('user_id', Auth::id())->latest()->take(5)->get()
            : collect();

        return view('commercial.bulk-quote', compact('products', 'myQuotes'));
    }

    /**
     * Store Bulk & Corporate Quote Lead.
     */
    public function submitBulkQuote(Request $request)
    {
        $validated = $request->validate([
            'contact_name' => 'required|string|max:120',
            'phone' => 'required|string|max:25',
            'email' => 'nullable|email|max:120',
            'university' => 'required|string|max:150',
            'organization_name' => 'required|string|max:150',
            'product_type' => 'required|in:hoodie,jersey,tshirt,cap,tote,combo',
            'fabric_preference' => 'nullable|string|max:120',
            'quantity' => 'required|integer|min:15|max:5000',
            'event_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1500',
        ]);

        // Base retail estimate map & volume discount calculation
        $baseRates = [
            'hoodie' => 1150,
            'jersey' => 580,
            'tshirt' => 450,
            'cap' => 360,
            'tote' => 320,
            'combo' => 1650,
        ];
        $base = $baseRates[$validated['product_type']] ?? 650;
        $qty = (int) $validated['quantity'];
        $discountPct = $qty >= 100 ? 0.25 : ($qty >= 50 ? 0.18 : 0.10);
        $estimatedUnit = round($base * (1 - $discountPct), 2);

        $quote = BulkQuote::create([
            'quote_number' => 'QT-' . date('ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'contact_name' => $validated['contact_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? Auth::user()?->email,
            'university' => $validated['university'],
            'organization_name' => $validated['organization_name'],
            'product_type' => $validated['product_type'],
            'fabric_preference' => $validated['fabric_preference'] ?? 'Standard Studio Recommended',
            'quantity' => $qty,
            'estimated_unit_price' => $estimatedUnit,
            'event_date' => $validated['event_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', "Bulk Quote {$quote->quote_number} submitted! Estimated rate: ৳{$estimatedUnit}/pc. Our production desk will contact you shortly.");
    }

    /**
     * Become a Partner Manufacturer Page.
     */
    public function partnerApplyForm()
    {
        $existingSupplier = Auth::check() ? Auth::user()->supplier : null;
        $commissionRate = (float) Setting::get('platform_commission_percent', 15.0);

        return view('commercial.partner-apply', compact('existingSupplier', 'commissionRate'));
    }

    /**
     * Submit Factory Partner Application.
     */
    public function submitPartnerApplication(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:160',
            'phone' => 'required|string|max:25',
            'email' => 'required|email|max:120',
            'city' => 'required|string|max:80',
            'address' => 'required|string|max:400',
            'registration_no' => 'nullable|string|max:100',
            'min_order_qty' => 'required|integer|min:1|max:500',
            'avg_lead_days' => 'required|integer|min:1|max:60',
            'capacity_per_week' => 'required|integer|min:10|max:50000',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $slug = Str::slug($validated['company_name']) . '-' . $user->id;

        Supplier::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $validated['company_name'],
                'slug' => $slug,
                'registration_no' => $validated['registration_no'] ?? null,
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'city' => $validated['city'],
                'address' => $validated['address'],
                'min_order_qty' => $validated['min_order_qty'],
                'avg_lead_days' => $validated['avg_lead_days'],
                'capacity_per_week' => $validated['capacity_per_week'],
                'bio' => $validated['bio'] ?? null,
                'is_verified' => false,
            ]
        );

        return back()->with('success', 'Factory application submitted! Our Admin operations team will inspect and activate your partner hub.');
    }

    /**
     * Customer Support & Refunds Portal.
     */
    public function supportCenter()
    {
        $userId = Auth::id();
        $tickets = SupportTicket::where('user_id', $userId)->latest()->get();
        $refunds = Refund::where('user_id', $userId)->with('order')->latest()->get();
        $orders = Order::where('user_id', $userId)->latest()->get();

        return view('commercial.support', compact('tickets', 'refunds', 'orders'));
    }

    /**
     * Customer Creates a Support Ticket.
     */
    public function storeTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:180',
            'category' => 'required|in:Order,Design,Supplier,Payment,General',
            'priority' => 'required|in:low,medium,high',
            'message' => 'required|string|max:2000',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'ticket_number' => 'TKT-' . strtoupper(Str::random(6)),
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'messages' => [
                [
                    'sender' => 'customer',
                    'name' => Auth::user()->name,
                    'body' => $validated['message'],
                    'at' => now()->toDateTimeString(),
                ],
            ],
        ]);

        return back()->with('success', "Support Ticket {$ticket->ticket_number} created! Our concierge team will respond shortly.");
    }

    /**
     * Customer Replies to Existing Ticket.
     */
    public function replyTicket(Request $request, SupportTicket $ticket)
    {
        if ($ticket->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $messages = $ticket->messages ?? [];
        $messages[] = [
            'sender' => 'customer',
            'name' => Auth::user()->name,
            'body' => $validated['message'],
            'at' => now()->toDateTimeString(),
        ];

        $ticket->messages = $messages;
        if ($ticket->status === 'resolved' || $ticket->status === 'closed') {
            $ticket->status = 'open';
        }
        $ticket->save();

        return back()->with('success', "Reply added to Ticket {$ticket->ticket_number}.");
    }

    /**
     * Customer Submits an Order Refund Request.
     */
    public function requestRefund(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason' => 'required|string|min:10|max:1500',
        ]);

        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $existingPending = Refund::where('order_id', $order->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existingPending) {
            return back()->with('error', "A refund claim already exists for order {$order->order_number}.");
        }

        Refund::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'amount' => $order->total,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', "Refund request submitted for order {$order->order_number}. Admin Finance will review within 24 hours.");
    }
}
