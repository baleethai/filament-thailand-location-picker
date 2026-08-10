<?php

namespace Baleethai\ThailandPlugin\Forms\Components;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Baleethai\ThailandPlugin\Models\District;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

class DistrictSelect extends Select
{
    use HasThailandLocale;

    protected string|Closure $provinceField = 'province_id';

    public static function getDefaultName(): ?string
    {
        return 'district_id';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('District'))
            ->options(function (Get $get): array {
                $provinceId = $get($this->getProvinceField());

                if (blank($provinceId)) {
                    return [];
                }

                return District::query()
                    ->where('province_id', $provinceId)
                    ->pluck($this->getLocaleColumn(), 'id')
                    ->all();
            })
            ->native(false)
            ->searchable(config('thailand-plugin.searchable', true))
            ->live();
    }

    public function provinceField(string|Closure $name): static
    {
        $this->provinceField = $name;

        return $this;
    }

    public function getProvinceField(): string
    {
        return $this->evaluate($this->provinceField);
    }
}
