<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Please log in to access the control panel.');
        }

        // Check if user has been banned
        if (Auth::user()->isBanned()) {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Your account has been suspended by an administrator.');
        }

        return $next($request);
    }
}
