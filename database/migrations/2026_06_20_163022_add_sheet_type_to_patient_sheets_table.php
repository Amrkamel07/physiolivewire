<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_sheets', function (Blueprint $table) {
            if (! Schema::hasColumn('patient_sheets', 'sheet_type')) {
                $table->string('sheet_type')->default('lumbar')->after('patient_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('patient_sheets', function (Blueprint $table) {
            $table->dropColumn('sheet_type');
        });
    }
};