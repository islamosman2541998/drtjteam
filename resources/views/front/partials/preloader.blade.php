@if (setting('preloader_enabled', true))
<style>:root{--dt-pre-bg:{{ setting('preloader_bg', '#ffffff') }};--dt-pre-accent:{{ setting('preloader_accent', '#1aa439') }};--dt-pre-dark:{{ setting('preloader_dark', '#162e38') }}}</style>
<div id="pagePreloadProgressbar" class="aux-no-js aux-progressbar-top dt-beam"></div>
<div id="pagePreloadLoading" class="aux-page-loading dt-preloader" role="status" aria-label="{{ __('site.loading') }}">
  <div class="dt-preloader__inner">
    <span class="dt-preloader__ring" aria-hidden="true"></span>
    <span class="dt-preloader__ring dt-preloader__ring--slow" aria-hidden="true"></span>
    <img class="dt-preloader__logo" src="{{ media_img(setting('preloader_logo'), 'assets/media/2022/08/logo.png') }}" alt="" width="160" height="47">
  </div>
  @if ($loadingText = tsetting('preloader_text'))
    <p class="dt-preloader__text">{{ $loadingText }}</p>
  @endif
</div>
<script>
(function () {
  // Speed: the page shows as soon as its HTML is ready (not after every image, map and script),
  // and the loading screen never stays longer than 2.5 seconds whatever the dashboard says.
  var start = Date.now(),
      minMs = {{ min(1000, (int) round((float) setting('preloader_min_seconds', 0.5) * 1000)) }},
      maxMs = {{ min(2500, max(1000, (int) round((float) setting('preloader_max_seconds', 2.5) * 1000))) }},
      done = false;
  function hide() {
    if (done) return;
    done = true;
    document.body.classList.add('aux-page-preload-done');
    var l = document.getElementById('pagePreloadLoading');
    if (!l) return;
    l.classList.add('dt-preloader--done');
    setTimeout(function () { l.style.setProperty('display', 'none', 'important'); }, 900);
  }
  function ready() {
    setTimeout(hide, Math.max(0, minMs - (Date.now() - start)));
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ready);
  } else {
    ready();
  }
  setTimeout(hide, Math.max(maxMs, minMs));
})();
</script>
@endif
<div id="inner-body">
