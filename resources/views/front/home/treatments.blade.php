@php
  $cols = [['553f1ae', '28a91f8', 'au58a8a4fb', 600], ['c0fddb3', '32ae34a', 'au6709d5be', 800], ['61dccaa', '5d16989', 'au25c799cf', 1000]];
  $treatments = \App\Models\Treatment::active()->ordered()->get();
@endphp
<section class="elementor-section elementor-top-section elementor-element elementor-element-98beda3 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="98beda3" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
<div class="elementor-background-overlay"></div>
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-3a95fa2" data-id="3a95fa2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element dt-section-heading elementor-element-b086d9e elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="b086d9e" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h3 class="aux-modern-heading-primary">{{ tsetting('home_treatments_title', 'العلاجات') }}</h3><div class="aux-modern-heading-divider"></div></div>
</section>		</div>
</div>
@foreach ($treatments->chunk(3) as $row)
<section class="elementor-section elementor-inner-section elementor-element elementor-element-16eca16 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="16eca16" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
@foreach ($row->values() as $i => $item)
@php([$colId, $widgetId, $parent, $delay] = $cols[$i % 3])
<div class="aux-parallax-section dt-card-treatment elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-{{ $colId }}" data-id="{{ $colId }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-{{ $widgetId }} elementor-invisible elementor-widget elementor-widget-aux_text" data-id="{{ $widgetId }}" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;,&quot;_animation_delay&quot;:{{ $delay }}}" data-widget_type="aux_text.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-text aux-parent-{{ $parent }}">        <div class="aux-widget-advanced-text aux-wrap-style-simple aux-ico-pos-top aux-text-center aux-text-resp- aux-text-color-dark aux-text-widget-bg-center  " >
<div class="aux-text-widget-header "  >
<div class="aux-ico-box aux-ico-large aux-img-box aux-ico-shape-default aux-ico-clear ">
@if ($item->icon)
@php($isz = \App\Support\Seo::imageSize($item->icon) ?: [99, 82])
<img loading="lazy" decoding="async" alt="{{ $item->title }}" class="aux-attachment aux-featured-image aux-preload aux-has-preview" data-original-w="{{ $isz[0] }}" data-ratio="{{ round($isz[0] / max($isz[1], 1), 2) }}" data-src="{{ media_img($item->icon) }}" height="{{ $isz[1] }}" src="{{ media_img($item->icon_hover ?: $item->icon) }}" width="{{ $isz[0] }}">
@endif
</div>
</div>
<div class="aux-text-inner aux-text-widget-content">
<h4 class="col-title">{{ $item->title }}</h4>
<div class="widget-content">
<p>{{ $item->description }}</p>                </div>
</div>
</div>
<div class="aux-text-widget-footer">
<div class="aux-border-shape-none ">
</div>
</div>
</section>		</div>
</div>
</div>
</div>
@endforeach
</div>
</section>
@endforeach
<section class="elementor-section elementor-inner-section elementor-element elementor-element-2a609f7 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="2a609f7" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-a9a72e0" data-id="a9a72e0" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-852fcdc elementor-shape-circle e-grid-align-right elementor-grid-0 elementor-widget elementor-widget-social-icons" data-id="852fcdc" data-element_type="widget" data-widget_type="social-icons.default">
<div class="elementor-widget-container">
@include('front.partials.social-icons', ['links' => \App\Support\SiteData::socials('in_treatments'), 'facebook' => 'facebook', 'repeaters' => ['2526108', '998dea7', '39f67f2', '1c56a71', '13596cc', '46abf7f']])
</div>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</section>
