{{-- Two-column news image boxes. $section, $cols = [[columnId, widgetId, buttonId], ...], $news, $home --}}
@foreach ($news->chunk(2) as $row)
<section class="elementor-section elementor-top-section elementor-element elementor-element-{{ $section }} elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="{{ $section }}" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
@foreach ($row->values() as $i => $item)
@php([$colId, $widgetId, $buttonId] = $cols[$i % count($cols)])
@php($img = !empty($home) && $item->home_image ? $item->home_image : $item->image)
@php($size = \App\Support\Seo::imageSize($img) ?? [1024, 1024])
<div class="aux-parallax-section dt-card-news elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-{{ $colId }}" data-id="{{ $colId }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-{{ $widgetId }} elementor-position-top elementor-vertical-align-top elementor-widget elementor-widget-image-box" data-id="{{ $widgetId }}" data-element_type="widget" data-widget_type="image-box.default">
<div class="elementor-widget-container">
@if ($loop->parent->first && $loop->first && !empty($css))<link rel="stylesheet" href="{{ asset('assets/css/blocks/widget-03d170a9.css') }}">@endif<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><img loading="lazy" decoding="async" alt="{{ $item->title }}" class="attachment-full size-full" height="{{ $size[1] }}" src="{{ media_img($img) }}" width="{{ $size[0] }}"></figure><div class="elementor-image-box-content"><p class="elementor-image-box-description">{{ $item->title }}</p></div></div>		</div>
</div>
<div class="elementor-element elementor-element-{{ $buttonId }} elementor-invisible elementor-widget elementor-widget-aux_button" data-id="{{ $buttonId }}" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:1200}" data-widget_type="aux_button.default">
<div class="elementor-widget-container">
<a  href="{{ $item->url() }}" target="_self"   class="aux-button aux-large aux-emerald aux-curve aux-outline aux-uppercase" ><span class="aux-overlay"></span><span class="aux-text">{{ __('site.more') }}</span></a>		</div>
</div>
</div>
</div>
@endforeach
</div>
</section>
@endforeach
