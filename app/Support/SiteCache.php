<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * One place for every cache the public site uses.
 * Page cache keys include a version number, so bumping it invalidates all cached pages at once.
 */
class SiteCache
{
    public const SHARED = ['site.settings', 'site.menus', 'site.socials', 'site.services', 'site.clinics', 'site.calendar'];

    public static function flush(): void
    {
        foreach (self::SHARED as $key) {
            Cache::forget($key);
        }
        Cache::forever('site.page_version', (int) Cache::get('site.page_version', 1) + 1);
    }

    public static function pageVersion(): int
    {
        return (int) Cache::get('site.page_version', 1);
    }

    public static function remember(string $key, \Closure $callback)
    {
        return Cache::rememberForever($key, $callback);
    }
}
