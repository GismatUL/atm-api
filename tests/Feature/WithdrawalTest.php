<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WithdrawalTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private User $user;
    private User $admin;
    private Account $account;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user    = User::where('email', 'test@example.com')->first();
        $this->admin   = User::where('email', 'admin@example.com')->first();
        $this->account = Account::where('user_id', $this->user->id)
            ->whereHas('currency', fn($q) => $q->where('code', 'AZN'))
            ->first();
    }

    public function test_successful_withdrawal(): void
    {
        $amount = 123;

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/withdraw', [
                'account_id'      => $this->account->id,
                'amount'          => $amount,
                'idempotency_key' => 'key-success',
            ])
            ->assertStatus(201);

        $this->assertDatabaseHas('accounts', [
            'id'      => $this->account->id,
            'balance' => $this->account->balance - $amount,
        ]);
    }

    public function test_withdrawal_uses_minimum_banknotes(): void
    {
        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/withdraw', [
                'account_id'      => $this->account->id,
                'amount'          => 250,
                'idempotency_key' => 'key-minimum',
            ])
            ->assertStatus(201);

        $total = collect($response->json('əməliyyat.banknotes'))->sum('quantity');
        $this->assertEquals(2, $total);
    }

    public function test_withdrawal_fails_when_insufficient_balance(): void
    {
        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/withdraw', [
                'account_id'      => $this->account->id,
                'amount'          => (int) $this->account->balance + 100,
                'idempotency_key' => 'key-insufficient',
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['mesaj' => 'Hesabda kifayət qədər vəsait yoxdur']);

        $this->assertDatabaseHas('accounts', [
            'id'      => $this->account->id,
            'balance' => $this->account->balance,
        ]);
    }

    public function test_withdrawal_fails_when_no_denomination_combination_possible(): void
    {
        DB::table('denominations')->update(['quantity' => 0]);

        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/withdraw', [
                'account_id'      => $this->account->id,
                'amount'          => 50,
                'idempotency_key' => 'key-impossible',
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['mesaj' => 'Bankomatda uyğun əskinaz kombinasiyası mövcud deyil']);
    }

    public function test_admin_can_delete_transaction(): void
    {
        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/withdraw', [
                'account_id'      => $this->account->id,
                'amount'          => 10,
                'idempotency_key' => 'key-delete',
            ]);

        $transaction = Transaction::first();

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson('/api/transactions/' . $transaction->id)
            ->assertStatus(200)
            ->assertJsonFragment(['mesaj' => 'Əməliyyat uğurla silindi.']);

        $this->assertDatabaseHas('transactions', [
            'id'     => $transaction->id,
            'status' => 'deleted',
        ]);
    }
}
