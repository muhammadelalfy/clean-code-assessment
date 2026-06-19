<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 clients
        Member::factory()
            ->client()
            ->count(10)
            ->create();

        // Create 15 freelancers
        Member::factory()
            ->freelancer()
            ->count(15)
            ->create();
    }
}
