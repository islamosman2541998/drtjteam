@php
  [$sectionId, $columnId, $widgetId] = array_pad($page->layoutValue('ids', []), 3, null);
  $sectionId ??= 'c'.substr(md5($page->id.'s'), 0, 6);
  $columnId ??= 'c'.substr(md5($page->id.'c'), 0, 6);
  $widgetId ??= 'c'.substr(md5($page->id.'w'), 0, 6);
  $cols = (int) $page->layoutValue('cols', 4);
  $limit = (int) $page->layoutValue('limit', 0);
  $query = $page->category ? $page->category->posts()->published()->with('categories')->withCount('approvedComments')->orderByDesc('published_at') : null;
  $posts = $query ? ($limit ? $query->take($limit)->get() : $query->get()) : collect();
  $parent = 'au'.substr(md5('rp'.$page->id), 0, 8);
@endphp
<div data-elementor-type="wp-page" data-elementor-id="{{ $wp }}" class="elementor elementor-{{ $wp }} dt-category-page">
@if ($page->content)<div class="dt-page-intro">{!! $page->content !!}</div>@endif
<section class="elementor-section elementor-top-section elementor-element elementor-element-{{ $sectionId }} elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="{{ $sectionId }}" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-{{ $columnId }}" data-id="{{ $columnId }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-{{ $widgetId }} elementor-invisible elementor-widget elementor-widget-aux_recent_posts" data-id="{{ $widgetId }}" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;columns&quot;:&quot;{{ $cols }}&quot;,&quot;columns_tablet&quot;:&quot;inherit&quot;,&quot;columns_mobile&quot;:&quot;1&quot;}" data-widget_type="aux_recent_posts.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-recent-posts aux-parent-{{ $parent }}"><div data-element-id="{{ $parent }}" class="aux-match-height aux-row aux-de-col{{ $cols }} aux-tb-col{{ $cols }} aux-mb-col1 aux-total-{{ $posts->count() }} aux-ajax-view  ">@foreach ($posts as $post)@php($pid = $post->wp_id ?: $post->id)<div class="aux-col post-{{ $pid }}">
<article class="post column-entry post-{{ $pid }} type-post status-publish format-standard hentry {{ $post->categories->map(fn ($c) => 'category-'.$c->slug)->implode(' ') }}">
@if ($post->featured_image)
<div class="entry-media"><div class="aux-media-frame aux-media-image aux-image-mask"><a href="{{ $post->url() }}">@php($size = \App\Support\Seo::imageSize($post->featured_image))<img loading="lazy" decoding="async" @if ($size) width="{{ $size[0] }}" height="{{ $size[1] }}" @endif src="{{ media_img($post->featured_image) }}" alt="{{ $post->title }}"/></a></div></div>
@endif
<div class="entry-main">
<header class="entry-header">
<h4 class="entry-title">
<a href="{{ $post->url() }}">
{{ $post->title }}                                        </a>
</h4>
<div class="entry-format">
<a href="{{ $post->url() }}">
<div class="post-format format-"> </div>
</a>
</div>
</header>
@if ($page->layoutValue('meta', false))
<div class="entry-info">
</div>
@endif
<div class="entry-content">
<p>
{{ $post->gridExcerpt() }}</p><div class="clear"></div>                                </div>
<footer class="entry-meta aux-after-content">
<div class="readmore">
<a href="{{ $post->url() }}" class="aux-read-more"><span class="aux-read-more-text">{{ __('site.read_more') }}</span></a>
</div>
<div class="comments-iconic">
<a href="{{ $post->url() }}#respond" class="meta-comment" >
<span class="auxicon-comment"></span><span class="comments-number">{{ $post->approved_comments_count ?? 0 }}</span>
</a>
</div>
</footer>
</div>
</article>
</div>@endforeach</div></section>		</div>
</div>
</div>
</div>
</div>
</section>
</div>
