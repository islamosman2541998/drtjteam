{{-- WordPress nav menu items with the same classes the theme styles --}}
@foreach ($items as $n => $item)
@php($id = $item->wp_id ?: 1000 + $item->id)
<li id="menu-item-{{ $id }}" class="menu-item menu-item-type-post_type menu-item-object-page{{ $item->isCurrent() ? ' current-menu-item page_item current_page_item' : '' }} menu-item-{{ $id }} aux-menu-depth-0 aux-menu-root-{{ $n + 1 }} aux-menu-item">
  <a href="{{ $item->href() }}" class="aux-item-content"@if ($item->new_tab) target="_blank" rel="noopener"@endif>
    <span class="aux-menu-label">{{ $item->label }}</span>
  </a>
</li>
@endforeach
@if (!empty($switcher) && setting('show_language_switcher', true))
@php($other = is_rtl() ? 'en' : 'ar')
<li id="menu-item-lang" class="menu-item menu-item-lang aux-menu-depth-0 aux-menu-root-{{ count($items) + 1 }} aux-menu-item">
  <a href="{{ switch_locale_url($other) }}" class="aux-item-content" hreflang="{{ $other }}" lang="{{ $other }}">
    <span class="aux-menu-label">{{ $other === 'en' ? 'English' : 'العربية' }}</span>
  </a>
</li>
@endif
