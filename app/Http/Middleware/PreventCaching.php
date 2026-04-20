<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * PreventCaching middleware adds headers to prevent browser caching
 * Ensures authenticated page content is not cached
 * Improves security for sensitive user data
 */
class PreventCaching
{
    /**
     * Handle incoming request and add no-cache headers
     * 
     * @param Request $request The HTTP request
     * @param Closure $next The next middleware/route handler
     * @return Response The response with cache prevention headers
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent browser caching
        $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', '0');

        return $response;
    }
}
