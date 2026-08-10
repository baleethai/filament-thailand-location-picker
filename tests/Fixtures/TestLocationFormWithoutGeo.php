<?php

namespace Baleethai\ThailandPlugin\Tests\Fixtures;

use Baleethai\ThailandPlugin\Forms\Components\ThailandLocation;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Livewire\Component;

class TestLocationFormWithoutGeo extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ThailandLocation::make()->geoEnabled(false),
            ])
            ->statePath('data');
    }

    public function save(): TestRecord
    {
        return TestRecord::create($this->form->getState());
    }

    public function render(): string
    {
        return <<<'HTML'
        <div>{{ $this->form }}</div>
        HTML;
    }
}
