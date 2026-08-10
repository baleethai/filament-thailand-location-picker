<?php

namespace Baleethai\ThailandPlugin\Tables\Columns;

use Baleethai\ThailandPlugin\Concerns\HasThailandLocale;
use Baleethai\ThailandPlugin\Models\Subdistrict;
use Closure;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ThailandLocationColumn extends TextColumn
{
    use HasThailandLocale;

    protected string|Closure|null $subdistrictRelationship = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->getStateUsing(function (Model $record): ?string {
            $subdistrict = $record->{$this->getSubdistrictRelationship()};

            if (! $subdistrict instanceof Subdistrict) {
                return null;
            }

            $locale = $this->getLocaleColumn();

            return collect([
                $subdistrict->{$locale},
                $subdistrict->district?->{$locale},
                $subdistrict->district?->province?->{$locale},
                $subdistrict->district?->province?->geo?->{$locale},
            ])->filter()->implode(', ');
        });
    }

    public function subdistrictRelationship(string|Closure|null $name): static
    {
        $this->subdistrictRelationship = $name;

        return $this;
    }

    public function getSubdistrictRelationship(): string
    {
        return $this->evaluate($this->subdistrictRelationship)
            ?? Str::beforeLast($this->getName(), '_id');
    }

    public function hasRelationship(Model $record): bool
    {
        return $record->isRelation($this->getSubdistrictRelationship());
    }

    public function getRelationshipName(Model $record): ?string
    {
        return $this->getSubdistrictRelationship().'.district.province.geo';
    }
}
