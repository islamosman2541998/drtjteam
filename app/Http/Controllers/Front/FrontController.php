<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Support\Theme;

abstract class FrontController extends Controller
{
    /** Render a public view with the theme variables the layout needs. */
    protected function render(string $view, array $data, array $theme = [])
    {
        $theme += ['styleKey' => 'article', 'bodyClass' => null, 'bodyFallback' => 'page', 'elementorId' => null, 'elementorTitle' => null, 'seo' => [], 'book' => false, 'embed' => false];
        $theme['bodyClass'] = Theme::bodyClass($theme['bodyClass'], $theme['bodyFallback']);

        return response()->view($view, $data + $theme);
    }
}
