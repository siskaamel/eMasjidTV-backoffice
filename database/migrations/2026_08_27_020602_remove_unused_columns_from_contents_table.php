public function up(): void
{
    Schema::table('contents', function (Blueprint $table) {
        $table->dropColumn([
            'thumbnail', 
            'duration', 
            'order_number', 
            'schedule_start', 
            'schedule_end'
        ]);
    });
}

public function down(): void
{
    Schema::table('contents', function (Blueprint $table) {
        $table->string('thumbnail')->nullable();
        $table->integer('duration')->nullable();
        $table->integer('order_number')->nullable();
        $table->dateTime('schedule_start')->nullable();
        $table->dateTime('schedule_end')->nullable();
    });
}