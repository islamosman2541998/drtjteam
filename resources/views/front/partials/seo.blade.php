@php
  $seo = $seo ?? [];
  $siteName = tsetting('site_name', 'دكتور طارق جابر / Dr Tariq jaber');
  $pageTitle = trim(strip_tags($seo['title'] ?? ''));
  $fullTitle = $pageTitle === '' ? (tsetting('seo_home_title') ?: $siteName)
      : (!empty($seo['raw_title']) ? $pageTitle : str_replace(['%title%', '%site%'], [$pageTitle, $siteName], tsetting('seo_title_format', '%title% - %site%')));
  $shareTitle = trim(strip_tags($seo['share_title'] ?? '')) ?: ($pageTitle ?: $fullTitle);
  $description = trim($seo['description'] ?? '') ?: tsetting('seo_description');
  $keywords = trim($seo['keywords'] ?? '') ?: tsetting('seo_keywords');
  $image = media($seo['image'] ?? null) ?: media(setting('seo_og_image'), 'assets/media/2022/08/image.png');
  $canonical = $seo['canonical'] ?? rtrim(url()->current(), '/').'/';
  $noindex = !empty($seo['noindex']) || !setting('seo_indexing', true);
  $path = trim(preg_replace('#^en(/|$)#', '', rawurldecode(request()->path())), '/');
  $ogLocale = is_rtl() ? 'ar_SA' : 'en_US';
  $twitter = ltrim((string) setting('seo_twitter_handle', '@drtjteam'), '@');
@endphp
<title>{{ $fullTitle }}</title>
@if ($description)<meta name="description" content="{{ \Illuminate\Support\Str::limit($description, 300, '') }}">@endif

@if ($keywords)<meta name="keywords" content="{{ $keywords }}">@endif

<meta name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $canonical }}">
@if (empty($seo['no_alternates']))
<link rel="alternate" hreflang="ar" href="{{ lurl($path, 'ar') }}">
<link rel="alternate" hreflang="en" href="{{ lurl($path, 'en') }}">
<link rel="alternate" hreflang="x-default" href="{{ lurl($path, 'ar') }}">
@endif
<meta name="author" content="{{ $seo['author'] ?? $siteName }}">
<meta name="theme-color" content="{{ setting('theme_color', '#162e38') }}">
<link rel="icon" href="{{ media(setting('favicon'), 'assets/media/2022/08/cropped-logo-32x32.png') }}" sizes="32x32">
<link rel="icon" href="{{ media(setting('favicon_192'), 'assets/media/2022/08/cropped-logo-192x192.png') }}" sizes="192x192">
<link rel="apple-touch-icon" href="{{ media(setting('favicon_180'), 'assets/media/2022/08/cropped-logo-180x180.png') }}">
<link rel="manifest" href="{{ url('site.webmanifest') }}">
<link rel="alternate" type="application/rss+xml" title="{{ $siteName }}" href="{{ url('feed') }}">
{{-- Open Graph / sharing --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta property="og:locale:alternate" content="{{ is_rtl() ? 'en_US' : 'ar_SA' }}">
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $shareTitle }}">
@if ($description)<meta property="og:description" content="{{ \Illuminate\Support\Str::limit($description, 300, '') }}">@endif

<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:secure_url" content="{{ str_replace('http://', 'https://', $image) }}">
<meta property="og:image:alt" content="{{ $pageTitle ?: $siteName }}">
@if ($size = \App\Support\Seo::imageSize($seo['image'] ?? setting('seo_og_image', 'assets/media/2022/08/image.png')))
<meta property="og:image:width" content="{{ $size[0] }}">
<meta property="og:image:height" content="{{ $size[1] }}">
@endif
@if (($seo['type'] ?? '') === 'article')
@if (!empty($seo['published']))<meta property="article:published_time" content="{{ $seo['published'] }}">@endif

@if (!empty($seo['modified']))<meta property="article:modified_time" content="{{ $seo['modified'] }}">@endif

@if (!empty($seo['section']))<meta property="article:section" content="{{ $seo['section'] }}">@endif

@if ($fb = setting('social_facebook_url'))<meta property="article:publisher" content="{{ $fb }}">@endif
@endif
@if ($appId = setting('seo_facebook_app_id'))<meta property="fb:app_id" content="{{ $appId }}">@endif

<meta name="twitter:card" content="summary_large_image">
@if ($twitter)<meta name="twitter:site" content="{{ '@'.$twitter }}">@endif

<meta name="twitter:title" content="{{ $shareTitle }}">
@if ($description)<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($description, 200, '') }}">@endif

<meta name="twitter:image" content="{{ $image }}">
{{-- Search engine verification --}}
@foreach (['google' => 'google-site-verification', 'bing' => 'msvalidate.01', 'yandex' => 'yandex-verification', 'pinterest' => 'p:domain_verify', 'facebook' => 'facebook-domain-verification'] as $key => $name)
@if ($code = setting('verify_'.$key))<meta name="{{ $name }}" content="{{ $code }}">@endif
@endforeach

<script type="application/ld+json">{!! \App\Support\Seo::jsonLd($seo, $fullTitle, $description, $image, $canonical) !!}</script>
