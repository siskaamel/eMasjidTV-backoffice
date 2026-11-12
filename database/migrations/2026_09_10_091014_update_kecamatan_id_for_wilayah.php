<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE masjids
            MODIFY kecamatan_id VARCHAR(13) NULL
        ");

        Schema::table('masjids', function (Blueprint $table) {
            $table->foreign('kecamatan_id')
                ->references('kode')
                ->on('wilayah')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->dropForeign(['kecamatan_id']);
        });
    }
};