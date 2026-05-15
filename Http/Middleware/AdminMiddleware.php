<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // check user login + role
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // agar admin nahi hai
        abort(403, 'Unauthorized');
    }
}