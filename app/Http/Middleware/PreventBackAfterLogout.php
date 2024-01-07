<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PreventBackAfterLogout
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check())
        {
            // If the user is not logged in, prevent caching for the page
            return $next($request)->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
        }

        return $next($request);
    }
}
