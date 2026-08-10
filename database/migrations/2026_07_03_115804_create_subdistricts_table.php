<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('thailand-plugin.tables.subdistricts', 'subdistricts'), function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained(config('thailand-plugin.tables.districts', 'districts'))->cascadeOnDelete();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->string('zip_code', 5)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('thailand-plugin.tables.subdistricts', 'subdistricts'));
    }
};
