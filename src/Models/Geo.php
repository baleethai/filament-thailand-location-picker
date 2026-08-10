<?php

namespace Baleethai\ThailandPlugin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Geo extends Model
{
    protected $fillable = [
        'name_th',
        'name_en',
    ];

    public function getTable(): string
    {
        return config('thailand-plugin.tables.geos', 'geos');
    }

    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class);
    }
}
