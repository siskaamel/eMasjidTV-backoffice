
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE contents
            MODIFY type ENUM(
                'quote',
                'image',
                'video',
                'audio',
                'youtube',
                'stream'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE contents
            MODIFY type ENUM(
                'quote',
                'image',
                'video',
                'audio'
            ) NOT NULL
        ");
    }
};
