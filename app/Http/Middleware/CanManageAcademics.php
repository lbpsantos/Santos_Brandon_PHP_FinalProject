<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CanManageAcademics middleware restricts access to staff and admin users
 * Allows program and subject management operations
 * Redirects unauthenticated users to login
 * Returns 403 error for unauthorized users
 */
class CanManageAcademics
{
    /**
     * Handle incoming request and verify academic management access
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

        if (!auth()->user()->canManageAcademics()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
