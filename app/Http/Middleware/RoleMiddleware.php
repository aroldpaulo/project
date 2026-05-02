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
     * @param  string[]  $roles The list of roles explicitly allowed for the route.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Check if user is authenticated
        if (!Auth::check()) {
            // Redirect unauthenticated users to the home/login page
            return redirect()->route('home');
        }
        
        $user = Auth::user();

        // ⭐ CRITICAL CHANGE: Super-User Check
        // If the user's role is 'Admin', grant access immediately to any panel.
        if ($user->role === 'Admin') {
            return $next($request);
        }

        // 2. Check if the user's role is in the list of required roles passed from the route.
        if (!in_array($user->role, $roles)) {
            // Unauthorized access: Log out the user and redirect.
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->with('error', 'Access denied. You do not have the required role.');
        }

        return $next($request);
    }
}