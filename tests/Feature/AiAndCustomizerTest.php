<?php

namespace Tests\Feature;

use App\Models\Customization;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAndCustomizerTest extends TestCase
{
    public function test_admin_can_manage_api_settings_and_test_gemini_connection(): void
    {
        $customer = User::where('role', 'customer')->first();
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($customer);
        $this->assertNotNull($admin);

        // Non-admin blocked from admin API Settings
        $this->actingAs($customer)->get('/admin-panel/api-settings')->assertStatus(403);

        // Admin views API Settings page & sidebar link
        $viewRes = $this->actingAs($admin)->get('/admin-panel/api-settings');
        $viewRes->assertStatus(200);
        $viewRes->assertSee('Google Gemini AI Integration');
        $viewRes->assertSee('API Settings');

        $prevKey = Setting::get('gemini_api_key', '');
        $prevEnabled = Setting::get('gemini_api_enabled', true);

        try {
            $updateRes = $this->actingAs($admin)->post('/admin-panel/api-settings', [
                'ai_provider' => 'auto',
                'gemini_api_enabled' => '1',
                'gemini_api_key' => 'AIzaTestMockKey1234567890',
                'gemini_text_model' => 'gemini-2.5-flash',
                'gemini_image_model' => 'gemini-2.5-flash-image',
            ]);
            $updateRes->assertRedirect();
            $this->assertSame('AIzaTestMockKey1234567890', Setting::get('gemini_api_key'));
            $this->assertSame('gemini-2.5-flash-image', Setting::get('gemini_image_model'));

            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response([
                    'models' => [
                        ['name' => 'models/gemini-2.5-flash'],
                        ['name' => 'models/gemini-2.5-flash-image'],
                    ],
                ], 200),
            ]);

            $testRes = $this->actingAs($admin)->postJson('/admin-panel/api-settings/test-gemini', [
                'gemini_api_key' => 'AIzaTestMockKey1234567890',
            ]);
            $testRes->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'models_count' => 2,
                ]);
        } finally {
            Setting::set('gemini_api_key', (string) ($prevKey ?? ''), 'api', 'Google Gemini API Key');
            Setting::set('gemini_api_enabled', $prevEnabled ? '1' : '0', 'api', 'Enable Google Gemini AI', 'boolean');
        }
    }

    public function test_vertex_express_aq_key_routes_to_aiplatform_and_synthesizes_svgs(): void
    {
        $admin = User::where('role', 'admin')->first();
        $user = User::where('role', 'customer')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($user);
        if ($user->aiCredit) {
            $user->aiCredit->update(['balance' => max(10, $user->aiCredit->balance)]);
        }

        $prevKey = Setting::get('gemini_api_key', '');
        $prevEnabled = Setting::get('gemini_api_enabled', true);

        try {
            $mockSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800"><circle cx="400" cy="400" r="200" fill="#7C3AED"/></svg>';

            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'Not an AI Studio key']], 400),
                'aiplatform.googleapis.com/*' => Http::response([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => "===SVG_1===\n{$mockSvg}\n===SVG_END===\n===SVG_2===\n{$mockSvg}\n===SVG_END===\n===SVG_3===\n{$mockSvg}\n===SVG_END===\n===SVG_4===\n{$mockSvg}\n===SVG_END===",
                            ]],
                        ],
                    ]],
                ], 200),
            ]);

            $aqTestRes = $this->actingAs($admin)->postJson('/admin-panel/api-settings/test-gemini', [
                'gemini_api_key' => 'AQ.TestVertexExpressKey53CharsExample1234567890abcdef',
            ]);
            $aqTestRes->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'endpoint' => 'vertex_express',
                ]);

            Setting::set('gemini_api_key', 'AQ.TestVertexExpressKey53CharsExample1234567890abcdef', 'api', 'Google Gemini API Key');
            Setting::set('gemini_api_enabled', '1', 'api', 'Enable Google Gemini AI', 'boolean');
            Setting::set('gemini_image_model', 'imagen-3.0-generate-002', 'api', 'Gemini Image Model');

            $genRes = $this->actingAs($user)->postJson('/api/ai-studio/generate', [
                'prompt' => 'Vertex Express Cyberpunk Samurai',
                'category' => 'hoodie',
                'style' => 'Anime Mecha',
            ]);
            $genRes->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'provider' => 'gemini_vector',
                ]);
            $this->assertCount(4, $genRes->json('images'));
        } finally {
            Setting::set('gemini_api_key', (string) ($prevKey ?? ''), 'api', 'Google Gemini API Key');
            Setting::set('gemini_api_enabled', $prevEnabled ? '1' : '0', 'api', 'Enable Google Gemini AI', 'boolean');
        }
    }

    public function test_ai_studio_generates_different_concepts_per_prompt_and_supports_gemini(): void
    {
        $user = User::where('role', 'customer')->first();
        $this->assertNotNull($user);

        // Give test user ample credits for multi-prompt test
        if ($user->aiCredit) {
            $user->aiCredit->update(['balance' => max(10, $user->aiCredit->balance)]);
        }

        // Page loads without broken Unsplash demo images
        $pageRes = $this->actingAs($user)->get('/ai-studio');
        $pageRes->assertStatus(200);
        $pageRes->assertDontSee('images.unsplash.com');
        $pageRes->assertSee('Golden Dragon Esports');

        // 1. Offline Procedural Mode: two different prompts yield genuinely different files and SVG content
        $prevKey = Setting::get('gemini_api_key', '');
        Setting::set('gemini_api_key', '', 'api', 'Google Gemini API Key');

        try {
            $resDragon = $this->actingAs($user)->postJson('/api/ai-studio/generate', [
                'prompt' => 'Golden Dragon Esports Winged Emblem',
                'category' => 'jersey',
                'style' => 'Cyberpunk / Futuristic',
                'primary_color' => '#991B1B',
                'secondary_color' => '#F59E0B',
                'complexity' => 'High / Intricate',
                'theme' => 'Champions',
            ]);
            $resDragon->assertStatus(200)->assertJson(['success' => true]);
            $imgsDragon = $resDragon->json('images');
            $this->assertCount(4, $imgsDragon);

            $resSpace = $this->actingAs($user)->postJson('/api/ai-studio/generate', [
                'prompt' => 'Deep Space Nebula Rocket Orbit Club',
                'category' => 'hoodie',
                'style' => 'Minimalist Varsity',
                'primary_color' => '#1E1B4B',
                'secondary_color' => '#38BDF8',
                'complexity' => 'Medium',
                'theme' => 'Astronomy',
            ]);
            $resSpace->assertStatus(200)->assertJson(['success' => true]);
            $imgsSpace = $resSpace->json('images');
            $this->assertCount(4, $imgsSpace);

            $this->assertNotEquals($imgsDragon, $imgsSpace);
            $dragonSvg0 = file_get_contents(public_path(ltrim($imgsDragon[0], '/')));
            $spaceSvg0 = file_get_contents(public_path(ltrim($imgsSpace[0], '/')));
            $this->assertNotSame($dragonSvg0, $spaceSvg0);
            $this->assertStringContainsString('GOLDEN DRAGON', $dragonSvg0);
            $this->assertStringContainsString('DEEP SPACE', $spaceSvg0);

            // 2. Live Gemini Mode with mocked Gemini image response
            Setting::set('gemini_api_key', 'AIzaTestLiveKey', 'api', 'Google Gemini API Key');
            Setting::set('gemini_api_enabled', '1', 'api', 'Enable Google Gemini AI', 'boolean');
            Setting::set('gemini_image_model', 'gemini-2.5-flash-image', 'api', 'Gemini Image Model');

            $tinyPngB64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
            Http::fake([
                'generativelanguage.googleapis.com/*' => Http::response([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'inlineData' => [
                                    'mimeType' => 'image/png',
                                    'data' => $tinyPngB64,
                                ],
                            ]],
                        ],
                    ]],
                ], 200),
            ]);

            $geminiRes = $this->actingAs($user)->postJson('/api/ai-studio/generate', [
                'prompt' => 'Cyber Wolf Robotics Mascot',
                'category' => 'hoodie',
                'style' => 'Anime Mecha',
                'primary_color' => '#7C3AED',
                'secondary_color' => '#06B6D4',
            ]);
            $geminiRes->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'provider' => 'gemini_image',
                ]);
            $gemImgs = $geminiRes->json('images');
            $this->assertCount(4, $gemImgs);
            $this->assertFileExists(public_path(ltrim($gemImgs[0], '/')));
        } finally {
            Setting::set('gemini_api_key', (string) ($prevKey ?? ''), 'api', 'Google Gemini API Key');
        }
    }

    public function test_customizer_3d_page_loads_sculpted_studio_and_saves_with_ai_pack(): void
    {
        $user = User::where('role', 'customer')->first();
        $product = Product::where('is_active', true)->where('is_customizable', true)->first();
        $this->assertNotNull($user);
        $this->assertNotNull($product);

        $pageRes = $this->actingAs($user)->get('/customizer');
        $pageRes->assertStatus(200);
        $pageRes->assertSee('3D Apparel Studio Pro');
        $pageRes->assertSee('3/4 Hero');
        $pageRes->assertSee('L Sleeve');
        $pageRes->assertSee('Export .AI CMYK');

        $tinyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

        $saveRes = $this->actingAs($user)->postJson('/customizer/save', [
            'product_id' => $product->id,
            'title' => '3D Sculpted Hoodie Test',
            'config_json' => [
                'productType' => 'hoodie',
                'product_color' => '#0F172A',
                'product_color_secondary' => '#4C1D95',
                'color_mode' => 'gradient',
                'gradient_angle' => 'diagonal',
                'jersey_pattern' => 'polygonal_web',
                'jersey_accent_color' => '#38BDF8',
                'garment_size' => 'XL',
                'fabric_name' => 'French Terry 380 GSM',
                'layers' => [
                    'front' => ['text' => 'CYBER CLUB'],
                    'back' => ['text' => '26'],
                ],
            ],
            'preview_front' => $tinyPng,
            'preview_back' => $tinyPng,
            'preview_left_sleeve' => $tinyPng,
            'preview_right_sleeve' => $tinyPng,
        ]);

        $saveRes->assertStatus(200)
            ->assertJson(['success' => true]);

        $custId = $saveRes->json('customization_id');
        $cust = Customization::find($custId);
        $this->assertNotNull($cust);
        $this->assertStringStartsWith('/uploads/customizations/3d_front_', (string) $cust->preview_front);
        $this->assertNotEmpty($cust->config_json['ai_print_file'] ?? null);
        $this->assertFileExists(public_path(ltrim($cust->config_json['ai_print_file'], '/')));
    }

    public function test_admin_product_edit_and_create_pages_render_clean_alpine_js_without_attribute_leak(): void
    {
        $admin = User::where('role', 'admin')->first();
        $product = Product::first();
        $this->assertNotNull($admin);
        $this->assertNotNull($product);

        $editRes = $this->actingAs($admin)->get('/admin-panel/products/' . $product->id . '/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('x-data="adminProductEditApp()"', false);
        $editRes->assertSee('function adminProductEditApp()');
        $editHtml = $editRes->getContent();
        $editBeforeHeader = substr($editHtml, 0, strpos($editHtml, 'Back to Products Catalog'));
        $this->assertStringNotContainsString('mockupConfigJson', $editBeforeHeader);

        $createRes = $this->actingAs($admin)->get('/admin-panel/products/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('x-data="adminProductCreateApp()"', false);
        $createRes->assertSee('function adminProductCreateApp()');
        $createHtml = $createRes->getContent();
        $createBeforeHeader = substr($createHtml, 0, strpos($createHtml, 'Back to Products Catalog'));
        $this->assertStringNotContainsString('mockupConfigJson', $createBeforeHeader);
    }
}
