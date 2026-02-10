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
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles): Response
    {
        $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if (!$user->is_active) {
        auth()->logout();
        abort(403, 'Account disabled');
    }

    // Convert roles string to array
    $rolesArray = explode(',', $roles);

    if (!in_array($user->role, $rolesArray)) {
        abort(403, 'Unauthorized');
    }

        return $next($request);
    }
}
