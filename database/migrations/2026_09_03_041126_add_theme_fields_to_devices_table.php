<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('devices', function (Blueprint $table) {
        $table->string('theme_color')->nullable()->after('is_active');
        $table->string('theme_layout')->nullable()->after('theme_color');
        $table->json('modules')->nullable()->after('theme_layout');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('devices', function (Blueprint $table) {
        $table->dropColumn([
            'theme_color',
            'theme_layout',
            'modules',
        ]);
    });
}
};
