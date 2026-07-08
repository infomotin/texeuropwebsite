<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $supported = ['en', 'ru', 'de', 'fr', 'it'];

        if (in_array($locale, $supported)) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
            $request->session()->save();
        }

        $referrer = $request->headers->get('referer');
        $response = redirect($referrer ?: '/');
        if (in_array($locale, $supported)) {
            $response->withCookie(cookie()->forever('locale', $locale));
        }
        return $response;
    }
}
