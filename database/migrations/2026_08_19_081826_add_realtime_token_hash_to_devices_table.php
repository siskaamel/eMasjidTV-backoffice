<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->string('realtime_token_hash', 64)
                ->nullable()
                ->unique()
                ->after('device_code');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropUnique('devices_realtime_token_hash_unique');
            $table->dropColumn('realtime_token_hash');
        });
    }
};