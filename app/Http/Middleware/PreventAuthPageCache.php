<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Prevent full-page HTML caching by LiteSpeed/CDNs when a user is authenticated,
 * so one user's header/session UI is never served to other visitors.
 */
class PreventAuthPageCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (Auth::check()) {
            $response->headers->set('Cache-Control', 'private, no-store, no-cache, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache');
        }

        $response->headers->set('Vary', 'Cookie', false);

        return $response;
    }
}
