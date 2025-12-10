<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If user is not authenticated, let auth middleware handle it
        if (!$user) {
            return $next($request);
        }

        // Get current route name
        $routeName = $request->route()->getName();

        // Admin users bypass all permission checks
        if ($user->roles()->where('name', 'Admin')->exists()) {
            return $next($request);
        }

        // Check if any of user's roles has access to this page
        $hasAccess = false;
        foreach ($user->roles as $role) {
            if ($role->hasAccessToPage($routeName)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        return $next($request);
    }
}
