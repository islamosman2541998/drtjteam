<div class="pp-demo" style="--pp-bg:{{ setting('preloader_bg', '#ffffff') }};--pp-accent:{{ setting('preloader_accent', '#1aa439') }};--pp-dark:{{ setting('preloader_dark', '#162e38') }}">
  <div class="pp-beam"></div>
  <div class="pp-inner">
    <span class="pp-ring"></span>
    <span class="pp-ring pp-ring--slow"></span>
    <img class="pp-logo" src="{{ media(setting('preloader_logo'), 'assets/media/2022/08/logo.png') }}" alt="" data-pp-logo>
  </div>
  <p class="pp-text" data-pp-text>{{ tsetting('preloader_text') }}</p>
</div>
