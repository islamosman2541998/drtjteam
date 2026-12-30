@push('preload')<link rel="preload" as="image" href="{{ media_img(setting('booking_bg'), 'assets/media/2022/08/doctor-istock-1113861-16539290861.jpg') }}" fetchpriority="high">@endpush
<div data-elementor-type="wp-page" data-elementor-id="{{ $wp }}" class="elementor elementor-{{ $wp }}">
@if ($page->content)<div class="dt-page-intro">{!! $page->content !!}</div>@endif
@include('front.partials.booking-section', ['ids' => [
  'section' => 'd4f1e5f', 'column' => 'b98189f', 'h1' => 'b7fa5bb', 'h2' => '9e59272', 'h3' => 'acc0270', 'inner' => 'caec33f',
  'col1' => '8cd5f3d', 'form' => 'f6f8e56', 'formParent' => 'au396999ca', 'wpcf7' => 'wpcf7-f186-p21-o1',
  'phone' => '30c6029', 'phoneParent' => 'au97a04700', 'socials' => 'c0ec120', 'socialsLimit' => 3,
  'clinics' => [
    ['d1cdfa4', '9751210', '5893c63', 'c3eb761', '5402319', 'aucf46d7fd', '2d75297', 'au4beed3f1'],
    ['31e13e9', '84b1a93', '9bf5585', '2dbaca6', 'e12db4a', 'au896aed98', '5eb3092', 'au142245a3'],
  ],
  'spacer' => '5df3bbc', 'ngHeading' => 'e73259c', 'ngTag' => 'h2', 'ngPhone' => 'adbe522', 'ngParent' => 'au7d50c6c3',
]])
</div>
