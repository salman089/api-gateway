<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use App\Models\ApiLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $keyString = $request->header('X-API-KEY');

        if (! $keyString) {
            return response()->json(['error' => 'Unauthorized. Missing X-API-KEY header.'], 401);
        }

        $apiKey = ApiKey::where('key', $keyString)->where('is_active', true)->first();

        if (! $apiKey) {
            ApiLog::create([
                'endpoint' => $request->path(),
                'ip_address' => $request->ip(),
                'status_code' => 401,
            ]);

            return response()->json(['error' => 'Unauthorized. Invalid or inactive API Key.'], 401);
        }

        $cacheKey = 'api_limit_'.$apiKey->id;

        if (! Cache::has($cacheKey)) {
            Cache::put($cacheKey, 1, now()->addMinute());
            $hits = 1;
        } else {
            $hits = Cache::increment($cacheKey);
        }

        if ($hits > $apiKey->rate_limit) {
            ApiLog::create([
                'api_key_id' => $apiKey->id,
                'endpoint' => $request->path(),
                'ip_address' => $request->ip(),
                'status_code' => 429,
            ]);

            return response()->json([
                'error' => 'Too Many Requests. Rate limit exceeded.',
                'limit' => $apiKey->rate_limit,
                'current_hits' => $hits,
            ], 429);
        }

        $response = $next($request);

        ApiLog::create([
            'api_key_id' => $apiKey->id,
            'endpoint' => $request->path(),
            'ip_address' => $request->ip(),
            'status_code' => $response->getStatusCode(),
        ]);

        return $response;
    }
}
