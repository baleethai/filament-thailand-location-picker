<?php

namespace Baleethai\ThailandPlugin\Forms\Components;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Baleethai\ThailandPlugin\Models\Subdistrict;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SubdistrictSelect extends Select
{
    use HasThailandLocale;

    protected string|Closure $districtField = 'district_id';

    protected string|Closure|null $zipField = null;

    public static function getDefaultName(): ?string
    {
        return 'subdistrict_id';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('Subdistrict'))
            ->options(function (Get $get): array {
                $districtId = $get($this->getDistrictField());

                if (blank($districtId)) {
                    return [];
                }

                return Subdistrict::query()
                    ->where('district_id', $districtId)
                    ->pluck($this->getLocaleColumn(), 'id')
                    ->all();
            })
            ->native(false)
            ->searchable(config('thailand-plugin.searchable', true))
            ->live()
            ->afterStateUpdated(function (Set $set, ?string $state): void {
                $zipField = $this->getZipField();

                if (! $zipField) {
                    return;
                }

                $set($zipField, $state ? Subdistrict::find($state)?->zip_code : null);
            });
    }

    public function districtField(string|Closure $name): static
    {
        $this->districtField = $name;

        return $this;
    }

    public function getDistrictField(): string
    {
        return $this->evaluate($this->districtField);
    }

    public function zipField(string|Closure|null $name): static
    {
        $this->zipField = $name;

        return $this;
    }

    public function getZipField(): ?string
    {
        return $this->evaluate($this->zipField);
    }
}
