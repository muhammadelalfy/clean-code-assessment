<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MemberSeeder::class,
            VoucherSeeder::class,
            ProjectSeeder::class,
            TransactionSeeder::class,
            BalanceSeeder::class,
            VoucherRedeemSeeder::class,
            InvoiceSeeder::class,
            UpdateMemberBalancesSeeder::class, // Must be last to calculate correct balances
        ]);
    }
}
