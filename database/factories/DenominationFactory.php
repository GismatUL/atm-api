<?php

namespace Database\Factories;

use App\Models\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Denomination>
 */
class DenominationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'currency_id' => Currency::factory(),
            'value' => fake()->randomElement([200, 100, 50, 20, 10, 5, 1]),
            'quantity' => fake()->numberBetween(10, 500),
            'is_active' => true,

        ];
    }
}
