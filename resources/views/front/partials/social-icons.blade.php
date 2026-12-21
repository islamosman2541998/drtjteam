{{-- Elementor social icons widget. $links, $repeaters (per-section repeater ids, cycled), $animation, $facebook ('facebook-f' or 'facebook') --}}
@php($repeaters = $repeaters ?? [])
<div class="elementor-social-icons-wrapper elementor-grid">
@foreach ($links as $i => $link)
@php($icon = $link->icon === 'fab fa-facebook-f' && ($facebook ?? 'facebook-f') === 'facebook' ? 'fab fa-facebook' : $link->icon)
@php($slug = preg_replace('/^(fab|fas|far)\s+fa-|^auxicon\s+/', '', $icon))
  <span class="elementor-grid-item">
    <a class="elementor-icon elementor-social-icon elementor-social-icon-{{ $slug }}{{ !empty($animation) ? ' elementor-animation-'.$animation : '' }}{{ $repeaters ? ' elementor-repeater-item-'.$repeaters[$i % count($repeaters)] : '' }}" href="{{ $link->url }}" target="_blank" rel="noopener" data-track="{{ in_array($link->platform, ['phone', 'whatsapp', 'email']) ? 'contact' : 'social' }}">
      <span class="elementor-screen-only">{{ ucfirst($slug) }}</span>
      <i class="{{ $icon }}"></i>
    </a>
  </span>
@endforeach
</div>
