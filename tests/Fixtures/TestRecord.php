<?php

namespace Baleethai\ThailandPlugin\Tests\Fixtures;

use Baleethai\ThailandPlugin\Models\Subdistrict;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestRecord extends Model
{
    protected $table = 'thailand_test_records';

    protected $fillable = [
        'address_line_1',
        'address_line_2',
        'subdistrict_id',
        'zip_code',
    ];

    public function subdistrict(): BelongsTo
    {
        return $this->belongsTo(Subdistrict::class);
    }
}
