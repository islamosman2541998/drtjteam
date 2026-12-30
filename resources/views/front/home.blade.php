@extends('front.layout')
@section('main')
@push('preload')<link rel="preload" as="image" href="{{ media_img(setting('home_hero_bg'), 'assets/media/2022/08/medical-physician-doctor-man.png') }}" fetchpriority="high">@endpush
{{-- Pictures chosen in the dashboard, with the same selectors as the theme CSS so they always win over the default picture --}}
@php($bg = fn ($key, $selector) => ($img = setting($key)) ? collect(explode(',', $selector))->map(fn ($s) => trim($s).':not(.elementor-motion-effects-element-type-background),'.trim($s).' > .elementor-motion-effects-container > .elementor-motion-effects-layer')->implode(',').'{background-image:url("'.media_img($img).'")}' : '')
<style>{!! $bg('home_hero_bg', '.elementor-19 .elementor-element.elementor-element-b5f13ae') !!}{!! $bg('home_treatments_bg', '.elementor-19 .elementor-element.elementor-element-98beda3') !!}{!! $bg('booking_bg', '.elementor-19 .elementor-element.elementor-element-f7aa522,.elementor-21 .elementor-element.elementor-element-d4f1e5f') !!}</style>
<main id="main" class="aux-main aux-territory  aux-single aux-page aux-full-container no-sidebar aux-sidebar-style-border aux-user-entry" >
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <div id="primary" class="aux-primary" >
        <div class="content" role="main"  >
          <article id="post-19" class="post-19 page type-page status-publish hentry">
            <div class="entry-main">
              <div class="entry-content">
                <div data-elementor-type="wp-page" data-elementor-id="19" class="elementor elementor-19">
                  @foreach ($sections as $section)
                    @include('front.home.'.$section)
                  @endforeach
                </div>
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
