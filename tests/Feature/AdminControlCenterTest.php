<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControlCenterTest extends TestCase
{
    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin_test@campusdrop.internal'],
            [
                'name' => 'Admin Tester',
                'password' => bcrypt('Password123!'),
                'role' => 'admin',
                'university' => 'Northern University Bangladesh',
            ]
        );

        $this->customer = User::firstOrCreate(
            ['email' => 'customer_test@campusdrop.internal'],
            [
                'name' => 'Customer Tester',
                'password' => bcrypt('Password123!'),
                'role' => 'customer',
                'university' => 'Northern University Bangladesh',
            ]
        );
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $response = $this->actingAs($this->customer)->get(route('admin.settings'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_and_update_settings(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.settings'));
        $response->assertStatus(200);
        $response->assertSee('Settings');

        $updateResponse = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'settings' => [
                'shipping_inside_dhaka' => 75.00,
                'shipping_outside_dhaka' => 150.00,
                'free_shipping_threshold' => 3000.00,
                'discount_tier_10_29' => 12.0,
            ],
        ]);

        $updateResponse->assertRedirect();
        $this->assertEquals(75.00, (float) Setting::get('shipping_inside_dhaka'));
        $this->assertEquals(150.00, (float) Setting::get('shipping_outside_dhaka'));
    }

    public function test_admin_can_manage_fabrics(): void
    {
        $category = Category::firstOrCreate(['slug' => 'test-athletics'], [
            'name' => 'Athletics Test',
            'is_active' => true,
        ]);

        $product = Product::firstOrCreate(['slug' => 'demo-jersey-test'], [
            'category_id' => $category->id,
            'name' => 'Demo Jersey Test',
            'base_price' => 850.00,
            'default_model_type' => 'jersey',
            'min_bulk_quantity' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.fabrics'));
        $response->assertStatus(200);
        $response->assertSee('Fabric');

        $fabricName = 'Ultra Dri-Fit Hexa Mesh ' . uniqid();
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.fabrics.store'), [
            'product_id' => $product->id,
            'name' => $fabricName,
            'gsm' => 200,
            'description' => 'Lightweight athletic fabric with moisture-wicking',
            'eco_certified' => 1,
            'additional_cost' => 50.00,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('product_materials', [
            'name' => $fabricName,
            'additional_cost' => 50.00,
        ]);
    }

    public function test_admin_can_manage_categories(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.categories'));
        $response->assertStatus(200);

        $catName = 'Campus Activewear ' . uniqid();
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => $catName,
            'description' => 'Varsity athletic wear',
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('categories', [
            'name' => $catName,
        ]);
    }

    public function test_admin_can_post_demo_product(): void
    {
        $category = Category::firstOrCreate(['slug' => 'test-streetwear'], [
            'name' => 'Streetwear Test',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.products.create'));
        $response->assertStatus(200);

        $prodName = 'NUB Official Varsity Hoodie ' . uniqid();
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => $prodName,
            'category_id' => $category->id,
            'base_price' => 1250.00,
            'min_bulk_quantity' => 15,
            'default_model_type' => 'hoodie',
            'description' => 'Heavyweight 380 GSM fleece hoodie with embroidered campus crest',
            'is_active' => 1,
            'is_customizable' => 1,
        ]);

        $storeResponse->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('products', [
            'name' => $prodName,
            'base_price' => 1250.00,
        ]);
    }

    public function test_admin_can_manage_coupons(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.coupons'));
        $response->assertStatus(200);

        $code = 'NUB' . rand(1000, 9999);
        $storeResponse = $this->actingAs($this->admin)->post(route('admin.store-coupon'), [
            'code' => $code,
            'type' => 'percentage',
            'value' => 15,
            'min_order_amount' => 500,
            'max_discount' => 300,
            'usage_limit' => 100,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('coupons', [
            'code' => $code,
            'value' => 15,
        ]);
    }

    public function test_admin_layout_renders_sidebar_and_navigation(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $response->assertSee('Command Center', false);
        $response->assertSee('Products & Demos', false);
        $response->assertSee('Fabrics & Materials', false);
        $response->assertSee('Shipping & Base Pricing', false);
        $response->assertSee('Discount Coupons', false);
        $response->assertSee('User Management', false);

        // Test categories, fabrics, settings, products, users pages render 200
        $this->actingAs($this->admin)->get(route('admin.products'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $this->actingAs($this->admin)->get(route('admin.categories'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $this->actingAs($this->admin)->get(route('admin.fabrics'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $this->actingAs($this->admin)->get(route('admin.settings'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $this->actingAs($this->admin)->get(route('admin.coupons'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
        $this->actingAs($this->admin)->get(route('admin.users'))->assertStatus(200)->assertSee('PROFESSIONAL LEFT SIDEBAR', false);
    }
}
