<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'attendance_date',
        'check_in_time',
        'is_present',
        'lat',
        'lng',
        'is_near_clinic'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime:H:i',
        'is_present' => 'boolean',
        'is_near_clinic' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}