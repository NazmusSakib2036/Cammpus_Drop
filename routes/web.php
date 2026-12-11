<?php

use App\Http\Controllers\AiStudioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\CommercialController;
use App\Http\Controllers\CommunityDesignController;
use App\Http\Controllers\CustomizerController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// 1. Public & Marketing Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

// 2. Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Products Catalog & Sizing/Pricing API
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/api/products/recommend-size', [ProductController::class, 'recommendSize'])->name('api.products.recommend-size');
Route::post('/api/products/estimate-price', [ProductController::class, 'estimatePrice'])->name('api.products.estimate-price');

// 4. 2D Fabric.js Design Editor & 3D Customizer Studio (Requires Authentication)
Route::middleware('auth')->group(function () {
    Route::get('/editor', [EditorController::class, 'index'])->name('editor.index');
    Route::post('/editor/save', [EditorController::class, 'save'])->name('editor.save');
    Route::post('/editor/export-ai', [EditorController::class, 'exportAi'])->name('editor.export-ai');
    Route::get('/editor/load/{id}', [EditorController::class, 'load'])->name('editor.load');
    Route::get('/editor/my-designs', [EditorController::class, 'myDesigns'])->name('editor.my-designs');
    Route::delete('/editor/delete/{id}', [EditorController::class, 'destroy'])->name('editor.destroy');
    Route::post('/api/editor/calculate-cost', [EditorController::class, 'calculateCost'])->name('api.editor.calculate-cost');

    Route::get('/customizer', [CustomizerController::class, 'index'])->name('customizer.studio');
    Route::post('/customizer/save', [CustomizerController::class, 'save'])->name('customizer.save');
});

// 5. AI Design Studio
Route::get('/ai-studio', [AiStudioController::class, 'index'])->name('ai-studio.index');
Route::post('/api/ai-studio/generate', [AiStudioController::class, 'generate'])->name('api.ai-studio.generate');
Route::post('/api/ai-studio/advice', [AiStudioController::class, 'getAdvice'])->name('api.ai-studio.advice');
Route::post('/api/ai-studio/club-package', [AiStudioController::class, 'generateClubPackage'])->name('api.ai-studio.club-package');
Route::post('/api/ai-studio/publish', [AiStudioController::class, 'publishAsDesign'])->name('api.ai-studio.publish');

// 6. Community Designs
Route::get('/designs', [CommunityDesignController::class, 'index'])->name('designs.index');
Route::get('/designs/{slug}', [CommunityDesignController::class, 'show'])->name('designs.show');
Route::post('/designs/{design}/vote', [ClubController::class, 'vote'])->name('designs.vote');
Route::post('/designs/{design}/comment', [ClubController::class, 'addComment'])->name('designs.comment');

// 7. Group & Bulk Order Campaigns
use App\Http\Controllers\GroupCampaignController;
Route::get('/campaigns', [GroupCampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/create', [GroupCampaignController::class, 'create'])->name('campaigns.create')->middleware('auth');
Route::post('/campaigns', [GroupCampaignController::class, 'store'])->name('campaigns.store')->middleware('auth');
Route::get('/campaigns/{slug}', [GroupCampaignController::class, 'show'])->name('campaigns.show');
Route::post('/campaigns/{slug}/join', [GroupCampaignController::class, 'join'])->name('campaigns.join');
Route::post('/campaigns/{slug}/vote', [GroupCampaignController::class, 'vote'])->name('campaigns.vote');

// 8. Clubs Directory & Workspace
Route::get('/clubs', [ClubController::class, 'index'])->name('clubs.index');
Route::get('/clubs/{slug}', [ClubController::class, 'show'])->name('clubs.show');
Route::get('/clubs/{slug}/workspace', [ClubController::class, 'workspace'])->name('clubs.workspace')->middleware('auth');
Route::get('/event-merchandise-planner', [ClubController::class, 'eventPlanner'])->name('clubs.event-planner');

// 9. Suppliers Directory, Partner Applications & Bulk Quotes
Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers/apply', [CommercialController::class, 'partnerApplyForm'])->name('suppliers.apply');
Route::post('/suppliers/apply', [CommercialController::class, 'submitPartnerApplication'])->name('suppliers.apply.store')->middleware('auth');
Route::get('/suppliers/{slug}', [SupplierController::class, 'show'])->name('suppliers.show');

// 9b. Monetization: AI Credits Storefront, Bulk Quotes & Customer Support
Route::get('/pricing', [CommercialController::class, 'pricingPlans'])->name('pricing');
Route::redirect('/ai-credits', '/pricing')->name('credits.index');
Route::get('/bulk-quote', [CommercialController::class, 'bulkQuoteForm'])->name('bulk-quote');
Route::post('/bulk-quote', [CommercialController::class, 'submitBulkQuote'])->name('bulk-quote.store');

Route::middleware('auth')->group(function () {
    Route::post('/ai-credits/purchase', [CommercialController::class, 'purchaseCredits'])->name('credits.purchase');
    Route::get('/ai-credits/gateway/{payment}', [CommercialController::class, 'creditGateway'])->name('credits.gateway');
    Route::post('/ai-credits/gateway/{payment}/callback', [CommercialController::class, 'creditGatewayCallback'])->name('credits.gateway.callback');

    Route::get('/support', [CommercialController::class, 'supportCenter'])->name('support.index');
    Route::post('/support/tickets', [CommercialController::class, 'storeTicket'])->name('support.tickets.store');
    Route::post('/support/tickets/{ticket}/reply', [CommercialController::class, 'replyTicket'])->name('support.tickets.reply');
    Route::post('/support/refunds', [CommercialController::class, 'requestRefund'])->name('support.refunds.store');
});

// 10. Orders, Checkout, Payment Gateway & Tracking
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout/validate-coupon', [OrderController::class, 'validateCoupon'])->name('orders.validate-coupon');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show')->middleware('auth');
Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice')->middleware('auth');
Route::get('/checkout/gateway/{order}', [OrderController::class, 'gateway'])->name('checkout.gateway');
Route::post('/checkout/gateway/{order}/callback', [OrderController::class, 'gatewayCallback'])->name('checkout.gateway.callback');
Route::get('/verify-order/{number}', [OrderController::class, 'verifyQr'])->name('orders.verify');

// Friendly Route Aliases & Redirects
Route::redirect('/community', '/designs');
Route::redirect('/tools/size-recommender', '/products');


// 11. Dashboards & Role Portals
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customer
    Route::get('/customer/dashboard', [DashboardController::class, 'customerDashboard'])->name('customer.dashboard');
    Route::get('/customer/customizations', [DashboardController::class, 'customerCustomizations'])->name('dashboard.customizations');
    Route::get('/customer/orders', [DashboardController::class, 'customerOrders'])->name('dashboard.orders');
    Route::get('/dashboard/customizations', fn() => redirect()->route('dashboard.customizations'));
    Route::get('/dashboard/orders', fn() => redirect()->route('dashboard.orders'));

    // Club Representative
    Route::get('/club/dashboard', [DashboardController::class, 'clubDashboard'])->name('club.dashboard');

    // Supplier Portal
    Route::middleware('role:supplier,admin,super_admin')->prefix('supplier-portal')->name('supplier.')->group(function () {
        Route::get('/', [SupplierController::class, 'dashboard'])->name('portal');
        Route::post('/quotations', [SupplierController::class, 'submitQuotation'])->name('submit-quotation');
        Route::post('/orders/{order}/status', [SupplierController::class, 'updateProductionStatus'])->name('update-order-status');
    });

    // Admin Portal
    Route::middleware('role:admin,super_admin')->prefix('admin-panel')->name('admin.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::post('/suppliers/{supplier}/verify', [DashboardController::class, 'verifySupplier'])->name('verify-supplier');

        // Orders & Production Dispatch Management
        Route::get('/orders', [DashboardController::class, 'adminOrders'])->name('orders');
        Route::get('/orders/{order}', [DashboardController::class, 'adminOrderDetail'])->name('orders.show');
        Route::get('/orders/{order}/items/{item}/ai-download', [DashboardController::class, 'downloadOrderItemAi'])->name('orders.items.ai-download');
        Route::get('/orders/{order}/items/{item}/ai-preview', [DashboardController::class, 'previewOrderItemAi'])->name('orders.items.ai-preview');
        Route::post('/orders/{order}/status', [DashboardController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::post('/orders/{order}/assign-supplier', [DashboardController::class, 'assignOrderSupplier'])->name('orders.assign-supplier');
        Route::delete('/orders/{order}', [DashboardController::class, 'destroyOrder'])->name('orders.destroy');
        Route::delete('/orders/{order}/items/{item}', [DashboardController::class, 'destroyOrderItem'])->name('orders.items.destroy');
        
        // Products & Demo Posts
        Route::get('/products', [DashboardController::class, 'adminProducts'])->name('products');
        Route::get('/products/create', [DashboardController::class, 'createProduct'])->name('products.create');
        Route::post('/products', [DashboardController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{product}/edit', [DashboardController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{product}', [DashboardController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [DashboardController::class, 'destroyProduct'])->name('products.destroy');

        // Categories Management
        Route::get('/categories', [DashboardController::class, 'adminCategories'])->name('categories');
        Route::post('/categories', [DashboardController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [DashboardController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [DashboardController::class, 'destroyCategory'])->name('categories.destroy');

        // Fabrics & Materials Management (Jersey, Bag, Cap, Hoodie, Tee)
        Route::get('/fabrics', [DashboardController::class, 'adminFabrics'])->name('fabrics');
        Route::post('/fabrics', [DashboardController::class, 'storeFabric'])->name('fabrics.store');
        Route::put('/fabrics/{fabric}', [DashboardController::class, 'updateFabric'])->name('fabrics.update');
        Route::delete('/fabrics/{fabric}', [DashboardController::class, 'destroyFabric'])->name('fabrics.destroy');

        // Pricing & Shipping Settings Control Center
        Route::get('/settings', [DashboardController::class, 'adminSettings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

        // API Settings & Gemini AI Setup
        Route::get('/api-settings', [DashboardController::class, 'adminApiSettings'])->name('api-settings');
        Route::post('/api-settings', [DashboardController::class, 'updateApiSettings'])->name('api-settings.update');
        Route::post('/api-settings/test-gemini', [DashboardController::class, 'testGeminiConnection'])->name('api-settings.test-gemini');

        // Coupons & Discounts
        Route::get('/coupons', [DashboardController::class, 'adminCoupons'])->name('coupons');
        Route::post('/coupons', [DashboardController::class, 'storeCoupon'])->name('store-coupon');
        Route::delete('/coupons/{coupon}', [DashboardController::class, 'destroyCoupon'])->name('coupons.destroy');
        Route::post('/coupons/{coupon}/toggle', [DashboardController::class, 'toggleCoupon'])->name('coupons.toggle');

        // Finance, Profit Ledger & Accounting Exports
        Route::get('/finance', [DashboardController::class, 'adminFinance'])->name('finance');
        Route::get('/export/orders', [DashboardController::class, 'exportOrdersCsv'])->name('export.orders');
        Route::get('/export/finance', [DashboardController::class, 'exportFinanceCsv'])->name('export.finance');

        // Partner Factories & Payout Settlements
        Route::get('/suppliers', [DashboardController::class, 'adminSuppliers'])->name('suppliers');
        Route::post('/suppliers/{supplier}/toggle-verify', [DashboardController::class, 'toggleSupplierVerify'])->name('suppliers.toggle-verify');
        Route::post('/suppliers/{supplier}/payout', [DashboardController::class, 'recordSupplierPayout'])->name('suppliers.payout');

        // B2B Bulk & Club Quote Leads
        Route::get('/quotes', [DashboardController::class, 'adminQuotes'])->name('quotes');
        Route::post('/quotes/{quote}/respond', [DashboardController::class, 'respondBulkQuote'])->name('quotes.respond');
        Route::put('/quotes/{quote}', [DashboardController::class, 'updateQuote'])->name('quotes.update');
        Route::delete('/quotes/{quote}', [DashboardController::class, 'destroyQuote'])->name('quotes.destroy');

        // Customer Support & Refunds Resolution Desk
        Route::get('/support', [DashboardController::class, 'adminSupport'])->name('support');
        Route::post('/support/tickets/{ticket}/reply', [DashboardController::class, 'replyAdminTicket'])->name('support.tickets.reply');
        Route::post('/support/refunds/{refund}/process', [DashboardController::class, 'processRefund'])->name('support.refunds.process');

        // Users, Add/Edit/Delete & Credits Grant
        Route::get('/users', [DashboardController::class, 'adminUsers'])->name('users');
        Route::post('/users', [DashboardController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [DashboardController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [DashboardController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/users/{user}/credits', [DashboardController::class, 'grantUserCredits'])->name('users.credits');
    });
});

// Fallback 404 Handler for unmatched web & API paths
Route::fallback(function (\Illuminate\Http\Request $request) {
    if ($request->is('api/*') || $request->expectsJson()) {
        return response()->json([
            'success' => false,
            'status' => 404,
            'message' => 'Requested resource was not found.',
        ], 404);
    }
    return response()->view('errors.404', [], 404);
});
