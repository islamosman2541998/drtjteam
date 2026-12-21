<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Only needed when the host puts a proxy (Cloudflare, a load balancer...) in front of the site
 * and "too many redirects" appears: set TRUSTED_PROXIES=* (or a list of IPs) in .env so the
 * site sees the visitor's real https scheme and IP. Off by default.
 */
class TrustConfiguredProxies
{
    public function handle(Request $request, Closure $next): Response
    {
        $proxies = trim((string) config('app.trusted_proxies'));
        if ($proxies !== '') {
            $list = $proxies === '*' ? [(string) $request->server('REMOTE_ADDR')] : array_map('trim', explode(',', $proxies));
            Request::setTrustedProxies($list,
                Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_HOST | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO);
        }

        return $next($request);
    }
}
