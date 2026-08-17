<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id', 
        'patient_id', 
        'appointment_date', 
        'status', 
        'amount'
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}