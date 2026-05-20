<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AccountResource;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = Account::with('currency')
            ->where('user_id', $request->user()->id)
            ->get();

        return AccountResource::collection($accounts);
    }

    public function show(Request $request, int $id)
    {
        $account = Account::with('currency')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return new AccountResource($account);
    }
}