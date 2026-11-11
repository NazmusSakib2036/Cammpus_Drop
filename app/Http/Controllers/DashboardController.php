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
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * Admin: Pricing & Shipping Settings Control Center.
     */
    public function adminSettings()
    {
        $shippingSettings = Setting::where('group', 'shipping')->get();
        $pricingSettings = Setting::where('group', 'pricing')->get();

        return view('admin.settings', compact('shippingSettings', 'pricingSettings'));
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

        return back()->with('success', 'Marketplace shipping rates, print fees, and bulk pricing tiers updated live!');
    }
}

