<div data-elementor-type="wp-page" data-elementor-id="{{ $wp }}" class="elementor elementor-{{ $wp }}">
@if ($page->content)<div class="dt-page-intro">{!! $page->content !!}</div>@endif
@include('front.partials.topics-grid', [
  'section' => '2868235', 'css' => true,
  'cols' => [['245d085', 'd7fc1b8'], ['91c9c56', '4345867'], ['be2b330', '68fb6a6'], ['b8e95ab', '5df31dd']],
  'categories' => \App\Models\Category::active()->where('show_in_topics', true)->with('landingPage')->ordered()->get(),
])
</div>
