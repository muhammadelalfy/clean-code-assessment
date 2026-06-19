<?php

namespace Database\Factories;

use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Models\Balance;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class BalanceFactory extends Factory
{
    protected $model = Balance::class;

    public function definition(): array
    {
        return [
            'process' => fake()->randomElement([OperationType::DEPOSIT, OperationType::WITHDRAWAL]),
            'member_id' => Member::factory(),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'project_id' => Project::factory(),
            'action' => fake()->randomElement([OperationStatus::COMPLETED, OperationStatus::PENDING]),
            'created' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function deposit(): static
    {
        return $this->state(fn (array $attributes) => [
            'process' => OperationType::DEPOSIT,
        ]);
    }

    public function withdrawal(): static
    {
        return $this->state(fn (array $attributes) => [
            'process' => OperationType::WITHDRAWAL,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => OperationStatus::COMPLETED,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => OperationStatus::PENDING,
        ]);
    }

    public function forExistingProject(): static
    {
        return $this->state(function (array $attributes) {
            $project = Project::query()
                ->whereNotNull('client_id')
                ->inRandomOrder()
                ->first();

            return $project ? [
                'member_id' => $project->client_id,
                'project_id' => $project->id,
            ] : [];
        });
    }
}
