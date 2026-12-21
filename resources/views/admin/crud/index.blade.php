@extends('admin.layout')
@section('title', $ctl['title'])

@section('content')
@php
  $name = $ctl['name'];
  $sort = request('sort');
  $dir = request('dir', 'desc');
  $activeFilters = collect(request()->except(['page', 'sort', 'dir', 'per_page']))->filter(fn ($v) => $v !== null && $v !== '')->count();
  $sortLink = function ($key) use ($sort, $dir) {
      $next = ($sort === $key && $dir === 'asc') ? 'desc' : 'asc';
      return request()->fullUrlWithQuery(['sort' => $key, 'dir' => $next, 'page' => null]);
  };
  $dragSort = $ctl['sortable'] && !$sort && !request('q');
@endphp

<div class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end filters-form" data-auto-submit>
      @if ($ctl['searchable'])
        <div class="col-12 col-md-4 col-xl-3">
          <label class="form-label small text-muted mb-1">{{ __('admin.search') }}</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('admin.search_placeholder') }}">
          </div>
        </div>
      @endif
      @foreach ($filters as $filter)
        @if (($filter['type'] ?? 'select') === 'date_range')
          <div class="col-6 col-md-2">
            <label class="form-label small text-muted mb-1">{{ $filter['label'] }} — {{ __('admin.from') }}</label>
            <input type="date" name="{{ $filter['name'] }}_from" value="{{ request($filter['name'].'_from') }}" class="form-control">
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small text-muted mb-1">{{ __('admin.to') }}</label>
            <input type="date" name="{{ $filter['name'] }}_to" value="{{ request($filter['name'].'_to') }}" class="form-control">
          </div>
        @else
          <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label small text-muted mb-1">{{ $filter['label'] }}</label>
            <select name="{{ $filter['name'] }}" class="form-select">
              <option value="">{{ __('admin.all') }}</option>
              @foreach ($filter['options'] as $value => $label)
                <option value="{{ $value }}" @selected((string) request($filter['name']) === (string) $value)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        @endif
      @endforeach
      <div class="col-auto">
        <label class="form-label small text-muted mb-1">{{ __('admin.per_page') }}</label>
        <select name="per_page" class="form-select">
          @foreach ([10, 20, 50, 100] as $n)<option value="{{ $n }}" @selected($perPage == $n)>{{ $n }}</option>@endforeach
        </select>
      </div>
      @if ($sort)<input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="dir" value="{{ $dir }}">@endif
      <div class="col-auto d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> {{ __('admin.filter') }}</button>
        @if ($activeFilters)<a href="{{ route("admin.$name.index") }}" class="btn btn-outline-secondary" title="{{ __('admin.reset') }}"><i class="bi bi-x-lg"></i></a>@endif
      </div>
      <div class="col-12 col-xl d-flex gap-2 justify-content-xl-end">
        <a href="{{ route("admin.$name.export", request()->query()) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> {{ __('admin.export') }}</a>
        @if ($ctl['canCreate'])
          <a href="{{ route("admin.$name.create") }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> {{ __('admin.add_new') }}</a>
        @endif
      </div>
    </form>
  </div>
</div>

<form method="POST" action="{{ route("admin.$name.bulk") }}" id="bulkForm" data-bulk>
  @csrf
  <div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap align-items-center gap-2 py-2">
      <span class="fw-semibold"><i class="bi {{ $ctl['icon'] }} text-success"></i> {{ $ctl['title'] }}</span>
      <span class="badge bg-light text-dark border">{{ $items->total() }}</span>
      @if ($dragSort)<span class="small text-muted ms-2"><i class="bi bi-arrows-move"></i> {{ __('admin.drag_to_sort') }}</span>@endif
      <div class="ms-auto d-flex align-items-center gap-2 bulk-bar">
        <span class="small text-muted"><span data-selected-count>0</span> {{ __('admin.selected') }}</span>
        <select name="action" class="form-select form-select-sm w-auto">
          <option value="">{{ __('admin.bulk_actions') }}</option>
          @foreach ($bulkActions as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
          @if ($ctl['canDelete'])<option value="delete" data-danger="1">{{ __('admin.bulk.delete') }}</option>@endif
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('admin.apply') }}</button>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 admin-table">
        <thead class="table-light">
          <tr>
            @if ($dragSort)<th class="w-1"></th>@endif
            <th class="w-1"><input type="checkbox" class="form-check-input" data-check-all></th>
            @foreach ($columns as $col)
              <th class="text-nowrap">
                @if (!empty($col['sortable']))
                  <a href="{{ $sortLink($col['key']) }}" class="text-reset text-decoration-none">{{ $col['label'] }}
                    @if ($sort === $col['key'])<i class="bi bi-caret-{{ $dir === 'asc' ? 'up' : 'down' }}-fill small"></i>@else<i class="bi bi-chevron-expand small text-muted"></i>@endif
                  </a>
                @else
                  {{ $col['label'] }}
                @endif
              </th>
            @endforeach
            <th class="text-end">{{ __('admin.actions') }}</th>
          </tr>
        </thead>
        <tbody @if ($dragSort) data-sort-url="{{ route("admin.$name.sort") }}" @endif>
          @forelse ($items as $item)
            @php $editUrl = route("admin.$name.edit", $item->getKey()); $front = $ctl['front']($item); @endphp
            <tr data-id="{{ $item->getKey() }}" @if ($dragSort) draggable="true" @endif>
              @if ($dragSort)<td class="drag-handle text-muted"><i class="bi bi-grip-vertical"></i></td>@endif
              <td><input type="checkbox" class="form-check-input" name="ids[]" value="{{ $item->getKey() }}" data-row-check></td>
              @foreach ($columns as $col)
                @php
                  $type = $col['type'] ?? 'text';
                  $value = isset($col['value']) ? $col['value']($item) : data_get($item, $col['key']);
                @endphp
                <td class="{{ in_array($type, ['toggle', 'image']) ? 'text-center' : '' }}">
                  @switch($type)
                    @case('image')
                      @if ($value)<img src="{{ media($value) }}" class="table-thumb" alt="" loading="lazy">@else<span class="table-thumb empty"><i class="bi bi-image"></i></span>@endif
                      @break
                    @case('toggle')
                      <div class="form-check form-switch d-inline-block m-0">
                        <input class="form-check-input" type="checkbox" role="switch" @checked($value) data-toggle-url="{{ route("admin.$name.toggle", [$item->getKey(), $col['key']]) }}">
                      </div>
                      @break
                    @case('badge')
                      <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $col['options'][$value] ?? $value }}</span>
                      @break
                    @case('status')
                      <select class="form-select form-select-sm status-select border-{{ $item->statusColor() }} text-{{ $item->statusColor() }}" data-status-url="{{ route("admin.$name.status", $item->getKey()) }}">
                        @foreach ($col['options'] as $k => $label)<option value="{{ $k }}" @selected($value === $k)>{{ $label }}</option>@endforeach
                      </select>
                      @break
                    @case('phone')
                      @if ($value)
                        <a href="tel:{{ $value }}" dir="ltr" class="text-nowrap text-decoration-none">{{ $value }}</a>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '966', $value)) }}" target="_blank" rel="noopener" class="text-success ms-1" title="{{ __('admin.whatsapp') }}"><i class="bi bi-whatsapp"></i></a>
                      @endif
                      @break
                    @case('date')
                    @case('datetime')
                      <span class="text-nowrap small" title="{{ $value?->format('Y-m-d H:i') }}">{{ $value?->format($type === 'date' ? 'Y-m-d' : 'Y-m-d H:i') }}</span>
                      @break
                    @default
                      @php $text = is_array($value) ? implode('، ', $value) : (string) $value; $text = trim(strip_tags($text)); @endphp
                      @if (!empty($col['link']))
                        <a href="{{ $editUrl }}" class="fw-semibold text-decoration-none">{{ \Illuminate\Support\Str::limit($text, 70) ?: '—' }}</a>
                      @else
                        {{ isset($col['limit']) ? \Illuminate\Support\Str::limit($text, $col['limit']) : $text }}
                      @endif
                  @endswitch
                </td>
              @endforeach
              <td class="text-end text-nowrap">
                @foreach ($ctl['rowActions']($item) as [$url, $icon, $label])
                  <a href="{{ $url }}" class="btn btn-sm btn-light" title="{{ $label }}"><i class="bi {{ $icon }}"></i></a>
                @endforeach
                @if ($front)
                  <a href="{{ $front }}" target="_blank" rel="noopener" class="btn btn-sm btn-light" title="{{ __('admin.view_on_site') }}"><i class="bi bi-eye"></i></a>
                @endif
                <a href="{{ $editUrl }}" class="btn btn-sm btn-light text-primary" title="{{ __('admin.edit') }}"><i class="bi bi-pencil-square"></i></a>
                @if ($ctl['canDelete'])
                  <button type="button" class="btn btn-sm btn-light text-danger" title="{{ __('admin.delete') }}" data-delete-url="{{ route("admin.$name.destroy", $item->getKey()) }}"><i class="bi bi-trash3"></i></button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="{{ count($columns) + 3 }}" class="text-center text-muted py-5"><i class="bi bi-inbox fs-2 d-block mb-2"></i>{{ $activeFilters ? __('admin.no_results') : __('admin.nothing_here') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($items->hasPages() || $items->total())
      <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="small text-muted">{{ __('admin.showing', ['from' => $items->firstItem() ?? 0, 'to' => $items->lastItem() ?? 0, 'total' => $items->total()]) }}</span>
        {{ $items->onEachSide(1)->links() }}
      </div>
    @endif
  </div>
</form>
@endsection
