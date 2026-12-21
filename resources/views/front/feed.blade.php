{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:media="http://search.yahoo.com/mrss/">
<channel>
<title>{{ tsetting('site_name') }}</title>
<link>{{ lurl() }}</link>
<description>{{ tsetting('seo_description') }}</description>
<language>{{ app()->getLocale() }}</language>
<atom:link href="{{ url('feed') }}" rel="self" type="application/rss+xml"/>
@foreach ($posts as $post)
<item>
<title>{{ $post->title }}</title>
<link>{{ $post->url() }}</link>
<guid isPermaLink="true">{{ $post->url() }}</guid>
@if ($post->published_at)<pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>@endif

<description><![CDATA[{!! $post->seoDescription() !!}]]></description>
@if ($post->featured_image)<media:content url="{{ media($post->featured_image) }}" medium="image"/>@endif

</item>
@endforeach
</channel>
</rss>
