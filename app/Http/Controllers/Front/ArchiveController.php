<?php

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Carbon;

class ArchiveController extends FrontController
{
    /** /category/اقسام/bariatric-surgery[/page/2] */
    public function category(string $path)
    {
        [$segments, $page] = $this->split($path);
        $category = Category::active()->with('parent')->where('slug', end($segments))->firstOrFail();
        if ($category->path() !== 'category/'.implode('/', $segments)) {
            return redirect($category->url(), 301);
        }
        $posts = $this->paginate($category->posts(), $page);

        return $this->archive($posts, __('site.category_archive', ['name' => $category->name]), [[$category->name, null]], fn ($n) => lurl($category->path().($n > 1 ? '/page/'.$n : '')), [
            'bodyFallback' => 'archive category category-'.$category->slug,
            'seo' => [
                'title' => $category->seoTitle(),
                'description' => $category->seoDescription() ?: __('site.category_archive', ['name' => $category->name]),
                'noindex' => $category->noindex || $page > 1,
                'breadcrumbs' => [[$category->name, $category->url()]],
                'schema_type' => 'CollectionPage',
            ],
        ]);
    }

    public function author(string $username, ?string $pager = null)
    {
        $user = User::where('username', $username)->firstOrFail();
        $page = $pager ? (int) substr($pager, 5) : 1;
        $posts = $this->paginate($user->posts(), $page);

        return $this->archive($posts, __('site.author_archive', ['name' => $user->name]), [], fn ($n) => lurl('author/'.$user->username.($n > 1 ? '/page/'.$n : '')), [
            'bodyFallback' => 'archive author author-'.$user->username,
            'showInfo' => false,
            'seo' => ['title' => __('site.author_archive', ['name' => $user->name]), 'noindex' => true, 'schema_type' => 'ProfilePage'],
        ]);
    }

    /** /2023/02[/26][/page/2] */
    public function date(string $year, string $path)
    {
        [$segments, $page] = $this->split($path);
        $month = (int) ($segments[0] ?? 0);
        $day = isset($segments[1]) ? (int) $segments[1] : null;
        abort_unless($month >= 1 && $month <= 12 && (! $day || checkdate($month, $day, (int) $year)), 404);

        $query = Post::query()->whereYear('published_at', $year)->whereMonth('published_at', $month);
        if ($day) {
            $query->whereDay('published_at', $day);
        }
        $posts = $this->paginate($query, $page);
        $date = Carbon::create((int) $year, $month, $day ?: 1);
        $label = $day ? ar_date($date) : month_name($month).' '.$year;
        $heading = $day ? __('site.daily_archive', ['date' => $label]) : __('site.monthly_archive', ['date' => $label]);
        $base = $year.'/'.sprintf('%02d', $month).($day ? '/'.sprintf('%02d', $day) : '');

        return $this->archive($posts, $heading, [], fn ($n) => lurl($base.($n > 1 ? '/page/'.$n : '')), [
            'bodyFallback' => 'archive date',
            'showInfo' => false,
            'seo' => ['title' => $heading, 'noindex' => true],
        ]);
    }

    protected function split(string $path): array
    {
        $segments = array_values(array_filter(explode('/', rawurldecode($path)), 'strlen'));
        $page = 1;
        $count = count($segments);
        if ($count >= 2 && $segments[$count - 2] === 'page' && ctype_digit($segments[$count - 1])) {
            $page = max(1, (int) array_pop($segments));
            array_pop($segments);
        }
        abort_if(empty($segments) && $page === 1 && false, 404);

        return [$segments, $page];
    }

    protected function paginate($query, int $page)
    {
        $posts = $query->published()->with(['categories.parent', 'author'])->withCount('approvedComments')
            ->orderByDesc('published_at')->paginate((int) setting('posts_per_page', 10), ['*'], 'page', $page);
        abort_if($page > 1 && $posts->isEmpty(), 404);

        return $posts;
    }

    protected function archive($posts, string $heading, array $crumbs, \Closure $pageUrl, array $theme)
    {
        $theme['seo']['canonical'] = $pageUrl($posts->currentPage());

        return $this->render('front.archive', compact('posts', 'heading', 'crumbs', 'pageUrl'), $theme + ['styleKey' => 'archive']);
    }
}
