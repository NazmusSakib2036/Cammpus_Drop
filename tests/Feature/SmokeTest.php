<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    public function test_all_public_pages_load_successfully(): void
    {
        $urls = [
            '/',
            '/about',
            '/contact',
            '/faq',
            '/terms',
            '/privacy',
            '/products',
            '/products/aerodrop-heavyweight-hoodie',
            '/ai-studio',
            '/campaigns',
            '/campaigns/buet-robocarnival-2026-hoodie-drop',
            '/clubs',
            '/clubs/buet-robotics-society',
            '/event-merchandise-planner',
            '/suppliers',
            '/suppliers/vertex-premium-apparels',
            '/designs',
            '/designs/buet-cyber-mecha-hoodie',
            '/login',
            '/register',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_all_dashboards_load_with_respective_roles(): void
    {
        // Admin Dashboard
        $admin = User::where('role', 'super_admin')->first();
        $this->actingAs($admin)->get('/admin-panel/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin-panel/products')->assertStatus(200);
        $this->actingAs($admin)->get('/admin-panel/users')->assertStatus(200);
        $this->actingAs($admin)->get('/admin-panel/coupons')->assertStatus(200);

        // Supplier Portal
        $supplier = User::where('role', 'supplier')->first();
        $this->actingAs($supplier)->get('/supplier-portal')->assertStatus(200);

        // Club Rep Dashboard & Workspace
        $clubRep = User::where('role', 'club_rep')->first();
        $this->actingAs($clubRep)->get('/club/dashboard')->assertStatus(200);
        $this->actingAs($clubRep)->get('/clubs/buet-robotics-society/workspace')->assertStatus(200);

        // Student / Customer Dashboard & Studios
        $student = User::where('role', 'customer')->first();
        $this->actingAs($student)->get('/customer/dashboard')->assertStatus(200);
        $this->actingAs($student)->get('/customer/customizations')->assertStatus(200);
        $this->actingAs($student)->get('/customer/orders')->assertStatus(200);
        $this->actingAs($student)->get('/editor')->assertStatus(200);
        $this->actingAs($student)->get('/customizer')->assertStatus(200);
    }

    public function test_guests_are_redirected_to_login_for_studios(): void
    {
        $this->get('/editor')->assertRedirect(route('login'));
        $this->get('/customizer')->assertRedirect(route('login'));
    }
}

