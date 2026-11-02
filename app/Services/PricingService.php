<?php

namespace App\Services;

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
        // Base print cost per unit
        $printUnitCost = match ($printMethod) {
            'screenprint' => 90.00,
            'embroidery' => 180.00,
            'sublimation' => 120.00,
            default => 130.00, // DTF High Definition
        };

        $printLocationsCost = 0.00;
        if ($hasFrontPrint) $printLocationsCost += $printUnitCost;
        if ($hasBackPrint) $printLocationsCost += ($printUnitCost * 0.75); // Second side discount
        if ($hasSleevePrint) $printLocationsCost += ($printUnitCost * 0.45);

        $rawPerUnit = $baseProductPrice + $materialAddon + $printLocationsCost;

        // Determine quantity tier discount
        $discountPercent = 0;
        $tierName = 'Standard Single/Sample (1-9 pcs)';

        if ($quantity >= 50) {
            $discountPercent = 28;
            $tierName = 'Batch Hero Tier (50+ pcs)';
        } elseif ($quantity >= 30) {
            $discountPercent = 18;
            $tierName = 'Club Squad Tier (30-49 pcs)';
        } elseif ($quantity >= 10) {
            $discountPercent = 10;
            $tierName = 'Group Kickoff Tier (10-29 pcs)';
        }

        $discountPerUnit = ($rawPerUnit * ($discountPercent / 100));
        $finalPerUnitPrice = round($rawPerUnit - $discountPerUnit, 2);

        $subtotal = round($finalPerUnitPrice * $quantity, 2);
        $platformFee = round($subtotal * 0.02, 2); // 2% platform operations fee
        $estimatedDelivery = $quantity > 20 ? 120.00 : 60.00;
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

