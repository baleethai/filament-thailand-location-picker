<?php

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Baleethai\ThailandPlugin\Models\Subdistrict;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestLocationTable;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestRecord;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    (new ThailandLocationSeeder)->run();
});

it('displays the combined location and avoids N+1 queries', function () {
    $subdistricts = Subdistrict::with('district.province.geo')->limit(5)->get();

    foreach ($subdistricts as $subdistrict) {
        TestRecord::create(['subdistrict_id' => $subdistrict->id]);
    }

    $queryCount = 0;
    DB::listen(function () use (&$queryCount) {
        $queryCount++;
    });

    $expected = $subdistricts->first();

    Livewire::test(TestLocationTable::class)
        ->assertSee(implode(', ', [
            $expected->name_th,
            $expected->district->name_th,
            $expected->district->province->name_th,
            $expected->district->province->geo->name_th,
        ]));

    expect($queryCount)->toBeLessThan(10);
});
