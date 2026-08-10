<?php

namespace Baleethai\ThailandPlugin\Forms\Components;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Baleethai\ThailandPlugin\Models\Geo;
use Filament\Forms\Components\Select;

class GeoSelect extends Select
{
    use HasThailandLocale;

    public static function getDefaultName(): ?string
    {
        return 'geo_id';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('Region'))
            ->options(fn (): array => Geo::query()->pluck($this->getLocaleColumn(), 'id')->all())
            ->native(false)
            ->searchable(config('thailand-plugin.searchable', true))
            ->live();
    }
}
