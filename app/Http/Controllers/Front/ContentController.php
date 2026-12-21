<?php

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Support\Redirector;

/** Pages, news and articles all live at the site root, like the original WordPress URLs. */
class ContentController extends FrontController
{
    public function show(string $slug)
    {
        $slug = rawurldecode($slug);

        if ($page = Page::active()->with('category')->where('slug', $slug)->first()) {
            return $this->page($page);
        }
        if ($news = News::active()->where('slug', $slug)->first()) {
            return $this->news($news);
        }
        if ($post = Post::published()->with(['categories.parent', 'author'])->where('slug', $slug)->first()) {
            return $this->post($post);
        }

        return Redirector::handle() ?? abort(404);
    }

    protected function page(Page $page)
    {
        $crumbs = [[$page->heading ?: $page->title, null]];

        return $this->render('front.page', compact('page', 'crumbs'), [
            'styleKey' => $page->style_key,
            'bodyClass' => $page->body_class,
            'bodyFallback' => 'wp-singular page-template-default page page-id-'.($page->wp_id ?: 5000 + $page->id).' wp-custom-logo wp-theme-phlox wp-child-theme-phlox-child',
            'elementorId' => $page->wp_id ?: 5000 + $page->id,
            'elementorTitle' => $page->seoTitle(),
            'book' => $page->template === 'book',
            'seo' => [
                'title' => $page->seoTitle(),
                'description' => $page->seoDescription(),
                'keywords' => $page->meta_keywords,
                'image' => $page->og_image ?: ($page->template === 'book' ? $page->file_thumb : null),
                'noindex' => $page->noindex,
                'modified' => $page->updated_at?->toIso8601String(),
                'breadcrumbs' => [[$page->title, $page->url()]],
                'schema_type' => $page->template === 'contact' ? 'ContactPage' : ($page->slug === 'about-us' ? 'AboutPage' : 'WebPage'),
            ],
        ]);
    }

    protected function news(News $news)
    {
        $newsPage = Page::active()->where('template', 'news')->first();
        $crumbs = array_values(array_filter([$newsPage ? [$newsPage->title, $newsPage->url()] : null, [$news->title, null]]));

        return $this->render('front.news', compact('news', 'crumbs'), [
            'styleKey' => $news->style_key,
            'bodyClass' => $news->body_class,
            'bodyFallback' => 'wp-singular page-template-default page wp-custom-logo wp-theme-phlox wp-child-theme-phlox-child',
            'elementorId' => $news->wp_id ?: 6000 + $news->id,
            'elementorTitle' => $news->seoTitle(),
            'embed' => str_contains((string) $news->content, 'wp-embedded-content'),
            'seo' => [
                'title' => $news->seoTitle(),
                'description' => $news->seoDescription(),
                'keywords' => $news->meta_keywords,
                'image' => $news->seoImage(),
                'noindex' => $news->noindex,
                'type' => 'article',
                'published' => $news->published_at?->toIso8601String(),
                'modified' => $news->updated_at?->toIso8601String(),
                'breadcrumbs' => array_map(fn ($c) => [$c[0], $c[1] ?? $news->url()], $crumbs),
            ],
        ]);
    }

    protected function post(Post $post)
    {
        $post->increment('views');
        $base = Post::published()->select(['id', 'slug', 'title', 'published_at']);
        $prev = (clone $base)->where('published_at', '<', $post->published_at)->orderByDesc('published_at')->first();
        $next = (clone $base)->where('published_at', '>', $post->published_at)->orderBy('published_at')->first();
        $comments = $post->approvedComments()->get();
        $category = $post->categories->first();

        return $this->render('front.post', compact('post', 'prev', 'next', 'comments'), [
            'styleKey' => $post->style_key,
            'bodyClass' => $post->body_class,
            'bodyFallback' => 'wp-singular post-template-default single single-post postid-'.($post->wp_id ?: $post->id).' single-format-standard wp-custom-logo wp-theme-phlox wp-child-theme-phlox-child',
            'elementorId' => $post->wp_id ?: $post->id,
            'elementorTitle' => $post->seoTitle(),
            'seo' => [
                'title' => $post->seoTitle(),
                'description' => $post->seoDescription(),
                'keywords' => $post->meta_keywords,
                'image' => $post->seoImage(),
                'noindex' => $post->noindex,
                'type' => 'article',
                'author' => $post->author?->name,
                'published' => $post->published_at?->toIso8601String(),
                'modified' => $post->updated_at?->toIso8601String(),
                'section' => $category?->name,
                'breadcrumbs' => array_values(array_filter([$category ? [$category->name, $category->url()] : null, [$post->title, $post->url()]])),
            ],
        ]);
    }
}
