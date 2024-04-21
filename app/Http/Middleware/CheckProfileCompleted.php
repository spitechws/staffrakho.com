<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
      
        if (auth()->check()) {
            if (auth()->user()->is_profile_completed) {
                return $next($request);
            } else {

                if (auth()->user()->user_type == USER_TYPE_EMPLOYER) {
                    $route = 'employer.profile';
                } elseif (auth()->user()->user_type == USER_TYPE_SEEKER) {
                    $route = 'seeker.dashboard';
                }
                return redirect()->route($route)->with('error', 'Please complete your profile first');
            }
        }
        return $next($request);
    }
}
