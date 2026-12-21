<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Dashboard language chosen by the user (Arabic by default). */
class AdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('admin_locale', config('app.locale'));
        app()->setLocale(in_array($locale, ['ar', 'en'], true) ? $locale : 'ar');

        $response = $next($request);
        // Dashboard pages must never be stored by browsers or proxies.
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
