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
        Schema::create('sport_fields', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('image_url')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->json('opening_hours')->nullable();
            $table->unsignedSmallInteger('min_booking_duration')->nullable(); // saved in minutes
            $table->unsignedSmallInteger('max_booking_duration')->nullable();
            $table->json('contact_information')->nullable();
            $table->text('rules')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sport_fields');
    }
};
