<?php

namespace App\Models\Concerns;

use App\Support\SiteCache;
use Illuminate\Database\Eloquent\Builder;

/** Shared behaviour for every model managed from the dashboard. */
trait SiteContent
{
    public static function bootSiteContent(): void
    {
        static::saved(fn () => SiteCache::flush());
        static::deleted(fn () => SiteCache::flush());
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->getTable().'.is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('id');
    }
}
