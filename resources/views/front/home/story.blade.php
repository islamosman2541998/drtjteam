<section class="elementor-section elementor-top-section elementor-element elementor-element-2450345 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="2450345" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
  <div class="elementor-container elementor-column-gap-default">
    <div class="aux-parallax-section elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-cc045a6" data-id="cc045a6" data-element_type="column">
      <div class="elementor-widget-wrap elementor-element-populated">
        <div class="elementor-element elementor-element-bac8398 elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="bac8398" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:700}" data-widget_type="aux_modern_heading.default">
          <div class="elementor-widget-container">
            <section class="aux-widget-modern-heading">
              <div class="aux-widget-inner"><h3 class="aux-modern-heading-primary">{{ tsetting('story_title', 'قصة عبدالله') }} </h3><div class="aux-modern-heading-divider"></div></div>
            </section>		</div>
        </div>
        <div class="elementor-element elementor-element-79d7a0e elementor-position-right elementor-vertical-align-middle elementor-widget elementor-widget-image-box" data-id="79d7a0e" data-element_type="widget" data-widget_type="image-box.default">
          <div class="elementor-widget-container">
            <link rel="stylesheet" href="{{ asset('assets/css/blocks/widget-03d170a9.css') }}"><div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><img loading="lazy" decoding="async" alt="{{ tsetting('story_title', 'قصة عبدالله') }}" class="attachment-medium_large size-medium_large wp-image-261" height="668" src="{{ media(setting('story_image'), 'assets/media/2022/10/Untitled-768x668.png') }}" width="768"></figure><div class="elementor-image-box-content"><p class="elementor-image-box-description">{{ tsetting('story_text') }} </p></div></div>		</div>
        </div>
        <div class="elementor-element elementor-element-3328f00 elementor-invisible elementor-widget elementor-widget-aux_button" data-id="3328f00" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;zoomIn&quot;,&quot;_animation_delay&quot;:1200}" data-widget_type="aux_button.default">
          <div class="elementor-widget-container">
            <a  href="{{ lurl(setting('story_url', 'abdallah-story')) }}" target="_self"   class="aux-button aux-large aux-emerald aux-curve aux-outline aux-uppercase" ><span class="aux-overlay"></span><span class="aux-text">{{ __('site.more') }}</span></a>		</div>
        </div>
      </div>
    </div>
  </div>
</section>
