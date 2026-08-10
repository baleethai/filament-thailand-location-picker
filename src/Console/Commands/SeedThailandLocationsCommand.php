<?php

namespace Baleethai\ThailandPlugin\Console\Commands;

use Baleethai\ThailandPlugin\Database\Seeders\ThailandLocationSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeedThailandLocationsCommand extends Command
{
    protected $signature = 'thailand:seed';

    protected $description = 'Seed the geos, provinces, districts and subdistricts of Thailand';

    public function handle(): int
    {
        $tables = [
            config('thailand-plugin.tables.subdistricts', 'subdistricts'),
            config('thailand-plugin.tables.districts', 'districts'),
            config('thailand-plugin.tables.provinces', 'provinces'),
            config('thailand-plugin.tables.geos', 'geos'),
        ];

        if (Schema::hasTable($tables[0]) && DB::table($tables[0])->exists()) {
            if (! $this->confirm('Thailand location data already exists. Truncate and reseed?')) {
                $this->info('Skipped.');

                return self::SUCCESS;
            }

            foreach ($tables as $table) {
                DB::table($table)->truncate();
            }
        }

        $this->components->task('Seeding Thailand locations', fn () => (new ThailandLocationSeeder)->run());

        return self::SUCCESS;
    }
}
