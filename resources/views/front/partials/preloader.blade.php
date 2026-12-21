@if (setting('preloader_enabled', true))
<style>:root{--dt-pre-bg:{{ setting('preloader_bg', '#ffffff') }};--dt-pre-accent:{{ setting('preloader_accent', '#1aa439') }};--dt-pre-dark:{{ setting('preloader_dark', '#162e38') }}}</style>
<div id="pagePreloadProgressbar" class="aux-no-js aux-progressbar-top dt-beam"></div>
<div id="pagePreloadLoading" class="aux-page-loading dt-preloader" role="status" aria-label="{{ __('site.loading') }}">
  <div class="dt-preloader__inner">
    <span class="dt-preloader__ring" aria-hidden="true"></span>
    <span class="dt-preloader__ring dt-preloader__ring--slow" aria-hidden="true"></span>
    <img class="dt-preloader__logo" src="{{ media(setting('preloader_logo'), 'assets/media/2022/08/logo.png') }}" alt="" width="160" height="47">
  </div>
  @if ($loadingText = tsetting('preloader_text'))
    <p class="dt-preloader__text">{{ $loadingText }}</p>
  @endif
</div>
<script>setTimeout(function(){document.body.classList.add('aux-page-preload-done');var l=document.getElementById('pagePreloadLoading');if(l)l.style.display='none';},{{ (int) setting('preloader_max_seconds', 6) * 1000 }});</script>
@endif
<div id="inner-body">
