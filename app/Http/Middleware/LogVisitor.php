<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;

class LogVisitor
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin*') || $request->is('_debugbar*') || $request->ajax()) {
            return $next($request);
        }

        try {
            $ua = $request->userAgent() ?? '';
            VisitorLog::create([
                'ip' => $request->ip(),
                'user_agent' => $ua,
                'url' => $request->fullUrl(),
                'referer' => $request->header('referer'),
                'method' => $request->method(),
                'device_type' => preg_match('/mobile|android|iphone|ipad|ipod/i', $ua) ? 'mobile' : 'desktop',
                'browser' => $this->detectBrowser($ua),
                'os' => $this->detectOs($ua),
                'visited_at' => now(),
            ]);
        } catch (\Throwable $e) {
        }

        return $next($request);
    }

    protected function detectBrowser(string $ua): string
    {
        if (stripos($ua, 'firefox') !== false) return 'Firefox';
        if (stripos($ua, 'edge') !== false) return 'Edge';
        if (stripos($ua, 'chrome') !== false) return 'Chrome';
        if (stripos($ua, 'safari') !== false) return 'Safari';
        if (stripos($ua, 'opera') !== false || stripos($ua, 'opr') !== false) return 'Opera';
        if (stripos($ua, 'msie') !== false || stripos($ua, 'trident') !== false) return 'IE';
        return 'Unknown';
    }

    protected function detectOs(string $ua): string
    {
        if (stripos($ua, 'windows') !== false) return 'Windows';
        if (stripos($ua, 'mac os') !== false || stripos($ua, 'macintosh') !== false) return 'macOS';
        if (stripos($ua, 'linux') !== false) return 'Linux';
        if (stripos($ua, 'android') !== false) return 'Android';
        if (stripos($ua, 'iphone') !== false || stripos($ua, 'ipad') !== false) return 'iOS';
        return 'Unknown';
    }
}
