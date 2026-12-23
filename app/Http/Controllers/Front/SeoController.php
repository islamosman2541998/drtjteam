<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Support\SiteCache;
use Illuminate\Support\Facades\Cache;

/** robots.txt, XML sitemaps, RSS feed and web manifest. */
class SeoController extends Controller
{
    protected function cached(string $key, \Closure $build, string $type)
    {
        $body = Cache::remember('seo.'.SiteCache::pageVersion().'.'.$key, 3600, $build);

        return response($body, 200, ['Content-Type' => $type.'; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function robots()
    {
        return $this->cached('robots', function () {
            $lines = [];
            if (! setting('seo_indexing', true)) {
                $lines = ['User-agent: *', 'Disallow: /'];
            } else {
                $lines = ['User-agent: *', 'Disallow: /search', 'Disallow: /en/search', 'Disallow: /*?s=', 'Allow: /assets/', 'Allow: /uploads/'];
                if ($extra = trim((string) setting('robots_extra'))) {
                    $lines[] = '';
                    $lines[] = $extra;
                }
            }
            $lines[] = '';
            $lines[] = 'Sitemap: '.url('sitemap.xml');

            return implode("\n", $lines)."\n";
        }, 'text/plain');
    }

    public function index()
    {
        return $this->cached('sitemap-index', function () {
            $maps = ['pages' => Page::max('updated_at'), 'posts' => Post::max('updated_at'), 'news' => News::max('updated_at'), 'categories' => Category::max('updated_at')];
            $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<?xml-stylesheet type="text/xsl" href="'.asset('sitemap.xsl').'"?>'."\n".'<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($maps as $name => $date) {
                if (! setting('sitemap_'.$name, true)) {
                    continue;
                }
                $xml .= '<sitemap><loc>'.url('sitemap-'.$name.'.xml').'</loc>'.($date ? '<lastmod>'.\Illuminate\Support\Carbon::parse($date)->toAtomString().'</lastmod>' : '')."</sitemap>\n";
            }

            return $xml.'</sitemapindex>';
        }, 'application/xml');
    }

    public function sitemap(string $type)
    {
        abort_unless(in_array($type, ['pages', 'posts', 'news', 'categories'], true) && setting('sitemap_'.$type, true), 404);

        return $this->cached('sitemap-'.$type, function () use ($type) {
            $entries = [];
            if ($type === 'pages') {
                $entries[] = ['path' => '', 'date' => Page::max('updated_at'), 'priority' => '1.0', 'freq' => 'weekly', 'image' => \App\Support\Seo::shareImage()];
                foreach (Page::active()->where('noindex', false)->where('show_in_sitemap', true)->get() as $page) {
                    $entries[] = ['path' => $page->slug, 'date' => $page->updated_at, 'priority' => '0.8', 'freq' => 'monthly', 'image' => $page->og_image ?: $page->banner_image];
                }
            } elseif ($type === 'posts') {
                foreach (Post::published()->where('noindex', false)->orderByDesc('published_at')->get() as $post) {
                    $entries[] = ['path' => $post->slug, 'date' => $post->updated_at, 'priority' => '0.7', 'freq' => 'monthly', 'image' => $post->featured_image, 'title' => $post->getTranslation('title', 'ar')];
                }
            } elseif ($type === 'news') {
                foreach (News::active()->where('noindex', false)->get() as $item) {
                    $entries[] = ['path' => $item->slug, 'date' => $item->updated_at, 'priority' => '0.6', 'freq' => 'monthly', 'image' => $item->image];
                }
            } else {
                foreach (Category::active()->where('noindex', false)->with('parent')->get() as $category) {
                    $entries[] = ['path' => $category->path(), 'date' => $category->updated_at, 'priority' => '0.5', 'freq' => 'weekly'];
                }
            }

            return view('front.sitemap', ['entries' => $entries, 'english' => (bool) setting('sitemap_include_english', true)])->render();
        }, 'application/xml');
    }

    public function feed()
    {
        return $this->cached('feed.'.app()->getLocale(), function () {
            $posts = Post::published()->orderByDesc('published_at')->take(20)->get();

            return view('front.feed', compact('posts'))->render();
        }, 'application/rss+xml');
    }

    public function manifest()
    {
        $name = \App\Support\Settings::trans('site_name', 'Dr Tariq Jaber');

        return response()->json([
            'name' => $name,
            'short_name' => \App\Support\Settings::trans('site_short_name', 'د. طارق جابر'),
            'start_url' => url('/'),
            'display' => 'standalone',
            'dir' => 'rtl',
            'lang' => 'ar',
            'background_color' => '#ffffff',
            'theme_color' => setting('theme_color', '#162e38'),
            'icons' => [
                ['src' => media(setting('favicon_192'), 'assets/media/2022/08/cropped-logo-192x192.png'), 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => media(setting('favicon_270'), 'assets/media/2022/08/cropped-logo-270x270.png'), 'sizes' => '270x270', 'type' => 'image/png'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
