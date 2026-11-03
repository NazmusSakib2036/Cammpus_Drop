<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Setting;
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

        // 2. Comprehensive Fabrics / Materials for All Garments
        // Jersey (Product ID 3 or slug containing jersey)
        $jersey = Product::where('slug', 'like', '%jersey%')->orWhere('default_model_type', 'jersey')->first();
        if ($jersey) {
            ProductMaterial::updateOrCreate(
                ['product_id' => $jersey->id, 'name' => 'Dri-Fit Hexagon Performance Mesh (180 GSM)'],
                [
                    'description' => 'Micro-perforated polyester knit with rapid moisture evaporation, cool airflow & anti-snag finish.',
                    'gsm' => 180,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $jersey->id, 'name' => 'Pro-Elite Interlock Spandex (220 GSM)'],
                [
                    'description' => 'High-compression 4-way stretch sports interlock with sleek silky finish and zero color fade.',
                    'gsm' => 220,
                    'eco_certified' => true,
                    'additional_cost' => 120.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $jersey->id, 'name' => 'Eco-Recycled Ocean Mesh (190 GSM)'],
                [
                    'description' => '100% recycled ocean-bound plastic yarn, certified sustainable sports performance weave.',
                    'gsm' => 190,
                    'eco_certified' => true,
                    'additional_cost' => 150.00,
                ]
            );
        }

        // Cap (Product ID 4 or slug containing snapback/cap)
        $cap = Product::where('slug', 'like', '%snapback%')->orWhere('default_model_type', 'cap')->first();
        if ($cap) {
            ProductMaterial::updateOrCreate(
                ['product_id' => $cap->id, 'name' => 'Structured Cotton Twill (280 GSM)'],
                [
                    'description' => 'Hard buckram backed 6-panel crown with crisp structured shape retention and breathable cotton.',
                    'gsm' => 280,
                    'eco_certified' => false,
                    'additional_cost' => 0.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $cap->id, 'name' => 'Wool-Blend Melange Heritage (320 GSM)'],
                [
                    'description' => 'Vintage varsity wool-polyester blend with deep rich texture and premium satin inner taping.',
                    'gsm' => 320,
                    'eco_certified' => true,
                    'additional_cost' => 90.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $cap->id, 'name' => 'Aero-Vent Ripstop Tech (150 GSM)'],
                [
                    'description' => 'Ultra-lightweight water-repellent micro-ripstop with laser-cut ventilation ports.',
                    'gsm' => 150,
                    'eco_certified' => true,
                    'additional_cost' => 110.00,
                ]
            );
        }

        // Tote Bag (Product ID 5 or slug containing tote/bag)
        $tote = Product::where('slug', 'like', '%tote%')->orWhere('default_model_type', 'tote')->first();
        if ($tote) {
            ProductMaterial::updateOrCreate(
                ['product_id' => $tote->id, 'name' => 'Heavyweight Cotton Canvas (12oz / 380 GSM)'],
                [
                    'description' => 'High-density unbleached cotton duck canvas with reinforced box stitching, carries up to 15kg.',
                    'gsm' => 380,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $tote->id, 'name' => 'Waxed Rugged Canvas Duck (16oz / 480 GSM)'],
                [
                    'description' => 'Water-resistant vintage beeswax coated heavy canvas with antique brass riveted handles.',
                    'gsm' => 480,
                    'eco_certified' => true,
                    'additional_cost' => 140.00,
                ]
            );
        }

        // Hoodie (Product ID 1)
        $hoodie = Product::where('slug', 'like', '%hoodie%')->orWhere('default_model_type', 'hoodie')->first();
        if ($hoodie) {
            ProductMaterial::updateOrCreate(
                ['product_id' => $hoodie->id, 'name' => 'Heavyweight French Terry (320 GSM)'],
                [
                    'description' => 'Ultra-dense knit with soft loopback interior, zero shrinkage, winter warmth.',
                    'gsm' => 320,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $hoodie->id, 'name' => 'Organic Carbon-Brushed Fleece (360 GSM Luxury)'],
                [
                    'description' => 'Heaviest grade available in South Asia, velvety suede-touch exterior finish.',
                    'gsm' => 360,
                    'eco_certified' => true,
                    'additional_cost' => 150.00,
                ]
            );
        }

        // T-Shirt (Product ID 2)
        $tee = Product::where('slug', 'like', '%tee%')->orWhere('default_model_type', 'tshirt')->first();
        if ($tee) {
            ProductMaterial::updateOrCreate(
                ['product_id' => $tee->id, 'name' => '100% Combed Compact Cotton (220 GSM)'],
                [
                    'description' => 'Silky smooth handfeel, enzyme-washed, minimal fuzz, vibrant print absorption.',
                    'gsm' => 220,
                    'eco_certified' => true,
                    'additional_cost' => 0.00,
                ]
            );
            ProductMaterial::updateOrCreate(
                ['product_id' => $tee->id, 'name' => 'Vintage Drop-Shoulder Heavy Cotton (260 GSM)'],
                [
                    'description' => 'Heavyweight Tokyo-streetwear grade single jersey with rigid boxy drape.',
                    'gsm' => 260,
                    'eco_certified' => true,
                    'additional_cost' => 80.00,
                ]
            );
        }
    }
}

