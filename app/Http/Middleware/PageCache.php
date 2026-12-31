<?php

namespace App\Http\Middleware;

use App\Support\SiteCache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** Full-page cache for visitors. Any change in the dashboard bumps the version and clears it. */
class PageCache
{
    public function handle(Request $request, Closure $next)
    {
        if (! $this->cacheable($request)) {
            return $this->inlineCss($next($request));
        }

        // asset_version is part of the key so bumping it never serves pages that link old CSS/JS.
        $key = 'page.'.SiteCache::pageVersion().'.'.config('app.asset_version').'.'.md5($request->getRequestUri());
        if ($html = Cache::get($key)) {
            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8', 'X-Page-Cache' => 'HIT'])
                ->setPublic()->setMaxAge(0)->setSharedMaxAge((int) setting('page_cache_minutes', 60) * 60);
        }

        $response = $this->inlineCss($next($request));
        if ($response->getStatusCode() === 200 && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && ! $request->session()->has('errors') && ! $request->session()->has('site_success')) {
            Cache::put($key, $response->getContent(), now()->addMinutes((int) setting('page_cache_minutes', 60)));
            $response->headers->set('X-Page-Cache', 'MISS');
        }

        return $response;
    }

    /** Small widget stylesheets inside the page become inline <style> (no extra requests on the first paint). */
    protected function inlineCss($response)
    {
        if (str_contains((string) $response->headers->get('Content-Type'), 'text/html') && is_string($html = $response->getContent())) {
            $response->setContent(\App\Support\Theme::inlineBlockCss($html));
        }

        return $response;
    }

    protected function cacheable(Request $request): bool
    {
        return (bool) setting('page_cache_enabled', true)
            && $request->isMethod('GET')
            && ! $request->query('s')
            && ! Auth::check();
    }
}
