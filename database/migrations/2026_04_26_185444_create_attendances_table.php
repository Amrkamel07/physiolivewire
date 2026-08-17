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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('attendance_date');
            $table->time('check_in_time')->nullable();
            $table->boolean('is_present')->default(false);
            
            // الحقول الجديدة لدعم الـ Geolocation API
            // نستخدم decimal لضمان دقة الإحداثيات الجغرافية
            $table->decimal('lat', 10, 8)->nullable(); // خط العرض
            $table->decimal('lng', 11, 8)->nullable(); // خط الطول
            
            // حقل لتحديد ما إذا كان الموظف داخل النطاق الأخضر (قريب) أم لا
            $table->boolean('is_near_clinic')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};