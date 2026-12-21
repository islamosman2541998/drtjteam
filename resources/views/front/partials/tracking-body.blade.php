@if (tracking_active() && setting('gtm_enabled') && setting('gtm_id'))
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ setting('gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
@if (tracking_active() && setting('meta_pixel_enabled') && setting('meta_pixel_id'))
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id={{ setting('meta_pixel_id') }}&ev=PageView&noscript=1"></noscript>
@endif
@if (tracking_active() && setting('custom_body_enabled') && setting('custom_body_code'))
{!! setting('custom_body_code') !!}
@endif
