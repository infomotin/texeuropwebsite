<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RequestLogger
{
    public function handle(Request $request, Closure $next): Response
    {
        $enabled = SiteSetting::get('request_logging_enabled', '1') === '1';
        if (!$enabled) {
            return $next($request);
        }

        $start = microtime(true);

        $response = $next($request);

        $duration = round((microtime(true) - $start) * 1000, 2);

        // Only log non-static, non-asset requests
        if ($this->shouldLog($request)) {
            Log::channel('request_log')->info('', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => $response->getStatusCode(),
                'duration_ms' => $duration,
                'user' => auth()->id(),
            ]);
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        // Skip static assets
        $path = $request->path();
        if (preg_match('/\.(css|js|ico|png|jpg|jpeg|gif|webp|svg|woff2?|ttf|eot)$/', $path)) {
            return false;
        }

        // Only log admin and API routes
        if (!str_starts_with($path, 'admin') && !str_starts_with($path, 'api')) {
            return false;
        }

        return true;
    }
}
