@extends('front.layout')
@section('main')
@include('front.partials.title-bar', ['title' => $term !== '' ? __('site.search_results_for', ['term' => $term]) : __('site.search_results'), 'crumbs' => [[__('site.search'), null]], 'banner' => null])
<main id="main" class="aux-main aux-territory aux-boxed-container aux-content-top-margin">
  <div class="aux-wrapper">
    <div class="aux-container aux-fold">
      <section id="local-search">
        <form method="get" action="{{ lurl('search') }}">
          <input type="search" name="s" value="{{ $term }}" placeholder="{{ __('site.search_placeholder') }}" aria-label="{{ __('site.search_term') }}" required>
          <input type="submit" value="{{ __('site.search') }}">
        </form>
        <div aria-live="polite" id="matches">
          @if ($term !== '')
            @forelse ($results as $item)
              <article>
                <h2><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></h2>
                <p>{{ $item['excerpt'] }}</p>
              </article>
            @empty
              <p>{{ __('site.no_results') }}</p>
            @endforelse
          @endif
        </div>
      </section>
    </div>
  </div>
</main>
@endsection
