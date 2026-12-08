@props(['seo' => []])

@php
    $resolved = !empty($seo['og_site_name']) ? $seo : \App\Services\SeoService::resolve($seo['route_key'] ?? 'default', $seo);
    $title = \App\Services\SeoService::clampText((string) ($resolved['title'] ?? config('seo.defaults.title')), 60);
    $description = \App\Services\SeoService::clampText((string) ($resolved['description'] ?? config('seo.defaults.description')), 155);
    $ogTitle = \App\Services\SeoService::clampText((string) ($resolved['og_title'] ?? $title), 70);
    $ogDescription = \App\Services\SeoService::clampText((string) ($resolved['og_description'] ?? $description), 160);
    $twitterTitle = \App\Services\SeoService::clampText((string) ($resolved['twitter_title'] ?? $ogTitle), 70);
    $twitterDescription = \App\Services\SeoService::clampText((string) ($resolved['twitter_description'] ?? $ogDescription), 160);
    $canonical = $resolved['canonical'] ?? \App\Services\SeoService::canonicalUrl();
    $robots = $resolved['robots'] ?? config('seo.defaults.robots');
    $ogImage = $resolved['og_image'] ?? \App\Services\SeoService::resolveAssetUrl();
    $twitterImage = $resolved['twitter_image'] ?? $ogImage;
    $gscCode = config('seo.analytics.google_site_verification');
@endphp

@include('partials.analytics')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if(!empty($resolved['keywords']))
<meta name="keywords" content="{{ $resolved['keywords'] }}">
@endif
<meta name="robots" content="{{ $robots }}">
<meta name="author" content="{{ config('seo.legal_name', 'Nexteck Consulting Ltd') }}">
@if(!empty($gscCode))
<meta name="google-site-verification" content="{{ $gscCode }}">
@endif
<link rel="canonical" href="{{ $canonical }}">
@if(!empty($resolved['hreflang']))
<link rel="alternate" hreflang="en-GB" href="{{ $canonical }}">
<link rel="alternate" hreflang="en-US" href="{{ $canonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
@endif

<!-- Open Graph / Social -->
<meta property="og:type" content="{{ $resolved['og_type'] ?? 'website' }}">
<meta property="og:locale" content="{{ $resolved['og_locale'] ?? 'en_GB' }}">
<meta property="og:site_name" content="{{ $resolved['og_site_name'] ?? 'Nexteck' }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<!-- Twitter Card -->
<meta name="twitter:card" content="{{ $resolved['twitter_card'] ?? 'summary_large_image' }}">
<meta name="twitter:title" content="{{ $twitterTitle }}">
<meta name="twitter:description" content="{{ $twitterDescription }}">
<meta name="twitter:image" content="{{ $twitterImage }}">
