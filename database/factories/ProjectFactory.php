<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'client_id' => Member::factory()->client(),
            'freelancer_id' => Member::factory()->freelancer(),
            'budget' => fake()->randomFloat(2, 500, 10000),
            'status' => fake()->randomElement(['pending', 'active', 'completed', 'cancelled']),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function forExistingFreelancer(): static
    {
        return $this->state(function (array $attributes) {
            $freelancer = Member::query()
                ->where('type', 'Freelancer')
                ->inRandomOrder()
                ->first();

            return $freelancer ? [
                'freelancer_id' => $freelancer->id,
            ] : [];
        });
    }

    public function forExistingClient(): static
    {
        return $this->state(function (array $attributes) {
            $client = Member::query()
                ->where('type', 'Client')
                ->inRandomOrder()
                ->first();

            return $client ? [
                'client_id' => $client->id,
            ] : [];
        });
    }
}
