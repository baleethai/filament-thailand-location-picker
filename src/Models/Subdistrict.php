<?php

namespace Baleethai\ThailandPlugin\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subdistrict extends Model
{
    protected $fillable = [
        'district_id',
        'name_th',
        'name_en',
        'zip_code',
    ];

    public function getTable(): string
    {
        return config('thailand-plugin.tables.subdistricts', 'subdistricts');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
