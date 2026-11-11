<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $columns = [
                'thumbnail',
                'duration',
                'order_number',
                'schedule_start',
                'schedule_end',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('contents', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            if (!Schema::hasColumn('contents', 'thumbnail')) {
                $table->string('thumbnail')->nullable();
            }

            if (!Schema::hasColumn('contents', 'duration')) {
                $table->integer('duration')->nullable();
            }

            if (!Schema::hasColumn('contents', 'order_number')) {
                $table->integer('order_number')->nullable();
            }

            if (!Schema::hasColumn('contents', 'schedule_start')) {
                $table->dateTime('schedule_start')->nullable();
            }

            if (!Schema::hasColumn('contents', 'schedule_end')) {
                $table->dateTime('schedule_end')->nullable();
            }
        });
    }
};