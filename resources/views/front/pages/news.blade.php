<div data-elementor-type="wp-page" data-elementor-id="{{ $wp }}" class="elementor elementor-{{ $wp }}">
@if ($page->content)<div class="dt-page-intro">{!! $page->content !!}</div>@endif
@include('front.partials.news-grid', [
  'section' => '9c966c7', 'css' => true,
  'cols' => [['14094a8', '856c2c0', 'aa1cc1d'], ['f954c6f', '6a0cb3b', '79fcbf8']],
  'news' => \App\Models\News::active()->latestFirst()->get(),
])
</div>
