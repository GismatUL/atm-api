<?php

namespace Database\Factories;

use App\Enums\TransactionStatus;
use App\Models\Account;
use App\Models\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([TransactionStatus::Success, TransactionStatus::Failed]);

        return [
            'account_id'     => Account::factory(),
            'currency_id'    => Currency::factory(),
            'amount'         => fake()->randomFloat(2, 5, 5000),
            'type'           => 'withdrawal',
            'status'         => $status,
            'failure_reason' => $status === TransactionStatus::Failed
                ? fake()->randomElement([
                    'Hesabda kifayət qədər vəsait yoxdur',
                    'Bankomatda uyğun əskinaz kombinasiyası mövcud deyil',
                ])
                : null,
            'deleted_by'     => null,
            'deleted_at'     => null,
        ];
    }
}