<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use App\Models\Customization;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\AiPrintFileGenerator;
use App\Services\ColorConverter;
use App\Services\PaymentService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Show Checkout Page.
     */
    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in to complete your order.');
        }

        $user = Auth::user();

        // Check if pre-customized or standard product order
        $product = null;
        $customization = null;
        $design = null;

        if ($request->filled('customization_id')) {
            $customization = Customization::with('product')->findOrFail($request->customization_id);
            $product = $customization->product;
        } elseif ($request->filled('customization')) {
            $customization = Customization::with('product')->findOrFail($request->customization);
            $product = $customization->product;
        } elseif ($request->filled('product_id')) {
            $product = Product::with(['variants', 'materials'])->findOrFail($request->product_id);
        } elseif ($request->filled('design_id')) {
            $design = Design::with('product')->findOrFail($request->design_id);
            $product = $design->product;
        } else {
            $product = Product::first();
        }

        if ($customization) {
            $selectedSize = $request->query('size', $customization->config_json['garment_size'] ?? 'L');
            $selectedColor = $request->query('color', $customization->config_json['product_color'] ?? 'Obsidian Black');
        } else {
            $selectedSize = $request->query('size', 'L');
            $selectedColor = $request->query('color', 'Obsidian Black');
        }
        $quantity = max(1, (int) $request->query('quantity', 1));

        $selectedFabric = $request->query('fabric');
        if (!$selectedFabric && $customization && !empty($customization->config_json['fabric_name'])) {
            $selectedFabric = $customization->config_json['fabric_name'];
        }

        $unitPrice = (float) $product->base_price;
        if ($customization && !empty($customization->config_json['fabric_id'])) {
            $mat = \App\Models\ProductMaterial::find($customization->config_json['fabric_id']);
            if ($mat && $mat->additional_cost > 0) {
                $unitPrice += (float) $mat->additional_cost;
            }
        }

        $shippingInside = (float) Setting::get('shipping_inside_dhaka', 75.00);
        $shippingCampus = (float) Setting::get('shipping_campus_dhaka', Setting::get('shipping_campus_pickup', 50.00));
        $shippingOutside = (float) Setting::get('shipping_outside_dhaka', 150.00);
        $freeShippingEnabled = (bool) Setting::get('free_shipping_enabled', false);
        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 3000.00);

        return view('orders.checkout', compact(
            'user',
            'product',
            'customization',
            'design',
            'selectedSize',
            'selectedColor',
            'selectedFabric',
            'unitPrice',
            'shippingInside',
            'shippingCampus',
            'shippingOutside',
            'freeShippingEnabled',
            'freeShippingThreshold',
            'quantity'
        ));
    }

    /**
     * Store and create new order.
     */
    public function store(Request $request, PaymentService $paymentService, QrCodeService $qrService)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'design_id' => 'nullable|exists:designs,id',
            'customization_id' => 'nullable|exists:customizations,id',
            'size' => 'required|string',
            'color' => 'required|string',
            'quantity' => 'required|integer|min:1|max:500',
            'payment_method' => 'required|in:bkash,nagad,sslcommerz,cod',
            'delivery_zone' => 'nullable|string|in:campus,inside_dhaka,outside_dhaka',
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'university' => 'nullable|string|max:255',
            'hall_or_hostel' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'notes' => 'nullable|string',
            'coupon_code' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $unitPrice = $product->base_price;

        if (!empty($validated['customization_id'])) {
            $cust = Customization::find($validated['customization_id']);
            if ($cust && !empty($cust->config_json['fabric_id'])) {
                $mat = \App\Models\ProductMaterial::find($cust->config_json['fabric_id']);
                if ($mat && $mat->additional_cost > 0) {
                    $unitPrice += (float) $mat->additional_cost;
                }
            }
        }

        $subtotal = $unitPrice * $validated['quantity'];

        // Discount calculation if coupon provided
        $discount = 0.00;
        if (!empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->first();
            if ($coupon && $coupon->isValid()) {
                if ($subtotal >= (float) ($coupon->min_order_amount ?? 0)) {
                    if ($coupon->type === 'percentage') {
                        $discount = min($coupon->max_discount ?? $subtotal, ($subtotal * ($coupon->value / 100)));
                    } else {
                        $discount = min($subtotal, $coupon->value);
                    }
                    $coupon->increment('times_used');
                }
            }
        }

        // Fetch dynamic delivery rules configured by Admin
        $shippingInside = (float) Setting::get('shipping_inside_dhaka', 75.00);
        $shippingCampus = (float) Setting::get('shipping_campus_dhaka', Setting::get('shipping_campus_pickup', 50.00));
        $shippingOutside = (float) Setting::get('shipping_outside_dhaka', 150.00);
        $freeShippingEnabled = (bool) Setting::get('free_shipping_enabled', false);
        $freeThreshold = (float) Setting::get('free_shipping_threshold', 3000.00);

        // Determine Delivery Area Zone
        $zone = $request->input('delivery_zone');
        if (!$zone) {
            if (str_contains(strtolower($validated['hall_or_hostel'] . ' ' . ($validated['notes'] ?? '') . ' ' . $validated['city']), 'campus') ||
                str_contains(strtolower($validated['hall_or_hostel'] . ' ' . ($validated['notes'] ?? '') . ' ' . $validated['city']), 'nub')) {
                $zone = 'campus';
            } elseif (str_contains(strtolower($validated['city']), 'dhaka')) {
                $zone = 'inside_dhaka';
            } else {
                $zone = 'outside_dhaka';
            }
        }

        // Apply Free Delivery promo toggle or cart threshold
        if ($freeShippingEnabled || $subtotal >= $freeThreshold) {
            $shippingFee = 0.00;
        } else {
            $shippingFee = match ($zone) {
                'campus' => $shippingCampus,
                'outside_dhaka' => $shippingOutside,
                default => $shippingInside,
            };
        }

        $total = max(0, ($subtotal - $discount + $shippingFee));

        // Commercial Financial Split Accounting (Platform Commission, Creator Royalty & Factory Payout)
        $commissionRate = (float) Setting::get('platform_commission_percent', 15.0);
        $royaltyRate = (float) Setting::get('creator_royalty_percent', 8.0);
        $netMerchBase = max(0, $subtotal - $discount);
        $platformCommission = round($netMerchBase * ($commissionRate / 100), 2);
        $creatorRoyalty = 0.00;
        $royaltyRecipientId = null;

        if (!empty($validated['design_id'])) {
            $orderedDesign = Design::find($validated['design_id']);
            if ($orderedDesign) {
                $orderedDesign->increment('sales_count');
                $creatorRoyalty = round($netMerchBase * ($royaltyRate / 100), 2);
                $royaltyRecipientId = $orderedDesign->user_id;
            }
        }
        $supplierPayout = round(max(0, $netMerchBase - $platformCommission - $creatorRoyalty), 2);

        $orderNumber = 'CD-' . date('ymd') . '-' . strtoupper(Str::random(5));
        $verificationCode = strtoupper(Str::random(12));
        $qrUrl = $qrService->generateForOrder($orderNumber, $verificationCode);

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'order_type' => $validated['quantity'] >= 15 ? 'bulk' : 'direct',
            'status' => 'pending_confirmation',
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_fee' => $shippingFee,
            'tax' => 0.00,
            'total' => $total,
            'platform_commission' => $platformCommission,
            'creator_royalty' => $creatorRoyalty,
            'supplier_payout' => $supplierPayout,
            'royalty_recipient_id' => $royaltyRecipientId,
            'payment_status' => 'unpaid',
            'payment_method' => $validated['payment_method'],
            'shipping_address' => [
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'university' => $validated['university'] ?? 'N/A',
                'hall_or_hostel' => $validated['hall_or_hostel'],
                'city' => $validated['city'],
                'delivery_zone' => match ($zone) {
                    'campus' => 'Campus Delivery (Inside Dhaka)',
                    'outside_dhaka' => 'Outside Dhaka (National Courier)',
                    default => 'Inside Dhaka (Home Delivery)',
                },
            ],
            'notes' => $validated['notes'] ?? null,
            'qr_code_url' => $qrUrl,
        ]);

        // Order item & Adobe Illustrator (.ai) CMYK print file persistence
        $customizationData = [
            'product_color' => ColorConverter::resolveHex($validated['color']),
            'cmyk_primary' => ColorConverter::formatCmyk($validated['color']),
        ];
        if (!empty($validated['customization_id'])) {
            $cust = Customization::find($validated['customization_id']);
            if ($cust) {
                $customizationData = array_merge($customizationData, $cust->config_json ?? []);
                $customizationData['customization_id'] = $cust->id;
                $customizationData['title'] = $cust->title;
                $customizationData['preview_front'] = $cust->preview_front;
                $customizationData['preview_back'] = $cust->preview_back;
                $customizationData['preview_front_url'] = $cust->preview_front_url;
                if (empty($customizationData['ai_print_file']) || !is_file(public_path(ltrim($customizationData['ai_print_file'], '/')))) {
                    $customizationData['ai_print_file'] = AiPrintFileGenerator::saveAiFileForSpec(
                        AiPrintFileGenerator::specFromCustomization($cust),
                        'order_' . $order->order_number
                    );
                }
            }
        }
        if (empty($customizationData['ai_print_file'])) {
            $customizationData['ai_print_file'] = AiPrintFileGenerator::saveAiFileForSpec([
                'title' => $product->name,
                'garment_type' => $product->default_model_type ?: 'jersey',
                'garment_size' => $validated['size'],
                'fabric_name' => $product->materials()->first()?->name ?? 'Standard Campus Grade',
                'color_mode' => 'solid',
                'product_color' => $customizationData['product_color'],
                'product_color_secondary' => $customizationData['product_color'],
                'jersey_pattern' => 'solid',
                'jersey_accent_color' => '#06B6D4',
                'preview_front' => $product->featured_image_url,
            ], 'order_' . $order->order_number);
        }

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $validated['product_variant_id'] ?? null,
            'design_id' => $validated['design_id'] ?? null,
            'size' => $validated['size'],
            'color' => $validated['color'],
            'quantity' => $validated['quantity'],
            'unit_price' => $unitPrice,
            'total_price' => $subtotal,
            'customization_data' => $customizationData,
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => 'pending_confirmation',
            'comment' => 'Order created by customer.',
            'changed_by' => Auth::id(),
        ]);

        // Direct to payment simulation or order page
        $paymentResult = $paymentService->initiatePayment($order, $validated['payment_method']);

        if (isset($paymentResult['checkout_url'])) {
            return redirect($paymentResult['checkout_url']);
        }

        if (isset($paymentResult['redirect_url'])) {
            return redirect($paymentResult['redirect_url'])->with('success', 'Order placed successfully! Cash on Delivery confirmed.');
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');
    }

    /**
     * AJAX Validate coupon code for checkout.
     */
    public function validateCoupon(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $subtotal = (float) $request->input('subtotal', 0);

        if (empty($code)) {
            return response()->json([
                'valid' => false,
                'message' => 'Please enter a coupon code.',
                'discount' => 0,
            ]);
        }

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => "Coupon '{$code}' is not valid.",
                'discount' => 0,
            ], 404);
        }

        if (!$coupon->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => "Coupon '{$code}' is expired, inactive, or has reached its usage limit.",
                'discount' => 0,
            ], 422);
        }

        if ($subtotal > 0 && $coupon->min_order_amount > 0 && $subtotal < (float) $coupon->min_order_amount) {
            return response()->json([
                'valid' => false,
                'message' => "This coupon requires a minimum order amount of ৳" . number_format($coupon->min_order_amount),
                'discount' => 0,
            ], 422);
        }

        $discount = 0.0;
        if ($coupon->type === 'percentage') {
            $discount = ($subtotal * ((float) $coupon->value / 100));
            if ($coupon->max_discount && $discount > (float) $coupon->max_discount) {
                $discount = (float) $coupon->max_discount;
            }
        } else {
            $discount = min($subtotal, (float) $coupon->value);
        }

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => (float) $coupon->value,
            'discount' => round($discount, 2),
            'message' => $coupon->type === 'percentage'
                ? "Coupon '{$coupon->code}' applied: " . round((float) $coupon->value) . "% discount (-৳" . number_format($discount, 2) . ")"
                : "Coupon '{$coupon->code}' applied: -৳" . number_format($discount, 2),
        ]);
    }

    /**
     * Show Order Details and Tracking Timeline.
     */
    public function show(Order $order)
    {
        // Authorization check: User who owns the order, supplier, or admin
        $user = Auth::user();
        if ($user->id !== $order->user_id && !$user->isAdmin() && ($user->supplier?->id !== $order->supplier_id)) {
            abort(403, 'Unauthorized to view this order.');
        }

        $order->load(['items.product', 'items.design', 'supplier', 'shipment', 'statusHistories.user']);

        return view('orders.show', compact('order'));
    }

    /**
     * Printable Order Invoice.
     */
    public function invoice(Order $order)
    {
        $user = Auth::user();
        if ($user->id !== $order->user_id && !$user->isAdmin() && ($user->supplier?->id !== $order->supplier_id)) {
            abort(403);
        }

        $order->load(['items.product', 'supplier', 'user']);
        return view('orders.invoice', compact('order'));
    }

    /**
     * Simulated Payment Gateway Screen (bKash / Nagad / SSLCommerz).
     */
    public function gateway(Request $request, Order $order)
    {
        $provider = $request->query('provider', 'bkash');
        $trx = $request->query('trx', 'TRX-' . rand(100000, 999999));

        return view('orders.gateway', compact('order', 'provider', 'trx'));
    }

    /**
     * Server-side callback for gateway completion.
     */
    public function gatewayCallback(Request $request, Order $order, PaymentService $paymentService)
    {
        $provider = $request->input('provider', 'bkash');
        $trxId = $request->input('trx_id', 'TRX-CONFIRMED-' . rand(100000, 999999));

        $paymentService->verifyPayment($order, $provider, $trxId, $request->all());

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Payment verified successfully! Your order is now in production queue.');
    }

    /**
     * Public QR verification endpoint.
     */
    public function verifyQr(Request $request, string $number)
    {
        $order = Order::where('order_number', $number)->with(['items.product', 'supplier'])->firstOrFail();
        return view('orders.verify', compact('order'));
    }
}

