<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * Behind Cloudflare every request reaches the server from a Cloudflare address, and the visitor's
 * real IP arrives in the CF-Connecting-IP header. When (and only when) the request comes from one of
 * Cloudflare's published ranges, this puts that header's IP into REMOTE_ADDR, so $request->ip() is
 * the visitor everywhere: the "What Is My IP" tool, rate limits and logs. A request from any other
 * address keeps its own IP, so the header can't be spoofed by calling the server directly.
 *
 * Ranges: https://www.cloudflare.com/ips/ (update config/cloudflare.php if Cloudflare changes them).
 */
class CloudflareClientIp
{
    public function handle(Request $request, Closure $next): Response
    {
        $remote = (string) $request->server('REMOTE_ADDR', '');
        $header = trim((string) $request->headers->get('CF-Connecting-IP', ''));

        if ($header !== '' && $remote !== '' && filter_var($header, FILTER_VALIDATE_IP)
            && IpUtils::checkIp($remote, (array) config('cloudflare.ip_ranges', []))) {
            $request->server->set('REMOTE_ADDR', $header);
            // Keep X-Forwarded-For consistent so a trusted-proxy setting can't pick a spoofed entry.
            $request->headers->set('X-Forwarded-For', $header);
            $request->server->set('HTTP_X_FORWARDED_FOR', $header);
        }

        return $next($request);
    }
}
