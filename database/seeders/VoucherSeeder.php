<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 active vouchers with various types
        Voucher::factory()
            ->count(10)
            ->create();

        // Create some expired vouchers
        Voucher::factory()
            ->count(3)
            ->create([
                'expires_at' => now()->subDays(rand(1, 30)),
                'is_active' => false,
            ]);
    }
}
