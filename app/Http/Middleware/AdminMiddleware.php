<?php

/**
 * Source-file documentation:
 * app/Http/Middleware/AdminMiddleware.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Implements the AdminMiddleware class used by this application.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->is_admin) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
