<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Spatie\Honeypot\ProtectAgainstSpam;

class HoneypotGuard
{
    public function handle(Request $request, Closure $next)
    {
        $enabled = SiteSetting::get('security_honeypot_enabled', '0') === '1';
        if (!$enabled) {
            return $next($request);
        }

        return app(ProtectAgainstSpam::class)->handle($request, $next);
    }
}
