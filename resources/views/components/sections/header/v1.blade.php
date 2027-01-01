{{-- Sezione condivisa header 3viso: unica sorgente, CSS unico vite app.css (ADR shared header/footer). --}}
<header class="border-b border-slate-300">
<nav aria-label="{{ __('pub_theme::chrome.main_navigation') }}" class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
<a href="/{{ app()->getLocale() }}" class="text-2xl font-bold text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-300">3viso</a>
<ul class="flex flex-wrap gap-4 font-semibold">
<li><a class="text-blue-900 underline-offset-4 hover:underline focus:outline-none focus:ring-4 focus:ring-blue-300" href="/{{ app()->getLocale() }}#servizi">{{ __('pub_theme::chrome.services') }}</a></li>
<li><a class="text-blue-900 underline-offset-4 hover:underline focus:outline-none focus:ring-4 focus:ring-blue-300" href="/{{ app()->getLocale() }}#contenuti">{{ __('pub_theme::chrome.contents') }}</a></li>
<li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700" href="/{{ app()->getLocale() }}/feed">{{ __('pub_theme::chrome.feed') }}</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/{{ app()->getLocale() }}/{{ app()->getLocale() === 'en' ? 'profiles' : 'profili' }}">{{ __('pub_theme::chrome.profiles') }}</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/{{ app()->getLocale() }}/{{ app()->getLocale() === 'en' ? 'leaderboard' : 'classifica' }}">{{ __('pub_theme::chrome.leaderboard') }}</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/{{ app()->getLocale() }}/{{ app()->getLocale() === 'en' ? 'listings' : 'annunci' }}">{{ __('pub_theme::chrome.listings') }}</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/{{ app()->getLocale() }}/premium">{{ __('pub_theme::chrome.premium') }}</a></li><li><a class="font-semibold text-blue-900 underline-offset-4 hover:underline" href="/admin/login">{{ __('pub_theme::chrome.reserved_area') }}</a></li>
</ul>
</nav>
</header>
