<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_progress_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('session_number');

            $table->date('session_date')->nullable();

            // Pain scale from 0 to 10
            $table->unsignedTinyInteger('pain_before')->default(0);
            $table->unsignedTinyInteger('pain_after')->default(0);

            // Range of Motion in degrees
            $table->unsignedSmallInteger('rom_before')->default(0);
            $table->unsignedSmallInteger('rom_after')->default(0);

            $table->string('treated_area')->nullable();
            $table->text('treatment_done')->nullable();
            $table->text('home_program')->nullable();
            $table->text('doctor_notes')->nullable();

            $table->timestamps();

            $table->unique(['patient_id', 'session_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_progress_sessions');
    }
};