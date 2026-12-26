{{--
    Blocco CMS `ticket_create` (config/local/fixcity/database/content/pages/tickets/create.json): il CMS da' i testi, il
    widget del modulo Fixcity fa il modulo a passi. Questo blocco da' solo il confine semantico (section con etichetta).
    Mancava in Sixteen: il JSON punta qui dal 2026-11-23 e /it/tickets/create rispondeva 500 (view not found),
    laraxot/module_fixcity_fila5#285. Stesso markup del tema Civic.
    @see Themes/Sixteen/docs/page-directory-structure.md
--}}
@props(['data' => []])

@php
    /** @var array<string, mixed> $data */
    $sectionLabel = (string) data_get($data, 'title', __('fixcity::ticket.page.title.label'));
@endphp

<section
    class="ticket-create-block"
    aria-label="{{ $sectionLabel }}"
    data-block="ticket-create"
>
    @livewire(\Modules\Fixcity\Filament\Widgets\CreateTicketWizardWidget::class, ['blockData' => $data])
</section>
