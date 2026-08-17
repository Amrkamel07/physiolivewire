<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\PatientProgressSession;
use App\Models\PatientTreatmentPlan;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'medical_condition',
        'total_sessions',
        'completed_sessions',
        'age',
        'body_part',
    ];

    public function sheets(): HasMany
    {
        return $this->hasMany(PatientSheet::class)->latest();
    }

    public function latestSheet(): HasOne
    {
        return $this->hasOne(PatientSheet::class)->latestOfMany();
    }
    public function progressSessions(): HasMany
{
    return $this->hasMany(PatientProgressSession::class)->orderBy('session_number');
}

public function latestProgressSession()
{
    return $this->hasOne(PatientProgressSession::class)->latestOfMany();
}

public function treatmentPlans(): HasMany
{
    return $this->hasMany(PatientTreatmentPlan::class)->orderByDesc('file_number');
}

public function activeTreatmentPlan(): HasOne
{
    return $this->hasOne(PatientTreatmentPlan::class)
        ->where('status', PatientTreatmentPlan::STATUS_ACTIVE)
        ->latestOfMany('file_number');
}
}
