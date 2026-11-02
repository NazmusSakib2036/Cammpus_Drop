<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Supplier;
use App\Models\User;
use Tests\TestCase;

class SupplierWorkflowTest extends TestCase
{
    public function test_can_view_supplier_directory(): void
    {
        $supplier = Supplier::first();
        $this->assertNotNull($supplier);

        $response = $this->get('/suppliers');
        $response->assertStatus(200);
        $response->assertSee($supplier->company_name);

        $profileResponse = $this->get("/suppliers/{$supplier->slug}");
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee($supplier->company_name);
    }

    public function test_supplier_can_access_portal_and_update_production_status(): void
    {
        $supplierUser = User::where('role', 'supplier')->first();
        $this->assertNotNull($supplierUser);

        $order = Order::where('supplier_id', $supplierUser->supplier->id)->first();
        $this->assertNotNull($order);

        // Access supplier portal
        $portalResponse = $this->actingAs($supplierUser)->get('/supplier-portal');
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Apparel Production & Dispatch Hub');

        // Update production milestone
        $updateResponse = $this->actingAs($supplierUser)->post("/supplier-portal/orders/{$order->id}/status", [
            'status' => 'quality_check',
            'comment' => 'Quality check inspection passed 100%'
        ]);

        $updateResponse->assertRedirect();
        
        $order->refresh();
        $this->assertEquals('quality_check', $order->status);
    }
}
