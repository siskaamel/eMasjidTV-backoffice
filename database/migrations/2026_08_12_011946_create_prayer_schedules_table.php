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
        Schema::create('prayer_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masjid_id')
                ->constrainId('masjids')
                ->cascadeOnDelete();

            $table->date('date');
            $table->time('subuh');
            $table->time('dhuhur');
            $table->time('ashar');
            $table->time('maghrib');
            $table->time('isya');

            $table->string('source')->default('aladhan');
            $table->timestamps();


            //satu masjid hanya boleh mempnyai satu jadwal untuk tanggal yg sama
            $table->unique([
                'masjid_id',
                'date',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_schedules');
    }
};
