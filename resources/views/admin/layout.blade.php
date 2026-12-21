<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', __('admin.dashboard')) · {{ tsetting('site_short_name', config('app.name')) }}</title>
  <link rel="icon" href="{{ media(setting('favicon'), 'assets/media/2022/08/cropped-logo-32x32.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/arabic.css') }}">
  <link rel="stylesheet" href="{{ asset(is_rtl() ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ config('app.asset_version') }}">
  @stack('head')
</head>
<body class="admin-body">
@php
  $user = auth()->user();
  $nav = [
    ['header' => null, 'items' => [['admin.dashboard', 'bi-speedometer2', 'dashboard', null]]],
    ['header' => 'content', 'items' => [
      ['admin.posts.index', 'bi-journal-text', 'posts', 'posts'],
      ['admin.categories.index', 'bi-folder2-open', 'categories', 'categories'],
      ['admin.pages.index', 'bi-file-earmark-richtext', 'pages', 'pages'],
      ['admin.news.index', 'bi-newspaper', 'news', 'news'],
      ['admin.treatments.index', 'bi-heart-pulse', 'treatments', 'treatments'],
    ]],
    ['header' => 'leads', 'items' => [
      ['admin.appointments.index', 'bi-calendar2-check', 'appointments', 'appointments', \App\Models\Appointment::where('status', 'new')->count()],
      ['admin.comments.index', 'bi-chat-left-text', 'comments', 'comments', \App\Models\Comment::where('is_approved', false)->count()],
      ['admin.clinics.index', 'bi-hospital', 'clinics', 'clinics'],
      ['admin.services.index', 'bi-clipboard2-pulse', 'services', 'services'],
    ]],
    ['header' => 'site', 'items' => [
      ['admin.menu-items.index', 'bi-menu-button-wide', 'menu-items', 'menu-items'],
      ['admin.social-links.index', 'bi-share', 'social-links', 'social-links'],
    ]],
  ];
  if ($user->isAdmin()) {
    $nav[] = ['header' => 'system', 'items' => [
      ['admin.settings', 'bi-sliders', 'settings', 'settings'],
      ['admin.redirects.index', 'bi-signpost-split', 'redirects', 'redirects'],
      ['admin.users.index', 'bi-people', 'users', 'users'],
    ]];
  }
@endphp

<aside class="admin-sidebar" id="adminSidebar">
  <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
    <img src="{{ media(setting('logo'), 'assets/media/2022/08/logo.png') }}" alt="">
    <span>{{ tsetting('site_short_name', 'Dr Tariq Jaber') }}</span>
  </a>
  <nav class="sidebar-nav">
    @foreach ($nav as $group)
      @if ($group['header'])<div class="nav-header">{{ __('admin.nav.'.$group['header']) }}</div>@endif
      @foreach ($group['items'] as $entry)
        @php [$route, $icon, $label, $seg] = $entry; $badge = $entry[4] ?? 0; $active = $seg ? request()->routeIs("admin.$seg", "admin.$seg.*") : request()->routeIs('admin.dashboard'); @endphp
        <a href="{{ route($route) }}" class="nav-link {{ $active ? 'active' : '' }}">
          <i class="bi {{ $icon }}"></i><span>{{ __('admin.nav.'.$label) }}</span>
          @if ($badge)<span class="badge rounded-pill bg-danger ms-auto">{{ $badge }}</span>@endif
        </a>
      @endforeach
    @endforeach
  </nav>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>

<div class="admin-main">
  <header class="admin-topbar">
    <button class="btn btn-light d-lg-none" type="button" data-sidebar-toggle aria-label="menu"><i class="bi bi-list fs-5"></i></button>
    <h1 class="topbar-title">@yield('title', __('admin.dashboard'))</h1>
    <div class="ms-auto d-flex align-items-center gap-2">
      <a href="{{ lurl('', 'ar') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-box-arrow-up-right"></i> {{ __('admin.open_site') }}</a>
      <div class="dropdown">
        <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-translate"></i> {{ __('admin.lang.'.app()->getLocale()) }}</button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="{{ route('admin.locale', 'ar') }}">العربية</a></li>
          <li><a class="dropdown-item" href="{{ route('admin.locale', 'en') }}">English</a></li>
        </ul>
      </div>
      <div class="dropdown">
        <button class="btn btn-sm btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown">
          @if ($user->avatar)<img src="{{ media($user->avatar) }}" class="avatar" alt="">@else<span class="avatar avatar-text">{{ mb_substr($user->name, 0, 1) }}</span>@endif
          <span class="d-none d-md-inline">{{ $user->name }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><span class="dropdown-item-text small text-muted">{{ __('admin.roles.'.$user->role) }}</span></li>
          <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="bi bi-person me-2"></i>{{ __('admin.nav.profile') }}</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
              <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>{{ __('admin.logout') }}</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <main class="admin-content">
    @yield('content')
  </main>
</div>

@php
  $adminJs = [
    'rtl' => is_rtl(),
    'locale' => app()->getLocale(),
    'uploadUrl' => route('admin.upload'),
    'flash' => array_filter(['success' => session('success'), 'error' => session('error'), 'warning' => session('warning'), 'info' => session('info')]),
    'errors' => $errors->any() ? $errors->all() : [],
    't' => [
      'confirmTitle' => __('admin.confirm_delete_title'), 'confirmText' => __('admin.confirm_delete_text'), 'confirmBulk' => __('admin.confirm_bulk_text'),
      'yes' => __('admin.confirm_yes'), 'cancel' => __('admin.cancel'), 'chooseRows' => __('admin.choose_rows'), 'chooseAction' => __('admin.choose_action'),
      'failed' => __('admin.request_failed'), 'unsaved' => __('admin.unsaved'), 'chars' => __('admin.chars'), 'copied' => __('admin.copied'),
    ],
  ];
@endphp
<script>window.Admin = {!! json_encode($adminJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
@stack('vendor')
<script src="{{ asset('assets/admin/admin.js') }}?v={{ config('app.asset_version') }}"></script>
@stack('scripts')
</body>
</html>
