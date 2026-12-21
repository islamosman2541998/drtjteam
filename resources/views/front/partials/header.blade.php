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
                      <section class="aux-fs-popup aux-fs-menu-layout-center aux-indicator"><div class="aux-panel-close"><div class="aux-close aux-cross-symbol aux-thick-medium"></div></div><div class="aux-fs-menu" data-menu-title=""></div></section></div><link rel="stylesheet" href="{{ asset('assets/') }}/css/blocks/widget-bdf9e798.css">		</div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</header>
