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
    protected ?string $lastGeminiError = null;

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
     * Generate 4 unique merchandise design artworks tailored to the user's prompt.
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

        $this->lastGeminiError = null;
        $images = [];
        $usedProvider = 'procedural';
        $providerMsg = '';

        $allowGemini = ($cfg['ai_provider'] === 'auto' || $cfg['ai_provider'] === 'gemini')
            && $cfg['gemini_enabled']
            && $cfg['gemini_key'] !== '';

        // 1. Live Google Gemini Image & Vector Generation (AI Studio + Vertex AI Express AQ. keys)
        if ($allowGemini) {
            $images = $this->generateViaGeminiImages($cfg, $enhancedPrompt, $prompt, $style, $primaryColor, $secondaryColor);
            if (!empty($images)) {
                $usedProvider = 'gemini_image';
                $providerMsg = 'Generated custom print artworks via Google Gemini (' . $cfg['gemini_image_model'] . ').';
            } else {
                $images = $this->generateViaGeminiSvg($cfg, $prompt, $style, $category, $theme, $primaryColor, $secondaryColor, $complexity);
                if (!empty($images)) {
                    $usedProvider = 'gemini_vector';
                    $providerMsg = 'Synthesized custom vector artworks via Google Gemini (' . $cfg['gemini_text_model'] . ').';
                }
            }
        }

        // 2. OpenAI DALL-E 3 if configured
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

        // 3. Prompt-Aware Multi-Composition Procedural Neural Vector Synthesizer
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
            if ($allowGemini) {
                $reason = $this->lastGeminiError ? " ({$this->lastGeminiError})" : '';
                $providerMsg = "Gemini fallback activated{$reason} — synthesized 4 bespoke prompt-tailored concepts.";
            } else {
                $providerMsg = 'Synthesized 4 prompt-tailored vector concepts (Add Gemini API Key in Admin Panel → API Settings for live Gemini image synthesis).';
            }
        } elseif (count($images) < 4) {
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
                'gemini_error' => $this->lastGeminiError,
            ],
        ]);

        return [
            'success' => true,
            'generation_id' => $generation->id,
            'enhanced_prompt' => $enhancedPrompt,
            'images' => $images,
            'remaining_credits' => $user->fresh()->aiCredit->balance ?? 0,
            'provider' => $usedProvider,
            'gemini_error' => $this->lastGeminiError,
            'message' => $providerMsg,
        ];
    }

    /**
     * Build ordered list of Gemini endpoints to try (Vertex AI Express for AQ. keys, AI Studio for AIza keys, with cross-fallback).
     */
    protected function geminiCandidateEndpoints(string $model, string $method, string $key): array
    {
        $vertex = "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:{$method}?key={$key}";
        $aiStudio = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:{$method}?key={$key}";

        if (str_starts_with($key, 'AQ.')) {
            return [
                ['type' => 'vertex_express', 'url' => $vertex],
                ['type' => 'ai_studio', 'url' => $aiStudio],
            ];
        }

        return [
            ['type' => 'ai_studio', 'url' => $aiStudio],
            ['type' => 'vertex_express', 'url' => $vertex],
        ];
    }

    /**
     * Generate raster artwork via Google Gemini image models across AI Studio & Vertex AI Express.
     */
    protected function generateViaGeminiImages(array $cfg, string $enhancedPrompt, string $rawPrompt, string $style, string $c1, string $c2): array
    {
        $key = $cfg['gemini_key'];
        $primaryModel = $cfg['gemini_image_model'] ?: 'gemini-2.5-flash-image';
        $urls = [];

        try {
            if (str_contains($primaryModel, 'imagen')) {
                foreach ($this->geminiCandidateEndpoints($primaryModel, 'predict', $key) as $ep) {
                    $res = Http::timeout(40)->post($ep['url'], [
                        'instances' => [[
                            'prompt' => "{$enhancedPrompt}. Flat isolated apparel graphic on clean solid background, high contrast print emblem.",
                        ]],
                        'parameters' => ['sampleCount' => 4, 'aspectRatio' => '1:1'],
                    ]);
                    if ($res->successful()) {
                        foreach ((array) $res->json('predictions', []) as $i => $pred) {
                            $b64 = $pred['bytesBase64Encoded'] ?? null;
                            if ($b64) {
                                $urls[] = $this->storeGeneratedAsset(base64_decode($b64), 'png', $rawPrompt . '_im_' . $i);
                            }
                        }
                        if (!empty($urls)) {
                            return array_values(array_filter($urls));
                        }
                    } else {
                        $this->recordGeminiHttpError($primaryModel, $res->status(), $res->json('error.message') ?? $res->body());
                    }
                }
            }

            $modelsToTry = array_values(array_unique([$primaryModel, 'gemini-2.0-flash-exp-image-generation']));
            $angles = [
                'Concept 1: Bold centered mascot illustration emblem, rich vector shading.',
                'Concept 2: Neo-futuristic streetwear graphic poster artwork with geometric framing.',
                'Concept 3: Vintage heritage club crest badge with balanced symmetry.',
                'Concept 4: High-contrast cyber kinetic typographic & icon artwork.',
            ];

            foreach ($modelsToTry as $model) {
                if (str_contains($model, 'imagen')) {
                    continue;
                }
                foreach ($this->geminiCandidateEndpoints($model, 'generateContent', $key) as $ep) {
                    $responses = Http::pool(function ($pool) use ($ep, $enhancedPrompt, $style, $c1, $c2, $angles) {
                        $reqs = [];
                        foreach ($angles as $idx => $variantNote) {
                            $reqs[$idx] = $pool->as((string) $idx)->timeout(30)->post($ep['url'], [
                                'contents' => [[
                                    'role' => 'user',
                                    'parts' => [[
                                        'text' => "Create a standalone isolated apparel print graphic on pure dark #0B0F19 background (no t-shirt mockup). Prompt: {$enhancedPrompt}. Aesthetic: {$style}. Colors: {$c1}, {$c2}. {$variantNote}",
                                    ]],
                                ]],
                                'generationConfig' => [
                                    'responseModalities' => ['IMAGE', 'TEXT'],
                                ],
                            ]);
                        }
                        return $reqs;
                    });

                    foreach ($responses as $idx => $res) {
                        if ($res instanceof \Illuminate\Http\Client\Response) {
                            if ($res->successful()) {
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
                            } else {
                                $this->recordGeminiHttpError($model, $res->status(), $res->json('error.message') ?? $res->body());
                            }
                        } elseif ($res instanceof \Throwable) {
                            $this->recordGeminiHttpError($model, 0, $res->getMessage());
                        }
                    }

                    if (!empty($urls)) {
                        return array_values(array_filter($urls));
                    }
                }
            }
        } catch (\Throwable $e) {
            $this->recordGeminiHttpError($primaryModel, 0, $e->getMessage());
        }

        return array_values(array_filter($urls));
    }

    /**
     * Synthesize 4 truly custom subject-specific vector SVG artworks via Gemini Text/Reasoning models.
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
        $primaryTextModel = $cfg['gemini_text_model'] ?: 'gemini-2.5-flash';
        $modelsToTry = array_values(array_unique([$primaryTextModel, 'gemini-2.0-flash']));
        $urls = [];

        $sysPrompt = <<<PROMPT
You are a senior vector apparel illustrator. Create 4 visually completely DIFFERENT, intricate SVG artworks strictly illustrating this subject: "{$prompt}".
Context: Garment={$category}, Style={$style}, Theme={$theme}, Detail={$complexity}, Colors={$c1} and {$c2}.
Rules:
- Draw genuine recognizable illustrated vector artwork specifically matching "{$prompt}" (e.g. cyber skull, roaring dragon, nebula astronaut, mechanical lion, circuit owl, vintage crest, etc.) — NOT generic geometric boxes.
- Make all 4 concepts structurally different (1: centerpiece mascot, 2: poster badge, 3: circular emblem with textPath, 4: minimalist line-art / neon cyber icon).
- Each SVG MUST use xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800".
- Wrap each SVG strictly like:
===SVG_1===
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">...</svg>
===SVG_END===
Do not include <script> tags or external image URLs.
PROMPT;

        foreach ($modelsToTry as $model) {
            foreach ($this->geminiCandidateEndpoints($model, 'generateContent', $key) as $ep) {
                try {
                    $genCfg = [
                        'temperature' => 1.0,
                        'maxOutputTokens' => 8192,
                    ];
                    if (str_contains($model, '2.5')) {
                        $genCfg['thinkingConfig'] = ['thinkingBudget' => 0];
                    }

                    $res = Http::timeout(32)->post($ep['url'], [
                        'contents' => [['role' => 'user', 'parts' => [['text' => $sysPrompt]]]],
                        'generationConfig' => $genCfg,
                    ]);

                    if (!$res->successful()) {
                        $this->recordGeminiHttpError($model, $res->status(), $res->json('error.message') ?? $res->body());
                        continue;
                    }

                    $rawText = '';
                    foreach ((array) $res->json('candidates.0.content.parts', []) as $p) {
                        if (!empty($p['text'])) {
                            $rawText .= "\n" . $p['text'];
                        }
                    }

                    if (preg_match_all('/<svg\b[^>]*>[\s\S]*?<\/svg>/i', $rawText, $matches) && !empty($matches[0])) {
                        foreach (array_slice($matches[0], 0, 4) as $idx => $rawSvg) {
                            $urls[] = $this->storeGeneratedAsset($this->sanitizeSvg($rawSvg), 'svg', $prompt . '_gsvg_' . $idx);
                        }
                        if (!empty($urls)) {
                            return array_values(array_filter($urls));
                        }
                    }
                } catch (\Throwable $e) {
                    $this->recordGeminiHttpError($model, 0, $e->getMessage());
                }
            }
        }

        return array_values(array_filter($urls));
    }

    protected function recordGeminiHttpError(string $model, int $status, string $detail): void
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($detail)) ?? '');
        $short = Str::limit($clean, 140);
        $this->lastGeminiError = $status > 0 ? "{$model} HTTP {$status}: {$short}" : "{$model}: {$short}";
        Log::warning('Gemini API request issue: ' . $this->lastGeminiError);
    }

    /**
     * Prompt-Aware Multi-Composition Neural Vector Synthesizer:
     * Uses prompt semantics + deterministic seed to pick unique motifs, color harmonies,
     * and 4 distinct layout compositions out of 8 visual layout families.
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
        $subline = htmlspecialchars(Str::limit(strtoupper($tokens['subline'] ?: $theme), 28, ''), ENT_QUOTES, 'UTF-8');
        $catTag = htmlspecialchars(strtoupper($category), ENT_QUOTES, 'UTF-8');
        $styleTag = htmlspecialchars(strtoupper(Str::before($style, '/')), ENT_QUOTES, 'UTF-8');

        $hashSeed = abs(crc32(strtolower(trim($prompt) . '|' . $style . '|' . $category . '|' . $c1 . '|' . $c2)));
        $runSalt = abs(crc32(microtime(true) . random_bytes(4)));
        $detailCount = match ($complexity) {
            'Simple / Clean' => 1,
            'High / Intricate' => 3,
            default => 2,
        };

        // Pick 4 distinct layout styles ordered uniquely per prompt
        $allLayouts = ['shield_crest', 'neo_poster', 'circular_seal', 'editorial_stack', 'cyber_hud', 'synthwave_horizon', 'ribbon_wings', 'neon_diamond'];
        $offset = $hashSeed % count($allLayouts);
        $chosenLayouts = [];
        for ($i = 0; $i < 4; $i++) {
            $chosenLayouts[] = $allLayouts[($offset + $i * 2 + ($runSalt % 2)) % count($allLayouts)];
        }

        // Semantic secondary accent boost so different subjects get distinct chromatic energy
        [$palA, $palB, $palGold] = $this->motifPaletteBoost($motif, $c1, $c2, $hashSeed);

        $svgs = [];
        foreach ($chosenLayouts as $idx => $layout) {
            $uid = substr(md5($prompt . $idx . microtime(true)), 0, 7);
            $varPaletteA = $idx % 2 === 0 ? $palA : $palB;
            $varPaletteB = $idx % 2 === 0 ? $palB : $palGold;
            $motifSvg = $this->renderMotifVector($motif, $varPaletteA, $varPaletteB, $detailCount, $idx + ($hashSeed % 3));
            $svgs[] = $this->composeLayoutSvg($layout, $uid, $motifSvg, $headline, $subline, $catTag, $styleTag, $varPaletteA, $varPaletteB, $palGold);
        }

        return array_map(
            fn ($svg, $idx) => $this->storeGeneratedAsset($svg, 'svg', $prompt . '_proc_' . $idx),
            $svgs,
            array_keys($svgs)
        );
    }

    protected function motifPaletteBoost(string $motif, string $c1, string $c2, int $seed): array
    {
        $gold = '#FBBF24';
        return match ($motif) {
            'cosmos' => [$c1, '#38BDF8', '#FDE047'],
            'winged_beast', 'apex_predator', 'samurai_sword' => [$c1, '#F59E0B', '#F43F5E'],
            'nature_wave' => ['#059669', '#38BDF8', '#FDE047'],
            'science_med' => ['#0EA5E9', '#10B981', '#A78BFA'],
            'cyber_robot', 'coding_dev' => [$c1, '#22D3EE', '#A855F7'],
            'music_arts', 'camera_film' => ['#EC4899', '#8B5CF6', '#FBBF24'],
            'football_cricket', 'championship' => [$c1, '#F59E0B', '#38BDF8'],
            default => $seed % 2 === 0 ? [$c1, $c2, $gold] : [$c2, $c1, '#38BDF8'],
        };
    }

    protected function composeLayoutSvg(
        string $layout,
        string $uid,
        string $motifSvg,
        string $headline,
        string $subline,
        string $catTag,
        string $styleTag,
        string $c1,
        string $c2,
        string $c3
    ): string {
        return match ($layout) {
            'editorial_stack' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs><linearGradient id="es_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$c1}"/><stop offset="100%" stop-color="{$c2}"/></linearGradient></defs>
  <rect x="65" y="65" width="670" height="670" rx="44" fill="#080D1A" stroke="url(#es_{$uid})" stroke-width="8"/>
  <text x="400" y="250" font-family="'Impact', Arial, sans-serif" font-size="112" font-weight="900" fill="{$c1}" opacity="0.20" text-anchor="middle" letter-spacing="6">{$headline}</text>
  <text x="400" y="385" font-family="'Impact', Arial, sans-serif" font-size="112" font-weight="900" fill="{$c2}" opacity="0.16" text-anchor="middle" letter-spacing="6">{$headline}</text>
  <g transform="translate(400 325) scale(1.22)">{$motifSvg}</g>
  <rect x="130" y="540" width="540" height="72" rx="12" fill="url(#es_{$uid})"/>
  <text x="400" y="588" font-family="'Space Grotesk', Arial, sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">{$headline}</text>
  <text x="400" y="660" font-family="monospace" font-size="17" font-weight="700" fill="{$c3}" text-anchor="middle" letter-spacing="4">{$subline} // {$styleTag}</text>
</svg>
SVG,
            'cyber_hud' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="hud_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$c2}"/><stop offset="100%" stop-color="{$c1}"/></linearGradient>
    <pattern id="grid_{$uid}" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="{$c2}" stroke-width="1" opacity="0.18"/></pattern>
  </defs>
  <rect x="70" y="70" width="660" height="660" rx="28" fill="#060A14" stroke="{$c2}" stroke-width="3"/>
  <rect x="70" y="70" width="660" height="660" rx="28" fill="url(#grid_{$uid})"/>
  <path d="M110,160 V110 H160 M640,110 H690 V160 M110,640 V690 H160 M640,690 H690 V640" fill="none" stroke="{$c3}" stroke-width="6" stroke-linecap="round"/>
  <circle cx="400" cy="340" r="190" fill="none" stroke="url(#hud_{$uid})" stroke-width="4" stroke-dasharray="18 8 4 8"/>
  <g transform="translate(400 340) scale(1.12)">{$motifSvg}</g>
  <text x="400" y="605" font-family="'Courier New', monospace" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">[ {$headline} ]</text>
  <text x="400" y="646" font-family="monospace" font-size="15" font-weight="700" fill="{$c2}" text-anchor="middle" letter-spacing="4">SYS.{$catTag} // {$subline}</text>
</svg>
SVG,
            'synthwave_horizon' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs><linearGradient id="sw_{$uid}" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="{$c3}"/><stop offset="55%" stop-color="{$c1}"/><stop offset="100%" stop-color="{$c2}"/></linearGradient></defs>
  <circle cx="400" cy="360" r="245" fill="url(#sw_{$uid})"/>
  <rect x="135" y="345" width="530" height="12" fill="#070B14"/><rect x="135" y="382" width="530" height="18" fill="#070B14"/><rect x="135" y="425" width="530" height="24" fill="#070B14"/><rect x="135" y="472" width="530" height="32" fill="#070B14"/>
  <g transform="translate(400 330) scale(1.12)">{$motifSvg}</g>
  <text x="400" y="595" font-family="'Impact', Arial, sans-serif" font-size="48" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">{$headline}</text>
  <text x="400" y="640" font-family="monospace" font-size="18" font-weight="800" fill="{$c2}" text-anchor="middle" letter-spacing="5">{$subline}</text>
</svg>
SVG,
            'ribbon_wings' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs><linearGradient id="rw_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$c1}"/><stop offset="100%" stop-color="{$c2}"/></linearGradient></defs>
  <circle cx="400" cy="340" r="225" fill="#0B1120" stroke="url(#rw_{$uid})" stroke-width="10"/>
  <path d="M165,260 C120,330 140,420 205,465 M635,260 C680,330 660,420 595,465" fill="none" stroke="{$c3}" stroke-width="10" stroke-linecap="round"/>
  <g transform="translate(400 330) scale(1.12)">{$motifSvg}</g>
  <polygon points="110,520 690,520 650,605 150,605" fill="url(#rw_{$uid})" stroke="#FFFFFF" stroke-width="3"/>
  <text x="400" y="576" font-family="'Space Grotesk', Arial, sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">{$headline}</text>
  <text x="400" y="648" font-family="Arial, sans-serif" font-size="18" font-weight="800" fill="{$c3}" text-anchor="middle" letter-spacing="4">{$subline}</text>
</svg>
SVG,
            'neo_poster' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="np_{$uid}" x1="0%" y1="100%" x2="100%" y2="0%"><stop offset="0%" stop-color="{$c2}"/><stop offset="100%" stop-color="{$c1}"/></linearGradient>
    <clipPath id="cp_{$uid}"><rect x="115" y="95" width="570" height="610" rx="34"/></clipPath>
  </defs>
  <g clip-path="url(#cp_{$uid})">
    <rect x="115" y="95" width="570" height="610" fill="#090E1B"/>
    <polygon points="115,95 685,95 685,355 115,465" fill="url(#np_{$uid})" opacity="0.25"/>
    <line x1="115" y1="470" x2="685" y2="345" stroke="{$c2}" stroke-width="6"/>
  </g>
  <rect x="115" y="95" width="570" height="610" rx="34" fill="none" stroke="url(#np_{$uid})" stroke-width="8"/>
  <text x="155" y="152" font-family="monospace" font-weight="900" font-size="18" fill="{$c2}" letter-spacing="5">// {$styleTag}</text>
  <g transform="translate(400 325) scale(1.12)">{$motifSvg}</g>
  <text x="400" y="575" font-family="'Impact', Arial, sans-serif" font-weight="900" font-size="44" fill="#FFFFFF" text-anchor="middle" letter-spacing="4">{$headline}</text>
  <rect x="230" y="610" width="340" height="34" rx="17" fill="{$c1}"/>
  <text x="400" y="633" font-family="Arial, sans-serif" font-weight="800" font-size="14" fill="#FFFFFF" text-anchor="middle" letter-spacing="3">{$subline}</text>
</svg>
SVG,
            'circular_seal' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="cs_{$uid}" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="{$c1}"/><stop offset="100%" stop-color="{$c2}"/></linearGradient>
    <path id="at_{$uid}" d="M 155,400 A 245,245 0 0,1 645,400" fill="none"/>
    <path id="ab_{$uid}" d="M 175,430 A 235,235 0 0,0 625,430" fill="none"/>
  </defs>
  <circle cx="400" cy="400" r="332" fill="#0B0F1A" stroke="url(#cs_{$uid})" stroke-width="14"/>
  <circle cx="400" cy="400" r="296" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="6 6" opacity="0.7"/>
  <circle cx="400" cy="400" r="196" fill="url(#cs_{$uid})" opacity="0.15" stroke="{$c2}" stroke-width="3"/>
  <text font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="28" fill="#FFFFFF" letter-spacing="7"><textPath href="#at_{$uid}" startOffset="50%" text-anchor="middle">★ {$headline} ★</textPath></text>
  <text font-family="'Space Grotesk', Arial, sans-serif" font-weight="800" font-size="19" fill="{$c2}" letter-spacing="5"><textPath href="#ab_{$uid}" startOffset="50%" text-anchor="middle">{$subline}</textPath></text>
  <g transform="translate(400 398) scale(0.98)">{$motifSvg}</g>
</svg>
SVG,
            'neon_diamond' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs><linearGradient id="nd_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$c2}"/><stop offset="100%" stop-color="{$c1}"/></linearGradient></defs>
  <polygon points="400,70 710,400 400,730 90,400" fill="#070B14" stroke="url(#nd_{$uid})" stroke-width="10"/>
  <polygon points="400,115 665,400 400,685 135,400" fill="none" stroke="{$c1}" stroke-width="3" stroke-dasharray="16 8"/>
  <circle cx="400" cy="345" r="145" fill="url(#nd_{$uid})" opacity="0.22"/>
  <g transform="translate(400 335) scale(1.06)">{$motifSvg}</g>
  <text x="400" y="545" font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="34" fill="#FFFFFF" text-anchor="middle" letter-spacing="5">{$headline}</text>
  <text x="400" y="588" font-family="monospace" font-weight="800" font-size="15" fill="{$c2}" text-anchor="middle" letter-spacing="4">{$catTag} // {$subline}</text>
</svg>
SVG,
            default => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs><linearGradient id="sc_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$c1}"/><stop offset="100%" stop-color="{$c2}"/></linearGradient></defs>
  <polygon points="400,68 686,188 648,546 400,718 152,546 114,188" fill="#0B1120" stroke="url(#sc_{$uid})" stroke-width="11"/>
  <polygon points="400,104 648,208 616,522 400,676 184,522 152,208" fill="none" stroke="{$c2}" stroke-width="2.5" stroke-dasharray="14 8" opacity="0.65"/>
  <g transform="translate(400 330) scale(1.08)">{$motifSvg}</g>
  <rect x="175" y="512" width="450" height="62" rx="14" fill="url(#sc_{$uid})" stroke="#FFFFFF" stroke-width="2.5"/>
  <text x="400" y="553" font-family="'Space Grotesk', Arial, sans-serif" font-weight="900" font-size="30" fill="#FFFFFF" text-anchor="middle" letter-spacing="4">{$headline}</text>
  <text x="400" y="612" font-family="monospace" font-weight="700" font-size="16" fill="{$c2}" text-anchor="middle" letter-spacing="4">{$subline} • {$catTag}</text>
</svg>
SVG,
        };
    }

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
        if (preg_match('/dragon|phoenix|eagle|hawk|falcon|owl|wing|griffin|griffon|bird/', $lower)) return 'winged_beast';
        if (preg_match('/lion|tiger|panther|wolf|wildcat|bear|shark|cobra|viper|beast|skull/', $lower)) return 'apex_predator';
        if (preg_match('/samurai|sword|katana|ninja|warrior|knight/', $lower)) return 'samurai_sword';
        if (preg_match('/space|astro|galaxy|nebula|cosmos|star|planet|moon|rocket|orbit|solar|universe/', $lower)) return 'cosmos';
        if (preg_match('/\bai\b|artificial|neural|brain|robot|cyber|mecha|future/', $lower)) return 'cyber_robot';
        if (preg_match('/code|coding|program|acm|icpc|dev|software|tech|circuit|chip|hack|binary|matrix|web/', $lower)) return 'coding_dev';
        if (preg_match('/football|soccer|cricket|goal|jersey|stadium|sport|match|league/', $lower)) return 'football_cricket';
        if (preg_match('/mountain|wave|ocean|sea|tree|forest|leaf|nature|earth|river|peak|travel|sunset/', $lower)) return 'nature_wave';
        if (preg_match('/dna|bio|pharma|med|chem|atom|molecule|lab|science|health|medical/', $lower)) return 'science_med';
        if (preg_match('/camera|film|movie|cinema|photo|lens/', $lower)) return 'camera_film';
        if (preg_match('/music|debate|mic|sound|art|guitar|band|concert|dj/', $lower)) return 'music_arts';
        if (preg_match('/car|race|racing|moto|bike|turbo|speed/', $lower)) return 'car_racing';
        if (preg_match('/coffee|cafe|tea|cup|latte/', $lower)) return 'cafe_coffee';
        if (preg_match('/fire|flame|thunder|lightning|volt|spark|storm/', $lower)) return 'flame_lightning';
        if (preg_match('/crown|king|queen|royal|trophy|champion|cup|win/', $lower)) return 'championship';
        if (preg_match('/heart|love|care|charity|blood|volunteer/', $lower)) return 'heart_care';
        if (preg_match('/book|library|study|convocation|grad|edu|academic/', $lower)) return 'book_academic';
        return 'varsity_crest';
    }

    protected function extractPromptTokens(string $prompt): array
    {
        $stop = ['a', 'an', 'the', 'for', 'with', 'and', 'or', 'of', 'in', 'on', 'to', 'bold', 'typography', 'design', 'logo', 'mascot', 'shirt', 'hoodie', 'jersey', 'tshirt', 'merch', 'merchandise', 'glowing', 'print', 'modern', 'official', 'related', 'image', 'create', 'kore', 'daw', 'make', 'generate', 'new'];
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
        $rings = $detailCount >= 2 ? "<circle cx='0' cy='0' r='134' fill='none' stroke='{$c2}' stroke-width='2.5' stroke-dasharray='10 6' opacity='0.52'/>" : '';
        $aura = $detailCount >= 3 ? "<circle cx='0' cy='0' r='156' fill='none' stroke='{$c1}' stroke-width='1.8' opacity='0.34'/>" : '';
        $v = $variant % 3;

        return $rings . $aura . match ($motif) {
            'winged_beast' => $v === 0
                ? "<polygon points='0,-98 30,-30 120,-62 66,4 102,42 20,28 0,94 -20,28 -102,42 -66,4 -120,-62 -30,-30' fill='{$c1}' stroke='{$c2}' stroke-width='5'/><circle cx='0' cy='-18' r='16' fill='#FFFFFF'/>"
                : ($v === 1
                    ? "<path d='M0,-95 C38,-55 112,-65 128,-18 C92,-2 68,26 42,68 L0,36 L-42,68 C-68,26 -92,-2 -128,-18 C-112,-65 -38,-55 0,-95 Z' fill='{$c2}' stroke='#FFFFFF' stroke-width='4'/><polygon points='0,-55 18,-10 0,18 -18,-10' fill='{$c1}'/>"
                    : "<path d='M-110,-20 C-70,-85 -15,-70 0,-30 C15,-70 70,-85 110,-20 C85,20 45,55 0,92 C-45,55 -85,20 -110,-20 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><circle cx='0' cy='-6' r='22' fill='{$c2}'/>"),
            'apex_predator' => $v === 0
                ? "<polygon points='0,-95 72,-54 96,22 48,88 0,64 -48,88 -96,22 -72,-54' fill='{$c1}' stroke='{$c2}' stroke-width='6'/><polygon points='-42,-16 -14,-4 -32,18' fill='#FFFFFF'/><polygon points='42,-16 14,-4 32,18' fill='#FFFFFF'/><path d='M-28,42 L0,24 L28,42 L14,68 L-14,68 Z' fill='{$c2}'/>"
                : "<path d='M-75,-85 L-38,-48 L0,-76 L38,-48 L75,-85 L88,18 L0,96 L-88,18 Z' fill='{$c2}' stroke='#FFFFFF' stroke-width='5'/><polygon points='-36,-10 -12,6 -28,24' fill='#090E1B'/><polygon points='36,-10 12,6 28,24' fill='#090E1B'/>",
            'samurai_sword' => "<line x1='-85' y1='85' x2='85' y2='-85' stroke='#FFFFFF' stroke-width='12' stroke-linecap='round'/><line x1='85' y1='85' x2='-85' y2='-85' stroke='{$c2}' stroke-width='12' stroke-linecap='round'/><polygon points='0,-70 55,-15 40,65 -40,65 -55,-15' fill='{$c1}' stroke='#FFFFFF' stroke-width='4'/>",
            'cosmos' => $v === 0
                ? "<circle cx='0' cy='0' r='62' fill='{$c1}' stroke='{$c2}' stroke-width='5'/><ellipse cx='0' cy='0' rx='124' ry='36' transform='rotate(-24)' fill='none' stroke='#FFFFFF' stroke-width='5'/><circle cx='88' cy='-46' r='14' fill='{$c2}'/>"
                : "<path d='M0,-102 C36,-52 38,15 24,56 H-24 C-38,15 -36,-52 0,-102 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><circle cx='0' cy='-22' r='16' fill='{$c2}'/><polygon points='-24,35 -54,75 -20,58' fill='{$c2}'/><polygon points='24,35 54,75 20,58' fill='{$c2}'/><polygon points='-12,58 0,104 12,58' fill='#FBBF24'/>",
            'cyber_robot' => $v === 0
                ? "<circle cx='0' cy='0' r='78' fill='#090E1B' stroke='{$c2}' stroke-width='6'/><circle cx='-48' cy='-44' r='14' fill='{$c1}'/><circle cx='48' cy='-44' r='14' fill='{$c1}'/><circle cx='0' cy='54' r='14' fill='{$c1}'/><line x1='-48' y1='-44' x2='48' y2='-44' stroke='#FFFFFF' stroke-width='4'/><line x1='-48' y1='-44' x2='0' y2='54' stroke='#FFFFFF' stroke-width='4'/><line x1='48' y1='-44' x2='0' y2='54' stroke='#FFFFFF' stroke-width='4'/><circle cx='0' cy='0' r='20' fill='{$c2}'/>"
                : ($v === 1
                    ? "<polygon points='0,-92 78,-42 64,62 0,94 -64,62 -78,-42' fill='#0F172A' stroke='{$c1}' stroke-width='7'/><path d='M-50,-16 H50 L36,20 H-36 Z' fill='{$c2}'/><circle cx='-20' cy='2' r='7' fill='#090E1B'/><circle cx='20' cy='2' r='7' fill='#090E1B'/>"
                    : "<rect x='-70' y='-70' width='140' height='140' rx='24' fill='#090E1B' stroke='{$c2}' stroke-width='7'/><path d='M-96,-32 H-70 M-96,0 H-70 M-96,32 H-70 M70,-32 H96 M70,0 H96 M70,32 H96' stroke='{$c1}' stroke-width='6'/><text x='0' y='16' font-family='monospace' font-size='48' font-weight='900' fill='#FFFFFF' text-anchor='middle'>AI</text>"),
            'coding_dev' => "<rect x='-88' y='-64' width='176' height='128' rx='16' fill='#090E1B' stroke='{$c2}' stroke-width='6'/><circle cx='-60' cy='-38' r='6' fill='#F43F5E'/><circle cx='-40' cy='-38' r='6' fill='#FBBF24'/><circle cx='-20' cy='-38' r='6' fill='#10B981'/><path d='M-46,4 L-22,22 L-46,40 M46,4 L22,22 L46,40 M8,-4 L-8,46' fill='none' stroke='{$c1}' stroke-width='8' stroke-linecap='round' stroke-linejoin='round'/>",
            'football_cricket' => "<circle cx='0' cy='0' r='76' fill='#FFFFFF' stroke='{$c1}' stroke-width='8'/><polygon points='0,-34 32,-10 20,28 -20,28 -32,-10' fill='{$c1}'/><line x1='0' y1='-34' x2='0' y2='-72' stroke='{$c1}' stroke-width='5'/><line x1='32' y1='-10' x2='68' y2='-22' stroke='{$c1}' stroke-width='5'/><line x1='-32' y1='-10' x2='-68' y2='-22' stroke='{$c1}' stroke-width='5'/>",
            'nature_wave' => "<polygon points='-105,46 -32,-68 22,12 58,-38 110,46' fill='{$c1}' stroke='#FFFFFF' stroke-width='5' stroke-linejoin='round'/><path d='M-112,72 Q-56,42 0,72 T112,72' fill='none' stroke='{$c2}' stroke-width='10' stroke-linecap='round'/><circle cx='-62' cy='-62' r='22' fill='#FBBF24'/>",
            'science_med' => "<ellipse cx='0' cy='0' rx='108' ry='40' transform='rotate(35)' fill='none' stroke='{$c1}' stroke-width='6'/><ellipse cx='0' cy='0' rx='108' ry='40' transform='rotate(-35)' fill='none' stroke='{$c2}' stroke-width='6'/><circle cx='0' cy='0' r='22' fill='{$c2}' stroke='#FFFFFF' stroke-width='4'/>",
            'camera_film' => "<rect x='-86' y='-56' width='172' height='116' rx='18' fill='#090E1B' stroke='{$c2}' stroke-width='6'/><circle cx='0' cy='4' r='36' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><circle cx='0' cy='4' r='14' fill='#090E1B'/><rect x='-34' y='-78' width='68' height='22' rx='6' fill='{$c2}'/>",
            'music_arts' => "<path d='M-32,44 L-32,-62 L58,-84 L58,28' fill='none' stroke='{$c2}' stroke-width='12' stroke-linecap='round' stroke-linejoin='round'/><circle cx='-50' cy='46' r='24' fill='{$c1}' stroke='#FFFFFF' stroke-width='4'/><circle cx='40' cy='28' r='24' fill='{$c1}' stroke='#FFFFFF' stroke-width='4'/>",
            'car_racing' => "<path d='M-96,24 L-70,-32 H46 L94,24 V52 H-96 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><circle cx='-54' cy='52' r='24' fill='#090E1B' stroke='{$c2}' stroke-width='6'/><circle cx='54' cy='52' r='24' fill='#090E1B' stroke='{$c2}' stroke-width='6'/>",
            'cafe_coffee' => "<path d='M-56,-20 H56 L42,66 H-42 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><path d='M54,-8 C86,-8 86,38 48,38' fill='none' stroke='{$c2}' stroke-width='9'/><path d='M-22,-42 C-30,-62 -10,-72 -18,-92 M18,-42 C10,-62 30,-72 22,-92' fill='none' stroke='{$c2}' stroke-width='6' stroke-linecap='round'/>",
            'flame_lightning' => "<polygon points='14,-98 -56,6 -6,6 -28,98 62,-12 10,-12' fill='{$c2}' stroke='#FFFFFF' stroke-width='5' stroke-linejoin='round'/>",
            'championship' => "<path d='M-62,-72 H62 L44,18 C40,56 16,74 0,74 C-16,74 -40,56 -44,18 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><path d='M-62,-56 C-102,-56 -102,4 -52,12 M62,-56 C102,-56 102,4 52,12' fill='none' stroke='{$c2}' stroke-width='9' stroke-linecap='round'/><rect x='-18' y='74' width='36' height='26' fill='{$c2}'/><rect x='-48' y='96' width='96' height='18' rx='6' fill='#FFFFFF'/>",
            'heart_care' => "<path d='M0,78 C-82,22 -96,-38 -52,-68 C-24,-86 0,-54 0,-36 C0,-54 24,-86 52,-68 C96,-38 82,22 0,78 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/>",
            'book_academic' => "<path d='M0,-44 C-32,-68 -74,-62 -92,-46 V48 C-74,34 -32,28 0,52 C32,28 74,34 92,48 V-46 C74,-62 32,-68 0,-44 Z' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><line x1='0' y1='-44' x2='0' y2='52' stroke='{$c2}' stroke-width='5'/>",
            default => $v === 0
                ? "<polygon points='0,-92 78,-36 52,66 -52,66 -78,-36' fill='{$c1}' stroke='{$c2}' stroke-width='6'/><path d='M-36,-10 L0,-56 L36,-10 L20,38 L-20,38 Z' fill='#FFFFFF' opacity='0.92'/>"
                : "<circle cx='0' cy='0' r='74' fill='{$c1}' stroke='#FFFFFF' stroke-width='5'/><polygon points='0,-54 15,-14 58,-14 23,12 36,52 0,28 -36,52 -23,12 -58,-14 -15,-14' fill='{$c2}'/>",
        };
    }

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

    public function getAiAssistantAdvice(string $clubName, string $theme, string $category): array
    {
        $cfg = $this->getEngineConfig();
        if (($cfg['ai_provider'] === 'auto' || $cfg['ai_provider'] === 'gemini') && $cfg['gemini_enabled'] && $cfg['gemini_key'] !== '') {
            foreach ($this->geminiCandidateEndpoints($cfg['gemini_text_model'], 'generateContent', $cfg['gemini_key']) as $ep) {
                try {
                    $prompt = "Suggest 4 punchy short campus merch slogans and 2 hex color palettes for '{$clubName}' (Theme: '{$theme}', Garment: '{$category}'). Return valid JSON: {\"slogans\": [\"...\"], \"palettes\": [{\"name\": \"...\", \"primary\": \"#...\", \"secondary\": \"#...\", \"bg\": \"#0B0F17\"}], \"placement_tip\": \"...\"}.";
                    $res = Http::timeout(15)->post($ep['url'], [
                        'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                        'generationConfig' => ['responseMimeType' => 'application/json'],
                    ]);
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

    public function generateStylizedDemoConcepts(string $prompt, string $style, string $c1, string $c2): array
    {
        return $this->generatePromptDrivenVectorConcepts($prompt, $style, 'hoodie', 'CampusDrop', $c1, $c2);
    }
}
