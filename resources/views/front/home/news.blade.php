@php($homeNews = \App\Models\News::active()->where('show_on_home', true)->latestFirst()->take((int) setting('home_news_count', 2))->get())
@if ($homeNews->isNotEmpty())
<section class="elementor-section elementor-top-section elementor-element elementor-element-ee70e1c elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="ee70e1c" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0b4d0d2" data-id="0b4d0d2" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element dt-section-heading elementor-element-c492e06 elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="c492e06" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h4 class="aux-modern-heading-primary">{{ tsetting('home_news_title', 'الأخبار') }}</h4><div class="aux-modern-heading-divider"></div></div>
</section>		</div>
</div>
</div>
</div>
</div>
</section>
@include('front.partials.news-grid', [
  'section' => '5c975dd', 'home' => true, 'news' => $homeNews,
  'cols' => [['49c489a', '641449a', 'a4cd0ca'], ['3b34556', '4bfda13', '379a723']],
])
@endif
