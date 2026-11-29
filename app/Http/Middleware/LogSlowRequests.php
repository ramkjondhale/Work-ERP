<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogSlowRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        $milliseconds = (microtime(true) - $start) * 1000;

        if ($milliseconds >= config('erp.slow_request_ms')) {
            Log::warning('Slow request', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ms' => round($milliseconds),
            ]);
        }

        return $response;
    }
}
