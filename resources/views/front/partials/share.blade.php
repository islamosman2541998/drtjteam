@php($u = rawurlencode($url))
@php($t = rawurlencode($title))
<div class="dt-share dt-share--pop" aria-label="{{ __('site.share') }}">
  <span class="dt-share__label">{{ __('site.share') }}:</span>
  <a class="dt-share__btn dt-share__btn--wa" href="https://wa.me/?text={{ $t }}%20{{ $u }}" target="_blank" rel="noopener" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
  <a class="dt-share__btn dt-share__btn--fb" href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener" title="Facebook"><i class="fab fa-facebook-f"></i></a>
  <a class="dt-share__btn dt-share__btn--x" href="https://twitter.com/intent/tweet?url={{ $u }}&amp;text={{ $t }}" target="_blank" rel="noopener" title="X"><i class="fab fa-twitter"></i></a>
  <a class="dt-share__btn dt-share__btn--tg" href="https://t.me/share/url?url={{ $u }}&amp;text={{ $t }}" target="_blank" rel="noopener" title="Telegram"><i class="fab fa-telegram-plane"></i></a>
  <a class="dt-share__btn dt-share__btn--in" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $u }}" target="_blank" rel="noopener" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
  <button type="button" class="dt-share__btn dt-share__btn--copy" data-copy="{{ $url }}" title="{{ __('site.copy_link') }}"><i class="fas fa-link"></i></button>
</div>
