<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientTreatmentPlan;

class PatientDischargeController extends Controller
{
    public function show(Patient $patient)
    {
        $patient->load([
            'treatmentPlans.progressSessions',
        ]);

        $plan = $patient->treatmentPlans
            ->firstWhere('status', PatientTreatmentPlan::STATUS_ACTIVE)
            ?? $patient->treatmentPlans->sortByDesc('file_number')->first();

        if (! $plan) {
            $patient->load([
            'progressSessions' => fn ($query) => $query->orderBy('session_number'),
            ]);
            $sessions = $patient->progressSessions;
        } else {
            $sessions = $plan->progressSessions;
        }

        return $this->renderDischargeSheet($patient, $plan, $sessions);
    }

    public function showPlan(Patient $patient, PatientTreatmentPlan $plan)
    {
        abort_if($plan->patient_id !== $patient->id, 404);

        $plan->load('progressSessions');

        return $this->renderDischargeSheet($patient, $plan, $plan->progressSessions);
    }

    private function renderDischargeSheet(Patient $patient, ?PatientTreatmentPlan $plan, $sessions)
    {
        $firstSession = $sessions->first();
        $lastSession = $sessions->last();

        $completed = $sessions->count();
        $total = (int) ($plan?->total_sessions ?? $patient->total_sessions);

        $initialPain = (int) ($firstSession?->pain_before ?? 0);
        $lastPain = (int) ($lastSession?->pain_after ?? 0);

        $initialRom = (int) ($firstSession?->rom_before ?? 0);
        $lastRom = (int) ($lastSession?->rom_after ?? 0);

        $painImprovement = max(0, $initialPain - $lastPain);
        $romImprovement = max(0, $lastRom - $initialRom);

        $completionPercentage = $total > 0
            ? min(100, round(($completed / $total) * 100))
            : 0;

        $painImprovementPercentage = $initialPain > 0
            ? min(100, round(($painImprovement / $initialPain) * 100))
            : 0;

        $clinicalOutcome = $this->clinicalOutcome(
            painImprovement: $painImprovement,
            romImprovement: $romImprovement,
            completionPercentage: $completionPercentage
        );

        $summary = [
            'completed' => $completed,
            'total' => $total,
            'file_number' => $plan?->file_number,
            'plan_body_part' => $plan?->body_part,
            'plan_diagnosis' => $plan?->diagnosis,
            'completion_percentage' => $completionPercentage,

            'initial_pain' => $initialPain,
            'last_pain' => $lastPain,
            'pain_improvement' => $painImprovement,
            'pain_improvement_percentage' => $painImprovementPercentage,

            'initial_rom' => $initialRom,
            'last_rom' => $lastRom,
            'rom_improvement' => $romImprovement,

            'first_date' => optional($firstSession?->session_date)->format('Y-m-d'),
            'last_date' => optional($lastSession?->session_date)->format('Y-m-d'),

            'is_finished' => $total > 0 && $completed >= $total,

            'last_session_number' => $lastSession?->session_number,
            'last_treated_area' => $lastSession?->treated_area ?: ($plan?->body_part ?: $patient->body_part),

            'last_treatment_done' => $lastSession?->treatment_done ?: 'لم يتم تسجيل علاج منفذ في آخر جلسة.',
            'last_home_program' => $lastSession?->home_program ?: 'لم يتم تسجيل برنامج منزلي في آخر جلسة.',
            'last_doctor_notes' => $lastSession?->doctor_notes ?: 'لا توجد ملاحظات طبية مسجلة في آخر جلسة.',

            'clinical_outcome_title' => $clinicalOutcome['title'],
            'clinical_outcome_text' => $clinicalOutcome['text'],
            'clinical_outcome_badge' => $clinicalOutcome['badge'],
        ];

        return view('patients.discharge-sheet', [
            'patient' => $patient,
            'plan' => $plan,
            'sessions' => $sessions,
            'summary' => $summary,
            'lastSession' => $lastSession,
        ]);
    }

    private function clinicalOutcome(
        int $painImprovement,
        int $romImprovement,
        int $completionPercentage
    ): array {
        if ($completionPercentage < 100) {
            return [
                'title' => 'Active Treatment Plan',
                'badge' => 'قيد المتابعة',
                'text' => 'الخطة العلاجية لم تكتمل بعد. يوصى باستكمال الجلسات العلاجية ومتابعة الألم والمدى الحركي بشكل دوري.',
            ];
        }

        if ($painImprovement >= 5 && $romImprovement >= 30) {
            return [
                'title' => 'Excellent Clinical Outcome',
                'badge' => 'تحسن ممتاز',
                'text' => 'المريض أظهر تحسناً ممتازاً في مستوى الألم والمدى الحركي. يمكن إنهاء الخطة العلاجية مع الالتزام بالبرنامج المنزلي والمتابعة عند الحاجة.',
            ];
        }

        if ($painImprovement >= 3 && $romImprovement >= 15) {
            return [
                'title' => 'Good Clinical Outcome',
                'badge' => 'تحسن جيد',
                'text' => 'المريض أظهر تحسناً جيداً. يوصى بالاستمرار على البرنامج المنزلي للحفاظ على النتائج وتحسين الأداء الوظيفي.',
            ];
        }

        if ($painImprovement >= 1 || $romImprovement >= 5) {
            return [
                'title' => 'Partial Clinical Improvement',
                'badge' => 'تحسن جزئي',
                'text' => 'المريض أظهر تحسناً جزئياً. يفضل المتابعة أو إعادة تقييم الخطة العلاجية إذا استمرت الأعراض.',
            ];
        }

        return [
            'title' => 'Needs Clinical Reassessment',
            'badge' => 'يحتاج إعادة تقييم',
            'text' => 'لا يوجد تحسن كافٍ في مؤشرات الألم أو المدى الحركي. يوصى بإعادة تقييم التشخيص والخطة العلاجية.',
        ];
    }
}
