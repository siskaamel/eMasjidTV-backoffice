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
    Schema::create('contents', function (Blueprint $table) {

        $table->id();


        // Relasi ke tabel masjids
        $table->foreignId('masjid_id')
            ->constrained()
            ->cascadeOnDelete();


        // Judul konten
        $table->string('title');


        // Jenis konten
        // text, image, video
        $table->enum('type', [
            'text',
            'image',
            'video'
        ]);


        // Jika konten berupa tulisan
        $table->text('content_text')
            ->nullable();


        // Lokasi file gambar/video
        $table->string('file_path')
            ->nullable();


        // Preview gambar video
        $table->string('thumbnail')
            ->nullable();


        // Lama tampil di TV (detik)
        $table->integer('duration')
            ->default(10);


        // Urutan playlist
        $table->integer('order_number')
            ->default(1);


        // Konten aktif atau tidak
        $table->boolean('is_active')
            ->default(true);


        // Jadwal tampil (opsional)
        $table->timestamp('schedule_start')
            ->nullable();

        $table->timestamp('schedule_end')
            ->nullable();


        // User pembuat konten
        $table->foreignId('created_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();


        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
