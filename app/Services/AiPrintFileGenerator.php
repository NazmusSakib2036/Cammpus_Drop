<?php

namespace App\Services;

use App\Models\Customization;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class AiPrintFileGenerator
{
    /**
     * Build unified production spec array from Customization model.
     */
    public static function specFromCustomization(Customization $cust): array
    {
        $cfg = is_array($cust->config_json) ? $cust->config_json : [];
        $prod = $cust->product;
        $garmentType = $cfg['garment_type']
            ?? match ($prod?->default_model_type ?? '') {
                'tote' => 'bag',
                'jersey', 'tshirt', 'hoodie', 'cap' => $prod->default_model_type,
                default => 'jersey',
            };

        return [
            'title' => $cust->title ?: ($prod?->name ?? 'CampusDrop Custom Merch'),
            'garment_type' => $garmentType,
            'garment_size' => $cfg['garment_size'] ?? 'L',
            'fabric_name' => $cfg['fabric_name'] ?? 'Pro Performance Fabric',
            'color_mode' => $cfg['color_mode'] ?? 'gradient',
            'product_color' => $cfg['product_color'] ?? '#0F172A',
            'product_color_secondary' => $cfg['product_color_secondary'] ?? '#1D4ED8',
            'gradient_angle' => $cfg['gradient_angle'] ?? 'diagonal',
            'jersey_pattern' => $cfg['jersey_pattern'] ?? 'solid',
            'jersey_accent_color' => $cfg['jersey_accent_color'] ?? '#06B6D4',
            'collar_style' => $cfg['collar_style'] ?? 'vneck',
            'collar_color' => $cfg['collar_color'] ?? '#0B132B',
            'cuff_color' => $cfg['cuff_color'] ?? ($cfg['jersey_accent_color'] ?? '#06B6D4'),
            'sleeve_stripe' => (bool) ($cfg['sleeve_stripe'] ?? true),
            'sleeve_text' => $cfg['sleeve_text'] ?? '',
            'front_canvas' => $cfg['front_canvas'] ?? [],
            'back_canvas' => $cfg['back_canvas'] ?? [],
            'preview_front' => $cust->preview_front,
            'preview_back' => $cust->preview_back,
        ];
    }

    /**
     * Build unified production spec array from OrderItem model.
     */
    public static function specFromOrderItem(OrderItem $item): array
    {
        $data = is_array($item->customization_data) ? $item->customization_data : [];
        $cust = null;
        if (!empty($data['customization_id'])) {
            $cust = Customization::find($data['customization_id']);
        }

        if ($cust && empty($data['front_canvas']) && empty($data['preview_front'])) {
            $spec = self::specFromCustomization($cust);
            $spec['title'] = $item->display_title;
            $spec['garment_size'] = $item->size ?: $spec['garment_size'];
            return $spec;
        }

        $prod = $item->product;
        $garmentType = $data['garment_type']
            ?? match ($prod?->default_model_type ?? '') {
                'tote' => 'bag',
                'jersey', 'tshirt', 'hoodie', 'cap' => $prod->default_model_type,
                default => 'jersey',
            };

        return [
            'title' => $item->display_title,
            'garment_type' => $garmentType,
            'garment_size' => $item->size ?: ($data['garment_size'] ?? 'L'),
            'fabric_name' => $item->fabric_name ?: ($data['fabric_name'] ?? 'Standard Campus Grade'),
            'color_mode' => $data['color_mode'] ?? (str_starts_with((string) $item->color, '#') ? 'solid' : 'solid'),
            'product_color' => ColorConverter::resolveHex($data['product_color'] ?? $item->color, '#0F172A'),
            'product_color_secondary' => ColorConverter::resolveHex($data['product_color_secondary'] ?? $item->color, '#1D4ED8'),
            'gradient_angle' => $data['gradient_angle'] ?? 'diagonal',
            'jersey_pattern' => $data['jersey_pattern'] ?? 'solid',
            'jersey_accent_color' => ColorConverter::resolveHex($data['jersey_accent_color'] ?? '#06B6D4', '#06B6D4'),
            'collar_style' => $data['collar_style'] ?? 'vneck',
            'collar_color' => ColorConverter::resolveHex($data['collar_color'] ?? '#0B132B', '#0B132B'),
            'cuff_color' => ColorConverter::resolveHex($data['cuff_color'] ?? ($data['jersey_accent_color'] ?? '#06B6D4'), '#06B6D4'),
            'sleeve_stripe' => (bool) ($data['sleeve_stripe'] ?? true),
            'sleeve_text' => $data['sleeve_text'] ?? '',
            'front_canvas' => $data['front_canvas'] ?? [],
            'back_canvas' => $data['back_canvas'] ?? [],
            'preview_front' => $data['preview_front'] ?? $cust?->preview_front,
            'preview_back' => $data['preview_back'] ?? $cust?->preview_back,
        ];
    }

    /**
     * Write Adobe Illustrator (.ai) file to public/uploads/ai_files and return relative URL.
     */
    public static function saveAiFileForSpec(array $spec, string $prefix = 'design'): string
    {
        $dir = public_path('uploads/ai_files');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $safeSlug = Str::slug($spec['title'] ?? 'campusdrop') ?: 'campusdrop';
        $fileName = $prefix . '_' . $safeSlug . '_' . time() . '_' . Str::random(6) . '.ai';
        $binary = self::generatePdfAiBinary($spec);
        file_put_contents($dir . '/' . $fileName, $binary);

        return '/uploads/ai_files/' . $fileName;
    }

    /**
     * Generate an Adobe Illustrator-compatible PDF 1.4 (.ai) vector + CMYK document
     * containing all cut-and-sew sublimation panels (Front, Back, Left Sleeve, Right Sleeve, Collar)
     * plus DeviceCMYK color swatches, crop/bleed marks, and embedded front/back artwork layers.
     */
    public static function generatePdfAiBinary(array $spec): string
    {
        $wPt = 1190; // ~420mm landscape production artboard (A3+ cut-and-sew layout)
        $hPt = 842;  // ~297mm

        $c1 = ColorConverter::hexToCmyk($spec['product_color'] ?? '#0F172A');
        $c2 = ColorConverter::hexToCmyk(
            ($spec['color_mode'] ?? 'gradient') === 'gradient'
                ? ($spec['product_color_secondary'] ?? $c1['hex'])
                : $c1['hex']
        );
        $acc = ColorConverter::hexToCmyk($spec['jersey_accent_color'] ?? '#06B6D4');
        $col = ColorConverter::hexToCmyk($spec['collar_color'] ?? '#0B132B');
        $cuff = ColorConverter::hexToCmyk($spec['cuff_color'] ?? $acc['hex']);

        $title = self::pdfEscape((string) ($spec['title'] ?? 'CampusDrop Custom Merch'));
        $garment = self::pdfEscape(strtoupper((string) ($spec['garment_type'] ?? 'jersey')));
        $size = self::pdfEscape(strtoupper((string) ($spec['garment_size'] ?? 'L')));
        $fabric = self::pdfEscape((string) ($spec['fabric_name'] ?? 'Pro Performance Fabric'));
        $pattern = self::pdfEscape(strtoupper(str_replace('_', ' ', (string) ($spec['jersey_pattern'] ?? 'solid'))));
        $collarStyle = self::pdfEscape(strtoupper((string) ($spec['collar_style'] ?? 'vneck')));
        $sleeveText = self::pdfEscape((string) ($spec['sleeve_text'] ?? ''));

        // Helper for coordinate flip (top-down SVG coords -> bottom-up PDF coords)
        $fy = fn (float $y) => round($hPt - $y, 2);

        $stream = [];
        // White Artboard Background in DeviceCMYK
        $stream[] = '0 0 0 0 k';
        $stream[] = "0 0 {$wPt} {$hPt} re f";

        // Header Bar (CMYK Dark Slate)
        $stream[] = '0.78 0.62 0.25 0.72 k';
        $stream[] = "0 {$fy(54)} {$wPt} 54 re f";

        // Accent Top Strip
        $stream[] = "{$acc['pdf']} k";
        $stream[] = "0 {$fy(5)} {$wPt} 5 re f";

        // Header Typography
        $stream[] = 'BT';
        $stream[] = '/F2 15 Tf 0 0 0 0 k';
        $stream[] = "28 {$fy(26)} Td (CAMPUSDROP  |  ADOBE ILLUSTRATOR CMYK CUT & SEW PRINT PACK (.AI)) Tj";
        $stream[] = 'ET';
        $stream[] = 'BT';
        $stream[] = '/F1 10 Tf 0.20 0.05 0.00 0.12 k';
        $stream[] = "28 {$fy(43)} Td (PROJECT: {$title}   |   GARMENT: {$garment}   |   SIZE: {$size}   |   FABRIC: {$fabric}   |   PATTERN: {$pattern}) Tj";
        $stream[] = 'ET';

        // Crop / Registration Marks at artboard corners
        $stream[] = '0 0 0 1 K 0.7 w';
        foreach ([[20, 70], [1170, 70], [20, 822], [1170, 822]] as [$cx, $cy]) {
            $stream[] = ($cx - 10) . " {$fy($cy)} m " . ($cx + 10) . " {$fy($cy)} l S";
            $stream[] = "{$cx} " . $fy($cy - 10) . " m {$cx} " . $fy($cy + 10) . " l S";
        }

        // 1. FRONT BODICE PANEL (x=40..360, y=95..530) -> size 320 x 435
        self::appendPdfPanel(
            $stream,
            $hPt,
            40,
            95,
            320,
            435,
            $c1,
            $c2,
            $acc,
            $col,
            (string) ($spec['jersey_pattern'] ?? 'solid'),
            (string) ($spec['collar_style'] ?? 'vneck'),
            'front',
            (string) ($spec['garment_type'] ?? 'jersey')
        );
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 40 {$fy(86)} Td (01. FRONT BODICE PANEL  [21\" x 29\"  |  BLEED: 0.25\"]) Tj ET";

        // 2. BACK BODICE PANEL (x=395..715, y=95..530) -> size 320 x 435
        self::appendPdfPanel(
            $stream,
            $hPt,
            395,
            95,
            320,
            435,
            $c1,
            $c2,
            $acc,
            $col,
            (string) ($spec['jersey_pattern'] ?? 'solid'),
            (string) ($spec['collar_style'] ?? 'vneck'),
            'back',
            (string) ($spec['garment_type'] ?? 'jersey')
        );
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 395 {$fy(86)} Td (02. BACK BODICE PANEL  [21\" x 29\"  |  BLEED: 0.25\"]) Tj ET";

        // 3. LEFT SLEEVE PANEL (x=40..360, y=575..765) -> 320 x 190
        self::appendPdfSleeve($stream, $hPt, 40, 575, 320, 190, $c1, $c2, $cuff, $acc, (bool) ($spec['sleeve_stripe'] ?? true), $sleeveText);
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 40 {$fy(566)} Td (03. LEFT SLEEVE PANEL  [14.5\" x 9.5\"]) Tj ET";

        // 4. RIGHT SLEEVE PANEL (x=395..715, y=575..765) -> 320 x 190
        self::appendPdfSleeve($stream, $hPt, 395, 575, 320, 190, $c1, $c2, $cuff, $acc, (bool) ($spec['sleeve_stripe'] ?? true), $sleeveText);
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 395 {$fy(566)} Td (04. RIGHT SLEEVE PANEL  [14.5\" x 9.5\"]) Tj ET";

        // 5. COLLAR RIBBING STRIP (x=40..715, y=792..826)
        $stream[] = "{$col['pdf']} k";
        $stream[] = "40 {$fy(826)} 675 30 re f";
        $stream[] = "{$acc['pdf']} k";
        $stream[] = "40 {$fy(802)} 675 4 re f";
        $stream[] = '0 0 0 1 K 0.7 w';
        $stream[] = "40 {$fy(826)} 675 30 re S";
        $stream[] = "BT /F2 9 Tf 0 0 0 0 k 52 {$fy(816)} Td (05. COLLAR NECKBAND STRIP  [STYLE: {$collarStyle}  |  {$col['formatted']}]) Tj ET";

        // 6. RIGHT COLUMN: EMBEDDED ARTWORK / TEXT SUMMARY & CMYK SEPARATION TABLE (x=745..1150)
        $stream[] = '0.02 0.02 0.01 0.04 k';
        $stream[] = "745 {$fy(530)} 405 435 re f";
        $stream[] = '0.1 0.1 0.1 0.2 K 0.8 w';
        $stream[] = "745 {$fy(530)} 405 435 re S";
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 760 {$fy(86)} Td (06. COMPOSITE ARTWORK & CMYK SEPARATIONS) Tj ET";

        // CMYK Swatch Card (bottom right x=745..1150, y=565..826)
        $stream[] = '0.02 0.02 0.01 0.04 k';
        $stream[] = "745 {$fy(826)} 405 251 re f";
        $stream[] = '0.1 0.1 0.1 0.2 K 0.8 w';
        $stream[] = "745 {$fy(826)} 405 251 re S";
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 760 {$fy(588)} Td (PRINT SHOP CMYK COLOR SEPARATION SPEC) Tj ET";

        $swatches = [
            ['Body Primary', $c1],
            ['Body Gradient End', $c2],
            ['Pattern / Trim Accent', $acc],
            ['Collar Neckband', $col],
            ['Sleeve Cuff', $cuff],
        ];
        $sy = 612;
        foreach ($swatches as [$label, $cmyk]) {
            $stream[] = "{$cmyk['pdf']} k";
            $stream[] = "760 {$fy($sy + 18)} 24 18 re f";
            $stream[] = '0 0 0 0.6 K 0.5 w';
            $stream[] = "760 {$fy($sy + 18)} 24 18 re S";
            $lbl = self::pdfEscape($label);
            $cmykTxt = self::pdfEscape("{$cmyk['formatted']}  ({$cmyk['hex']})");
            $stream[] = "BT /F2 8.5 Tf 0 0 0 0.9 k 794 {$fy($sy + 8)} Td ({$lbl}) Tj ET";
            $stream[] = "BT /F1 8.5 Tf 0 0 0 0.65 k 794 {$fy($sy + 19)} Td ({$cmykTxt}) Tj ET";
            $sy += 38;
        }

        // Embed Front & Back Raster Artworks (if present) + Vector Text Callouts from Canvas JSON
        $xObjects = [];
        $extraObjs = [];
        $objIdx = 6; // 1=Catalog, 2=Pages, 3=Page, 4=F1, 5=F2

        $frontImgData = self::resolveImageBytes($spec['preview_front'] ?? null);
        if ($frontImgData) {
            $parsed = self::buildPdfImageObjects($frontImgData, $objIdx);
            if ($parsed) {
                $objIdx = $parsed['nextId'];
                foreach ($parsed['objects'] as $id => $body) {
                    $extraObjs[$id] = $body;
                }
                $xObjects['ImFront'] = $parsed['imageId'];
                // Draw on Front Panel & Right Composite Preview
                $stream[] = "q 220 0 0 290 90 {$fy(475)} cm /ImFront Do Q";
                $stream[] = "q 165 0 0 218 765 {$fy(370)} cm /ImFront Do Q";
            }
        }

        $backImgData = self::resolveImageBytes($spec['preview_back'] ?? null);
        if ($backImgData) {
            $parsed = self::buildPdfImageObjects($backImgData, $objIdx);
            if ($parsed) {
                $objIdx = $parsed['nextId'];
                foreach ($parsed['objects'] as $id => $body) {
                    $extraObjs[$id] = $body;
                }
                $xObjects['ImBack'] = $parsed['imageId'];
                $stream[] = "q 220 0 0 290 445 {$fy(475)} cm /ImBack Do Q";
                $stream[] = "q 165 0 0 218 965 {$fy(370)} cm /ImBack Do Q";
            }
        }

        // Vector text fallback/annotations extracted directly from Fabric canvas JSON
        self::appendCanvasVectorTexts($stream, $hPt, $spec['front_canvas'] ?? [], 765, 405, 'FRONT TEXT LAYERS');
        self::appendCanvasVectorTexts($stream, $hPt, $spec['back_canvas'] ?? [], 965, 405, 'BACK TEXT LAYERS');

        $streamStr = implode("\n", $stream);
        $contentId = $objIdx;

        $xObjDict = '';
        if (!empty($xObjects)) {
            $pairs = [];
            foreach ($xObjects as $name => $id) {
                $pairs[] = "/{$name} {$id} 0 R";
            }
            $xObjDict = '/XObject << ' . implode(' ', $pairs) . ' >>';
        }

        // Assemble clean PDF 1.4 objects
        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$wPt} {$hPt}] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> {$xObjDict} >> /Contents {$contentId} 0 R >>",
            4 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>",
        ];
        foreach ($extraObjs as $id => $body) {
            $objects[$id] = $body;
        }
        $objects[$contentId] = "<< /Length " . strlen($streamStr) . " >>\nstream\n{$streamStr}\nendstream";

        ksort($objects);

        $pdf = "%PDF-1.4\n%CampusDrop-AI-CMYK\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R /Info << /Title ({$title} - CampusDrop CMYK) /Creator (CampusDrop 2D Studio Pro) >> >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    /**
     * Build a full-section sublimation cut-and-sew SVG sheet (for Admin Direct View & Canvas Inspector).
     */
    public static function buildAllSectionsSvg(array $spec): string
    {
        $c1 = htmlspecialchars(ColorConverter::resolveHex($spec['product_color'] ?? '#0F172A'), ENT_QUOTES, 'UTF-8');
        $c2 = htmlspecialchars(
            ($spec['color_mode'] ?? 'gradient') === 'gradient'
                ? ColorConverter::resolveHex($spec['product_color_secondary'] ?? $c1)
                : $c1,
            ENT_QUOTES,
            'UTF-8'
        );
        $acc = htmlspecialchars(ColorConverter::resolveHex($spec['jersey_accent_color'] ?? '#06B6D4'), ENT_QUOTES, 'UTF-8');
        $col = htmlspecialchars(ColorConverter::resolveHex($spec['collar_color'] ?? '#0B132B'), ENT_QUOTES, 'UTF-8');
        $cuff = htmlspecialchars(ColorConverter::resolveHex($spec['cuff_color'] ?? $acc), ENT_QUOTES, 'UTF-8');

        $cmyk1 = ColorConverter::hexToCmyk($c1);
        $cmyk2 = ColorConverter::hexToCmyk($c2);
        $cmykAcc = ColorConverter::hexToCmyk($acc);

        $title = htmlspecialchars((string) ($spec['title'] ?? 'Custom Merch'), ENT_QUOTES, 'UTF-8');
        $fabric = htmlspecialchars((string) ($spec['fabric_name'] ?? 'Pro Performance Fabric'), ENT_QUOTES, 'UTF-8');
        $size = htmlspecialchars(strtoupper((string) ($spec['garment_size'] ?? 'L')), ENT_QUOTES, 'UTF-8');
        $pattern = (string) ($spec['jersey_pattern'] ?? 'solid');
        $collarStyle = (string) ($spec['collar_style'] ?? 'vneck');
        $sleeveText = htmlspecialchars((string) ($spec['sleeve_text'] ?? ''), ENT_QUOTES, 'UTF-8');

        $frontHref = self::toDataUri($spec['preview_front'] ?? null);
        $backHref = self::toDataUri($spec['preview_back'] ?? null);

        $patMarkup = self::buildPatternSvgMarkup($pattern, $acc);

        $collarCut = $collarStyle === 'crew'
            ? 'M95,0 C115,38 185,38 205,0 L285,22 L285,360 L15,360 L15,22 Z'
            : 'M95,0 L150,52 L205,0 L285,22 L285,360 L15,360 L15,22 Z';

        $backCut = 'M95,0 C118,22 182,22 205,0 L285,22 L285,360 L15,360 L15,22 Z';

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1280 780" width="1280" height="780" style="background:#0B0F19;font-family:'Space Grotesk',Arial,sans-serif;">
  <defs>
    <linearGradient id="aiSheetGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
    <clipPath id="clipFrontPanel"><path d="{$collarCut}" /></clipPath>
    <clipPath id="clipBackPanel"><path d="{$backCut}" /></clipPath>
    <clipPath id="clipSleeve"><path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" /></clipPath>
  </defs>

  <!-- Header -->
  <rect x="0" y="0" width="1280" height="62" fill="#111827" />
  <rect x="0" y="0" width="1280" height="4" fill="{$acc}" />
  <text x="28" y="29" fill="#F8FAFC" font-size="16" font-weight="900">{$title} — .AI ALL-SECTION PRODUCTION SHEET</text>
  <text x="28" y="49" fill="#94A3B8" font-size="11" font-weight="700">SIZE: {$size}  •  FABRIC: {$fabric}  •  {$cmyk1['formatted']} / {$cmyk2['formatted']}  •  ACCENT: {$cmykAcc['formatted']}</text>

  <!-- 1. FRONT BODICE PANEL -->
  <g transform="translate(36, 92)">
    <text x="0" y="-10" fill="#A78BFA" font-size="11" font-weight="800">01. FRONT PANEL (CUT PIECE • 21" x 29")</text>
    <g clip-path="url(#clipFrontPanel)">
      <rect x="0" y="0" width="300" height="365" fill="url(#aiSheetGrad)" />
      {$patMarkup}
    </g>
    <path d="{$collarCut}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$frontHref}
  </g>

  <!-- 2. BACK BODICE PANEL -->
  <g transform="translate(376, 92)">
    <text x="0" y="-10" fill="#34D399" font-size="11" font-weight="800">02. BACK PANEL (CUT PIECE • 21" x 29")</text>
    <g clip-path="url(#clipBackPanel)">
      <rect x="0" y="0" width="300" height="365" fill="url(#aiSheetGrad)" />
      {$patMarkup}
    </g>
    <path d="{$backCut}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$backHref}
  </g>

  <!-- 3. LEFT SLEEVE -->
  <g transform="translate(36, 510)">
    <text x="0" y="-10" fill="#38BDF8" font-size="11" font-weight="800">03. LEFT SLEEVE (14.5" x 9.5")</text>
    <g clip-path="url(#clipSleeve)">
      <rect x="0" y="0" width="280" height="160" fill="url(#aiSheetGrad)" />
      <rect x="20" y="132" width="240" height="22" fill="{$cuff}" />
    </g>
    <path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    <text x="140" y="96" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle">{$sleeveText}</text>
  </g>

  <!-- 4. RIGHT SLEEVE -->
  <g transform="translate(376, 510)">
    <text x="0" y="-10" fill="#38BDF8" font-size="11" font-weight="800">04. RIGHT SLEEVE (14.5" x 9.5")</text>
    <g clip-path="url(#clipSleeve)">
      <rect x="0" y="0" width="280" height="160" fill="url(#aiSheetGrad)" />
      <rect x="20" y="132" width="240" height="22" fill="{$cuff}" />
    </g>
    <path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    <text x="140" y="96" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle">{$sleeveText}</text>
  </g>

  <!-- 5. COLLAR RIBBING STRIP -->
  <g transform="translate(36, 700)">
    <text x="0" y="-10" fill="#FBBF24" font-size="11" font-weight="800">05. COLLAR / NECKBAND TRIM (20" x 1.5")</text>
    <rect x="0" y="0" width="640" height="42" rx="4" fill="{$col}" stroke="#94A3B8" stroke-width="1.5" stroke-dasharray="5 3" />
    <rect x="0" y="28" width="640" height="6" fill="{$acc}" />
  </g>

  <!-- 6. RIGHT PANEL: CMYK PRODUCTION CARD & ARTWORK PREVIEW -->
  <g transform="translate(740, 82)">
    <rect x="0" y="0" width="504" height="660" rx="18" fill="#111827" stroke="#334155" stroke-width="1.5" />
    <text x="24" y="34" fill="#F8FAFC" font-size="14" font-weight="900">ASSEMBLED PREVIEW &amp; CMYK SPEC</text>

    <!-- Mini Swatches -->
    <g transform="translate(24, 54)">
      <rect x="0" y="0" width="456" height="48" rx="10" fill="#0B0F19" stroke="#1E293B" />
      <rect x="12" y="10" width="28" height="28" rx="6" fill="{$c1}" stroke="#FFFFFF" stroke-opacity="0.3" />
      <text x="48" y="22" fill="#CBD5E1" font-size="10" font-weight="800">PRIMARY CMYK</text>
      <text x="48" y="36" fill="#38BDF8" font-size="11" font-family="monospace" font-weight="800">{$cmyk1['formatted']}</text>

      <rect x="236" y="10" width="28" height="28" rx="6" fill="{$c2}" stroke="#FFFFFF" stroke-opacity="0.3" />
      <text x="272" y="22" fill="#CBD5E1" font-size="10" font-weight="800">GRADIENT / ACCENT</text>
      <text x="272" y="36" fill="#A78BFA" font-size="11" font-family="monospace" font-weight="800">{$cmyk2['short']} • {$cmykAcc['short']}</text>
    </g>

    <!-- Front & Back Assembled Previews inside Right Card -->
    <g transform="translate(24, 126)">
      <rect x="0" y="0" width="220" height="270" rx="12" fill="#0B0F19" stroke="#1E293B" />
      <text x="110" y="24" fill="#A78BFA" font-size="10" font-weight="800" text-anchor="middle">ASSEMBLED FRONT</text>
      <path d="M55,44 L76,62 C95,68 125,68 144,62 L165,44 L205,72 L185,112 L165,98 L165,244 L55,244 L55,98 L35,112 L15,72 Z" fill="url(#aiSheetGrad)" stroke="#475569" stroke-width="1.5" />
    </g>

    <g transform="translate(260, 126)">
      <rect x="0" y="0" width="220" height="270" rx="12" fill="#0B0F19" stroke="#1E293B" />
      <text x="110" y="24" fill="#34D399" font-size="10" font-weight="800" text-anchor="middle">ASSEMBLED BACK</text>
      <path d="M55,44 L76,56 C95,60 125,60 144,56 L165,44 L205,72 L185,112 L165,98 L165,244 L55,244 L55,98 L35,112 L15,72 Z" fill="url(#aiSheetGrad)" stroke="#475569" stroke-width="1.5" />
    </g>
  </g>
</svg>
SVG;
    }

    private static function appendPdfPanel(
        array &$stream,
        int $pageH,
        float $x,
        float $y,
        float $w,
        float $h,
        array $c1,
        array $c2,
        array $acc,
        array $col,
        string $pattern,
        string $collarStyle,
        string $side,
        string $garmentType
    ): void {
        $fy = fn (float $val) => round($pageH - $val, 2);

        // Soft 6-band simulated gradient across panel in DeviceCMYK
        $bands = 8;
        $bh = $h / $bands;
        [$cA, $mA, $yA, $kA] = array_map('floatval', explode(' ', $c1['pdf']));
        [$cB, $mB, $yB, $kB] = array_map('floatval', explode(' ', $c2['pdf']));

        for ($i = 0; $i < $bands; $i++) {
            $t = $i / max(1, $bands - 1);
            $cc = sprintf('%.3f %.3f %.3f %.3f', $cA + ($cB - $cA) * $t, $mA + ($mB - $mA) * $t, $yA + ($yB - $yA) * $t, $kA + ($kB - $kA) * $t);
            $stream[] = "{$cc} k";
            $topY = $y + ($i * $bh);
            $stream[] = sprintf('%.2f %.2f %.2f %.2f re f', $x, $fy($topY + $bh), $w, $bh + 0.6);
        }

        // Pattern accent strokes clipped logically inside panel
        $stream[] = "{$acc['pdf']} K 3.5 w";
        if ($pattern === 'diagonal_slash') {
            $stream[] = ($x + 15) . ' ' . $fy($y + $h - 50) . ' m ' . ($x + $w - 15) . ' ' . $fy($y + 80) . ' l S';
            $stream[] = ($x + 35) . ' ' . $fy($y + $h - 15) . ' m ' . ($x + $w - 15) . ' ' . $fy($y + 130) . ' l S';
        } elseif ($pattern === 'chevron_rise') {
            $mx = $x + ($w / 2);
            $stream[] = ($x + 35) . ' ' . $fy($y + 230) . " m {$mx} " . $fy($y + 175) . ' l ' . ($x + $w - 35) . ' ' . $fy($y + 230) . ' l S';
            $stream[] = ($x + 35) . ' ' . $fy($y + 295) . " m {$mx} " . $fy($y + 240) . ' l ' . ($x + $w - 35) . ' ' . $fy($y + 295) . ' l S';
        } elseif ($pattern === 'retro_hoops') {
            $stream[] = "{$acc['pdf']} k";
            $stream[] = "{$x} " . $fy($y + 185) . " {$w} 24 re f";
        } elseif ($pattern === 'side_panels') {
            $stream[] = "{$acc['pdf']} k";
            $stream[] = "{$x} " . $fy($y + $h) . " 26 {$h} re f";
            $stream[] = ($x + $w - 26) . ' ' . $fy($y + $h) . " 26 {$h} re f";
        } elseif ($pattern === 'varsity_split') {
            $stream[] = "{$acc['pdf']} k";
            $stream[] = ($x + $w / 2) . ' ' . $fy($y + $h) . ' ' . ($w / 2) . " {$h} re f";
        } else {
            // Subtle geometric grid/shards accent line
            $stream[] = '1 w';
            $stream[] = ($x + 10) . ' ' . $fy($y + $h - 10) . ' m ' . ($x + $w - 10) . ' ' . $fy($y + 60) . ' l S';
        }

        // Collar cutout outline
        if ($garmentType === 'jersey' || $garmentType === 'tshirt') {
            $stream[] = "{$col['pdf']} k";
            $mx = $x + $w / 2;
            $depth = ($side === 'front' && $collarStyle === 'vneck') ? 46 : 22;
            $stream[] = ($mx - 54) . " {$fy($y)} m {$mx} " . $fy($y + $depth) . ' l ' . ($mx + 54) . " {$fy($y)} l f";
        }

        // Outer Dashed Cut Line
        $stream[] = '0 0 0 1 K 0.9 w [5 3] 0 d';
        $stream[] = "{$x} {$fy($y + $h)} {$w} {$h} re S";
        $stream[] = '[] 0 d';
    }

    private static function appendPdfSleeve(array &$stream, int $pageH, float $x, float $y, float $w, float $h, array $c1, array $c2, array $cuff, array $acc, bool $stripe, string $sleeveText): void
    {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $stream[] = "{$c1['pdf']} k";
        $stream[] = "{$x} {$fy($y + $h - 24)} {$w} " . ($h - 24) . " re f";
        $stream[] = "{$cuff['pdf']} k";
        $stream[] = "{$x} {$fy($y + $h)} {$w} 24 re f";
        if ($stripe) {
            $stream[] = "{$acc['pdf']} k";
            $stream[] = "{$x} {$fy($y + 24)} {$w} 8 re f";
        }
        $stream[] = '0 0 0 1 K 0.8 w [5 3] 0 d';
        $stream[] = "{$x} {$fy($y + $h)} {$w} {$h} re S";
        $stream[] = '[] 0 d';
        if ($sleeveText !== '') {
            $stream[] = 'BT /F2 11 Tf 0 0 0 0 k ' . ($x + 24) . " {$fy($y + 92)} Td ({$sleeveText}) Tj ET";
        }
    }

    private static function appendCanvasVectorTexts(array &$stream, int $pageH, array $canvasJson, float $x, float $y, string $heading): void
    {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $objects = $canvasJson['objects'] ?? [];
        $stream[] = "BT /F2 8.5 Tf 0 0 0 0.85 k {$x} {$fy($y)} Td ({$heading}:) Tj ET";
        $curY = $y + 14;
        $count = 0;
        foreach ($objects as $obj) {
            $type = $obj['type'] ?? '';
            if (in_array($type, ['i-text', 'text', 'textbox'], true) && !empty($obj['text'])) {
                $txt = self::pdfEscape(str_replace(["\r", "\n"], ' ', (string) $obj['text']));
                $cmyk = ColorConverter::hexToCmyk($obj['fill'] ?? '#FFFFFF');
                $line = self::pdfEscape(substr("{$txt} [{$cmyk['short']}]", 0, 44));
                $stream[] = "BT /F1 8 Tf 0 0 0 0.7 k {$x} {$fy($curY)} Td (- {$line}) Tj ET";
                $curY += 12;
                $count++;
                if ($count >= 6) {
                    break;
                }
            }
        }
        if ($count === 0) {
            $stream[] = "BT /F1 8 Tf 0 0 0 0.5 k {$x} {$fy($curY)} Td (Vector canvas artwork embedded above) Tj ET";
        }
    }

    private static function resolveImageBytes(?string $source): ?string
    {
        if (empty($source)) {
            return null;
        }
        if (preg_match('#^data:image/[^;]+;base64,(.+)$#s', $source, $m)) {
            $decoded = base64_decode($m[1]);
            return $decoded !== false ? $decoded : null;
        }
        $clean = ltrim(preg_replace('#^https?://[^/]+(?:/Software_Engineering/Cammpus_Drop)?/#i', '', $source), '/');
        $path = public_path($clean);
        if (is_file($path) && is_readable($path)) {
            $bytes = file_get_contents($path);
            return $bytes !== false ? $bytes : null;
        }
        return null;
    }

    private static function toDataUri(?string $source): string
    {
        if (empty($source)) {
            return '';
        }
        $norm = str_starts_with($source, 'data:image')
            ? $source
            : (\App\Models\Product::normalizeImageUrl($source) ?? '');
        if ($norm === '') {
            return '';
        }
        $safe = htmlspecialchars($norm, ENT_QUOTES, 'UTF-8');
        return "<image href=\"{$safe}\" x=\"45\" y=\"65\" width=\"210\" height=\"260\" preserveAspectRatio=\"xMidYMid meet\" />";
    }

    private static function buildPdfImageObjects(string $bytes, int $startId): ?array
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('gzcompress')) {
            return null;
        }
        $im = @imagecreatefromstring($bytes);
        if (!$im) {
            return null;
        }
        $w = imagesx($im);
        $h = imagesy($im);
        if ($w <= 0 || $h <= 0) {
            imagedestroy($im);
            return null;
        }

        // Downscale oversized preview gently for quick AI file generation while keeping 600px print quality
        if ($w > 700) {
            $nh = (int) round(($h / $w) * 700);
            $scaled = imagescale($im, 700, max(1, $nh));
            if ($scaled) {
                imagedestroy($im);
                $im = $scaled;
                $w = imagesx($im);
                $h = imagesy($im);
            }
        }

        $rgbData = '';
        $alphaData = '';
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($im, $x, $y);
                $a = ($rgba >> 24) & 0x7F;
                $alpha = (int) round((127 - $a) * 255 / 127);
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;
                $rgbData .= chr($r) . chr($g) . chr($b);
                $alphaData .= chr($alpha);
            }
        }
        imagedestroy($im);

        $rgbZ = gzcompress($rgbData, 6);
        $alphaZ = gzcompress($alphaData, 6);
        if ($rgbZ === false || $alphaZ === false) {
            return null;
        }

        $maskId = $startId;
        $imgId = $startId + 1;

        $objects = [
            $maskId => "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length " . strlen($alphaZ) . " >>\nstream\n{$alphaZ}\nendstream",
            $imgId => "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace /DeviceRGB /BitsPerComponent 8 /SMask {$maskId} 0 R /Filter /FlateDecode /Length " . strlen($rgbZ) . " >>\nstream\n{$rgbZ}\nendstream",
        ];

        return [
            'imageId' => $imgId,
            'objects' => $objects,
            'nextId' => $startId + 2,
        ];
    }

    private static function buildPatternSvgMarkup(string $pattern, string $acc): string
    {
        return match ($pattern) {
            'diagonal_slash' => "<line x1='20' y1='310' x2='285' y2='90' stroke='{$acc}' stroke-width='16' opacity='0.85'/><line x1='45' y1='350' x2='285' y2='155' stroke='{$acc}' stroke-width='7' opacity='0.6'/>",
            'chevron_rise' => "<g fill='none' stroke='{$acc}' stroke-width='9' opacity='0.8'><polyline points='55,210 150,155 245,210'/><polyline points='45,270 150,210 255,270'/></g>",
            'retro_hoops' => "<rect x='0' y='130' width='300' height='26' fill='{$acc}' opacity='0.82'/>",
            'side_panels' => "<rect x='0' y='0' width='26' height='365' fill='{$acc}' opacity='0.85'/><rect x='274' y='0' width='26' height='365' fill='{$acc}' opacity='0.85'/>",
            'varsity_split' => "<rect x='150' y='0' width='150' height='365' fill='{$acc}' opacity='0.5'/>",
            'halftone_v' => "<polygon points='35,60 150,180 265,60 265,105 150,225 35,105' fill='{$acc}' opacity='0.28'/>",
            'cyber_stripes' => "<path d='M30,40 L230,360' stroke='{$acc}' stroke-width='26' opacity='0.45'/><path d='M75,30 L265,345' stroke='{$acc}' stroke-width='10' opacity='0.65'/>",
            default => '',
        };
    }

    private static function pdfEscape(string $str): string
    {
        // Strip non-ASCII chars cleanly for Type1 Helvetica
        $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $str) ?? '';
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }
}
