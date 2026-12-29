<?php
use Livewire\Volt\Component;
use function Laravel\Folio\name;
name("home");
new class extends Component {
public string $query = "";
public array $areas = [
["title" => "Servizi", "text" => "Strumenti e percorsi guidati per persone e organizzazioni.", "href" => "#servizi"],
["title" => "Contenuti", "text" => "Guide e aggiornamenti in italiano, chiari e accessibili.", "href" => "#contenuti"],
["title" => "Area riservata", "text" => "Accesso sicuro al pannello di amministrazione.", "href" => "/admin/login"],
];
};
?><x-pub_theme::layouts.front title="Hub italiano">
@volt
<div>
<section aria-labelledby="titolo" class="space-y-6">
<p class="font-semibold uppercase tracking-wide text-blue-900">Hub italiano</p>
<h1 id="titolo" class="text-4xl font-bold sm:text-5xl">Benvenuti su 3viso</h1>
<p class="max-w-3xl text-lg leading-8 text-slate-800">Un punto di accesso unico, accessibile e in italiano a servizi, contenuti e area riservata.</p>
<div>
<label for="cerca" class="font-semibold">Cerca nelle aree</label>
<input id="cerca" type="search" wire:model.live="query" class="mt-2 block w-full max-w-xl rounded border-2 border-slate-700 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-blue-300" placeholder="Esempio: servizi" autocomplete="off">
</div>
</section>
<section id="servizi" aria-labelledby="servizi-titolo" class="mt-12">
<h2 id="servizi-titolo" class="text-3xl font-bold">Aree principali</h2>
<ul class="mt-6 grid gap-6 md:grid-cols-3">
@foreach ($areas as $area)
@if ($query === "" || str_contains(strtolower($area["title"]), strtolower($query)))
<li class="rounded-lg border-2 border-slate-300 p-6">
<h3 class="text-xl font-bold"><a class="text-blue-900 underline-offset-4 hover:underline focus:outline-none focus:ring-4 focus:ring-blue-300" href="{{ $area["href"] }}">{{ $area["title"] }}</a></h3>
<p class="mt-3 leading-7 text-slate-800">{{ $area["text"] }}</p>
</li>
@endif
@endforeach
</ul>
</section>
<section id="contenuti" aria-labelledby="contenuti-titolo" class="mt-12 rounded-lg bg-blue-50 p-6">
<h2 id="contenuti-titolo" class="text-2xl font-bold text-blue-950">Accessibilità</h2>
<p class="mt-3 leading-7 text-slate-900">Navigazione da tastiera, contrasto elevato, testi chiari e struttura semantica secondo WCAG.</p>
</section>
</div>
@endvolt
</x-pub_theme::layouts.front>
