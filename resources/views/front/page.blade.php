@extends('front.layout')
@section('main')
@include('front.partials.title-bar', ['title' => $page->heading ?: $page->title, 'crumbs' => $crumbs, 'banner' => $page->banner_image ?: setting('default_banner', 'assets/media/2022/08/Biobanner2.png')])
@php($wp = $page->wp_id ?: 5000 + $page->id)
<main id="main" class="aux-main aux-territory  aux-single aux-page aux-boxed-container aux-content-top-margin no-sidebar aux-sidebar-style-border aux-user-entry" >
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <div id="primary" class="aux-primary" >
        <div class="content" role="main"  >
          <article id="post-{{ $wp }}" class="post-{{ $wp }} page type-page status-publish hentry dt-template-{{ $page->template }}">
            <div class="entry-main">
              <div class="entry-content">
                @include('front.pages.'.$page->template, ['wp' => $wp])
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
