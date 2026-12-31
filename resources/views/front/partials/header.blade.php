<header class="aux-elementor-header" id="site-elementor-header" itemscope="itemscope" itemtype="https://schema.org/WPHeader" data-sticky-height="80"  >
  <div class="aux-wrapper">
    <div class="aux-header aux-header-elements-wrapper">
      <div data-elementor-type="header" data-elementor-id="17" class="elementor elementor-17">
        <section class="elementor-section elementor-top-section elementor-element elementor-element-54a26d6 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="54a26d6" data-element_type="section">
          <div class="elementor-container elementor-column-gap-default">
            <div class="aux-parallax-section elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-99ffd65" data-id="99ffd65" data-element_type="column">
              <div class="elementor-widget-wrap elementor-element-populated">
                <div class="elementor-element elementor-element-c49eb21 elementor-widget__width-auto elementor-widget-tablet__width-inherit elementor-widget-mobile__width-auto elementor-widget elementor-widget-aux_logo" data-id="c49eb21" data-element_type="widget" data-widget_type="aux_logo.default">
                  <div class="elementor-widget-container">
                    @include('front.partials.logo')		</div>
                </div>
              </div>
            </div>
            <div class="aux-parallax-section elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-c1f2637" data-id="c1f2637" data-element_type="column">
              <div class="elementor-widget-wrap elementor-element-populated">
                <div class="elementor-element elementor-element-9bfc292 elementor-shape-square e-grid-align-left elementor-hidden-mobile elementor-grid-0 elementor-widget elementor-widget-social-icons" data-id="9bfc292" data-element_type="widget" data-widget_type="social-icons.default">
                  <div class="elementor-widget-container">
                    <link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-0ac33f32.css">		@include('front.partials.social-icons', ['links' => \App\Support\SiteData::socials('in_header'), 'animation' => 'push', 'repeaters' => ['538b9b5', 'a3ab36d', '58ddfb3', '3fd8593']])
                  </div>
                </div>
                <div class="elementor-element elementor-element-d052931 elementor-widget-tablet__width-auto elementor-widget elementor-widget-aux_menu_box" data-id="d052931" data-element_type="widget" data-widget_type="aux_menu_box.default">
                  <div class="elementor-widget-container">
                    <div class="aux-elementor-header-menu aux-nav-menu-element aux-nav-menu-element-d052931"><div class="aux-burger-box" data-target-panel="overlay" data-target-content=".elementor-element-d052931 .aux-master-menu"><div class="aux-burger aux-lite-small"><span class="mid-line"></span></div></div>
                      <nav id="master-menu-elementor-d052931" class="menu-header-primary-menu-container">
                        <ul id="menu-header-primary-menu" class="aux-master-menu aux-no-js aux-skin-classic aux-horizontal" data-type="horizontal"  data-switch-type="toggle" data-switch-parent=".elementor-element-d052931 .aux-fs-popup .aux-fs-menu" data-switch-width="768"  >
@include('front.partials.menu', ['items' => \App\Support\SiteData::menu('header'), 'switcher' => true])
</ul>
                      </nav>
                      <section class="aux-fs-popup aux-fs-menu-layout-center aux-indicator dt-mnav"><div class="aux-panel-close"><div class="aux-close aux-cross-symbol aux-thick-medium"></div></div>
                      {{-- Mobile menu panel: logo on top, the links (filled in by the theme), then phone and social links --}}
                      <div class="dt-mnav__head"><a href="{{ lurl() }}"><img src="{{ media_img(setting('logo'), 'assets/media/2022/08/logo.png') }}" alt="{{ tsetting('site_name', 'دكتور طارق جابر / Dr Tariq jaber') }}" width="307" height="90" loading="lazy" decoding="async"></a></div>
                      <div class="aux-fs-menu" data-menu-title=""></div>
                      @php($mnavPhone = setting('contact_phone', '0558115585'))
                      @php($mnavSocials = \App\Support\SiteData::socials('in_header'))
                      <div class="dt-mnav__foot">
                        @if ($mnavPhone)
                        <a class="dt-mnav__phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $mnavPhone) }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span dir="ltr">{{ $mnavPhone }}</span></a>
                        @endif
                        @if ($mnavSocials->isNotEmpty())
                        <div class="dt-mnav__social">
                          @foreach ($mnavSocials as $link)
                          <a href="{{ $link->url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst(preg_replace('/^(fab|fas|far)\s+fa-|^auxicon\s+/', '', $link->icon)) }}"><i class="{{ $link->icon }}" aria-hidden="true"></i></a>
                          @endforeach
                        </div>
                        @endif
                      </div>
                    </section></div><link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-bdf9e798.css">		</div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</header>
