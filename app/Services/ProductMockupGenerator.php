<?php

namespace App\Services;

use Illuminate\Support\Str;

class ProductMockupGenerator
{
    /**
     * Return the default local product image path for a given garment model type.
     */
    public static function defaultImagePath(?string $modelType): string
    {
        $type = self::normalizeType($modelType);
        return "/images/products/{$type}.svg";
    }

    public static function normalizeType(?string $modelType): string
    {
        return match (strtolower((string) $modelType)) {
            'hoodie', 'sweatshirt' => 'hoodie',
            'tshirt', 'tee' => 'tshirt',
            'jersey' => 'jersey',
            'cap', 'snapback' => 'cap',
            'tote', 'bag' => 'tote',
            default => 'tshirt',
        };
    }

    /**
     * Generate a clean composite SVG mockup combining garment silhouette, color, artwork, and custom text.
     */
    public static function buildSvg(string $modelType, string $view = 'front', array $config = []): string
    {
        $type = self::normalizeType($modelType);
        $color = $config['garment_color'] ?? '#0F172A';
        $accent = $config['accent_color'] ?? '#7C3AED';
        $artwork = $view === 'back' ? ($config['back_artwork'] ?? null) : ($config['front_artwork'] ?? null);
        $scale = (float) ($view === 'back' ? ($config['back_scale'] ?? 100) : ($config['front_scale'] ?? 100));
        $offsetX = (float) ($view === 'back' ? ($config['back_x'] ?? 0) : ($config['front_x'] ?? 0));
        $offsetY = (float) ($view === 'back' ? ($config['back_y'] ?? 0) : ($config['front_y'] ?? 0));
        $text = (string) ($view === 'back' ? ($config['back_text'] ?? '') : ($config['front_text'] ?? ''));
        $textFont = (string) ($view === 'back' ? ($config['back_text_font'] ?? 'Space Grotesk') : ($config['front_text_font'] ?? 'Space Grotesk'));
        $textSize = (int) ($view === 'back' ? ($config['back_text_size'] ?? 28) : ($config['front_text_size'] ?? 22));
        $textColor = (string) ($view === 'back' ? ($config['back_text_color'] ?? '#FFFFFF') : ($config['front_text_color'] ?? '#FFFFFF'));
        $textY = (float) ($view === 'back' ? ($config['back_text_y'] ?? -75) : ($config['front_text_y'] ?? -65));

        $c = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');
        $acc = htmlspecialchars($accent, ENT_QUOTES, 'UTF-8');

        $silhouette = self::garmentSilhouette($type, $view, $c, $acc);

        // Embed uploaded artwork cleanly (inline file as base64 if local so standalone SVG works anywhere)
        $embeddedArtwork = self::inlineArtworkDataUri($artwork);
        $artworkMarkup = '';
        if ($embeddedArtwork) {
            $zone = self::artworkZone($type, $view);
            $baseW = $zone['w'] * max(0.25, min(1.8, $scale / 100));
            $baseH = $zone['h'] * max(0.25, min(1.8, $scale / 100));
            $x = $zone['cx'] + ($offsetX * 1.1) - ($baseW / 2);
            $y = $zone['cy'] + ($offsetY * 1.1) - ($baseH / 2);
            $href = htmlspecialchars($embeddedArtwork, ENT_QUOTES, 'UTF-8');
            $artworkMarkup = "<image href=\"{$href}\" x=\"{$x}\" y=\"{$y}\" width=\"{$baseW}\" height=\"{$baseH}\" preserveAspectRatio=\"xMidYMid meet\" />";
        }

        $textMarkup = '';
        if (trim($text) !== '') {
            $zone = self::artworkZone($type, $view);
            $ty = $zone['cy'] + ($textY * 1.15);
            $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            $safeFont = htmlspecialchars($textFont, ENT_QUOTES, 'UTF-8');
            $safeColor = htmlspecialchars($textColor, ENT_QUOTES, 'UTF-8');
            $fs = max(14, min(64, $textSize * 1.35));
            $textMarkup = "<text x=\"{$zone['cx']}\" y=\"{$ty}\" font-family=\"'{$safeFont}', 'Space Grotesk', sans-serif\" font-size=\"{$fs}\" font-weight=\"900\" fill=\"{$safeColor}\" text-anchor=\"middle\" letter-spacing=\"2\">{$safeText}</text>";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="620" height="680" viewBox="0 0 620 680" fill="none">
    <defs>
        <radialGradient id="studioStageGlow" cx="50%" cy="45%" r="55%">
            <stop offset="0%" stop-color="#7C3AED" stop-opacity="0.18"/>
            <stop offset="100%" stop-color="#0F172A" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="fabricSheen" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12"/>
            <stop offset="55%" stop-color="#000000" stop-opacity="0"/>
            <stop offset="100%" stop-color="#000000" stop-opacity="0.28"/>
        </linearGradient>
    </defs>
    <rect width="620" height="680" rx="32" fill="url(#studioStageGlow)"/>
    {$silhouette}
    {$artworkMarkup}
    {$textMarkup}
</svg>
SVG;
    }

    /**
     * Save generated front/back SVG mockup to public/uploads/products and return relative URL.
     */
    public static function saveGeneratedMockup(string $modelType, string $view, array $config = []): string
    {
        $uploadDir = public_path('uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $svg = self::buildSvg($modelType, $view, $config);
        $fileName = "{$view}_mockup_" . time() . '_' . Str::random(8) . '.svg';
        file_put_contents($uploadDir . '/' . $fileName, $svg);
        return '/uploads/products/' . $fileName;
    }

    /**
     * Ensure default static product images exist in public/images/products/.
     */
    public static function ensureDefaultProductImages(): void
    {
        $dir = public_path('images/products');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $presets = [
            'hoodie' => [
                'garment_color' => '#111827',
                'accent_color' => '#7C3AED',
                'front_text' => 'CAMPUSDROP',
                'front_text_size' => 18,
                'front_text_color' => '#E2E8F0',
                'front_text_y' => -30,
                'front_artwork' => TemplateCatalog::buildCrestSvg('shield', 'CD', '#4C1D95', '#38BDF8'),
                'front_scale' => 65,
                'front_y' => 25,
            ],
            'tshirt' => [
                'garment_color' => '#1E293B',
                'accent_color' => '#06B6D4',
                'front_text' => 'QUANTUM 220',
                'front_text_size' => 20,
                'front_text_color' => '#F8FAFC',
                'front_text_y' => -45,
                'front_artwork' => TemplateCatalog::buildCrestSvg('hex', '220', '#0F172A', '#06B6D4'),
                'front_scale' => 75,
                'front_y' => 30,
            ],
            'jersey' => [
                'garment_color' => '#0F172A',
                'accent_color' => '#06B6D4',
                'front_text' => 'APEX PRO',
                'front_text_size' => 22,
                'front_text_color' => '#FFFFFF',
                'front_text_y' => -35,
                'front_artwork' => TemplateCatalog::buildCrestSvg('bolt', 'APX', '#1D4ED8', '#22D3EE'),
                'front_scale' => 75,
                'front_y' => 35,
            ],
            'cap' => [
                'garment_color' => '#1E1B4B',
                'accent_color' => '#F59E0B',
                'front_artwork' => TemplateCatalog::buildCrestSvg('crown', 'CD', '#1E1B4B', '#F59E0B'),
                'front_scale' => 80,
                'front_y' => 10,
            ],
            'tote' => [
                'garment_color' => '#1E293B',
                'accent_color' => '#10B981',
                'front_text' => 'CAMPUS TOTE',
                'front_text_size' => 18,
                'front_text_color' => '#ECFDF5',
                'front_text_y' => 75,
                'front_artwork' => TemplateCatalog::buildCrestSvg('laurel', '16OZ', '#064E3B', '#34D399'),
                'front_scale' => 85,
                'front_y' => -15,
            ],
        ];

        foreach ($presets as $type => $cfg) {
            $svg = self::buildSvg($type, 'front', $cfg);
            file_put_contents($dir . "/{$type}.svg", $svg);
        }
    }

    private static function artworkZone(string $type, string $view): array
    {
        return match ($type) {
            'cap' => ['cx' => 310, 'cy' => $view === 'back' ? 275 : 285, 'w' => 150, 'h' => 130],
            'tote' => ['cx' => 310, 'cy' => 425, 'w' => 220, 'h' => 250],
            'hoodie' => ['cx' => 310, 'cy' => $view === 'back' ? 340 : 300, 'w' => 210, 'h' => 210],
            default => ['cx' => 310, 'cy' => 330, 'w' => 220, 'h' => 250],
        };
    }

    private static function inlineArtworkDataUri(?string $src): ?string
    {
        if (empty($src)) {
            return null;
        }
        if (str_starts_with($src, 'data:image')) {
            return $src;
        }

        $path = parse_url($src, PHP_URL_PATH) ?: $src;
        $pos = strpos($path, '/uploads/');
        if ($pos !== false) {
            $rel = substr($path, $pos);
            $full = public_path(ltrim($rel, '/'));
            if (is_file($full)) {
                $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                $mime = match ($ext) {
                    'jpg', 'jpeg' => 'image/jpeg',
                    'webp' => 'image/webp',
                    'svg' => 'image/svg+xml',
                    default => 'image/png',
                };
                return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
            }
        }

        return $src;
    }

    private static function garmentSilhouette(string $type, string $view, string $c, string $acc): string
    {
        return match ($type) {
            'jersey' => "<path fill=\"{$c}\" d=\"M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z\" stroke=\"#334155\" stroke-width=\"2.5\" />
                <path fill=\"url(#fabricSheen)\" d=\"M190,68 C225,95 270,118 310,122 C350,118 395,95 430,68 L578,140 C555,185 530,230 505,265 L445,230 L445,635 C445,645 435,650 420,650 L200,650 C185,650 175,645 175,635 L175,230 L115,265 C90,230 65,185 42,140 Z\" />
                <path d=\"M175,230 C195,260 200,320 200,650 L175,650 Z\" fill=\"rgba(0,0,0,0.28)\"/>
                <path d=\"M445,230 C425,260 420,320 420,650 L445,650 Z\" fill=\"rgba(0,0,0,0.28)\"/>
                <line x1=\"42\" y1=\"140\" x2=\"115\" y2=\"265\" stroke=\"{$acc}\" stroke-width=\"6\" stroke-linecap=\"round\" />
                <line x1=\"578\" y1=\"140\" x2=\"505\" y2=\"265\" stroke=\"{$acc}\" stroke-width=\"6\" stroke-linecap=\"round\" />"
                . ($view === 'back'
                    ? "<path d=\"M255,108 C280,128 340,128 365,108 C345,120 275,120 255,108 Z\" fill=\"#0B132B\" stroke=\"{$acc}\" stroke-width=\"2.5\" />"
                    : "<path d=\"M260,112 L360,112 L310,172 Z\" fill=\"#0B132B\" stroke=\"#64748B\" stroke-width=\"2.5\" /><path d=\"M264,112 L310,165 L356,112\" stroke=\"{$acc}\" stroke-width=\"4.5\" fill=\"none\" stroke-linecap=\"round\" />"),

            'hoodie' => "<path fill=\"{$c}\" d=\"M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z\" stroke=\"#334155\" stroke-width=\"2.5\" />
                <path fill=\"url(#fabricSheen)\" d=\"M190,82 C225,115 395,115 430,82 L588,155 C565,270 540,380 515,400 L460,375 L460,635 C460,645 450,650 435,650 L185,650 C170,650 160,645 160,635 L160,375 L105,400 C80,380 55,270 32,155 Z\" />
                <path d=\"M190,82 C200,10 420,10 430,82 C390,52 230,52 190,82 Z\" fill=\"rgba(0,0,0,0.35)\" stroke=\"#475569\" stroke-width=\"2\" />
                <path d=\"M205,78 C215,22 405,22 415,78 C380,62 240,62 205,78 Z\" fill=\"{$c}\" />
                <rect x=\"160\" y=\"615\" width=\"300\" height=\"35\" fill=\"rgba(0,0,0,0.28)\" stroke=\"#475569\" stroke-width=\"1.5\" />"
                . ($view === 'back'
                    ? "<path d=\"M220,85 C250,150 370,150 400,85 Z\" fill=\"rgba(0,0,0,0.3)\" stroke=\"#475569\" stroke-width=\"2\" />"
                    : "<line x1=\"282\" y1=\"104\" x2=\"272\" y2=\"240\" stroke=\"#E2E8F0\" stroke-width=\"4.5\" stroke-linecap=\"round\" /><line x1=\"338\" y1=\"104\" x2=\"348\" y2=\"240\" stroke=\"#E2E8F0\" stroke-width=\"4.5\" stroke-linecap=\"round\" /><path d=\"M210,470 L410,470 L445,605 L175,605 Z\" fill=\"rgba(0,0,0,0.22)\" stroke=\"#475569\" stroke-width=\"2\" />"),

            'cap' => "<path fill=\"{$c}\" d=\"M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z\" stroke=\"#334155\" stroke-width=\"2.5\" />
                <path fill=\"url(#fabricSheen)\" d=\"M165,420 C165,210 230,135 310,135 C390,135 455,210 455,420 Z\" />
                <line x1=\"310\" y1=\"135\" x2=\"310\" y2=\"420\" stroke=\"#475569\" stroke-width=\"2\" />
                <path d=\"M310,135 C260,215 220,320 200,420\" stroke=\"#475569\" stroke-width=\"1.8\" />
                <path d=\"M310,135 C360,215 400,320 420,420\" stroke=\"#475569\" stroke-width=\"1.8\" />
                <ellipse cx=\"310\" cy=\"135\" rx=\"14\" ry=\"9\" fill=\"{$acc}\" stroke=\"#64748B\" stroke-width=\"2\" />"
                . ($view === 'back'
                    ? "<path d=\"M235,420 C250,360 370,360 385,420 Z\" fill=\"#0B132B\" stroke=\"#475569\" stroke-width=\"2\" /><rect x=\"235\" y=\"405\" width=\"150\" height=\"20\" rx=\"4\" fill=\"#1E293B\" stroke=\"#475569\" stroke-width=\"1.5\" />"
                    : "<path d=\"M145,418 C180,515 440,515 475,418 C415,448 205,448 145,418 Z\" fill=\"{$c}\" stroke=\"#334155\" stroke-width=\"2.5\" /><path d=\"M165,428 C195,490 425,490 455,428\" stroke=\"rgba(255,255,255,0.22)\" stroke-width=\"1.5\" stroke-dasharray=\"6 3\" fill=\"none\" />"),

            'tote' => "<path d=\"M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215\" fill=\"none\" stroke=\"#1E293B\" stroke-width=\"22\" stroke-linecap=\"round\" />
                <path d=\"M230,215 C230,35 250,20 310,20 C370,20 390,35 390,215\" fill=\"none\" stroke=\"#475569\" stroke-width=\"14\" stroke-linecap=\"round\" />
                <path fill=\"{$c}\" d=\"M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z\" stroke=\"#334155\" stroke-width=\"3\" />
                <path fill=\"url(#fabricSheen)\" d=\"M120,200 L500,200 L475,640 C475,655 460,665 440,665 L180,665 C160,665 145,655 145,640 Z\" />
                <rect x=\"120\" y=\"200\" width=\"380\" height=\"28\" fill=\"rgba(0,0,0,0.22)\" stroke=\"#475569\" stroke-width=\"1.5\" />",

            default => "<path fill=\"{$c}\" d=\"M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z\" stroke=\"#334155\" stroke-width=\"2.5\" />
                <path fill=\"url(#fabricSheen)\" d=\"M195,65 C225,108 395,108 425,65 L572,142 C545,190 520,240 495,270 L442,235 L442,640 C442,648 435,650 420,650 L200,650 C185,650 178,648 178,640 L178,235 L125,270 C100,240 75,190 48,142 Z\" />"
                . ($view === 'back'
                    ? "<path d=\"M195,65 C225,85 395,85 425,65 C395,78 225,78 195,65 Z\" fill=\"rgba(0,0,0,0.3)\" stroke=\"#475569\" stroke-width=\"2\" />"
                    : "<path d=\"M195,65 C225,115 395,115 425,65 C395,95 225,95 195,65 Z\" fill=\"rgba(0,0,0,0.3)\" stroke=\"{$acc}\" stroke-width=\"2\" />")
                . "<line x1=\"178\" y1=\"628\" x2=\"442\" y2=\"628\" stroke=\"rgba(0,0,0,0.22)\" stroke-width=\"2\" />",
        };
    }
}
