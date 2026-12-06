<?php

namespace App\Services;

class ColorConverter
{
    private const NAMED_HEX_MAP = [
        'obsidian black' => '#0F172A',
        'electric violet' => '#7C3AED',
        'arctic white' => '#F8FAFC',
        'midnight indigo' => '#1E1B4B',
        'forest emerald' => '#064E3B',
        'forest green' => '#064E3B',
        'crimson ruby' => '#881337',
        'heather charcoal' => '#374151',
        'royal violet' => '#4C1D95',
        'teal matrix' => '#0D9488',
        'white' => '#FFFFFF',
        'black' => '#000000',
    ];

    public static function resolveHex(?string $color, string $fallback = '#0F172A'): string
    {
        $raw = trim((string) $color);
        if ($raw === '') {
            return $fallback;
        }

        if (preg_match('/^#([0-9a-fA-F]{3})$/', $raw, $m)) {
            $h = $m[1];
            return '#' . strtoupper($h[0].$h[0].$h[1].$h[1].$h[2].$h[2]);
        }

        if (preg_match('/^#([0-9a-fA-F]{6})$/', $raw)) {
            return strtoupper($raw);
        }

        $lower = strtolower($raw);
        if (isset(self::NAMED_HEX_MAP[$lower])) {
            return self::NAMED_HEX_MAP[$lower];
        }

        return $fallback;
    }

    /**
     * Convert HEX or named color into percentage CMYK array + formatted strings.
     */
    public static function hexToCmyk(?string $color, string $fallback = '#0F172A'): array
    {
        $hex = self::resolveHex($color, $fallback);
        $r = hexdec(substr($hex, 1, 2)) / 255;
        $g = hexdec(substr($hex, 3, 2)) / 255;
        $b = hexdec(substr($hex, 5, 2)) / 255;

        $k = 1.0 - max($r, $g, $b);
        if ($k >= 0.9999) {
            $c = 0;
            $m = 0;
            $y = 0;
            $kPct = 100;
        } else {
            $denom = 1.0 - $k;
            $c = (int) round(((1.0 - $r - $k) / $denom) * 100);
            $m = (int) round(((1.0 - $g - $k) / $denom) * 100);
            $y = (int) round(((1.0 - $b - $k) / $denom) * 100);
            $kPct = (int) round($k * 100);
        }

        return [
            'hex' => $hex,
            'c' => $c,
            'm' => $m,
            'y' => $y,
            'k' => $kPct,
            'formatted' => "CMYK({$c}, {$m}, {$y}, {$kPct})",
            'short' => "C{$c} M{$m} Y{$y} K{$kPct}",
            'pdf' => sprintf('%.3f %.3f %.3f %.3f', $c / 100, $m / 100, $y / 100, $kPct / 100),
        ];
    }

    public static function formatCmyk(?string $color, string $fallback = '#0F172A'): string
    {
        return self::hexToCmyk($color, $fallback)['formatted'];
    }

    public static function formatShort(?string $color, string $fallback = '#0F172A'): string
    {
        return self::hexToCmyk($color, $fallback)['short'];
    }
}
