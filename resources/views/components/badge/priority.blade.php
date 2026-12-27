{{--
    Badge della priorita' (pattern badge di Design Comuni). Accetta il TicketPriorityEnum (cast del modello Ticket)
    o la stringa; l'etichetta viene dall'enum, quindi e' tradotta (prima era in italiano fisso su ogni lingua).
    @see Modules/Fixcity/docs/contracts/change-ticket-priority-action.md
--}}

@props(['priority'])

@php
$priorityEnum = $priority instanceof \Modules\Fixcity\Enums\TicketPriorityEnum
    ? $priority
    : \Modules\Fixcity\Enums\TicketPriorityEnum::tryFrom((string) $priority);
$priorityKey = $priorityEnum?->value ?? (string) $priority;
$badges = [
    'urgent' => [
        'class' => 'badge-danger',
        'icon' => 'it-warning-circle'
    ],
    'high' => [
        'class' => 'badge-warning',
        'icon' => 'it-arrow-up-triangle'
    ],
    'medium' => [
        'class' => 'badge-info',
        'icon' => 'it-minus-circle'
    ],
    'low' => [
        'class' => 'badge-secondary',
        'icon' => 'it-arrow-down-triangle'
    ],
];

$badge = ($badges[$priorityKey] ?? ['class' => 'badge-secondary', 'icon' => 'it-info-circle'])
    + ['label' => $priorityEnum?->getLabel() ?? ucfirst($priorityKey)];
@endphp

<span class="badge {{ $badge['class'] }}" {{ $attributes }}>
    <svg class="icon icon-white icon-sm">
        <use href="/themes/Sixteen/design-comuni/assets/bootstrap-italia/dist/svg/sprites.svg#{{ $badge['icon'] }}"></use>
    </svg>
    {{ $badge['label'] }}
</span>
