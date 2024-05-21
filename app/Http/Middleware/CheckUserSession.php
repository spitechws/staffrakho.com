<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckUserSession
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            // User is authenticated
            return $next($request);
        }

        // Redirect or handle unauthorized user
        return redirect()->route('login');
    }
}
