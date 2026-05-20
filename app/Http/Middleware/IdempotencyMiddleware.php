<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->input('idempotency_key');

        if (!$key) {
            return $next($request);
        }

        $lockKey = 'idempotency:' . $key;

        if (Cache::has($lockKey)) {
            return response()->json([
                'mesaj' => 'Bu açarla eyni sorğu hal-hazırda icra olunur.',
            ], 409);
        }

        Cache::put($lockKey, true, 30);

        try {
            $response = $next($request);
        } finally {
            Cache::forget($lockKey);
        }

        return $response;
    }
}