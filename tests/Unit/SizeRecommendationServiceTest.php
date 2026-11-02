<?php

namespace Tests\Unit;

use App\Services\SizeRecommendationService;
use PHPUnit\Framework\TestCase;

class SizeRecommendationServiceTest extends TestCase
{
    public function test_recommends_appropriate_size(): void
    {
        $service = new SizeRecommendationService();
        $result = $service->recommendSize(175, 70, 'regular');

        $this->assertArrayHasKey('recommended_size', $result);
        $this->assertEquals('L', $result['recommended_size']);
        $this->assertArrayHasKey('measurements', $result);
    }

    public function test_oversized_fit_bumps_size_up(): void
    {
        $service = new SizeRecommendationService();
        $regularResult = $service->recommendSize(168, 52, 'regular');
        $oversizedResult = $service->recommendSize(168, 52, 'oversized');

        $this->assertEquals('S', $regularResult['recommended_size']);
        $this->assertEquals('M', $oversizedResult['recommended_size']);
    }
}

