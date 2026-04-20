<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware ensures only admin users can access protected routes
 * Redirects unauthenticated users to login
 * Returns 403 error for non-admin authenticated users
 */
class AdminMiddleware
{
    /**
     * Handle incoming request and verify admin access
     * 
     * @param Request $request The HTTP request
     * @param Closure $next The next middleware/route handler
     * @return Response The response from next handler or redirect
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
