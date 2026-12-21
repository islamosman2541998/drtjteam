@php
  $cal = \App\Support\SiteCache::remember('site.calendar', fn () => \App\Models\Post::published()->whereNotNull('published_at')->pluck('published_at')->map->format('Y-m-d')->unique()->values()->all());
  $month = now()->startOfMonth();
  $days = collect($cal)->filter(fn ($d) => str_starts_with($d, $month->format('Y-m')))->map(fn ($d) => (int) substr($d, 8, 2))->all();
  $prev = collect($cal)->filter(fn ($d) => $d < $month->format('Y-m-d'))->max();
  $firstDow = ($month->dayOfWeek + 1) % 7; // week starts on Saturday
  $dayNames = is_rtl() ? [['السبت', 'س'], ['الأحد', 'د'], ['الإثنين', 'ن'], ['الثلاثاء', 'ث'], ['الأربعاء', 'أرب'], ['الخميس', 'خ'], ['الجمعة', 'ج']]
      : [['Saturday', 'S'], ['Sunday', 'S'], ['Monday', 'M'], ['Tuesday', 'T'], ['Wednesday', 'W'], ['Thursday', 'T'], ['Friday', 'F']];
  $cells = array_merge(array_fill(0, $firstDow, null), range(1, $month->daysInMonth));
@endphp
<section id="calendar-3" class=" aux-open widget-container widget_calendar "><h3 class="widget-title">{{ __('site.calendar') }}</h3><div id="calendar_wrap" class="calendar_wrap"><table id="wp-calendar" class="wp-calendar-table">
  <caption>{{ month_name($month->month) }} {{ $month->year }}</caption>
  <thead><tr>@foreach ($dayNames as [$full, $short])<th scope="col" aria-label="{{ $full }}">{{ $short }}</th>@endforeach</tr></thead>
  <tbody>
  @foreach (array_chunk($cells, 7) as $week)
    <tr>
    @foreach ($week as $i => $day)
      @if ($day === null)
        @if ($i === 0 || $week[$i - 1] !== null)<td colspan="{{ count(array_filter(array_slice($week, $i), fn ($d) => $d === null && true)) ?: 1 }}" class="pad">&nbsp;</td>@endif
      @else
        <td @if ($day === now()->day) id="today" @endif>@if (in_array($day, $days))<a href="{{ lurl($month->format('Y/m/').sprintf('%02d', $day)) }}">{{ $day }}</a>@else{{ $day }}@endif</td>
      @endif
    @endforeach
    @if (count($week) < 7)<td class="pad" colspan="{{ 7 - count($week) }}">&nbsp;</td>@endif
    </tr>
  @endforeach
  </tbody>
</table><nav aria-label="{{ __('site.prev_next_month') }}" class="wp-calendar-nav">
  <span class="wp-calendar-nav-prev">@if ($prev)<a href="{{ lurl(substr($prev, 0, 4).'/'.substr($prev, 5, 2)) }}">&laquo; {{ month_name((int) substr($prev, 5, 2)) }}</a>@else&nbsp;@endif</span>
  <span class="pad">&nbsp;</span>
  <span class="wp-calendar-nav-next">&nbsp;</span>
</nav></div></section>
