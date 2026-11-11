<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->dropColumn([
                'theme_color',
                'theme_layout',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('masjids', function (Blueprint $table) {
            $table->string('theme_color')->default('dark_emerald');
            $table->string('theme_layout')->default('sidebar_left');
        });
    }
};