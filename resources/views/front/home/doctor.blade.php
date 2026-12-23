@php($doctorImage = media_img(setting('doctor_image'), 'assets/media/2022/08/image.png'))
<section class="elementor-section elementor-top-section elementor-element elementor-element-0899fbd elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="0899fbd" data-element_type="section">
  <div class="elementor-container elementor-column-gap-default">
    <div class="aux-parallax-section elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-94f4ef2" data-id="94f4ef2" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
      <div class="elementor-widget-wrap elementor-element-populated">
        <div class="elementor-element elementor-element-e9b16ed elementor-widget elementor-widget-spacer" data-id="e9b16ed" data-element_type="widget" data-widget_type="spacer.default">
          <div class="elementor-widget-container">
            <link rel="stylesheet" href="{{ asset('assets/css/blocks/widget-08e9eaef.css') }}">		<div class="elementor-spacer">
              <div class="elementor-spacer-inner"></div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-e88b8b9 elementor-invisible elementor-widget elementor-widget-aux_image" data-id="e88b8b9" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:600}" data-widget_type="aux_image.default">
          <div class="elementor-widget-container">
            <section class="widget-container aux-widget-image aux-alignnone aux-parent-au720c5b55">
              <div class="aux-media-hint-frame ">
                <div class="aux-media-image " >
                  <img fetchpriority="high" decoding="async" alt="{{ tsetting('doctor_name') }}" class="aux-attachment aux-featured-image aux-attachment-id-96 aux-preload aux-has-preview" data-original-w="349" data-ratio="0.86" data-src="{{ $doctorImage }}" height="407" src="{{ setting('doctor_image') ? $doctorImage : asset('assets/media/2022/08/image-40x47.png') }}" width="349">
                </div>
              </div>
            </section>		</div>
        </div>
        <div class="elementor-element elementor-element-8847107 elementor-shape-square elementor-grid-0 e-grid-align-center elementor-invisible elementor-widget elementor-widget-social-icons" data-id="8847107" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:700}" data-widget_type="social-icons.default">
          <div class="elementor-widget-container">
            @include('front.partials.social-icons', ['links' => \App\Support\SiteData::socials('in_doctor'), 'animation' => 'shrink', 'repeaters' => ['d9059b1', '44a74e2', '3714896', 'b3f998a', 'ca098c1']])
          </div>
        </div>
        <div class="elementor-element elementor-element-8cec632 elementor-widget elementor-widget-spacer" data-id="8cec632" data-element_type="widget" data-widget_type="spacer.default">
          <div class="elementor-widget-container">
            <div class="elementor-spacer">
              <div class="elementor-spacer-inner"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="aux-parallax-section elementor-column elementor-col-66 elementor-top-column elementor-element elementor-element-dcb763c" data-id="dcb763c" data-element_type="column">
      <div class="elementor-widget-wrap elementor-element-populated">
        <div class="elementor-element elementor-element-a08e7ae elementor-widget elementor-widget-spacer" data-id="a08e7ae" data-element_type="widget" data-widget_type="spacer.default">
          <div class="elementor-widget-container">
            <div class="elementor-spacer">
              <div class="elementor-spacer-inner"></div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-8a6ebe1 elementor-invisible elementor-widget elementor-widget-aux_modern_heading" data-id="8a6ebe1" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInLeft&quot;,&quot;_animation_delay&quot;:700}" data-widget_type="aux_modern_heading.default">
          <div class="elementor-widget-container">
            <section class="aux-widget-modern-heading">
              <div class="aux-widget-inner"><h2 class="aux-modern-heading-primary">{{ tsetting('doctor_name', 'د. طارق جابر') }}</h2><div class="aux-modern-heading-divider"></div><div class="aux-modern-heading-description"><p>{!! tsetting('doctor_bio') !!}</p></div></div>
            </section>		</div>
        </div>
        @if (setting('doctor_button_enabled', true))
        <div class="elementor-element elementor-element-63363ed elementor-invisible elementor-widget elementor-widget-aux_button" data-id="63363ed" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;bounceIn&quot;,&quot;_animation_delay&quot;:1000}" data-widget_type="aux_button.default">
          <div class="elementor-widget-container">
            <a  href="{{ lurl(setting('doctor_button_url', 'about-us')) }}" target="_self"   class="aux-button aux-medium aux-emerald aux-round aux-none aux-uppercase" ><span class="aux-overlay"></span><span class="aux-text">{{ tsetting('doctor_button_text', 'المزيد') }}</span></a>		</div>
        </div>
        @endif
      </div>
    </div>
  </div>
</section>
