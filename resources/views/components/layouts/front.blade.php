@props(["title" => "3viso"])
@php
    $canonical = url()->current();
    $locale = app()->getLocale();
    $segments = array_values(array_filter(explode('/', trim(request()->path(), '/')), static fn (string $segment): bool => $segment !== ''));
    $rest = array_slice($segments, 1);
    $groups = class_exists(\Modules\Seo\Datas\SeoConfigData::class)
        ? \Modules\Seo\Datas\SeoConfigData::make()->localizedPathGroups()
        : [];
    $alternates = [];
    foreach (['it', 'en'] as $alternateLocale) {
        $alternateRest = $rest;
        foreach ($groups as $group) {
            if (($group[$locale] ?? null) === ($rest[0] ?? null) && isset($group[$alternateLocale])) {
                $alternateRest[0] = $group[$alternateLocale];
                break;
            }
        }
        $alternates[$alternateLocale] = url('/'.$alternateLocale.($alternateRest === [] ? '' : '/'.implode('/', $alternateRest)));
    }
    $ogLocale = ['it' => 'it_IT', 'en' => 'en_GB'][$locale] ?? $locale;
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<meta name="description" content="{{ __('pub_theme::chrome.meta_description') }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach ($alternates as $alternateLocale => $alternateUrl)
<link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ $alternateUrl }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $alternates['it'] }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="3viso">
<meta property="og:title" content="{{ $title }} · 3viso">
<meta property="og:description" content="{{ __('pub_theme::chrome.meta_description') }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta property="og:image" content="{{ url('/og-image.png') }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="3viso — Hub italiano">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }} · 3viso">
<meta name="twitter:description" content="{{ __('pub_theme::chrome.meta_description') }}">
<meta name="twitter:image" content="{{ url('/twitter-image.png') }}">
<meta name="twitter:image:alt" content="3viso — Hub italiano">
<meta name="theme-color" content="#111827">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/icon-192.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<link rel="manifest" href="/manifest.webmanifest">
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('app.name', $title),
        'url' => url('/'.$locale),
        'description' => __('pub_theme::chrome.meta_description'),
        'inLanguage' => $locale,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<title>{{ $title }} · 3viso</title>
@vite(["resources/css/app.css"])
</head>
<body class="bg-white text-slate-950 antialiased">
<a href="#contenuto" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:text-blue-900 focus:underline">{{ __('pub_theme::chrome.skip_to_content') }}</a>
<x-section slug="header"/>
<main id="contenuto" tabindex="-1" class="mx-auto max-w-6xl px-4 py-10">{{ $slot }}</main>
<x-section slug="footer"/>
</body>
</html>
