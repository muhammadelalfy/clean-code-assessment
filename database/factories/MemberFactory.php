<?php

namespace Database\Factories;

use App\Enums\MemberType;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password', // Will be hashed automatically
            'type' => fake()->randomElement(MemberType::cases()),
            'balance' => fake()->randomFloat(2, 0, 10000),
        ];
    }

    public function client(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MemberType::CLIENT,
        ]);
    }

    public function freelancer(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MemberType::FREELANCER,
        ]);
    }
}
