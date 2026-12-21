@php(app()->setLocale(request()->segment(1) === 'en' ? 'en' : 'ar'))
@extends('front.layout', ['styleKey' => 'archive', 'bodyClass' => \App\Support\Theme::bodyClass(null, 'error404'), 'seo' => ['title' => __('site.not_found_title'), 'noindex' => true, 'no_alternates' => true]])
@section('main')
@include('front.partials.title-bar', ['title' => __('site.not_found_title'), 'crumbs' => [['404', null]], 'banner' => null])
<main id="main" class="aux-main aux-territory aux-boxed-container aux-content-top-margin">
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <section id="local-search" class="dt-404">
        <p class="dt-404__code">404</p>
        <p>{{ __('site.not_found_text') }}</p>
        <form method="get" action="{{ lurl('search') }}">
          <input type="search" name="s" placeholder="{{ __('site.search_placeholder') }}" aria-label="{{ __('site.search_term') }}" required>
          <input type="submit" value="{{ __('site.search') }}">
        </form>
        <p><a class="aux-button aux-medium aux-emerald aux-round aux-outline" href="{{ lurl() }}"><span class="aux-overlay"></span><span class="aux-text">{{ __('site.back_home') }}</span></a></p>
      </section>
    </div>
  </div>
</main>
@endsection
