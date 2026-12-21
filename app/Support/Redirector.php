<?php

namespace App\Support;

use App\Models\Redirect;

/** Looks up the redirects table for the current path (old WordPress links and so on). */
class Redirector
{
    public static function handle()
    {
        $path = '/'.trim(rawurldecode(request()->path()), '/');
        $redirect = Redirect::active()->whereIn('from_path', [$path, $path.'/', ltrim($path, '/')])->first();
        if (! $redirect) {
            return null;
        }
        $redirect->increment('hits');
        $target = preg_match('#^https?://#', $redirect->to_url) ? $redirect->to_url : url($redirect->to_url);

        return redirect($target, $redirect->code === 302 ? 302 : 301);
    }
}
