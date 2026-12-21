@extends('admin.layout')
@section('title', __('admin.dashboard'))

@section('content')
<div class="row g-3 mb-3">
  @foreach ($stats as $stat)
    <div class="col-6 col-md-4 col-xl-3">
      <a href="{{ $stat['url'] }}" class="card stat-card shadow-sm border-0 h-100 text-decoration-none">
        <div class="card-body d-flex align-items-center gap-3">
          <span class="stat-icon text-bg-{{ $stat['color'] }}"><i class="bi {{ $stat['icon'] }}"></i></span>
          <div>
            <div class="stat-value">{{ number_format($stat['value']) }}</div>
            <div class="stat-label">{{ $stat['label'] }}</div>
          </div>
        </div>
      </a>
    </div>
  @endforeach
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-8">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white fw-semibold d-flex align-items-center">
        <i class="bi bi-graph-up-arrow text-success me-2"></i> {{ __('admin.appointments_chart') }}
        <a href="{{ route('admin.appointments.export') }}" class="btn btn-sm btn-outline-success ms-auto"><i class="bi bi-file-earmark-excel"></i> {{ __('admin.export') }}</a>
      </div>
      <div class="card-body"><canvas id="chartDays" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white fw-semibold"><i class="bi bi-pie-chart text-primary me-2"></i> {{ __('admin.status_chart') }}</div>
      <div class="card-body"><canvas id="chartStatus" height="200"></canvas></div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-8">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white fw-semibold d-flex align-items-center">
        <i class="bi bi-calendar2-check text-success me-2"></i> {{ __('admin.latest_appointments') }}
        <a href="{{ route('admin.appointments.index') }}" class="small ms-auto">{{ __('admin.view_all') }}</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
          <thead class="table-light"><tr><th>{{ __('admin.f.name') }}</th><th>{{ __('admin.f.phone') }}</th><th>{{ __('admin.f.service') }}</th><th>{{ __('admin.f.status') }}</th><th>{{ __('admin.f.created_at') }}</th></tr></thead>
          <tbody>
            @forelse ($latestAppointments as $a)
              <tr>
                <td><a href="{{ route('admin.appointments.edit', $a) }}" class="fw-semibold text-decoration-none">{{ $a->name }}</a></td>
                <td><a href="tel:{{ $a->phone }}" dir="ltr" class="text-decoration-none">{{ $a->phone }}</a></td>
                <td class="small">{{ $a->service?->name ?? $a->service_name }}</td>
                <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ __('admin.statuses.'.$a->status) }}</span></td>
                <td class="small text-nowrap">{{ $a->created_at->format('Y-m-d H:i') }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">{{ __('admin.nothing_here') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card shadow-sm border-0 mb-3">
      <div class="card-header bg-white fw-semibold"><i class="bi bi-bar-chart text-info me-2"></i> {{ __('admin.sources_chart') }}</div>
      <ul class="list-group list-group-flush">
        @forelse ($sources as $source => $count)
          <li class="list-group-item d-flex justify-content-between"><span>{{ $source }}</span><span class="badge bg-light text-dark border">{{ $count }}</span></li>
        @empty
          <li class="list-group-item text-muted small">{{ __('admin.nothing_here') }}</li>
        @endforelse
      </ul>
    </div>
    <div class="card shadow-sm border-0">
      <div class="card-header bg-white fw-semibold"><i class="bi bi-shield-check text-success me-2"></i> {{ __('admin.site_health') }}</div>
      <ul class="list-group list-group-flush">
        @foreach ($health as $check)
          <li class="list-group-item d-flex align-items-center gap-2 small">
            <i class="bi {{ $check['ok'] ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-warning' }}"></i>
            @if ($check['url'] && auth()->user()->isAdmin())<a href="{{ $check['url'] }}" class="text-reset text-decoration-none">{{ $check['label'] }}</a>@else{{ $check['label'] }}@endif
          </li>
        @endforeach
      </ul>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white fw-semibold d-flex align-items-center">
        <i class="bi bi-chat-dots text-warning me-2"></i> {{ __('admin.pending_comments') }}
        <a href="{{ route('admin.comments.index', ['is_approved' => 0]) }}" class="small ms-auto">{{ __('admin.view_all') }}</a>
      </div>
      <ul class="list-group list-group-flush">
        @forelse ($pendingComments as $c)
          <li class="list-group-item d-flex align-items-start gap-2">
            <div class="flex-grow-1">
              <div class="small fw-semibold">{{ $c->name }} <span class="text-muted fw-normal">— {{ $c->post?->title }}</span></div>
              <div class="small text-muted">{{ \Illuminate\Support\Str::limit($c->body, 120) }}</div>
            </div>
            <div class="form-check form-switch m-0" title="{{ __('admin.f.is_approved') }}">
              <input class="form-check-input" type="checkbox" role="switch" data-toggle-url="{{ route('admin.comments.toggle', [$c->id, 'is_approved']) }}">
            </div>
          </li>
        @empty
          <li class="list-group-item text-muted small">{{ __('admin.nothing_here') }}</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-header bg-white fw-semibold"><i class="bi bi-fire text-danger me-2"></i> {{ __('admin.top_posts') }}</div>
      <ul class="list-group list-group-flush">
        @foreach ($topPosts as $p)
          <li class="list-group-item d-flex align-items-center gap-2">
            <a href="{{ route('admin.posts.edit', $p) }}" class="text-decoration-none flex-grow-1 small fw-semibold">{{ $p->title }}</a>
            <span class="badge bg-light text-dark border"><i class="bi bi-eye"></i> {{ number_format($p->views) }}</span>
            <a href="{{ $p->url() }}" target="_blank" class="text-muted"><i class="bi bi-box-arrow-up-right"></i></a>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
</div>
@endsection

@push('vendor')<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>@endpush
@push('scripts')
<script>
  (function () {
    const font = { family: 'Cairo, system-ui, sans-serif' };
    Chart.defaults.font.family = font.family;
    const css = getComputedStyle(document.documentElement);
    const color = name => css.getPropertyValue('--bs-' + name).trim() || '#1aa439';
    new Chart(document.getElementById('chartDays'), {
      type: 'line',
      data: { labels: @json($chart['labels']), datasets: [{ label: @json(__('admin.nav.appointments')), data: @json($chart['values']),
        borderColor: '#1aa439', backgroundColor: 'rgba(26,164,57,.12)', fill: true, tension: .35, pointRadius: 2 }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    const status = @json($statusChart);
    new Chart(document.getElementById('chartStatus'), {
      type: 'doughnut',
      data: { labels: status.map(s => s.label), datasets: [{ data: status.map(s => s.value), backgroundColor: status.map(s => color(s.color)) }] },
      options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
  })();
</script>
@endpush
