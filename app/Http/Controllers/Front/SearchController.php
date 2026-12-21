<?php

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends FrontController
{
    public function index(Request $request)
    {
        $term = trim(Str::limit((string) $request->query('s', ''), 100, ''));
        $results = $term === '' ? collect() : $this->search($term);

        return $this->render('front.search', compact('term', 'results'), [
            'styleKey' => 'archive',
            'bodyFallback' => 'search search-results',
            'seo' => ['title' => $term !== '' ? __('site.search_results_for', ['term' => $term]) : __('site.search_results'), 'noindex' => true, 'no_alternates' => true],
        ]);
    }

    protected function search(string $term)
    {
        $locale = app()->getLocale();
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term).'%';
        $match = function ($query, array $fields) use ($like, $locale) {
            $query->where(function ($q) use ($fields, $like, $locale) {
                foreach ($fields as $field) {
                    foreach (array_unique([$locale, 'ar']) as $lang) {
                        $q->orWhereRaw("CONVERT(JSON_UNQUOTE(JSON_EXTRACT(`$field`, '$.\"$lang\"')) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE ?", [$like]);
                    }
                }
            });
        };
        $item = fn ($model) => [
            'title' => strip_tags($model->title),
            'url' => $model->url(),
            'excerpt' => $this->excerpt($model->content, $term),
            'score' => Str::contains(mb_strtolower(strip_tags($model->title)), mb_strtolower($term)) ? 1 : 0,
        ];

        $posts = Post::published()->tap(fn ($q) => $match($q, ['title', 'content']))->orderByDesc('published_at')->limit(50)->get()->map($item);
        $pages = Page::active()->tap(fn ($q) => $match($q, ['title', 'content']))->limit(20)->get()->map($item);
        $news = News::active()->tap(fn ($q) => $match($q, ['title', 'content']))->limit(20)->get()->map($item);

        return $pages->concat($news)->concat($posts)->sortByDesc('score')->values();
    }

    protected function excerpt(?string $html, string $term): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $html))));
        $pos = mb_stripos($text, $term);
        $start = $pos === false ? 0 : max(0, $pos - 60);

        return ($start ? '…' : '').mb_substr($text, $start, 180).(mb_strlen($text) > $start + 180 ? '…' : '');
    }
}
