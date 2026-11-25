
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_releases', function (Blueprint $table) {
            $table->id();

            $table->string('version_name', 50);
            $table->unsignedBigInteger('version_code');

            $table->string('platform', 30)->default('android_tv');

            $table->string('apk_path');
            $table->unsignedBigInteger('apk_size');
            $table->char('apk_sha256', 64);

            $table->text('changelog')->nullable();

            $table->boolean('is_active')->default(false);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['platform', 'version_code'],
                'app_releases_platform_version_unique'
            );

            $table->index(['platform', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_releases');
    }
};
