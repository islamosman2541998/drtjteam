@php($on = fn ($k) => tracking_active() && setting($k.'_enabled') && setting($k.'_id'))
@if ($on('gtm'))
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json(setting('gtm_id')));</script>
@endif
@if ($on('ga4') || $on('gads'))
<!-- Google tag (GA4 / Google Ads) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $on('ga4') ? setting('ga4_id') : setting('gads_id') }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());
@if ($on('ga4'))gtag('config',@json(setting('ga4_id')));@endif
@if ($on('gads'))gtag('config',@json(setting('gads_id')));@endif
</script>
@endif
@if ($on('meta_pixel'))
<!-- Meta Pixel -->
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init',@json(setting('meta_pixel_id')));fbq('track','PageView');</script>
@endif
@if ($on('snap_pixel'))
<!-- Snap Pixel -->
<script>(function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function(){a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};a.queue=[];var s='script';var r=t.createElement(s);r.async=!0;r.src=n;var u=t.getElementsByTagName(s)[0];u.parentNode.insertBefore(r,u);})(window,document,'https://sc-static.net/scevent.min.js');snaptr('init',@json(setting('snap_pixel_id')),{});snaptr('track','PAGE_VIEW');</script>
@endif
@if ($on('tiktok_pixel'))
<!-- TikTok Pixel -->
<script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load(@json(setting('tiktok_pixel_id')));ttq.page();}(window,document,'ttq');</script>
@endif
@if ($on('x_pixel'))
<!-- X (Twitter) Pixel -->
<script>!function(e,t,n,s,u,a){e.twq||(s=e.twq=function(){s.exe?s.exe.apply(s,arguments):s.queue.push(arguments);},s.version='1.1',s.queue=[],u=t.createElement(n),u.async=!0,u.src='https://static.ads-twitter.com/uwt.js',a=t.getElementsByTagName(n)[0],a.parentNode.insertBefore(u,a))}(window,document,'script');twq('config',@json(setting('x_pixel_id')));</script>
@endif
@if ($on('linkedin'))
<!-- LinkedIn Insight -->
<script>_linkedin_partner_id=@json(setting('linkedin_id'));window._linkedin_data_partner_ids=window._linkedin_data_partner_ids||[];window._linkedin_data_partner_ids.push(_linkedin_partner_id);(function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}var s=document.getElementsByTagName("script")[0];var b=document.createElement("script");b.type="text/javascript";b.async=true;b.src="https://snap.licdn.com/li.lms-analytics/insight.min.js";s.parentNode.insertBefore(b,s);})(window.lintrk);</script>
@endif
@if ($on('clarity'))
<!-- Microsoft Clarity -->
<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script",@json(setting('clarity_id')));</script>
@endif
{{-- One function for conversion events; site.js calls dtTrack('lead') and dtTrack('contact'). --}}
<script>window.dtTrack=function(type,data){data=data||{};try{
@if ($on('gtm'))window.dataLayer&&dataLayer.push(Object.assign({event:type==='lead'?'generate_lead':'contact_click'},data));@endif
@if ($on('ga4'))window.gtag&&gtag('event',type==='lead'?'generate_lead':'contact',data);@endif
@if ($on('gads') && setting('gads_label'))if(type==='lead'&&window.gtag)gtag('event','conversion',{send_to:@json(setting('gads_id').'/'.setting('gads_label'))});@endif
@if ($on('meta_pixel'))window.fbq&&fbq('track',type==='lead'?'Lead':'Contact');@endif
@if ($on('snap_pixel'))window.snaptr&&snaptr('track',type==='lead'?'SIGN_UP':'CUSTOM_EVENT_1');@endif
@if ($on('tiktok_pixel'))window.ttq&&ttq.track(type==='lead'?'SubmitForm':'Contact');@endif
@if ($on('x_pixel') && setting('x_lead_event_id'))if(type==='lead'&&window.twq)twq('event',@json(setting('x_lead_event_id')),{});@endif
@if ($on('linkedin') && setting('linkedin_conversion_id'))if(type==='lead'&&window.lintrk)lintrk('track',{conversion_id:@json((int) setting('linkedin_conversion_id'))});@endif
}catch(e){}};</script>
@if (tracking_active() && setting('custom_head_enabled') && setting('custom_head_code'))
{!! setting('custom_head_code') !!}
@endif
