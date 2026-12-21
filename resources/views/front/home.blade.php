@extends('front.layout')
@section('main')
@php($bg = fn ($key, $selector) => ($img = setting($key)) ? $selector.'{background-image:url("'.media($img).'")}' : '')
<style>{!! $bg('home_hero_bg', '.elementor-19 .elementor-element.elementor-element-b5f13ae') !!}{!! $bg('home_treatments_bg', '.elementor-19 .elementor-element.elementor-element-98beda3') !!}{!! $bg('booking_bg', '.elementor-element.elementor-element-f7aa522,.elementor-element.elementor-element-d4f1e5f') !!}</style>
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
