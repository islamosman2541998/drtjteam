{{-- Page title with breadcrumbs. $title, $crumbs = [[label, url|null], ...], $banner (null = archive style) --}}
@php($sep = is_rtl() ? 'auxicon2-arrow-chevron-thin-left' : 'auxicon2-arrow-chevron-thin-right')
@if (!empty($banner))
@php($bannerUrl = media_img($banner))
@php($bannerSize = \App\Support\Seo::imageSize($bannerUrl))
<header id="site-title" class="page-title-section">
  <div class="page-header aux-wrapper aux-auto-height aux-boxed-container {{ is_rtl() ? 'aux-right' : 'aux-left' }} aux-middle aux-light aux-arrow-none" style="display:block; "   >
    <div class="aux-meida-bg-holder aux-video-box aux-parallax" data-fill="fill" data-parallax-depth="0.5" data-parallax-origin="top" style="background-image: url({{ $bannerUrl }}); " ><img src="{{ $bannerUrl }}" alt="" @if ($bannerSize) width="{{ $bannerSize[0] }}" height="{{ $bannerSize[1] }}" @endif fetchpriority="high" />
    </div>
    <div class="aux-container" >
      <p class="aux-breadcrumbs"><span class="aux-breadcrumb-sep breadcrumb-icon {{ $sep }}"></span><span><a href="{{ lurl() }}" title="{{ __('site.home') }}">{{ __('site.home') }}</a></span>@foreach ($crumbs as [$label, $link])<span class="aux-breadcrumb-sep breadcrumb-icon {{ $sep }}"></span><span>@if ($link && !$loop->last)<a href="{{ $link }}">{{ $label }}</a>@else{{ \Illuminate\Support\Str::words($label, 5, ' ...') }}@endif</span>@endforeach</p>
      <div class="aux-page-title-entry">
        <div class="aux-page-title-box">
          <section class="page-title-group" >
            <h1 class="page-title">{{ $title }}</h1>
          </section>
        </div>
      </div>
    </div>
    <div class="aux-header-overlay" style="background-color: {{ setting('title_bar_overlay', 'rgba(22, 46, 56, 0.589)') }}"></div>
  </div>
</header>
@else
<header id="site-title" class="page-title-section">
  <div class="page-header aux-wrapper aux-boxed-container aux-top aux-dark" style="display:block; "   >
    <div class="aux-container" >
      <p class="aux-breadcrumbs"><span class="aux-breadcrumb-sep breadcrumb-icon {{ is_rtl() ? 'auxicon-chevron-right-1' : 'auxicon-chevron-left-1' }}"></span><span><a href="{{ lurl() }}" title="{{ __('site.home') }}">{{ __('site.home') }}</a></span>@foreach ($crumbs as [$label, $link])<span class="aux-breadcrumb-sep breadcrumb-icon {{ is_rtl() ? 'auxicon-chevron-right-1' : 'auxicon-chevron-left-1' }}"></span><span>@if ($link && !$loop->last)<a href="{{ $link }}">{{ $label }}</a>@else{{ \Illuminate\Support\Str::words($label, 5, ' ...') }}@endif</span>@endforeach</p>
      <div class="aux-page-title-entry">
        <div class="aux-page-title-box">
          <section class="page-title-group" >
            <h1 class="page-title">{{ $title }}</h1>
          </section>
        </div>
      </div>
    </div>
  </div>
</header>
@endif
