<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Denomination;
use Illuminate\Database\Seeder;

class DenominationSeeder extends Seeder
{
    public function run(): void
    {
        $denominations = [
            'AZN' => [
                ['value' => 200, 'quantity' => 50],
                ['value' => 100, 'quantity' => 100],
                ['value' => 50,  'quantity' => 200],
                ['value' => 20,  'quantity' => 300],
                ['value' => 10,  'quantity' => 500],
                ['value' => 5,   'quantity' => 500],
                ['value' => 1,   'quantity' => 1000],
            ],
            'USD' => [
                ['value' => 100, 'quantity' => 50],
                ['value' => 50,  'quantity' => 100],
                ['value' => 20,  'quantity' => 200],
                ['value' => 10,  'quantity' => 300],
                ['value' => 5,   'quantity' => 500],
                ['value' => 1,   'quantity' => 1000],
            ],
        ];

        foreach ($denominations as $code => $bills) {
            $currency = Currency::where('code', $code)->first();

            if (!$currency) {
                continue;
            }

            foreach ($bills as $bill) {
                Denomination::firstOrCreate(
                    ['currency_id' => $currency->id, 'value' => $bill['value']],
                    ['quantity' => $bill['quantity'], 'is_active' => true]
                );
            }
        }
    }
}