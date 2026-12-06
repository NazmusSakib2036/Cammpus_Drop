<?php

namespace App\Services;

use App\Models\Customization;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class AiPrintFileGenerator
{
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
            'left_sleeve_canvas' => $cfg['left_sleeve_canvas'] ?? [],
            'right_sleeve_canvas' => $cfg['right_sleeve_canvas'] ?? [],
            'preview_front' => $cust->preview_front,
            'preview_back' => $cust->preview_back,
            'preview_left_sleeve' => $cfg['preview_left_sleeve'] ?? null,
            'preview_right_sleeve' => $cfg['preview_right_sleeve'] ?? null,
        ];
    }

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
            'color_mode' => $data['color_mode'] ?? 'solid',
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
            'left_sleeve_canvas' => $data['left_sleeve_canvas'] ?? [],
            'right_sleeve_canvas' => $data['right_sleeve_canvas'] ?? [],
            'preview_front' => $data['preview_front'] ?? $cust?->preview_front,
            'preview_back' => $data['preview_back'] ?? $cust?->preview_back,
            'preview_left_sleeve' => $data['preview_left_sleeve'] ?? null,
            'preview_right_sleeve' => $data['preview_right_sleeve'] ?? null,
        ];
    }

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
     * Generate Adobe Illustrator-compatible PDF 1.4 (.ai) CMYK cut-and-sew production pack
     * with ExtGState opacity layers, directional CMYK gradients, tiled vector patterns,
     * sleeve patterns + sponsor artwork XObjects, and garment-matched assembled mockups.
     */
    public static function generatePdfAiBinary(array $spec): string
    {
        $wPt = 1190;
        $hPt = 842;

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
        $garmentRaw = strtolower((string) ($spec['garment_type'] ?? 'jersey'));
        $garment = self::pdfEscape(strtoupper($garmentRaw));
        $size = self::pdfEscape(strtoupper((string) ($spec['garment_size'] ?? 'L')));
        $fabric = self::pdfEscape((string) ($spec['fabric_name'] ?? 'Pro Performance Fabric'));
        $pattern = (string) ($spec['jersey_pattern'] ?? 'solid');
        $patternLabel = self::pdfEscape(strtoupper(str_replace('_', ' ', $pattern)));
        $gradientAngle = (string) ($spec['gradient_angle'] ?? 'diagonal');
        $collarStyle = (string) ($spec['collar_style'] ?? 'vneck');
        $collarLabel = self::pdfEscape(strtoupper($collarStyle));
        $sleeveText = self::pdfEscape((string) ($spec['sleeve_text'] ?? ''));
        $hasSleeves = in_array($garmentRaw, ['jersey', 'tshirt', 'hoodie'], true);

        $fy = fn (float $y) => round($hPt - $y, 2);

        $stream = [];
        // White production artboard
        $stream[] = '/GSfull gs 0 0 0 0 k';
        $stream[] = "0 0 {$wPt} {$hPt} re f";

        // Header Bar (CMYK Dark Navy Slate)
        $stream[] = '0.78 0.62 0.25 0.78 k';
        $stream[] = "0 {$fy(54)} {$wPt} 54 re f";

        // Accent Top Strip
        $stream[] = "{$acc['pdf']} k";
        $stream[] = "0 {$fy(5)} {$wPt} 5 re f";

        $stream[] = "BT /F2 15 Tf 0 0 0 0 k 28 {$fy(26)} Td (CAMPUSDROP  |  ADOBE ILLUSTRATOR CMYK CUT & SEW PRINT PACK (.AI)) Tj ET";
        $stream[] = "BT /F1 9.5 Tf 0.20 0.05 0.00 0.10 k 28 {$fy(43)} Td (PROJECT: {$title}   |   GARMENT: {$garment}   |   SIZE: {$size}   |   FABRIC: {$fabric}   |   PATTERN: {$patternLabel}) Tj ET";

        // Crop / Registration Marks
        $stream[] = '0 0 0 1 K 0.7 w';
        foreach ([[20, 70], [1170, 70], [20, 822], [1170, 822]] as [$cx, $cy]) {
            $stream[] = ($cx - 10) . " {$fy($cy)} m " . ($cx + 10) . " {$fy($cy)} l S";
            $stream[] = "{$cx} " . $fy($cy - 10) . " m {$cx} " . $fy($cy + 10) . " l S";
        }

        // 1. FRONT BODICE PANEL (x=40..360, y=95..530)
        self::appendPdfPanel(
            $stream, $hPt, 40, 95, 320, 435,
            $c1, $c2, $acc, $col,
            $pattern, $collarStyle, 'front', $garmentRaw, $gradientAngle
        );
        $stream[] = "BT /F2 10 Tf /GSfull gs 0 0 0 0.9 k 40 {$fy(86)} Td (01. FRONT BODICE PANEL  [21\" x 29\"  |  BLEED: 0.25\"]) Tj ET";

        // 2. BACK BODICE PANEL (x=395..715, y=95..530)
        self::appendPdfPanel(
            $stream, $hPt, 395, 95, 320, 435,
            $c1, $c2, $acc, $col,
            $pattern, $collarStyle, 'back', $garmentRaw, $gradientAngle
        );
        $stream[] = "BT /F2 10 Tf /GSfull gs 0 0 0 0.9 k 395 {$fy(86)} Td (02. BACK BODICE PANEL  [21\" x 29\"  |  BLEED: 0.25\"]) Tj ET";

        // 3. LEFT SLEEVE BELL PANEL (x=40..360, y=575..765)
        self::appendPdfSleeve($stream, $hPt, 40, 575, 320, 190, $c1, $c2, $cuff, $acc, $pattern, $gradientAngle, (bool) ($spec['sleeve_stripe'] ?? true), $sleeveText);
        $stream[] = "BT /F2 10 Tf /GSfull gs 0 0 0 0.9 k 40 {$fy(566)} Td (03. LEFT SLEEVE PANEL  [14.5\" x 9.5\"]) Tj ET";

        // 4. RIGHT SLEEVE BELL PANEL (x=395..715, y=575..765)
        self::appendPdfSleeve($stream, $hPt, 395, 575, 320, 190, $c1, $c2, $cuff, $acc, $pattern, $gradientAngle, (bool) ($spec['sleeve_stripe'] ?? true), $sleeveText);
        $stream[] = "BT /F2 10 Tf /GSfull gs 0 0 0 0.9 k 395 {$fy(566)} Td (04. RIGHT SLEEVE PANEL  [14.5\" x 9.5\"]) Tj ET";

        // 5. COLLAR RIBBING STRIP
        $stream[] = "/GSfull gs {$col['pdf']} k";
        $stream[] = "40 {$fy(826)} 675 30 re f";
        $stream[] = "{$acc['pdf']} k";
        $stream[] = "40 {$fy(802)} 675 4 re f";
        $stream[] = '0 0 0 1 K 0.7 w [5 3] 0 d';
        $stream[] = "40 {$fy(826)} 675 30 re S [] 0 d";
        $stream[] = "BT /F2 9 Tf 0 0 0 0 k 52 {$fy(816)} Td (05. COLLAR NECKBAND STRIP  [STYLE: {$collarLabel}  |  {$col['formatted']}]) Tj ET";

        // 6. RIGHT TOP: DARK ASSEMBLED COMPOSITE MOCKUP CARD
        $stream[] = '/GSfull gs 0.78 0.62 0.25 0.85 k';
        $stream[] = "745 {$fy(530)} 405 435 re f";
        $stream[] = '0.2 0.2 0.2 0.4 K 1 w';
        $stream[] = "745 {$fy(530)} 405 435 re S";
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 745 {$fy(86)} Td (06. ASSEMBLED FRONT & BACK MOCKUPS + CMYK ARTWORK) Tj ET";

        self::appendPdfAssembledMockup($stream, $hPt, 758, 122, 180, 225, $c1, $c2, $acc, $col, $cuff, $pattern, $collarStyle, 'front', $garmentRaw, $gradientAngle);
        self::appendPdfAssembledMockup($stream, $hPt, 958, 122, 180, 225, $c1, $c2, $acc, $col, $cuff, $pattern, $collarStyle, 'back', $garmentRaw, $gradientAngle);
        $stream[] = "BT /F2 8.5 Tf /GSfull gs 0.25 0.05 0 0 k 815 {$fy(362)} Td (ASSEMBLED FRONT) Tj ET";
        $stream[] = "BT /F2 8.5 Tf /GSfull gs 0.45 0 0.25 0 k 1018 {$fy(362)} Td (ASSEMBLED BACK) Tj ET";

        // CMYK Swatch Card
        $stream[] = '/GSfull gs 0.02 0.02 0.01 0.04 k';
        $stream[] = "745 {$fy(826)} 405 251 re f";
        $stream[] = '0.1 0.1 0.1 0.2 K 0.8 w';
        $stream[] = "745 {$fy(826)} 405 251 re S";
        $stream[] = "BT /F2 10 Tf 0 0 0 0.9 k 760 {$fy(588)} Td (PRINT SHOP CMYK COLOR SEPARATION SPEC) Tj ET";

        $swatches = [
            ['Body Primary', $c1],
            ['Body Gradient End', $c2],
            ['Pattern & Trim Accent', $acc],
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

        // Embed Transparent Artwork XObjects onto Panels 01-04 AND Section 06 Assembled Mockups
        $xObjects = [];
        $extraObjs = [];
        $objIdx = 6;

        $frontImgData = self::resolveImageBytes($spec['preview_front'] ?? null);
        if ($frontImgData) {
            $parsed = self::buildPdfImageObjects($frontImgData, $objIdx);
            if ($parsed) {
                $objIdx = $parsed['nextId'];
                foreach ($parsed['objects'] as $id => $body) {
                    $extraObjs[$id] = $body;
                }
                $xObjects['ImFront'] = $parsed['imageId'];
                $stream[] = "/GSfull gs q 220 0 0 290 90 {$fy(482)} cm /ImFront Do Q";
                [$ax, $ay, $aw, $ah] = self::assembledArtworkRect($garmentRaw, 758, 122, 180, 225);
                $stream[] = "/GSfull gs q {$aw} 0 0 {$ah} {$ax} {$fy($ay + $ah)} cm /ImFront Do Q";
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
                $stream[] = "/GSfull gs q 220 0 0 290 445 {$fy(482)} cm /ImBack Do Q";
                [$ax, $ay, $aw, $ah] = self::assembledArtworkRect($garmentRaw, 958, 122, 180, 225);
                $stream[] = "/GSfull gs q {$aw} 0 0 {$ah} {$ax} {$fy($ay + $ah)} cm /ImBack Do Q";
            }
        }

        $leftSleeveImgData = self::resolveImageBytes($spec['preview_left_sleeve'] ?? null);
        if ($leftSleeveImgData) {
            $parsed = self::buildPdfImageObjects($leftSleeveImgData, $objIdx);
            if ($parsed) {
                $objIdx = $parsed['nextId'];
                foreach ($parsed['objects'] as $id => $body) {
                    $extraObjs[$id] = $body;
                }
                $xObjects['ImLSleeve'] = $parsed['imageId'];
                // Panel 03 bell sleeve center
                $stream[] = "/GSfull gs q 160 0 0 92 120 {$fy(732)} cm /ImLSleeve Do Q";
                if ($hasSleeves) {
                    // Assembled Front Left Sleeve (angled +22deg) & Assembled Back Right Sleeve (-22deg)
                    $syOff = $garmentRaw === 'hoodie' ? 84 : 58;
                    self::appendRotatedXObject($stream, 'ImLSleeve', 758 + 26, $fy(122 + $syOff), 26, 15, 22);
                    self::appendRotatedXObject($stream, 'ImLSleeve', 958 + 154, $fy(122 + $syOff), 26, 15, -22);
                }
            }
        }

        $rightSleeveImgData = self::resolveImageBytes($spec['preview_right_sleeve'] ?? null);
        if ($rightSleeveImgData) {
            $parsed = self::buildPdfImageObjects($rightSleeveImgData, $objIdx);
            if ($parsed) {
                $objIdx = $parsed['nextId'];
                foreach ($parsed['objects'] as $id => $body) {
                    $extraObjs[$id] = $body;
                }
                $xObjects['ImRSleeve'] = $parsed['imageId'];
                // Panel 04 bell sleeve center
                $stream[] = "/GSfull gs q 160 0 0 92 475 {$fy(732)} cm /ImRSleeve Do Q";
                if ($hasSleeves) {
                    // Assembled Front Right Sleeve (-22deg) & Assembled Back Left Sleeve (+22deg)
                    $syOff = $garmentRaw === 'hoodie' ? 84 : 58;
                    self::appendRotatedXObject($stream, 'ImRSleeve', 758 + 154, $fy(122 + $syOff), 26, 15, -22);
                    self::appendRotatedXObject($stream, 'ImRSleeve', 958 + 26, $fy(122 + $syOff), 26, 15, 22);
                }
            }
        }

        self::appendCanvasVectorTexts($stream, $hPt, $spec['front_canvas'] ?? [], 765, 395, 'FRONT VECTOR TEXTS');
        self::appendCanvasVectorTexts($stream, $hPt, $spec['back_canvas'] ?? [], 965, 395, 'BACK VECTOR TEXTS');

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

        $extGsDict = '/ExtGState << '
            . '/GSfull << /Type /ExtGState /ca 1 /CA 1 >> '
            . '/GSpat << /Type /ExtGState /ca 0.44 /CA 0.44 >> '
            . '/GSsoft << /Type /ExtGState /ca 0.16 /CA 0.16 >> '
            . '/GSdark << /Type /ExtGState /ca 0.22 /CA 0.22 >> '
            . '/GSlight << /Type /ExtGState /ca 0.09 /CA 0.09 >> '
            . '/GSstrong << /Type /ExtGState /ca 0.85 /CA 0.85 >> '
            . '>>';

        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$wPt} {$hPt}] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> {$extGsDict} {$xObjDict} >> /Contents {$contentId} 0 R >>",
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
     * Build a full-section sublimation cut-and-sew SVG sheet (for Admin Direct View).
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
        $garmentRaw = strtolower((string) ($spec['garment_type'] ?? 'jersey'));
        $pattern = (string) ($spec['jersey_pattern'] ?? 'solid');
        $gradientAngle = (string) ($spec['gradient_angle'] ?? 'diagonal');
        $collarStyle = (string) ($spec['collar_style'] ?? 'vneck');
        $sleeveText = htmlspecialchars((string) ($spec['sleeve_text'] ?? ''), ENT_QUOTES, 'UTF-8');
        $hasSleeves = in_array($garmentRaw, ['jersey', 'tshirt', 'hoodie'], true);

        $gradDef = match ($gradientAngle) {
            'horizontal' => ['0%', '50%', '100%', '50%'],
            'vertical' => ['50%', '0%', '50%', '100%'],
            default => ['0%', '0%', '100%', '100%'],
        };
        $gradFillAttr = $gradientAngle === 'radial' ? 'url(#aiSheetRadial)' : 'url(#aiSheetGrad)';

        $frontHref = self::toDataUri($spec['preview_front'] ?? null);
        $backHref = self::toDataUri($spec['preview_back'] ?? null);
        $leftSleeveHref = self::toDataUri($spec['preview_left_sleeve'] ?? null, 55, 42, 170, 90);
        $rightSleeveHref = self::toDataUri($spec['preview_right_sleeve'] ?? null, 55, 42, 170, 90);

        $frontMockArt = self::toDataUri($spec['preview_front'] ?? null, 58, 72, 104, 140);
        $backMockArt = self::toDataUri($spec['preview_back'] ?? null, 58, 72, 104, 140);
        $lSlMockFront = $hasSleeves ? self::toDataUri($spec['preview_left_sleeve'] ?? null, 18, 66, 36, 22, -24, 36, 77) : '';
        $rSlMockFront = $hasSleeves ? self::toDataUri($spec['preview_right_sleeve'] ?? null, 166, 66, 36, 22, 24, 184, 77) : '';
        $lSlMockBack = $hasSleeves ? self::toDataUri($spec['preview_right_sleeve'] ?? null, 18, 66, 36, 22, -24, 36, 77) : '';
        $rSlMockBack = $hasSleeves ? self::toDataUri($spec['preview_left_sleeve'] ?? null, 166, 66, 36, 22, 24, 184, 77) : '';

        $patMarkup = self::buildPatternSvgMarkup($pattern, $acc);

        $collarCut = $collarStyle === 'crew'
            ? 'M95,0 C115,38 185,38 205,0 L285,22 L285,360 L15,360 L15,22 Z'
            : 'M95,0 L150,52 L205,0 L285,22 L285,360 L15,360 L15,22 Z';
        $backCut = 'M95,0 C118,22 182,22 205,0 L285,22 L285,360 L15,360 L15,22 Z';

        $mockupBodyClip = match ($garmentRaw) {
            'hoodie' => 'M55,44 C75,62 145,62 165,44 L206,72 L190,152 L166,144 L166,244 L54,244 L54,144 L30,152 L14,72 Z',
            'bag' => 'M42,72 L178,72 L168,242 C168,248 160,252 152,252 L68,252 C60,252 52,248 52,242 Z',
            'cap' => 'M48,186 C48,96 76,62 110,62 C144,62 172,96 172,186 Z',
            default => 'M55,44 L76,62 C95,68 125,68 144,62 L165,44 L205,72 L185,112 L165,98 L165,244 L55,244 L55,98 L35,112 L15,72 Z',
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1280 780" width="1280" height="780" style="background:#0B0F19;font-family:'Space Grotesk',Arial,sans-serif;">
  <defs>
    <linearGradient id="aiSheetGrad" x1="{$gradDef[0]}" y1="{$gradDef[1]}" x2="{$gradDef[2]}" y2="{$gradDef[3]}">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </linearGradient>
    <radialGradient id="aiSheetRadial" cx="50%" cy="44%" r="60%">
      <stop offset="0%" stop-color="{$c1}" />
      <stop offset="100%" stop-color="{$c2}" />
    </radialGradient>
    <pattern id="aiPatHex" width="20" height="34" patternUnits="userSpaceOnUse">
      <path d="M10,0 L20,6 L20,18 L10,24 L0,18 L0,6 Z" fill="none" stroke="{$acc}" stroke-width="1.3" opacity="0.45"/>
    </pattern>
    <pattern id="aiPatShards" width="60" height="60" patternUnits="userSpaceOnUse">
      <polygon points="0,0 30,15 15,45" fill="{$acc}" opacity="0.20"/>
      <polygon points="30,15 60,0 60,34" fill="#000000" opacity="0.16"/>
    </pattern>
    <pattern id="aiPatWeb" width="70" height="70" patternUnits="userSpaceOnUse">
      <path d="M0,15 L28,4 L55,22 L70,12 M12,0 L30,36 L8,66" fill="none" stroke="{$acc}" stroke-width="1.4" opacity="0.45"/>
    </pattern>
    <pattern id="aiPatCamo" width="85" height="85" patternUnits="userSpaceOnUse">
      <path d="M8,16 C24,4 40,20 34,38 C24,48 4,40 8,16 Z" fill="{$acc}" opacity="0.30"/>
      <path d="M50,8 C70,12 78,36 62,48 C48,52 44,28 50,8 Z" fill="#000000" opacity="0.28"/>
    </pattern>
    <pattern id="aiPatCircuit" width="75" height="75" patternUnits="userSpaceOnUse">
      <path d="M0,18 H24 L36,30 H62 M15,60 H42 L56,46 H75" fill="none" stroke="{$acc}" stroke-width="1.6" opacity="0.48"/>
    </pattern>
    <clipPath id="clipFrontPanel"><path d="{$collarCut}" /></clipPath>
    <clipPath id="clipBackPanel"><path d="{$backCut}" /></clipPath>
    <clipPath id="clipSleeve"><path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" /></clipPath>
    <clipPath id="clipMockupBody"><path d="{$mockupBodyClip}" /></clipPath>
  </defs>

  <rect x="0" y="0" width="1280" height="62" fill="#111827" />
  <rect x="0" y="0" width="1280" height="4" fill="{$acc}" />
  <text x="28" y="29" fill="#F8FAFC" font-size="16" font-weight="900">{$title} — .AI ALL-SECTION PRODUCTION SHEET</text>
  <text x="28" y="49" fill="#94A3B8" font-size="11" font-weight="700">SIZE: {$size}  •  FABRIC: {$fabric}  •  {$cmyk1['formatted']} / {$cmyk2['formatted']}  •  ACCENT: {$cmykAcc['formatted']}</text>

  <g transform="translate(36, 92)">
    <text x="0" y="-10" fill="#A78BFA" font-size="11" font-weight="800">01. FRONT PANEL (CUT PIECE • 21" x 29")</text>
    <g clip-path="url(#clipFrontPanel)">
      <rect x="0" y="0" width="300" height="365" fill="{$gradFillAttr}" />
      {$patMarkup}
    </g>
    <path d="{$collarCut}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$frontHref}
  </g>

  <g transform="translate(376, 92)">
    <text x="0" y="-10" fill="#34D399" font-size="11" font-weight="800">02. BACK PANEL (CUT PIECE • 21" x 29")</text>
    <g clip-path="url(#clipBackPanel)">
      <rect x="0" y="0" width="300" height="365" fill="{$gradFillAttr}" />
      {$patMarkup}
    </g>
    <path d="{$backCut}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$backHref}
  </g>

  <g transform="translate(36, 510)">
    <text x="0" y="-10" fill="#38BDF8" font-size="11" font-weight="800">03. LEFT SLEEVE (14.5" x 9.5")</text>
    <g clip-path="url(#clipSleeve)">
      <rect x="0" y="0" width="280" height="160" fill="{$gradFillAttr}" />
      {$patMarkup}
      <rect x="20" y="132" width="240" height="22" fill="{$cuff}" />
    </g>
    <path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$leftSleeveHref}
    <text x="140" y="96" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle">{$sleeveText}</text>
  </g>

  <g transform="translate(376, 510)">
    <text x="0" y="-10" fill="#38BDF8" font-size="11" font-weight="800">04. RIGHT SLEEVE (14.5" x 9.5")</text>
    <g clip-path="url(#clipSleeve)">
      <rect x="0" y="0" width="280" height="160" fill="{$gradFillAttr}" />
      {$patMarkup}
      <rect x="20" y="132" width="240" height="22" fill="{$cuff}" />
    </g>
    <path d="M15,120 C50,18 230,18 265,120 L250,152 L30,152 Z" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 3" />
    {$rightSleeveHref}
    <text x="140" y="96" fill="#FFFFFF" font-size="14" font-weight="900" text-anchor="middle">{$sleeveText}</text>
  </g>

  <g transform="translate(36, 700)">
    <text x="0" y="-10" fill="#FBBF24" font-size="11" font-weight="800">05. COLLAR / NECKBAND TRIM (20" x 1.5")</text>
    <rect x="0" y="0" width="640" height="42" rx="4" fill="{$col}" stroke="#94A3B8" stroke-width="1.5" stroke-dasharray="5 3" />
    <rect x="0" y="28" width="640" height="6" fill="{$acc}" />
  </g>

  <g transform="translate(740, 82)">
    <rect x="0" y="0" width="504" height="660" rx="18" fill="#111827" stroke="#334155" stroke-width="1.5" />
    <text x="24" y="34" fill="#F8FAFC" font-size="14" font-weight="900">ASSEMBLED PREVIEW &amp; CMYK SPEC</text>

    <g transform="translate(24, 54)">
      <rect x="0" y="0" width="456" height="48" rx="10" fill="#0B0F19" stroke="#1E293B" />
      <rect x="12" y="10" width="28" height="28" rx="6" fill="{$c1}" stroke="#FFFFFF" stroke-opacity="0.3" />
      <text x="48" y="22" fill="#CBD5E1" font-size="10" font-weight="800">PRIMARY CMYK</text>
      <text x="48" y="36" fill="#38BDF8" font-size="11" font-family="monospace" font-weight="800">{$cmyk1['formatted']}</text>

      <rect x="236" y="10" width="28" height="28" rx="6" fill="{$c2}" stroke="#FFFFFF" stroke-opacity="0.3" />
      <text x="272" y="22" fill="#CBD5E1" font-size="10" font-weight="800">GRADIENT / ACCENT</text>
      <text x="272" y="36" fill="#A78BFA" font-size="11" font-family="monospace" font-weight="800">{$cmyk2['short']} • {$cmykAcc['short']}</text>
    </g>

    <g transform="translate(24, 126)">
      <rect x="0" y="0" width="220" height="270" rx="12" fill="#0B0F19" stroke="#1E293B" />
      <text x="110" y="24" fill="#A78BFA" font-size="10" font-weight="800" text-anchor="middle">ASSEMBLED FRONT</text>
      <g clip-path="url(#clipMockupBody)">
        <rect x="0" y="0" width="220" height="260" fill="{$gradFillAttr}" />
        <g transform="scale(0.68)">{$patMarkup}</g>
      </g>
      <path d="{$mockupBodyClip}" fill="none" stroke="#475569" stroke-width="1.5" />
      {$frontMockArt}
      {$lSlMockFront}
      {$rSlMockFront}
    </g>

    <g transform="translate(260, 126)">
      <rect x="0" y="0" width="220" height="270" rx="12" fill="#0B0F19" stroke="#1E293B" />
      <text x="110" y="24" fill="#34D399" font-size="10" font-weight="800" text-anchor="middle">ASSEMBLED BACK</text>
      <g clip-path="url(#clipMockupBody)">
        <rect x="0" y="0" width="220" height="260" fill="{$gradFillAttr}" />
        <g transform="scale(0.68)">{$patMarkup}</g>
      </g>
      <path d="{$mockupBodyClip}" fill="none" stroke="#475569" stroke-width="1.5" />
      {$backMockArt}
      {$lSlMockBack}
      {$rSlMockBack}
    </g>
  </g>
</svg>
SVG;
    }

    private static function appendRotatedXObject(array &$stream, string $xObjName, float $cx, float $cyPdf, float $sw, float $sh, float $deg): void
    {
        $rad = deg2rad($deg);
        $cos = cos($rad);
        $sin = sin($rad);
        $a = $sw * $cos;
        $b = $sw * $sin;
        $c = -$sh * $sin;
        $d = $sh * $cos;
        $tx = $cx - 0.5 * $a - 0.5 * $c;
        $ty = $cyPdf - 0.5 * $b - 0.5 * $d;
        $stream[] = sprintf('/GSfull gs q %.4f %.4f %.4f %.4f %.2f %.2f cm /%s Do Q', $a, $b, $c, $d, $tx, $ty, $xObjName);
    }

    private static function assembledArtworkRect(string $garmentType, float $x, float $y, float $w, float $h): array
    {
        return match ($garmentType) {
            'hoodie' => [$x + 48, $y + 72, 84, 110],
            'bag' => [$x + 42, $y + 82, 96, 118],
            'cap' => [$x + 56, $y + 84, 68, 56],
            default => [$x + 42, $y + 62, 96, 132],
        };
    }

    private static function appendPdfSmoothGradient(array &$stream, int $pageH, float $x, float $y, float $w, float $h, array $c1, array $c2, string $angle = 'diagonal'): void
    {
        $fy = fn (float $val) => round($pageH - $val, 2);
        [$cA, $mA, $yA, $kA] = array_map('floatval', explode(' ', $c1['pdf']));
        [$cB, $mB, $yB, $kB] = array_map('floatval', explode(' ', $c2['pdf']));
        $mix = fn (float $t): string => sprintf(
            '%.3f %.3f %.3f %.3f',
            $cA + ($cB - $cA) * $t,
            $mA + ($mB - $mA) * $t,
            $yA + ($yB - $yA) * $t,
            $kA + ($kB - $kA) * $t
        );

        $stream[] = '/GSfull gs';

        if ($angle === 'horizontal') {
            $bands = 48;
            $bw = $w / $bands;
            for ($i = 0; $i < $bands; $i++) {
                $stream[] = $mix($i / ($bands - 1)) . ' k';
                $stream[] = sprintf('%.2f %.2f %.2f %.2f re f', $x + ($i * $bw), $fy($y + $h), $bw + 0.8, $h);
            }
            return;
        }

        if ($angle === 'radial') {
            $stream[] = "{$c2['pdf']} k " . sprintf('%.2f %.2f %.2f %.2f re f', $x, $fy($y + $h), $w, $h);
            $cx = $x + $w / 2;
            $cy = $fy($y + $h * 0.44);
            $maxR = max($w, $h) * 0.68;
            $steps = 32;
            $kappa = 0.5522847498;
            for ($i = $steps; $i >= 0; $i--) {
                $t = $i / $steps;
                $r = $maxR * $t;
                $kr = $r * $kappa;
                $stream[] = $mix($t) . ' k';
                $stream[] = sprintf(
                    '%.2f %.2f m %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c h f',
                    $cx + $r, $cy,
                    $cx + $r, $cy + $kr, $cx + $kr, $cy + $r, $cx, $cy + $r,
                    $cx - $kr, $cy + $r, $cx - $r, $cy + $kr, $cx - $r, $cy,
                    $cx - $r, $cy - $kr, $cx - $kr, $cy - $r, $cx, $cy - $r,
                    $cx + $kr, $cy - $r, $cx + $r, $cy - $kr, $cx + $r, $cy
                );
            }
            return;
        }

        if ($angle === 'diagonal') {
            $cx = $x + $w / 2;
            $cy = $fy($y + $h / 2);
            $diag = hypot($w, $h) + 8;
            $bands = 56;
            $bw = $diag / $bands;
            $cos = 0.70710678;
            $sin = -0.70710678;
            $stream[] = sprintf('q %.5f %.5f %.5f %.5f %.2f %.2f cm', $cos, $sin, -$sin, $cos, $cx, $cy);
            for ($i = 0; $i < $bands; $i++) {
                $stream[] = $mix($i / ($bands - 1)) . ' k';
                $lx = (-$diag / 2) + ($i * $bw);
                $stream[] = sprintf('%.2f %.2f %.2f %.2f re f', $lx, -$diag / 2, $bw + 1.0, $diag);
            }
            $stream[] = 'Q';
            return;
        }

        // vertical fallback
        $bands = 48;
        $bh = $h / $bands;
        for ($i = 0; $i < $bands; $i++) {
            $stream[] = $mix($i / ($bands - 1)) . ' k';
            $topY = $y + ($i * $bh);
            $stream[] = sprintf('%.2f %.2f %.2f %.2f re f', $x, $fy($topY + $bh), $w, $bh + 0.8);
        }
    }

    private static function appendPdfPattern(array &$stream, int $pageH, float $x, float $y, float $w, float $h, array $acc, string $pattern, float $scale = 1.0): void
    {
        $fy = fn (float $val) => round($pageH - $val, 2);

        switch ($pattern) {
            case 'diagonal_slash':
                $stream[] = "/GSstrong gs {$acc['pdf']} K " . round(16 * $scale, 2) . ' w 1 J';
                $stream[] = ($x + 15 * $scale) . ' ' . $fy($y + $h - 55 * $scale) . ' m ' . ($x + $w - 15 * $scale) . ' ' . $fy($y + 85 * $scale) . ' l S';
                $stream[] = round(6 * $scale, 2) . ' w';
                $stream[] = ($x + 35 * $scale) . ' ' . $fy($y + $h - 15 * $scale) . ' m ' . ($x + $w - 15 * $scale) . ' ' . $fy($y + 135 * $scale) . ' l S';
                break;

            case 'cyber_stripes':
                $stream[] = "/GSpat gs {$acc['pdf']} K " . round(24 * $scale, 2) . ' w 0 J';
                $stream[] = ($x + 28 * $scale) . ' ' . $fy($y + 45 * $scale) . ' m ' . ($x + $w - 65 * $scale) . ' ' . $fy($y + $h + 15 * $scale) . ' l S';
                $stream[] = "/GSstrong gs " . round(10 * $scale, 2) . ' w';
                $stream[] = ($x + 76 * $scale) . ' ' . $fy($y + 28 * $scale) . ' m ' . ($x + $w - 15 * $scale) . ' ' . $fy($y + $h + 5 * $scale) . ' l S';
                break;

            case 'geometric_shards':
                $tile = 68 * $scale;
                $cols = (int) ceil($w / $tile) + 1;
                $rows = (int) ceil($h / $tile) + 1;
                for ($r = 0; $r < $rows; $r++) {
                    for ($c = 0; $c < $cols; $c++) {
                        $tx = $x + $c * $tile;
                        $ty = $y + $r * $tile;
                        $stream[] = "/GSsoft gs {$acc['pdf']} k";
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l f', $tx, $fy($ty), $tx + $tile * 0.5, $fy($ty + $tile * 0.25), $tx + $tile * 0.25, $fy($ty + $tile * 0.75));
                        $stream[] = '/GSdark gs 0 0 0 1 k';
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l f', $tx + $tile * 0.5, $fy($ty + $tile * 0.25), $tx + $tile, $fy($ty), $tx + $tile, $fy($ty + $tile * 0.56));
                        $stream[] = '/GSlight gs 0 0 0 0 k';
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l f', $tx + $tile * 0.5, $fy($ty + $tile * 0.25), $tx + $tile * 0.75, $fy($ty + $tile * 0.5), $tx + $tile * 0.25, $fy($ty + $tile * 0.75));
                    }
                }
                break;

            case 'polygonal_web':
                $tile = 74 * $scale;
                $u = $tile / 90.0;
                $cols = (int) ceil($w / $tile) + 1;
                $rows = (int) ceil($h / $tile) + 1;
                $stream[] = sprintf('%.2f w 1 J', max(0.7, 1.5 * $scale));
                for ($r = 0; $r < $rows; $r++) {
                    for ($c = 0; $c < $cols; $c++) {
                        $tx = $x + $c * $tile;
                        $ty = $y + $r * $tile;
                        $stream[] = "/GSlight gs {$acc['pdf']} k";
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l f', $tx + 35 * $u, $fy($ty + 5 * $u), $tx + 70 * $u, $fy($ty + 30 * $u), $tx + 40 * $u, $fy($ty + 45 * $u));
                        $stream[] = "/GSpat gs {$acc['pdf']} K";
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l %.2f %.2f l S', $tx, $fy($ty + 20 * $u), $tx + 35 * $u, $fy($ty + 5 * $u), $tx + 70 * $u, $fy($ty + 30 * $u), $tx + 90 * $u, $fy($ty + 15 * $u));
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l S', $tx + 15 * $u, $fy($ty), $tx + 40 * $u, $fy($ty + 45 * $u), $tx + 10 * $u, $fy($ty + 85 * $u));
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l S', $tx + 40 * $u, $fy($ty + 45 * $u), $tx + 85 * $u, $fy($ty + 60 * $u), $tx + 60 * $u, $fy($ty + 90 * $u));
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l S', $tx + 35 * $u, $fy($ty + 5 * $u), $tx + 40 * $u, $fy($ty + 45 * $u));
                    }
                }
                break;

            case 'camo_splash':
                $tile = 90 * $scale;
                $u = $tile / 110.0;
                $cols = (int) ceil($w / $tile) + 1;
                $rows = (int) ceil($h / $tile) + 1;
                for ($r = 0; $r < $rows; $r++) {
                    for ($c = 0; $c < $cols; $c++) {
                        $tx = $x + $c * $tile;
                        $ty = $y + $r * $tile;
                        $stream[] = "/GSpat gs {$acc['pdf']} k";
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c f', $tx + 10 * $u, $fy($ty + 20 * $u), $tx + 30 * $u, $fy($ty + 5 * $u), $tx + 50 * $u, $fy($ty + 25 * $u), $tx + 42 * $u, $fy($ty + 48 * $u), $tx + 30 * $u, $fy($ty + 62 * $u), $tx + 5 * $u, $fy($ty + 50 * $u), $tx + 10 * $u, $fy($ty + 20 * $u));
                        $stream[] = '/GSdark gs 0 0 0 1 k';
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c f', $tx + 65 * $u, $fy($ty + 10 * $u), $tx + 90 * $u, $fy($ty + 15 * $u), $tx + 100 * $u, $fy($ty + 45 * $u), $tx + 80 * $u, $fy($ty + 60 * $u), $tx + 60 * $u, $fy($ty + 65 * $u), $tx + 55 * $u, $fy($ty + 35 * $u), $tx + 65 * $u, $fy($ty + 10 * $u));
                    }
                }
                break;

            case 'halftone_v':
                $mx = $x + $w / 2;
                $stream[] = "/GSsoft gs {$acc['pdf']} k";
                $stream[] = ($x + 35 * $scale) . ' ' . $fy($y + 85 * $scale) . " m {$mx} " . $fy($y + 210 * $scale) . ' l ' . ($x + $w - 35 * $scale) . ' ' . $fy($y + 85 * $scale) . ' l ' . ($x + $w - 35 * $scale) . ' ' . $fy($y + 130 * $scale) . " l {$mx} " . $fy($y + 255 * $scale) . ' l ' . ($x + 35 * $scale) . ' ' . $fy($y + 130 * $scale) . ' l f';
                $stream[] = "/GSstrong gs {$acc['pdf']} K " . round(7 * $scale, 2) . ' w';
                $stream[] = ($x + 42 * $scale) . ' ' . $fy($y + 52 * $scale) . " m {$mx} " . $fy($y + 150 * $scale) . ' l ' . ($x + $w - 42 * $scale) . ' ' . $fy($y + 52 * $scale) . ' l S';
                break;

            case 'hex_mesh':
                $stream[] = "/GSpat gs {$acc['pdf']} K " . max(0.7, round(1.2 * $scale, 2)) . ' w';
                $stepX = 24 * $scale;
                $stepY = 20.8 * $scale;
                $rX = 8.8 * $scale;
                $rY = 5.2 * $scale;
                $rTop = 10.4 * $scale;
                $rows = (int) ceil($h / $stepY) + 1;
                $cols = (int) ceil($w / $stepX) + 1;
                for ($row = 0; $row < $rows; $row++) {
                    for ($colIdx = 0; $colIdx < $cols; $colIdx++) {
                        $hx = $x + $colIdx * $stepX + (($row % 2) * ($stepX / 2));
                        $hy = $y + 8 * $scale + $row * $stepY;
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l %.2f %.2f l %.2f %.2f l %.2f %.2f l h S', $hx, $fy($hy - $rTop), $hx + $rX, $fy($hy - $rY), $hx + $rX, $fy($hy + $rY), $hx, $fy($hy + $rTop), $hx - $rX, $fy($hy + $rY), $hx - $rX, $fy($hy - $rY));
                    }
                }
                break;

            case 'side_panels':
                $stream[] = "/GSstrong gs {$acc['pdf']} k";
                $stream[] = ($x + 12 * $scale) . " {$fy($y + $h)} " . round(26 * $scale, 2) . " {$h} re f";
                $stream[] = ($x + $w - 38 * $scale) . " {$fy($y + $h)} " . round(26 * $scale, 2) . " {$h} re f";
                break;

            case 'varsity_split':
                $stream[] = "/GSpat gs {$acc['pdf']} k";
                $stream[] = ($x + $w / 2) . " {$fy($y + $h)} " . ($w / 2) . " {$h} re f";
                break;

            case 'chevron_rise':
                $mx = $x + $w / 2;
                $stream[] = "/GSstrong gs {$acc['pdf']} K " . round(9 * $scale, 2) . ' w';
                $stream[] = ($x + 48 * $scale) . ' ' . $fy($y + 240 * $scale) . " m {$mx} " . $fy($y + 180 * $scale) . ' l ' . ($x + $w - 48 * $scale) . ' ' . $fy($y + 240 * $scale) . ' l S';
                $stream[] = ($x + 38 * $scale) . ' ' . $fy($y + 315 * $scale) . " m {$mx} " . $fy($y + 255 * $scale) . ' l ' . ($x + $w - 38 * $scale) . ' ' . $fy($y + 315 * $scale) . ' l S';
                break;

            case 'retro_hoops':
                $stream[] = "/GSstrong gs {$acc['pdf']} k";
                $stream[] = "{$x} " . $fy($y + 185 * $scale) . " {$w} " . round(24 * $scale, 2) . ' re f';
                $stream[] = "/GSpat gs {$x} " . $fy($y + 216 * $scale) . " {$w} " . round(8 * $scale, 2) . ' re f';
                break;

            case 'minimal_crest':
                $stream[] = "/GSpat gs {$acc['pdf']} K " . max(0.8, round(1.8 * $scale, 2)) . ' w [6 4] 0 d';
                $stream[] = ($x + 45 * $scale) . " {$fy($y + $h - 55 * $scale)} " . ($w - 90 * $scale) . ' ' . ($h - 140 * $scale) . ' re S [] 0 d';
                break;

            case 'circuit':
                $tile = 76 * $scale;
                $u = $tile / 100.0;
                $cols = (int) ceil($w / $tile) + 1;
                $rows = (int) ceil($h / $tile) + 1;
                $stream[] = sprintf('/GSpat gs %s K %.2f w', $acc['pdf'], max(0.8, 1.6 * $scale));
                for ($r = 0; $r < $rows; $r++) {
                    for ($c = 0; $c < $cols; $c++) {
                        $tx = $x + $c * $tile;
                        $ty = $y + $r * $tile;
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l %.2f %.2f l S', $tx, $fy($ty + 25 * $u), $tx + 32 * $u, $fy($ty + 25 * $u), $tx + 48 * $u, $fy($ty + 42 * $u), $tx + 80 * $u, $fy($ty + 42 * $u));
                        $stream[] = sprintf('%.2f %.2f m %.2f %.2f l %.2f %.2f l %.2f %.2f l S', $tx + 20 * $u, $fy($ty + 80 * $u), $tx + 55 * $u, $fy($ty + 80 * $u), $tx + 72 * $u, $fy($ty + 62 * $u), $tx + 100 * $u, $fy($ty + 62 * $u));
                    }
                }
                break;

            default:
                break;
        }
        $stream[] = '/GSfull gs';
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
        string $garmentType,
        string $gradientAngle = 'diagonal'
    ): void {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $mx = $x + $w / 2;
        $neckDepth = ($side === 'front' && $collarStyle === 'vneck') ? 54 : 24;

        $buildOutline = function () use ($x, $y, $w, $h, $mx, $neckDepth, $fy, $garmentType): string {
            if ($garmentType === 'bag') {
                return implode(' ', [
                    ($x + 18) . " {$fy($y + 18)} m",
                    ($x + $w - 18) . " {$fy($y + 18)} l",
                    ($x + $w - 28) . " {$fy($y + $h - 10)} l",
                    ($x + 28) . " {$fy($y + $h - 10)} l h",
                ]);
            }
            if ($garmentType === 'cap') {
                return implode(' ', [
                    ($x + 30) . " {$fy($y + $h - 24)} m",
                    ($x + 42) . " {$fy($y + 60)} " . ($x + $w - 42) . " {$fy($y + 60)} " . ($x + $w - 30) . " {$fy($y + $h - 24)} c h",
                ]);
            }
            return implode(' ', [
                ($x + 102) . " {$fy($y)} m",
                "{$mx} {$fy($y + $neckDepth)} l",
                ($x + $w - 102) . " {$fy($y)} l",
                ($x + $w - 14) . " {$fy($y + 28)} l",
                ($x + $w - 14) . " {$fy($y + $h - 6)} l",
                ($x + 14) . " {$fy($y + $h - 6)} l",
                ($x + 14) . " {$fy($y + 28)} l h",
            ]);
        };

        $stream[] = 'q';
        $stream[] = $buildOutline() . ' W n';
        self::appendPdfSmoothGradient($stream, $pageH, $x, $y, $w, $h, $c1, $c2, $gradientAngle);
        self::appendPdfPattern($stream, $pageH, $x, $y, $w, $h, $acc, $pattern, 1.0);
        $stream[] = 'Q';

        if ($garmentType !== 'bag' && $garmentType !== 'cap') {
            $stream[] = "/GSfull gs {$col['pdf']} K 4 w";
            $stream[] = ($x + 102) . " {$fy($y)} m {$mx} {$fy($y + $neckDepth)} l " . ($x + $w - 102) . " {$fy($y)} l S";
        }

        $stream[] = '/GSfull gs 0 0 0 0.85 K 1.1 w [5 3] 0 d';
        $stream[] = $buildOutline() . ' S [] 0 d';
    }

    private static function appendPdfSleeve(
        array &$stream,
        int $pageH,
        float $x,
        float $y,
        float $w,
        float $h,
        array $c1,
        array $c2,
        array $cuff,
        array $acc,
        string $pattern,
        string $gradientAngle,
        bool $stripe,
        string $sleeveText
    ): void {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $sleeveClip = implode(' ', [
            ($x + 22) . ' ' . $fy($y + $h - 32) . ' m',
            ($x + 70) . ' ' . $fy($y + 8) . ' ' . ($x + $w - 70) . ' ' . $fy($y + 8) . ' ' . ($x + $w - 22) . ' ' . $fy($y + $h - 32) . ' c',
            ($x + $w - 36) . ' ' . $fy($y + $h - 4) . ' l',
            ($x + 36) . ' ' . $fy($y + $h - 4) . ' l h',
        ]);

        $stream[] = 'q';
        $stream[] = $sleeveClip . ' W n';
        self::appendPdfSmoothGradient($stream, $pageH, $x, $y + 12, $w, $h - 14, $c1, $c2, $gradientAngle);
        self::appendPdfPattern($stream, $pageH, $x, $y + 10, $w, $h - 16, $acc, $pattern, 0.72);
        $stream[] = "/GSfull gs {$cuff['pdf']} k";
        $stream[] = "{$x} {$fy($y + $h)} {$w} 24 re f";
        if ($stripe) {
            $stream[] = "{$acc['pdf']} K 6 w";
            $stream[] = ($x + 115) . ' ' . $fy($y + 24) . ' m ' . ($x + $w - 115) . ' ' . $fy($y + 24) . ' l S';
        }
        $stream[] = 'Q';

        $stream[] = '/GSfull gs 0 0 0 0.85 K 1 w [5 3] 0 d';
        $stream[] = $sleeveClip . ' S [] 0 d';
        if ($sleeveText !== '') {
            $stream[] = 'BT /F2 11 Tf 0 0 0 0 k ' . ($x + 136) . ' ' . $fy($y + 112) . " Td ({$sleeveText}) Tj ET";
        }
    }

    private static function appendPdfAssembledMockup(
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
        array $cuff,
        string $pattern,
        string $collarStyle,
        string $side,
        string $garmentType,
        string $gradientAngle = 'diagonal'
    ): void {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $mx = $x + $w / 2;

        if ($garmentType === 'bag') {
            $silhouette = implode(' ', [
                ($x + 34) . " {$fy($y + 62)} m",
                ($x + $w - 34) . " {$fy($y + 62)} l",
                ($x + $w - 42) . " {$fy($y + $h - 8)} l",
                ($x + 42) . " {$fy($y + $h - 8)} l h",
            ]);
            // Tote handles
            $stream[] = '/GSfull gs 0.3 0.25 0.2 0.65 K 6 w 1 J';
            $stream[] = ($x + 68) . " {$fy($y + 64)} m " . ($x + 68) . " {$fy($y + 18)} " . ($mx) . " {$fy($y + 10)} " . ($x + $w - 68) . " {$fy($y + 18)} c " . ($x + $w - 68) . " {$fy($y + 64)} l S";
        } elseif ($garmentType === 'cap') {
            $silhouette = implode(' ', [
                ($x + 38) . " {$fy($y + 150)} m",
                ($x + 48) . " {$fy($y + 42)} " . ($x + $w - 48) . " {$fy($y + 42)} " . ($x + $w - 38) . " {$fy($y + 150)} c h",
            ]);
        } elseif ($garmentType === 'hoodie') {
            $silhouette = implode(' ', [
                ($x + 54) . " {$fy($y + 24)} m",
                ($x + 76) . " {$fy($y + 34)} l",
                ($x + 104) . " {$fy($y + 34)} l",
                ($x + 126) . " {$fy($y + 24)} l",
                ($x + 174) . " {$fy($y + 52)} l",
                ($x + 162) . " {$fy($y + 132)} l",
                ($x + 138) . " {$fy($y + 122)} l",
                ($x + 138) . " {$fy($y + $h - 8)} l",
                ($x + 42) . " {$fy($y + $h - 8)} l",
                ($x + 42) . " {$fy($y + 122)} l",
                ($x + 18) . " {$fy($y + 132)} l",
                ($x + 6) . " {$fy($y + 52)} l h",
            ]);
        } else {
            $silhouette = implode(' ', [
                ($x + 54) . " {$fy($y + 12)} m",
                ($x + 76) . " {$fy($y + 26)} l",
                ($x + 104) . " {$fy($y + 26)} l",
                ($x + 126) . " {$fy($y + 12)} l",
                ($x + 172) . " {$fy($y + 42)} l",
                ($x + 154) . " {$fy($y + 84)} l",
                ($x + 136) . " {$fy($y + 72)} l",
                ($x + 136) . " {$fy($y + $h - 8)} l",
                ($x + 44) . " {$fy($y + $h - 8)} l",
                ($x + 44) . " {$fy($y + 72)} l",
                ($x + 26) . " {$fy($y + 84)} l",
                ($x + 8) . " {$fy($y + 42)} l h",
            ]);
        }

        $stream[] = 'q';
        $stream[] = $silhouette . ' W n';
        self::appendPdfSmoothGradient($stream, $pageH, $x, $y + 8, $w, $h - 12, $c1, $c2, $gradientAngle);
        self::appendPdfPattern($stream, $pageH, $x, $y + 8, $w, $h - 12, $acc, $pattern, 0.52);
        $stream[] = 'Q';

        if ($garmentType === 'cap' && $side === 'front') {
            $stream[] = "/GSfull gs {$c1['pdf']} k";
            $stream[] = ($x + 30) . " {$fy($y + 150)} m " . ($x + 60) . " {$fy($y + 185)} " . ($x + $w - 60) . " {$fy($y + 185)} " . ($x + $w - 30) . " {$fy($y + 150)} c h f";
        } elseif ($garmentType !== 'bag' && $garmentType !== 'cap') {
            $neckD = ($side === 'front' && $collarStyle === 'vneck' && $garmentType === 'jersey') ? 36 : 24;
            $topY = $garmentType === 'hoodie' ? $y + 24 : $y + 20;
            $stream[] = "/GSfull gs {$col['pdf']} k";
            $stream[] = ($x + 72) . " {$fy($topY)} m {$mx} {$fy($topY + $neckD - 14)} l " . ($x + 108) . " {$fy($topY)} l f";
            if ($garmentType === 'jersey') {
                $stream[] = "{$cuff['pdf']} K 3.5 w";
                $stream[] = ($x + 8) . " {$fy($y + 42)} m " . ($x + 26) . " {$fy($y + 84)} l S";
                $stream[] = ($x + 172) . " {$fy($y + 42)} m " . ($x + 154) . " {$fy($y + 84)} l S";
            }
        }

        $stream[] = '/GSfull gs 0.35 0.25 0.15 0.4 K 1 w';
        $stream[] = $silhouette . ' S';
    }

    private static function appendCanvasVectorTexts(array &$stream, int $pageH, array $canvasJson, float $x, float $y, string $heading): void
    {
        $fy = fn (float $val) => round($pageH - $val, 2);
        $objects = $canvasJson['objects'] ?? [];
        $stream[] = "BT /F2 8 Tf /GSfull gs 0.2 0.05 0 0 k {$x} {$fy($y)} Td ({$heading}:) Tj ET";
        $curY = $y + 13;
        $count = 0;
        foreach ($objects as $obj) {
            $type = $obj['type'] ?? '';
            if (in_array($type, ['i-text', 'text', 'textbox'], true) && !empty($obj['text'])) {
                $txt = self::pdfEscape(str_replace(["\r", "\n"], ' ', (string) $obj['text']));
                $cmyk = ColorConverter::hexToCmyk($obj['fill'] ?? '#FFFFFF');
                $line = self::pdfEscape(substr("{$txt} [{$cmyk['short']}]", 0, 32));
                $stream[] = "BT /F1 7.5 Tf 0.1 0.05 0 0.15 k {$x} {$fy($curY)} Td (- {$line}) Tj ET";
                $curY += 11;
                $count++;
                if ($count >= 6) {
                    break;
                }
            }
        }
        if ($count === 0) {
            $stream[] = "BT /F1 7.5 Tf 0.1 0 0 0.3 k {$x} {$fy($curY)} Td (Vector artwork embedded) Tj ET";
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

    private static function toDataUri(
        ?string $source,
        int $x = 45,
        int $y = 65,
        int $w = 210,
        int $h = 260,
        float $rotDeg = 0,
        float $rotCx = 0,
        float $rotCy = 0
    ): string {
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
        $transform = $rotDeg != 0.0 ? " transform=\"rotate({$rotDeg} {$rotCx} {$rotCy})\"" : '';
        return "<image href=\"{$safe}\" x=\"{$x}\" y=\"{$y}\" width=\"{$w}\" height=\"{$h}\" preserveAspectRatio=\"xMidYMid meet\"{$transform} />";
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

        return [
            'imageId' => $imgId,
            'objects' => [
                $maskId => "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length " . strlen($alphaZ) . " >>\nstream\n{$alphaZ}\nendstream",
                $imgId => "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace /DeviceRGB /BitsPerComponent 8 /SMask {$maskId} 0 R /Filter /FlateDecode /Length " . strlen($rgbZ) . " >>\nstream\n{$rgbZ}\nendstream",
            ],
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
            'geometric_shards' => "<rect x='0' y='0' width='300' height='365' fill='url(#aiPatShards)'/>",
            'polygonal_web' => "<rect x='0' y='0' width='300' height='365' fill='url(#aiPatWeb)'/>",
            'camo_splash' => "<rect x='0' y='0' width='300' height='365' fill='url(#aiPatCamo)'/>",
            'hex_mesh' => "<rect x='0' y='0' width='300' height='365' fill='url(#aiPatHex)'/>",
            'minimal_crest' => "<rect x='40' y='45' width='220' height='275' rx='18' fill='none' stroke='{$acc}' stroke-width='2' stroke-dasharray='8 5' opacity='0.45'/>",
            'circuit' => "<rect x='0' y='0' width='300' height='365' fill='url(#aiPatCircuit)'/>",
            default => '',
        };
    }

    private static function pdfEscape(string $str): string
    {
        $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $str) ?? '';
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }
}
