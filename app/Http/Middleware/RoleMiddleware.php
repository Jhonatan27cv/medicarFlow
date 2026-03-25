<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Verify if the user is authenticated
        $roles = explode('|', $role);
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Verify if the authenticated user has the required role
        $user = Auth::user();
        foreach ($roles as $role) {
            if ($user->role->role_name === $role) {
                return $next($request);
            }
        }

        // If the user does not have the required role, abort with a 403 error
        abort(403, 'Acceso no autorizado.');
    }
}
