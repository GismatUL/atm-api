<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Currency>
 */
class CurrencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $currency = fake()->unique()->randomElement([
            ['code' => 'AZN', 'name' => 'Azərbaycan Manatı'],
            ['code' => 'USD', 'name' => 'US Dollar'],
        ]);

        return [
            'code' => $currency['code'],
            'name' => $currency['name'],
            'is_active' => true,
        ];
    }
}
