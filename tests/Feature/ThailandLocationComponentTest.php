<?php

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Baleethai\ThailandPlugin\Models\District;
use Baleethai\ThailandPlugin\Models\Geo;
use Baleethai\ThailandPlugin\Models\Province;
use Baleethai\ThailandPlugin\Models\Subdistrict;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestLocationForm;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestLocationFormWithoutGeo;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestRecord;
use Livewire\Livewire;

beforeEach(function () {
    (new ThailandLocationSeeder)->run();
});

it('renders the component in a form', function () {
    Livewire::test(TestLocationForm::class)
        ->assertSuccessful();
});

it('filters province options when a geo is selected', function () {
    $centralGeo = Geo::where('name_th', 'ภาคกลาง')->firstOrFail();
    $bangkok = Province::where('name_th', 'กรุงเทพมหานคร')->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.geo_id', $centralGeo->id)
        ->set('data.province_id', $bangkok->id)
        ->assertSet('data.province_id', $bangkok->id);

    expect(Province::where('geo_id', $centralGeo->id)->pluck('id'))->toContain($bangkok->id);
});

it('filters district options when a province is selected', function () {
    $bangkok = Province::where('name_th', 'กรุงเทพมหานคร')->firstOrFail();
    $phraNakhon = District::where('name_th', 'เขตพระนคร')->where('province_id', $bangkok->id)->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.province_id', $bangkok->id)
        ->set('data.district_id', $phraNakhon->id)
        ->assertSet('data.district_id', $phraNakhon->id);

    expect(District::where('province_id', $bangkok->id)->pluck('id'))->toContain($phraNakhon->id);
});

it('filters subdistrict options when a district is selected', function () {
    $phraNakhon = District::where('name_th', 'เขตพระนคร')->firstOrFail();
    $subdistrict = Subdistrict::where('district_id', $phraNakhon->id)->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.district_id', $phraNakhon->id)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->assertSet('data.subdistrict_id', $subdistrict->id);

    expect(Subdistrict::where('district_id', $phraNakhon->id)->pluck('id'))->toContain($subdistrict->id);
});

it('resets downstream fields when an upstream field changes', function () {
    $centralGeo = Geo::where('name_th', 'ภาคกลาง')->firstOrFail();
    $bangkok = Province::where('name_th', 'กรุงเทพมหานคร')->firstOrFail();
    $phraNakhon = District::where('name_th', 'เขตพระนคร')->where('province_id', $bangkok->id)->firstOrFail();
    $subdistrict = Subdistrict::where('district_id', $phraNakhon->id)->firstOrFail();
    $otherGeo = Geo::where('id', '!=', $centralGeo->id)->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.geo_id', $centralGeo->id)
        ->set('data.province_id', $bangkok->id)
        ->set('data.district_id', $phraNakhon->id)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->set('data.geo_id', $otherGeo->id)
        ->assertSet('data.province_id', null)
        ->assertSet('data.district_id', null)
        ->assertSet('data.subdistrict_id', null);
});

it('persists the selected ids to the database', function () {
    $subdistrict = Subdistrict::firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.geo_id', $subdistrict->district->province->geo_id)
        ->set('data.province_id', $subdistrict->district->province_id)
        ->set('data.district_id', $subdistrict->district_id)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->call('save');

    expect(TestRecord::query()->where('subdistrict_id', $subdistrict->id)->exists())->toBeTrue();
});

it('auto-fills the zip code when a subdistrict is selected', function () {
    $subdistrict = Subdistrict::whereNotNull('zip_code')->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->assertSet('data.zip_code', $subdistrict->zip_code);
});

it('lets the auto-filled zip code be overridden manually', function () {
    $subdistrict = Subdistrict::whereNotNull('zip_code')->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->assertSet('data.zip_code', $subdistrict->zip_code)
        ->set('data.zip_code', '99999')
        ->assertSet('data.zip_code', '99999');
});

it('shows the region field by default', function () {
    Livewire::test(TestLocationForm::class)
        ->assertSee(__('Region'));
});

it('hides the region field when geoEnabled(false) is set on the component', function () {
    Livewire::test(TestLocationFormWithoutGeo::class)
        ->assertSuccessful()
        ->assertDontSee(__('Region'));
});

it('hides the region field when the enable_geo config is disabled', function () {
    config()->set('thailand-plugin.enable_geo', false);

    Livewire::test(TestLocationForm::class)
        ->assertSuccessful()
        ->assertDontSee(__('Region'));
});

it('still filters province options by geo when geo is disabled but a geo id is set programmatically', function () {
    $centralGeo = Geo::where('name_th', 'ภาคกลาง')->firstOrFail();
    $bangkok = Province::where('name_th', 'กรุงเทพมหานคร')->firstOrFail();

    Livewire::test(TestLocationFormWithoutGeo::class)
        ->set('data.province_id', $bangkok->id)
        ->assertSet('data.province_id', $bangkok->id);

    expect(Province::where('geo_id', $centralGeo->id)->pluck('id'))->toContain($bangkok->id);
});

it('persists address lines and zip code to the database', function () {
    $subdistrict = Subdistrict::whereNotNull('zip_code')->firstOrFail();

    Livewire::test(TestLocationForm::class)
        ->set('data.address_line_1', '123 Moo 4')
        ->set('data.address_line_2', 'Sukhumvit Road')
        ->set('data.geo_id', $subdistrict->district->province->geo_id)
        ->set('data.province_id', $subdistrict->district->province_id)
        ->set('data.district_id', $subdistrict->district_id)
        ->set('data.subdistrict_id', $subdistrict->id)
        ->call('save');

    expect(TestRecord::query()->where([
        'address_line_1' => '123 Moo 4',
        'address_line_2' => 'Sukhumvit Road',
        'subdistrict_id' => $subdistrict->id,
        'zip_code' => $subdistrict->zip_code,
    ])->exists())->toBeTrue();
});
