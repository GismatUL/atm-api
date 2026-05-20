<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'user_id'   => $this->user_id,
            'currency'  => $this->whenLoaded('currency', fn() => [
                'code' => $this->currency->code,
                'name' => $this->currency->name,
            ]),
            'balance'   => $this->balance,
            'is_active' => $this->is_active,
        ];
    }
}