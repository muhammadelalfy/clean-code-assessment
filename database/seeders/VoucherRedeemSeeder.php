<?php

namespace Database\Seeders;

use App\Models\VoucherRedeem;
use Illuminate\Database\Seeder;

class VoucherRedeemSeeder extends Seeder
{
    public function run(): void
    {
        // Create 7 voucher redemptions
        VoucherRedeem::factory()
            ->count(7)
            ->create();
    }
}
