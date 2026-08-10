<?php

namespace Baleethai\ThailandPlugin\Forms\Components;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Baleethai\ThailandPlugin\Models\Province;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

class ProvinceSelect extends Select
{
    use HasThailandLocale;

    protected string|Closure|null $geoField = 'geo_id';

    public static function getDefaultName(): ?string
    {
        return 'province_id';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('Province'))
            ->options(function (Get $get): array {
                $geoField = $this->getGeoField();
                $geoId = $geoField ? $get($geoField) : null;

                return Province::query()
                    ->when($geoId, fn ($query) => $query->where('geo_id', $geoId))
                    ->pluck($this->getLocaleColumn(), 'id')
                    ->all();
            })
            ->native(false)
            ->searchable(config('thailand-plugin.searchable', true))
            ->live();
    }

    public function geoField(string|Closure|null $name): static
    {
        $this->geoField = $name;

        return $this;
    }

    public function getGeoField(): ?string
    {
        return $this->evaluate($this->geoField);
    }
}
