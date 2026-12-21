{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
{!! '<?xml-stylesheet type="text/xsl" href="'.asset('sitemap.xsl').'"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($entries as $e)
@foreach ($english ? ['ar', 'en'] : ['ar'] as $lang)
<url>
<loc>{{ lurl($e['path'], $lang) }}</loc>
@if (!empty($e['date']))<lastmod>{{ \Illuminate\Support\Carbon::parse($e['date'])->toAtomString() }}</lastmod>@endif

<changefreq>{{ $e['freq'] }}</changefreq>
<priority>{{ $lang === 'ar' ? $e['priority'] : number_format(max(0.1, $e['priority'] - 0.2), 1) }}</priority>
@if ($english)
<xhtml:link rel="alternate" hreflang="ar" href="{{ lurl($e['path'], 'ar') }}"/>
<xhtml:link rel="alternate" hreflang="en" href="{{ lurl($e['path'], 'en') }}"/>
<xhtml:link rel="alternate" hreflang="x-default" href="{{ lurl($e['path'], 'ar') }}"/>
@endif
@if (!empty($e['image']) && $lang === 'ar')
<image:image><image:loc>{{ media($e['image']) }}</image:loc></image:image>
@endif
</url>
@endforeach
@endforeach
</urlset>
