<?php

namespace App\Http\Controllers;

use App\Models\AiGeneration;
use App\Models\Category;
use App\Models\Club;
use App\Models\Coupon;
use App\Models\Customization;
use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Main entry dashboard: routes to appropriate portal based on user role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isSupplier()) {
            return redirect()->route('supplier.portal');
        } elseif ($user->isClubRep()) {
            return redirect()->route('club.dashboard');
        }

        return redirect()->route('customer.dashboard');
    }

    /**
     * Customer Dashboard.
     */
    public function customerDashboard()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with(['items.product', 'shipment'])
            ->latest()
            ->take(5)
            ->get();

        $customizations = Customization::where('user_id', $user->id)
            ->with('product')
            ->latest()
            ->take(4)
            ->get();

        $aiGenerations = AiGeneration::where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        $campaigns = $user->campaignParticipations()
            ->with('campaign.product')
            ->latest()
            ->take(4)
            ->get();

        $metrics = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'ai_credits' => $user->aiCredit?->balance ?? 25,
            'saved_customizations' => Customization::where('user_id', $user->id)->count(),
            'active_campaigns' => $campaigns->count(),
        ];

        return view('dashboard.customer', compact('user', 'orders', 'customizations', 'aiGenerations', 'campaigns', 'metrics'));
    }

    /**
     * Customer Customizations List.
     */
    public function customerCustomizations()
    {
        $customizations = Customization::where('user_id', Auth::id())
            ->with('product')
            ->latest()
            ->paginate(12);

        return view('dashboard.customizations', compact('customizations'));
    }

    /**
     * Customer Orders List.
     */
    public function customerOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'items.design', 'shipment'])
            ->latest()
            ->paginate(10);

        return view('dashboard.orders', compact('orders'));
    }

    /**
     * Club Representative Dashboard.
     */
    public function clubDashboard()
    {
        $user = Auth::user();
        $club = Club::where('leader_id', $user->id)->first() ?? Club::first();

        $campaigns = GroupCampaign::where('club_id', $club?->id)
            ->with(['product', 'members'])
            ->latest()
            ->get();

        $designs = Design::where('club_id', $club?->id)
            ->with('votes')
            ->latest()
            ->get();

        $members = $club ? $club->members()->with('user')->get() : collect();

        return view('dashboard.club', compact('club', 'campaigns', 'designs', 'members'));
    }

    /**
     * Admin Dashboard with Platform Metrics and Chart.js analytics.
     */
    public function adminDashboard()
    {
        $metrics = [
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'pending_orders' => Order::whereIn('status', ['pending_confirmation', 'awaiting_payment', 'payment_confirmed'])->count(),
            'active_campaigns' => GroupCampaign::where('status', 'active')->count(),
            'verified_suppliers' => Supplier::where('is_verified', true)->count(),
            'total_designs' => Design::count(),
            'ai_generations' => AiGeneration::count(),
        ];

        $recentOrders = Order::with(['user', 'supplier'])
            ->latest()
            ->take(8)
            ->get();

        $pendingSuppliers = Supplier::where('is_verified', false)->with('user')->get();

        $categories = Category::withCount('products')->get();

        // Monthly sales data for Chart.js
        $monthlyLabels = ['Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr'];
        $monthlyRevenue = [45000, 89000, 120000, 165000, 210000, 285000];
        $monthlyOrders = [38, 72, 95, 134, 180, 240];

        return view('admin.dashboard', compact(
            'metrics',
            'recentOrders',
            'pendingSuppliers',
            'categories',
            'monthlyLabels',
            'monthlyRevenue',
            'monthlyOrders'
        ));
    }

    /**
     * Admin: Verify Supplier.
     */
    public function verifySupplier(Supplier $supplier)
    {
        $supplier->is_verified = true;
        $supplier->save();

        return back()->with('success', "Supplier {$supplier->company_name} has been verified and awarded the verified partner badge.");
    }

    /**
     * Admin: Manage Products.
     */
    public function adminProducts()
    {
        $products = Product::with('category')->latest()->paginate(15);
        $categories = Category::all();

        return view('admin.products', compact('products', 'categories'));
    }

    /**
     * Admin: Manage Users.
     */
    public function adminUsers()
    {
        $users = User::with(['university', 'department'])->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Admin: Manage Coupons.
     */
    public function adminCoupons()
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.coupons', compact('coupons'));
    }

    /**
     * Admin: Store new coupon.
     */
    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code|max:30',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:1',
            'min_order_amount' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric',
            'usage_limit' => 'required|integer|min:1',
        ]);

        Coupon::create($validated);

        return back()->with('success', 'Coupon code generated and active!');
    }
}

