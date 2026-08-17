<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('reservations')
            ->where('status', 'attended')
            ->update(['status' => 'converted']);

        Schema::table('reservations', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'called',
                'converted',
                'cancelled',
                'completed',
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'called',
                'converted',
                'cancelled',
                'attended',
                'completed',
            ])->default('pending')->change();
        });
    }
};
