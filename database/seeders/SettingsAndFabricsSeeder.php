<?php

namespace Database\Seeders;

use App\Models\Design;
use App\Models\GroupCampaign;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Setting;
use App\Services\ProductMockupGenerator;
use Illuminate\Database\Seeder;

class SettingsAndFabricsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Initial Shipping & Pricing Settings
        $settings = [
            // Shipping
            ['key' => 'shipping_inside_dhaka', 'value' => '60.00', 'group' => 'shipping', 'type' => 'decimal', 'label' => 'Standard Inside Dhaka (BDT)', 'description' => 'Delivery fee for addresses located within Dhaka city.'],
            ['key' => 'shipping_outside_dhaka', 'value' => '120.00', 'group' => 'shipping', 'type' => 'decimal', 'label' => 'Standard Outside Dhaka (BDT)', 'description' => 'Courier fee for deliveries outside Dhaka.'],
            ['key' => 'shipping_campus_pickup', 'value' => '0.00', 'group' => 'shipping', 'type' => 'decimal', 'label' => 'Campus Booth Pickup (BDT)', 'description' => 'Free collection at Northern University Bangladesh (NUB) campus.'],
            ['key' => 'free_shipping_threshold', 'value' => '2500.00', 'group' => 'shipping', 'type' => 'decimal', 'label' => 'Free Shipping Order Minimum (BDT)', 'description' => 'Orders exceeding this total qualify for 100% free delivery.'],
            
            // Customization & Studio Pricing
            ['key' => 'base_print_fee_front', 'value' => '80.00', 'group' => 'pricing', 'type' => 'decimal', 'label' => 'Front Chest Print Surcharge (BDT)', 'description' => 'Base production cost for front graphic application.'],
            ['key' => 'base_print_fee_back', 'value' => '60.00', 'group' => 'pricing', 'type' => 'decimal', 'label' => 'Back Number / Artwork Surcharge (BDT)', 'description' => 'Production cost for back graphic or nameplate application.'],
            ['key' => 'bulk_tier_1_min', 'value' => '10', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 1 Minimum Pcs', 'description' => 'Starting quantity for 5% bulk discount.'],
            ['key' => 'bulk_tier_1_discount', 'value' => '5', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 1 Discount (%)', 'description' => 'Discount percentage for Tier 1.'],
            ['key' => 'bulk_tier_2_min', 'value' => '25', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 2 Minimum Pcs', 'description' => 'Starting quantity for 10% bulk discount.'],
            ['key' => 'bulk_tier_2_discount', 'value' => '10', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 2 Discount (%)', 'description' => 'Discount percentage for Tier 2.'],
            ['key' => 'bulk_tier_3_min', 'value' => '50', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 3 Minimum Pcs', 'description' => 'Starting quantity for 15% bulk discount.'],
            ['key' => 'bulk_tier_3_discount', 'value' => '15', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 3 Discount (%)', 'description' => 'Discount percentage for Tier 3.'],
            ['key' => 'bulk_tier_4_min', 'value' => '100', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 4 Minimum Pcs', 'description' => 'Starting quantity for 20% bulk discount.'],
            ['key' => 'bulk_tier_4_discount', 'value' => '20', 'group' => 'pricing', 'type' => 'integer', 'label' => 'Bulk Tier 4 Discount (%)', 'description' => 'Discount percentage for Tier 4.'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        // 2. Ensure core apparel products are active (restore if soft-deleted during testing)
        $coreSlugs = [
            'aerodrop-heavyweight-hoodie',
            'quantum-boxy-fit-tee',
            'apex-pro-cyber-jersey',
            'heritage-structured-snapback',
            'campus-canvas-minimalist-tote',
        ];
        Product::withTrashed()->whereIn('slug', $coreSlugs)->restore();

        // 3. Comprehensive Real-World Fabrics / Materials for All Garments
        $jersey = Product::where('slug', 'like', '%jersey%')
            ->where('slug', 'not like', '%dog%')
            ->orWhere(function ($q) {
                $q->where('default_model_type', 'jersey')->where('slug', 'like', '%apex%');
            })
            ->first();

        if ($jersey) {
            $jerseyFabrics = [
                [
                    'name' => 'Brush Jacquard (185 GSM)',
                    'description' => 'Brushed micro-jacquard athletic weave with ultra-soft inner touch, sculpted texture & vivid full-bleed sublimation.',
                    'gsm' => 185,
                    'eco_certified' => true,
                    'additional_cost' => 90.00,
                ],
                [
                    'name' => 'Leaf Jacquard (190 GSM)',
                    'description' => 'Botanical leaf-matrix engineered jacquard knit offering pro match-day airflow, lightweight drape & zero cling.',
                    'gsm' => 190,
                    'eco_certified' => true,
                    'additional_cost' => 110.00,
                ],
                [
                    'name' => 'Honeycomb (180 GSM)',
                    'description' => 'Classic pro-grade hexagonal honeycomb dry-fit knit with rapid moisture-wicking ventilation channels.',
                    'gsm' => 180,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Mesh (165 GSM)',
                    'description' => 'Featherweight open sports micro-mesh engineered for maximum breathability in high-intensity tournaments.',
                    'gsm' => 165,
                    'eco_certified' => true,
                    'additional_cost' => 40.00,
                ],
                [
                    'name' => 'Interlock Spandex Pro (220 GSM)',
                    'description' => 'High-compression 4-way stretch sports interlock with sleek silky finish and zero color fade.',
                    'gsm' => 220,
                    'eco_certified' => true,
                    'additional_cost' => 130.00,
                ],
                [
                    'name' => 'Pin-Dot Micro Dry-Fit (175 GSM)',
                    'description' => 'Micro pin-hole polyester performance knit with anti-snag coating and quick-evaporation finish.',
                    'gsm' => 175,
                    'eco_certified' => true,
                    'additional_cost' => 60.00,
                ],
            ];
            foreach ($jerseyFabrics as $fab) {
                ProductMaterial::updateOrCreate(
                    ['product_id' => $jersey->id, 'name' => $fab['name']],
                    $fab
                );
            }
        }

        // Cap (Structured Snapback)
        $cap = Product::where('slug', 'like', '%snapback%')->orWhere('default_model_type', 'cap')->first();
        if ($cap) {
            $capFabrics = [
                [
                    'name' => 'Structured Brushed Cotton Twill (280 GSM)',
                    'description' => 'Hard buckram backed 6-panel crown with crisp structured shape retention and breathable brushed cotton.',
                    'gsm' => 280,
                    'eco_certified' => false,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Wool-Blend Varsity Melange (320 GSM)',
                    'description' => 'Vintage varsity wool-polyester blend with deep rich texture and premium satin inner taping.',
                    'gsm' => 320,
                    'eco_certified' => true,
                    'additional_cost' => 90.00,
                ],
                [
                    'name' => 'Aero-Vent Ripstop Tech (150 GSM)',
                    'description' => 'Ultra-lightweight water-repellent micro-ripstop with laser-cut ventilation ports.',
                    'gsm' => 150,
                    'eco_certified' => true,
                    'additional_cost' => 110.00,
                ],
                [
                    'name' => 'Washed Vintage Chino Twill (260 GSM)',
                    'description' => 'Garment-washed soft chino cotton twill for relaxed heritage campus headwear.',
                    'gsm' => 260,
                    'eco_certified' => true,
                    'additional_cost' => 50.00,
                ],
                [
                    'name' => 'Trucker Poly-Mesh Back (220 GSM)',
                    'description' => 'Foam-backed twill front crown paired with breathable high-airflow nylon trucker mesh rear.',
                    'gsm' => 220,
                    'eco_certified' => false,
                    'additional_cost' => 40.00,
                ],
            ];
            foreach ($capFabrics as $fab) {
                ProductMaterial::updateOrCreate(
                    ['product_id' => $cap->id, 'name' => $fab['name']],
                    $fab
                );
            }
        }

        // Tote Bag
        $tote = Product::where('slug', 'like', '%tote%')->orWhere('default_model_type', 'tote')->first();
        if ($tote) {
            $toteFabrics = [
                [
                    'name' => 'Heavyweight Cotton Canvas (12oz / 380 GSM)',
                    'description' => 'High-density unbleached cotton duck canvas with reinforced box stitching, carries up to 15kg.',
                    'gsm' => 380,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Waxed Rugged Canvas Duck (16oz / 480 GSM)',
                    'description' => 'Water-resistant vintage beeswax coated heavy canvas with antique brass riveted handles.',
                    'gsm' => 480,
                    'eco_certified' => true,
                    'additional_cost' => 140.00,
                ],
                [
                    'name' => 'Natural Organic Cotton Twill (10oz / 310 GSM)',
                    'description' => 'Smooth diagonal-weave organic cotton tote fabric ideal for ultra-crisp fine-line DTF & screen prints.',
                    'gsm' => 310,
                    'eco_certified' => true,
                    'additional_cost' => 35.00,
                ],
                [
                    'name' => 'Jute-Cotton Heritage Blend (420 GSM)',
                    'description' => 'Bangladeshi golden-fiber jute blended with combed cotton for structured eco-campus carries.',
                    'gsm' => 420,
                    'eco_certified' => true,
                    'additional_cost' => 90.00,
                ],
                [
                    'name' => 'Ballistic Cordura Tech Canvas (450 GSM)',
                    'description' => 'Tear-resistant matte nylon-canvas hybrid engineered for laptop commutes & fest kits.',
                    'gsm' => 450,
                    'eco_certified' => false,
                    'additional_cost' => 180.00,
                ],
            ];
            foreach ($toteFabrics as $fab) {
                ProductMaterial::updateOrCreate(
                    ['product_id' => $tote->id, 'name' => $fab['name']],
                    $fab
                );
            }
        }

        // Hoodie
        $hoodie = Product::where('slug', 'like', '%hoodie%')->orWhere('default_model_type', 'hoodie')->first();
        if ($hoodie) {
            $hoodieFabrics = [
                [
                    'name' => 'Heavyweight French Terry (320 GSM)',
                    'description' => 'Ultra-dense knit with soft loopback interior, zero shrinkage, ideal all-season campus warmth.',
                    'gsm' => 320,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Organic Carbon-Brushed Fleece (360 GSM Luxury)',
                    'description' => 'Velvety suede-touch exterior finish with plush thermal brushed interior.',
                    'gsm' => 360,
                    'eco_certified' => true,
                    'additional_cost' => 150.00,
                ],
                [
                    'name' => 'Boxy Streetwear 3-End Fleece (420 GSM)',
                    'description' => 'Ultra-heavy structured streetwear fleece with crisp boxy hood silhouette and ribbed gussets.',
                    'gsm' => 420,
                    'eco_certified' => true,
                    'additional_cost' => 240.00,
                ],
                [
                    'name' => 'Loopback Breathable Terry (280 GSM)',
                    'description' => 'Mid-weight breathable cotton terry tailored for mild evenings and indoor lab comfort.',
                    'gsm' => 280,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Sherpa-Lined Thermal Fleece (400 GSM)',
                    'description' => 'Double-layered fleece outer shell bonded with plush warm micro-sherpa lining.',
                    'gsm' => 400,
                    'eco_certified' => true,
                    'additional_cost' => 220.00,
                ],
            ];
            foreach ($hoodieFabrics as $fab) {
                ProductMaterial::updateOrCreate(
                    ['product_id' => $hoodie->id, 'name' => $fab['name']],
                    $fab
                );
            }
        }

        // T-Shirt
        $tee = Product::where('slug', 'like', '%tee%')->orWhere('default_model_type', 'tshirt')->first();
        if ($tee) {
            $teeFabrics = [
                [
                    'name' => '100% Combed Compact Cotton (220 GSM)',
                    'description' => 'Silky smooth handfeel, enzyme-washed, minimal fuzz, vibrant print absorption.',
                    'gsm' => 220,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)',
                    'description' => 'Heavyweight Tokyo-streetwear grade single jersey with rigid boxy drape.',
                    'gsm' => 260,
                    'eco_certified' => true,
                    'additional_cost' => 80.00,
                ],
                [
                    'name' => 'Single Jersey Ring-Spun Cotton (180 GSM)',
                    'description' => 'Lightweight breathable everyday campus cotton jersey with reactive colorfast dye.',
                    'gsm' => 180,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ],
                [
                    'name' => 'Cotton-Spandex Bi-Stretch Jersey (210 GSM)',
                    'description' => '95% combed cotton, 5% elastane for athletic recovery, crisp drape & zero collar sag.',
                    'gsm' => 210,
                    'eco_certified' => true,
                    'additional_cost' => 70.00,
                ],
                [
                    'name' => 'Lacoste Pique Knit Polo Weave (230 GSM)',
                    'description' => 'Textured breathable micro-pique knit with structured finish for clubs & symposiums.',
                    'gsm' => 230,
                    'eco_certified' => true,
                    'additional_cost' => 95.00,
                ],
                [
                    'name' => 'Organic Supima Luxury Cotton (200 GSM)',
                    'description' => 'Extra-long staple combed cotton offering mirror-smooth surface and superior durability.',
                    'gsm' => 200,
                    'eco_certified' => true,
                    'additional_cost' => 140.00,
                ],
            ];
            foreach ($teeFabrics as $fab) {
                ProductMaterial::updateOrCreate(
                    ['product_id' => $tee->id, 'name' => $fab['name']],
                    $fab
                );
            }
        }

        // 3. Ensure local real product mockups exist & replace any Unsplash / legacy localhost URLs
        ProductMockupGenerator::ensureDefaultProductImages();

        foreach (Product::all() as $prod) {
            $specs = is_array($prod->specifications) ? $prod->specifications : [];
            $mockupConfig = $specs['mockup_config'] ?? [];
            $modelType = $prod->default_model_type ?: 'jersey';

            $rawGallery = is_array($prod->gallery_images) ? $prod->gallery_images : [];
            $cleanGallery = [];
            foreach ($rawGallery as $gImg) {
                $norm = Product::normalizeImageUrl($gImg);
                if (!empty($norm)) {
                    $cleanGallery[] = $norm;
                    if (empty($mockupConfig['front_artwork']) && str_contains($norm, 'art_front_')) {
                        $mockupConfig['front_artwork'] = $norm;
                    }
                    if (empty($mockupConfig['back_artwork']) && str_contains($norm, 'art_back_')) {
                        $mockupConfig['back_artwork'] = $norm;
                    }
                }
            }

            foreach (['front_artwork', 'back_artwork', 'back_mockup_url'] as $cfgKey) {
                if (!empty($mockupConfig[$cfgKey])) {
                    $mockupConfig[$cfgKey] = Product::normalizeImageUrl($mockupConfig[$cfgKey]);
                }
            }

            $normalizedFeatured = Product::normalizeImageUrl($prod->featured_image);
            if (empty($normalizedFeatured)) {
                $hasCustomContent = !empty($mockupConfig['front_artwork']) || !empty($mockupConfig['front_text']);
                $normalizedFeatured = $hasCustomContent
                    ? ProductMockupGenerator::saveGeneratedMockup($modelType, 'front', $mockupConfig)
                    : ProductMockupGenerator::defaultImagePath($modelType);
            }

            if (empty($mockupConfig['back_mockup_url']) && (!empty($mockupConfig['back_artwork']) || !empty($mockupConfig['back_text']))) {
                $mockupConfig['back_mockup_url'] = ProductMockupGenerator::saveGeneratedMockup($modelType, 'back', $mockupConfig);
            }

            $finalGallery = [];
            if (!empty($mockupConfig['back_mockup_url'])) {
                $finalGallery[] = $mockupConfig['back_mockup_url'];
            }
            if (!empty($mockupConfig['front_artwork'])) {
                $finalGallery[] = $mockupConfig['front_artwork'];
            }
            if (!empty($mockupConfig['back_artwork'])) {
                $finalGallery[] = $mockupConfig['back_artwork'];
            }
            if (empty($finalGallery)) {
                $finalGallery = !empty($cleanGallery)
                    ? $cleanGallery
                    : [ProductMockupGenerator::defaultImagePath($modelType)];
            }

            $specs['mockup_config'] = $mockupConfig;
            $prod->update([
                'featured_image' => $normalizedFeatured,
                'gallery_images' => array_values(array_unique($finalGallery)),
                'specifications' => $specs,
            ]);
        }

        // Normalize GroupCampaign & Design images so no external Unsplash links persist in DB
        foreach (GroupCampaign::with('product')->get() as $camp) {
            $mType = $camp->product?->default_model_type ?: 'hoodie';
            $cleanCover = Product::normalizeImageUrl($camp->cover_image, $mType);
            if ($cleanCover !== $camp->cover_image) {
                $camp->update(['cover_image' => $cleanCover]);
            }
        }

        foreach (Design::with('product')->get() as $design) {
            $mType = $design->product?->default_model_type ?: 'tshirt';
            $cleanPreview = Product::normalizeImageUrl($design->preview_image, $mType);
            if ($cleanPreview !== $design->preview_image) {
                $design->update(['preview_image' => $cleanPreview]);
            }
        }
    }
}

