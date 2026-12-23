<section class="elementor-section elementor-top-section elementor-element elementor-element-c141779 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="c141779" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-fb87681" data-id="fb87681" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div class="elementor-element elementor-element-92163e2 elementor-widget elementor-widget-spacer" data-id="92163e2" data-element_type="widget" data-widget_type="spacer.default">
<div class="elementor-widget-container">
<div class="elementor-spacer">
<div class="elementor-spacer-inner"></div>
</div>
</div>
</div>
<div class="elementor-element dt-section-heading elementor-element-b5c85f9 elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="b5c85f9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="aux_modern_heading.default">
<div class="elementor-widget-container">
<section class="aux-widget-modern-heading">
<div class="aux-widget-inner"><h4 class="aux-modern-heading-primary">{{ tsetting('home_topics_title', 'مواضيع الطبية') }} </h4><div class="aux-modern-heading-divider"></div></div>
</section>		</div>
</div>
</div>
</div>
</div>
</section>
@include('front.partials.topics-grid', [
  'section' => 'a7e1c6b',
  'cols' => [['1c4dffc', 'd9abd0c'], ['cbc5161', 'fd7eb5d'], ['cfa327f', '7a62169'], ['e7454ca', 'b1f8e05']],
  'categories' => \App\Models\Category::active()->where('show_in_topics', true)->with('landingPage')->ordered()->get(),
])
<section class="elementor-section elementor-top-section elementor-element elementor-element-20814bd elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="20814bd" data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-38101c7" data-id="38101c7" data-element_type="column">
<div class="elementor-widget-wrap">
</div>
</div>
</div>
</section>
