<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'transaction_id' => Transaction::factory(),
            'invoice' => 'INV-' . strtoupper(fake()->unique()->bothify('??########')),
        ];
    }
}
