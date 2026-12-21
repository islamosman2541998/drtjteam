<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class Settings
{
    protected static ?array $items = null;

    public static function all(): array
    {
        if (static::$items === null) {
            static::$items = SiteCache::remember('site.settings', function () {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::query()->pluck('value', 'key')->all();
            });
        }

        return static::$items;
    }

    public static function get(string $key, $default = null)
    {
        $value = static::all()[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    /** Value in the current language, falling back to Arabic. */
    public static function trans(string $key, $default = null)
    {
        $value = static::get($key);
        if (is_array($value)) {
            $locale = app()->getLocale();
            $value = ($value[$locale] ?? '') !== '' ? $value[$locale] : ($value['ar'] ?? $value['en'] ?? null);
        }

        return $value === null || $value === '' ? $default : $value;
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        static::$items = null;
        SiteCache::flush();
    }

    public static function forgetLocal(): void
    {
        static::$items = null;
    }
}
