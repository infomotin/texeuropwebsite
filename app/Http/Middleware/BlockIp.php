<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BlockIp
{
    protected ?string $countryCode = null;

    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin*')) {
            return $next($request);
        }

        $ip = $request->ip();

        $blocked = BlockedIp::where('is_active', true)
            ->where('block_type', 'ip')
            ->where('ip_address', $ip)
            ->exists();

        if ($blocked) {
            BlockedIp::where('ip_address', $ip)->where('is_active', true)->increment('hits');
            abort(403, 'Access blocked.');
        }

        $countryBlocked = BlockedIp::where('is_active', true)
            ->where('block_type', 'country')
            ->exists();

        if ($countryBlocked) {
            $countryCode = $this->getCountryCode($ip);
            if ($countryCode) {
                $blocked = BlockedIp::where('is_active', true)
                    ->where('block_type', 'country')
                    ->where('country_code', $countryCode)
                    ->exists();

                if ($blocked) {
                    BlockedIp::where('country_code', $countryCode)
                        ->where('block_type', 'country')
                        ->where('is_active', true)
                        ->increment('hits');
                    abort(403, 'Access blocked from your region.');
                }
            }
        }

        return $next($request);
    }

    protected function getCountryCode(string $ip): ?string
    {
        if ($this->countryCode) return $this->countryCode;

        try {
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=countryCode");
            if ($response->successful()) {
                $data = $response->json();
                $this->countryCode = $data['countryCode'] ?? null;
            }
        } catch (\Throwable $e) {
        }

        return $this->countryCode;
    }
}
