<?php

namespace App\Services;

use App\Models\AiCredit;
use App\Models\AiGeneration;
use App\Models\AiGenerationLog;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiDesignService
{
    protected ?string $apiKey;
    protected string $provider;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
        $this->provider = env('AI_PROVIDER', 'openai');
    }

    /**
     * Check if user has sufficient credits.
     */
    public function checkCredits(User $user, int $required = 1): bool
    {
        $credit = $user->aiCredit;
        if (!$credit) {
            $credit = AiCredit::create([
                'user_id' => $user->id,
                'balance' => 25,
                'total_used' => 0,
                'tier' => 'standard',
            ]);
        }
        return $credit->balance >= $required;
    }

    /**
     * Deduct credit upon generation.
     */
    public function deductCredit(User $user, int $amount = 1): void
    {
        $credit = $user->aiCredit;
        if ($credit) {
            $credit->balance = max(0, $credit->balance - $amount);
            $credit->total_used += $amount;
            $credit->save();
        }
    }

    /**
     * Generate merchandise design artwork.
     */
    public function generateDesign(User $user, array $params): array
    {
        if (!$this->checkCredits($user, 1)) {
            return [
                'success' => false,
                'message' => 'Insufficient AI generation credits. Please recharge or upgrade your account.',
            ];
        }

        $prompt = $params['prompt'] ?? 'Modern campus typography and mascot';
        $category = $params['category'] ?? 'hoodie';
        $style = $params['style'] ?? 'Cyberpunk / Futuristic';
        $primaryColor = $params['primary_color'] ?? '#7C3AED';
        $secondaryColor = $params['secondary_color'] ?? '#06B6D4';
        $complexity = $params['complexity'] ?? 'Medium';
        $theme = $params['theme'] ?? 'University Tech & Heritage';

        // Enhance prompt with design constraints for apparel printing
        $enhancedPrompt = $this->enhancePromptForApparel($prompt, $style, $category, $theme, $primaryColor, $secondaryColor);

        $images = [];
        $usedProvider = 'demo';

        // Attempt OpenAI DALL-E 3 if API Key is configured
        if (!empty($this->apiKey) && $this->provider === 'openai') {
            try {
                $response = Http::withToken($this->apiKey)
                    ->timeout(60)
                    ->post('https://api.openai.com/v1/images/generations', [
                        'model' => 'dall-e-3',
                        'prompt' => $enhancedPrompt . ', isolated on black background, vector apparel graphic, t-shirt design print-ready',
                        'n' => 1,
                        'size' => '1024x1024',
                        'response_format' => 'url',
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $images[] = $data['data'][0]['url'];
                    $usedProvider = 'openai';
                } else {
                    Log::warning('OpenAI image generation returned error: ' . $response->body());
                    // Fall back to stylized SVG generator
                    $images = $this->generateStylizedDemoConcepts($prompt, $style, $primaryColor, $secondaryColor);
                }
            } catch (\Exception $e) {
                Log::error('OpenAI Exception: ' . $e->getMessage());
                $images = $this->generateStylizedDemoConcepts($prompt, $style, $primaryColor, $secondaryColor);
            }
        } else {
            // Generate multiple stylized high-res concept artwork variations
            $images = $this->generateStylizedDemoConcepts($prompt, $style, $primaryColor, $secondaryColor);
        }

        $this->deductCredit($user, 1);

        // Record in database
        $generation = AiGeneration::create([
            'user_id' => $user->id,
            'prompt' => $prompt,
            'enhanced_prompt' => $enhancedPrompt,
            'category' => $category,
            'style' => $style,
            'primary_color' => $primaryColor,
            'secondary_color' => $secondaryColor,
            'complexity' => $complexity,
            'theme' => $theme,
            'generated_images' => $images,
            'selected_index' => 0,
            'credits_consumed' => 1,
            'provider' => $usedProvider,
            'status' => 'completed',
        ]);

        AiGenerationLog::create([
            'user_id' => $user->id,
            'ai_generation_id' => $generation->id,
            'action' => 'generate_image',
            'metadata' => [
                'provider' => $usedProvider,
                'images_count' => count($images),
            ],
        ]);

        return [
            'success' => true,
            'generation_id' => $generation->id,
            'enhanced_prompt' => $enhancedPrompt,
            'images' => $images,
            'remaining_credits' => $user->fresh()->aiCredit->balance ?? 0,
            'provider' => $usedProvider,
            'message' => $usedProvider === 'demo'
                ? 'Generated using CampusDrop Stylized Concept Engine (Add OPENAI_API_KEY to .env for live DALL-E generation).'
                : 'Generated successfully with OpenAI DALL-E.',
        ];
    }

    /**
     * Refine prompt for apparel print suitability.
     */
    public function enhancePromptForApparel(string $prompt, string $style, string $category, string $theme, string $color1, string $color2): string
    {
        return sprintf(
            "High-contrast apparel graphic for a %s: '%s'. Aesthetic: %s, Theme: %s. Color palette emphasizing %s and %s. Vector style emblem with sharp edges, clean typography, balanced negative space, isolated artwork suitable for silk screen and DTF printing.",
            $category,
            $prompt,
            $style,
            $theme,
            $color1,
            $color2
        );
    }

    /**
     * AI Assistant suggestions for slogans, colors, and typography.
     */
    public function getAiAssistantAdvice(string $clubName, string $theme, string $category): array
    {
        $palettes = [
            ['name' => 'Cyber Neon', 'primary' => '#7C3AED', 'secondary' => '#06B6D4', 'bg' => '#0B0F17'],
            ['name' => 'Varsity Heritage', 'primary' => '#991B1B', 'secondary' => '#F59E0B', 'bg' => '#18181B'],
            ['name' => 'Matrix Monochrome', 'primary' => '#10B981', 'secondary' => '#E2E8F0', 'bg' => '#0F172A'],
            ['name' => 'Cosmic Violet', 'primary' => '#6366F1', 'secondary' => '#EC4899', 'bg' => '#1E1B4B'],
        ];

        $slogans = [
            "Engineered in the Lab. Tested on the Campus.",
            "Code. Create. Conquer.",
            "Identity Worn Boldly.",
            "Where Innovation Meets Heritage.",
            "Built for the Relentless.",
        ];

        $fonts = [
            ['family' => 'Space Grotesk', 'vibe' => 'Futuristic & Technical', 'best_for' => 'Robotics & Computer Science'],
            ['family' => 'Cabinet Grotesk', 'vibe' => 'Bold & Editorial', 'best_for' => 'Varsity Streetwear & Cultural'],
            ['family' => 'Clash Display', 'vibe' => 'Heavy Impact', 'best_for' => 'Esports & Gaming Leagues'],
        ];

        return [
            'slogans' => $slogans,
            'palettes' => $palettes,
            'recommended_fonts' => $fonts,
            'placement_tip' => 'For heavyweight hoodies, place a 10" x 12" center-chest graphic with a subtle 3" sleeve coordinate print.',
        ];
    }

    /**
     * Generates rich, high-resolution vector/SVG concept artworks encoded as data URIs.
     * These render seamlessly onto Three.js 3D garments and 2D canvas without CORS issues.
     */
    public function generateStylizedDemoConcepts(string $prompt, string $style, string $c1, string $c2): array
    {
        $escapedPrompt = htmlspecialchars(strtoupper(substr($prompt, 0, 32)));
        $cleanPrompt = htmlspecialchars($prompt);

        // Variation 1: Cyberpunk Geometric Emblem
        $svg1 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
    <filter id="glow">
      <feGaussianBlur stdDeviation="8" result="coloredBlur"/>
      <feMerge>
        <feMergeNode in="coloredBlur"/>
        <feMergeNode in="SourceGraphic"/>
      </feMerge>
    </filter>
  </defs>
  <rect width="100%" height="100%" fill="none" />
  <circle cx="400" cy="400" r="320" fill="none" stroke="url(#grad1)" stroke-width="4" stroke-dasharray="16 8" opacity="0.6" />
  <polygon points="400,140 640,300 640,560 400,680 160,560 160,300" fill="#0B0F17" stroke="url(#grad1)" stroke-width="8" filter="url(#glow)" />
  <circle cx="400" cy="380" r="140" fill="url(#grad1)" opacity="0.2"/>
  <path d="M400,240 L400,480 M280,380 L520,380" stroke="url(#grad1)" stroke-width="6" stroke-linecap="round" />
  <polygon points="400,280 480,440 320,440" fill="none" stroke="#FFFFFF" stroke-width="5" />
  <text x="400" y="590" font-family="Arial, sans-serif" font-weight="900" font-size="28" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">{$escapedPrompt}</text>
  <text x="400" y="625" font-family="monospace" font-size="14" fill="{$c2}" text-anchor="middle" letter-spacing="4">CAMPUSDROP // AI CONCEPT V.1</text>
</svg>
SVG;

        // Variation 2: Minimalist Varsity Badge
        $svg2 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="grad2" x1="0%" y1="100%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="{$c2}" />
      <stop offset="100%" stop-color="{$c1}" />
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="none" />
  <circle cx="400" cy="400" r="330" fill="none" stroke="{$c1}" stroke-width="12" />
  <circle cx="400" cy="400" r="310" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="8 6" />
  <path id="textPathTop" d="M 180,400 A 220,220 0 0,1 620,400" fill="none" />
  <text font-family="Arial, sans-serif" font-weight="800" font-size="26" fill="#FFFFFF" letter-spacing="6">
    <textPath href="#textPathTop" startOffset="50%" text-anchor="middle">CAMPUS MERCHANDISE</textPath>
  </text>
  <rect x="250" y="270" width="300" height="260" rx="20" fill="url(#grad2)" opacity="0.15" />
  <path d="M400,260 L480,360 L440,360 L440,480 L360,480 L360,360 L320,360 Z" fill="url(#grad2)" stroke="#FFFFFF" stroke-width="3" />
  <text x="400" y="560" font-family="Arial, sans-serif" font-weight="900" font-size="34" fill="#FFFFFF" text-anchor="middle">{$escapedPrompt}</text>
  <text x="400" y="600" font-family="Arial, sans-serif" font-weight="600" font-size="16" fill="{$c1}" text-anchor="middle" letter-spacing="5">EST. 2026 • OFFICIAL EDITION</text>
</svg>
SVG;

        // Variation 3: Retro Synthwave Sun & Grid
        $svg3 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="sunGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#F59E0B" />
      <stop offset="50%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="none" />
  <circle cx="400" cy="380" r="220" fill="url(#sunGrad)" />
  <rect x="180" y="320" width="440" height="12" fill="#0B0F17" />
  <rect x="180" y="350" width="440" height="18" fill="#0B0F17" />
  <rect x="180" y="390" width="440" height="26" fill="#0B0F17" />
  <rect x="180" y="440" width="440" height="36" fill="#0B0F17" />
  <path d="M220,520 L400,320 L580,520 Z" fill="none" stroke="#FFFFFF" stroke-width="6" />
  <text x="400" y="580" font-family="Arial, sans-serif" font-weight="900" font-size="36" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">{$escapedPrompt}</text>
  <text x="400" y="620" font-family="monospace" font-size="16" fill="{$c2}" text-anchor="middle">DIGITAL OVERDRIVE EDITION</text>
</svg>
SVG;

        // Variation 4: Cyber Mascot Silhouette
        $svg4 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="neonGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="none" />
  <polygon points="400,180 580,320 540,540 260,540 220,320" fill="#111827" stroke="url(#neonGrad)" stroke-width="6" />
  <circle cx="400" cy="350" r="80" fill="none" stroke="#FFFFFF" stroke-width="4" />
  <path d="M330,350 Q400,280 470,350 Q400,420 330,350" fill="url(#neonGrad)" opacity="0.8" />
  <circle cx="400" cy="350" r="25" fill="#FFFFFF" />
  <text x="400" y="610" font-family="Arial, sans-serif" font-weight="900" font-size="32" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">{$escapedPrompt}</text>
  <text x="400" y="645" font-family="monospace" font-size="14" fill="{$c1}" text-anchor="middle" letter-spacing="4">SERIES 2026 // AUTHENTIC MERCH</text>
</svg>
SVG;

        return [
            'data:image/svg+xml;base64,' . base64_encode($svg1),
            'data:image/svg+xml;base64,' . base64_encode($svg2),
            'data:image/svg+xml;base64,' . base64_encode($svg3),
            'data:image/svg+xml;base64,' . base64_encode($svg4),
        ];
    }
}

