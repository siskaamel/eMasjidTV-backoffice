<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus foreign key lama ke tabel kecamatan
        DB::statement("
            ALTER TABLE masjids
            DROP FOREIGN KEY masjids_kecamatan_id_foreign
        ");

        // Kode wilayah kecamatan seperti 72.01.24 membutuhkan
        // panjang lebih dari 7 karakter.
        DB::statement("
            ALTER TABLE masjids
            MODIFY kecamatan_id VARCHAR(13) NULL
        ");
    }

    public function down(): void
    {
        // Kembalikan ke struktur sebelumnya.
        DB::statement("
            ALTER TABLE masjids
            MODIFY kecamatan_id CHAR(7) NULL
        ");

        DB::statement("
            ALTER TABLE masjids
            ADD CONSTRAINT masjids_kecamatan_id_foreign
            FOREIGN KEY (kecamatan_id)
            REFERENCES kecamatan(id)
            ON DELETE SET NULL
        ");
    }
};