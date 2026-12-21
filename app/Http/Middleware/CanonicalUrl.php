<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One permanent redirect to the canonical address, exactly as the old WordPress site did:
 *  - https and the APP_URL host (no www) on the live server;
 *  - a trailing slash on every page address (/about-us → /about-us/), like WordPress /%postname%/.
 * Files, form endpoints, feeds, sitemaps and the dashboard are left alone.
 */
class CanonicalUrl
{
    /** First path segments that are not pages. */
    private const NOT_PAGES = ['booking', 'comments', 'feed', 'lang', 'up', 'wp-content', 'wp-admin', 'wp-json', 'livewire', 'storage', 'uploads', 'assets', 'vendor'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $this->encodeLocation($next($request));
        }

        $target = $this->canonical($request);

        return $target ? redirect()->to($target, 301) : $this->encodeLocation($next($request));
    }

    /** Redirect headers must be plain ASCII: Arabic addresses are percent-encoded, as WordPress sends them. */
    private function encodeLocation(Response $response): Response
    {
        $location = $response->headers->get('Location');
        if ($location !== null && preg_match('/[^\x21-\x7E]/', $location)) {
            $response->headers->set('Location', preg_replace_callback('/[^\x21-\x7E]/', fn ($m) => rawurlencode($m[0]), $location));
        }

        return $response;
    }

    private function canonical(Request $request): ?string
    {
        $uri = $request->getRequestUri();                       // raw path + query, as sent
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $query = (string) parse_url($uri, PHP_URL_QUERY);
        $base = $request->getBaseUrl();                         // non-empty when installed in a sub-folder
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = $path === '' ? '/' : $path;

        $changed = false;

        // Trailing slash on pages
        if ($this->isPage($path) && ! str_ends_with($path, '/')) {
            $path .= '/';
            $changed = true;
        }

        // https + canonical host, on the live server only
        $scheme = $request->getScheme();
        $host = $request->getHttpHost();
        $app = parse_url((string) config('app.url'));
        if (app()->environment('production') && ! empty($app['host'])) {
            $wantHost = $app['host'].(isset($app['port']) ? ':'.$app['port'] : '');
            $wantScheme = $app['scheme'] ?? $scheme;
            $sameSite = strcasecmp(preg_replace('/^www\./i', '', $host), preg_replace('/^www\./i', '', $wantHost)) === 0;
            if ($sameSite && (strcasecmp($host, $wantHost) !== 0 || $scheme !== $wantScheme)) {
                [$scheme, $host] = [$wantScheme, $wantHost];
                $changed = true;
            }
        }

        return $changed ? $scheme.'://'.$host.$base.$path.($query !== '' ? '?'.$query : '') : null;
    }

    private function isPage(string $path): bool
    {
        if ($path === '/' || str_ends_with($path, '/')) {
            return false;                                      // already fine
        }
        $segments = explode('/', trim($path, '/'));
        if (($segments[0] ?? '') === 'en') {
            array_shift($segments);
            if ($segments === []) {
                return true;                                   // /en → /en/
            }
        }
        $first = rawurldecode($segments[0] ?? '');
        $last = rawurldecode(end($segments) ?: '');
        $admin = trim((string) config('admin.path', 'admin'), '/');

        return ! in_array($first, [...self::NOT_PAGES, $admin], true)
            && $last !== 'feed'
            && ! str_contains($last, '.');                    // robots.txt, sitemap.xml, files
    }
}
