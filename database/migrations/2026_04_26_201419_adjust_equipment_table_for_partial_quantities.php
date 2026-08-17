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
       Schema::table('equipment', function (Blueprint $table) {
    // Drop the old single quantity and status
    $table->dropColumn(['quantity', 'status']);
    
    // Add separate counters for each state
    $table->integer('qty_good')->default(0);
    $table->integer('qty_repair')->default(0);
    $table->integer('qty_replace')->default(0);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            //
        });
    }
};
