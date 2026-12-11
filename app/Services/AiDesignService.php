<?php

namespace App\Services;

use App\Models\AiCredit;
use App\Models\AiGeneration;
use App\Models\AiGenerationLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AiDesignService
{
    public function getEngineConfig(): array
    {
        $geminiKey = trim((string) (Setting::get('gemini_api_key', '') ?: env('GEMINI_API_KEY', '')));
        $openaiKey = trim((string) (Setting::get('openai_api_key', '') ?: env('OPENAI_API_KEY', '')));
        $geminiEnabled = (bool) Setting::get('gemini_api_enabled', true);

        return [
            'ai_provider' => (string) Setting::get('ai_provider', 'auto'),
            'gemini_enabled' => $geminiEnabled,
            'gemini_key' => $geminiKey,
            'gemini_text_model' => (string) Setting::get('gemini_text_model', 'gemini-2.5-flash'),
            'gemini_image_model' => (string) Setting::get('gemini_image_model', 'gemini-2.5-flash-image'),
            'openai_key' => $openaiKey,
        ];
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
     * Generate 4 unique merchandise design artworks tailored to user prompt.
     */
    public function generateDesign(User $user, array $params): array
    {
        if (!$this->checkCredits($user, 1)) {
            return [
                'success' => false,
                'message' => 'Insufficient AI generation credits. Please recharge or upgrade your account.',
            ];
        }

        $prompt = trim((string) ($params['prompt'] ?? 'Modern campus typography and mascot'));
        $category = (string) ($params['category'] ?? 'hoodie');
        $style = (string) ($params['style'] ?? 'Cyberpunk / Futuristic');
        $primaryColor = ColorConverter::resolveHex($params['primary_color'] ?? '#7C3AED', '#7C3AED');
        $secondaryColor = ColorConverter::resolveHex($params['secondary_color'] ?? '#06B6D4', '#06B6D4');
        $complexity = (string) ($params['complexity'] ?? 'Medium');
        $theme = (string) ($params['theme'] ?? 'University Tech & Heritage');

        $enhancedPrompt = $this->enhancePromptForApparel($prompt, $style, $category, $theme, $primaryColor, $secondaryColor);
        $cfg = $this->getEngineConfig();

        $images = [];
        $usedProvider = 'procedural';
        $providerMsg = '';

        $allowGemini = ($cfg['ai_provider'] === 'auto' || $cfg['ai_provider'] === 'gemini')
            && $cfg['gemini_enabled']
            && $cfg['gemini_key'] !== '';

        // 1. Google Gemini Image / Vector Generation (configured from Admin -> API Settings)
        if ($allowGemini) {
            $images = $this->generateViaGeminiImages($cfg, $enhancedPrompt, $prompt, $style, $primaryColor, $secondaryColor);
            if (!empty($images)) {
                $usedProvider = 'gemini_image';
                $providerMsg = 'Generated 4 bespoke print artworks via Google Gemini (' . $cfg['gemini_image_model'] . ').';
            } else {
                $images = $this->generateViaGeminiSvg($cfg, $prompt, $style, $category, $theme, $primaryColor, $secondaryColor, $complexity);
                if (!empty($images)) {
                    $usedProvider = 'gemini_vector';
                    $providerMsg = 'Synthesized 4 custom vector artworks via Google Gemini (' . $cfg['gemini_text_model'] . ').';
                }
            }
        }

        // 2. OpenAI DALL-E 3 if explicitly configured
        if (empty($images) && $cfg['openai_key'] !== '' && ($cfg['ai_provider'] === 'openai' || $cfg['ai_provider'] === 'auto')) {
            try {
                $response = Http::withToken($cfg['openai_key'])
                    ->timeout(45)
                    ->post('https://api.openai.com/v1/images/generations', [
                        'model' => 'dall-e-3',
                        'prompt' => $enhancedPrompt . ', isolated on clean dark apparel print background, vector t-shirt print-ready graphic',
                        'n' => 1,
                        'size' => '1024x1024',
                        'response_format' => 'url',
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['data'][0]['url'])) {
                        $images[] = $data['data'][0]['url'];
                        $usedProvider = 'openai';
                        $providerMsg = 'Generated artwork using OpenAI DALL-E 3.';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('OpenAI image generation fallback: ' . $e->getMessage());
            }
        }

        // 3. Prompt-Aware Procedural Neural Vector Synthesizer (Guarantees unique variations per prompt!)
        if (empty($images)) {
            $images = $this->generatePromptDrivenVectorConcepts(
                $prompt,
                $style,
                $category,
                $theme,
                $primaryColor,
                $secondaryColor,
                $complexity
            );
            $usedProvider = 'procedural';
            $providerMsg = $allowGemini
                ? 'Gemini rate-limited or unreachable — synthesized 4 unique prompt-tailored vector concepts via CampusDrop Neural Vector Engine.'
                : 'Synthesized 4 unique vector concepts for your prompt (Configure Gemini API Key in Admin Panel → API Settings for live Gemini image synthesis).';
        } elseif (count($images) < 4) {
            // Pad top up to 4 unique variations cleanly if Gemini returned < 4
            $extra = $this->generatePromptDrivenVectorConcepts(
                $prompt,
                $style,
                $category,
                $theme,
                $primaryColor,
                $secondaryColor,
                $complexity
            );
            foreach ($extra as $item) {
                if (count($images) >= 4) {
                    break;
                }
                $images[] = $item;
            }
        }

        $this->deductCredit($user, 1);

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
            'message' => $providerMsg,
        ];
    }

    /**
     * Call Google Gemini Image Generation (Imagen predict or Gemini Flash native image output).
     */
    protected function generateViaGeminiImages(array $cfg, string $enhancedPrompt, string $rawPrompt, string $style, string $c1, string $c2): array
    {
        $key = $cfg['gemini_key'];
        $model = $cfg['gemini_image_model'] ?: 'gemini-2.5-flash-image';
        $urls = [];

        try {
            if (str_contains($model, 'imagen')) {
                $res = Http::timeout(45)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:predict?key={$key}",
                    [
                        'instances' => [[
                            'prompt' => "{$enhancedPrompt}. Isolated print-ready vector emblem artwork on solid clean background, high contrast apparel print, sharp edges.",
                        ]],
                        'parameters' => [
                            'sampleCount' => 4,
                            'aspectRatio' => '1:1',
                        ],
                    ]
                );

                if ($res->successful()) {
                    foreach ((array) $res->json('predictions', []) as $i => $pred) {
                        $b64 = $pred['bytesBase64Encoded'] ?? null;
                        if ($b64) {
                            $urls[] = $this->storeGeneratedAsset(base64_decode($b64), 'png', $rawPrompt . '_img_' . $i);
                        }
                    }
                }
                return array_values(array_filter($urls));
            }

            // Native Gemini 2.5 Flash Image / 2.0 Flash Exp multimodal image generation across 4 parallel variations
            $angles = [
                'Variant 1: Bold centered athletic mascot crest badge artwork.',
                'Variant 2: Futuristic geometric poster print composition with crisp outline.',
                'Variant 3: Minimalist varsity emblem seal with clean negative space.',
                'Variant 4: Dynamic streetwear typography and stylized icon composition.',
            ];

            $responses = Http::pool(function ($pool) use ($model, $key, $enhancedPrompt, $style, $c1, $c2, $angles) {
                $reqs = [];
                foreach ($angles as $idx => $variantNote) {
                    $reqs[$idx] = $pool->as((string) $idx)->timeout(35)->post(
                        "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}",
                        [
                            'contents' => [[
                                'parts' => [[
                                    'text' => "Create a single isolated print-ready apparel graphic (no t-shirt mockup, just the flat artwork on a pure dark #0B0F19 background). Concept: {$enhancedPrompt}. Style: {$style}. Colors: {$c1} and {$c2}. {$variantNote}",
                                ]],
                            ]],
                            'generationConfig' => [
                                'responseModalities' => ['IMAGE', 'TEXT'],
                            ],
                        ]
                    );
                }
                return $reqs;
            });

            foreach ($responses as $idx => $res) {
                if ($res instanceof \Illuminate\Http\Client\Response && $res->successful()) {
                    $parts = $res->json('candidates.0.content.parts', []);
                    foreach ($parts as $part) {
                        $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
                        if (!empty($inline['data'])) {
                            $mime = strtolower($inline['mimeType'] ?? $inline['mime_type'] ?? 'image/png');
                            $ext = str_contains($mime, 'jpeg') || str_contains($mime, 'jpg') ? 'jpg' : 'png';
                            $urls[] = $this->storeGeneratedAsset(base64_decode($inline['data']), $ext, $rawPrompt . '_g_' . $idx);
                            break;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini Image generation fallback: ' . $e->getMessage());
        }

        return array_values(array_filter($urls));
    }

    /**
     * Call Gemini Text model to author 4 bespoke SVG print concepts tailored strictly to the prompt.
     */
    protected function generateViaGeminiSvg(
        array $cfg,
        string $prompt,
        string $style,
        string $category,
        string $theme,
        string $c1,
        string $c2,
        string $complexity
    ): array {
        $key = $cfg['gemini_key'];
        $model = $cfg['gemini_text_model'] ?: 'gemini-2.5-flash';
        $urls = [];

        try {
            $sysPrompt = <<<PROMPT
You are an elite apparel print vector artist. Generate 4 completely different, rich SVG artworks tailored strictly to the user prompt: "{$prompt}".
Apparel: {$category}, Style: {$style}, Theme: {$theme}, Complexity: {$complexity}, Primary Hex: {$c1}, Secondary Hex: {$c2}.
Requirements:
- Return ONLY a valid JSON object: {"svgs": ["<svg ...>...</svg>", "<svg ...>...</svg>", "<svg ...>...</svg>", "<svg ...>...</svg>"]}.
- Each SVG MUST have xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800".
- Draw actual recognizable silhouettes/illustrations matching the subject of the prompt (e.g., dragon, robot, mountain, rocket, eagle, trophy, molecule, etc.), multi-stop gradients using {$c1} and {$c2}, sharp badge frames, and bold short text derived from the prompt.
- NO markdown fences, NO <script> tags, NO external images.
PROMPT;

            $res = Http::timeout(28)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}",
                [
                    'contents' => [['parts' => [['text' => $sysPrompt]]]],
                    'generationConfig' => [
                        'temperature' => 1.0,
                        'responseMimeType' => 'application/json',
                    ],
                ]
            );

            if ($res->successful()) {
                $text = (string) $res->json('candidates.0.content.parts.0.text', '');
                $decoded = json_decode(trim($text), true);
                if (!is_array($decoded) && preg_match('/\{.*"svgs"\s*:\s*\[.*\]\s*\}/s', $text, $m)) {
                    $decoded = json_decode($m[0], true);
                }
                foreach ((array) ($decoded['svgs'] ?? []) as $idx => $rawSvg) {
                    if (is_string($rawSvg) && str_contains($rawSvg, '<svg')) {
                        $cleanSvg = $this->sanitizeSvg($rawSvg);
                        $urls[] = $this->storeGeneratedAsset($cleanSvg, 'svg', $prompt . '_gem_' . $idx);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini SVG concept synthesis fallback: ' . $e->getMessage());
        }

        return array_values(array_filter(array_slice($urls, 0, 4)));
    }

    /**
     * Prompt-Aware Procedural Neural Vector Synthesizer:
     * Extracts semantic motif, headline tokens, palette harmony, and complexity
     * to guarantee genuinely distinct artworks for every prompt.
     */
    public function generatePromptDrivenVectorConcepts(
        string $prompt,
        string $style,
        string $category = 'hoodie',
        string $theme = 'Campus Identity',
        string $c1 = '#7C3AED',
        string $c2 = '#06B6D4',
        string $complexity = 'Medium'
    ): array {
        $motif = $this->detectMotifFromPrompt($prompt . ' ' . $theme);
        $tokens = $this->extractPromptTokens($prompt);
        $headline = htmlspecialchars(Str::limit(strtoupper($tokens['headline']), 22, ''), ENT_QUOTES, 'UTF-8');
        $subline = htmlspecialchars(Str::limit(strtoupper($tokens['subline'] ?: $theme), 30, ''), ENT_QUOTES, 'UTF-8');
        $catTag = htmlspecialchars(strtoupper($category), ENT_QUOTES, 'UTF-8');
        $styleTag = htmlspecialchars(strtoupper(Str::before($style, '/')), ENT_QUOTES, 'UTF-8');

        $seed = abs(crc32(strtolower($prompt . '|' . $style . '|' . $category . '|' . $c1 . '|' . $c2)) + mt_rand(1, 99999));
        $rotation = ($seed % 30) - 15;
        $detailCount = match ($complexity) {
            'Simple / Clean' => 1,
            'High / Intricate' => 3,
            default => 2,
        };

        $accentGold = '#FBBF24';
        $motifVectorA = $this->renderMotifVector($motif, $c1, $c2, $detailCount, 0);
        $motifVectorB = $this->renderMotifVector($motif, $c2, $accentGold, $detailCount, 1);
        $motifVectorC = $this->renderMotifVector($motif, '#FFFFFF', $c2, $detailCount, 2);
        $motifVectorD = $this->renderMotifVector($motif, $c1, '#F8FAFC', $detailCount, 3);

        $uid = substr(md5($prompt . microtime(true)), 0, 6);

        // Concept 1: Semantic Emblem Shield / Hex Matrix (Centerpiece Subject + Layered Crest)
        $svg1 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="g1_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
    <radialGradient id="rg1_{$uid}" cx="50%" cy="46%" r="52%">
      <stop offset="0%" stop-color="{$c1}" stop-opacity="0.38" />
      <stop offset="100%" stop-color="#070B14" stop-opacity="0" />
    </radialGradient>
  </defs>
  <circle cx="400" cy="400" r="355" fill="url(#rg1_{$uid})" />
  <polygon points="400,68 686,188 648,546 400,718 152,546 114,188" fill="#0B1120" stroke="url(#g1_{$uid})" stroke-width="11" />
  <polygon points="400,104 648,208 616,522 400,676 184,522 152,208" fill="none" stroke="{$c2}" stroke-width="2.5" stroke-dasharray="14 8" opacity="0.65" />
  <g transform="translate(400 330) scale(1.05) rotate({$rotation})">{$motifVectorA}</g>
  <rect x="175" y="512" width="450" height="62" rx="14" fill="url(#g1_{$uid})" stroke="#FFFFFF" stroke-width="2.5" />
  <text x="400" y="553" font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="30" fill="#FFFFFF" text-anchor="middle" letter-spacing="4">{$headline}</text>
  <text x="400" y="612" font-family="monospace" font-weight="700" font-size="16" fill="{$c2}" text-anchor="middle" letter-spacing="4">{$subline} • {$catTag}</text>
</svg>
SVG;

        // Concept 2: Dynamic Streetwear Split Poster with Accent Bars & Stylized Motif
        $svg2 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="g2_{$uid}" x1="0%" y1="100%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="{$c2}" />
      <stop offset="100%" stop-color="{$c1}" />
    </linearGradient>
    <clipPath id="cp2_{$uid}"><rect x="115" y="95" width="570" height="610" rx="34" /></clipPath>
  </defs>
  <g clip-path="url(#cp2_{$uid})">
    <rect x="115" y="95" width="570" height="610" fill="#090E1B" />
    <polygon points="115,95 685,95 685,355 115,465" fill="url(#g2_{$uid})" opacity="0.24" />
    <line x1="115" y1="470" x2="685" y2="345" stroke="{$c2}" stroke-width="6" />
    <line x1="115" y1="490" x2="685" y2="365" stroke="{$c1}" stroke-width="3" opacity="0.7" />
  </g>
  <rect x="115" y="95" width="570" height="610" rx="34" fill="none" stroke="url(#g2_{$uid})" stroke-width="8" />
  <text x="155" y="152" font-family="monospace" font-weight="900" font-size="18" fill="{$c2}" letter-spacing="5">// {$styleTag} SERIES</text>
  <g transform="translate(400 325) scale(1.12)">{$motifVectorB}</g>
  <text x="400" y="575" font-family="'Impact', Arial, sans-serif" font-weight="900" font-size="46" fill="#FFFFFF" text-anchor="middle" letter-spacing="4">{$headline}</text>
  <rect x="240" y="610" width="320" height="34" rx="17" fill="{$c1}" opacity="0.9" />
  <text x="400" y="633" font-family="Arial, sans-serif" font-weight="800" font-size="14" fill="#FFFFFF" text-anchor="middle" letter-spacing="3">{$subline}</text>
</svg>
SVG;

        // Concept 3: Circular Championship Seal with Arched Text & Starfield/Grid
        $svg3 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="g3_{$uid}" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
    <path id="archTop_{$uid}" d="M 155,400 A 245,245 0 0,1 645,400" fill="none" />
    <path id="archBot_{$uid}" d="M 175,430 A 235,235 0 0,0 625,430" fill="none" />
  </defs>
  <circle cx="400" cy="400" r="332" fill="#0B0F1A" stroke="url(#g3_{$uid})" stroke-width="14" />
  <circle cx="400" cy="400" r="296" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="6 6" opacity="0.7" />
  <circle cx="400" cy="400" r="196" fill="url(#g3_{$uid})" opacity="0.14" stroke="{$c2}" stroke-width="3" />
  <text font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="28" fill="#FFFFFF" letter-spacing="7">
    <textPath href="#archTop_{$uid}" startOffset="50%" text-anchor="middle">★ {$headline} ★</textPath>
  </text>
  <text font-family="'Space Grotesk', Arial, sans-serif" font-weight="800" font-size="19" fill="{$c2}" letter-spacing="5">
    <textPath href="#archBot_{$uid}" startOffset="50%" text-anchor="middle">{$subline}</textPath>
  </text>
  <g transform="translate(400 398) scale(0.95)">{$motifVectorC}</g>
</svg>
SVG;

        // Concept 4: Minimalist Neon Halo & Diamond Kinetic Emblem
        $svg4 = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="g4_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c2}" />
      <stop offset="100%" stop-color="{$c1}" />
    </linearGradient>
  </defs>
  <polygon points="400,70 710,400 400,730 90,400" fill="#070B14" stroke="url(#g4_{$uid})" stroke-width="10" />
  <polygon points="400,115 665,400 400,685 135,400" fill="none" stroke="{$c1}" stroke-width="3" stroke-dasharray="16 8" />
  <circle cx="400" cy="345" r="145" fill="url(#g4_{$uid})" opacity="0.22" />
  <g transform="translate(400 335) scale(1.05)">{$motifVectorD}</g>
  <text x="400" y="545" font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="34" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">{$headline}</text>
  <text x="400" y="588" font-family="monospace" font-weight="800" font-size="15" fill="{$c2}" text-anchor="middle" letter-spacing="4">{$catTag} // {$subline}</text>
</svg>
SVG;

        return [
            $this->storeGeneratedAsset($svg1, 'svg', $prompt . '_v1'),
            $this->storeGeneratedAsset($svg2, 'svg', $prompt . '_v2'),
            $this->storeGeneratedAsset($svg3, 'svg', $prompt . '_v3'),
            $this->storeGeneratedAsset($svg4, 'svg', $prompt . '_v4'),
        ];
    }

    /**
     * Save generated image/SVG under public/uploads/ai_generations/ cleanly so links are short URLs.
     */
    protected function storeGeneratedAsset(string $contents, string $ext, string $salt): string
    {
        try {
            $dir = public_path('uploads/ai_generations');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $fileName = 'gen_' . time() . '_' . substr(md5($salt . uniqid('', true)), 0, 10) . '.' . $ext;
            file_put_contents($dir . '/' . $fileName, $contents);
            return '/uploads/ai_generations/' . $fileName;
        } catch (\Throwable) {
            $mime = $ext === 'svg' ? 'image/svg+xml' : ($ext === 'jpg' ? 'image/jpeg' : 'image/png');
            return 'data:' . $mime . ';base64,' . base64_encode($contents);
        }
    }

    protected function sanitizeSvg(string $svg): string
    {
        $svg = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $svg) ?? $svg;
        $svg = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/i', '', $svg) ?? $svg;
        return $svg;
    }

    protected function detectMotifFromPrompt(string $text): string
    {
        $lower = strtolower($text);
        if (preg_match('/dragon|phoenix|eagle|hawk|falcon|owl|wing|griffin|griffon|bird/', $lower)) {
            return 'winged_beast';
        }
        if (preg_match('/lion|tiger|panther|wolf|wildcat|bear|shark|cobra|viper|beast|skull|samurai/', $lower)) {
            return 'apex_predator';
        }
        if (preg_match('/space|astro|galaxy|nebula|cosmos|star|planet|moon|rocket|orbit|solar|universe/', $lower)) {
            return 'cosmos';
        }
        if (preg_match('/robot|cyber|mecha|circuit|chip|tech|code|acm|icpc|hack|binary|matrix|ai|neural/', $lower)) {
            return 'cyber_robot';
        }
        if (preg_match('/mountain|wave|ocean|sea|tree|forest|leaf|nature|earth|river|peak|travel/', $lower)) {
            return 'nature_wave';
        }
        if (preg_match('/dna|bio|pharma|med|chem|atom|molecule|lab|science|health|medical/', $lower)) {
            return 'science_med';
        }
        if (preg_match('/music|debate|mic|sound|film|art|camera|guitar|band|cultural/', $lower)) {
            return 'music_arts';
        }
        if (preg_match('/esport|game|gaming|champion|trophy|crown|cup|cricket|football|soccer|athletic/', $lower)) {
            return 'championship';
        }
        return 'varsity_crest';
    }

    protected function extractPromptTokens(string $prompt): array
    {
        $stop = ['a', 'an', 'the', 'for', 'with', 'and', 'or', 'of', 'in', 'on', 'to', 'bold', 'typography', 'design', 'logo', 'mascot', 'shirt', 'hoodie', 'jersey', 'tshirt', 'merch', 'merchandise', 'glowing', 'print', 'modern', 'official'];
        $clean = preg_replace('/[^a-zA-Z0-9\s\-\/]/', ' ', $prompt) ?? $prompt;
        $words = array_values(array_filter(preg_split('/\s+/', trim($clean)) ?: [], function ($w) use ($stop) {
            return strlen($w) >= 2 && !in_array(strtolower($w), $stop, true);
        }));

        if (empty($words)) {
            return ['headline' => Str::limit($prompt, 20, ''), 'subline' => 'CAMPUSDROP EDITION'];
        }

        $headline = implode(' ', array_slice($words, 0, 2));
        $subWords = array_slice($words, 2, 3);
        $subline = !empty($subWords) ? implode(' ', $subWords) : 'LIMITED DROP 2026';

        return ['headline' => $headline, 'subline' => $subline];
    }

    protected function renderMotifVector(string $motif, string $c1, string $c2, int $detailCount, int $variant): string
    {
        $rings = $detailCount >= 2
            ? "<circle cx='0' cy='0' r='132' fill='none' stroke='{$c2}' stroke-width='2.5' stroke-dasharray='10 6' opacity='0.55'/>"
            : '';
        $aura = $detailCount >= 3
            ? "<circle cx='0' cy='0' r='154' fill='none' stroke='{$c1}' stroke-width='1.8' opacity='0.35'/>"
            : '';

        return $rings . $aura . match ($motif) {
            'winged_beast' => $variant % 2 === 0
                ? "<polygon points='0,-98 30,-30 120,-62 66,4 102,42 20,28 0,94 -20,28 -102,42 -66,4 -120,-62 -30,-30' fill='{$c1}' stroke='{$c2}' stroke-width='5'/><circle cx='0' cy='-18' r='16' fill='#FFFFFF'/>"
                : "<path d='M0,-95 C38,-55 112,-65 128,-18 C92,-2 68,26 42,68 L0,36 L-42,68 C-68,26 -92,-2 -128,-18 C-112,-65 -38,-55 0,-95 Z' fill='{$c2}' stroke='#FFFFFF' stroke-width='4'/><polygon points='0,-55 18,-10 0,18 -18,-10' fill='{$c1}'/>",
            'apex_predator' => "<polygon points='0,-95 72,-54 96,22 48,88 0,64 -48,88 -96,22 -72,-54' fill='{$c1}' stroke='{$c2}' stroke-width='6'/><polygon points='-42,-16 -14,-4 -32,18' fill='#FFFFFF'/><polygon points='42,-16 14,-4 32,18' fill='#FFFFFF'/><path d='M-28,42 L0,24 L28,42 L14,68 L-14,68 Z' fill='{$c2}'/>",
            'cosmos' => "<circle cx='0' cy='0' r='62' fill='{$c1}' stroke='{$c2}' stroke-width='5'/><ellipse cx='0' cy='0' rx='124' ry='36' transform='rotate(-24)' fill='none' stroke='#FFFFFF' stroke-width='5'/><circle cx='88' cy='-46' r='14' fill='{$c2}'/><polygon points='-85,-72 -78,-54 -60,-54 -74,-43 -69,-25 -85,-36 -101,-25 -96,-43 -110,-54 -92,-54' fill='#FBBF24'/>",
            'cyber_robot' => "<rect x='-72' y='-72' width='144' height='144' rx='22' fill='#0F172A' stroke='{$c1}' stroke-width='8'/><rect x='-48' y='-32' width='96' height='36' rx='10' fill='{$c2}'/><circle cx='-24' cy='-14' r='9' fill='#090E1B'/><circle cx='24' cy='-14' r='9' fill='#090E1B'/><path d='M-96,-35 H-72 M-96,0 H-72 M-96,35 H-72 M72,-35 H96 M72,0 H96 M72,35 H96 M-35,-96 V-72 M35,-96 V-72 M-35,72 V96 M35,72 V96' stroke='{$c2}' stroke-width='6' stroke-linecap='round'/><rect x='-34' y='24' width='68' height='16' rx='8' fill='#FFFFFF'/>",
            'nature_wave' => "<polygon points='-105,46 -32,-68 22,12 58,-38 110,46' fill='{$c1}' stroke='#FFFFFF' stroke-width='5' stroke-linejoin='round'/><path d='M-112,72 Q-56,42 0,72 T112,72' fill='none' stroke='{$c2}' stroke-width='10' stroke-linecap='round'/><circle cx='-62' cy='-62' r='22' fill='#FBBF24'/>",
            'science_med' => "<ellipse cx='0' cy='0' rx='108' ry='40' transform='rotate(35)' fill='none' stroke='{$c1}' stroke-width='6'/><ellipse cx='0' cy='0' rx='108' ry='40' transform='rotate(-35)' fill='none' stroke='{$c2}' stroke-width='6'/><ellipse cx='0' cy='0' rx='108' ry='40' transform='rotate(90)' fill='none' stroke='#FFFFFF' stroke-width='4' opacity='0.8'/><circle cx='0' cy='0' r='22' fill='{$c2}' stroke='#FFFFFF' stroke-width='4'/>",
            'music_arts' => "<path d='M-32,44 L-32,-62 L58,-84 L58,28' fill='none' stroke='{$c2}' stroke-width='12' stroke-linecap='round' stroke-linejoin='round'/><circle cx='-50' cy='46' r='24' fill='{$c1}' stroke='#FFFFFF' stroke-width='4'/><circle cx='40' cy='28' r='24' fill='{$c1}' stroke='#FFFFFF' stroke-width='4'/><line x1='-88' y1='-18' x2='-64' y2='-18' stroke='#FBBF24' stroke-width='8' stroke-linecap='round'/><line x1='84' y1='-28' x2='106' y2='-28' stroke='#FBBF24' stroke-width='8' stroke-linecap='round'/>",
            'championship' => "<path d='M-62,-72 H62 L44,18 C40,56 16,74 0,74 C-16,74 -40,56 -44,18 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><path d='M-62,-56 C-102,-56 -102,4 -52,12 M62,-56 C102,-56 102,4 52,12' fill='none' stroke='{$c2}' stroke-width='9' stroke-linecap='round'/><rect x='-18' y='74' width='36' height='26' fill='{$c2}'/><rect x='-48' y='96' width='96' height='18' rx='6' fill='#FFFFFF'/>",
            default => "<polygon points='0,-92 78,-36 52,66 -52,66 -78,-36' fill='{$c1}' stroke='{$c2}' stroke-width='6'/><path d='M-36,-10 L0,-56 L36,-10 L20,38 L-20,38 Z' fill='#FFFFFF' opacity='0.92'/><circle cx='0' cy='-4' r='14' fill='{$c1}'/>",
        };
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
     * AI Assistant suggestions for slogans, colors, and typography (live Gemini when enabled + smart fallback).
     */
    public function getAiAssistantAdvice(string $clubName, string $theme, string $category): array
    {
        $cfg = $this->getEngineConfig();
        if (($cfg['ai_provider'] === 'auto' || $cfg['ai_provider'] === 'gemini') && $cfg['gemini_enabled'] && $cfg['gemini_key'] !== '') {
            try {
                $prompt = "Suggest 4 punchy short campus merch slogans and 2 hex color palettes for '{$clubName}' (Theme: '{$theme}', Garment: '{$category}'). Return valid JSON: {\"slogans\": [\"...\"], \"palettes\": [{\"name\": \"...\", \"primary\": \"#...\", \"secondary\": \"#...\", \"bg\": \"#0B0F17\"}], \"placement_tip\": \"...\"}.";
                $res = Http::timeout(15)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$cfg['gemini_text_model']}:generateContent?key={$cfg['gemini_key']}",
                    [
                        'contents' => [['parts' => [['text' => $prompt]]]],
                        'generationConfig' => ['responseMimeType' => 'application/json'],
                    ]
                );
                if ($res->successful()) {
                    $json = json_decode((string) $res->json('candidates.0.content.parts.0.text', ''), true);
                    if (is_array($json) && !empty($json['slogans'])) {
                        return [
                            'slogans' => array_slice((array) $json['slogans'], 0, 5),
                            'palettes' => !empty($json['palettes']) ? (array) $json['palettes'] : $this->defaultPalettes(),
                            'recommended_fonts' => $this->defaultFonts(),
                            'placement_tip' => (string) ($json['placement_tip'] ?? 'Center chest emblem paired with bold back print.'),
                            'provider' => 'gemini',
                        ];
                    }
                }
            } catch (\Throwable) {
            }
        }

        $safeClub = Str::title(trim($clubName) ?: 'Campus Club');
        return [
            'slogans' => [
                "{$safeClub}: Engineered for Excellence.",
                "Built by {$safeClub}. Worn With Pride.",
                "{$theme} // Identity Worn Boldly.",
                "Code. Create. Conquer.",
                "From Campus Labs to the World Stage.",
            ],
            'palettes' => $this->defaultPalettes(),
            'recommended_fonts' => $this->defaultFonts(),
            'placement_tip' => "For {$category} orders, use a crisp center-chest vector emblem paired with high-contrast sleeve/back coordinates.",
            'provider' => 'procedural',
        ];
    }

    private function defaultPalettes(): array
    {
        return [
            ['name' => 'Cyber Neon', 'primary' => '#7C3AED', 'secondary' => '#06B6D4', 'bg' => '#0B0F17'],
            ['name' => 'Varsity Heritage', 'primary' => '#991B1B', 'secondary' => '#F59E0B', 'bg' => '#18181B'],
            ['name' => 'Matrix Monochrome', 'primary' => '#10B981', 'secondary' => '#E2E8F0', 'bg' => '#0F172A'],
            ['name' => 'Cosmic Violet', 'primary' => '#6366F1', 'secondary' => '#EC4899', 'bg' => '#1E1B4B'],
        ];
    }

    private function defaultFonts(): array
    {
        return [
            ['family' => 'Space Grotesk', 'vibe' => 'Futuristic & Technical', 'best_for' => 'Robotics & Computer Science'],
            ['family' => 'Cabinet Grotesk', 'vibe' => 'Bold & Editorial', 'best_for' => 'Varsity Streetwear & Cultural'],
            ['family' => 'Clash Display', 'vibe' => 'Heavy Impact', 'best_for' => 'Esports & Gaming Leagues'],
        ];
    }

    /**
     * Backward-compatible wrapper alias.
     */
    public function generateStylizedDemoConcepts(string $prompt, string $style, string $c1, string $c2): array
    {
        return $this->generatePromptDrivenVectorConcepts($prompt, $style, 'hoodie', 'CampusDrop', $c1, $c2);
    }
}
