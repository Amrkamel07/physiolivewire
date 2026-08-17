<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('patient_treatment_plans')) {
            Schema::create('patient_treatment_plans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('file_number');
                $table->string('body_part')->nullable();
                $table->text('diagnosis')->nullable();
                $table->unsignedInteger('total_sessions')->default(0);
                $table->unsignedInteger('completed_sessions')->default(0);
                $table->string('status')->default('active');
                $table->date('started_at')->nullable();
                $table->date('completed_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['patient_id', 'file_number']);
                $table->index(['patient_id', 'status']);
            });
        }

        if (! Schema::hasColumn('patient_progress_sessions', 'patient_treatment_plan_id')) {
            Schema::table('patient_progress_sessions', function (Blueprint $table) {
                $table->index('patient_id', 'patient_progress_sessions_patient_id_index');
            });

            Schema::table('patient_progress_sessions', function (Blueprint $table) {
                $table->dropUnique(['patient_id', 'session_number']);
                $table->foreignId('patient_treatment_plan_id')
                    ->nullable()
                    ->after('patient_id')
                    ->constrained('patient_treatment_plans')
                    ->nullOnDelete();
                $table->unique(['patient_treatment_plan_id', 'session_number'], 'progress_sessions_plan_session_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('patient_progress_sessions', 'patient_treatment_plan_id')) {
            Schema::table('patient_progress_sessions', function (Blueprint $table) {
                $table->dropUnique('progress_sessions_plan_session_unique');
                $table->dropConstrainedForeignId('patient_treatment_plan_id');
                $table->unique(['patient_id', 'session_number']);
            });
        }

        Schema::dropIfExists('patient_treatment_plans');
    }
};
