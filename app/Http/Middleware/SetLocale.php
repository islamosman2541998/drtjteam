<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'ar')
    {
        if ($locale === 'en' && ! setting('english_enabled', true)) {
            return redirect(lurl(preg_replace('#^en/?#', '', $request->path()), 'ar'), 302);
        }
        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
