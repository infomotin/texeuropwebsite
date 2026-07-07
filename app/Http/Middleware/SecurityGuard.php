<?php

namespace App\Http\Middleware;

use App\Services\SecurityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityGuard
{
    public function handle(Request $request, Closure $next): Response
    {
        $security = app(SecurityService::class);

        if ($security->isIpBlocked($request->ip())) {
            abort(403, 'Your IP address has been blocked.');
        }

        return $next($request);
    }
}
