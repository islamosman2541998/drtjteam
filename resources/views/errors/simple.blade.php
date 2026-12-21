<!doctype html><html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $code }}</title>
<style>body{font-family:Cairo,Tahoma,sans-serif;display:grid;place-items:center;min-height:100vh;margin:0;background:#f4f7f8;color:#162e38}main{text-align:center}h1{font-size:5rem;margin:0;color:#1aa439}a{color:#162e38}</style></head>
<body><main><h1>{{ $code }}</h1><p>{{ $message }}</p><p><a href="{{ url('/') }}">{{ __('site.back_home') }}</a></p></main></body></html>
