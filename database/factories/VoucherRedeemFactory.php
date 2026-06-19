<?php

namespace Database\Factories;

use App\Models\VoucherRedeem;
use App\Models\Voucher;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class VoucherRedeemFactory extends Factory
{
    protected $model = VoucherRedeem::class;

    public function definition(): array
    {
        return [
            'voucher_id' => Voucher::factory(),
            'member_id' => Member::factory(),
            'redeem' => fake()->boolean(70),
            'projects' => null,
        ];
    }
}
