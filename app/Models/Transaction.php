<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'amount', 'category', 'notes', 'created_at', 'updated_at'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
