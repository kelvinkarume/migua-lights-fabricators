<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role, ...$additionalRoles)
    {
        $user = Auth::user();

        $allowedRoles = array_merge(explode(',', $role), $additionalRoles);
        if (!$user || !in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
