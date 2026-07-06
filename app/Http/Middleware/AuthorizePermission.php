<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthorizePermission
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission = 'dynamic'): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (Auth::user()->isBanned()) {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Your account has been suspended.');
        }

        // Resolve permission dynamically if 'dynamic' is passed (used for generic CRUD routes)
        if ($permission === 'dynamic') {
            $module = $request->route('module');
            
            if (!$module) {
                abort(500, 'Dynamic permission check failed: Module parameter not found in route.');
            }

            $action = 'view';
            if ($request->isMethod('POST')) {
                $action = 'create';
            } elseif ($request->isMethod('PUT') || $request->isMethod('PATCH')) {
                // Notice that footer, header banner, contact page config use 'manage' instead of 'edit'
                if (in_array($module, ['header_banners', 'footer_contents', 'contact_configs'])) {
                    $action = 'manage';
                } else {
                    $action = 'edit';
                }
            } elseif ($request->isMethod('DELETE')) {
                $action = 'delete';
            } else {
                // If it is create or edit form views (GET)
                if (str_contains($request->route()->getName(), 'create')) {
                    $action = 'create';
                } elseif (str_contains($request->route()->getName(), 'edit')) {
                    if (in_array($module, ['header_banners', 'footer_contents', 'contact_configs'])) {
                        $action = 'manage';
                    } else {
                        $action = 'edit';
                    }
                }
            }

            $permission = "{$action}-{$module}";
        }

        if (!Auth::user()->hasPermission($permission)) {
            abort(403, "Unauthorized action. You do not possess the required permission: '{$permission}'");
        }

        return $next($request);
    }
}
