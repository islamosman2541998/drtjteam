<footer class="aux-elementor-footer" itemscope="itemscope" itemtype="https://schema.org/WPFooter" role="contentinfo"  >
  <div class="aux-wrapper">
    <div data-elementor-type="footer" data-elementor-id="18" class="elementor elementor-18">
      <section class="elementor-section elementor-top-section elementor-element elementor-element-333a101 dt-footer elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="333a101" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-background-overlay"></div>
        <div class="elementor-container elementor-column-gap-default">
          <div class="aux-parallax-section elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-1f2d8af4" data-id="1f2d8af4" data-element_type="column">
            <div class="elementor-widget-wrap elementor-element-populated">
              <div class="elementor-element elementor-element-5f40f80f elementor-widget elementor-widget-aux_logo" data-id="5f40f80f" data-element_type="widget" data-widget_type="aux_logo.default">
                <div class="elementor-widget-container">
                  @include('front.partials.logo', ['logoKey' => 'footer_logo'])		</div>
              </div>
              @php($footerAbout = tsetting('site_tagline'))
              @php($footerPhone = setting('contact_phone', '0558115585'))
              <div class="dt-footer-brand">
                @if ($footerAbout)<p class="dt-footer-about">{{ $footerAbout }}</p>@endif
                @if ($footerPhone)
                <a class="dt-footer-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $footerPhone) }}">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
                  <span dir="ltr">{{ $footerPhone }}</span>
                </a>
                @endif
              </div>
            </div>
          </div>
          <div class="aux-parallax-section elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-b0d7cf6" data-id="b0d7cf6" data-element_type="column">
            <div class="elementor-widget-wrap elementor-element-populated">
              <div class="elementor-element elementor-element-0a6524e elementor-widget elementor-widget-aux_menu_box" data-id="0a6524e" data-element_type="widget" data-widget_type="aux_menu_box.default">
                <div class="elementor-widget-container">
                  <h2 class="dt-footer-title">{{ __('site.footer_links') }}</h2>
                  <div class="aux-elementor-header-menu aux-nav-menu-element aux-nav-menu-element-0a6524e"><div class="aux-burger-box" data-target-panel="toggle-bar" data-target-content=".elementor-element-0a6524e .aux-master-menu"><div class="aux-burger aux-lite-small"><span class="mid-line"></span></div></div>
                    <nav id="master-menu-elementor-0a6524e" class="menu-footer-social-menu-container">
                      <ul id="menu-footer-social-menu" class="aux-master-menu aux-no-js aux-skin-classic aux-vertical" data-type="vertical"  data-switch-type="toggle" data-switch-parent=".elementor-element-0a6524e .aux-toggle-menu-bar" data-switch-width="1"  >
@include('front.partials.menu', ['items' => \App\Support\SiteData::menu('footer')])
</ul>
                    </nav>
                    <div class="aux-toggle-menu-bar"></div></div><link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-1e521313.css">		</div>
              </div>
            </div>
          </div>
          <div class="aux-parallax-section elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-04fec25" data-id="04fec25" data-element_type="column">
            <div class="elementor-widget-wrap elementor-element-populated">
              <div class="elementor-element elementor-element-1022829 elementor-widget elementor-widget-google_maps" data-id="1022829" data-element_type="widget" data-widget_type="google_maps.default">
                <div class="elementor-widget-container">
                  <link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-5893f158.css">		<div class="elementor-custom-embed">
                    @if (setting('footer_map_enabled', true))
<h2 class="dt-footer-title">{{ __('site.footer_location') }}</h2>
<iframe loading="lazy" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
src="https://maps.google.com/maps?q={{ rawurlencode(setting('map_query', 'Dr. Soliman Fakeeh Hospital')) }}&amp;t=m&amp;z={{ (int) setting('map_zoom', 10) }}&amp;output=embed&amp;iwloc=near"
title="{{ setting('map_query', 'Dr. Soliman Fakeeh Hospital') }}" aria-label="{{ setting('map_query', 'Dr. Soliman Fakeeh Hospital') }}"></iframe>
@endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="elementor-section elementor-top-section elementor-element elementor-element-f87e73f elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f87e73f" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
      <div class="elementor-container elementor-column-gap-default">
        <div class="aux-parallax-section elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-e067d38" data-id="e067d38" data-element_type="column">
          <div class="elementor-widget-wrap elementor-element-populated">
            <div class="elementor-element elementor-element-3d79eb07 elementor-widget elementor-widget-text-editor" data-id="3d79eb07" data-element_type="widget" data-widget_type="text-editor.default">
              <div class="elementor-widget-container">
                <link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-42a08608.css">				<p>{{ tsetting('copyright', 'جميع الحقوق محفوظة لموقع دكتور طارق') }}</p>						</div>
            </div>
          </div>
        </div>
        <div class="aux-parallax-section elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-534a6f3" data-id="534a6f3" data-element_type="column">
          <div class="elementor-widget-wrap elementor-element-populated">
            <div class="elementor-element elementor-element-c26f828 elementor-shape-square elementor-hidden-mobile elementor-widget__width-auto elementor-grid-0 e-grid-align-center elementor-widget elementor-widget-social-icons" data-id="c26f828" data-element_type="widget" data-widget_type="social-icons.default">
              <div class="elementor-widget-container">
                @include('front.partials.social-icons', ['links' => \App\Support\SiteData::socials('in_footer'), 'animation' => 'push', 'repeaters' => ['538b9b5', 'a3ab36d', '58ddfb3', '3fd8593']])
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
</footer>
