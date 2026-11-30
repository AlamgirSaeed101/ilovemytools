<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Every /api/* response is personal or live data (the visitor's IP, lookups, form replies), so it
 * must never be stored by Cloudflare or the browser: Cache-Control: no-store, private.
 */
class ApiNoStore
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
