<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // check role exists in allowed roles
        if (!in_array($user->role, $roles)) {
            return $this->redirectBasedOnRole($user->role);
        }

        return $next($request);
    }

    private function redirectBasedOnRole($role)
    {
        return match ($role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'staff'    => redirect()->route('staff.dashboard'),
            'resident' => redirect()->route('resident.dashboard'),
            default    => abort(403, 'Unauthorized access'),
        };
    }
}