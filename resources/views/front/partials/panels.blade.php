</div>
<div class="aux-hidden-blocks">
  <section id="offmenu" class="aux-offcanvas-menu aux-pin-left" >
    <div class="aux-panel-close">
      <div class="aux-close aux-cross-symbol aux-thick-medium"></div>
    </div>
    <div class="offcanvas-header">
    </div>
    <div class="offcanvas-content">
    </div>
    <div class="offcanvas-footer">
    </div>
  </section>
  <section id="offcart" class="aux-offcanvas-menu aux-offcanvas-cart aux-pin-left" >
    <div class="aux-panel-close">
      <div class="aux-close aux-cross-symbol aux-thick-medium"></div>
    </div>
    <div class="offcanvas-header">
</div>
    <div class="aux-cart-wrapper aux-elegant-cart aux-offcart-content">
    </div>
  </section>
  <section id="fs-menu-search" class="aux-fs-popup  aux-fs-menu-layout-center aux-indicator">
    <div class="aux-panel-close">
      <div class="aux-close aux-cross-symbol aux-thick-medium"></div>
    </div>
    <div class="aux-fs-menu">
    </div>
    <div class="aux-fs-search">
      <div  class="aux-search-section ">
        <div  class="aux-search-form ">
          <form action="{{ lurl('search') }}" method="get" >
            <div class="aux-search-input-form">
              <input type="text" class="aux-search-field"  placeholder="{{ __('site.type_here') }}" name="s" autocomplete="off" />
            </div>
            <input type="submit" class="aux-black aux-search-submit aux-uppercase" value="{{ __('site.search') }}" >
          </form>
        </div>
      </div>
    </div>
  </section>
  <section id="fs-search" class="aux-fs-popup aux-search-overlay  has-ajax-form">
    <div class="aux-panel-close">
      <div class="aux-close aux-cross-symbol aux-thick-medium"></div>
    </div>
    <div class="aux-search-field">
      <div  class="aux-search-section aux-404-search">
        <div  class="aux-search-form aux-iconic-search">
          <form action="{{ lurl('search') }}" method="get" >
            <div class="aux-search-input-form">
              <input type="text" class="aux-search-field"  placeholder="{{ __('site.search_placeholder') }}" name="s" autocomplete="off" />
            </div>
            <div class="aux-submit-icon-container auxicon-search-4 ">
              <input type="submit" class="aux-iconic-search-submit" value="{{ __('site.search') }}" >
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <div class="aux-scroll-top"></div>
</div>
<div class="aux-goto-top-btn aux-align-btn-right" data-animate-scroll="1"><div class="aux-hover-slide aux-arrow-nav aux-round aux-outline">    <span class="aux-overlay"></span>    <span class="aux-svg-arrow aux-h-small-up"></span>    <span class="aux-hover-arrow aux-svg-arrow aux-h-small-up aux-white"></span></div></div>
