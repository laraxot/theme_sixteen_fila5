<?php
use function Laravel\Folio\name;
name("demo.classifica");
?>
<x-pub_theme::layouts.front :title="__('pub_theme::chrome.demo.heading', ['page' => __('pub_theme::chrome.pages.classifica')])">
<section class="mx-auto max-w-3xl px-4 py-10">
<h1 class="text-3xl font-bold">{{ __('pub_theme::chrome.demo.heading',['page'=>__('pub_theme::chrome.pages.classifica')]) }}</h1>
<p class="mt-4">{{ __('pub_theme::chrome.demo.body') }}</p>
<p class="mt-4"><a class="underline" href="/{{ app()->getLocale() }}">{{ __('pub_theme::chrome.demo.back_home') }}</a></p>
</section>
</x-pub_theme::layouts.front>
