<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // https + no www + trailing slash, in one 301, like the old WordPress site.
        $middleware->web(prepend: [\App\Http\Middleware\TrustConfiguredProxies::class, \App\Http\Middleware\CanonicalUrl::class]);
        // Public pages are sent gzipped (the hosting does not compress them).
        $middleware->web(append: [\App\Http\Middleware\CompressResponse::class]);
        $middleware->alias([
            'locale' => \App\Http\Middleware\SetLocale::class,
            'page.cache' => \App\Http\Middleware\PageCache::class,
            'admin' => \App\Http\Middleware\AdminAccess::class,
            'admin.locale' => \App\Http\Middleware\AdminLocale::class,
        ]);
        // Public forms are protected by honeypot, captcha and rate limits so cached pages keep working.
        $middleware->validateCsrfTokens(except: ['booking', 'en/booking', 'comments/*', 'en/comments/*']);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
