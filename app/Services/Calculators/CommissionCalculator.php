<?php

namespace App\Services\Calculators;

use App\Contracts\CommissionCalculatorInterface;
use App\Models\Member;

class CommissionCalculator implements CommissionCalculatorInterface
{
    private const TAX_RATE = 0.15;

    public function calculate(float $amount, Member $member): array
    {
        $commissionRate = $member->getCommissionRate();
        $commission = $amount * $commissionRate;
        $tax = $commission * self::TAX_RATE;

        return [
            'commission' => round($commission, 2),
            'commission_rate' => $commissionRate * 100,
            'tax' => round($tax, 2),
            'tax_rate' => self::TAX_RATE * 100,
        ];
    }
}
