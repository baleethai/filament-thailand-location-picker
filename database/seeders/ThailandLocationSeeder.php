<?php

namespace Baleethai\ThailandPlugin\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThailandLocationSeeder extends Seeder
{
    protected const CHUNK_SIZE = 500;

    public function run(): void
    {
        $data = json_decode(
            file_get_contents(__DIR__.'/../../resources/data/thailand.json'),
            associative: true,
        );

        $this->insertRows(config('thailand-plugin.tables.geos', 'geos'), $data['geos']);
        $this->insertRows(config('thailand-plugin.tables.provinces', 'provinces'), $data['provinces']);
        $this->insertRows(config('thailand-plugin.tables.districts', 'districts'), $data['districts']);
        $this->insertRows(config('thailand-plugin.tables.subdistricts', 'subdistricts'), $data['subdistricts']);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    protected function insertRows(string $table, array $rows): void
    {
        $now = now();

        foreach (array_chunk($rows, static::CHUNK_SIZE) as $chunk) {
            DB::table($table)->insert(array_map(
                fn (array $row) => [...$row, 'created_at' => $now, 'updated_at' => $now],
                $chunk,
            ));
        }
    }
}
