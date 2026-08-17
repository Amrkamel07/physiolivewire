<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientTreatmentPlan extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'patient_id',
        'file_number',
        'body_part',
        'diagnosis',
        'total_sessions',
        'completed_sessions',
        'status',
        'started_at',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'file_number' => 'integer',
        'total_sessions' => 'integer',
        'completed_sessions' => 'integer',
        'started_at' => 'date',
        'completed_at' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function progressSessions(): HasMany
    {
        return $this->hasMany(PatientProgressSession::class)->orderBy('session_number');
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->status === self::STATUS_COMPLETED
            || ($this->total_sessions > 0 && $this->completed_sessions >= $this->total_sessions);
    }
}
