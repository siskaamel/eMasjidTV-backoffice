<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('masjids', 'kecamatan_id')) {
            Schema::table('masjids', function (Blueprint $table) {
                $table->string('kecamatan_id', 13)
                    ->nullable()
                    ->after('alamat');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('masjids', 'kecamatan_id')) {
            Schema::table('masjids', function (Blueprint $table) {
                $table->dropColumn('kecamatan_id');
            });
        }
    }
};