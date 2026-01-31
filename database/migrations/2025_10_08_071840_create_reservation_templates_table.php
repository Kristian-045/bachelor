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
        Schema::create('reservation_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->foreignId('sport_field_id')->constrained()->cascadeOnDelete();
            $table->morphs('reserver');
            $table->string('type');
            $table->date('from_date')->nullable();
            $table->date('until_date')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->json('days_of_week');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('generated_until_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_reservations');
    }
};
