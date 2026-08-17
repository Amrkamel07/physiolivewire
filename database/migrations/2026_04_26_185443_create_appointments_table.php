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
        Schema::create('appointments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->onDelete('cascade');
    $table->dateTime('appointment_date');
    $table->enum('status', ['reserved', 'confirmed', 'completed', 'cancelled'])->default('reserved');
    $table->decimal('amount', 10, 2); 
    $table->timestamps();
    $table->foreignId('transaction_id')->nullable()->constrained('transactions')->onDelete('set null');

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
