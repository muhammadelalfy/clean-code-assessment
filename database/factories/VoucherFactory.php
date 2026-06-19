<?php

namespace Database\Factories;

use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;

class VoucherFactory extends Factory
{
    protected $model = Voucher::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('????####')),
            'type' => fake()->randomElement(['percentage', 'fixed']),
            'value' => fake()->randomFloat(2, 5, 100),
            'max_uses' => fake()->randomElement([null, 10, 50, 100]),
            'used_count' => 0,
            'expires_at' => fake()->optional(0.7)->dateTimeBetween('now', '+6 months'),
            'is_active' => true,
        ];
    }
}
