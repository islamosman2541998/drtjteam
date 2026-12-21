@foreach ($hotlines as $hotline)
<div class="elementor-element elementor-element-{{ $ids['spacer'] }} elementor-widget elementor-widget-spacer" data-id="{{ $ids['spacer'] }}" data-element_type="widget" data-widget_type="spacer.default">
<div class="elementor-widget-container">
<link rel="stylesheet" href="{{ asset('assets/css/blocks/widget-08e9eaef.css') }}">
<div class="elementor-spacer">
<div class="elementor-spacer-inner"></div>
</div>
</div>
</div>
<div class="elementor-element elementor-element-{{ $ids['ngHeading'] }} elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="{{ $ids['ngHeading'] }}" data-element_type="widget" {!! $anim('fadeInDown', 1500) !!} data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><{{ $ids['ngTag'] ?? 'h4' }} class="aux-modern-heading-primary">{{ $hotline->name }}</{{ $ids['ngTag'] ?? 'h4' }}>@if ($hotline->note)<div class="aux-modern-heading-description"><p>{!! nl2br(e($hotline->note)) !!}</p></div>@endif</div>
</section>		</div>
</div>
@if ($hotline->phone)
<div class="elementor-element elementor-element-{{ $ids['ngPhone'] }} elementor-invisible elementor-widget elementor-widget-aux_text" data-id="{{ $ids['ngPhone'] }}" data-element_type="widget" {!! $anim('fadeInDown', 700) !!} data-widget_type="aux_text.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-text aux-parent-{{ $ids['ngParent'] }}">        <div class="aux-widget-advanced-text aux-wrap-style-simple aux-ico-pos-left aux-text-center aux-text-resp- aux-text-color-dark aux-text-widget-bg-center aux-text-no-content aux-text-padding-fix " >
<div class="aux-text-widget-header "  >
<div class="aux-ico-box aux-ico-large aux-ico-shape-circle aux-ico-clear ">
<span class="aux-ico fas fa-phone" > </span>
</div>
</div>
<div class="aux-text-inner aux-text-widget-content">
<h4 class="col-title"><a href="tel:{{ preg_replace('/\s+/', '', $hotline->phone) }}" data-track="contact">{{ $hotline->phone_label }}  : {{ $hotline->phone }}</a></h4>
</div>
</div>
<div class="aux-text-widget-footer">
<div class="aux-border-shape-none ">
</div>
</div>
</section>		</div>
</div>
@endif
@endforeach
