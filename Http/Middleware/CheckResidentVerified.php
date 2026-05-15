<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckResidentVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'resident' && $user->is_verified == 0) {
            Auth::logout();

            return redirect()->route('verify.otp.form', $user->id)
                ->with('error', 'Please verify your email first');
        }

        return $next($request);
    }
}
