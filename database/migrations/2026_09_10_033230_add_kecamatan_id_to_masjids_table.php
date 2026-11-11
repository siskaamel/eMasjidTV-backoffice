<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->char('kecamatan_id', 7)
                ->nullable()
                ->after('alamat');

            $table->foreign('kecamatan_id')
                ->references('id')
                ->on('kecamatan')
                ->nullOnDelete();

            $table->index('kecamatan_id');
        });
    }

    public function down(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->dropForeign(['kecamatan_id']);
            $table->dropIndex(['kecamatan_id']);
            $table->dropColumn('kecamatan_id');
        });
    }
};