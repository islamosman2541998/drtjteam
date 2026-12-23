{{-- Booking / contact section shared by the home and contact pages. $ids holds the page's Elementor element ids. --}}
@php
  $clinics = \App\Support\SiteData::clinics();
  $hospitals = $clinics->where('type', 'hospital')->values();
  $hotlines = $clinics->where('type', 'hotline')->values();
  $colClass = [1 => 100, 2 => 50, 3 => 33, 4 => 25][min($hospitals->count() + 1, 4)] ?? 20;
  $phone = setting('contact_phone', '0558115585');
  $anim = fn ($type, $delay) => 'data-settings="{&quot;_animation&quot;:&quot;'.$type.'&quot;,&quot;_animation_delay&quot;:'.$delay.'}"';
@endphp
@php($hotlineBlock = function () use ($hotlines, $ids, $anim) {
  return view('front.partials.booking-hotline', compact('hotlines', 'ids', 'anim'))->render();
})
<section id="booking" class="elementor-section elementor-top-section elementor-element elementor-element-{{ $ids['section'] }} elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="{{ $ids['section'] }}" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;shape_divider_top&quot;:&quot;triangle-asymmetrical&quot;}">
<div class="elementor-background-overlay"></div>
<div class="elementor-shape elementor-shape-top" data-negative="false">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
<path class="elementor-shape-fill" d="M738,99l262-93V0H0v5.6L738,99z"/>
</svg>		</div>
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-{{ $ids['column'] }}" data-id="{{ $ids['column'] }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
@foreach ([['h1', 'booking_title', 'حجز موعد', 'fadeInUp', 500, true], ['h2', 'booking_subtitle', 'حياة جديدة مع دكتور طارق جابر', 'fadeInDown', 1500, false], ['h3', 'booking_team_text', 'للتواصل مع الفريق', 'fadeInDown', 1500, false]] as [$key, $setting, $default, $type, $delay, $divider])
<div class="elementor-element{{ $divider ? ' dt-section-heading' : '' }} elementor-element-{{ $ids[$key] }} elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="{{ $ids[$key] }}" data-element_type="widget" {!! $anim($type, $delay) !!} data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h4 class="aux-modern-heading-primary">{{ tsetting($setting, $default) }} </h4>@if ($divider)<div class="aux-modern-heading-divider"></div>@endif</div>
</section>		</div>
</div>
@endforeach
<section class="elementor-section elementor-inner-section elementor-element elementor-element-{{ $ids['inner'] }} elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="{{ $ids['inner'] }}" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section dt-card-form elementor-column elementor-col-{{ $colClass }} elementor-inner-column elementor-element elementor-element-{{ $ids['col1'] }}" data-id="{{ $ids['col1'] }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
@if (setting('booking_form_enabled', true))
<div class="elementor-element elementor-element-{{ $ids['form'] }} elementor-invisible elementor-widget elementor-widget-aux_contact_form" data-id="{{ $ids['form'] }}" data-element_type="widget" {!! $anim('bounceIn', 900) !!} data-widget_type="aux_contact_form.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-contact-form aux-parent-{{ $ids['formParent'] }}">            <div class="aux-col-wrapper aux-no-gutter">
<div class="wpcf7 no-js" id="{{ $ids['wpcf7'] }}" lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
@include('front.partials.booking-form')</div>
</div>
</section>		</div>
</div>
@endif
<div class="elementor-element elementor-element-{{ $ids['phone'] }} elementor-invisible elementor-widget elementor-widget-aux_text" data-id="{{ $ids['phone'] }}" data-element_type="widget" {!! $anim('fadeInDown', 700) !!} data-widget_type="aux_text.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-text aux-parent-{{ $ids['phoneParent'] }}">        <div class="aux-widget-advanced-text aux-wrap-style-simple aux-ico-pos-left aux-text-center aux-text-resp- aux-text-color-dark aux-text-widget-bg-center aux-text-no-content aux-text-padding-fix " >
<div class="aux-text-widget-header "  >
<div class="aux-ico-box aux-ico-large aux-ico-shape-circle aux-ico-clear ">
<span class="aux-ico fas fa-phone" > </span>
</div>
</div>
<div class="aux-text-inner aux-text-widget-content">
<h4 class="col-title"><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" data-track="contact">{{ tsetting('booking_phone_label', 'عبر الهاتف') }}  : {{ $phone }}</a></h4>
</div>
</div>
<div class="aux-text-widget-footer">
<div class="aux-border-shape-none ">
</div>
</div>
</section>		</div>
</div>
<div class="elementor-element elementor-element-{{ $ids['socials'] }} elementor-shape-square elementor-grid-0 e-grid-align-center elementor-invisible elementor-widget elementor-widget-social-icons" data-id="{{ $ids['socials'] }}" data-element_type="widget" {!! $anim('fadeInUp', 700) !!} data-widget_type="social-icons.default">
<div class="elementor-widget-container">
@include('front.partials.social-icons', ['links' => \App\Support\SiteData::socials('in_booking')->take($ids['socialsLimit'] ?? 99), 'facebook' => 'facebook', 'animation' => 'shrink', 'repeaters' => ['3714896', 'b3f998a', 'ca098c1', 'de5cd70', 'd3749d0', 'e3556ea']])
</div>
</div>
@if ($hospitals->isEmpty()){!! $hotlineBlock() !!}@endif
</div>
</div>
@foreach ($hospitals as $i => $clinic)
@php($c = $ids['clinics'][min($i, count($ids['clinics']) - 1)])
<div class="aux-parallax-section dt-card-clinic elementor-column elementor-col-{{ $colClass }} elementor-inner-column elementor-element elementor-element-{{ $c[0] }}" data-id="{{ $c[0] }}" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-{{ $c[1] }} elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="{{ $c[1] }}" data-element_type="widget" {!! $anim('fadeInDown', 1500) !!} data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h4 class="aux-modern-heading-primary">{{ $clinic->name }}  </h4></div>
</section>		</div>
</div>
@if ($clinic->map_url)
<div class="elementor-element elementor-element-{{ $c[2] }} elementor-shape-square elementor-grid-0 e-grid-align-center elementor-invisible elementor-widget elementor-widget-social-icons" data-id="{{ $c[2] }}" data-element_type="widget" {!! $anim('fadeInUp', 700) !!} data-widget_type="social-icons.default">
<div class="elementor-widget-container">
<div class="elementor-social-icons-wrapper elementor-grid">
<span class="elementor-grid-item">
<a class="elementor-icon elementor-social-icon elementor-social-icon-auxicon-location elementor-animation-shrink elementor-repeater-item-6c84725" href="{{ $clinic->map_url }}" target="_blank" rel="noopener">
<span class="elementor-screen-only">{{ __('site.location') }}</span>
<i class="auxicon auxicon-location"></i>					</a>
</span>
</div>
</div>
</div>
@endif
@if ($clinic->day || $clinic->hours)
<div class="elementor-element elementor-element-{{ $c[3] }} elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="{{ $c[3] }}" data-element_type="widget" {!! $anim('fadeInDown', 1500) !!} data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h4 class="aux-modern-heading-primary">{{ $clinic->day }}</h4><div class="aux-modern-heading-description"><p>{{ $clinic->hours }}</p></div></div>
</section>		</div>
</div>
@endif
@if ($clinic->app_url)
<div class="elementor-element elementor-element-{{ $c[4] }} elementor-invisible elementor-widget elementor-widget-aux_text" data-id="{{ $c[4] }}" data-element_type="widget" {!! $anim('fadeInDown', 700) !!} data-widget_type="aux_text.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-text aux-parent-{{ $c[5] }}">        <div class="aux-widget-advanced-text aux-wrap-style-simple aux-ico-pos-top aux-text-center aux-text-resp- aux-text-color-dark aux-text-widget-bg-center aux-text-no-content " >
<div class="aux-text-widget-header "  >
<div class="aux-ico-box aux-ico-large aux-ico-shape-circle aux-ico-clear ">
<span class="aux-ico fab fa-app-store" > </span>
</div>
</div>
<div class="aux-text-inner aux-text-widget-content">
<a  href="{{ $clinic->app_url }}" target="_blank" rel="noopener" class="aux-button aux-medium aux-black aux-round aux-outline" ><span class="aux-overlay"></span><span class="aux-text"> {{ $clinic->app_label ?: __('site.via_app') }}</span></a>            </div>
</div>
<div class="aux-text-widget-footer">
<div class="aux-border-shape-none ">
</div>
</div>
</section>		</div>
</div>
@endif
@if ($clinic->phone)
<div class="elementor-element elementor-element-{{ $c[6] }} elementor-invisible elementor-widget elementor-widget-aux_text" data-id="{{ $c[6] }}" data-element_type="widget" {!! $anim('fadeInDown', 700) !!} data-widget_type="aux_text.default">
<div class="elementor-widget-container">
<section class="widget-container aux-widget-text aux-parent-{{ $c[7] }}">        <div class="aux-widget-advanced-text aux-wrap-style-simple aux-ico-pos-top aux-text-center aux-text-resp- aux-text-color-dark aux-text-widget-bg-center aux-text-no-content " >
<div class="aux-text-widget-header "  >
<div class="aux-ico-box aux-ico-large aux-ico-shape-circle aux-ico-clear ">
<span class="aux-ico fas fa-phone" > </span>
</div>
</div>
<div class="aux-text-inner aux-text-widget-content">
<h4 class="col-title"><a href="tel:{{ preg_replace('/\s+/', '', $clinic->phone) }}" data-track="contact">{{ $clinic->phone }}</a></h4>
<h5 class="col-subtitle">{{ $clinic->phone_label }}</h5>
</div>
</div>
<div class="aux-text-widget-footer">
<div class="aux-border-shape-none ">
</div>
</div>
</section>		</div>
</div>
@endif
@if ($loop->last){!! $hotlineBlock() !!}@endif
</div>
</div>
@endforeach
</div>
</section>
</div>
</div>
</div>
</section>
