<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectLanguage
{
    private array $countryLanguageMap = [
        'RU' => 'ru', 'UA' => 'ru', 'BY' => 'ru', 'KZ' => 'ru', 'KG' => 'ru',
        'UZ' => 'ru', 'TJ' => 'ru', 'TM' => 'ru', 'AZ' => 'ru', 'AM' => 'ru',
        'MD' => 'ru', 'GE' => 'ru', 'LT' => 'ru', 'LV' => 'ru', 'EE' => 'ru',
        'DE' => 'de', 'AT' => 'de', 'CH' => 'de', 'LI' => 'de',
        'FR' => 'fr', 'BE' => 'fr', 'LU' => 'fr', 'MC' => 'fr', 'CH' => 'fr',
        'IT' => 'it', 'SM' => 'it', 'VA' => 'it',
    ];

    public function handle(Request $request, Closure $next)
    {
        $supported = ['en', 'ru', 'de', 'fr', 'it'];

        $cookieLocale = $request->cookie('locale');
        if ($cookieLocale && in_array($cookieLocale, $supported)) {
            if (session('locale') !== $cookieLocale) {
                session(['locale' => $cookieLocale]);
            }
            app()->setLocale($cookieLocale);
            return $next($request);
        }

        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
            return $next($request);
        }

        $locale = $this->detectFromIp($request);
        session(['locale' => $locale]);
        app()->setLocale($locale);

        return $next($request);
    }

    private function detectFromIp(Request $request): string
    {
        $ip = $request->ip();

        if ($ip === '127.0.0.1' || $ip === '::1') {
            return session('locale', 'en');
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(2)
                ->get("http://ip-api.com/json/{$ip}?fields=countryCode");

            if ($response->successful()) {
                $countryCode = $response->json('countryCode', '');
                return $this->countryLanguageMap[$countryCode] ?? 'en';
            }
        } catch (\Exception $e) {
            // Silently fail - default to English
        }

        return 'en';
    }
}
