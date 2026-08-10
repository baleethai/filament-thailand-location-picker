<?php

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Baleethai\ThailandPlugin\Models\District;
use Baleethai\ThailandPlugin\Models\Geo;
use Baleethai\ThailandPlugin\Models\Province;
use Baleethai\ThailandPlugin\Models\Subdistrict;

beforeEach(function () {
    (new ThailandLocationSeeder)->run();
});

it('relates a geo to its provinces', function () {
    $geo = Geo::where('name_th', 'ภาคกลาง')->firstOrFail();

    expect($geo->provinces()->count())->toBeGreaterThan(0)
        ->and($geo->provinces->first())->toBeInstanceOf(Province::class);
});

it('relates a province to its geo and districts', function () {
    $province = Province::where('name_th', 'กรุงเทพมหานคร')->firstOrFail();

    expect($province->geo)->toBeInstanceOf(Geo::class)
        ->and($province->geo->name_th)->toBe('ภาคกลาง')
        ->and($province->districts()->count())->toBeGreaterThan(0);
});

it('relates a district to its province and subdistricts', function () {
    $district = District::where('name_th', 'เขตพระนคร')->firstOrFail();

    expect($district->province)->toBeInstanceOf(Province::class)
        ->and($district->subdistricts()->count())->toBeGreaterThan(0);
});

it('relates a subdistrict to its district', function () {
    $subdistrict = Subdistrict::firstOrFail();

    expect($subdistrict->district)->toBeInstanceOf(District::class);
});
