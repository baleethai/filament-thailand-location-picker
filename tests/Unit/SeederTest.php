<?php

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Baleethai\ThailandPlugin\Models\District;
use Baleethai\ThailandPlugin\Models\Geo;
use Baleethai\ThailandPlugin\Models\Province;
use Baleethai\ThailandPlugin\Models\Subdistrict;

it('seeds all geos, provinces, districts and subdistricts', function () {
    (new ThailandLocationSeeder)->run();

    expect(Geo::count())->toBe(6)
        ->and(Province::count())->toBe(77)
        ->and(District::count())->toBeGreaterThan(900)
        ->and(Subdistrict::count())->toBeGreaterThan(7000);
});

it('gives every province, district and subdistrict a valid parent', function () {
    (new ThailandLocationSeeder)->run();

    expect(Province::whereDoesntHave('geo')->count())->toBe(0)
        ->and(District::whereDoesntHave('province')->count())->toBe(0)
        ->and(Subdistrict::whereDoesntHave('district')->count())->toBe(0);
});

it('gives every subdistrict a zip code', function () {
    (new ThailandLocationSeeder)->run();

    expect(Subdistrict::whereNull('zip_code')->count())->toBe(0);
});
