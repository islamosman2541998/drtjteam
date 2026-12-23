{{-- WordPress nav menu items with the same classes the theme styles --}}
{{-- Only one item is highlighted: when several link to the current page (e.g. "Book an appointment" and
     "Contact us" both open contact-us), the one named like the page wins, otherwise the first. --}}
@php($matches = collect($items)->filter(fn ($i) => $i->isCurrent()))
@php($currentItem = $matches->first(fn ($i) => $i->page && trim((string) $i->label) === trim((string) $i->page->title)) ?? $matches->first())
@foreach ($items as $n => $item)
@php($id = $item->wp_id ?: 1000 + $item->id)
{{-- An item that opens the booking section is drawn as the header's call-to-action button --}}
@php($isCta = !empty($switcher) && str_contains($item->href(), '#booking'))
<li id="menu-item-{{ $id }}" class="menu-item menu-item-type-post_type menu-item-object-page{{ $currentItem && $currentItem->is($item) ? ' current-menu-item page_item current_page_item' : '' }}{{ $isCta ? ' dt-menu-cta' : '' }} menu-item-{{ $id }} aux-menu-depth-0 aux-menu-root-{{ $n + 1 }} aux-menu-item">
  <a href="{{ $item->href() }}" class="aux-item-content"@if ($item->new_tab) target="_blank" rel="noopener"@endif>
    @if ($isCta)<svg class="dt-menu-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>@endif
    <span class="aux-menu-label">{{ $item->label }}</span>
  </a>
</li>
@endforeach
@if (!empty($switcher) && setting('show_language_switcher', true))
@php($other = is_rtl() ? 'en' : 'ar')
<li id="menu-item-lang" class="menu-item menu-item-lang aux-menu-depth-0 aux-menu-root-{{ count($items) + 1 }} aux-menu-item">
  <a href="{{ switch_locale_url($other) }}" class="aux-item-content" hreflang="{{ $other }}" lang="{{ $other }}">
    <svg class="dt-menu-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
    <span class="aux-menu-label">{{ $other === 'en' ? 'English' : 'العربية' }}</span>
  </a>
</li>
@endif
