<?php

namespace App\Http\Controllers\Api;

use App\Enums\TransactionStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Models\AuditTrail;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with('items', 'currency')
            ->when($request->filled('account_id'), fn($q) => $q->where('account_id', $request->account_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return TransactionResource::collection($transactions);
    }

    public function destroy(Request $request, int $id)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['mesaj' => 'İcazə yoxdur. Admin səlahiyyəti tələb olunur.'], 403);
        }

        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === TransactionStatus::Deleted) {
            return response()->json(['mesaj' => 'Əməliyyat artıq silinib.'], 409);
        }

        $old = $transaction->only(['status', 'deleted_by', 'deleted_at']);

        $transaction->update([
            'status'     => TransactionStatus::Deleted,
            'deleted_by' => $request->user()->id,
            'deleted_at' => now(),
        ]);

        AuditTrail::create([
            'user_id'    => $request->user()->id,
            'action'     => 'deleted',
            'model_type' => Transaction::class,
            'model_id'   => $transaction->id,
            'old_values' => $old,
            'new_values' => $transaction->fresh()->only(['status', 'deleted_by', 'deleted_at']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['mesaj' => 'Əməliyyat uğurla silindi.']);
    }
}