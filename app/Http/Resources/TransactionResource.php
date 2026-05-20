<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'account_id'      => $this->account_id,
            'currency'        => $this->whenLoaded('currency', fn() => [
                'code' => $this->currency->code,
                'name' => $this->currency->name,
            ]),
            'amount'          => $this->amount,
            'type'            => $this->type,
            'status'          => $this->status,
            'failure_reason'  => $this->failure_reason,
            'banknotes'       => TransactionItemResource::collection($this->whenLoaded('items')),
            'deleted_by'      => $this->deleted_by,
            'deleted_at'      => $this->deleted_at,
            'created_at'      => $this->created_at,
        ];
    }
}