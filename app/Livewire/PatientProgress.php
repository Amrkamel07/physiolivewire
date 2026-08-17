<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\PatientProgressSession;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class PatientProgress extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $selectedPatientId = null;

    public array $sessionForm = [
        'session_date' => '',
        'pain_before' => 0,
        'pain_after' => 0,
        'rom_before' => 0,
        'rom_after' => 0,
        'treated_area' => '',
        'treatment_done' => '',
        'home_program' => '',
        'doctor_notes' => '',
    ];

    protected function rules(): array
    {
        return [
            'sessionForm.session_date' => ['required', 'date'],
            'sessionForm.pain_before' => ['required', 'integer', 'min:0', 'max:10'],
            'sessionForm.pain_after' => ['required', 'integer', 'min:0', 'max:10'],
            'sessionForm.rom_before' => ['required', 'integer', 'min:0', 'max:300'],
            'sessionForm.rom_after' => ['required', 'integer', 'min:0', 'max:300'],
            'sessionForm.treated_area' => ['nullable', 'string', 'max:255'],
            'sessionForm.treatment_done' => ['nullable', 'string', 'max:3000'],
            'sessionForm.home_program' => ['nullable', 'string', 'max:3000'],
            'sessionForm.doctor_notes' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function mount(?Patient $patient = null): void
    {
        if ($patient?->exists) {
            $this->search = $patient->name;
            $this->selectPatient($patient->id);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->selectedPatientId = null;
    }

    public function selectPatient(int $id): void
    {
        $this->selectedPatientId = $id;
        $this->resetSessionForm();
    }

    public function resetSessionForm(): void
    {
        $patient = $this->selectedPatient;

        $lastSession = $patient?->progressSessions()->latest('session_number')->first();

        $this->sessionForm = [
            'session_date' => now()->format('Y-m-d'),
            'pain_before' => $lastSession?->pain_after ?? 0,
            'pain_after' => $lastSession?->pain_after ?? 0,
            'rom_before' => $lastSession?->rom_after ?? 0,
            'rom_after' => $lastSession?->rom_after ?? 0,
            'treated_area' => $lastSession?->treated_area ?? ($patient?->body_part ?? ''),
            'treatment_done' => '',
            'home_program' => '',
            'doctor_notes' => '',
        ];
    }

    public function saveSession(): void
    {
        $this->validate();

        $patient = $this->selectedPatient;

        if (! $patient) {
            $this->addError('selectedPatientId', 'اختر المريض أولاً.');
            return;
        }

        $currentSessionsCount = $patient->progressSessions()->count();

        if ($patient->total_sessions > 0 && $currentSessionsCount >= $patient->total_sessions) {
            $this->addError('sessionForm.session_date', 'تم تسجيل كل جلسات الخطة العلاجية بالفعل.');
            return;
        }

        $nextSessionNumber = $currentSessionsCount + 1;

        PatientProgressSession::create([
            'patient_id' => $patient->id,
            'session_number' => $nextSessionNumber,
            'session_date' => $this->sessionForm['session_date'],
            'pain_before' => $this->sessionForm['pain_before'],
            'pain_after' => $this->sessionForm['pain_after'],
            'rom_before' => $this->sessionForm['rom_before'],
            'rom_after' => $this->sessionForm['rom_after'],
            'treated_area' => $this->sessionForm['treated_area'],
            'treatment_done' => $this->sessionForm['treatment_done'],
            'home_program' => $this->sessionForm['home_program'],
            'doctor_notes' => $this->sessionForm['doctor_notes'],
        ]);

        $patient->update([
            'completed_sessions' => min($patient->total_sessions, $nextSessionNumber),
        ]);

        session()->flash('success', 'تم حفظ تقييم الجلسة بنجاح.');

        $this->resetSessionForm();
    }

    public function deleteSession(int $sessionId): void
    {
        $session = PatientProgressSession::where('id', $sessionId)
            ->when($this->selectedPatientId, fn ($query) => $query->where('patient_id', $this->selectedPatientId))
            ->firstOrFail();

        $patient = $session->patient;

        $session->delete();

        $sessions = $patient->progressSessions()->orderBy('session_number')->get();

        foreach ($sessions as $index => $progressSession) {
            $progressSession->update([
                'session_number' => $index + 1,
            ]);
        }

        $patient->update([
            'completed_sessions' => $sessions->count(),
        ]);

        session()->flash('success', 'تم حذف الجلسة وإعادة ترتيب الجلسات.');
    }

    public function getSelectedPatientProperty(): ?Patient
    {
        if (! $this->selectedPatientId) {
            return null;
        }

        return Patient::with('progressSessions')->find($this->selectedPatientId);
    }

    public function getSelectedPatientSummaryProperty(): array
    {
        $patient = $this->selectedPatient;

        if (! $patient) {
            return [];
        }

        $sessions = $patient->progressSessions;

        $firstSession = $sessions->first();
        $lastSession = $sessions->last();

        $completed = $sessions->count();
        $total = max(1, (int) $patient->total_sessions);

        $completionPercentage = min(100, round(($completed / $total) * 100));

        $initialPain = $firstSession?->pain_before ?? 0;
        $lastPain = $lastSession?->pain_after ?? 0;

        $initialRom = $firstSession?->rom_before ?? 0;
        $lastRom = $lastSession?->rom_after ?? 0;

        $painImprovement = max(0, $initialPain - $lastPain);
        $romImprovement = max(0, $lastRom - $initialRom);

        return [
            'completed' => $completed,
            'total' => (int) $patient->total_sessions,
            'remaining' => max(0, (int) $patient->total_sessions - $completed),
            'completion_percentage' => $completionPercentage,
            'initial_pain' => $initialPain,
            'last_pain' => $lastPain,
            'pain_improvement' => $painImprovement,
            'initial_rom' => $initialRom,
            'last_rom' => $lastRom,
            'rom_improvement' => $romImprovement,
            'is_finished' => $patient->total_sessions > 0 && $completed >= $patient->total_sessions,
            'clinical_result' => $this->clinicalResult($painImprovement, $romImprovement, $completionPercentage),
        ];
    }

    public function getSelectedPatientChartDataProperty(): array
    {
        $patient = $this->selectedPatient;

        if (! $patient) {
            return [
                'labels' => [],
                'pain_before' => [],
                'pain_after' => [],
                'rom_before' => [],
                'rom_after' => [],
            ];
        }

        $sessions = $patient->progressSessions;

        return [
            'labels' => $sessions->map(fn ($session) => 'جلسة ' . $session->session_number)->values(),
            'pain_before' => $sessions->pluck('pain_before')->values(),
            'pain_after' => $sessions->pluck('pain_after')->values(),
            'rom_before' => $sessions->pluck('rom_before')->values(),
            'rom_after' => $sessions->pluck('rom_after')->values(),
        ];
    }

    private function clinicalResult(int $painImprovement, int $romImprovement, int $completionPercentage): string
    {
        if ($completionPercentage < 100) {
            return 'الخطة العلاجية ما زالت قيد المتابعة.';
        }

        if ($painImprovement >= 5 && $romImprovement >= 30) {
            return 'تحسن ممتاز في الألم والمدى الحركي.';
        }

        if ($painImprovement >= 3 && $romImprovement >= 15) {
            return 'تحسن جيد ويُنصح بالاستمرار على برنامج منزلي.';
        }

        if ($painImprovement >= 1 || $romImprovement >= 5) {
            return 'تحسن بسيط ويحتاج المريض إلى إعادة تقييم الخطة العلاجية.';
        }

        return 'لا يوجد تحسن كافٍ ويُنصح بمراجعة التشخيص والخطة.';
    }

    public function render()
    {
        $patients = Patient::query()
            ->with(['progressSessions'])
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.patient-progress', [
            'patients' => $patients,
            'selectedPatient' => $this->selectedPatient,
            'summary' => $this->selectedPatientSummary,
            'chartData' => $this->selectedPatientChartData,
        ])->layout('layouts.app');
    }
}
