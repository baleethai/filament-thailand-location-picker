<?php

namespace Baleethai\ThailandPlugin\Forms\Components;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Set;

class ThailandLocation extends Group
{
    use HasThailandLocale;

    protected string|Closure $addressLine1Field = 'address_line_1';

    protected string|Closure $addressLine2Field = 'address_line_2';

    protected string|Closure $geoField = 'geo_id';

    protected string|Closure $provinceField = 'province_id';

    protected string|Closure $districtField = 'district_id';

    protected string|Closure $subdistrictField = 'subdistrict_id';

    protected string|Closure $zipField = 'zip_code';

    protected bool|Closure|null $isSearchable = null;

    protected bool|Closure $isRequired = false;

    protected bool|Closure $isDisabled = false;

    protected bool|Closure|null $isGeoEnabled = null;

    public static function make(array|Closure $schema = []): static
    {
        $static = parent::make();

        $static->columns(['default' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 5]);
        $static->schema(fn (): array => [...$static->buildFieldComponents(), ...$static->evaluate($schema)]);

        return $static;
    }

    protected function buildFieldComponents(): array
    {
        $addressLine1Field = $this->evaluate($this->addressLine1Field);
        $addressLine2Field = $this->evaluate($this->addressLine2Field);
        $geoField = $this->evaluate($this->geoField);
        $provinceField = $this->evaluate($this->provinceField);
        $districtField = $this->evaluate($this->districtField);
        $subdistrictField = $this->evaluate($this->subdistrictField);
        $zipField = $this->evaluate($this->zipField);

        $searchable = $this->evaluate($this->isSearchable) ?? config('thailand-plugin.searchable', true);
        $required = $this->evaluate($this->isRequired);
        $disabled = $this->evaluate($this->isDisabled);
        $locale = $this->evaluate($this->locale);
        $geoEnabled = $this->evaluate($this->isGeoEnabled) ?? config('thailand-plugin.enable_geo', true);

        return [
            TextInput::make($addressLine1Field)
                ->label(__('Address Line 1'))
                ->placeholder(__('House no., Village, Moo'))
                ->required($required)
                ->disabled($disabled)
                ->columnSpanFull(),

            TextInput::make($addressLine2Field)
                ->label(__('Address Line 2'))
                ->placeholder(__('Road, Soi, Building'))
                ->disabled($disabled)
                ->columnSpanFull(),

            ...($geoEnabled ? [
                GeoSelect::make($geoField)
                    ->searchable($searchable)
                    ->required($required)
                    ->disabled($disabled)
                    ->locale($locale)
                    ->afterStateUpdated(function (Set $set) use ($provinceField, $districtField, $subdistrictField): void {
                        $set($provinceField, null);
                        $set($districtField, null);
                        $set($subdistrictField, null);
                    }),
            ] : []),

            ProvinceSelect::make($provinceField)
                ->geoField($geoEnabled ? $geoField : null)
                ->searchable($searchable)
                ->required($required)
                ->disabled($disabled)
                ->locale($locale)
                ->afterStateUpdated(function (Set $set) use ($districtField, $subdistrictField): void {
                    $set($districtField, null);
                    $set($subdistrictField, null);
                }),

            DistrictSelect::make($districtField)
                ->provinceField($provinceField)
                ->searchable($searchable)
                ->required($required)
                ->disabled($disabled)
                ->locale($locale)
                ->afterStateUpdated(fn (Set $set) => $set($subdistrictField, null)),

            SubdistrictSelect::make($subdistrictField)
                ->districtField($districtField)
                ->zipField($zipField)
                ->searchable($searchable)
                ->required($required)
                ->disabled($disabled)
                ->locale($locale),

            TextInput::make($zipField)
                ->label(__('Zip Code'))
                ->maxLength(5)
                ->required($required)
                ->disabled($disabled),
        ];
    }

    public function addressLine1Field(string|Closure $name): static
    {
        $this->addressLine1Field = $name;

        return $this;
    }

    public function addressLine2Field(string|Closure $name): static
    {
        $this->addressLine2Field = $name;

        return $this;
    }

    public function geoField(string|Closure $name): static
    {
        $this->geoField = $name;

        return $this;
    }

    public function provinceField(string|Closure $name): static
    {
        $this->provinceField = $name;

        return $this;
    }

    public function districtField(string|Closure $name): static
    {
        $this->districtField = $name;

        return $this;
    }

    public function subdistrictField(string|Closure $name): static
    {
        $this->subdistrictField = $name;

        return $this;
    }

    public function zipField(string|Closure $name): static
    {
        $this->zipField = $name;

        return $this;
    }

    public function searchable(bool|Closure $condition = true): static
    {
        $this->isSearchable = $condition;

        return $this;
    }

    public function required(bool|Closure $condition = true): static
    {
        $this->isRequired = $condition;

        return $this;
    }

    public function disabled(bool|Closure $condition = true): static
    {
        $this->isDisabled = $condition;

        return $this;
    }

    public function geoEnabled(bool|Closure $condition = true): static
    {
        $this->isGeoEnabled = $condition;

        return $this;
    }
}
