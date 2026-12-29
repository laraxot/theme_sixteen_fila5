@props(["title" => "3viso"])
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <meta name="description" content="3viso: hub italiano per servizi, contenuti e area riservata.">
<title>{{ $title }} · 3viso</title>
@vite(["resources/css/app.css", "resources/js/app.js"])
</head>
<body class="bg-white text-slate-950 antialiased">
<a href="#contenuto" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:text-blue-900 focus:underline">Salta al contenuto</a>
<header class="border-b border-slate-300">
<nav aria-label="Navigazione principale" class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
<a href="/it" class="text-2xl font-bold text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-300">3viso</a>
<ul class="flex flex-wrap gap-4 font-semibold">
<li><a class="text-blue-900 underline-offset-4 hover:underline focus:outline-none focus:ring-4 focus:ring-blue-300" href="#servizi">Servizi</a></li>
<li><a class="text-blue-900 underline-offset-4 hover:underline focus:outline-none focus:ring-4 focus:ring-blue-300" href="#contenuti">Contenuti</a></li>
<li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700" href="/it/feed">Feed</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/it/profili">Profili</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/it/classifica">Classifica</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/it/annunci">Annunci</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/it/premium">Premium</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/admin/login">Area riservata</a></li>
</ul>
</nav>
</header>
<main id="contenuto" tabindex="-1" class="mx-auto max-w-6xl px-4 py-10">{{ $slot }}</main>
<footer class="border-t border-slate-300 px-4 py-6 text-center text-slate-800">3viso · Accessibilità e servizi digitali in italiano</footer>
</body>
</html>
