<?php

namespace Tests\Feature;

use App\Models\CampaignCandidate;
use App\Models\CampaignVote;
use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class GroupCampaignWorkflowTest extends TestCase
{
    public function test_can_view_campaigns_and_details(): void
    {
        $campaign = GroupCampaign::whereIn('status', ['active', 'target_reached'])->latest()->first();
        $this->assertNotNull($campaign);

        $response = $this->get('/campaigns');
        $response->assertStatus(200);
        $response->assertSee($campaign->title);

        $detailResponse = $this->get("/campaigns/{$campaign->slug}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($campaign->title);
        $detailResponse->assertSee('Collaborative Design Voting');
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

    public function test_user_can_cast_ranked_votes_on_campaign_designs(): void
    {
        $campaign = GroupCampaign::first();
        $designs = Design::take(3)->get();
        $this->assertGreaterThanOrEqual(2, $designs->count());

        // Create a unique user for this vote test
        $voter = User::factory()->create([
            'role' => 'customer',
            'email' => 'voter_' . uniqid() . '@buet.ac.bd',
        ]);

        $d1 = $designs[0];
        $d2 = $designs[1];
        $d3 = $designs->count() > 2 ? $designs[2] : null;

        $cand1Before = CampaignCandidate::where('group_campaign_id', $campaign->id)->where('design_id', $d1->id)->first();
        $score1Before = $cand1Before ? $cand1Before->score : 0;

        $response = $this->actingAs($voter)->post("/campaigns/{$campaign->slug}/vote", [
            'rank_1_design_id' => $d1->id,
            'rank_2_design_id' => $d2->id,
            'rank_3_design_id' => $d3?->id,
            'feedback' => 'Love the cyber mecha theme on dark heather fabric!',
        ]);

        $response->assertSessionHas('success');

        // Check vote record
        $vote = CampaignVote::where('group_campaign_id', $campaign->id)->where('user_id', $voter->id)->first();
        $this->assertNotNull($vote);
        $this->assertEquals($d1->id, $vote->rank_1_design_id);
        $this->assertEquals($d2->id, $vote->rank_2_design_id);

        // Check scores: Rank 1 should increase by 3
        $cand1After = CampaignCandidate::where('group_campaign_id', $campaign->id)->where('design_id', $d1->id)->first();
        $this->assertEquals($score1Before + 3, $cand1After->score);

        // Attempt duplicate vote from same user -> must be rejected
        $dupResponse = $this->actingAs($voter)->post("/campaigns/{$campaign->slug}/vote", [
            'rank_1_design_id' => $d1->id,
            'rank_2_design_id' => $d2->id,
        ]);

        $dupResponse->assertSessionHas('error');
        $this->assertStringContainsString('Duplicate voting is rejected', session('error'));
    }

    public function test_voting_is_rejected_if_campaign_is_expired(): void
    {
        $campaign = GroupCampaign::first();
        $user = User::factory()->create();
        $design = Design::first();

        // Create an expired test campaign
        $expiredCampaign = GroupCampaign::create([
            'creator_id' => $user->id,
            'product_id' => $campaign->product_id,
            'title' => 'Expired Test Campaign Drop',
            'slug' => 'expired-test-campaign-' . uniqid(),
            'description' => 'Test expired campaign description',
            'target_quantity' => 50,
            'current_quantity' => 10,
            'min_order_qty' => 10,
            'base_price' => 800,
            'tier_1_qty' => 10,
            'tier_1_price' => 750,
            'tier_2_qty' => 20,
            'tier_2_price' => 700,
            'tier_3_qty' => 30,
            'tier_3_price' => 650,
            'deadline' => Carbon::now()->subDays(3),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post("/campaigns/{$expiredCampaign->slug}/vote", [
            'rank_1_design_id' => $design->id,
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Voting is closed', session('error'));
    }
}
