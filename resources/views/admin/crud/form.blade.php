@extends('admin.layout')
@section('title', $item ? __('admin.edit_title', ['item' => $ctl['singular']]) : __('admin.create_title', ['item' => $ctl['singular']]))

@section('content')
@php
  $name = $ctl['name'];
  $hasTrans = collect($fields)->contains(fn ($f) => !empty($f['trans'])) || $seo;
  $valueOf = function (array $field) use ($item) {
      $n = $field['name'];
      if (isset($field['value'])) {
          return $field['value']($item);
      }
      if (!empty($field['trans'])) {
          return $item ? $item->getTranslations($n) : [];
      }
      if ($item) {
          $v = $item->getAttribute($n);
          return $v instanceof \DateTimeInterface ? $v->format('Y-m-d H:i:s') : $v;
      }
      $d = $field['default'] ?? null;
      return $d instanceof \DateTimeInterface ? $d->format('Y-m-d H:i:s') : $d;
  };
  $main = array_filter($fields, fn ($f) => empty($f['side']));
  $side = array_filter($fields, fn ($f) => !empty($f['side']) && empty($f['advanced']));
  $advanced = array_filter($fields, fn ($f) => !empty($f['advanced']));
  $toggles = array_filter($side, fn ($f) => ($f['type'] ?? '') === 'toggle');
  $sideOther = array_filter($side, fn ($f) => ($f['type'] ?? '') !== 'toggle');
@endphp

<form method="POST" enctype="multipart/form-data" class="crud-form" data-unsaved
  action="{{ $item ? route("admin.$name.update", $item->getKey()) : route("admin.$name.store") }}">
  @csrf
  @if ($item) @method('PUT') @endif

  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <a href="{{ route("admin.$name.index") }}" class="btn btn-light"><i class="bi bi-arrow-{{ is_rtl() ? 'right' : 'left' }}"></i> {{ __('admin.back') }}</a>
    @if ($hasTrans)
      <div class="btn-group" role="group" data-lang-all>
        <button type="button" class="btn btn-outline-success active" data-lang-all-btn="ar">العربية</button>
        <button type="button" class="btn btn-outline-success" data-lang-all-btn="en">English</button>
      </div>
    @endif
    @if ($frontUrl)
      <a href="{{ $frontUrl }}" target="_blank" rel="noopener" class="btn btn-outline-secondary ms-auto"><i class="bi bi-eye"></i> {{ __('admin.view_on_site') }}</a>
    @endif
  </div>

  <div class="row g-3">
    <div class="{{ $side || $advanced ? 'col-lg-8' : 'col-lg-10' }}">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="row g-3">
            @foreach ($main as $field)
              <div class="col-md-{{ $field['col'] ?? 12 }}">
                @include('admin.partials.field', ['field' => $field, 'value' => $valueOf($field), 'label' => \App\Http\Controllers\Admin\CrudController::label($field)])
              </div>
            @endforeach
          </div>
        </div>
      </div>

      @if ($seo)
        @php $seoFields = \App\Http\Controllers\Admin\CrudController::seoFields(); @endphp
        <div class="card shadow-sm border-0 mt-3" data-seo-box>
          <div class="card-header bg-white fw-semibold"><i class="bi bi-google text-primary"></i> {{ __('admin.seo_card') }}</div>
          <div class="card-body">
            <p class="small text-muted">{{ __('admin.seo_hint') }}</p>
            <div class="google-preview mb-3" data-google-preview data-site="{{ tsetting('site_name') }}" data-base="{{ url('/') }}">
              <div class="small text-muted mb-1">{{ __('admin.google_preview') }}</div>
              <div class="gp-url" dir="ltr">{{ $frontUrl ? rawurldecode($frontUrl) : url('/') }}</div>
              <div class="gp-title"></div>
              <div class="gp-desc"></div>
            </div>
            <div class="row g-3">
              @foreach ($seoFields as $field)
                <div class="col-md-{{ $field['type'] === 'image' ? 6 : ($field['type'] === 'toggle' ? 6 : 12) }}">
                  @include('admin.partials.field', ['field' => $field, 'value' => $valueOf($field), 'label' => \App\Http\Controllers\Admin\CrudController::label($field)])
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif
    </div>

    @if ($side || $advanced)
      <div class="col-lg-4">
        <div class="card shadow-sm border-0 sticky-lg-top side-card">
          <div class="card-header bg-white fw-semibold"><i class="bi bi-send-check text-success"></i> {{ __('admin.publish') }}</div>
          <div class="card-body">
            @foreach ($toggles as $field)
              @include('admin.partials.field', ['field' => $field, 'value' => $valueOf($field), 'label' => \App\Http\Controllers\Admin\CrudController::label($field)])
            @endforeach
            @foreach ($sideOther as $field)
              <div class="mt-3">
                @if (($field['type'] ?? '') === 'info' && $valueOf($field))<div class="fw-semibold small mb-1">{{ __('admin.info') }}</div>@endif
                @include('admin.partials.field', ['field' => $field, 'value' => $valueOf($field), 'label' => \App\Http\Controllers\Admin\CrudController::label($field)])
              </div>
            @endforeach
            @if ($advanced)
              <details class="mt-3">
                <summary class="small text-muted">{{ __('admin.advanced') }}</summary>
                @foreach ($advanced as $field)
                  <div class="mt-2">@include('admin.partials.field', ['field' => $field, 'value' => $valueOf($field), 'label' => \App\Http\Controllers\Admin\CrudController::label($field)])</div>
                @endforeach
              </details>
            @endif
          </div>
          <div class="card-footer bg-white d-grid gap-2">
            <button class="btn btn-success" name="after" value="list"><i class="bi bi-check2"></i> {{ __('admin.save') }}</button>
            <div class="d-flex gap-2">
              <button class="btn btn-outline-success btn-sm flex-fill" name="after" value="stay">{{ __('admin.save_stay') }}</button>
              @if ($ctl['canCreate'])<button class="btn btn-outline-secondary btn-sm flex-fill" name="after" value="new">{{ __('admin.save_new') }}</button>@endif
            </div>
            @if ($item && $ctl['canDelete'])
              <button type="button" class="btn btn-link text-danger btn-sm" data-delete-url="{{ route("admin.$name.destroy", $item->getKey()) }}" data-redirect="{{ route("admin.$name.index") }}"><i class="bi bi-trash3"></i> {{ __('admin.delete') }}</button>
            @endif
          </div>
        </div>
      </div>
    @else
      <div class="col-12">
        <button class="btn btn-success" name="after" value="list"><i class="bi bi-check2"></i> {{ __('admin.save') }}</button>
        <button class="btn btn-outline-success" name="after" value="stay">{{ __('admin.save_stay') }}</button>
      </div>
    @endif
  </div>
</form>
@endsection

@if (collect($fields)->contains(fn ($f) => ($f['type'] ?? '') === 'editor'))
  @push('vendor')<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>@endpush
@endif
