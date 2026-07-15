<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (! function_exists('money')) {
            require_once __DIR__.'/../../app/Helpers/helpers.php';
        }
        if (! function_exists('config')) {
            function config($key = null, $default = null) { return $default; }
        }
    }

    public function test_percent_handles_zero_denominator(): void
    {
        $this->assertSame(0, percent(10, 0));
    }

    public function test_percent_caps_at_hundred(): void
    {
        $this->assertSame(100.0, percent(200, 100));
    }

    public function test_financial_health_score_is_bounded(): void
    {
        $score = financial_health_score([
            'savings_rate' => 100, 'expense_ratio' => 0, 'emergency_months' => 12, 'debt_ratio' => 0,
        ]);
        $this->assertGreaterThanOrEqual(0, $score);
        $this->assertLessThanOrEqual(100, $score);
    }
}
