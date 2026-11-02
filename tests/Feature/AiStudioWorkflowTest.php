<?php

namespace Tests\Feature;

use App\Models\AiCredit;
use App\Models\AiGeneration;
use App\Models\User;
use Tests\TestCase;

class AiStudioWorkflowTest extends TestCase
{
    public function test_ai_studio_index_accessible(): void
    {
        $user = User::where('role', 'customer')->first();
        $response = $this->actingAs($user)->get('/ai-studio');

        $response->assertStatus(200);
        $response->assertSee('AI Merchandise Design Studio');
    }

    public function test_ai_studio_generates_vector_concepts_and_deducts_credit(): void
    {
        $user = User::where('role', 'customer')->first();
        $initialCredits = $user->aiCredit->balance;

        $response = $this->actingAs($user)->postJson('/api/ai-studio/generate', [
            'prompt' => 'Cyberpunk eagle mascot with neon circuits',
            'category' => 'hoodie',
            'style' => 'Cyberpunk / Futuristic',
            'primary_color' => '#7C3AED',
            'secondary_color' => '#06B6D4',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'generation_id',
            'images',
            'remaining_credits',
        ]);

        $user->refresh();
        $this->assertEquals($initialCredits - 1, $user->aiCredit->balance);
    }

    public function test_ai_advisor_endpoint_returns_slogans_and_palettes(): void
    {
        $response = $this->postJson('/api/ai-studio/advice', [
            'club_name' => 'BUET Robotics Society',
            'theme' => 'Cyber Tech',
            'category' => 'hoodie'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'advice' => [
                'slogans',
                'palettes',
                'recommended_fonts',
                'placement_tip',
            ]
        ]);
    }
}

