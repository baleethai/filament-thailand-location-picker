<?php

namespace Baleethai\ThailandPlugin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $fillable = [
        'geo_id',
        'name_th',
        'name_en',
    ];

    public function getTable(): string
    {
        return config('thailand-plugin.tables.provinces', 'provinces');
    }

    public function geo(): BelongsTo
    {
        return $this->belongsTo(Geo::class);
    }

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}
