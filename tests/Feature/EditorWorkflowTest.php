<?php

namespace Tests\Feature;

use App\Models\Customization;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class EditorWorkflowTest extends TestCase
{
    public function test_can_view_2d_editor_page(): void
    {
        // Unauthenticated guest must be redirected to login
        $this->get('/editor')->assertRedirect(route('login'));

        $user = User::where('role', 'customer')->first();
        $response = $this->actingAs($user)->get('/editor');
        $response->assertStatus(200);
        $response->assertSee('2D Design Studio');
        $response->assertSee('fabric-canvas');
        $response->assertSee('Obsidian Black');
    }

    public function test_can_calculate_print_cost_via_api(): void
    {
        $user = User::where('role', 'customer')->first();
        $product = Product::where('is_active', true)->where('is_customizable', true)->first();
        $this->assertNotNull($product);

        $response = $this->actingAs($user)->postJson('/api/editor/calculate-cost', [
            'product_id' => $product->id,
            'quantity' => 100,
            'print_method' => 'screen',
            'print_locations' => 2,
            'product_color' => '#0F172A',
            'is_within_bounds' => true,
            'estimated_dpi' => 300,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $data = $response->json();
        $this->assertArrayHasKey('calculation', $data);
        $this->assertArrayHasKey('warnings', $data);
        $this->assertArrayHasKey('recommendations', $data);
        $this->assertGreaterThan(0, $data['calculation']['total_estimated']);
        $this->assertEquals(100, $data['calculation']['quantity']);
    }

    public function test_cost_calculation_warns_when_artwork_overflows_boundary(): void
    {
        $user = User::where('role', 'customer')->first();
        $product = Product::first();

        $response = $this->actingAs($user)->postJson('/api/editor/calculate-cost', [
            'product_id' => $product->id,
            'quantity' => 25,
            'print_method' => 'dtf',
            'print_locations' => 1,
            'product_color' => '#F8FAFC',
            'is_within_bounds' => false,
            'estimated_dpi' => 150,
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data['warnings']);
        $warningTitles = array_column($data['warnings'], 'title');
        $this->assertTrue(in_array('Artwork Outside Printable Area', $warningTitles));
    }

    public function test_authenticated_user_can_save_and_load_customization(): void
    {
        $user = User::where('role', 'customer')->first();
        $product = Product::first();

        $saveResponse = $this->actingAs($user)->postJson('/editor/save', [
            'product_id' => $product->id,
            'title' => 'BUET RoboCarnival Official Crew Tee',
            'product_color' => '#7C3AED',
            'garment_size' => 'XL',
            'current_view' => 'front',
            'front_canvas' => json_encode(['objects' => [['type' => 'i-text', 'text' => 'BUET Robotics']]]),
            'back_canvas' => json_encode(['objects' => []]),
            'preview_front' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $saveResponse->assertStatus(200);
        $saveData = $saveResponse->json();
        $this->assertTrue($saveData['success']);
        $this->assertArrayHasKey('customization_id', $saveData);

        $customizationId = $saveData['customization_id'];
        $customization = Customization::find($customizationId);
        $this->assertNotNull($customization);
        $this->assertEquals('BUET RoboCarnival Official Crew Tee', $customization->title);

        // Test loading
        $loadResponse = $this->getJson("/editor/load/{$customizationId}");
        $loadResponse->assertStatus(200);
        $loadData = $loadResponse->json();
        $this->assertTrue($loadData['success']);
        $this->assertEquals('BUET RoboCarnival Official Crew Tee', $loadData['customization']['title']);
        $this->assertEquals('#7C3AED', $loadData['customization']['config_json']['product_color']);

        // Test updating the existing customization
        $updateResponse = $this->actingAs($user)->postJson('/editor/save', [
            'product_id' => $product->id,
            'customization_id' => $customizationId,
            'title' => 'BUET RoboCarnival Updated Tee',
            'product_color' => '#0F172A',
            'garment_size' => 'L',
            'current_view' => 'front',
            'front_canvas' => json_encode(['objects' => [['type' => 'i-text', 'text' => 'BUET Robotics Updated']]]),
            'back_canvas' => json_encode(['objects' => []]),
            'preview_front' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $updateResponse->assertStatus(200);
        $customization->refresh();
        $this->assertEquals('BUET RoboCarnival Updated Tee', $customization->title);
        $this->assertEquals('#0F172A', $customization->config_json['product_color']);

        // Test viewing editor with customization_id
        $editorViewResponse = $this->actingAs($user)->get("/editor?customization_id={$customizationId}");
        $editorViewResponse->assertStatus(200);
        $editorViewResponse->assertSee('BUET RoboCarnival Updated Tee');

        // Test unauthorized access by another user
        $anotherUser = User::where('role', 'customer')->where('id', '!=', $user->id)->first();
        if ($anotherUser) {
            $unauthorizedResponse = $this->actingAs($anotherUser)->getJson("/editor/load/{$customizationId}");
            $unauthorizedResponse->assertStatus(403);
        }
    }

    public function test_can_save_large_base64_previews_without_truncation(): void
    {
        $user = User::where('role', 'customer')->first();
        $product = Product::first();

        // Generate a 100KB Base64 image payload (which would fail on VARCHAR/TEXT columns)
        $largeBase64Chunk = str_repeat('A', 50000);
        $largePreviewFront = 'data:image/png;base64,' . $largeBase64Chunk;
        $largePreviewBack = 'data:image/png;base64,' . $largeBase64Chunk;

        $saveResponse = $this->actingAs($user)->postJson('/editor/save', [
            'product_id' => $product->id,
            'title' => 'High Res Jersey Customization',
            'product_color' => '#1E1B4B',
            'garment_size' => 'M',
            'current_view' => 'front',
            'front_canvas' => json_encode(['objects' => [['type' => 'rect', 'width' => 100, 'height' => 100]]]),
            'back_canvas' => json_encode(['objects' => [['type' => 'circle', 'radius' => 50]]]),
            'preview_front' => $largePreviewFront,
            'preview_back' => $largePreviewBack,
        ]);

        $saveResponse->assertStatus(200);
        $data = $saveResponse->json();
        $this->assertTrue($data['success']);
        $this->assertArrayHasKey('customization_id', $data);

        $customization = Customization::find($data['customization_id']);
        $this->assertNotNull($customization);
        $this->assertNotNull($customization->preview_front);
        $this->assertNotNull($customization->preview_back);
    }

    public function test_template_catalog_has_minimum_20_per_product_and_real_fabrics_seeded(): void
    {
        $all = \App\Services\TemplateCatalog::all();
        $counts = [];
        foreach ($all as $tpl) {
            $counts[$tpl['product_type']] = ($counts[$tpl['product_type']] ?? 0) + 1;
        }

        foreach (['jersey', 'tshirt', 'hoodie', 'bag', 'cap'] as $type) {
            $this->assertArrayHasKey($type, $counts);
            $this->assertGreaterThanOrEqual(20, $counts[$type], "Expected at least 20 templates for {$type}");
        }

        $jersey = Product::where('slug', 'apex-pro-cyber-jersey')->with('materials')->first();
        $this->assertNotNull($jersey);
        $jerseyNames = $jersey->materials->pluck('name')->implode(' | ');
        $this->assertStringContainsString('Brush Jacquard', $jerseyNames);
        $this->assertStringContainsString('Leaf Jacquard', $jerseyNames);
        $this->assertStringContainsString('Honeycomb', $jerseyNames);
        $this->assertStringContainsString('Mesh', $jerseyNames);

        foreach (['aerodrop-heavyweight-hoodie', 'quantum-boxy-fit-tee', 'heritage-structured-snapback', 'campus-canvas-minimalist-tote'] as $slug) {
            $prod = Product::where('slug', $slug)->with('materials')->first();
            $this->assertNotNull($prod, "Missing core product {$slug}");
            $this->assertGreaterThanOrEqual(4, $prod->materials->count(), "Expected >= 4 real fabrics for {$slug}");
        }
    }

    public function test_home_page_displays_templates_and_editor_preloads_selected_template(): void
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('jersey-01-crimson-champions');
        $homeResponse->assertSee('Edit Design');

        $user = User::where('role', 'customer')->first();
        $editorResponse = $this->actingAs($user)->get('/editor?template=jersey-01-crimson-champions');
        $editorResponse->assertStatus(200);
        $editorResponse->assertSee('Crimson Geometric Champions');
        $editorResponse->assertSee('Brush Jacquard (185 GSM)');
        $editorResponse->assertSee('gradientPresets');
    }

    public function test_home_and_admin_products_render_local_product_mockups_without_unsplash(): void
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertDontSee('images.unsplash.com');

        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $adminProductsResponse = $this->actingAs($admin)->get('/admin-panel/products');
        $adminProductsResponse->assertStatus(200);
        $adminProductsResponse->assertDontSee('images.unsplash.com');

        foreach (Product::all() as $prod) {
            $resolved = $prod->featured_image_url;
            $this->assertNotEmpty($resolved);
            $this->assertStringNotContainsString('images.unsplash.com', $resolved);
        }
    }
}
