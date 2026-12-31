@php($a = fn ($p) => asset('assets/'.$p))
<script id="jquery-core-js" src="{{ asset('assets/vendor/core/jquery/jquery.min.js') }}"></script>
<script id="jquery-migrate-js" src="{{ asset('assets/vendor/core/jquery/jquery-migrate.min.js') }}"></script>
<script id="auxin-modernizr-js" src="{{ asset('assets/theme/js/solo/modernizr-custom.min.js') }}"></script>
<script id="imagesloaded-js" src="{{ $a('vendor/core/imagesloaded.min.js') }}"></script>
<script id="masonry-js" src="{{ $a('vendor/core/masonry.min.js') }}"></script>
<script id="auxin-plugins-js" src="{{ $a('theme/js/plugins.min.js') }}"></script>
<script id="auxin-scripts-js" src="{{ $a('theme/js/scripts.min.js') }}"></script>
<script id="auxin-elementor-widgets-js" src="{{ $a('vendor/widgets/js/elementor/widgets.js') }}"></script>
<script id="auxin-elements-plugins-js" src="{{ $a('vendor/elements/js/plugins.min.js') }}"></script>
<script id="auxin-elements-scripts-js" src="{{ $a('vendor/elements/js/scripts.js') }}"></script>
<script id="auxin-custom-js-js" src="{{ $a('theme/custom.js') }}"></script>
<script id="elementor-webpack-runtime-js" src="{{ $a('vendor/elementor/js/webpack.runtime.min.js') }}"></script>
<script id="elementor-frontend-modules-js" src="{{ $a('vendor/elementor/js/frontend-modules.min.js') }}"></script>
<script id="elementor-waypoints-js" src="{{ $a('vendor/elementor/lib/waypoints/waypoints.min.js') }}"></script>
<script id="jquery-ui-core-js-before">jQuery.uiBackCompat = true;</script>
<script id="jquery-ui-core-js" src="{{ $a('vendor/core/jquery/ui/core.min.js') }}"></script>
<script id="elementor-frontend-js-before">var elementorFrontendConfig = {!! \App\Support\Theme::elementorConfig($elementorId ?? null, $elementorTitle ?? null) !!};</script>
<script id="elementor-frontend-js" src="{{ $a('vendor/elementor/js/frontend.min.js') }}"></script>
<script id="underscore-js" src="{{ $a('vendor/core/underscore.min.js') }}"></script>
@if (!empty($book))<script src="{{ $a('vendor/flipbook/js/dflip.min.js') }}"></script>@endif
@if (!empty($embed))<script src="{{ $a('vendor/core/wp-embed.min.js') }}"></script>@endif
<script>window.siteConfig = {!! json_encode([
    'locale' => app()->getLocale(),
    'bookingUrl' => lurl('booking', null, false),
    'texts' => [
        'sent' => __('site.booking_sent'),
        'error' => __('site.form_error'),
        'commentSent' => __('site.comment_sent'),
        'copied' => __('site.link_copied'),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};</script>
