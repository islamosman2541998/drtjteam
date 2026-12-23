@extends('front.layout')
@section('main')
@include('front.partials.title-bar', ['title' => $news->title, 'crumbs' => [[$news->title, null]], 'banner' => setting('default_banner', 'assets/media/2022/08/Biobanner2.png')])
@php($wp = $news->wp_id ?: 6000 + $news->id)
<main id="main" class="aux-main aux-territory  aux-single aux-page aux-boxed-container aux-content-top-margin no-sidebar aux-sidebar-style-border aux-user-entry" >
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <div id="primary" class="aux-primary" >
        <div class="content" role="main"  >
          <article id="post-{{ $wp }}" class="post-{{ $wp }} page type-page status-publish hentry">
            <div class="entry-main">
              <div class="entry-content">
                @if (str_contains((string) $news->content, 'data-elementor-type'))
                  {!! $news->content !!}
                @else
                  <div class="dt-news-body">
                    @if ($news->image)<p><img src="{{ media_img($news->image) }}" alt="{{ $news->title }}" loading="lazy" decoding="async"></p>@endif
                    {!! $news->content !!}
                  </div>
                @endif
                <div class="clear"></div>
              </div>
              <footer class="entry-meta">
              </footer>
            </div>
          </article>
          <div class="clear"></div>
          <div class="clear"></div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
