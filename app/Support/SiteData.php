<?php

namespace App\Support;

use App\Models\Clinic;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\SocialLink;

/** Cached lookups shared by every public page. */
class SiteData
{
    public static function menu(string $location)
    {
        return SiteCache::remember('site.menus', fn () => MenuItem::active()->ordered()->with('page')->get())
            ->where('location', $location)->values();
    }

    public static function socials(?string $place = null)
    {
        $all = SiteCache::remember('site.socials', fn () => SocialLink::active()->ordered()->get());

        if (! $place) {
            return $all;
        }
        $links = $all->where($place, true);

        return ($place === 'in_booking' ? $links->sortBy('booking_sort') : $links)->values();
    }

    public static function services()
    {
        return SiteCache::remember('site.services', fn () => Service::active()->ordered()->get());
    }

    public static function clinics()
    {
        return SiteCache::remember('site.clinics', fn () => Clinic::active()->ordered()->get());
    }
}
