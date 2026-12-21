<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Support\SiteCache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CacheController extends Controller
{
    /** Empty every cache: pages, settings, compiled views and config. */
    public function clear()
    {
        Cache::flush();
        SiteCache::flush();
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        return back()->with('success', __('admin.cache.cleared'));
    }

    /** Production speed-up: cache config, routes, views and events. */
    public function optimize()
    {
        SiteCache::flush();
        try {
            Artisan::call('optimize');
            Artisan::call('view:cache');
        } catch (\Throwable $e) {
            Artisan::call('optimize:clear');

            return back()->with('error', __('admin.cache.optimize_failed', ['error' => $e->getMessage()]));
        }

        return back()->with('success', __('admin.cache.optimized'));
    }

    /** Visit the main pages once so the first visitors get cached copies. */
    public function warm()
    {
        @set_time_limit(300);
        $urls = collect([lurl('', 'ar'), lurl('', 'en')])
            ->merge(Page::query()->active()->get()->map->url())
            ->merge(News::query()->active()->get()->map->url())
            ->merge(Post::query()->published()->latest('published_at')->take(20)->get()->map->url())
            ->unique()->values();

        $ok = 0;
        foreach ($urls as $url) {
            try {
                if (Http::timeout(15)->withoutVerifying()->get($url)->successful()) {
                    $ok++;
                }
            } catch (\Throwable) {
                // The site may not be reachable from the server itself (local setups); skip.
            }
        }

        return back()->with($ok ? 'success' : 'warning', __('admin.cache.warmed', ['count' => $ok, 'total' => $urls->count()]));
    }
}
