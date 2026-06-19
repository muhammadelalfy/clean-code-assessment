<?php

namespace Tests\Unit\Services\Calculators;

use App\Enums\MemberType;
use App\Models\Member;
use App\Services\Calculators\CommissionCalculator;
use Tests\TestCase;

class CommissionCalculatorTest extends TestCase
{
    private CommissionCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new CommissionCalculator;
    }

    public function test_calculates_commission_for_client_correctly(): void
    {
        $member = new Member(['type' => MemberType::CLIENT]);
        $amount = 1000.00;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertEquals(80.00, $result['commission']); // 8% of 1000
        $this->assertEquals(8, $result['commission_rate']);
        $this->assertEquals(12.00, $result['tax']); // 15% of 80
        $this->assertEquals(15, $result['tax_rate']);
    }

    public function test_calculates_commission_for_freelancer_correctly(): void
    {
        $member = new Member(['type' => MemberType::FREELANCER]);
        $amount = 1000.00;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertEquals(150.00, $result['commission']); // 15% of 1000
        $this->assertEquals(15, $result['commission_rate']);
        $this->assertEquals(22.50, $result['tax']); // 15% of 150
        $this->assertEquals(15, $result['tax_rate']);
    }

    public function test_rounds_commission_to_two_decimal_places(): void
    {
        $member = new Member(['type' => MemberType::CLIENT]);
        $amount = 33.33;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertEquals(2.67, $result['commission']); // 8% of 33.33 = 2.6664
        $this->assertEquals(0.40, $result['tax']); // 15% of 2.67 = 0.4005
    }

    public function test_handles_zero_amount(): void
    {
        $member = new Member(['type' => MemberType::CLIENT]);
        $amount = 0.00;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertEquals(0.00, $result['commission']);
        $this->assertEquals(0.00, $result['tax']);
    }

    public function test_handles_large_amounts(): void
    {
        $member = new Member(['type' => MemberType::FREELANCER]);
        $amount = 100000.00;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertEquals(15000.00, $result['commission']);
        $this->assertEquals(2250.00, $result['tax']);
    }

    public function test_returns_all_required_fields(): void
    {
        $member = new Member(['type' => MemberType::CLIENT]);
        $amount = 100.00;

        $result = $this->calculator->calculate($amount, $member);

        $this->assertArrayHasKey('commission', $result);
        $this->assertArrayHasKey('commission_rate', $result);
        $this->assertArrayHasKey('tax', $result);
        $this->assertArrayHasKey('tax_rate', $result);
    }
}
