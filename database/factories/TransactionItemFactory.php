<?php

namespace Database\Factories;

use App\Models\Denomination;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TransactionItem>
 */
class TransactionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_id' => Transaction::factory(),
            'denomination_id' => Denomination::factory(),
            'value' => fake()->randomElement([200, 100, 50, 20, 10, 5, 1]),
            'quantity' => fake()->numberBetween(1, 10),
        ];
    }
}
