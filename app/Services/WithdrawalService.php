<?php

namespace App\Services;

use App\Enums\TransactionStatus;
use App\Exceptions\WithdrawalException;
use App\Models\Account;
use App\Models\AuditTrail;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class WithdrawalService
{
    public function withdraw(int $accountId, int $amount, string $idempotencyKey, ?int $userId): array
    {
        $existing = Transaction::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return [
                'transaction'  => $existing->load('items.denomination', 'currency'),
                'cached'       => true,
                'execution_ms' => 0,
            ];
        }

        $startTime     = microtime(true);
        $failureReason = null;

        try {
            $transaction = DB::transaction(function () use ($accountId, $amount, $idempotencyKey, $userId, &$failureReason) {
                $account = Account::lockForUpdate()->findOrFail($accountId);

                if (!$account->is_active) {
                    $failureReason = 'Hesab aktiv deyil';
                    throw new WithdrawalException($failureReason);
                }

                if ($account->balance < $amount) {
                    $failureReason = 'Hesabda kifayət qədər vəsait yoxdur';
                    throw new WithdrawalException($failureReason);
                }

                $denominations = DB::table('denominations')
                    ->select('id', 'value', 'quantity')
                    ->where('currency_id', $account->currency_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->orderByDesc('value')
                    ->get();

                $combination = $this->calculateDenominations($amount, $denominations);

                if (empty($combination)) {
                    $failureReason = 'Bankomatda uyğun əskinaz kombinasiyası mövcud deyil';
                    throw new WithdrawalException($failureReason);
                }

                $account->decrement('balance', $amount);

                $cases = collect($combination)
                    ->map(fn($item) => 'WHEN id = ' . (int) $item['denomination']->id . ' THEN quantity - ' . (int) $item['quantity'])
                    ->join(' ');
                $ids = collect($combination)->map(fn($item) => (int) $item['denomination']->id)->join(',');

                DB::statement("UPDATE denominations SET quantity = CASE {$cases} END WHERE id IN ({$ids})");

                $transaction = Transaction::create([
                    'idempotency_key' => $idempotencyKey,
                    'account_id'      => $account->id,
                    'currency_id'     => $account->currency_id,
                    'amount'          => $amount,
                    'type'            => 'withdrawal',
                    'status'          => TransactionStatus::Success,
                ]);

                $now = now();
                DB::table('transaction_items')->insert(
                    collect($combination)->map(fn($item) => [
                        'transaction_id'  => $transaction->id,
                        'denomination_id' => $item['denomination']->id,
                        'value'           => $item['denomination']->value,
                        'quantity'        => $item['quantity'],
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ])->toArray()
                );

                AuditTrail::create([
                    'user_id'    => $userId,
                    'action'     => 'withdrawal',
                    'model_type' => Transaction::class,
                    'model_id'   => $transaction->id,
                    'old_values' => ['balans' => $account->balance + $amount],
                    'new_values' => ['balans' => $account->balance],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                return $transaction->load('items.denomination', 'currency');
            });

            return [
                'transaction'  => $transaction,
                'cached'       => false,
                'execution_ms' => round((microtime(true) - $startTime) * 1000, 2),
            ];
        } catch (WithdrawalException $e) {
            $this->recordFailedTransaction($accountId, $amount, $idempotencyKey, $failureReason, $userId);
            throw $e;
        }
    }

    private function calculateDenominations(int $amount, $denominations): array
    {
        $result    = [];
        $remaining = $amount;

        foreach ($denominations as $denomination) {
            if ($remaining <= 0) {
                break;
            }

            $needed = (int) floor($remaining / $denomination->value);
            $count  = min($needed, $denomination->quantity);

            if ($count > 0) {
                $result[]  = ['denomination' => $denomination, 'quantity' => $count];
                $remaining -= $count * $denomination->value;
            }
        }

        if ($remaining !== 0) {
            return [];
        }

        return $result;
    }

    private function recordFailedTransaction(
        int $accountId,
        int $amount,
        string $idempotencyKey,
        ?string $reason,
        ?int $userId
    ): void {
        $transaction = Transaction::create([
            'idempotency_key' => $idempotencyKey,
            'account_id'      => $accountId,
            'currency_id'     => Account::find($accountId)?->currency_id,
            'amount'          => $amount,
            'type'            => 'withdrawal',
            'status'          => TransactionStatus::Failed,
            'failure_reason'  => $reason,
        ]);

        AuditTrail::create([
            'user_id'    => $userId,
            'action'     => 'withdrawal_failed',
            'model_type' => Transaction::class,
            'model_id'   => $transaction->id,
            'old_values' => null,
            'new_values' => ['sebeb' => $reason],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
