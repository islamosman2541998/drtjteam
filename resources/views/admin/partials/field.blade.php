{{--
  One form field. $field: name, type, label, trans, required, help, options, rows, dir, placeholder, min, max, counter.
  $value: current value (array ar/en for translatable fields). $label: resolved label.
--}}
@php
  $name = $field['name'];
  $type = $field['type'] ?? 'text';
  $trans = !empty($field['trans']);
  $id = 'f_'.preg_replace('/[^a-z0-9_]/i', '_', $name);
  $required = !empty($field['required']);
  $help = $field['help'] ?? null;
  $dir = $field['dir'] ?? null;
  $locales = $trans ? ['ar', 'en'] : [null];
  $hasError = $errors->has($name) || $errors->has($name.'.*') || $errors->has($name.'.ar') || $errors->has($name.'.en') || $errors->has($name.'_file');
@endphp

@if ($type === 'toggle')
  <div class="form-check form-switch form-switch-lg mb-1">
    <input type="hidden" name="{{ $name }}" value="0">
    <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="1" @checked(old($name, $value))>
    <label class="form-check-label fw-semibold" for="{{ $id }}">{{ $label }}</label>
  </div>
  @if ($help)<div class="form-text mt-0 mb-2">{{ $help }}</div>@endif
@elseif ($type === 'info')
  @if (!empty($value))
    <dl class="small mb-0 info-list">
      @foreach ($value as $k => $v)
        <dt class="text-muted fw-normal">{{ $k }}</dt>
        <dd class="text-break">@if (is_string($v) && str_starts_with($v, 'http'))<a href="{{ $v }}" target="_blank" rel="noopener" dir="ltr">{{ rawurldecode($v) }}</a>@else{{ $v }}@endif</dd>
      @endforeach
    </dl>
  @endif
@else
  <div class="field-wrap {{ $trans ? 'trans-field' : '' }}" data-field="{{ $name }}">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
      <label class="form-label fw-semibold mb-0" for="{{ $id }}{{ $trans ? '_ar' : '' }}">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>
      @if ($trans)
        <div class="btn-group btn-group-sm lang-switch" role="group">
          <button type="button" class="btn btn-outline-secondary active" data-lang-btn="ar">ع</button>
          <button type="button" class="btn btn-outline-secondary" data-lang-btn="en">EN</button>
        </div>
      @endif
    </div>

    @foreach ($locales as $locale)
      @php
        $inputName = $locale ? "{$name}[{$locale}]" : $name;
        $oldKey = $locale ? "$name.$locale" : $name;
        $current = $locale ? (is_array($value) ? ($value[$locale] ?? '') : ($locale === 'ar' ? $value : '')) : $value;
        $current = old($oldKey, $current);
        $inputId = $id.($locale ? '_'.$locale : '');
        $inputDir = $locale ? ($locale === 'ar' ? 'rtl' : 'ltr') : $dir;
        $invalid = $errors->has($oldKey) ? 'is-invalid' : '';
        $counter = $field['counter'] ?? (in_array($name, ['meta_title']) ? 60 : (in_array($name, ['meta_description']) ? 160 : null));
      @endphp
      <div class="lang-pane" @if ($locale) data-lang="{{ $locale }}" @endif @if ($locale === 'en') hidden @endif>
        @switch($type)
          @case('textarea')
          @case('code')
            <textarea class="form-control {{ $invalid }} {{ $type === 'code' ? 'font-monospace small' : '' }}" id="{{ $inputId }}" name="{{ $inputName }}" rows="{{ $field['rows'] ?? 3 }}"
              @if ($inputDir) dir="{{ $type === 'code' ? 'ltr' : $inputDir }}" @elseif ($type === 'code') dir="ltr" @endif
              @if ($counter) data-counter="{{ $counter }}" @endif @if (!empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif>{{ $current }}</textarea>
            @break
          @case('editor')
            <textarea class="form-control js-editor {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}" rows="12" data-dir="{{ $inputDir ?? (is_rtl() ? 'rtl' : 'ltr') }}" @if (!empty($field['mini'])) data-mini="1" @endif>{{ $current }}</textarea>
            @break
          @case('select')
            <select class="form-select {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}">
              @if (($field['placeholder'] ?? true) !== false)<option value="">{{ __('admin.select') }}</option>@endif
              @foreach ($field['options'] ?? [] as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) $current === (string) $optValue)>{{ $optLabel }}</option>
              @endforeach
            </select>
            @break
          @case('multiselect')
            @php $selected = array_map('strval', (array) old($name, $value ?? [])); @endphp
            <div class="multi-check border rounded p-2 {{ $errors->has($name) ? 'border-danger' : '' }}">
              @forelse ($field['options'] ?? [] as $optValue => $optLabel)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="{{ $name }}[]" value="{{ $optValue }}" id="{{ $id }}_{{ $optValue }}" @checked(in_array((string) $optValue, $selected, true))>
                  <label class="form-check-label" for="{{ $id }}_{{ $optValue }}">{{ $optLabel }}</label>
                </div>
              @empty
                <span class="text-muted small">{{ __('admin.nothing_here') }}</span>
              @endforelse
            </div>
            @break
          @case('image')
          @case('file')
            <div class="media-field" data-media>
              <div class="media-preview mb-2 {{ $current ? '' : 'd-none' }}">
                @if ($type === 'image')
                  <img src="{{ $current ? media($current) : '' }}" alt="" class="img-thumbnail">
                @else
                  <a href="{{ $current ? media($current) : '#' }}" target="_blank" rel="noopener" class="small text-break" data-file-link><i class="bi bi-file-earmark"></i> {{ $current ? basename($current) : '' }}</a>
                @endif
              </div>
              <input type="file" class="form-control form-control-sm {{ $errors->has($name.'_file') ? 'is-invalid' : '' }}" name="{{ $name }}_file" id="{{ $inputId }}" @if ($type === 'image') accept="image/*" @endif>
              <div class="input-group input-group-sm mt-1">
                <input type="text" class="form-control text-muted" name="{{ $name }}" value="{{ $current }}" dir="ltr" placeholder="{{ __('admin.or_path') }}" data-media-path>
                @if ($current)
                  <span class="input-group-text">
                    <input class="form-check-input mt-0 me-1" type="checkbox" name="{{ $name }}_remove" value="1" id="{{ $inputId }}_rm" data-media-remove>
                    <label for="{{ $inputId }}_rm" class="small mb-0">{{ __('admin.remove') }}</label>
                  </span>
                @endif
              </div>
              @error($name.'_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            @break
          @case('color')
            <div class="input-group">
              <input type="color" class="form-control form-control-color" value="{{ $current ?: '#000000' }}" data-color-sync="{{ $inputId }}">
              <input type="text" class="form-control {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}" value="{{ $current }}" dir="ltr">
            </div>
            @break
          @case('datetime')
            <input type="datetime-local" class="form-control {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}"
              value="{{ $current ? \Illuminate\Support\Carbon::parse($current)->format('Y-m-d\TH:i') : '' }}">
            @break
          @case('slug')
            <div class="input-group" dir="ltr">
              <span class="input-group-text small text-muted">{{ rtrim(url('/'), '/') }}/</span>
              <input type="text" class="form-control {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}" value="{{ $current ? rawurldecode($current) : '' }}"
                data-slug-source="{{ $field['source'] ?? 'title' }}" data-slug-url="{{ route('admin.slug') }}" dir="auto">
            </div>
            @break
          @default
            <input type="{{ in_array($type, ['email', 'url', 'number', 'password']) ? $type : 'text' }}" class="form-control {{ $invalid }}" id="{{ $inputId }}" name="{{ $inputName }}"
              value="{{ $type === 'password' ? '' : $current }}" @if ($inputDir) dir="{{ $inputDir }}" @endif
              @isset($field['min']) min="{{ $field['min'] }}" @endisset @isset($field['max']) max="{{ $field['max'] }}" @endisset @isset($field['step']) step="{{ $field['step'] }}" @endisset
              @if ($type === 'password') autocomplete="new-password" @endif
              @if ($counter) data-counter="{{ $counter }}" @endif @if (!empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif>
        @endswitch
        @if ($locale && $errors->has($oldKey))<div class="invalid-feedback d-block">{{ $errors->first($oldKey) }}</div>@endif
        @if ($locale === 'en')<div class="form-text">{{ __('admin.english_optional') }}</div>@endif
      </div>
    @endforeach

    @if (!$trans && $type !== 'image' && $type !== 'file')
      @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @endif
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
  </div>
@endif
