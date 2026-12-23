<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;

class HomeController extends FrontController
{
    public const SECTIONS = ['hero', 'doctor', 'treatments', 'story', 'topics', 'news', 'booking'];

    public function index(Request $request)
    {
        // Old WordPress search links: /?s=term
        if ($request->filled('s')) {
            return redirect(lurl('search').'?s='.rawurlencode($request->query('s')));
        }

        // Old WordPress short links: /?p=352 and /?page_id=352 → the page itself
        $wpId = (int) ($request->query('p') ?: $request->query('page_id'));
        if ($wpId > 0) {
            foreach ([\App\Models\Post::class, \App\Models\Page::class, \App\Models\News::class] as $model) {
                if ($item = $model::where('wp_id', $wpId)->where('is_active', true)->first()) {
                    return redirect()->to($item->url(), 301);
                }
            }
            if ($wpId === 19) {
                return redirect()->to(lurl(), 301);         // the old front page
            }
        }

        $order = setting('home_sections_order', self::SECTIONS);
        $sections = collect(is_array($order) ? $order : self::SECTIONS)
            ->filter(fn ($key) => in_array($key, self::SECTIONS, true) && setting('home_'.$key.'_enabled', true))
            ->values()->all();

        return $this->render('front.home', compact('sections'), [
            'styleKey' => 'default',
            'bodyClass' => 'rtl home wp-singular page-template-default page page-id-19 wp-custom-logo wp-theme-phlox wp-child-theme-phlox-child elementor-default elementor-kit-16 elementor-page elementor-page-19 phlox aux-dom-unready aux-full-width aux-resp aux-hd aux-top-sticky aux-page-preload aux-page-animation-off _auxels',
            'elementorId' => 19,
            'elementorTitle' => tsetting('seo_home_title', tsetting('site_name')),
            'seo' => [
                'title' => tsetting('seo_home_title') ?: tsetting('site_name'),
                'raw_title' => true,
                // Title shown when the site link is shared (WhatsApp, Facebook, X); the Google title stays seo_home_title.
                'share_title' => tsetting('seo_share_title') ?: tsetting('site_name'),
                'description' => tsetting('seo_home_description') ?: tsetting('seo_description'),
                'keywords' => tsetting('seo_home_keywords'),
                'image' => setting('seo_home_image') ?: \App\Support\Seo::shareImage(),
                'schema_type' => 'WebPage',
            ],
        ]);
    }
}
