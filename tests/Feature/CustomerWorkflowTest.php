<?php

namespace Tests\Feature;

use App\Models\Customization;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class CustomerWorkflowTest extends TestCase
{
    public function test_customer_can_view_homepage_and_products(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Your Campus');

        $prodResponse = $this->get('/products');
        $prodResponse->assertStatus(200);
        $prodResponse->assertSee('University Merchandise Catalog');
    }

    public function test_smart_size_recommendation_api(): void
    {
        $response = $this->postJson('/api/products/recommend-size', [
            'height' => 175,
            'weight' => 70,
            'fit' => 'regular'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'recommended_size',
            'fit_preference',
            'measurements',
            'confidence'
        ]);
    }

    public function test_price_estimator_api(): void
    {
        $response = $this->postJson('/api/products/estimate-price', [
            'base_price' => 1250,
            'quantity' => 50,
            'print_method' => 'dtf'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'quantity' => 50,
            'discount_percentage' => 28,
        ]);
    }

    public function test_authenticated_user_can_save_customization(): void
    {
        $user = User::where('role', 'customer')->first() ?? User::factory()->create();
        $product = Product::first();

        $response = $this->actingAs($user)->postJson('/customizer/save', [
            'product_id' => $product->id,
            'title' => 'My Test 3D Design',
            'config_json' => [
                'color' => '#0F172A',
                'layers' => ['front' => ['text' => 'BUET ROBOTICS']]
            ],
            'preview_front' => 'data:image/png;base64,sample'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('customizations', [
            'user_id' => $user->id,
            'title' => 'My Test 3D Design'
        ]);
    }

    public function test_order_creation_and_invoice_generation(): void
    {
        $user = User::where('role', 'customer')->first() ?? User::factory()->create();
        $product = Product::first();

        $response = $this->actingAs($user)->post('/orders', [
            'product_id' => $product->id,
            'size' => 'L',
            'color' => 'Obsidian Black',
            'quantity' => 2,
            'payment_method' => 'cod',
            'full_name' => 'Test Student',
            'phone' => '+8801700000000',
            'university' => 'BUET',
            'hall_or_hostel' => 'Titumir Hall',
            'city' => 'Dhaka',
            'coupon_code' => 'CAMPUS10'
        ]);

        $order = Order::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('pending_confirmation', $order->status);

        // Test invoice view
        $invoiceResponse = $this->actingAs($user)->get("/orders/{$order->id}/invoice");
        $invoiceResponse->assertStatus(200);
        $invoiceResponse->assertSee($order->order_number);
    }
}

