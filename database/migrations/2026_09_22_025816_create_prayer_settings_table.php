<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('prayer_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('masjid_id')
                ->constrained('masjids')
                ->cascadeOnDelete();

            $table->string('prayer_name', 20);

            // Durasi dalam menit
            $table->unsignedInteger('adzan_duration')->default(3);
            $table->unsignedInteger('iqomah_duration')->default(10);
            $table->unsignedInteger('prayer_mode_duration')->default(30);

            $table->timestamps();

            // Satu masjid hanya punya satu pengaturan
            // untuk setiap waktu sholat.
            $table->unique(['masjid_id', 'prayer_name']);
        });

        /*
        |--------------------------------------------------------------------------
        | Buat pengaturan default untuk masjid yang sudah ada
        |--------------------------------------------------------------------------
        */

        $masjidIds = DB::table('masjids')->pluck('id');

        $prayers = [
            'subuh',
            'dzuhur',
            'ashar',
            'maghrib',
            'isya',
        ];

        foreach ($masjidIds as $masjidId) {
            foreach ($prayers as $prayer) {
                DB::table('prayer_settings')->insert([
                    'masjid_id' => $masjidId,
                    'prayer_name' => $prayer,
                    'adzan_duration' => 3,
                    'iqomah_duration' => 10,
                    'prayer_mode_duration' => 30,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_settings');
    }
};