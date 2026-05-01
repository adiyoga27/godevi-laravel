@php $seoData = $seo ?? []; @endphp
<title>{{ $seoData['title'] ?? 'GODEVI - Discover Authentic Bali Villages' }}</title>
<meta name="description" content="{{ $seoData['description'] ?? 'GODEVI helps you discover authentic Bali village experiences, cultural events, and traditional homestays.' }}">
<link rel="canonical" href="{{ $seoData['url'] ?? url()->current() }}">

<meta property="og:title" content="{{ $seoData['title'] ?? 'GODEVI' }}">
<meta property="og:description" content="{{ $seoData['description'] ?? '' }}">
<meta property="og:image" content="{{ $seoData['image'] ?? asset('images/og-default.jpg') }}">
<meta property="og:url" content="{{ $seoData['url'] ?? url()->current() }}">
<meta property="og:type" content="{{ $seoData['type'] ?? 'website' }}">
<meta property="og:site_name" content="GODEVI">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoData['title'] ?? 'GODEVI' }}">
<meta name="twitter:description" content="{{ $seoData['description'] ?? '' }}">
<meta name="twitter:image" content="{{ $seoData['image'] ?? asset('images/og-default.jpg') }}">

@if(!empty($seoData['jsonLd']))
<script type="application/ld+json">@json($seoData['jsonLd'])</script>
@endif
