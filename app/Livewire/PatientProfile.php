<?php

namespace App\Livewire;

use App\Models\ClinicalTemplate;
use App\Models\Patient;
use App\Models\PatientProgressSession;
use App\Models\PatientTreatmentPlan;
use Livewire\Component;

class PatientProfile extends Component
{
    public Patient $patient;

    public array $sessionForm = [
        'session_date' => '',
        'pain_before' => 1,
        'pain_after' => 1,
        'rom_before' => 5,
        'rom_after' => 5,
        'treated_area' => '',
        'treatment_done' => '',
        'home_program' => '',
        'doctor_notes' => '',
    ];

    public string $selectedTreatmentTemplate = '';

    public string $selectedHomeExerciseTemplate = '';

    public ?int $selectedTreatmentPlanId = null;

    public array $planForm = [
        'body_part' => '',
        'diagnosis' => '',
        'total_sessions' => 0,
        'notes' => '',
    ];

    protected function rules(): array
    {
        return [
            'sessionForm.session_date' => ['required', 'date'],
            'sessionForm.pain_before' => ['required', 'integer', 'min:1', 'max:10'],
            'sessionForm.pain_after' => ['required', 'integer', 'min:1', 'max:10'],
            'sessionForm.rom_before' => ['required', 'integer', 'min:5', 'max:130'],
            'sessionForm.rom_after' => ['required', 'integer', 'min:5', 'max:130'],
            'sessionForm.treated_area' => ['nullable', 'string', 'max:255'],
            'sessionForm.treatment_done' => ['nullable', 'string', 'max:3000'],
            'sessionForm.home_program' => ['nullable', 'string', 'max:3000'],
            'sessionForm.doctor_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    protected array $validationAttributes = [
        'sessionForm.session_date' => 'تاريخ الجلسة',
        'sessionForm.pain_before' => 'الألم قبل الجلسة',
        'sessionForm.pain_after' => 'الألم بعد الجلسة',
        'sessionForm.rom_before' => 'المدى الحركي قبل الجلسة',
        'sessionForm.rom_after' => 'المدى الحركي بعد الجلسة',
        'sessionForm.treated_area' => 'المنطقة المصابة',
        'sessionForm.treatment_done' => 'العلاج المنفذ',
        'sessionForm.home_program' => 'البرنامج المنزلي',
        'sessionForm.doctor_notes' => 'ملاحظات الطبيب',
    ];

    public function getCurrentTreatmentPlanProperty(): ?PatientTreatmentPlan
    {
        if ($this->selectedTreatmentPlanId) {
            $selectedPlan = $this->patient->treatmentPlans->firstWhere('id', $this->selectedTreatmentPlanId);

            if ($selectedPlan) {
                return $selectedPlan;
            }
        }

        return $this->patient->treatmentPlans
            ->firstWhere('status', PatientTreatmentPlan::STATUS_ACTIVE)
            ?? $this->patient->treatmentPlans->sortByDesc('file_number')->first();
    }

    public function getCanStartNewTreatmentPlanProperty(): bool
    {
        return true;
    }

    public function getBodyPartOptionsProperty(): array
    {
        return [
            'الرأس والرقبة' => [
                'TMJ / مفصل الفك',
                'Headache / صداع عضلي',
                'Cervical Spine / فقرات الرقبة',
                'Neck / الرقبة',
                'Upper Trapezius / العضلة شبه المنحرفة',
            ],
            'الظهر والحوض' => [
                'Thoracic Spine / فقرات الظهر',
                'Ribs / الضلوع',
                'Lumbar Spine / أسفل الظهر',
                'Lower Back / المنطقة القطنية',
                'Sacroiliac Joint / مفصل الحوض الخلفي',
                'Pelvis / الحوض',
                'Coccyx / العصعص',
            ],
            'الطرف العلوي' => [
                'Shoulder / الكتف',
                'Scapula / لوح الكتف',
                'Clavicle / الترقوة',
                'Arm / الذراع',
                'Elbow / الكوع',
                'Forearm / الساعد',
                'Wrist / الرسغ',
                'Hand / اليد',
                'Thumb / الإبهام',
                'Index Finger / السبابة',
                'Middle Finger / الوسطى',
                'Ring Finger / البنصر',
                'Little Finger / الخنصر',
                'Fingers / أصابع اليد',
            ],
            'الطرف السفلي' => [
                'Hip / مفصل الفخذ',
                'Groin / المنطقة الإربية',
                'Gluteal Region / المقعدة',
                'Thigh / الفخذ',
                'Hamstring / العضلات الخلفية للفخذ',
                'Quadriceps / العضلات الأمامية للفخذ',
                'Knee / الركبة',
                'Patella / صابونة الركبة',
                'Calf / السمانة',
                'Shin / عظمة الساق',
                'Ankle / الكاحل',
                'Achilles Tendon / وتر أكيلس',
                'Heel / الكعب',
                'Foot / القدم',
                'Plantar Fascia / اللفافة الأخمصية',
                'Big Toe / إصبع القدم الكبير',
                'Second Toe / إصبع القدم الثاني',
                'Third Toe / إصبع القدم الثالث',
                'Fourth Toe / إصبع القدم الرابع',
                'Little Toe / إصبع القدم الصغير',
                'Toes / أصابع القدم',
            ],
            'تأهيل عام' => [
                'Posture / القوام',
                'Balance / الاتزان',
                'Gait Training / تدريب المشي',
                'Neurological Rehabilitation / تأهيل عصبي',
                'Post-operative Rehabilitation / تأهيل بعد عملية',
                'Sports Injury / إصابة رياضية',
                'General Conditioning / لياقة وتأهيل عام',
            ],
        ];
    }

    public function getBodyPartOptionValuesProperty(): array
    {
        return collect($this->bodyPartOptions)
            ->flatten()
            ->values()
            ->toArray();
    }

    public function mount(Patient $patient): void
    {
        $this->patient = $patient->load([
            'sheets',
            'progressSessions',
            'treatmentPlans.progressSessions',
        ]);

        $this->ensureTreatmentPlan();
        $this->selectedTreatmentPlanId = $this->lastSelectedTreatmentPlanId()
            ?? $this->currentTreatmentPlan?->id;
        $this->resetSessionForm();
    }

    private function selectedTreatmentPlanSessionKey(): string
    {
        return 'patients.' . $this->patient->id . '.selected_treatment_plan_id';
    }

    private function lastSelectedTreatmentPlanId(): ?int
    {
        $planId = session($this->selectedTreatmentPlanSessionKey());

        if (! $planId) {
            return null;
        }

        return $this->patient->treatmentPlans->contains('id', (int) $planId)
            ? (int) $planId
            : null;
    }

    private function ensureTreatmentPlan(): void
    {
        if ($this->patient->treatmentPlans->isNotEmpty()) {
            return;
        }

        $completedSessions = $this->patient->progressSessions()->count();
        $totalSessions = (int) $this->patient->total_sessions;
        $isCompleted = $totalSessions > 0 && $completedSessions >= $totalSessions;

        $plan = $this->patient->treatmentPlans()->create([
            'file_number' => 1,
            'body_part' => $this->patient->body_part,
            'diagnosis' => $this->patient->medical_condition,
            'total_sessions' => $totalSessions,
            'completed_sessions' => $completedSessions,
            'status' => $isCompleted ? PatientTreatmentPlan::STATUS_COMPLETED : PatientTreatmentPlan::STATUS_ACTIVE,
            'started_at' => $this->patient->created_at?->toDateString() ?? now()->format('Y-m-d'),
            'completed_at' => $isCompleted ? now()->format('Y-m-d') : null,
            'notes' => 'تم إنشاء الملف تلقائياً من بيانات المريض القديمة.',
        ]);

        $this->patient->progressSessions()
            ->whereNull('patient_treatment_plan_id')
            ->update(['patient_treatment_plan_id' => $plan->id]);

        $this->refreshPatient();
    }

    public function switchTreatmentPlan(int $planId): void
    {
        $plan = $this->patient->treatmentPlans->firstWhere('id', $planId);

        if (! $plan) {
            return;
        }

        $this->selectedTreatmentPlanId = $plan->id;
        session([$this->selectedTreatmentPlanSessionKey() => $plan->id]);
        $this->resetSessionForm();
    }

    public function resetSessionForm(): void
    {
        $plan = $this->currentTreatmentPlan;

        $lastSession = $plan?->progressSessions()
            ->latest('session_number')
            ->first();

        $this->sessionForm = [
            'session_date' => now()->format('Y-m-d'),
            'pain_before' => $this->normalizePainValue($lastSession?->pain_after),
            'pain_after' => $this->normalizePainValue($lastSession?->pain_after),
            'rom_before' => $this->normalizeRomValue($lastSession?->rom_after),
            'rom_after' => $this->normalizeRomValue($lastSession?->rom_after),
            'treated_area' => $this->normalizeBodyPartOption($lastSession?->treated_area ?? ($plan?->body_part ?? $this->patient->body_part ?? '')),
            'treatment_done' => $lastSession?->treatment_done ?? '',
            'home_program' => $lastSession?->home_program ?? '',
            'doctor_notes' => $lastSession?->doctor_notes ?? '',
        ];

        $this->selectedTreatmentTemplate = '';
        $this->selectedHomeExerciseTemplate = '';

        $this->resetValidation();
    }

    private function normalizePainValue(?int $value): int
    {
        return min(10, max(1, (int) ($value ?? 1)));
    }

    private function normalizeRomValue(?int $value): int
    {
        $value = min(130, max(5, (int) ($value ?? 5)));

        return (int) (round($value / 5) * 5);
    }

    private function normalizeBodyPartOption(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '' || in_array($value, $this->bodyPartOptionValues, true)) {
            return $value;
        }

        $aliases = [
            'knee' => 'Knee / الركبة',
            'shoulder' => 'Shoulder / الكتف',
            'neck' => 'Neck / الرقبة',
            'cervical' => 'Cervical Spine / فقرات الرقبة',
            'lower back' => 'Lower Back / المنطقة القطنية',
            'low back' => 'Lower Back / المنطقة القطنية',
            'lumbar' => 'Lumbar Spine / أسفل الظهر',
            'ankle' => 'Ankle / الكاحل',
            'foot' => 'Foot / القدم',
            'heel' => 'Heel / الكعب',
            'hip' => 'Hip / مفصل الفخذ',
            'elbow' => 'Elbow / الكوع',
            'wrist' => 'Wrist / الرسغ',
            'hand' => 'Hand / اليد',
            'finger' => 'Fingers / أصابع اليد',
            'fingers' => 'Fingers / أصابع اليد',
            'thumb' => 'Thumb / الإبهام',
            'toe' => 'Toes / أصابع القدم',
            'toes' => 'Toes / أصابع القدم',
        ];

        return $aliases[strtolower($value)] ?? $value;
    }

    public function resetPlanForm(): void
    {
        $this->planForm = [
            'body_part' => '',
            'diagnosis' => '',
            'total_sessions' => 0,
            'notes' => '',
        ];

        $this->resetValidation();
    }

    public function saveSession(): void
    {
        $this->validate();

        $plan = $this->currentTreatmentPlan;

        if (! $plan) {
            $this->addError('sessionForm.session_date', 'ابدأ خطة علاجية أولاً.');
            return;
        }

        if ($plan->is_completed) {
            $this->addError('sessionForm.session_date', 'الخطة الحالية مكتملة. ابدأ خطة جديدة لتسجيل جلسات جديدة.');
            return;
        }

        $currentSessionsCount = $plan->progressSessions()->count();

        if ($plan->total_sessions > 0 && $currentSessionsCount >= $plan->total_sessions) {
            $this->completeTreatmentPlan($plan);
            $this->addError('sessionForm.session_date', 'تم تسجيل كل جلسات الخطة العلاجية بالفعل. ابدأ خطة جديدة.');
            return;
        }

        $nextSessionNumber = $currentSessionsCount + 1;

        PatientProgressSession::create([
            'patient_id' => $this->patient->id,
            'patient_treatment_plan_id' => $plan->id,
            'session_number' => $nextSessionNumber,
            'session_date' => $this->sessionForm['session_date'],
            'pain_before' => (int) $this->sessionForm['pain_before'],
            'pain_after' => (int) $this->sessionForm['pain_after'],
            'rom_before' => (int) $this->sessionForm['rom_before'],
            'rom_after' => (int) $this->sessionForm['rom_after'],
            'treated_area' => trim((string) $this->sessionForm['treated_area']),
            'treatment_done' => trim((string) $this->sessionForm['treatment_done']),
            'home_program' => trim((string) $this->sessionForm['home_program']),
            'doctor_notes' => trim((string) $this->sessionForm['doctor_notes']),
        ]);

        $this->syncTreatmentPlanProgress($plan);

        $this->refreshPatient();
        $this->resetSessionForm();

        session()->flash('success', 'تم حفظ تقييم الجلسة بنجاح.');
    }

    public function deleteSession(int $sessionId): void
    {
        $plan = $this->currentTreatmentPlan;

        if (! $plan) {
            return;
        }

        $session = $plan
            ->progressSessions()
            ->whereKey($sessionId)
            ->firstOrFail();

        $session->delete();

        $sessions = $plan
            ->progressSessions()
            ->orderBy('session_number')
            ->get();

        foreach ($sessions as $index => $progressSession) {
            $progressSession->update([
                'session_number' => $index + 1,
            ]);
        }

        $plan->update([
            'completed_sessions' => $sessions->count(),
            'status' => PatientTreatmentPlan::STATUS_ACTIVE,
            'completed_at' => null,
        ]);

        $this->syncPatientFromPlan($plan->fresh());

        $this->refreshPatient();
        $this->resetSessionForm();

        session()->flash('success', 'تم حذف الجلسة وإعادة ترتيب الجلسات.');
    }

    public function applyClinicalTemplate(int $templateId, string $target): void
    {
        if (! in_array($target, ['treatment_done', 'home_program'], true)) {
            return;
        }

        $expectedType = $target === 'treatment_done'
            ? ClinicalTemplate::TYPE_TREATMENT
            : ClinicalTemplate::TYPE_HOME_EXERCISE;

        $template = ClinicalTemplate::query()
            ->where('is_active', true)
            ->where('type', $expectedType)
            ->findOrFail($templateId);

        $field = 'sessionForm.' . $target;
        $currentValue = trim((string) $this->sessionForm[$target]);
        $templateText = trim($template->description);

        $this->sessionForm[$target] = $currentValue
            ? $currentValue . "\n\n" . $templateText
            : $templateText;

        $this->resetValidation($field);
    }

    public function applySelectedTreatmentTemplate(): void
    {
        if ($this->selectedTreatmentTemplate === '') {
            $this->addError('selectedTreatmentTemplate', 'اختر قالب علاج أولاً.');
            return;
        }

        $this->applyClinicalTemplate((int) $this->selectedTreatmentTemplate, 'treatment_done');
        $this->selectedTreatmentTemplate = '';
    }

    public function applySelectedHomeExerciseTemplate(): void
    {
        if ($this->selectedHomeExerciseTemplate === '') {
            $this->addError('selectedHomeExerciseTemplate', 'اختر قالب برنامج منزلي أولاً.');
            return;
        }

        $this->applyClinicalTemplate((int) $this->selectedHomeExerciseTemplate, 'home_program');
        $this->selectedHomeExerciseTemplate = '';
    }

    public function startNewTreatmentPlan(): void
    {
        $validated = $this->validate([
            'planForm.body_part' => ['required', 'string', 'max:255'],
            'planForm.diagnosis' => ['nullable', 'string', 'max:3000'],
            'planForm.total_sessions' => ['required', 'integer', 'min:1', 'max:300'],
            'planForm.notes' => ['nullable', 'string', 'max:3000'],
        ], [], [
            'planForm.body_part' => 'مكان الإصابة',
            'planForm.diagnosis' => 'التشخيص',
            'planForm.total_sessions' => 'عدد الجلسات',
            'planForm.notes' => 'ملاحظات الخطة',
        ]);

        $nextFileNumber = ((int) $this->patient->treatmentPlans()->max('file_number')) + 1;

        $plan = $this->patient->treatmentPlans()->create([
            'file_number' => $nextFileNumber,
            'body_part' => trim($validated['planForm']['body_part']),
            'diagnosis' => trim((string) $validated['planForm']['diagnosis']),
            'total_sessions' => (int) $validated['planForm']['total_sessions'],
            'completed_sessions' => 0,
            'status' => PatientTreatmentPlan::STATUS_ACTIVE,
            'started_at' => now()->format('Y-m-d'),
            'notes' => trim((string) $validated['planForm']['notes']),
        ]);

        $this->syncPatientFromPlan($plan);
        $this->selectedTreatmentPlanId = $plan->id;
        session([$this->selectedTreatmentPlanSessionKey() => $plan->id]);
        $this->refreshPatient();
        $this->selectedTreatmentPlanId = $plan->id;
        $this->resetPlanForm();
        $this->resetSessionForm();

        session()->flash('success', 'تم إنشاء ملف علاجي جديد رقم ' . $nextFileNumber . ' بنجاح.');
    }

    private function syncTreatmentPlanProgress(PatientTreatmentPlan $plan): void
    {
        $completedSessions = $plan->progressSessions()->count();

        $plan->update([
            'completed_sessions' => $completedSessions,
            'status' => $plan->total_sessions > 0 && $completedSessions >= $plan->total_sessions
                ? PatientTreatmentPlan::STATUS_COMPLETED
                : PatientTreatmentPlan::STATUS_ACTIVE,
            'completed_at' => $plan->total_sessions > 0 && $completedSessions >= $plan->total_sessions
                ? now()->format('Y-m-d')
                : null,
        ]);

        $this->syncPatientFromPlan($plan->fresh());
    }

    private function completeTreatmentPlan(PatientTreatmentPlan $plan): void
    {
        $plan->update([
            'status' => PatientTreatmentPlan::STATUS_COMPLETED,
            'completed_sessions' => $plan->progressSessions()->count(),
            'completed_at' => $plan->completed_at ?? now()->format('Y-m-d'),
        ]);

        $this->syncPatientFromPlan($plan->fresh());
    }

    private function syncPatientFromPlan(PatientTreatmentPlan $plan): void
    {
        $this->patient->update([
            'body_part' => $plan->body_part,
            'medical_condition' => $plan->diagnosis,
            'total_sessions' => $plan->total_sessions,
            'completed_sessions' => $plan->completed_sessions,
        ]);
    }

    private function refreshPatient(): void
    {
        $this->patient = $this->patient->fresh([
            'sheets',
            'progressSessions',
            'treatmentPlans.progressSessions',
        ]);
    }

    public function getProgressSummaryProperty(): array
    {
        $plan = $this->currentTreatmentPlan;
        $sessions = $plan?->progressSessions ?? collect();

        $completed = $sessions->count();
        $totalSessions = (int) ($plan?->total_sessions ?? 0);
        $totalForPercentage = max(1, $totalSessions);
        $percentage = min(100, round(($completed / $totalForPercentage) * 100));

        $firstSession = $sessions->first();
        $lastSession = $sessions->last();

        $initialPain = (int) ($firstSession?->pain_before ?? 0);
        $lastPain = (int) ($lastSession?->pain_after ?? 0);

        $initialRom = (int) ($firstSession?->rom_before ?? 0);
        $lastRom = (int) ($lastSession?->rom_after ?? 0);

        $painImprovement = max(0, $initialPain - $lastPain);
        $romImprovement = max(0, $lastRom - $initialRom);

        $painImprovementPercentage = $initialPain > 0
            ? min(100, round(($painImprovement / $initialPain) * 100))
            : 0;

        $romImprovementPercentage = $initialRom > 0
            ? round(($romImprovement / $initialRom) * 100)
            : 0;

        $averagePainBefore = round((float) $sessions->avg('pain_before'), 1);
        $averagePainAfter = round((float) $sessions->avg('pain_after'), 1);
        $averageRomBefore = round((float) $sessions->avg('rom_before'), 1);
        $averageRomAfter = round((float) $sessions->avg('rom_after'), 1);

        $lastPainChange = $lastSession
            ? max(0, (int) $lastSession->pain_before - (int) $lastSession->pain_after)
            : 0;

        $lastRomChange = $lastSession
            ? max(0, (int) $lastSession->rom_after - (int) $lastSession->rom_before)
            : 0;

        return [
            'completed' => $completed,
            'total' => $totalSessions,
            'remaining' => max(0, $totalSessions - $completed),
            'percentage' => $percentage,
            'is_finished' => $totalSessions > 0 && $completed >= $totalSessions,

            'initial_pain' => $initialPain,
            'last_pain' => $lastPain,
            'pain_improvement' => $painImprovement,
            'pain_improvement_percentage' => $painImprovementPercentage,

            'initial_rom' => $initialRom,
            'last_rom' => $lastRom,
            'rom_improvement' => $romImprovement,
            'rom_improvement_percentage' => $romImprovementPercentage,

            'average_pain_before' => $averagePainBefore,
            'average_pain_after' => $averagePainAfter,
            'average_rom_before' => $averageRomBefore,
            'average_rom_after' => $averageRomAfter,

            'last_session' => $lastSession,
            'last_pain_change' => $lastPainChange,
            'last_rom_change' => $lastRomChange,

            'pain_status' => $this->painStatus($lastPain),
            'outcome_grade' => $this->outcomeGrade($painImprovementPercentage, $romImprovement),
            'clinical_result' => $this->clinicalResult($painImprovement, $romImprovement, $percentage),
            'clinical_alerts' => $this->clinicalAlerts($completed, $totalSessions, $lastPain, $painImprovement, $romImprovement),
        ];
    }

    public function getChartDataProperty(): array
    {
        $plan = $this->currentTreatmentPlan;
        $sessions = $plan?->progressSessions ?? collect();

        return [
            'labels' => $sessions
                ->map(fn ($session) => 'S' . $session->session_number)
                ->values()
                ->toArray(),

            'pain_before' => $sessions
                ->pluck('pain_before')
                ->map(fn ($value) => (int) $value)
                ->values()
                ->toArray(),

            'pain_after' => $sessions
                ->pluck('pain_after')
                ->map(fn ($value) => (int) $value)
                ->values()
                ->toArray(),

            'rom_before' => $sessions
                ->pluck('rom_before')
                ->map(fn ($value) => (int) $value)
                ->values()
                ->toArray(),

            'rom_after' => $sessions
                ->pluck('rom_after')
                ->map(fn ($value) => (int) $value)
                ->values()
                ->toArray(),

            'completed' => $sessions->count(),

            'remaining' => max(
                0,
                (int) ($plan?->total_sessions ?? 0) - $sessions->count()
            ),
        ];
    }

    private function painStatus(int $pain): array
    {
        if ($pain <= 2) {
            return [
                'label' => 'Mild / بسيط',
                'class' => 'text-emerald-300 bg-emerald-500/10 border-emerald-500/20',
            ];
        }

        if ($pain <= 5) {
            return [
                'label' => 'Moderate / متوسط',
                'class' => 'text-amber-300 bg-amber-500/10 border-amber-500/20',
            ];
        }

        return [
            'label' => 'Severe / شديد',
            'class' => 'text-rose-300 bg-rose-500/10 border-rose-500/20',
        ];
    }

    private function outcomeGrade(int $painImprovementPercentage, int $romImprovement): array
    {
        if ($painImprovementPercentage >= 70 && $romImprovement >= 35) {
            return [
                'label' => 'Excellent Outcome',
                'description' => 'استجابة ممتازة للخطة العلاجية.',
                'class' => 'text-emerald-300 bg-emerald-500/10 border-emerald-500/20',
            ];
        }

        if ($painImprovementPercentage >= 45 && $romImprovement >= 20) {
            return [
                'label' => 'Good Outcome',
                'description' => 'تحسن جيد ويحتاج تثبيت النتائج.',
                'class' => 'text-blue-300 bg-blue-500/10 border-blue-500/20',
            ];
        }

        if ($painImprovementPercentage >= 20 || $romImprovement >= 10) {
            return [
                'label' => 'Fair Outcome',
                'description' => 'تحسن جزئي ويحتاج متابعة.',
                'class' => 'text-amber-300 bg-amber-500/10 border-amber-500/20',
            ];
        }

        return [
            'label' => 'Needs Reassessment',
            'description' => 'يفضل إعادة تقييم التشخيص والخطة.',
            'class' => 'text-rose-300 bg-rose-500/10 border-rose-500/20',
        ];
    }

    private function clinicalResult(int $painImprovement, int $romImprovement, int $completionPercentage): string
    {
        if ($completionPercentage < 100) {
            if ($painImprovement >= 3 || $romImprovement >= 15) {
                return 'الخطة العلاجية قيد المتابعة مع ظهور مؤشرات تحسن جيدة حتى الآن.';
            }

            return 'الخطة العلاجية ما زالت قيد المتابعة، ويُنصح بمراقبة الألم والمدى الحركي خلال الجلسات القادمة.';
        }

        if ($painImprovement >= 5 && $romImprovement >= 30) {
            return 'تحسن ممتاز في الألم والمدى الحركي، ويمكن إنهاء الخطة مع برنامج منزلي واضح ومتابعة عند الحاجة.';
        }

        if ($painImprovement >= 3 && $romImprovement >= 15) {
            return 'تحسن جيد ويُنصح بالاستمرار على برنامج منزلي وتمارين تقوية وتحكم حركي.';
        }

        if ($painImprovement >= 1 || $romImprovement >= 5) {
            return 'تحسن بسيط ويحتاج إلى متابعة أو إعادة تقييم الخطة العلاجية.';
        }

        return 'لا يوجد تحسن كافٍ ويُنصح بمراجعة التشخيص والخطة العلاجية.';
    }

    private function clinicalAlerts(
        int $completed,
        int $totalSessions,
        int $lastPain,
        int $painImprovement,
        int $romImprovement
    ): array {
        $alerts = [];

        if ($completed === 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'لا توجد جلسات مسجلة',
                'message' => 'ابدأ بتسجيل أول جلسة لتفعيل مؤشرات التقدم والرسوم البيانية.',
            ];

            return $alerts;
        }

        if ($lastPain >= 7) {
            $alerts[] = [
                'type' => 'danger',
                'title' => 'ألم مرتفع',
                'message' => 'الألم الحالي مرتفع. يفضل مراجعة شدة التمارين أو إعادة تقييم الحالة.',
            ];
        }

        if ($completed >= 3 && $painImprovement <= 1) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'تحسن الألم محدود',
                'message' => 'بعد عدة جلسات، تحسن الألم محدود. راجع التشخيص والخطة العلاجية.',
            ];
        }

        if ($completed >= 3 && $romImprovement <= 5) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'تحسن ROM محدود',
                'message' => 'المدى الحركي لم يتحسن بشكل كافٍ. قيّم القيود المفصلية والعضلية.',
            ];
        }

        if ($totalSessions > 0 && $completed >= $totalSessions) {
            $alerts[] = [
                'type' => 'success',
                'title' => 'الخطة مكتملة',
                'message' => 'يمكن تجهيز Discharge Sheet وتثبيت البرنامج المنزلي.',
            ];
        }

        if (empty($alerts)) {
            $alerts[] = [
                'type' => 'success',
                'title' => 'التقدم مستقر',
                'message' => 'المؤشرات الحالية جيدة ولا توجد تنبيهات سريرية حرجة.',
            ];
        }

        return $alerts;
    }

    public function render()
    {
        return view('livewire.patient-profile', [
            'sheets' => $this->patient->sheets->take(5),
            'progressSessions' => $this->currentTreatmentPlan?->progressSessions ?? collect(),
            'treatmentPlans' => $this->patient->treatmentPlans,
            'currentTreatmentPlan' => $this->currentTreatmentPlan,
            'canStartNewTreatmentPlan' => $this->canStartNewTreatmentPlan,
            'bodyPartOptions' => $this->bodyPartOptions,
            'bodyPartOptionValues' => $this->bodyPartOptionValues,
            'summary' => $this->progressSummary,
            'chartData' => $this->chartData,
            'treatmentTemplates' => ClinicalTemplate::active()
                ->forType(ClinicalTemplate::TYPE_TREATMENT)
                ->forBodyPart($this->currentTreatmentPlan?->body_part ?? $this->patient->body_part)
                ->ordered()
                ->get(),
            'homeExerciseTemplates' => ClinicalTemplate::active()
                ->forType(ClinicalTemplate::TYPE_HOME_EXERCISE)
                ->forBodyPart($this->currentTreatmentPlan?->body_part ?? $this->patient->body_part)
                ->ordered()
                ->get(),
        ])->layout('layouts.app');
    }
}
