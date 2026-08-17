<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientSheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'sheet_type',
        'items',
        'notes',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
