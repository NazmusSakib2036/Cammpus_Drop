<?php

namespace Tests\Feature;

use App\Models\GroupCampaign;
use App\Models\User;
use Tests\TestCase;

class GroupCampaignWorkflowTest extends TestCase
{
    public function test_can_view_campaigns_and_details(): void
    {
        $campaign = GroupCampaign::first();
        $this->assertNotNull($campaign);

        $response = $this->get('/campaigns');
        $response->assertStatus(200);
        $response->assertSee($campaign->title);

        $detailResponse = $this->get("/campaigns/{$campaign->slug}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($campaign->title);
    }

    public function test_user_can_join_group_campaign(): void
    {
        $campaign = GroupCampaign::first();
        $initialQuantity = $campaign->current_quantity;

        $user = User::where('role', 'customer')->first();

        $response = $this->actingAs($user)->post("/campaigns/{$campaign->slug}/join", [
            'size' => 'XL',
            'color' => 'Obsidian Black',
            'quantity' => 3,
            'payment_method' => 'bkash'
        ]);

        $response->assertRedirect("/campaigns/{$campaign->slug}");
        
        $campaign->refresh();
        $this->assertEquals($initialQuantity + 3, $campaign->current_quantity);
    }
}

