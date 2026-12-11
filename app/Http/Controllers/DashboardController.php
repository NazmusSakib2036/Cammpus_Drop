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
use App\Models\OrderItem;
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
use App\Services\AiPrintFileGenerator;
use App\Services\ProductMockupGenerator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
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
     * Admin: Download Adobe Illustrator (.ai) CMYK Vector Print File for an Order Item.
     */
    public function downloadOrderItemAi(Order $order, OrderItem $item)
    {
        if ($item->order_id !== $order->id) {
            abort(404);
        }

        $spec = AiPrintFileGenerator::specFromOrderItem($item);
        $binary = AiPrintFileGenerator::generatePdfAiBinary($spec);
        $safeTitle = Str::slug($item->display_title ?: 'campusdrop_order') ?: 'campusdrop_order';
        $fileName = $order->order_number . '_' . $safeTitle . '_CMYK_PRINT.ai';

        return response($binary, 200, [
            'Content-Type' => 'application/postscript',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Admin: Direct Preview SVG Pattern Sheet (.AI Multi-Section Layout) for an Order Item.
     */
    public function previewOrderItemAi(Order $order, OrderItem $item)
    {
        if ($item->order_id !== $order->id) {
            abort(404);
        }

        $spec = AiPrintFileGenerator::specFromOrderItem($item);
        $svg = AiPrintFileGenerator::buildAllSectionsSvg($spec);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Admin: Delete Entire Order and related items.
     */
    public function destroyOrder(Order $order)
    {
        $orderNumber = $order->order_number;
        $order->items()->delete();
        $order->statusHistories()->delete();
        $order->delete();

        return redirect()->route('admin.orders')->with('success', "Order #{$orderNumber} and all its items have been deleted successfully.");
    }

    /**
     * Admin: Delete Specific Item from Order.
     */
    public function destroyOrderItem(Order $order, OrderItem $item)
    {
        if ($item->order_id !== $order->id) {
            return back()->with('error', 'The requested item does not belong to Order #' . $order->order_number);
        }

        $itemName = $item->display_title ?? ($item->product->name ?? 'Merchandise Item');
        $item->delete();

        // Recalculate order subtotal and total
        $newSubtotal = (float) $order->items()->sum('total_price');
        $discount = (float) ($order->discount ?? 0);
        $shipping = (float) ($order->shipping_fee ?? 0);
        $tax = (float) ($order->tax ?? 0);
        $newTotal = max(0, $newSubtotal - $discount + $shipping + $tax);

        $order->subtotal = $newSubtotal;
        $order->total = $newTotal;
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->status,
            'comment' => "Item '{$itemName}' was removed from order by Administrator. Recalculated total: ৳" . number_format($newTotal, 2),
            'changed_by' => Auth::id(),
        ]);

        return back()->with('success', "Item '{$itemName}' removed from order. New order total: ৳" . number_format($newTotal, 2));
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
            'back_image' => 'nullable|string',
            'back_image_file' => 'nullable|image|max:10240',
            'front_artwork' => 'nullable|string',
            'front_artwork_file' => 'nullable|image|max:10240',
            'back_artwork' => 'nullable|string',
            'back_artwork_file' => 'nullable|image|max:10240',
            'mockup_config' => 'nullable|string',
        ]);

        $uploadDir = public_path('uploads/products');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-" . $counter++;
        }

        // 1. Standalone Front & Back Artwork (process first so mockup generator can embed them)
        $frontArtwork = Product::normalizeImageUrl($validated['front_artwork'] ?? null);
        if ($request->hasFile('front_artwork_file')) {
            $file = $request->file('front_artwork_file');
            $fileName = 'art_front_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $frontArtwork = '/uploads/products/' . $fileName;
        }

        $backArtwork = Product::normalizeImageUrl($validated['back_artwork'] ?? null);
        if ($request->hasFile('back_artwork_file')) {
            $file = $request->file('back_artwork_file');
            $fileName = 'art_back_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $backArtwork = '/uploads/products/' . $fileName;
        }

        // 2. Parse mockup placement & text configuration
        $mockupConfig = [];
        if ($request->filled('mockup_config')) {
            $decoded = json_decode($request->input('mockup_config'), true);
            if (is_array($decoded)) {
                $mockupConfig = $decoded;
            }
        }
        if ($frontArtwork) $mockupConfig['front_artwork'] = $frontArtwork;
        if ($backArtwork) $mockupConfig['back_artwork'] = $backArtwork;

        // 3. Front Mockup / Featured Image
        $featuredImage = Product::normalizeImageUrl($validated['featured_image'] ?? null);
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $fileName = 'front_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $featuredImage = '/uploads/products/' . $fileName;
        } elseif (($validated['featured_image'] ?? null) && str_starts_with($validated['featured_image'], 'data:image')) {
            preg_match('/data:image\/(.*?);base64,(.*)/', $validated['featured_image'], $matches);
            if (!empty($matches[2])) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : ($matches[1] ?? 'png');
                $fileName = 'front_mock_' . time() . '_' . Str::random(8) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, base64_decode($matches[2]));
                $featuredImage = '/uploads/products/' . $fileName;
            }
        }
        if (empty($featuredImage)) {
            $featuredImage = ProductMockupGenerator::saveGeneratedMockup($validated['default_model_type'], 'front', $mockupConfig);
        }

        // 4. Back Mockup Image (Full Frame)
        $backImage = Product::normalizeImageUrl($validated['back_image'] ?? null);
        if ($request->hasFile('back_image_file')) {
            $file = $request->file('back_image_file');
            $fileName = 'back_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $backImage = '/uploads/products/' . $fileName;
        } elseif (($validated['back_image'] ?? null) && str_starts_with($validated['back_image'], 'data:image')) {
            preg_match('/data:image\/(.*?);base64,(.*)/', $validated['back_image'], $matches);
            if (!empty($matches[2])) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : ($matches[1] ?? 'png');
                $fileName = 'back_mock_' . time() . '_' . Str::random(8) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, base64_decode($matches[2]));
                $backImage = '/uploads/products/' . $fileName;
            }
        }
        if (empty($backImage)) {
            $backImage = ProductMockupGenerator::saveGeneratedMockup($validated['default_model_type'], 'back', $mockupConfig);
        }

        $mockupConfig['back_mockup_url'] = $backImage;

        // Build gallery images:
        // [0] Back Mockup (full frame)
        // [1] Front Custom Artwork Graphic
        // [2] Back Custom Artwork Graphic (if distinct)
        $gallery = [];
        if (!empty($backImage)) {
            $gallery[] = $backImage;
        } elseif (!empty($mockupConfig['back_mockup_url'])) {
            $gallery[] = $mockupConfig['back_mockup_url'];
        }
        if (!empty($frontArtwork)) {
            $gallery[] = $frontArtwork;
        }
        if (!empty($backArtwork)) {
            $gallery[] = $backArtwork;
        }

        $specifications = [
            'material' => '100% Combed Compact Cotton / Dri-FIT Polyester',
            'weight' => '220-320 GSM',
            'print_methods' => ['DTF High-Density', 'Silk Screen', 'Embroidery'],
            'mockup_config' => $mockupConfig,
        ];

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
            'gallery_images' => $gallery,
            'specifications' => $specifications,
        ]);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' created and published to campus catalog with live mockups!");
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
            'back_image' => 'nullable|string',
            'back_image_file' => 'nullable|image|max:10240',
            'front_artwork' => 'nullable|string',
            'front_artwork_file' => 'nullable|image|max:10240',
            'back_artwork' => 'nullable|string',
            'back_artwork_file' => 'nullable|image|max:10240',
            'mockup_config' => 'nullable|string',
        ]);

        $uploadDir = public_path('uploads/products');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // 1. Standalone Front & Back Artwork
        $frontArtwork = Product::normalizeImageUrl($validated['front_artwork'] ?? null);
        if ($request->hasFile('front_artwork_file')) {
            $file = $request->file('front_artwork_file');
            $fileName = 'art_front_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $frontArtwork = '/uploads/products/' . $fileName;
        }

        $backArtwork = Product::normalizeImageUrl($validated['back_artwork'] ?? null);
        if ($request->hasFile('back_artwork_file')) {
            $file = $request->file('back_artwork_file');
            $fileName = 'art_back_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $backArtwork = '/uploads/products/' . $fileName;
        }

        // 2. Parse mockup placement & text configuration
        $specs = is_array($product->specifications) ? $product->specifications : [];
        $mockupConfig = $specs['mockup_config'] ?? [];
        if ($request->filled('mockup_config')) {
            $decoded = json_decode($request->input('mockup_config'), true);
            if (is_array($decoded)) {
                $mockupConfig = array_merge($mockupConfig, $decoded);
            }
        }
        if ($frontArtwork) $mockupConfig['front_artwork'] = $frontArtwork;
        if ($backArtwork) $mockupConfig['back_artwork'] = $backArtwork;

        // 3. Front Mockup / Featured Image
        $rawFeatured = $validated['featured_image'] ?? $product->featured_image;
        $featuredImage = Product::normalizeImageUrl($rawFeatured);
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $fileName = 'front_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $featuredImage = '/uploads/products/' . $fileName;
        } elseif ($request->filled('featured_image') && str_starts_with($request->input('featured_image'), 'data:image')) {
            preg_match('/data:image\/(.*?);base64,(.*)/', $request->input('featured_image'), $matches);
            if (!empty($matches[2])) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : ($matches[1] ?? 'png');
                $fileName = 'front_mock_' . time() . '_' . Str::random(8) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, base64_decode($matches[2]));
                $featuredImage = '/uploads/products/' . $fileName;
            }
        }
        if (empty($featuredImage)) {
            $featuredImage = ProductMockupGenerator::saveGeneratedMockup($validated['default_model_type'], 'front', $mockupConfig);
        }

        // 4. Back Mockup Image (Full Frame)
        $rawBack = $validated['back_image'] ?? null;
        $backImage = Product::normalizeImageUrl($rawBack);
        if ($request->hasFile('back_image_file')) {
            $file = $request->file('back_image_file');
            $fileName = 'back_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $backImage = '/uploads/products/' . $fileName;
        } elseif ($rawBack && str_starts_with($rawBack, 'data:image')) {
            preg_match('/data:image\/(.*?);base64,(.*)/', $rawBack, $matches);
            if (!empty($matches[2])) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : ($matches[1] ?? 'png');
                $fileName = 'back_mock_' . time() . '_' . Str::random(8) . '.' . $ext;
                file_put_contents($uploadDir . '/' . $fileName, base64_decode($matches[2]));
                $backImage = '/uploads/products/' . $fileName;
            }
        }
        if (empty($backImage) && (!empty($mockupConfig['back_artwork']) || !empty($mockupConfig['back_text']) || empty($mockupConfig['back_mockup_url']))) {
            $backImage = ProductMockupGenerator::saveGeneratedMockup($validated['default_model_type'], 'back', $mockupConfig);
        }
        if ($backImage) {
            $mockupConfig['back_mockup_url'] = $backImage;
        }

        // Build gallery images:
        $gallery = [];
        if (!empty($backImage)) {
            $gallery[] = $backImage;
        } elseif (!empty($mockupConfig['back_mockup_url'])) {
            $gallery[] = Product::normalizeImageUrl($mockupConfig['back_mockup_url']);
        }
        if (!empty($frontArtwork)) {
            $gallery[] = $frontArtwork;
        } elseif (!empty($mockupConfig['front_artwork'])) {
            $gallery[] = Product::normalizeImageUrl($mockupConfig['front_artwork']);
        }
        if (!empty($backArtwork)) {
            $gallery[] = $backArtwork;
        } elseif (!empty($mockupConfig['back_artwork'])) {
            $gallery[] = Product::normalizeImageUrl($mockupConfig['back_artwork']);
        }

        // If gallery is still empty but product had non-Unsplash gallery images, retain normalized
        if (empty($gallery) && !empty($product->gallery_images)) {
            $gallery = array_values(array_filter(array_map(
                fn ($img) => Product::normalizeImageUrl($img),
                $product->gallery_images
            )));
        }

        $specs['mockup_config'] = $mockupConfig;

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
            'gallery_images' => $gallery,
            'specifications' => $specs,
        ]);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' updated successfully with live mockups!");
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
        $categories = $query->orderBy('display_order')->orderBy('name')->paginate(20)->withQueryString();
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
     * Admin: AI & External Integrations API Settings (Gemini / OpenAI).
     */
    public function adminApiSettings()
    {
        $geminiKey = (string) (Setting::get('gemini_api_key', '') ?: env('GEMINI_API_KEY', ''));
        $openaiKey = (string) (Setting::get('openai_api_key', '') ?: env('OPENAI_API_KEY', ''));

        $config = [
            'ai_provider' => (string) Setting::get('ai_provider', 'auto'),
            'gemini_api_enabled' => (bool) Setting::get('gemini_api_enabled', true),
            'gemini_api_key' => $geminiKey,
            'gemini_text_model' => (string) Setting::get('gemini_text_model', 'gemini-2.5-flash'),
            'gemini_image_model' => (string) Setting::get('gemini_image_model', 'gemini-2.5-flash-image'),
            'openai_api_key' => $openaiKey,
        ];

        $maskedGemini = strlen($geminiKey) > 10
            ? substr($geminiKey, 0, 6) . str_repeat('•', 8) . substr($geminiKey, -4)
            : ($geminiKey !== '' ? 'Configured' : '');

        return view('admin.api-settings', compact('config', 'maskedGemini'));
    }

    /**
     * Admin: Save API Settings & Gemini Key to Database.
     */
    public function updateApiSettings(Request $request)
    {
        $validated = $request->validate([
            'ai_provider' => 'required|string|in:auto,gemini,openai,procedural',
            'gemini_api_enabled' => 'nullable|boolean',
            'gemini_api_key' => 'nullable|string|max:500',
            'gemini_text_model' => 'required|string|max:120',
            'gemini_image_model' => 'required|string|max:120',
            'openai_api_key' => 'nullable|string|max:500',
            'clear_gemini_key' => 'nullable|boolean',
            'clear_openai_key' => 'nullable|boolean',
        ]);

        Setting::set('ai_provider', $validated['ai_provider'], 'api', 'Active AI Provider Mode');
        Setting::set('gemini_api_enabled', $request->boolean('gemini_api_enabled') ? '1' : '0', 'api', 'Enable Google Gemini AI', 'boolean');
        Setting::set('gemini_text_model', trim($validated['gemini_text_model']), 'api', 'Gemini Text / SVG Model');
        Setting::set('gemini_image_model', trim($validated['gemini_image_model']), 'api', 'Gemini Image Model');

        if ($request->boolean('clear_gemini_key')) {
            Setting::set('gemini_api_key', '', 'api', 'Google Gemini API Key');
        } elseif ($request->filled('gemini_api_key')) {
            Setting::set('gemini_api_key', trim($validated['gemini_api_key']), 'api', 'Google Gemini API Key');
        }

        if ($request->boolean('clear_openai_key')) {
            Setting::set('openai_api_key', '', 'api', 'OpenAI API Key');
        } elseif ($request->filled('openai_api_key')) {
            Setting::set('openai_api_key', trim($validated['openai_api_key']), 'api', 'OpenAI API Key');
        }

        return back()->with('success', 'API Settings and Gemini AI configuration updated live!');
    }

    /**
     * Admin: Live-test Gemini API Key connectivity (supports both Google AI Studio & Vertex AI Express AQ. keys).
     */
    public function testGeminiConnection(Request $request)
    {
        $apiKey = trim((string) ($request->input('gemini_api_key') ?: Setting::get('gemini_api_key', '') ?: env('GEMINI_API_KEY', '')));
        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a Google Gemini API key first.',
            ], 422);
        }

        try {
            // 1. Try standard Google AI Studio (generativelanguage.googleapis.com)
            $res = Http::timeout(12)->get('https://generativelanguage.googleapis.com/v1beta/models', [
                'key' => $apiKey,
            ]);

            if ($res->successful()) {
                $models = collect($res->json('models', []))
                    ->pluck('name')
                    ->map(fn ($n) => str_replace('models/', '', (string) $n))
                    ->filter(fn ($n) => str_contains($n, 'gemini') || str_contains($n, 'imagen'))
                    ->values();

                return response()->json([
                    'success' => true,
                    'endpoint' => 'ai_studio',
                    'message' => 'Google AI Studio Connected! Verified ' . $models->count() . ' available Gemini/Imagen models.',
                    'models_count' => $models->count(),
                    'sample_models' => $models->take(6)->all(),
                ]);
            }

            // 2. Try Vertex AI Express Mode (aiplatform.googleapis.com — commonly uses AQ. keys)
            $textModel = (string) Setting::get('gemini_text_model', 'gemini-2.5-flash');
            $vRes = Http::timeout(15)->post(
                "https://aiplatform.googleapis.com/v1/publishers/google/models/{$textModel}:generateContent?key={$apiKey}",
                [
                    'contents' => [[
                        'role' => 'user',
                        'parts' => [['text' => 'Reply with OK']],
                    ]],
                ]
            );

            if ($vRes->successful()) {
                return response()->json([
                    'success' => true,
                    'endpoint' => 'vertex_express',
                    'message' => "Vertex AI Express Mode Connected! Model {$textModel} responded cleanly.",
                    'models_count' => 1,
                ]);
            }

            $errMsg = $vRes->json('error.message') ?? $res->json('error.message') ?? ('HTTP ' . $vRes->status());
            return response()->json([
                'success' => false,
                'message' => 'Gemini API rejected the key: ' . $errMsg,
            ], 400);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error reaching Google Gemini API: ' . $e->getMessage(),
            ], 500);
        }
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
        $query = Supplier::with(['user', 'orders', 'payouts', 'portfolios']);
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
     * Admin: Full Edit Bulk Quote Lead.
     */
    public function updateQuote(Request $request, BulkQuote $quote)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'product_type' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'fabric_preference' => 'nullable|string|max:255',
            'quoted_unit_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,quoted,approved,converted,closed',
            'admin_response' => 'nullable|string|max:2000',
            'notes' => 'nullable|string|max:2000',
        ]);

        $quote->update($validated);

        return back()->with('success', "Quote {$quote->quote_number} updated successfully.");
    }

    /**
     * Admin: Delete Bulk Quote Lead.
     */
    public function destroyQuote(BulkQuote $quote)
    {
        $quoteNumber = $quote->quote_number;
        $quote->delete();

        return back()->with('success', "Quote {$quoteNumber} deleted successfully.");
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

