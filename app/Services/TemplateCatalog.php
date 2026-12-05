<?php

namespace App\Services;

class TemplateCatalog
{
    /**
     * Curated multi-stop gradient presets available across all garment bodies.
     */
    public static function gradientPresets(): array
    {
        return [
            ['id' => 'midnight_cyber', 'name' => 'Midnight Cyber', 'c1' => '#0F172A', 'c2' => '#1D4ED8', 'angle' => 'diagonal'],
            ['id' => 'crimson_inferno', 'name' => 'Crimson Inferno', 'c1' => '#DC2626', 'c2' => '#450A0A', 'angle' => 'vertical'],
            ['id' => 'royal_violet', 'name' => 'Royal Violet', 'c1' => '#4C1D95', 'c2' => '#06B6D4', 'angle' => 'diagonal'],
            ['id' => 'teal_surge', 'name' => 'Teal Matrix', 'c1' => '#0D9488', 'c2' => '#0F172A', 'angle' => 'vertical'],
            ['id' => 'steel_frost', 'name' => 'Steel Frost', 'c1' => '#1E293B', 'c2' => '#60A5FA', 'angle' => 'vertical'],
            ['id' => 'obsidian_carbon', 'name' => 'Obsidian Carbon', 'c1' => '#18181B', 'c2' => '#09090B', 'angle' => 'diagonal'],
            ['id' => 'emerald_venom', 'name' => 'Emerald Venom', 'c1' => '#059669', 'c2' => '#022C22', 'angle' => 'vertical'],
            ['id' => 'solar_amber', 'name' => 'Solar Amber', 'c1' => '#D97706', 'c2' => '#1E1B4B', 'angle' => 'diagonal'],
            ['id' => 'arctic_pearl', 'name' => 'Arctic Pearl', 'c1' => '#FFFFFF', 'c2' => '#CBD5E1', 'angle' => 'vertical'],
            ['id' => 'coral_blaze', 'name' => 'Coral Blaze', 'c1' => '#F43F5E', 'c2' => '#312E81', 'angle' => 'diagonal'],
            ['id' => 'volt_esports', 'name' => 'Volt Esports', 'c1' => '#111827', 'c2' => '#65A30D', 'angle' => 'diagonal'],
            ['id' => 'galaxy_plum', 'name' => 'Galaxy Plum', 'c1' => '#701A75', 'c2' => '#0F172A', 'angle' => 'radial'],
            ['id' => 'ocean_depth', 'name' => 'Ocean Depth', 'c1' => '#0369A1', 'c2' => '#090D16', 'angle' => 'vertical'],
            ['id' => 'copper_titanium', 'name' => 'Copper Titanium', 'c1' => '#9A3412', 'c2' => '#1F2937', 'angle' => 'diagonal'],
        ];
    }

    /**
     * Product metadata for catalog tabs.
     */
    public static function categories(): array
    {
        return [
            'all' => ['key' => 'all', 'label' => 'All Templates', 'icon' => '✨'],
            'jersey' => ['key' => 'jersey', 'label' => 'Esports & Sports Jerseys', 'icon' => '🎽'],
            'tshirt' => ['key' => 'tshirt', 'label' => 'Cotton T-Shirts', 'icon' => '👕'],
            'hoodie' => ['key' => 'hoodie', 'label' => 'Heavyweight Hoodies', 'icon' => '🧥'],
            'bag' => ['key' => 'bag', 'label' => 'Canvas Tote Bags', 'icon' => '👜'],
            'cap' => ['key' => 'cap', 'label' => 'Snapback Caps', 'icon' => '🧢'],
        ];
    }

    /**
     * Find a single template by ID.
     */
    public static function find(?string $id): ?array
    {
        if (empty($id)) {
            return null;
        }
        foreach (self::all() as $tpl) {
            if ($tpl['id'] === $id) {
                return $tpl;
            }
        }
        return null;
    }

    /**
     * Generate a crisp vector crest/logo SVG data URI that users can swap, resize, or customize.
     */
    public static function buildCrestSvg(string $style, string $initials, string $primary, string $accent): string
    {
        $init = htmlspecialchars(strtoupper(substr($initials, 0, 4)), ENT_QUOTES, 'UTF-8');
        $p = htmlspecialchars($primary, ENT_QUOTES, 'UTF-8');
        $a = htmlspecialchars($accent, ENT_QUOTES, 'UTF-8');

        $inner = match ($style) {
            'shield' => "<path d='M100 18 L170 44 V102 C170 144 138 172 100 186 C62 172 30 144 30 102 V44 Z' fill='{$p}' stroke='{$a}' stroke-width='8'/><path d='M100 32 L154 52 V98 C154 132 128 154 100 166 Z' fill='{$a}' opacity='0.22'/><text x='100' y='114' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='44' font-weight='900' fill='#FFFFFF' text-anchor='middle' letter-spacing='2'>{$init}</text>",
            'wings' => "<polygon points='100,24 176,60 156,144 100,178 44,144 24,60' fill='{$p}' stroke='{$a}' stroke-width='7'/><path d='M42 74 L86 92 L42 110 Z M158 74 L114 92 L158 110 Z' fill='{$a}'/><circle cx='100' cy='100' r='36' fill='#0F172A' stroke='#FFFFFF' stroke-width='3'/><text x='100' y='111' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='28' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
            'hex' => "<polygon points='100,16 172,58 172,142 100,184 28,142 28,58' fill='{$p}' stroke='{$a}' stroke-width='8'/><polygon points='100,32 158,66 158,134 100,168 42,134 42,66' fill='none' stroke='#FFFFFF' stroke-width='2.5' stroke-dasharray='8 5'/><text x='100' y='114' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='40' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
            'bolt' => "<circle cx='100' cy='100' r='82' fill='{$p}' stroke='{$a}' stroke-width='8'/><polygon points='114,32 62,108 98,108 84,168 138,90 102,90' fill='{$a}' opacity='0.95'/><text x='100' y='115' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='34' font-weight='900' fill='#FFFFFF' stroke='#0F172A' stroke-width='2' text-anchor='middle'>{$init}</text>",
            'laurel' => "<circle cx='100' cy='100' r='78' fill='{$p}' stroke='{$a}' stroke-width='7'/><circle cx='100' cy='100' r='64' fill='none' stroke='#FFFFFF' stroke-width='2' stroke-dasharray='10 6'/><path d='M48 136 C32 105 38 72 60 54 M152 136 C168 105 162 72 140 54' fill='none' stroke='{$a}' stroke-width='8' stroke-linecap='round'/><text x='100' y='112' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='38' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
            'crown' => "<rect x='26' y='26' width='148' height='148' rx='32' fill='{$p}' stroke='{$a}' stroke-width='8'/><polygon points='54,82 70,48 100,72 130,48 146,82 146,96 54,96' fill='{$a}'/><text x='100' y='142' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='38' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
            'circuit' => "<rect x='24' y='24' width='152' height='152' rx='24' fill='{$p}' stroke='{$a}' stroke-width='7'/><path d='M24 72 H64 L80 56 H120 L136 72 H176 M24 128 H64 L80 144 H120 L136 128 H176' fill='none' stroke='{$a}' stroke-width='3' opacity='0.65'/><circle cx='100' cy='100' r='36' fill='#0B1120' stroke='{$a}' stroke-width='4'/><text x='100' y='111' font-family=\"'Space Grotesk', sans-serif\" font-size='28' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
            default => "<circle cx='100' cy='100' r='82' fill='{$p}' stroke='{$a}' stroke-width='8'/><circle cx='100' cy='100' r='64' fill='none' stroke='#FFFFFF' stroke-width='2.5' opacity='0.5'/><text x='100' y='113' font-family=\"'Space Grotesk', Impact, sans-serif\" font-size='42' font-weight='900' fill='#FFFFFF' text-anchor='middle'>{$init}</text>",
        };

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' width='200' height='200'>{$inner}</svg>";
        return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
    }

    /**
     * All 100+ pre-designed templates (20 per product across Jersey, T-Shirt, Hoodie, Tote Bag, Cap).
     */
    public static function all(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $templates = array_merge(
            self::jerseyTemplates(),
            self::tshirtTemplates(),
            self::hoodieTemplates(),
            self::bagTemplates(),
            self::capTemplates()
        );

        foreach ($templates as &$tpl) {
            $tpl['crest_svg'] = self::buildCrestSvg(
                $tpl['crest_style'],
                $tpl['crest_initials'],
                $tpl['crest_bg'] ?? $tpl['color_primary'],
                $tpl['accent_color']
            );
        }

        return $cached = $templates;
    }

    private static function make(
        string $id,
        string $productType,
        string $name,
        string $subtitle,
        string $categoryTag,
        string $c1,
        string $c2,
        string $angle,
        string $pattern,
        string $accent,
        string $fabric,
        string $crestStyle,
        string $initials,
        string $teamText,
        string $sponsorText,
        ?string $frontNumber,
        string $backName,
        string $backNumber,
        ?string $backSub = null,
        string $textColor = '#FFFFFF',
        string $logoPos = 'chest_left',
        ?string $crestBg = null,
        string $fontFamily = "'Space Grotesk', sans-serif"
    ): array {
        $labels = [
            'jersey' => 'Esports & Sports Jersey',
            'tshirt' => 'Cotton T-Shirt',
            'hoodie' => 'Heavyweight Hoodie',
            'bag' => 'Canvas Tote Bag',
            'cap' => 'Snapback Cap',
        ];

        return [
            'id' => $id,
            'product_type' => $productType,
            'product_label' => $labels[$productType] ?? 'Custom Merch',
            'name' => $name,
            'subtitle' => $subtitle,
            'category_tag' => $categoryTag,
            'color_mode' => 'gradient',
            'color_primary' => $c1,
            'color_secondary' => $c2,
            'gradient_angle' => $angle,
            'pattern' => $pattern,
            'accent_color' => $accent,
            'recommended_fabric' => $fabric,
            'crest_style' => $crestStyle,
            'crest_initials' => $initials,
            'crest_bg' => $crestBg ?? $c1,
            'front' => [
                'logo_pos' => $logoPos,
                'team_text' => $teamText,
                'sponsor_text' => $sponsorText,
                'number_text' => $frontNumber,
                'text_color' => $textColor,
                'font_family' => $fontFamily,
            ],
            'back' => [
                'player_name' => $backName,
                'player_number' => $backNumber,
                'sub_text' => $backSub,
                'text_color' => $textColor,
                'font_family' => $fontFamily,
            ],
        ];
    }

    /**
     * 20 Pro Jersey Templates (inspired by the uploaded mockups + esports/varsity kits).
     */
    private static function jerseyTemplates(): array
    {
        return [
            self::make('jersey-01-crimson-champions', 'jersey', 'Crimson Geometric Champions', 'Sublimated geometric shards + shoulder stripes', 'Football Kit', '#DC2626', '#7F1D1D', 'vertical', 'geometric_shards', '#F8FAFC', 'Brush Jacquard (185 GSM)', 'shield', 'FC', 'CHAMPIONS', 'YOUR SPONSOR', null, 'PLAYER NAME', '10', 'CHAMPIONS', '#FFFFFF', 'chest_left', '#991B1B', 'Impact, sans-serif'),
            self::make('jersey-02-arctic-coral-vneck', 'jersey', 'Arctic Coral Striker Kit', 'Pearl gradient + coral/navy side & shoulder panels', 'Match Kit', '#FFFFFF', '#E2E8F0', 'vertical', 'side_panels', '#FB7185', 'Leaf Jacquard (190 GSM)', 'shield', 'FC', 'YOUR TEAM NAME', 'PRO LEAGUE', null, 'YOUR PLAYER NAME', '11', 'CLUB EDITION', '#0F172A', 'chest_left', '#0F172A', "'Space Grotesk', sans-serif"),
            self::make('jersey-03-teal-matrix-pro', 'jersey', 'Teal Matrix Halftone 10', 'Teal-cyan triangle fade + front chest number', 'Tournament Kit', '#0D9488', '#134E4A', 'vertical', 'geometric_shards', '#FFFFFF', 'Honeycomb (180 GSM)', 'hex', 'TM', 'TEAM CLUB', 'OFFICIAL KIT', '10', 'PLAYER', '10', 'PRO SERIES', '#FFFFFF', 'chest_left', '#0F766E', 'Impact, sans-serif'),
            self::make('jersey-04-steel-shatter-web', 'jersey', 'Steel Shatter Web Kit', 'Navy-steel gradient + polygonal web overlay', 'Esports & Football', '#1E293B', '#60A5FA', 'vertical', 'polygonal_web', '#93C5FD', 'Mesh (165 GSM)', 'laurel', 'SW', 'SPONSOR', 'PREMIER CLUB', null, 'PLAYER', '10', 'EST. 2026', '#F8FAFC', 'chest_left', '#1E3A8A', "'Space Grotesk', sans-serif"),
            self::make('jersey-05-midnight-camo-splash', 'jersey', 'Midnight Royal Camo Splash', 'Deep navy-royal camo splash + sky collar', 'Esports Pro', '#0B132B', '#1D4ED8', 'diagonal', 'camo_splash', '#38BDF8', 'Brush Jacquard (185 GSM)', 'laurel', 'MC', 'SPONSOR', 'SOCCER CLUB', null, 'PLAYER', '8', 'LIMITED KIT', '#FFFFFF', 'chest_left', '#0284C7', 'Impact, sans-serif'),
            self::make('jersey-06-obsidian-crimson-slash', 'jersey', 'Obsidian Crimson Diagonal', 'Carbon-black gradient + crimson diagonal speed cuts', 'Night Derby', '#1E293B', '#09090B', 'diagonal', 'diagonal_slash', '#EF4444', 'Leaf Jacquard (190 GSM)', 'shield', 'OC', 'TEAM NAME', 'SPONSOR', null, 'PLAYER', '10', 'DERBY EDITION', '#FFFFFF', 'chest_left', '#DC2626', 'Impact, sans-serif'),
            self::make('jersey-07-titan-chevron-v', 'jersey', 'Titan Stealth Halftone V', 'Slate-navy chevron halftone + fiery orange accents', 'Cyber Athletics', '#0F172A', '#334155', 'vertical', 'halftone_v', '#F97316', 'Honeycomb (180 GSM)', 'wings', 'SP', 'SPORT', 'PRO ATHLETICS', null, 'PLAYER', '07', 'APEX FIT', '#FFFFFF', 'chest_center', '#EA580C', "'Space Grotesk', sans-serif"),
            self::make('jersey-08-royal-violet-cyber', 'jersey', 'Royal Violet Cyber Stripes', 'Electric violet to deep indigo + cyan speed bars', 'Esports Pro', '#7C3AED', '#1E1B4B', 'diagonal', 'cyber_stripes', '#06B6D4', 'Mesh (165 GSM)', 'bolt', 'CY', 'CYBER HAWKS', 'TECH ARENA', null, 'GAMERTAG', '99', 'ESPORTS 26', '#FFFFFF', 'chest_left', '#4C1D95', "'Space Grotesk', sans-serif"),
            self::make('jersey-09-emerald-serpent', 'jersey', 'Emerald Serpent Hex', 'Emerald-forest gradient + neon mint honeycomb', 'Campus League', '#059669', '#022C22', 'vertical', 'hex_mesh', '#34D399', 'Honeycomb (180 GSM)', 'hex', 'EM', 'EMERALD FC', 'CAMPUS CUP', null, 'CAPTAIN', '04', 'GREEN LINE', '#FFFFFF', 'chest_left', '#065F46', "'Space Grotesk', sans-serif"),
            self::make('jersey-10-golden-phoenix', 'jersey', 'Golden Phoenix Varsity', 'Amber-gold to charcoal gradient + wing chevrons', 'Championship', '#D97706', '#111827', 'vertical', 'chevron_rise', '#FBBF24', 'Brush Jacquard (185 GSM)', 'crown', 'GP', 'PHOENIX', 'GOLD DIVISION', null, 'MVP PLAYER', '01', 'CHAMPIONS', '#FFFFFF', 'chest_left', '#B45309', 'Impact, sans-serif'),
            self::make('jersey-11-sunset-blaze', 'jersey', 'Sunset Blaze Split', 'Rose-coral to midnight indigo split kit', 'Tournament Kit', '#F43F5E', '#312E81', 'diagonal', 'varsity_split', '#FDA4AF', 'Leaf Jacquard (190 GSM)', 'wings', 'SB', 'BLAZE UNITED', 'SUMMIT CUP', null, 'STRIKER', '09', 'BLAZE 26', '#FFFFFF', 'chest_left', '#BE123C', "'Space Grotesk', sans-serif"),
            self::make('jersey-12-cobalt-hoops', 'jersey', 'Cobalt Heritage Hoops', 'Sky-blue to royal navy gradient + crisp chest hoops', 'Classic FC', '#0284C7', '#0F172A', 'vertical', 'retro_hoops', '#E0F2FE', 'Honeycomb (180 GSM)', 'laurel', 'CH', 'VARSITY XI', 'HERITAGE 1921', null, 'MIDFIELD', '06', 'OLD SCHOOL', '#FFFFFF', 'chest_left', '#0369A1', "'Times New Roman', serif"),
            self::make('jersey-13-toxic-volt-esports', 'jersey', 'Toxic Volt Arena', 'Carbon-black to lime-volt gradient + cyber slashes', 'Esports Pro', '#111827', '#4D7C0F', 'diagonal', 'diagonal_slash', '#A3E635', 'Mesh (165 GSM)', 'bolt', 'TV', 'VOLT SQUAD', 'ARENA PRO', '26', 'SHADOW', '77', 'PRO LEAGUE', '#ECFCCB', 'chest_left', '#365314', 'Impact, sans-serif'),
            self::make('jersey-14-crimson-samurai', 'jersey', 'Crimson Samurai Rising', 'Scarlet to obsidian fade + triple rising chevrons', 'Combat & Sports', '#991B1B', '#09090B', 'vertical', 'chevron_rise', '#FCA5A5', 'Brush Jacquard (185 GSM)', 'shield', 'SR', 'SAMURAI XI', 'RONIN SPORTS', null, 'RONIN', '17', 'HONOR KIT', '#FFFFFF', 'chest_left', '#7F1D1D', 'Impact, sans-serif'),
            self::make('jersey-15-glacial-ice', 'jersey', 'Glacial Ice Velocity', 'Ice-cyan to slate gradient + polygonal shatter', 'Winter Cup', '#E0F2FE', '#0284C7', 'vertical', 'polygonal_web', '#0F172A', 'Leaf Jacquard (190 GSM)', 'hex', 'GI', 'ICE WOLVES', 'ARCTIC TECH', null, 'FROST', '12', 'POLAR KIT', '#0F172A', 'chest_left', '#0369A1', "'Space Grotesk', sans-serif"),
            self::make('jersey-16-indigo-galactic', 'jersey', 'Indigo Galactic Matrix', 'Deep space indigo to violet + circuit hex overlay', 'Tech Fest Kit', '#312E81', '#090D16', 'radial', 'hex_mesh', '#A78BFA', 'Honeycomb (180 GSM)', 'circuit', 'IG', 'GALACTIC', 'CSE ROSTER', null, 'DEV LEAD', '42', 'CODE CUP', '#EDE9FE', 'chest_left', '#4338CA', "'Space Grotesk', sans-serif"),
            self::make('jersey-17-copper-carbon', 'jersey', 'Copper Carbon Striker', 'Burnt copper to charcoal gradient + side speed panels', 'Athletic Pro', '#9A3412', '#1F2937', 'diagonal', 'side_panels', '#FB923C', 'Brush Jacquard (185 GSM)', 'shield', 'CC', 'TITANS FC', 'CARBON TECH', null, 'TITAN', '05', 'STRENGTH', '#FFFFFF', 'chest_left', '#7C2D12', 'Impact, sans-serif'),
            self::make('jersey-18-aqua-wave-fc', 'jersey', 'Aqua Wave Coastal FC', 'Aqua-turquoise to deep ocean + camo splash', 'Cricket & Futsal', '#06B6D4', '#0C4A6E', 'vertical', 'camo_splash', '#67E8F9', 'Mesh (165 GSM)', 'wings', 'AW', 'AQUA WAVE', 'COASTAL CUP', null, 'ALLROUNDER', '18', 'T20 KIT', '#FFFFFF', 'chest_left', '#0E7490', "'Space Grotesk', sans-serif"),
            self::make('jersey-19-obsidian-gold-elite', 'jersey', 'Obsidian Gold Elite', 'Matte black-graphite fade + royal gold diagonal', 'VIP Champions', '#1F2937', '#030712', 'diagonal', 'diagonal_slash', '#F59E0B', 'Leaf Jacquard (190 GSM)', 'crown', 'OG', 'ELITE CLUB', 'GOLD SPONSOR', null, 'LEGEND', '01', 'VIP SERIES', '#FEF3C7', 'chest_left', '#B45309', "'Times New Roman', serif"),
            self::make('jersey-20-magenta-neon-pulse', 'jersey', 'Magenta Neon Pulse', 'Hot magenta to midnight purple + halftone V', 'Esports Women/Open', '#DB2777', '#1E1B4B', 'diagonal', 'halftone_v', '#F472B6', 'Honeycomb (180 GSM)', 'bolt', 'MP', 'NEON PULSE', 'STAR LEAGUE', '24', 'ACE PLAYER', '24', 'PULSE 26', '#FFFFFF', 'chest_left', '#9D174D', "'Space Grotesk', sans-serif"),
        ];
    }

    /**
     * 20 Editable T-Shirt Templates.
     */
    private static function tshirtTemplates(): array
    {
        return [
            self::make('tshirt-01-cse-cyber-fest', 'tshirt', 'CSE Tech Fest Gradient Tee', 'Violet-indigo fade + crest badge & event back drop', 'Tech Fest', '#312E81', '#0F172A', 'diagonal', 'polygonal_web', '#38BDF8', '100% Combed Compact Cotton (220 GSM)', 'circuit', 'CSE', 'CSE DAY 2026', 'BUILD • SHIP • SCALE', null, 'DEV CREW', '26', 'BATCH 2026', '#FFFFFF', 'chest_center'),
            self::make('tshirt-02-varsity-heritage', 'tshirt', 'Varsity 1921 Laurel Tee', 'Crimson-burgundy fade + classic gold crest', 'Varsity', '#7F1D1D', '#1F2937', 'vertical', 'minimal_crest', '#FBBF24', 'Organic Supima Luxury Cotton (200 GSM)', 'laurel', 'VR', 'YOUR UNIVERSITY', 'EST. 1921 • ALUMNI', null, 'ALUMNI', '21', 'HERITAGE', '#FEF3C7', 'chest_center', null, "'Times New Roman', serif"),
            self::make('tshirt-03-street-boxy-obsidian', 'tshirt', 'Tokyo Boxy Streetwear', 'Charcoal-obsidian gradient + bold back typography', 'Streetwear', '#1E293B', '#09090B', 'vertical', 'diagonal_slash', '#A855F7', 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)', 'hex', 'TY', 'CAMPUS DROP', 'LIMITED ARCHIVE', null, 'STREET CLUB', '00', 'HEAVY 260GSM', '#FFFFFF', 'chest_left'),
            self::make('tshirt-04-robotics-mecha', 'tshirt', 'Robotics Mecha Guild', 'Deep navy-cyan gradient + geometric shards', 'Robotics Club', '#0F172A', '#0369A1', 'diagonal', 'geometric_shards', '#22D3EE', '100% Combed Compact Cotton (220 GSM)', 'circuit', 'RB', 'ROBOTICS LAB', 'ROBOCARNIVAL 26', null, 'ENGINEER', '01', 'AUTONOMOUS', '#E0F2FE', 'chest_center'),
            self::make('tshirt-05-emerald-eco-summit', 'tshirt', 'Eco Green Campus Summit', 'Forest emerald gradient + organic laurel badge', 'Sustainability', '#065F46', '#022C22', 'vertical', 'solid', '#6EE7B7', 'Organic Supima Luxury Cotton (200 GSM)', 'laurel', 'EC', 'GREEN CAMPUS', 'ZERO WASTE CLUB', null, 'VOLUNTEER', '26', 'ECO TEAM', '#ECFDF5', 'chest_center'),
            self::make('tshirt-06-arctic-minimal-crest', 'tshirt', 'Arctic Minimal Chest Logo', 'Pearl-white gradient + crisp left-chest emblem', 'Minimalist', '#FFFFFF', '#E2E8F0', 'vertical', 'minimal_crest', '#4F46E5', '100% Combed Compact Cotton (220 GSM)', 'shield', 'AM', 'YOUR BRAND', 'CLEAN STUDIO CUT', null, 'MEMBER', '07', 'MINIMAL SERIES', '#0F172A', 'chest_left', '#4F46E5'),
            self::make('tshirt-07-sunset-music-fest', 'tshirt', 'Acoustic Night Music Fest', 'Coral-rose to deep indigo + retro sound hoops', 'Cultural Fest', '#E11D48', '#1E1B4B', 'diagonal', 'retro_hoops', '#FDA4AF', 'Single Jersey Ring-Spun Cotton (180 GSM)', 'wings', 'MF', 'CONCERT NIGHT', 'LIVE ON CAMPUS', null, 'BACKSTAGE', '26', 'AUDIO CREW', '#FFFFFF', 'chest_center'),
            self::make('tshirt-08-acm-coding-league', 'tshirt', 'ICPC Coding Guild Tee', 'Graphite-slate fade + neon emerald matrix', 'Competitive Coding', '#111827', '#064E3B', 'diagonal', 'hex_mesh', '#10B981', 'Cotton-Spandex Bi-Stretch Jersey (210 GSM)', 'circuit', 'AC', 'ACM CODING', 'O(1) SOLUTIONS', null, 'CODER', '404', 'ICPC PREP', '#A7F3D0', 'chest_left'),
            self::make('tshirt-09-debate-parliament', 'tshirt', 'Debating Society Gold', 'Royal navy-indigo fade + classic serif crest', 'Debate Club', '#1E3A8A', '#0F172A', 'vertical', 'chevron_rise', '#F59E0B', 'Lacoste Pique Knit Polo Weave (230 GSM)', 'crown', 'DB', 'DEBATE UNION', 'NATIONALS 2026', null, 'SPEAKER', '01', 'ORATOR', '#FEF3C7', 'chest_left', null, "'Times New Roman', serif"),
            self::make('tshirt-10-photography-lens', 'tshirt', 'Shutterbug Media Society', 'Titanium-slate gradient + clean aperture crest', 'Media & Film', '#334155', '#0F172A', 'vertical', 'solid', '#38BDF8', '100% Combed Compact Cotton (220 GSM)', 'hex', 'PM', 'MEDIA CLUB', '35MM ARCHIVE', null, 'DIRECTOR', '24', 'PRESS PASS', '#F8FAFC', 'chest_left'),
            self::make('tshirt-11-hackathon-24h', 'tshirt', '24H Hackathon Sprint Tee', 'Electric purple to cyan gradient + cyber stripes', 'Hackathon', '#6D28D9', '#0891B2', 'diagonal', 'cyber_stripes', '#FDE047', 'Single Jersey Ring-Spun Cotton (180 GSM)', 'bolt', 'HK', 'HACKATHON 26', '24 HOURS NONSTOP', null, 'HACKER', '24', 'FINALIST', '#FFFFFF', 'chest_center'),
            self::make('tshirt-12-architecture-grid', 'tshirt', 'Architecture Blueprint Tee', 'Cobalt blueprint fade + crisp geometric lines', 'Architecture', '#1D4ED8', '#0F172A', 'vertical', 'polygonal_web', '#BFDBFE', 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)', 'hex', 'AR', 'ARCH STUDIO', 'FORM & FUNCTION', null, 'STUDIO V', '05', 'DESIGN LAB', '#EFF6FF', 'chest_center'),
            self::make('tshirt-13-business-summit', 'tshirt', 'BBA Leadership Summit', 'Midnight charcoal gradient + copper-gold accents', 'Business Club', '#18181B', '#7C2D12', 'diagonal', 'side_panels', '#FBBF24', 'Lacoste Pique Knit Polo Weave (230 GSM)', 'shield', 'BB', 'BIZ SUMMIT', 'FUTURE LEADERS', null, 'DELEGATE', '26', 'EXECUTIVE', '#FFFFFF', 'chest_left'),
            self::make('tshirt-14-ragday-batch-edition', 'tshirt', 'Senior Rag Day Farewell', 'Vibrant magenta-violet fade + signature back', 'Batch Farewell', '#BE185D', '#312E81', 'diagonal', 'camo_splash', '#F9A8D4', '100% Combed Compact Cotton (220 GSM)', 'star', 'RD', 'CLASS OF 2026', 'FOREVER LEGENDS', null, 'GRADUATE', '26', 'BATCH MEMORIES', '#FFFFFF', 'chest_center'),
            self::make('tshirt-15-pharmacy-science', 'tshirt', 'BioScience & Pharma Guild', 'Clean teal-aqua fade + molecular hex badge', 'Science Dept', '#0F766E', '#164E63', 'vertical', 'hex_mesh', '#5EEAD4', '100% Combed Compact Cotton (220 GSM)', 'hex', 'RX', 'PHARMA GUILD', 'INNOVATION LAB', null, 'RESEARCHER', '26', 'LAB CREW', '#F0FDFA', 'chest_left'),
            self::make('tshirt-16-civil-bridge', 'tshirt', 'Civil Engineering Truss', 'Steel-slate to orange gradient + chevron structure', 'Engineering', '#374151', '#9A3412', 'diagonal', 'halftone_v', '#FB923C', 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)', 'shield', 'CE', 'CIVIL DEPT', 'BUILD THE FUTURE', null, 'CIVIL ENG', '26', 'STRUCTURES', '#FFFFFF', 'chest_center'),
            self::make('tshirt-17-textile-atelier', 'tshirt', 'Textile & Fashion Atelier', 'Pearl-sand to rose-slate fade + minimal badge', 'Fashion Dept', '#F1F5F9', '#CBD5E1', 'vertical', 'minimal_crest', '#9F1239', 'Organic Supima Luxury Cotton (200 GSM)', 'laurel', 'TX', 'ATELIER 26', 'TEXTILE DESIGN', null, 'CREATOR', '26', 'RUNWAY LAB', '#1E293B', 'chest_center', '#9F1239'),
            self::make('tshirt-18-volunteer-marshal', 'tshirt', 'Event Volunteer Marshal', 'High-vis amber to charcoal gradient + bold back', 'Event Crew', '#EA580C', '#18181B', 'vertical', 'diagonal_slash', '#FDE047', 'Single Jersey Ring-Spun Cotton (180 GSM)', 'bolt', 'EV', 'EVENT STAFF', 'OFFICIAL MARSHAL', null, 'STAFF CREW', '01', 'ASK ME', '#FFFFFF', 'chest_center', null, 'Impact, sans-serif'),
            self::make('tshirt-19-astronomy-club', 'tshirt', 'Stargazers Astronomy Club', 'Deep cosmos radial indigo + celestial ring', 'Science Club', '#0F172A', '#4C1D95', 'radial', 'polygonal_web', '#38BDF8', 'Cotton-Spandex Bi-Stretch Jersey (210 GSM)', 'laurel', 'AS', 'ASTRO SOCIETY', 'DEEP SKY OBSERVATORY', null, 'EXPLORER', '42', 'COSMOS 26', '#E0F2FE', 'chest_center'),
            self::make('tshirt-20-gaming-cafe-tee', 'tshirt', 'Esports Cafe Retro Drop', 'Dark plum to cyan neon + retro chest mark', 'Gaming', '#581C87', '#0E7490', 'diagonal', 'cyber_stripes', '#22D3EE', 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)', 'bolt', 'GG', 'GG GAMING', 'RESPAWN READY', null, 'PLAYER ONE', '01', 'NO LAG', '#FFFFFF', 'chest_left'),
        ];
    }

    /**
     * 20 Editable Hoodie Templates.
     */
    private static function hoodieTemplates(): array
    {
        return [
            self::make('hoodie-01-aerodrop-obsidian', 'hoodie', 'AeroDrop Signature Obsidian', 'Deep carbon-indigo fade + left chest & full back crest', 'Signature Drop', '#0F172A', '#1E1B4B', 'vertical', 'minimal_crest', '#8B5CF6', 'Carbon-Brushed 3-End Fleece (360 GSM)', 'shield', 'AD', 'AERODROP', '360 GSM LUXURY', null, 'CAMPUSDROP', '26', 'WINTER EDITION', '#FFFFFF', 'chest_left'),
            self::make('hoodie-02-buet-robotics', 'hoodie', 'Robotics Cyber Mecha', 'Navy-cyan gradient + geometric cyber chest & back', 'Engineering Club', '#0B132B', '#0284C7', 'diagonal', 'geometric_shards', '#38BDF8', 'Heavyweight French Terry (320 GSM)', 'circuit', 'RB', 'ROBOTICS', 'AUTONOMOUS DIVISION', null, 'MECHA LAB', '01', 'TEAM ROSTER', '#E0F2FE', 'chest_left'),
            self::make('hoodie-03-varsity-crimson', 'hoodie', 'Crimson Varsity Pullover', 'Deep scarlet-charcoal fade + heritage varsity back', 'Varsity', '#991B1B', '#111827', 'vertical', 'varsity_split', '#FBBF24', 'Boxy Streetwear 3-End Fleece (420 GSM)', 'laurel', 'VR', 'VARSITY CLUB', 'EST. 2002 • CHAMPIONS', null, 'VARSITY', '26', 'ALUMNI SERIES', '#FEF3C7', 'chest_left', null, "'Times New Roman', serif"),
            self::make('hoodie-04-emerald-forest', 'hoodie', 'Forest Emerald Tech Fleece', 'Rich emerald to deep pine gradient + mint crest', 'Outdoor & Club', '#065F46', '#022C22', 'vertical', 'chevron_rise', '#34D399', 'Sherpa-Lined Thermal Fleece (400 GSM)', 'hex', 'FE', 'FOREST CREW', 'WINTER CAMP 26', null, 'TRAILBLAZER', '26', 'NORTHERN EXP', '#ECFDF5', 'chest_left'),
            self::make('hoodie-05-arctic-ice-fleece', 'hoodie', 'Arctic Pearl Oversized', 'Ice-white to silver-slate fade + cobalt emblem', 'Streetwear', '#F8FAFC', '#CBD5E1', 'vertical', 'solid', '#2563EB', 'Boxy Streetwear 3-End Fleece (420 GSM)', 'shield', 'AP', 'ARCTIC CLUB', 'HEAVYWEIGHT CUT', null, 'STUDIO EDITION', '00', '420 GSM FLEECE', '#0F172A', 'chest_left', '#1D4ED8'),
            self::make('hoodie-06-cse-night-coders', 'hoodie', 'CSE Night Coders Guild', 'Charcoal-emerald matrix fade + bracket emblem', 'CSE Dept', '#111827', '#064E3B', 'diagonal', 'hex_mesh', '#10B981', 'Heavyweight French Terry (320 GSM)', 'circuit', 'CS', 'CSE GUILD', 'CODE TIL DAWN', null, 'DEVELOPER', '404', 'NIGHT SHIFT', '#D1FAE5', 'chest_left'),
            self::make('hoodie-07-royal-purple-galaxy', 'hoodie', 'Royal Purple Nebula', 'Plum-violet radial fade + cosmic wings', 'Esports & Media', '#6B21A8', '#090D16', 'radial', 'polygonal_web', '#E879F9', 'Carbon-Brushed 3-End Fleece (360 GSM)', 'wings', 'NB', 'NEBULA CREW', 'CREATIVE LAB', null, 'CREATOR', '99', 'NEBULA 26', '#FAF5FF', 'chest_left'),
            self::make('hoodie-08-amber-gold-union', 'hoodie', 'Amber Gold Alumni Drop', 'Warm bronze-amber to obsidian + crown crest', 'Alumni Reunion', '#B45309', '#0F172A', 'diagonal', 'diagonal_slash', '#FDE047', 'Sherpa-Lined Thermal Fleece (400 GSM)', 'crown', 'AL', 'ALUMNI 2026', 'GOLDEN REUNION', null, 'ALUMNI', '26', 'LEGACY', '#FEF3C7', 'chest_left'),
            self::make('hoodie-09-slate-minimal-arch', 'hoodie', 'Slate Minimalist Studio', 'Slate-graphite fade + subtle tonal embroidery', 'Minimalist', '#334155', '#0F172A', 'vertical', 'minimal_crest', '#94A3B8', 'Loopback Breathable Terry (280 GSM)', 'hex', 'SL', 'MINIMAL LAB', 'ESSENTIAL FLEECE', null, 'ESSENTIAL', '01', 'STUDIO LINE', '#F1F5F9', 'chest_left'),
            self::make('hoodie-10-coral-sunset-drop', 'hoodie', 'Coral Sunset Boxy Drop', 'Rose-coral to twilight navy fade + side panels', 'Cultural Fest', '#E11D48', '#1E1B4B', 'diagonal', 'side_panels', '#FDA4AF', 'Carbon-Brushed 3-End Fleece (360 GSM)', 'star', 'CS', 'SUNSET FEST', 'CAMPUS LIVE', null, 'FESTIVAL', '26', 'MAIN STAGE', '#FFFFFF', 'chest_left'),
            self::make('hoodie-11-teal-cyber-circuit', 'hoodie', 'Teal Cyber Circuitry', 'Teal to midnight navy fade + neon halftone V', 'AI & Data Club', '#0D9488', '#0F172A', 'vertical', 'halftone_v', '#2DD4BF', 'Heavyweight French Terry (320 GSM)', 'circuit', 'AI', 'AI SOCIETY', 'NEURAL NETWORK', null, 'AI LAB', '08', 'DATA SCIENCE', '#CCFBF1', 'chest_left'),
            self::make('hoodie-12-cobalt-esports-pro', 'hoodie', 'Cobalt Esports Team Hoodie', 'Electric blue to carbon + pro team back number', 'Esports Roster', '#1D4ED8', '#09090B', 'diagonal', 'cyber_stripes', '#60A5FA', 'Heavyweight French Terry (320 GSM)', 'bolt', 'ES', 'APEX ROSTER', 'TOURNAMENT PRO', null, 'PLAYER TAG', '10', 'STAGE READY', '#FFFFFF', 'chest_left', null, 'Impact, sans-serif'),
            self::make('hoodie-13-copper-workshop', 'hoodie', 'Mechanical Workshop 420', 'Rust-copper to dark iron gradient + heavy crest', 'ME Dept', '#9A3412', '#18181B', 'vertical', 'geometric_shards', '#FB923C', 'Boxy Streetwear 3-End Fleece (420 GSM)', 'shield', 'ME', 'MECH GUILD', 'FORGE & TURBINE', null, 'BUILDER', '26', 'WORKSHOP', '#FFEDD5', 'chest_left'),
            self::make('hoodie-14-magenta-anime-street', 'hoodie', 'Neon Tokyo Cyber Hoodie', 'Magenta to deep obsidian + street slash', 'Anime & Gaming', '#BE185D', '#09090B', 'diagonal', 'diagonal_slash', '#F472B6', 'Boxy Streetwear 3-End Fleece (420 GSM)', 'wings', 'TK', 'CYBER TOKYO', 'NIGHT DISTRICT', null, 'COLLECTIVE', '07', 'ARCHIVE 26', '#FCE7F3', 'chest_left'),
            self::make('hoodie-15-ocean-rowing-club', 'hoodie', 'Varsity Rowing & Athletics', 'Deep ocean blue to slate + retro chest hoops', 'Athletics', '#0369A1', '#0F172A', 'vertical', 'retro_hoops', '#BAE6FD', 'Loopback Breathable Terry (280 GSM)', 'laurel', 'RW', 'ATHLETIC UNION', 'CREW TEAM', null, 'CAPTAIN', '03', 'VARSITY', '#FFFFFF', 'chest_left'),
            self::make('hoodie-16-olive-tactical-camo', 'hoodie', 'Olive Tactical Camp Hoodie', 'Olive-forest to charcoal + tactical camo overlay', 'Rover Scouts', '#3F6212', '#18181B', 'diagonal', 'camo_splash', '#BEF264', 'Sherpa-Lined Thermal Fleece (400 GSM)', 'shield', 'RV', 'CAMP CREW', 'OUTDOOR UNIT', null, 'EXPEDITION', '26', 'ALL WEATHER', '#ECFCCB', 'chest_left'),
            self::make('hoodie-17-indigo-law-society', 'hoodie', 'Law & Moot Court Heritage', 'Midnight indigo fade + gold scale/crown badge', 'Law Dept', '#1E1B4B', '#090D16', 'vertical', 'minimal_crest', '#F59E0B', 'Carbon-Brushed 3-End Fleece (360 GSM)', 'crown', 'LW', 'LAW SOCIETY', 'MOOT COURT 2026', null, 'COUNSEL', '26', 'JUSTICE', '#FEF3C7', 'chest_left', null, "'Times New Roman', serif"),
            self::make('hoodie-18-silver-heather-campus', 'hoodie', 'Silver Heather Classic', 'Cool silver-grey gradient + bold navy chest', 'Everyday Campus', '#94A3B8', '#475569', 'vertical', 'solid', '#0F172A', 'Loopback Breathable Terry (280 GSM)', 'laurel', 'CD', 'YOUR CAMPUS', 'EST. 2002', null, 'STUDENT', '26', 'DEPT EDITION', '#0F172A', 'chest_left', '#1E293B'),
            self::make('hoodie-19-ruby-winter-carnival', 'hoodie', 'Ruby Winter Carnival', 'Deep ruby to plum fade + festive chevron back', 'Winter Fest', '#9F1239', '#31102F', 'diagonal', 'chevron_rise', '#FDA4AF', 'Sherpa-Lined Thermal Fleece (400 GSM)', 'star', 'WC', 'WINTER FEST', 'CARNIVAL NIGHT', null, 'ORGANIZER', '26', 'VIP PASS', '#FFF1F2', 'chest_left'),
            self::make('hoodie-20-volt-hackathon-crew', 'hoodie', 'Volt Hack Crew Pullover', 'Charcoal to electric lime + circuit badge', 'Tech Crew', '#18181B', '#365314', 'diagonal', 'cyber_stripes', '#A3E635', 'Heavyweight French Terry (320 GSM)', 'bolt', 'VH', 'TECH CREW', 'SYSTEM ONLINE', null, 'ROOT USER', '01', 'ADMIN 26', '#ECFCCB', 'chest_left'),
        ];
    }

    /**
     * 20 Editable Tote Bag Templates.
     */
    private static function bagTemplates(): array
    {
        return [
            self::make('bag-01-eco-canvas-classic', 'bag', 'Eco Campus Natural Tote', 'Warm sand-ivory fade + minimal botanical crest', 'Everyday Campus', '#FEF3C7', '#E2E8F0', 'vertical', 'minimal_crest', '#065F46', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'laurel', 'EC', 'CAMPUS TOTE', 'CARRY SUSTAINABLY', null, 'EST. 2026', 'ECO', '12OZ CANVAS', '#064E3B', 'chest_center', '#065F46'),
            self::make('bag-02-obsidian-tech-carry', 'bag', 'Obsidian Tech Summit Bag', 'Slate-black fade + cyber neon circuit emblem', 'Tech Conference', '#1E293B', '#09090B', 'diagonal', 'hex_mesh', '#38BDF8', 'Ballistic Cordura Tech Canvas (450 GSM)', 'circuit', 'TS', 'TECH SUMMIT', 'DEVELOPER KIT 26', null, 'SPEAKER KIT', '26', 'VIP SWAG', '#FFFFFF', 'chest_center'),
            self::make('bag-03-arch-blueprint-tote', 'bag', 'Architecture Studio Carry', 'Blueprint cobalt to navy fade + geometric web', 'Design Studio', '#1D4ED8', '#0F172A', 'vertical', 'polygonal_web', '#93C5FD', 'Waxed Rugged Canvas Duck (16oz / 480 GSM)', 'hex', 'AR', 'ARCH STUDIO', 'SCALE 1:100', null, 'PORTFOLIO', '01', 'STUDIO BAG', '#EFF6FF', 'chest_center'),
            self::make('bag-04-book-club-literary', 'bag', 'Literary & Book Club Tote', 'Forest green fade + classic serif book laurel', 'Book Club', '#064E3B', '#022C22', 'vertical', 'solid', '#FDE68A', 'Natural Organic Cotton Twill (10oz / 310 GSM)', 'laurel', 'BC', 'BOOK SOCIETY', 'READ • THINK • CREATE', null, 'READER', '26', 'LIBRARY CLUB', '#FEF3C7', 'chest_center', null, "'Times New Roman', serif"),
            self::make('bag-05-crimson-art-guild', 'bag', 'Fine Arts & Sketch Tote', 'Crimson-rose to burgundy fade + studio splash', 'Art Society', '#BE123C', '#4C0519', 'diagonal', 'camo_splash', '#FDA4AF', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'wings', 'FA', 'FINE ARTS', 'SKETCH & PAINT', null, 'ARTIST', '26', 'ATELIER', '#FFF1F2', 'chest_center'),
            self::make('bag-06-jute-golden-heritage', 'bag', 'Golden Fiber Heritage Bag', 'Jute-amber to espresso fade + heritage crest', 'Eco Heritage', '#D97706', '#451A03', 'vertical', 'retro_hoops', '#FEF3C7', 'Jute-Cotton Heritage Blend (420 GSM)', 'crown', 'GH', 'HERITAGE BAG', 'BENGAL CRAFT', null, 'ARTISAN', '26', 'HANDCRAFTED', '#FFFBEB', 'chest_center'),
            self::make('bag-07-violet-hackathon-kit', 'bag', 'Hackathon Swag Tote', 'Electric violet to indigo fade + lightning badge', 'Hackathon', '#6D28D9', '#1E1B4B', 'diagonal', 'cyber_stripes', '#22D3EE', 'Ballistic Cordura Tech Canvas (450 GSM)', 'bolt', 'HK', 'HACK SWAG', 'CODE • COFFEE • SHIP', null, 'BUILDER', '24', 'HACK 2026', '#FFFFFF', 'chest_center'),
            self::make('bag-08-arctic-minimal-line', 'bag', 'Arctic Minimalist Carryall', 'Crisp white-pearl fade + ultra clean badge', 'Minimalist', '#FFFFFF', '#CBD5E1', 'vertical', 'solid', '#0F172A', 'Natural Organic Cotton Twill (10oz / 310 GSM)', 'shield', 'AM', 'YOUR CLUB', 'DAILY ESSENTIAL', null, 'MINIMAL', '01', 'CAMPUSDROP', '#0F172A', 'chest_center', '#0F172A'),
            self::make('bag-09-teal-ocean-cleanup', 'bag', 'Ocean Conservation Tote', 'Teal-aqua to deep sea fade + wave geometry', 'Eco Volunteer', '#0D9488', '#0C4A6E', 'vertical', 'geometric_shards', '#67E8F9', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'laurel', 'OC', 'CLEAN OCEAN', 'PLASTIC FREE CAMPUS', null, 'GUARDIAN', '26', 'SAVE BLUE', '#ECFEFF', 'chest_center'),
            self::make('bag-10-coffee-and-code', 'bag', 'Coffee & Code Daily Tote', 'Espresso-copper to charcoal fade + tech badge', 'Tech Lifestyle', '#78350F', '#18181B', 'diagonal', 'solid', '#FBBF24', 'Waxed Rugged Canvas Duck (16oz / 480 GSM)', 'circuit', 'CC', 'CODE & COFFEE', 'CAFFEINE POWERED', null, 'DEV LIFE', '99', 'DARK ROAST', '#FEF3C7', 'chest_center'),
            self::make('bag-11-music-vinyl-society', 'bag', 'Vinyl & Music Society Tote', 'Plum-magenta to midnight fade + acoustic hoops', 'Music Club', '#86198F', '#0F172A', 'radial', 'retro_hoops', '#F0ABFC', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'wings', 'VN', 'VINYL CLUB', 'ANALOG SESSIONS', null, 'AUDIO LAB', '78', 'SIDE B', '#FAF5FF', 'chest_center'),
            self::make('bag-12-robotics-gear-pack', 'bag', 'Robotics Tool & Laptop Tote', 'Navy-steel to slate fade + gear shield', 'Robotics', '#1E3A8A', '#0F172A', 'vertical', 'halftone_v', '#38BDF8', 'Ballistic Cordura Tech Canvas (450 GSM)', 'circuit', 'RB', 'ROBO GEAR', 'LAB CARRIER 15KG', null, 'HARDWARE', '01', 'BOT SQUAD', '#E0F2FE', 'chest_center'),
            self::make('bag-13-photography-darkroom', 'bag', 'Darkroom Film Collective', 'Graphite-black fade + minimal silver badge', 'Photography', '#27272A', '#09090B', 'vertical', 'diagonal_slash', '#E4E4E7', 'Waxed Rugged Canvas Duck (16oz / 480 GSM)', 'hex', 'DR', 'DARKROOM', '35MM FILM LAB', null, 'FOCUS', '35', 'ANALOG', '#F4F4F5', 'chest_center'),
            self::make('bag-14-sunset-orientation-bag', 'bag', 'Freshers Orientation Kit', 'Coral-orange to indigo fade + welcoming crest', 'Orientation', '#F97316', '#312E81', 'diagonal', 'chevron_rise', '#FDE047', 'Natural Organic Cotton Twill (10oz / 310 GSM)', 'star', 'FR', 'WELCOME 2026', 'FRESHERS ORIENTATION', null, 'NEW BATCH', '26', 'WELCOME', '#FFFFFF', 'chest_center'),
            self::make('bag-15-debate-brief-carrier', 'bag', 'Debate Casefile Carrier', 'Royal navy to midnight fade + gold crown', 'Debate Society', '#1E1B4B', '#090D16', 'vertical', 'minimal_crest', '#F59E0B', 'Waxed Rugged Canvas Duck (16oz / 480 GSM)', 'crown', 'DB', 'DEBATE UNION', 'CASEFILE CARRIER', null, 'CHAMBER', '01', 'VARSITY', '#FEF3C7', 'chest_center', null, "'Times New Roman', serif"),
            self::make('bag-16-esports-lan-carry', 'bag', 'LAN Party Peripheral Tote', 'Carbon-black to lime-volt + diagonal slash', 'Esports', '#111827', '#3F6212', 'diagonal', 'diagonal_slash', '#A3E635', 'Ballistic Cordura Tech Canvas (450 GSM)', 'bolt', 'LN', 'LAN READY', 'GEAR & HEADSET', null, 'PRO GAMER', '01', 'ESPORTS', '#ECFCCB', 'chest_center'),
            self::make('bag-17-textile-sample-bag', 'bag', 'Fashion Swatch Portfolio', 'Blush-rose to slate fade + atelier seal', 'Textile Dept', '#FDA4AF', '#334155', 'diagonal', 'minimal_crest', '#FFFFFF', 'Natural Organic Cotton Twill (10oz / 310 GSM)', 'laurel', 'TX', 'SWATCH ARCHIVE', 'DESIGN STUDIO', null, 'ATELIER', '26', 'COUTURE', '#FFFFFF', 'chest_center'),
            self::make('bag-18-civic-volunteer-tote', 'bag', 'Community Outreach Tote', 'Emerald-teal fade + bright shield emblem', 'Social Club', '#10B981', '#0F766E', 'vertical', 'side_panels', '#ECFDF5', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'shield', 'CO', 'SOCIAL IMPACT', 'CAMPUS OUTREACH', null, 'VOLUNTEER', '26', 'UNITY', '#FFFFFF', 'chest_center'),
            self::make('bag-19-math-olympiad-bag', 'bag', 'Math Olympiad Contest Kit', 'Royal blue to cyan fade + geometric polygon', 'Science Olympiad', '#2563EB', '#0E7490', 'diagonal', 'geometric_shards', '#E0F2FE', 'Heavyweight Cotton Canvas (12oz / 380 GSM)', 'hex', 'MO', 'MATH OLYMPIAD', 'PROBLEM SOLVERS', null, 'FINALIST', '26', 'PI DAY', '#FFFFFF', 'chest_center'),
            self::make('bag-20-alumni-gala-keepsake', 'bag', 'Alumni Gala Keepsake Bag', 'Charcoal-gold fade + luxury anniversary crest', 'Alumni Gala', '#1F2937', '#78350F', 'diagonal', 'minimal_crest', '#FBBF24', 'Jute-Cotton Heritage Blend (420 GSM)', 'crown', 'AG', 'ALUMNI GALA', 'ANNUAL REUNION 26', null, 'KEEPSAKE', '26', 'GOLD CLUB', '#FEF3C7', 'chest_center'),
        ];
    }

    /**
     * 20 Editable Snapback Cap Templates.
     */
    private static function capTemplates(): array
    {
        return [
            self::make('cap-01-varsity-crown-navy', 'cap', 'Varsity Navy Gold Snapback', 'Midnight navy gradient + 3D gold crest crown', 'Varsity', '#1E3A8A', '#0F172A', 'vertical', 'minimal_crest', '#FBBF24', 'Structured Brushed Cotton Twill (280 GSM)', 'crown', 'VR', 'VARSITY', 'EST. 2026', null, 'CHAMPIONS', '26', null, '#FEF3C7', 'crown_center'),
            self::make('cap-02-obsidian-cyber-cap', 'cap', 'Obsidian Cyber Neon Cap', 'Carbon-black fade + cyan cyber shield', 'Esports', '#18181B', '#09090B', 'diagonal', 'hex_mesh', '#06B6D4', 'Aero-Vent Ripstop Tech (150 GSM)', 'bolt', 'CY', 'CYBER PRO', 'ESPORTS', null, 'GAMER TAG', '99', null, '#E0F2FE', 'crown_center'),
            self::make('cap-03-crimson-athletics', 'cap', 'Crimson Strikers Snapback', 'Deep crimson-scarlet fade + bold front shield', 'Sports Team', '#DC2626', '#450A0A', 'vertical', 'geometric_shards', '#FFFFFF', 'Structured Brushed Cotton Twill (280 GSM)', 'shield', 'CS', 'STRIKERS', 'TEAM CAP', null, 'PLAYER', '10', null, '#FFFFFF', 'crown_center'),
            self::make('cap-04-emerald-campus-cap', 'cap', 'Emerald Campus Heritage', 'Forest emerald gradient + laurel monogram', 'Campus Club', '#059669', '#022C22', 'vertical', 'solid', '#6EE7B7', 'Wool-Blend Varsity Melange (320 GSM)', 'laurel', 'EC', 'CAMPUS', 'HERITAGE', null, 'MEMBER', '26', null, '#ECFDF5', 'crown_center'),
            self::make('cap-05-arctic-white-pro', 'cap', 'Arctic White Clean Crown', 'Pearl-white fade + crisp indigo emblem', 'Minimalist', '#FFFFFF', '#CBD5E1', 'vertical', 'solid', '#312E81', 'Structured Brushed Cotton Twill (280 GSM)', 'hex', 'AW', 'YOUR LOGO', 'STUDIO CUT', null, 'CLUB', '01', null, '#0F172A', 'crown_center', '#312E81'),
            self::make('cap-06-teal-trucker-mesh', 'cap', 'Teal Wave Trucker Cap', 'Teal-ocean fade + bright athletic crest', 'Outdoor & Fest', '#0D9488', '#0F172A', 'diagonal', 'halftone_v', '#5EEAD4', 'Trucker Poly-Mesh Back (220 GSM)', 'wings', 'TW', 'WAVE CLUB', 'SUMMER CUP', null, 'CAPTAIN', '08', null, '#F0FDFA', 'crown_center'),
            self::make('cap-07-violet-robotics-cap', 'cap', 'Robotics Tech Cap', 'Violet-indigo gradient + circuit badge', 'Robotics', '#6D28D9', '#1E1B4B', 'diagonal', 'circuit', '#22D3EE', 'Aero-Vent Ripstop Tech (150 GSM)', 'circuit', 'RB', 'ROBO LAB', '2026', null, 'ENGINEER', '01', null, '#FFFFFF', 'crown_center'),
            self::make('cap-08-amber-vintage-chino', 'cap', 'Amber Vintage Chino Cap', 'Burnt amber-espresso fade + heritage patch', 'Vintage', '#B45309', '#292524', 'vertical', 'solid', '#FDE68A', 'Washed Vintage Chino Twill (260 GSM)', 'laurel', 'VT', 'HERITAGE', 'OLD SCHOOL', null, 'ALUMNI', '21', null, '#FEF3C7', 'crown_center'),
            self::make('cap-09-steel-shatter-cap', 'cap', 'Steel Shatter Tactical', 'Slate-blue fade + polygonal web crown', 'Tactical Sport', '#334155', '#0F172A', 'diagonal', 'polygonal_web', '#60A5FA', 'Aero-Vent Ripstop Tech (150 GSM)', 'shield', 'ST', 'TITANS', 'PRO UNIT', null, 'SQUAD', '07', null, '#F8FAFC', 'crown_center'),
            self::make('cap-10-coral-sunset-cap', 'cap', 'Coral Sunset Street Cap', 'Coral-rose to midnight fade + wing emblem', 'Streetwear', '#F43F5E', '#1E1B4B', 'diagonal', 'diagonal_slash', '#FDA4AF', 'Structured Brushed Cotton Twill (280 GSM)', 'wings', 'CS', 'SUNSET', 'DROP 26', null, 'CREW', '26', null, '#FFFFFF', 'crown_center'),
            self::make('cap-11-volt-esports-snapback', 'cap', 'Volt Arena Snapback', 'Graphite-black to lime-volt + lightning crest', 'Gaming', '#111827', '#3F6212', 'diagonal', 'cyber_stripes', '#A3E635', 'Trucker Poly-Mesh Back (220 GSM)', 'bolt', 'VA', 'VOLT', 'ARENA', null, 'PRO', '77', null, '#ECFCCB', 'crown_center'),
            self::make('cap-12-cobalt-cricket-cap', 'cap', 'Cobalt Cricket Baggy Style', 'Royal blue gradient + championship laurel', 'Cricket Team', '#1D4ED8', '#090D16', 'vertical', 'minimal_crest', '#FBBF24', 'Wool-Blend Varsity Melange (320 GSM)', 'laurel', 'XI', 'CRICKET XI', 'TEST CAP', null, 'SKIPPER', '18', null, '#FEF3C7', 'crown_center'),
            self::make('cap-13-copper-workshop-cap', 'cap', 'Copper Carbon Crew Cap', 'Copper-rust to iron fade + rugged patch', 'Engineering', '#9A3412', '#1F2937', 'diagonal', 'solid', '#FB923C', 'Washed Vintage Chino Twill (260 GSM)', 'hex', 'CC', 'FORGE', 'CREW', null, 'BUILDER', '26', null, '#FFEDD5', 'crown_center'),
            self::make('cap-14-magenta-pulse-cap', 'cap', 'Magenta Pulse Snapback', 'Hot pink to dark violet + neon star badge', 'Cultural Crew', '#DB2777', '#31102F', 'diagonal', 'camo_splash', '#F9A8D4', 'Structured Brushed Cotton Twill (280 GSM)', 'star', 'MP', 'PULSE', 'LIVE 26', null, 'HOST', '24', null, '#FFFFFF', 'crown_center'),
            self::make('cap-15-olive-scout-cap', 'cap', 'Olive Expedition Cap', 'Forest-olive to charcoal + compass shield', 'Outdoor Club', '#3F6212', '#18181B', 'vertical', 'camo_splash', '#BEF264', 'Washed Vintage Chino Twill (260 GSM)', 'shield', 'EX', 'SCOUTS', 'CAMP 26', null, 'RANGER', '26', null, '#ECFCCB', 'crown_center'),
            self::make('cap-16-silver-titanium-cap', 'cap', 'Silver Titanium Minimal', 'Cool silver-slate fade + monochrome emblem', 'Minimalist', '#64748B', '#1E293B', 'vertical', 'solid', '#F8FAFC', 'Aero-Vent Ripstop Tech (150 GSM)', 'hex', 'TI', 'TITANIUM', 'LAB', null, 'STUDIO', '01', null, '#FFFFFF', 'crown_center'),
            self::make('cap-17-plum-galaxy-cap', 'cap', 'Plum Galaxy Snapback', 'Deep plum radial fade + crown emblem', 'Esports & Art', '#701A75', '#0F172A', 'radial', 'polygonal_web', '#E879F9', 'Wool-Blend Varsity Melange (320 GSM)', 'crown', 'GX', 'GALAXY', 'ELITE', null, 'ACE', '09', null, '#FAF5FF', 'crown_center'),
            self::make('cap-18-sky-athletic-cap', 'cap', 'Sky Velocity Runner Cap', 'Sky-blue to navy fade + ultralight ripstop', 'Running Club', '#0284C7', '#0F172A', 'diagonal', 'chevron_rise', '#7DD3FC', 'Aero-Vent Ripstop Tech (150 GSM)', 'wings', 'SK', 'RUNNERS', '5K CLUB', null, 'PACER', '05', null, '#E0F2FE', 'crown_center'),
            self::make('cap-19-ruby-marshal-cap', 'cap', 'Ruby Event Marshal Cap', 'Ruby-red to black fade + bold marshal badge', 'Event Crew', '#9F1239', '#09090B', 'vertical', 'diagonal_slash', '#FDA4AF', 'Trucker Poly-Mesh Back (220 GSM)', 'bolt', 'RM', 'MARSHAL', 'STAFF', null, 'CREW', '01', null, '#FFF1F2', 'crown_center'),
            self::make('cap-20-gold-obsidian-vip', 'cap', 'Obsidian Gold VIP Cap', 'Matte black fade + royal gold crest', 'VIP Edition', '#1F2937', '#030712', 'diagonal', 'minimal_crest', '#F59E0B', 'Wool-Blend Varsity Melange (320 GSM)', 'crown', 'VP', 'VIP CLUB', 'LIMITED', null, 'FOUNDER', '01', null, '#FEF3C7', 'crown_center'),
        ];
    }
}
