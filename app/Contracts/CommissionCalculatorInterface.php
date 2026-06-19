<?php

namespace App\Contracts;

use App\Models\Member;

interface CommissionCalculatorInterface
{
    public function calculate(float $amount, Member $member): array;
}
