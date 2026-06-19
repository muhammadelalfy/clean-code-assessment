<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Project;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'transaction' => 'TXN-' . strtoupper(fake()->unique()->bothify('??########')),
            'project_id' => Project::factory(),
            'client_id' => Member::factory()->client(),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'data' => [
                'payment_method' => fake()->randomElement(['card', 'bank_transfer', 'paypal']),
                'payment_status' => 'completed',
            ],
        ];
    }

    public function forCompletedProject(): static
    {
        return $this->state(function (array $attributes) {
            $project = Project::query()
                ->where('status', 'completed')
                ->whereNotNull('freelancer_id')
                ->whereDoesntHave('transaction')
                ->inRandomOrder()
                ->first();

            if (!$project) {
                return [];
            }

            return [
                'project_id' => $project->id,
                'client_id' => $project->client_id,
                'amount' => $project->budget ?? fake()->randomFloat(2, 100, 5000),
            ];
        });
    }
}
