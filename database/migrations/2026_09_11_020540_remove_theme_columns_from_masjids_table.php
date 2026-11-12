<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [];

        if (Schema::hasColumn('masjids', 'theme_color')) {
            $columns[] = 'theme_color';
        }

        if (Schema::hasColumn('masjids', 'theme_layout')) {
            $columns[] = 'theme_layout';
        }

        if (!empty($columns)) {
            Schema::table('masjids', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
{
    $columns = [];

    if (!Schema::hasColumn('masjids', 'theme_color')) {
        $columns[] = 'theme_color';
    }

    if (!Schema::hasColumn('masjids', 'theme_layout')) {
        $columns[] = 'theme_layout';
    }

    if (!empty($columns)) {
        Schema::table('masjids', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column) {
                if ($column === 'theme_color') {
                    $table->string('theme_color')->default('dark_emerald');
                } elseif ($column === 'theme_layout') {
                    $table->string('theme_layout')->default('sidebar_left');
                }
            }
        });
    }
}
};
