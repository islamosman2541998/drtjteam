<!doctype html>
<html class="no-js" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}" lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="initial-scale=1,width=device-width">
@include('front.partials.seo')
<link rel="preload" href="{{ asset('assets/fonts/cairo/39475a8bf2c3.woff2') }}" as="font" type="font/woff2" crossorigin>
{!! \App\Support\Theme::styles($styleKey ?? 'article') !!}
<link rel="stylesheet" href="{{ asset('assets/site.css') }}?v={{ config('app.asset_version') }}">
<meta name="dt-vendor" content="{{ asset('vendor') }}">
@include('front.partials.head-scripts')
@include('front.partials.tracking-head')
</head>
<body class="{{ $bodyClass }}" data-framed="">
@include('front.partials.tracking-body')
@include('front.partials.preloader')
@include('front.partials.header')
@yield('main')
@include('front.partials.footer')
@include('front.partials.panels')
@include('front.partials.scripts')
<script src="{{ asset('assets/site.js') }}?v={{ config('app.asset_version') }}" defer></script>
@stack('scripts')
</body>
</html>
