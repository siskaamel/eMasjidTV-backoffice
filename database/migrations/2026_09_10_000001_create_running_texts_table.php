<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('running_texts', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel masjids
            $table->foreignId('masjid_id')
                ->constrained()
                ->cascadeOnDelete();

            // Isi teks yang berjalan di TV
            $table->text('text');

            // Urutan tampil (kalau ada lebih dari 1 teks aktif)
            $table->integer('order_number')
                ->default(1);

            // Aktif / nonaktif tanpa perlu hapus data
            $table->boolean('is_active')
                ->default(true);

            // User pembuat
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('running_texts');
    }
};