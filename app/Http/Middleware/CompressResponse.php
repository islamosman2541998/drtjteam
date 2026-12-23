<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gzips the HTML of public pages (the server does not compress them): about 80% smaller pages.
 * Skipped for the dashboard, downloads and when the server or PHP already compresses.
 */
class CompressResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! $this->shouldCompress($request, $response)) {
            return $response;
        }

        $gz = gzencode($response->getContent(), 6);
        if ($gz === false) {
            return $response;
        }

        $response->setContent($gz);
        $response->headers->set('Content-Encoding', 'gzip');
        $response->headers->set('Content-Length', (string) strlen($gz));
        $response->setVary(array_unique(array_merge($response->getVary(), ['Accept-Encoding'])));

        return $response;
    }

    protected function shouldCompress(Request $request, Response $response): bool
    {
        $admin = trim((string) config('admin.path', 'admin'), '/');

        return function_exists('gzencode')
            && ! ini_get('zlib.output_compression')
            && ! $request->is($admin, $admin.'/*')
            && ! $request->isMethod('HEAD')
            && str_contains((string) $request->headers->get('Accept-Encoding'), 'gzip')
            && ! $response instanceof BinaryFileResponse
            && ! $response instanceof StreamedResponse
            && ! $response->headers->has('Content-Encoding')
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && strlen((string) $response->getContent()) > 1024;
    }
}
