<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Routing\Middleware\ThrottleRequests;

class LocalBypassThrottle extends ThrottleRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int|string  $maxAttempts
     * @param  float|int  $decayMinutes
     * @param  string  $prefix
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle($request, Closure $next, $maxAttempts = 60, $decayMinutes = 1, $prefix = '')
    {
        // Bypass rate limiting entirely if:
        // 1. Running in local or testing environments.
        // 2. Request is from localhost (127.0.0.1, ::1) or local development domains (.test / localhost).
        if (
            app()->environment('local', 'testing') ||
            app()->runningUnitTests() ||
            in_array($request->ip(), ['127.0.0.1', '::1']) ||
            str_contains($request->getHost(), 'localhost') ||
            str_contains($request->getHost(), '.test')
        ) {
            return $next($request);
        }

        return parent::handle($request, $next, $maxAttempts, $decayMinutes, $prefix);
    }
}
