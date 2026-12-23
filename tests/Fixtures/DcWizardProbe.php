<?php

declare(strict_types=1);

namespace Themes\Sixteen\Tests\Fixtures;

use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View as ViewComponent;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

/** Il passo "dati" come lo cablera' TicketForm: View(data-step) con tre Section(dc-section-card), l'ultima nascondibile (Autore, ospite). */
final class DcWizardProbe extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public string $placeHeading = 'Luogo';

    public string $placeDescription = 'Indica il luogo del disservizio';

    public string $placeId = 'report-place';

    /** `last` passato dal chiamante alla prima scheda (null = automatico). */
    public ?bool $placeLast = null;

    public string $infoHeading = 'Disservizio';

    public bool $infoRequired = true;

    public string $authorHeading = 'Autore della segnalazione';

    public bool $authorVisible = true;

    /** `last` passato dal chiamante all'ultima scheda (null = automatico). */
    public ?bool $authorLast = null;

    /** true = le Section stanno direttamente nel form, senza la vista data-step (prova la scheda da sola). */
    public bool $standalone = false;

    public function form(Schema $schema): Schema
    {
        $card = 'pub_theme::components.wizard.dc-section-card';

        // Il form di Filament ha il gap acceso (`fi-sc-has-gap`, 24 px): le viste devono spegnerlo da sole, la sonda non lo spegne per loro.
        $sections = [
            Section::make($this->placeHeading)->description($this->placeDescription)->id($this->placeId)
                ->view($card, ['cardClass' => 'p-big p-lg-4', 'last' => $this->placeLast])
                ->schema([Html::make('<p data-child="place">Campo luogo</p>')]),
            Section::make($this->infoHeading)->id('report-info')
                ->view($card, ['cardClass' => 'p-big', 'required' => $this->infoRequired])
                ->schema([Html::make('<p data-child="info">Campo disservizio</p>')]),
            Section::make($this->authorHeading)->description('Informazione su di te')->id('report-author')
                ->view($card, ['last' => $this->authorLast])
                ->visible($this->authorVisible)
                ->schema([Html::make('<p data-child="author">Campo autore</p>')]),
        ];

        return $schema->statePath('data')->gap()->components(
            $this->standalone ? $sections : [ViewComponent::make('pub_theme::components.wizard.data-step')->schema($sections)],
        );
    }

    public function render(): string
    {
        return '<div class="page-content" data-dc>{{ $this->form }}</div>';
    }
}
