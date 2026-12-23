<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('tsetting')) {
    /** Translated setting for the current locale. */
    function tsetting(string $key, $default = null)
    {
        return Settings::trans($key, $default);
    }
}

if (! function_exists('media')) {
    /** Public URL of a stored file path (assets/…, uploads/…) or a full URL. */
    function media(?string $path, ?string $fallback = null): ?string
    {
        $path = $path ?: $fallback;
        if (! $path) {
            return null;
        }

        return preg_match('#^(https?:)?//#', $path) ? $path : asset(ltrim($path, '/'));
    }
}

if (! function_exists('media_img')) {
    /**
     * Like media(), for images shown on the page: uses the lighter .webp copy made by
     * `php artisan assets:optimize` when one exists next to a local PNG/JPEG.
     */
    function media_img(?string $path, ?string $fallback = null): ?string
    {
        $path = $path ?: $fallback;
        if ($path && ! preg_match('#^(https?:)?//#', $path) && preg_match('/\.(png|jpe?g)$/i', $path)) {
            $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', ltrim($path, '/'));
            if (is_file(public_path($webp))) {
                $path = $webp;
            }
        }

        return media($path);
    }
}

if (! function_exists('lurl')) {
    /**
     * Site URL in the current language: Arabic at the root, English under /en.
     * Page addresses end with "/" like the old WordPress site (/about-us/); pass $slash = false
     * for form endpoints (booking, comments).
     */
    function lurl(string $path = '', ?string $locale = null, bool $slash = true): string
    {
        $locale ??= app()->getLocale();
        $path = trim($path, '/');
        $prefix = $locale === 'en' ? 'en' : '';
        $full = trim($prefix.'/'.$path, '/');
        $url = rtrim(url($full === '' ? '/' : $full), '/');

        return $slash ? $url.'/' : $url;
    }
}

if (! function_exists('switch_locale_url')) {
    /** Same page in the other language. */
    function switch_locale_url(string $locale): string
    {
        $path = trim(rawurldecode(request()->path()), '/');
        $path = preg_replace('#^en(/|$)#', '', $path);
        $query = request()->getQueryString();

        return lurl($path, $locale).($query ? '?'.$query : '');
    }
}

if (! function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return app()->getLocale() === 'ar';
    }
}

if (! function_exists('ar_date')) {
    /** "26 فبراير، 2023" like WordPress, or "February 26, 2023". */
    function ar_date($date): string
    {
        if (! $date) {
            return '';
        }
        $date = \Illuminate\Support\Carbon::parse($date);
        if (app()->getLocale() !== 'ar') {
            return $date->format('F j, Y');
        }
        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return $date->day.' '.$months[$date->month - 1].'، '.$date->year;
    }
}

if (! function_exists('month_name')) {
    function month_name(int $month): string
    {
        $ar = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return app()->getLocale() === 'ar' ? $ar[$month - 1] : date('F', mktime(0, 0, 0, $month, 1));
    }
}

if (! function_exists('tracking_active')) {
    /** Ads/analytics code runs whenever the main switch in Settings → Ads & tracking is on. */
    function tracking_active(): bool
    {
        return (bool) setting('tracking_enabled', true);
    }
}
