<aside class="aux-sidebar aux-sidebar-primary">
  <div class="sidebar-inner">
    <div class="sidebar-content">
      <div class="aux-widget-area"><section id="search-2" class=" aux-open widget-container widget_search"><h3 class="widget-title">{{ __('site.search') }}</h3>  <form method="get" id="searchform" class="searchform" action="{{ lurl('search') }}">
            <input type="text" class="field" name="s" id="s" placeholder="{{ __('site.search_here') }}" value="{{ request('s') }}" />
            <input type="submit" class="submit" name="submit" id="searchsubmit" value="{{ __('site.search') }}" />
          </form>
        </section></div>
      <div class="aux-widget-area">
        @if (setting('sidebar_text_enabled', true) && ($sidebarText = tsetting('sidebar_text')))
        <section id="text-10" class=" aux-open widget-container widget_text "><h3 class="widget-title">{{ tsetting('sidebar_text_title', 'Find Us') }}</h3>			<div class="textwidget">{!! $sidebarText !!}</div>
        </section>
        @endif
        @if (setting('sidebar_calendar_enabled', true))
        @include('front.partials.calendar')
        @endif
      </div>
    </div>
  </div>
</aside>
