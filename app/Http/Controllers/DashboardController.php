<?php

namespace App\Http\Controllers;

use App\Models\AiCredit;
use App\Models\AiGeneration;
use App\Models\BulkQuote;
use App\Models\Category;
use App\Models\Club;
use App\Models\Coupon;
use App\Models\Customization;
use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\SupplierPayout;
use App\Models\SupportTicket;
use App\Models\University;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        $creatorEarnings = (float) Order::where('royalty_recipient_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->sum('creator_royalty');
        $publishedDesignsCount = Design::where('user_id', $user->id)->where('is_public', true)->count();
        $openTicketsCount = SupportTicket::where('user_id', $user->id)->whereIn('status', ['open', 'in_progress'])->count();
        $bulkQuotes = BulkQuote::where('user_id', $user->id)->latest()->take(3)->get();

        $metrics = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'ai_credits' => $user->aiCredit?->balance ?? 25,
            'ai_tier' => $user->aiCredit?->tier ?? 'standard',
            'saved_customizations' => Customization::where('user_id', $user->id)->count(),
            'active_campaigns' => $campaigns->count(),
            'creator_earnings' => $creatorEarnings,
            'published_designs' => $publishedDesignsCount,
            'open_tickets' => $openTicketsCount,
        ];

        return view('dashboard.customer', compact('user', 'orders', 'customizations', 'aiGenerations', 'campaigns', 'metrics', 'bulkQuotes'));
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
        $paidOrdersGmv = (float) Order::where('payment_status', 'paid')->sum('total');
        $commissionProfit = (float) Order::where('status', '!=', 'cancelled')->sum('platform_commission');
        $aiTopupRevenue = (float) Payment::where('status', 'success')->whereNull('order_id')->sum('amount');

        $metrics = [
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_revenue' => $paidOrdersGmv + $aiTopupRevenue,
            'net_profit' => $commissionProfit + $aiTopupRevenue,
            'pending_orders' => Order::whereIn('status', ['pending_confirmation', 'awaiting_payment', 'payment_confirmed', 'design_approval'])->count(),
            'active_campaigns' => GroupCampaign::where('status', 'active')->count(),
            'verified_suppliers' => Supplier::where('is_verified', true)->count(),
            'total_designs' => Design::count(),
            'ai_generations' => AiGeneration::count(),
            'pending_quotes' => BulkQuote::where('status', 'pending')->count(),
            'open_tickets' => SupportTicket::whereIn('status', ['open', 'in_progress'])->count(),
        ];

        $recentOrders = Order::with(['user', 'supplier', 'items.product', 'items.design'])
            ->latest()
            ->take(8)
            ->get();

        $pendingSuppliers = Supplier::where('is_verified', false)->with('user')->get();

        $categories = Category::withCount('products')->get();

        // Live 6-Month Rolling Revenue Analytics from Orders & Digital Payments
        $monthlyLabels = [];
        $monthlyRevenue = [];
        $monthlyOrders = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();

            $monthlyLabels[] = $monthStart->format('M Y');

            $orderRev = (float) Order::where('status', '!=', 'cancelled')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total');
            $digitalRev = (float) Payment::where('status', 'success')
                ->whereNull('order_id')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');

            $monthlyRevenue[] = round($orderRev + $digitalRev, 2);
            $monthlyOrders[] = Order::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        }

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
     * Admin: Manage All Orders & Production Tracking.
     */
    public function adminOrders(Request $request)
    {
        $query = Order::with(['items.product', 'items.design', 'user', 'supplier', 'shipment']);

        // Filter by status if provided
        $status = $request->query('status');
        $pendingStatuses = ['pending_confirmation', 'awaiting_payment', 'payment_confirmed', 'design_approval'];
        $productionStatuses = ['supplier_assigned', 'production_started', 'in_production', 'fabric_sourcing', 'quality_check'];
        $shippedStatuses = ['ready_for_dispatch', 'shipped'];

        if ($status && $status !== 'all') {
            if ($status === 'pending') {
                $query->whereIn('status', $pendingStatuses);
            } elseif ($status === 'production') {
                $query->whereIn('status', $productionStatuses);
            } elseif ($status === 'shipped') {
                $query->whereIn('status', $shippedStatuses);
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->query('payment_status'));
        }

        // Filter by search (order number, shipping address JSON, notes, customer name/email/phone)
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('shipping_address', 'like', "%{$s}%")
                  ->orWhere('notes', 'like', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%")
                        ->orWhere('phone', 'like', "%{$s}%");
                  });
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        // Counts for tab badges
        $counts = [
            'all' => Order::count(),
            'pending' => Order::whereIn('status', $pendingStatuses)->count(),
            'production' => Order::whereIn('status', $productionStatuses)->count(),
            'shipped' => Order::whereIn('status', $shippedStatuses)->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        $suppliers = Supplier::where('is_verified', true)->get();

        return view('admin.orders', compact('orders', 'counts', 'status', 'suppliers'));
    }

    /**
     * Admin: Inspect & Manage Specific Order.
     */
    public function adminOrderDetail(Order $order)
    {
        $order->load(['items.product', 'items.design', 'user', 'supplier', 'shipment', 'statusHistories.user']);
        $suppliers = Supplier::where('is_verified', true)->get();

        return view('admin.order-show', compact('order', 'suppliers'));
    }

    /**
     * Admin: Update Order Lifecycle Status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
            'payment_status' => 'nullable|string|in:pending,paid,refunded,failed',
            'comment' => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $order->status = $request->input('status');

        if ($request->filled('payment_status')) {
            $order->payment_status = $request->input('payment_status');
        }

        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'comment' => $request->input('comment') ?? "Status updated from " . ucwords(str_replace('_', ' ', $oldStatus)) . " to " . ucwords(str_replace('_', ' ', $order->status)) . " by Administrator.",
            'changed_by' => Auth::id(),
        ]);

        return back()->with('success', "Order #{$order->order_number} status updated to " . ucwords(str_replace('_', ' ', $order->status)) . ".");
    }

    /**
     * Admin: Assign Supplier / Factory to Order.
     */
    public function assignOrderSupplier(Request $request, Order $order)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'comment' => 'nullable|string|max:500',
        ]);

        $supplier = Supplier::findOrFail($request->input('supplier_id'));
        $order->supplier_id = $supplier->id;
        if ($order->status === 'pending_confirmation' || $order->status === 'payment_confirmed') {
            $order->status = 'supplier_assigned';
        }
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'comment' => $request->input('comment') ?? "Assigned to manufacturer: {$supplier->company_name}.",
            'changed_by' => Auth::id(),
        ]);

        return back()->with('success', "Order #{$order->order_number} assigned to {$supplier->company_name} successfully.");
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
    public function adminProducts(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }
        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products', compact('products', 'categories'));
    }

    /**
     * Admin: Manage Users.
     */
    public function adminUsers(Request $request)
    {
        $query = User::with(['university', 'department', 'aiCredit']);
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('student_id', 'like', "%{$s}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->query('role'));
        }
        $users = $query->latest()->paginate(15)->withQueryString();
        $universities = University::orderBy('name')->get();
        return view('admin.users', compact('users', 'universities'));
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

    /**
     * Admin: Delete Coupon.
     */
    public function destroyCoupon(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', "Coupon {$coupon->code} has been deleted.");
    }

    /**
     * Admin: Toggle Coupon Active Status.
     */
    public function toggleCoupon(Coupon $coupon)
    {
        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        $status = $coupon->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Coupon {$coupon->code} has been {$status}.");
    }

    /**
     * Admin: Show Create Product Form.
     */
    public function createProduct()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products-create', compact('categories'));
    }

    /**
     * Admin: Store New Product (Demo Post / Production Post).
     */
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:1',
            'default_model_type' => 'required|string|in:jersey,tshirt,hoodie,cap,tote,sweatshirt',
            'min_bulk_quantity' => 'required|integer|min:1',
            'is_customizable' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'featured_image' => 'nullable|string',
            'featured_image_file' => 'nullable|image|max:10240',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-" . $counter++;
        }

        $featuredImage = $validated['featured_image'] ?? 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800&q=80';
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $fileName = 'prod_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $fileName);
            $featuredImage = asset('uploads/products/' . $fileName);
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? "Official campus merchandise apparel.",
            'base_price' => $validated['base_price'],
            'default_model_type' => $validated['default_model_type'],
            'min_bulk_quantity' => $validated['min_bulk_quantity'],
            'is_customizable' => $request->has('is_customizable') ? (bool) $request->is_customizable : true,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
            'featured_image' => $featuredImage,
        ]);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' created and published to campus catalog!");
    }

    /**
     * Admin: Show Edit Product Form.
     */
    public function editProduct(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products-edit', compact('product', 'categories'));
    }

    /**
     * Admin: Update Product.
     */
    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:1',
            'default_model_type' => 'required|string|in:jersey,tshirt,hoodie,cap,tote,sweatshirt',
            'min_bulk_quantity' => 'required|integer|min:1',
            'is_customizable' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'featured_image' => 'nullable|string',
            'featured_image_file' => 'nullable|image|max:10240',
        ]);

        $featuredImage = $validated['featured_image'] ?? $product->featured_image;
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $fileName = 'prod_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $fileName);
            $featuredImage = asset('uploads/products/' . $fileName);
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'base_price' => $validated['base_price'],
            'default_model_type' => $validated['default_model_type'],
            'min_bulk_quantity' => $validated['min_bulk_quantity'],
            'is_customizable' => $request->has('is_customizable') ? (bool) $request->is_customizable : false,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : false,
            'featured_image' => $featuredImage,
        ]);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' updated successfully!");
    }

    /**
     * Admin: Delete Product.
     */
    public function destroyProduct(Product $product)
    {
        $productName = $product->name;
        $product->delete();

        return redirect()->route('admin.products')->with('success', "Product '{$productName}' archived from catalog.");
    }

    /**
     * Admin: Manage Categories.
     */
    public function adminCategories(Request $request)
    {
        $query = Category::withCount('products');
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where('name', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%");
        }
        $categories = $query->orderBy('display_order')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    /**
     * Admin: Store Category.
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:categories,slug',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'tag',
            'display_order' => $validated['display_order'] ?? 0,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ]);

        return back()->with('success', "Category '{$validated['name']}' created successfully!");
    }

    /**
     * Admin: Update Category.
     */
    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? $category->icon,
            'display_order' => $validated['display_order'] ?? 0,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : false,
        ]);

        return back()->with('success', "Category '{$category->name}' updated successfully!");
    }

    /**
     * Admin: Delete Category.
     */
    public function destroyCategory(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', "Cannot delete category '{$category->name}' because it contains active products. Reassign or delete products first.");
        }

        $categoryName = $category->name;
        $category->delete();

        return back()->with('success', "Category '{$categoryName}' deleted.");
    }

    /**
     * Admin: Manage Fabrics / Materials for Jersey, Bag, Cap, Hoodie, Tee.
     */
    public function adminFabrics(Request $request)
    {
        $products = Product::where('is_active', true)->with('materials')->orderBy('name')->get();
        $query = ProductMaterial::with('product');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->query('product_id'));
        }
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $fabrics = $query->latest()->paginate(20)->withQueryString();

        return view('admin.fabrics', compact('products', 'fabrics'));
    }

    /**
     * Admin: Store Fabric Material.
     */
    public function storeFabric(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'gsm' => 'nullable|integer|min:50|max:1000',
            'description' => 'nullable|string|max:500',
            'additional_cost' => 'required|numeric|min:0',
            'eco_certified' => 'nullable|boolean',
        ]);

        ProductMaterial::create([
            'product_id' => $validated['product_id'],
            'name' => $validated['name'],
            'gsm' => $validated['gsm'] ?? null,
            'description' => $validated['description'] ?? null,
            'additional_cost' => $validated['additional_cost'],
            'eco_certified' => $request->has('eco_certified'),
        ]);

        $product = Product::find($validated['product_id']);
        return back()->with('success', "Fabric '{$validated['name']}' added for {$product->name}!");
    }

    /**
     * Admin: Update Fabric Material.
     */
    public function updateFabric(Request $request, ProductMaterial $fabric)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'gsm' => 'nullable|integer|min:50|max:1000',
            'description' => 'nullable|string|max:500',
            'additional_cost' => 'required|numeric|min:0',
            'eco_certified' => 'nullable|boolean',
        ]);

        $fabric->update([
            'product_id' => $validated['product_id'],
            'name' => $validated['name'],
            'gsm' => $validated['gsm'] ?? null,
            'description' => $validated['description'] ?? null,
            'additional_cost' => $validated['additional_cost'],
            'eco_certified' => $request->has('eco_certified'),
        ]);

        return back()->with('success', "Fabric '{$fabric->name}' updated successfully!");
    }

    /**
     * Admin: Delete Fabric Material.
     */
    public function destroyFabric(ProductMaterial $fabric)
    {
        $fabricName = $fabric->name;
        $fabric->delete();

        return back()->with('success', "Fabric '{$fabricName}' removed.");
    }

    /**
     * Admin: Pricing, Shipping & Monetization Settings Control Center.
     */
    public function adminSettings()
    {
        $shippingSettings = Setting::where('group', 'shipping')->get();
        $pricingSettings = Setting::where('group', 'pricing')->get();
        $monetizationSettings = Setting::where('group', 'monetization')->get();

        return view('admin.settings', compact('shippingSettings', 'pricingSettings', 'monetizationSettings'));
    }

    /**
     * Admin: Update Pricing & Shipping Settings.
     */
    public function updateSettings(Request $request)
    {
        $data = $request->input('settings', $request->except(['_token']));

        foreach ($data as $key => $val) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->value = (string) $val;
                $setting->save();
            } else {
                Setting::set($key, $val);
            }
        }

        return back()->with('success', 'Marketplace shipping rates, commission fees, and bulk pricing tiers updated live!');
    }

    /**
     * Admin: Profit Ledger, Revenue Split & Transaction History.
     */
    public function adminFinance(Request $request)
    {
        $grossGmv = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $paidGmv = (float) Order::where('payment_status', 'paid')->sum('total');
        $unpaidCodGmv = (float) Order::where('status', '!=', 'cancelled')->where('payment_status', '!=', 'paid')->sum('total');
        $commissionEarned = (float) Order::where('status', '!=', 'cancelled')->sum('platform_commission');
        $creatorRoyalties = (float) Order::where('status', '!=', 'cancelled')->sum('creator_royalty');
        $supplierPayables = (float) Order::where('status', '!=', 'cancelled')->sum('supplier_payout');
        $payoutsSettled = (float) SupplierPayout::where('status', 'completed')->sum('amount');
        $aiTopupRevenue = (float) Payment::where('status', 'success')->whereNull('order_id')->sum('amount');
        $netPlatformProfit = $commissionEarned + $aiTopupRevenue;

        $paymentQuery = Payment::with(['user', 'order']);
        if ($request->filled('provider')) {
            $paymentQuery->where('provider', $request->query('provider'));
        }
        if ($request->filled('status')) {
            $paymentQuery->where('status', $request->query('status'));
        }
        $payments = $paymentQuery->latest()->paginate(15)->withQueryString();

        $payoutHistory = SupplierPayout::with(['supplier', 'processor'])->latest()->take(10)->get();

        return view('admin.finance', compact(
            'grossGmv',
            'paidGmv',
            'unpaidCodGmv',
            'commissionEarned',
            'creatorRoyalties',
            'supplierPayables',
            'payoutsSettled',
            'aiTopupRevenue',
            'netPlatformProfit',
            'payments',
            'payoutHistory'
        ));
    }

    /**
     * Admin: Export Orders CSV for Accounting / Bookkeeping.
     */
    public function exportOrdersCsv()
    {
        $orders = Order::with(['user', 'supplier', 'items.product'])->latest()->get();
        $filename = 'campusdrop_orders_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
            fputcsv($handle, [
                'Order Number', 'Date', 'Customer Name', 'Email', 'Product', 'Qty',
                'Subtotal (BDT)', 'Discount (BDT)', 'Shipping (BDT)', 'Total (BDT)',
                'Platform Commission (BDT)', 'Creator Royalty (BDT)', 'Supplier Payout (BDT)',
                'Payment Method', 'Payment Status', 'Order Status', 'Assigned Factory'
            ]);

            foreach ($orders as $o) {
                $firstItem = $o->items->first();
                fputcsv($handle, [
                    $o->order_number,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->user->name ?? 'N/A',
                    $o->user->email ?? 'N/A',
                    $firstItem?->display_title ?? 'Merchandise',
                    $firstItem?->quantity ?? 1,
                    $o->subtotal,
                    $o->discount,
                    $o->shipping_fee,
                    $o->total,
                    $o->platform_commission,
                    $o->creator_royalty,
                    $o->supplier_payout,
                    strtoupper($o->payment_method ?? 'COD'),
                    strtoupper($o->payment_status),
                    $o->formatted_status,
                    $o->supplier?->company_name ?? 'Unassigned',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Admin: Export Finance Transactions CSV.
     */
    public function exportFinanceCsv()
    {
        $payments = Payment::with(['user', 'order'])->latest()->get();
        $filename = 'campusdrop_finance_ledger_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'Transaction ID', 'Date', 'User', 'Email', 'Type', 'Order Ref',
                'Provider', 'Amount (BDT)', 'Status'
            ]);

            foreach ($payments as $p) {
                $type = $p->order_id ? 'Order Checkout' : (($p->payload['type'] ?? '') === 'ai_credit_topup' ? 'AI Credits Pack' : 'Platform Payment');
                fputcsv($handle, [
                    $p->transaction_id,
                    $p->created_at->format('Y-m-d H:i'),
                    $p->user->name ?? 'N/A',
                    $p->user->email ?? 'N/A',
                    $type,
                    $p->order?->order_number ?? 'Digital Pack',
                    strtoupper($p->provider),
                    $p->amount,
                    strtoupper($p->status),
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Admin: Factory Suppliers & Vendor Payout Hub.
     */
    public function adminSuppliers(Request $request)
    {
        $query = Supplier::with(['user', 'orders', 'payouts']);
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where('company_name', 'like', "%{$s}%")->orWhere('city', 'like', "%{$s}%");
        }
        $suppliers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.suppliers', compact('suppliers'));
    }

    /**
     * Admin: Toggle Partner Factory Verification.
     */
    public function toggleSupplierVerify(Supplier $supplier)
    {
        $supplier->is_verified = !$supplier->is_verified;
        $supplier->save();
        $msg = $supplier->is_verified
            ? "Supplier '{$supplier->company_name}' verified and unlocked for order routing."
            : "Supplier '{$supplier->company_name}' set to pending verification.";

        return back()->with('success', $msg);
    }

    /**
     * Admin: Record Factory Payout Settlement.
     */
    public function recordSupplierPayout(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:bkash,nagad,bank_transfer',
            'account_details' => 'nullable|string|max:160',
            'notes' => 'nullable|string|max:400',
        ]);

        SupplierPayout::create([
            'payout_reference' => 'PO-' . date('ymd') . '-' . strtoupper(Str::random(5)),
            'supplier_id' => $supplier->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'account_details' => $validated['account_details'] ?? null,
            'status' => 'completed',
            'notes' => $validated['notes'] ?? 'Settled via Admin Finance Desk',
            'processed_by' => Auth::id(),
            'paid_at' => now(),
        ]);

        return back()->with('success', "Recorded ৳" . number_format($validated['amount']) . " payout settlement to {$supplier->company_name}.");
    }

    /**
     * Admin: Bulk B2B & Club Quote Leads.
     */
    public function adminQuotes(Request $request)
    {
        $query = BulkQuote::with('user');
        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('quote_number', 'like', "%{$s}%")
                  ->orWhere('university', 'like', "%{$s}%")
                  ->orWhere('organization_name', 'like', "%{$s}%")
                  ->orWhere('contact_name', 'like', "%{$s}%");
            });
        }
        $quotes = $query->latest()->paginate(15)->withQueryString();
        $pendingCount = BulkQuote::where('status', 'pending')->count();

        return view('admin.quotes', compact('quotes', 'pendingCount'));
    }

    /**
     * Admin: Send Custom Quote Rate & Update Lead Status.
     */
    public function respondBulkQuote(Request $request, BulkQuote $quote)
    {
        $validated = $request->validate([
            'quoted_unit_price' => 'required|numeric|min:1',
            'status' => 'required|in:pending,quoted,approved,converted,closed',
            'admin_response' => 'nullable|string|max:1000',
        ]);

        $quote->update([
            'quoted_unit_price' => $validated['quoted_unit_price'],
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
        ]);

        return back()->with('success', "Quote {$quote->quote_number} updated with rate ৳" . number_format($validated['quoted_unit_price']) . "/pc.");
    }

    /**
     * Admin: Unified Customer Support Tickets & Order Refunds Desk.
     */
    public function adminSupport(Request $request)
    {
        $tickets = SupportTicket::with('user')->latest()->paginate(12, ['*'], 'tickets_page');
        $refunds = Refund::with(['user', 'order', 'approver'])->latest()->paginate(12, ['*'], 'refunds_page');
        $openTicketsCount = SupportTicket::whereIn('status', ['open', 'in_progress'])->count();
        $pendingRefundsCount = Refund::where('status', 'pending')->count();

        return view('admin.support', compact('tickets', 'refunds', 'openTicketsCount', 'pendingRefundsCount'));
    }

    /**
     * Admin: Reply to Support Ticket & Update Status.
     */
    public function replyAdminTicket(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
            'message' => 'nullable|string|max:2000',
        ]);

        if (!empty($validated['message'])) {
            $messages = $ticket->messages ?? [];
            $messages[] = [
                'sender' => 'admin',
                'name' => Auth::user()->name . ' (Support)',
                'body' => $validated['message'],
                'at' => now()->toDateTimeString(),
            ];
            $ticket->messages = $messages;
        }

        $ticket->status = $validated['status'];
        $ticket->save();

        return back()->with('success', "Ticket {$ticket->ticket_number} updated.");
    }

    /**
     * Admin: Approve or Reject Customer Refund Request.
     */
    public function processRefund(Request $request, Refund $refund)
    {
        $validated = $request->validate([
            'action' => 'required|in:approved,rejected',
        ]);

        $refund->status = $validated['action'];
        $refund->approved_by = Auth::id();
        $refund->processed_at = now();
        $refund->save();

        if ($validated['action'] === 'approved' && $refund->order) {
            $order = $refund->order;
            $order->payment_status = 'refunded';
            $order->status = 'refunded';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'refunded',
                'comment' => "Refund of ৳" . number_format($refund->amount) . " approved and processed by Administrator.",
                'changed_by' => Auth::id(),
            ]);
        }

        return back()->with('success', "Refund claim #{$refund->id} marked as " . strtoupper($validated['action']) . ".");
    }

    /**
     * Admin: Directly Gift / Adjust AI Credits for Any User.
     */
    public function grantUserCredits(Request $request, User $user)
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:1|max:5000',
            'tier' => 'nullable|in:standard,student,pro,club',
        ]);

        $credit = AiCredit::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 25, 'total_used' => 0, 'tier' => 'standard']
        );
        $credit->balance += (int) $validated['amount'];
        if (!empty($validated['tier'])) {
            $credit->tier = $validated['tier'];
        }
        $credit->save();

        return back()->with('success', "Added +{$validated['amount']} AI Credits to {$user->name}. New balance: {$credit->balance}.");
    }

    /**
     * Admin: Create a New User Account Directly.
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email|max:150',
            'phone' => 'nullable|string|max:25',
            'password' => 'required|string|min:6|max:100',
            'role' => 'required|in:customer,club_rep,supplier,admin,super_admin',
            'university_id' => 'nullable|exists:universities,id',
            'student_id' => 'nullable|string|max:50',
            'status' => 'required|in:active,suspended',
            'ai_credits' => 'nullable|integer|min:0|max:50000',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'university_id' => !empty($validated['university_id']) ? $validated['university_id'] : null,
            'student_id' => $validated['student_id'] ?? null,
            'status' => $validated['status'],
        ]);

        AiCredit::create([
            'user_id' => $user->id,
            'balance' => (int) ($validated['ai_credits'] ?? 25),
            'total_used' => 0,
            'tier' => $validated['role'] === 'club_rep' ? 'club' : 'standard',
        ]);

        return back()->with('success', "User '{$user->name}' ({$user->email}) created successfully!");
    }

    /**
     * Admin: Update User Account Details, Role & Status.
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $user->id . '|max:150',
            'phone' => 'nullable|string|max:25',
            'role' => 'required|in:customer,club_rep,supplier,admin,super_admin',
            'university_id' => 'nullable|exists:universities,id',
            'student_id' => 'nullable|string|max:50',
            'status' => 'required|in:active,suspended',
            'password' => 'nullable|string|min:6|max:100',
        ]);

        if ($user->id === Auth::id() && ($validated['status'] !== 'active' || !in_array($validated['role'], ['admin', 'super_admin']))) {
            return back()->with('error', 'You cannot suspend or downgrade your own active administrator account.');
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'university_id' => !empty($validated['university_id']) ? $validated['university_id'] : null,
            'student_id' => $validated['student_id'] ?? null,
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return back()->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Admin: Delete User Account.
     */
    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own logged-in administrator account.');
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('success', "User '{$userName}' has been deleted.");
    }
}

