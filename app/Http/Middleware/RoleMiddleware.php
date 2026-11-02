<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Please sign in to access this page.');
        }

        $user = Auth::user();

        // Super Admin can access everything
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Check if user's role matches any allowed role
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized access. You do not have the required permissions for this portal.');
        }

        return $next($request);
    }
}

