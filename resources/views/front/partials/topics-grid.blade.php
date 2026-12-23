{{-- Image-box grid of categories. $section, $cols = [[columnId, widgetId], ...], $categories --}}
@foreach ($categories->chunk(4) as $row)
<section class="elementor-section elementor-top-section elementor-element elementor-element-{{ $section }} elementor-section-boxed elementor-section-height-default elementor-section-height-default elementor-invisible" data-id="{{ $section }}" data-element_type="section" data-settings="{&quot;animation&quot;:&quot;pulse&quot;}">
<div class="elementor-container elementor-column-gap-default">
@foreach ($row->values() as $i => $category)
@php([$colId, $widgetId] = $cols[$i % count($cols)])
@php($size = \App\Support\Seo::imageSize($category->image) ?? [500, 500])
<div class="aux-parallax-section dt-card-topic elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-{{ $colId }}" data-id="{{ $colId }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-{{ $widgetId }} elementor-position-top elementor-vertical-align-top elementor-widget elementor-widget-image-box" data-id="{{ $widgetId }}" data-element_type="widget" data-widget_type="image-box.default">
<div class="elementor-widget-container">
@if ($loop->parent->first && $loop->first && !empty($css))<link rel="stylesheet" href="{{ asset('assets/css/blocks/widget-03d170a9.css') }}">@endif<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><a href="{{ $category->topicUrl() }}"><img loading="lazy" decoding="async" alt="{{ $category->name }}" class="attachment-full size-full" height="{{ $size[1] }}" src="{{ media_img($category->image) }}" width="{{ $size[0] }}"></a></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title"><a href="{{ $category->topicUrl() }}">{{ $category->name }}</a></h3></div></div>		</div>
</div>
</div>
</div>
@endforeach
</div>
</section>
@endforeach
