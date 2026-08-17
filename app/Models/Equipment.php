<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model
{
    use HasFactory;

   protected $table = 'equipment';

    protected $fillable = [
        'name',
        'qty_good',
        'qty_repair',
        'qty_replace'
    ];

    // Total quantity helper
    public function getTotalAttribute()
    {
        return $this->qty_good + $this->qty_repair + $this->qty_replace;
    }
}