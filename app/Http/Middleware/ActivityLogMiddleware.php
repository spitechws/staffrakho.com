<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogMiddleware
{
    /**
     * Routes that should be excluded from logging
     */
    protected $excludedRoutes = [
        'activity-log',
        'horizon',
        'telescope',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log if user is authenticated and route is not excluded
        if (Auth::check() && !$this->shouldExcludeRoute($request)) {
            $this->logActivity($request, $response);
        }

        return $response;
    }

    /**
     * Check if route should be excluded from logging
     */
    protected function shouldExcludeRoute(Request $request): bool
    {
        $path = $request->path();
        
        // Exclude static assets and common paths
        if (preg_match('/\.(css|js|jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot)$/i', $path)) {
            return true;
        }

        // Exclude specific routes
        foreach ($this->excludedRoutes as $excluded) {
            if (str_contains($path, $excluded)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Log the activity
     */
    protected function logActivity(Request $request, Response $response): void
    {
        try {
            $user = Auth::user();
            $route = $request->route() ? $request->route()->getName() ?? $request->path() : $request->path();
            
            // Determine module based on route
            $module = 'web';
            if ($request->is('api/*')) {
                $module = 'api';
            } elseif ($request->is('dashboard/*')) {
                $module = 'admin';
            }

            // Prepare request data (exclude sensitive fields)
            $requestData = $request->except(['password', 'password_confirmation', '_token']);
            if (empty($requestData)) {
                $requestData = null;
            }

            ActivityLog::create([
                'user_id' => $user->id,
                'user_type' => $user->user_type ?? null,
                'user_name' => $user->name ?? null,
                'user_email' => $user->email ?? null,
                'action' => $request->method(),
                'route' => $route,
                'method' => $request->method(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'request_data' => $requestData ? json_encode($requestData) : null,
                'status_code' => $response->getStatusCode(),
                'response_message' => $this->getResponseMessage($response),
                'module' => $module,
            ]);
        } catch (\Exception $e) {
            // Silently fail logging to not interrupt the request
            // You can log this error if needed
        }
    }

    /**
     * Get response message from response
     */
    protected function getResponseMessage(Response $response): ?string
    {
        if ($response->getStatusCode() >= 400) {
            return 'Error occurred';
        }
        return null;
    }
}
