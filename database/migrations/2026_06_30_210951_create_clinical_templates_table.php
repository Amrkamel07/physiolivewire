<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_templates', function (Blueprint $table) {
            $table->id();

            $table->string('type'); 
            // treatment
            // home_exercise

            $table->string('title');
            $table->string('body_part')->nullable();
            $table->text('description');

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['type', 'is_active']);
            $table->index('body_part');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_templates');
    }
};