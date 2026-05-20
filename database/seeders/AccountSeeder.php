<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $azn = Currency::where('code', 'AZN')->first();
        $usd = Currency::where('code', 'USD')->first();

        $users = User::all();

        foreach ($users as $user) {
            if ($azn) {
                Account::firstOrCreate(
                    ['user_id' => $user->id, 'currency_id' => $azn->id],
                    ['balance' => 1000.00, 'is_active' => true]
                );
            }

            if ($usd) {
                Account::firstOrCreate(
                    ['user_id' => $user->id, 'currency_id' => $usd->id],
                    ['balance' => 500.00, 'is_active' => true]
                );
            }
        }
    }
}