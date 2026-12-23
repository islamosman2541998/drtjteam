@extends('admin.layout')
@section('title', __('admin.nav.settings').' — '.__('admin.tabs.'.$tab))

@section('content')
@php
  $hasEditor = collect($groups)->flatten(1)->contains(fn ($f) => $f['type'] === 'editor');
  $hasTrans = collect($groups)->flatten(1)->contains(fn ($f) => !empty($f['trans']));
@endphp
<div class="row g-3">
  <div class="col-lg-3">
    <div class="list-group shadow-sm settings-tabs sticky-lg-top">
      @foreach ($tabs as $key => $def)
        <a href="{{ route('admin.settings', $key) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ $key === $tab ? 'active' : '' }}">
          <i class="bi {{ $def['icon'] }}"></i> {{ __('admin.tabs.'.$key) }}
        </a>
      @endforeach
    </div>
  </div>
  <div class="col-lg-9">
    <form method="POST" action="{{ route('admin.settings.update', $tab) }}" enctype="multipart/form-data" data-unsaved>
      @csrf @method('PUT')
      @if ($hasTrans)
        <div class="d-flex justify-content-end mb-2">
          <div class="btn-group btn-group-sm" role="group" data-lang-all>
            <button type="button" class="btn btn-outline-success active" data-lang-all-btn="ar">العربية</button>
            <button type="button" class="btn btn-outline-success" data-lang-all-btn="en">English</button>
          </div>
        </div>
      @endif

      @foreach ($groups as $group => $fields)
        <div class="card shadow-sm border-0 mb-3">
          <div class="card-header bg-white fw-semibold">{{ __('admin.sg.'.$group) }}</div>
          <div class="card-body">
            <div class="row g-3">
              @foreach ($fields as $field)
                @php $value = $values[$field['name']] ?? null; $label = __('admin.s.'.$field['name']); @endphp
                <div class="col-md-{{ $field['col'] ?? 12 }}">
                  @switch($field['type'])
                    @case('sections')
                      @php
                        $order = array_values(array_unique(array_merge((array) ($values['home_sections_order'] ?? []), \App\Http\Controllers\Admin\SettingsController::HOME_SECTIONS)));
                      @endphp
                      <ul class="list-group sections-order" data-sections>
                        @foreach ($order as $section)
                          @continue(!in_array($section, \App\Http\Controllers\Admin\SettingsController::HOME_SECTIONS, true))
                          <li class="list-group-item d-flex align-items-center gap-2" draggable="true">
                            <i class="bi bi-grip-vertical text-muted drag-handle"></i>
                            <input type="hidden" name="home_sections_order[]" value="{{ $section }}">
                            <div class="form-check form-switch m-0">
                              <input type="hidden" name="home_{{ $section }}_enabled" value="0">
                              <input class="form-check-input" type="checkbox" role="switch" name="home_{{ $section }}_enabled" value="1" id="sec_{{ $section }}" @checked($values["home_{$section}_enabled"] ?? true)>
                              <label class="form-check-label" for="sec_{{ $section }}">{{ __('admin.sections.'.$section) }}</label>
                            </div>
                            <div class="ms-auto btn-group btn-group-sm">
                              <button type="button" class="btn btn-light" data-move="up" title="{{ __('admin.move_up') }}"><i class="bi bi-arrow-up"></i></button>
                              <button type="button" class="btn btn-light" data-move="down" title="{{ __('admin.move_down') }}"><i class="bi bi-arrow-down"></i></button>
                            </div>
                          </li>
                        @endforeach
                      </ul>
                      @break
                    @case('preloader_preview')
                      <label class="form-label fw-semibold">{{ $label }}</label>
                      <div class="preloader-preview border rounded" data-preloader-preview>
                        @include('admin.partials.preloader-demo')
                      </div>
                      @break
                    @case('google_preview')
                      <label class="form-label fw-semibold">{{ __('admin.google_preview') }}</label>
                      <div class="google-preview" data-google-preview data-settings="1">
                        <div class="gp-url" dir="ltr">{{ url('/') }}</div>
                        <div class="gp-title"></div>
                        <div class="gp-desc"></div>
                      </div>
                      @break
                    @case('share_preview')
                      <label class="form-label fw-semibold">{{ __('admin.share_preview') }}</label>
                      <div class="share-preview border rounded overflow-hidden" style="max-width:520px">
                        <img src="{{ media($values['seo_home_image'] ?? null, \App\Support\Seo::shareImage($values['seo_og_image'] ?? null)) }}" alt="" class="w-100" style="aspect-ratio:1.91/1;object-fit:cover">
                        <div class="p-2 bg-light">
                          <div class="small text-muted text-uppercase" dir="ltr">{{ parse_url(url('/'), PHP_URL_HOST) }}</div>
                          <div class="fw-semibold">{{ ($values['seo_share_title']['ar'] ?? '') ?: ($values['site_name']['ar'] ?? '') }}</div>
                          <div class="small text-muted">{{ \Illuminate\Support\Str::limit(($values['seo_home_description']['ar'] ?? '') ?: ($values['seo_description']['ar'] ?? ''), 110) }}</div>
                        </div>
                      </div>
                      @break
                    @case('seo_links')
                      <label class="form-label fw-semibold">{{ $label }}</label>
                      <div class="d-flex flex-column gap-1 small" dir="ltr">
                        @foreach (['sitemap.xml', 'robots.txt', 'feed', 'site.webmanifest'] as $path)
                          <a href="{{ url($path) }}" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> {{ url($path) }}</a>
                        @endforeach
                        <a href="https://search.google.com/search-console" target="_blank" rel="noopener"><i class="bi bi-google"></i> Google Search Console</a>
                        <a href="https://search.google.com/test/rich-results?url={{ urlencode(url('/')) }}" target="_blank" rel="noopener"><i class="bi bi-check2-circle"></i> Rich Results Test</a>
                        <a href="https://developers.facebook.com/tools/debug/?q={{ urlencode(url('/')) }}" target="_blank" rel="noopener"><i class="bi bi-facebook"></i> Facebook Sharing Debugger</a>
                      </div>
                      @break
                    @case('tracking_events')
                      <label class="form-label fw-semibold">{{ $label }}</label>
                      <ul class="small text-muted mb-0">
                        @foreach (__('admin.events') as $text)<li>{{ $text }}</li>@endforeach
                      </ul>
                      @break
                    @case('login_url')
                      <div class="alert alert-light border small mb-0">
                        {{ __('admin.login_url_text') }}
                        <div class="input-group input-group-sm mt-1" dir="ltr">
                          <input class="form-control" value="{{ route('admin.login') }}" readonly>
                          <button type="button" class="btn btn-outline-secondary" data-copy-text="{{ route('admin.login') }}"><i class="bi bi-clipboard"></i></button>
                        </div>
                      </div>
                      @break
                    @case('cache_tools')
                      <label class="form-label fw-semibold">{{ $label }}</label>
                      <div class="row g-2">
                        @foreach (['clear' => ['bi-trash3', 'danger'], 'optimize' => ['bi-lightning-charge', 'primary'], 'warm' => ['bi-fire', 'warning']] as $action => [$icon, $color])
                          <div class="col-md-4">
                            <div class="border rounded p-2 h-100 d-flex flex-column">
                              <button type="submit" form="cache_{{ $action }}" class="btn btn-outline-{{ $color }} btn-sm"><i class="bi {{ $icon }}"></i> {{ __('admin.cache.'.$action) }}</button>
                              <div class="form-text">{{ __('admin.cache.'.$action.'_help') }}</div>
                            </div>
                          </div>
                        @endforeach
                      </div>
                      @break
                    @default
                      @include('admin.partials.field', ['field' => $field, 'value' => $value, 'label' => $label])
                  @endswitch
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endforeach

      <div class="sticky-save">
        <button class="btn btn-success px-4"><i class="bi bi-check2"></i> {{ __('admin.save') }}</button>
      </div>
    </form>

    @if ($tab === 'performance')
      @foreach (['clear', 'optimize', 'warm'] as $action)
        <form method="POST" action="{{ route('admin.cache.'.$action) }}" id="cache_{{ $action }}" class="d-none">@csrf</form>
      @endforeach
    @endif
  </div>
</div>
@endsection

@if ($hasEditor)
  @push('vendor')<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>@endpush
@endif
