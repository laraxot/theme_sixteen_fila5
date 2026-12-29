@props(["title" => "3viso"])
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <meta name="description" content="3viso: hub italiano per servizi, contenuti e area riservata.">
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
