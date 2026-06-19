<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 random transactions
        Transaction::factory()
            ->count(10)
            ->create();

        // Create transactions for completed projects (so freelancers can withdraw)
        Transaction::factory()
            ->forCompletedProject()
            ->count(60)
            ->create();
    }
}
