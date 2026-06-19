<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Create 30 random projects (will create new members)
        Project::factory()
            ->count(30)
            ->create();

        // Create 40 completed projects using existing freelancers (so they can withdraw)
        Project::factory()
            ->completed()
            ->forExistingFreelancer()
            ->forExistingClient()
            ->count(40)
            ->create();
    }
}
