<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_id'      => ['required', 'integer', 'exists:accounts,id'],
            'amount'          => ['required', 'integer', 'min:1'],
            'idempotency_key' => ['sometimes', 'string', 'max:64'],
        ];
    }
}