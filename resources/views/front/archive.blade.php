@extends('front.layout')
@section('main')
@include('front.partials.title-bar', ['title' => $heading, 'crumbs' => $crumbs, 'banner' => null])
<main id="main" class="aux-main aux-territory aux-template-type-default aux-archive aux-content-top-margin list-post {{ is_rtl() ? 'right-sidebar' : 'left-sidebar' }} aux-has-sidebar aux-sidebar-style-border aux-user-entry" >
  <div class="aux-wrapper">
    <div class="aux-container aux-fold clearfix">
      <div id="primary" class="aux-primary" >
        <div class="content" role="main" data-target="archive"  >
          @forelse ($posts as $post)
          <article class="{{ $post->cssClasses() }}" >
            @if ($post->featured_image)
            <div class="entry-media">
              <div class="aux-media-frame aux-media-image aux-image-mask"><a href="{{ $post->url() }}"><img src="{{ media_img($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy" decoding="async"/></a></div>
            </div>
            @endif
            <div class="entry-main">
              <header class="entry-header">
                <h3 class="entry-title">
                  <a href="{{ $post->url() }}">
                    {{ $post->title }}                                        </a>
                </h3>
                <div class="entry-format">
                  <a href="{{ $post->url() }}">
                    <div class="post-format format-"> </div>
                  </a>
                </div>
              </header>
              @if ($showInfo ?? true)
              <div class="entry-info">
                <div class="entry-date">
                  <a href="{{ $post->url() }}">
                    <time datetime="{{ optional($post->published_at)->toIso8601String() }}" title="{{ optional($post->published_at)->toIso8601String() }}" >{{ ar_date($post->published_at) }}</time>
                  </a>
                </div>
                @if ($post->author)
                <span class="entry-meta-sep meta-sep meta-author">{{ __('site.by') }}</span>
                <span class="author vcard meta-author">
                  <a href="{{ $post->author->url() }}" rel="author" title="{{ __('site.all_posts_by', ['name' => $post->author->name]) }}" >
                    {{ $post->author->name }}                                        </a>
                </span>
                @endif
                <span class="meta-sep">{{ __('site.with') }}</span>
                <a href="{{ $post->url() }}#respond" class="meta-comment" >{{ $post->approved_comments_count ? trans_choice('site.comments_count', $post->approved_comments_count, ['count' => $post->approved_comments_count]) : __('site.no_comments') }}</a>
                <span class="entry-tax">
                  @foreach ($post->categories as $category)<a href="{{ $category->url() }}" title="{{ __('site.all_in', ['name' => $category->name]) }}" rel="category" >{{ $category->name }}</a>@if (!$loop->last), @endif @endforeach
                </span>
              </div>
              @endif
              <div class="entry-content">
                {!! $post->excerpt ?: $post->content !!}
                <div class="clear"></div>                                    </div>
              <footer class="entry-meta">
                <div class="readmore">
                  <a href="{{ $post->url() }}" class="aux-read-more aux-outline aux-large"><span class="aux-read-more-text">{{ __('site.read_more') }}</span></a>
                </div>
              </footer>
            </div>
          </article>
          @empty
          <p class="dt-empty">{{ __('site.no_results') }}</p>
          @endforelse
          @if ($posts->hasPages())
          <nav class="aux-pagination aux-square" ><ul class="pagination">
            @if ($posts->currentPage() > 1)
            <li class="first"><a class="page-numbers" href="{{ $pageUrl(1) }}">{{ __('site.first') }}</a></li>
            <li class="prev"><a class="page-numbers" href="{{ $pageUrl($posts->currentPage() - 1) }}">{{ __('site.previous') }}</a></li>
            @endif
            @foreach (range(1, $posts->lastPage()) as $n)
            @if ($n === $posts->currentPage())<li class='page active'><span class='page-numbers'>{{ $n }}</span></li>@else<li class='page'><a class='page-numbers' data-paged='{{ $n }}' href="{{ $pageUrl($n) }}">{{ $n }}</a></li>@endif
            @endforeach
            @if ($posts->hasMorePages())
            <li class="next"><a class="page-numbers" data-paged="{{ $posts->currentPage() + 1 }}" href="{{ $pageUrl($posts->currentPage() + 1) }}">{{ __('site.next') }}</a></li>
            <li class="last"><a class="page-numbers" data-paged="{{ $posts->lastPage() }}" href="{{ $pageUrl($posts->lastPage()) }}">{{ __('site.last') }}</a></li>
            @endif
          </ul></nav>
          @endif
        </div>
      </div>
      @include('front.partials.sidebar')
    </div>
  </div>
</main>
@endsection
