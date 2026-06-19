<?php

namespace Database\Seeders;

use App\Enums\OperationStatus;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Database\Seeder;

class BalanceSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 completed deposit operations without projects (manual deposits)
        Balance::factory()
            ->deposit()
            ->completed()
            ->count(10)
            ->create([
                'project_id' => null,
            ]);

        // Create 15 deposits for clients with projects (so they can withdraw later)
        Balance::factory()
            ->deposit()
            ->completed()
            ->forExistingProject()
            ->count(15)
            ->create();

        // Create 8 withdrawal operations
        Balance::factory()
            ->withdrawal()
            ->count(8)
            ->create();

        // Create 5 pending withdrawal operations
        Balance::factory()
            ->withdrawal()
            ->count(5)
            ->create([
                'action' => OperationStatus::PENDING,
            ]);
    }
}
