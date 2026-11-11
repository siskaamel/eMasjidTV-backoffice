<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'masjids',
            function (Blueprint $table) {

                $table->string(
                    'type_jadwal_sholat',
                    20
                )
                    ->default('nasional')
                    ->after('timezone');
            }
        );
    }


    public function down(): void
    {
        Schema::table(
            'masjids',
            function (Blueprint $table) {

                $table->dropColumn(
                    'jadwal_sholat'
                );
            }
        );
    }
};