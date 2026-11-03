<?php

namespace App\Services;

use App\Models\Setting;

class PricingService
{
    /**
     * Calculate comprehensive price breakdown for single or bulk merchandise orders.
     */
    public function calculateBreakdown(
        float $baseProductPrice,
        int $quantity,
        string $printMethod = 'dtf',
        bool $hasFrontPrint = true,
        bool $hasBackPrint = false,
        bool $hasSleevePrint = false,
        float $materialAddon = 0.00
    ): array {
        // Base print cost per unit from admin settings or method
        $frontPrintFee = (float) Setting::get('customization_fee_front', 120.00);
        $backPrintFee = (float) Setting::get('customization_fee_back', 80.00);

        $printUnitCost = match ($printMethod) {
            'screenprint' => max(80.0, $frontPrintFee * 0.75),
            'embroidery' => max(150.0, $frontPrintFee * 1.5),
            'sublimation' => max(110.0, $frontPrintFee),
            default => $frontPrintFee, // DTF High Definition
        };

        $printLocationsCost = 0.00;
        if ($hasFrontPrint) $printLocationsCost += $printUnitCost;
        if ($hasBackPrint) $printLocationsCost += $backPrintFee;
        if ($hasSleevePrint) $printLocationsCost += ($printUnitCost * 0.45);

        $rawPerUnit = $baseProductPrice + $materialAddon + $printLocationsCost;

        // Determine quantity tier discount from admin settings
        $tier10 = (float) Setting::get('discount_tier_10_29', 10.0);
        $tier30 = (float) Setting::get('discount_tier_30_49', 18.0);
        $tier50 = (float) Setting::get('discount_tier_50_plus', 28.0);

        $discountPercent = 0;
        $tierName = 'Standard Single/Sample (1-9 pcs)';

        if ($quantity >= 50) {
            $discountPercent = $tier50;
            $tierName = "Batch Hero Tier (50+ pcs - {$tier50}% off)";
        } elseif ($quantity >= 30) {
            $discountPercent = $tier30;
            $tierName = "Club Squad Tier (30-49 pcs - {$tier30}% off)";
        } elseif ($quantity >= 10) {
            $discountPercent = $tier10;
            $tierName = "Group Kickoff Tier (10-29 pcs - {$tier10}% off)";
        }

        $discountPerUnit = ($rawPerUnit * ($discountPercent / 100));
        $finalPerUnitPrice = round($rawPerUnit - $discountPerUnit, 2);

        $subtotal = round($finalPerUnitPrice * $quantity, 2);
        $platformFee = round($subtotal * 0.02, 2); // 2% platform operations fee
        
        $shippingInside = (float) Setting::get('shipping_inside_dhaka', 60.00);
        $shippingOutside = (float) Setting::get('shipping_outside_dhaka', 120.00);
        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 2500.00);

        $estimatedDelivery = $quantity > 20 ? $shippingOutside : $shippingInside;
        if ($subtotal >= $freeShippingThreshold) {
            $estimatedDelivery = 0.00;
        }

        $totalEstimated = round($subtotal + $platformFee + $estimatedDelivery, 2);

        return [
            'quantity' => $quantity,
            'tier_name' => $tierName,
            'discount_percentage' => $discountPercent,
            'base_product_unit_price' => $baseProductPrice,
            'material_addon_unit' => $materialAddon,
            'printing_cost_unit' => round($printLocationsCost, 2),
            'discount_saved_per_unit' => round($discountPerUnit, 2),
            'final_per_unit_price' => $finalPerUnitPrice,
            'subtotal' => $subtotal,
            'platform_fee' => $platformFee,
            'estimated_delivery' => $estimatedDelivery,
            'total_estimated' => $totalEstimated,
            'total_savings' => round(($rawPerUnit * $quantity) - $subtotal, 2),
        ];
    }
}

