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
        Schema::create('notification_reads', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | USER
            |--------------------------------------------------------------------------
            |
            | Status read/unread disimpan per user.
            | Karena 1 user hanya mengelola 1 masjid,
            | kita tidak perlu menyimpan masjid_id di sini.
            |
            */

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();


            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION KEY
            |--------------------------------------------------------------------------
            |
            | ID unik untuk membedakan setiap notifikasi.
            |
            | Contoh:
            |
            | content_15
            | device_offline_3
            |
            */

            $table->string('notification_key');


            /*
            |--------------------------------------------------------------------------
            | READ AT
            |--------------------------------------------------------------------------
            |
            | NULL  = belum dibaca
            | ADA   = sudah dibaca
            |
            */

            $table->timestamp('read_at')->nullable();


            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | UNIQUE
            |--------------------------------------------------------------------------
            |
            | Satu user hanya boleh memiliki satu record
            | untuk satu notification_key.
            |
            */

            $table->unique([
                'user_id',
                'notification_key'
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_reads');
    }
};