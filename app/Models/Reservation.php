<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Add this import
use Illuminate\Database\Eloquent\Model;
class Reservation extends Model
{
        use HasFactory; 


        protected $fillable = ['user_id', 'name', 'phone', 'pain_area', 'reservation_date', 'reservation_time', 'status'];

public function user()
{
    return $this->belongsTo(User::class);
}
}
