<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->nullable()
                ->constrained('reservation_templates')->nullOnDelete();
            $table->foreignId('sport_field_id')->constrained()->cascadeOnDelete();
            $table->morphs('reserver');
            $table->string('type');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->string('status');
            $table->decimal('total_cost', 8, 2)->default(0);
            $table->string('token', 100)->unique()->nullable();
            $table->timestamps();

            $table->index(['field_id', 'start_datetime', 'end_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
