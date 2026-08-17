<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientProgressSession extends Model
{
    protected $fillable = [
        'patient_id',
        'patient_treatment_plan_id',
        'session_number',
        'session_date',
        'pain_before',
        'pain_after',
        'rom_before',
        'rom_after',
        'treated_area',
        'treatment_done',
        'home_program',
        'doctor_notes',
    ];

    protected $casts = [
        'session_date' => 'date',
        'pain_before' => 'integer',
        'pain_after' => 'integer',
        'rom_before' => 'integer',
        'rom_after' => 'integer',
        'session_number' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function treatmentPlan(): BelongsTo
    {
        return $this->belongsTo(PatientTreatmentPlan::class, 'patient_treatment_plan_id');
    }

    public function getPainImprovementAttribute(): int
    {
        return max(0, $this->pain_before - $this->pain_after);
    }

    public function getRomImprovementAttribute(): int
    {
        return max(0, $this->rom_after - $this->rom_before);
    }
}
