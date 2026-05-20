<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\WithdrawalException;
use App\Http\Controllers\Controller;
use App\Http\Requests\WithdrawRequest;
use App\Http\Resources\TransactionResource;
use App\Services\WithdrawalService;
use Illuminate\Support\Str;

class WithdrawalController extends Controller
{
    public function __construct(private WithdrawalService $service) {}

    public function withdraw(WithdrawRequest $request)
    {
        try {
            $result = $this->service->withdraw(
                accountId:      $request->integer('account_id'),
                amount:         $request->integer('amount'),
                idempotencyKey: $request->input('idempotency_key', (string) Str::uuid()),
                userId:         $request->user()->id,
            );

            $status = $result['cached'] ? 200 : 201;

            return response()->json([
                'mesaj'        => $result['cached'] ? 'Eyni əməliyyat artıq mövcuddur.' : 'Pul çıxarışı uğurla tamamlandı.',
                'əməliyyat'    => new TransactionResource($result['transaction']),
                'icra_muddeti' => $result['execution_ms'] . ' ms',
            ], $status);
        } catch (WithdrawalException $e) {
            return response()->json([
                'mesaj' => $e->getMessage(),
            ], 422);
        }
    }
}
