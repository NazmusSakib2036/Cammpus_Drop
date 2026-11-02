<?php

namespace Tests\Unit;

use App\Services\PricingService;
use PHPUnit\Framework\TestCase;

class PricingServiceTest extends TestCase
{
    public function test_single_piece_standard_pricing(): void
    {
        $service = new PricingService();
        $breakdown = $service->calculateBreakdown(
            baseProductPrice: 1000.00,
            quantity: 1,
            printMethod: 'dtf',
            hasFrontPrint: true,
            hasBackPrint: false
        );

        $this->assertEquals(0, $breakdown['discount_percentage']);
        $this->assertEquals(1, $breakdown['quantity']);
        $this->assertGreaterThan(1000.00, $breakdown['final_per_unit_price']);
    }

    public function test_bulk_tier_discount_applied_for_50_plus_pieces(): void
    {
        $service = new PricingService();
        $breakdown = $service->calculateBreakdown(
            baseProductPrice: 1000.00,
            quantity: 50,
            printMethod: 'dtf',
            hasFrontPrint: true,
            hasBackPrint: false
        );

        $this->assertEquals(28, $breakdown['discount_percentage']);
        $this->assertStringContainsString('Batch Hero', $breakdown['tier_name']);
        $this->assertGreaterThan(0, $breakdown['total_savings']);
    }

    public function test_multi_location_printing_adds_cost(): void
    {
        $service = new PricingService();
        $singlePrint = $service->calculateBreakdown(500.00, 10, 'dtf', true, false, false);
        $dualPrint = $service->calculateBreakdown(500.00, 10, 'dtf', true, true, false);

        $this->assertGreaterThan($singlePrint['final_per_unit_price'], $dualPrint['final_per_unit_price']);
    }
}

