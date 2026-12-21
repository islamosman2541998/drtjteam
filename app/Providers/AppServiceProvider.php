<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Missing English text falls back to Arabic.
        Translatable::fallback(fallbackLocale: 'ar', fallbackAny: true);

        Paginator::useBootstrapFive();

        // On the live server every generated link (canonical, sitemap, Open Graph) uses APP_URL
        // exactly: https://drtjteam.com, never www or http.
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'http')) {
            URL::forceRootUrl(rtrim(config('app.url'), '/'));
            if (str_starts_with(config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }

        RateLimiter::for('booking', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(30)->by($request->ip()),
        ]);
        RateLimiter::for('comments', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
    }
}
