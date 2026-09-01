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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            // Device ini milik masjid mana
            $table->foreignId('masjid_id')
                ->constrained('masjids')
                ->cascadeOnDelete();

            // Identitas device
            $table->string('nama');

            // Kode unik untuk mengidentifikasi TV
            $table->string('device_code')->unique();

            // Status TV
            $table->boolean('is_active')->default(true);

            // Menandakan kapan TV terakhir mengirim heartbeat
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};