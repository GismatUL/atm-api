<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'denomination_value' => $this->value,
            'quantity'           => $this->quantity,
            'subtotal'           => $this->value * $this->quantity,
        ];
    }
}