<?php

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Baleethai\ThailandPlugin\Tests\Fixtures\TestLocationForm;
use Livewire\Livewire;

beforeEach(function () {
    (new ThailandLocationSeeder)->run();
});

it('renders field labels in english by default', function () {
    app()->setLocale('en');

    Livewire::test(TestLocationForm::class)
        ->assertSee('Region')
        ->assertSee('Province')
        ->assertSee('District')
        ->assertSee('Subdistrict')
        ->assertSee('Zip Code');
});

it('renders field labels in thai when the app locale is th', function () {
    app()->setLocale('th');

    Livewire::test(TestLocationForm::class)
        ->assertSee('ภาค')
        ->assertSee('จังหวัด')
        ->assertSee('อำเภอ/เขต')
        ->assertSee('ตำบล/แขวง')
        ->assertSee('รหัสไปรษณีย์');
});
