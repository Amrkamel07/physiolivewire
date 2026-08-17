<div class="min-h-screen bg-slate-100 p-4 text-right text-slate-900 dark:bg-slate-950 dark:text-white md:p-6" dir="rtl">
    @php
        $sheetLabels = [
            'lumbar' => 'Lumbar Sheet',
            'knee' => 'Knee Sheet',
            'cervical_shoulder' => 'Cervical & Shoulder Sheet',
        ];

        $lastSheet = $patient->sheets->first();
        $lastSession = $summary['last_session'];
        $outcome = $summary['outcome_grade'];
        $painStatus = $summary['pain_status'];
        $plan = $currentTreatmentPlan;
    @endphp

    <style>
        .medical-card {
            border-radius: 8px;
        }

        .clinical-input {
            border-radius: 8px;
        }
    </style>

    <div class="mx-auto max-w-[1500px] space-y-5">
        <section class="medical-card border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="grid grid-cols-1 gap-5 p-5 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-8">
                    <div class="mb-3 flex flex-wrap items-center gap-2">
                        <span class="medical-card border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-black uppercase tracking-widest text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300">
                            ملف رقم {{ $plan?->file_number ?? 1 }}
                        </span>

                        <span class="medical-card border px-3 py-1 text-xs font-black {{ $outcome['class'] }}">
                            {{ $outcome['label'] }}
                        </span>

                        <span class="medical-card border px-3 py-1 text-xs font-black {{ $painStatus['class'] }}">
                            Pain: {{ $painStatus['label'] }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-4 md:flex-row md:items-center">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center medical-card border border-blue-200 bg-blue-50 text-2xl font-black text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300">
                            {{ mb_substr($patient->name, 0, 1) }}
                        </div>

                        <div class="min-w-0">
                            <h1 class="break-words text-2xl font-black tracking-tight text-slate-950 dark:text-white md:text-4xl">
                                {{ $patient->name }}
                            </h1>

                            <div class="mt-3 grid grid-cols-1 gap-2 text-sm font-bold text-slate-600 dark:text-slate-300 sm:grid-cols-2 xl:grid-cols-4">
                                <div class="medical-card border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-950" dir="ltr">
                                    {{ $patient->phone ?: 'No phone' }}
                                </div>

                                <div class="medical-card border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-950">
                                    {{ $patient->age ? $patient->age . ' عاماً' : 'العمر غير محدد' }}
                                </div>

                                <div class="medical-card border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-950">
                                    {{ $plan?->body_part ?: $patient->body_part ?: 'منطقة الإصابة غير محددة' }}
                                </div>

                                <div class="medical-card border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-950">
                                    {{ $plan?->diagnosis ?: $patient->medical_condition ?: 'لا يوجد تشخيص مسجل' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('patients.index') }}"
                            class="medical-card border border-slate-200 bg-slate-50 px-4 py-3 text-center text-sm font-black text-slate-700 transition hover:border-slate-400 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300">
                            رجوع
                        </a>

                        <a href="{{ route('patients.sheets.index', $patient) }}"
                            class="medical-card border border-amber-200 bg-amber-50 px-4 py-3 text-center text-sm font-black text-amber-800 transition hover:bg-amber-100 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                            الشيتات
                        </a>

                        <a href="#patient-progress"
                            class="medical-card bg-blue-700 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-blue-600">
                            جلسة جديدة
                        </a>

                        <a href="{{ $plan ? route('patients.progress.plans.discharge', [$patient, $plan]) : route('patients.progress.discharge', $patient) }}" target="_blank"
                            class="medical-card bg-emerald-700 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-emerald-600">
                            Discharge
                        </a>
                    </div>
                </div>
            </div>
        </section>

        

        <section class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-5">
            <div class="medical-card border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-black uppercase tracking-widest text-slate-400">Sessions</p>
                <div class="mt-2 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-slate-950 dark:text-white">{{ $summary['completed'] }}/{{ $summary['total'] ?: '-' }}</p>
                    <p class="text-xs font-black text-blue-700 dark:text-blue-300">{{ $summary['percentage'] }}%</p>
                </div>
            </div>

            <div class="medical-card border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-black uppercase tracking-widest text-slate-400">Pain</p>
                <div class="mt-2 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-rose-700 dark:text-rose-300">{{ $summary['initial_pain'] }} -> {{ $summary['last_pain'] }}</p>
                    <p class="text-xs font-black text-rose-700 dark:text-rose-300">-{{ $summary['pain_improvement'] }}</p>
                </div>
            </div>

            <div class="medical-card border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-black uppercase tracking-widest text-slate-400">ROM</p>
                <div class="mt-2 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-emerald-700 dark:text-emerald-300">+{{ $summary['rom_improvement'] }}°</p>
                    <p class="text-xs font-black text-slate-500">{{ $summary['initial_rom'] }}° -> {{ $summary['last_rom'] }}°</p>
                </div>
            </div>

            <div class="medical-card border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-black uppercase tracking-widest text-slate-400">Sheets</p>
                <div class="mt-2 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-slate-950 dark:text-white">{{ $patient->sheets->count() }}</p>
                    <a href="{{ route('patients.sheets.create', $patient) }}" class="text-xs font-black text-blue-700 dark:text-blue-300">إضافة</a>
                </div>
            </div>

            <div class="medical-card border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-black uppercase tracking-widest text-slate-400">Plan Status</p>
                <p class="mt-2 text-lg font-black {{ $summary['is_finished'] ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300' }}">
                    {{ $summary['is_finished'] ? 'Completed' : 'Active Plan' }}
                </p>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-3 lg:grid-cols-3">
            @foreach($summary['clinical_alerts'] as $alert)
                @php
                    $alertClass = match($alert['type']) {
                        'danger' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300',
                        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300',
                        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300',
                        default => 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300',
                    };
                @endphp

                <div class="medical-card border p-4 {{ $alertClass }}">
                    <p class="mb-1 text-sm font-black">{{ $alert['title'] }}</p>
                    <p class="text-sm font-bold leading-6 opacity-90">{{ $alert['message'] }}</p>
                </div>
            @endforeach
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-12">
            <div class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-7">
                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-950 dark:text-white">ملفات العلاج</h2>
                        <p class="mt-1 text-xs font-bold text-slate-500">كل إصابة أو خطة علاجية محفوظة كملف مستقل.</p>
                    </div>
                    <span class="medical-card bg-slate-100 px-3 py-1 text-xs font-black text-slate-600 dark:bg-slate-950 dark:text-slate-300">
                        الحالي: ملف {{ $plan?->file_number ?? '-' }}
                    </span>
                </div>

                <div class="overflow-hidden medical-card border border-slate-200 dark:border-slate-800">
                    <div class="hidden overflow-x-auto lg:block">
                        <table class="w-full min-w-[760px] text-right">
                            <thead class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950">
                                <tr>
                                    <th class="px-4 py-3 text-xs font-black text-slate-500">الملف</th>
                                    <th class="px-4 py-3 text-xs font-black text-slate-500">الإصابة</th>
                                    <th class="px-4 py-3 text-xs font-black text-slate-500">التشخيص</th>
                                    <th class="px-4 py-3 text-xs font-black text-slate-500">الجلسات</th>
                                    <th class="px-4 py-3 text-xs font-black text-slate-500">الحالة</th>
                                    <th class="px-4 py-3 text-left text-xs font-black text-slate-500">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                @forelse($treatmentPlans as $treatmentPlan)
                                    @php
                                        $planProgress = $treatmentPlan->total_sessions > 0
                                            ? min(100, round(($treatmentPlan->completed_sessions / $treatmentPlan->total_sessions) * 100))
                                            : 0;
                                    @endphp
                                    <tr class="transition {{ $plan?->id === $treatmentPlan->id ? 'bg-blue-50 dark:bg-blue-500/10' : 'bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-950' }}">
                                        <td class="px-4 py-4">
                                            <p class="font-black text-slate-950 dark:text-white">ملف {{ $treatmentPlan->file_number }}</p>
                                            @if($plan?->id === $treatmentPlan->id)
                                                <p class="mt-1 text-[11px] font-black text-blue-700 dark:text-blue-300">مفتوح الآن</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm font-bold text-slate-700 dark:text-slate-300">
                                            {{ $treatmentPlan->body_part ?: 'إصابة غير محددة' }}
                                        </td>
                                        <td class="max-w-[260px] px-4 py-4 text-xs font-bold leading-6 text-slate-500">
                                            {{ $treatmentPlan->diagnosis ?: 'لا يوجد تشخيص مسجل' }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="min-w-32">
                                                <div class="mb-2 flex justify-between text-xs font-black text-slate-500">
                                                    <span>{{ $treatmentPlan->completed_sessions }}/{{ $treatmentPlan->total_sessions }}</span>
                                                    <span>{{ $planProgress }}%</span>
                                                </div>
                                                <div class="h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                                    <div class="h-full rounded-full {{ $treatmentPlan->is_completed ? 'bg-emerald-600' : 'bg-blue-700' }}" style="width: {{ $planProgress }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="medical-card px-2 py-1 text-[11px] font-black {{ $treatmentPlan->is_completed ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300' }}">
                                                {{ $treatmentPlan->is_completed ? 'مكتمل' : 'نشط' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap justify-end gap-2">
                                                <button
                                                    type="button"
                                                    wire:click="switchTreatmentPlan({{ $treatmentPlan->id }})"
                                                    class="medical-card border px-3 py-2 text-xs font-black transition {{ $plan?->id === $treatmentPlan->id ? 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-300 hover:text-blue-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:text-blue-300' }}"
                                                >
                                                    {{ $plan?->id === $treatmentPlan->id ? 'مفتوح' : 'فتح' }}
                                                </button>
                                                <a
                                                    href="{{ route('patients.progress.plans.discharge', [$patient, $treatmentPlan]) }}"
                                                    target="_blank"
                                                    class="medical-card bg-emerald-700 px-3 py-2 text-xs font-black text-white transition hover:bg-emerald-600"
                                                >
                                                    Discharge
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center text-sm font-bold text-slate-500">
                                            لا توجد ملفات علاجية محفوظة حتى الآن.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="divide-y divide-slate-200 dark:divide-slate-800 lg:hidden">
                        @forelse($treatmentPlans as $treatmentPlan)
                            @php
                                $planProgress = $treatmentPlan->total_sessions > 0
                                    ? min(100, round(($treatmentPlan->completed_sessions / $treatmentPlan->total_sessions) * 100))
                                    : 0;
                            @endphp
                            <div class="p-4 {{ $plan?->id === $treatmentPlan->id ? 'bg-blue-50 dark:bg-blue-500/10' : 'bg-white dark:bg-slate-900' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-black text-slate-950 dark:text-white">ملف رقم {{ $treatmentPlan->file_number }}</p>
                                        <p class="mt-1 text-sm font-bold text-slate-700 dark:text-slate-300">{{ $treatmentPlan->body_part ?: 'إصابة غير محددة' }}</p>
                                    </div>
                                    <span class="medical-card px-2 py-1 text-[11px] font-black {{ $treatmentPlan->is_completed ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300' }}">
                                        {{ $treatmentPlan->is_completed ? 'مكتمل' : 'نشط' }}
                                    </span>
                                </div>

                                <p class="mt-2 text-xs font-bold leading-6 text-slate-500">{{ $treatmentPlan->diagnosis ?: 'لا يوجد تشخيص مسجل' }}</p>

                                <div class="mt-3">
                                    <div class="mb-2 flex justify-between text-xs font-black text-slate-500">
                                        <span>{{ $treatmentPlan->completed_sessions }}/{{ $treatmentPlan->total_sessions }} جلسة</span>
                                        <span>{{ $planProgress }}%</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                        <div class="h-full rounded-full {{ $treatmentPlan->is_completed ? 'bg-emerald-600' : 'bg-blue-700' }}" style="width: {{ $planProgress }}%"></div>
                                    </div>
                                </div>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        wire:click="switchTreatmentPlan({{ $treatmentPlan->id }})"
                                        class="medical-card border px-3 py-2 text-xs font-black transition {{ $plan?->id === $treatmentPlan->id ? 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300' }}"
                                    >
                                        {{ $plan?->id === $treatmentPlan->id ? 'مفتوح الآن' : 'فتح الملف' }}
                                    </button>
                                    <a href="{{ route('patients.progress.plans.discharge', [$patient, $treatmentPlan]) }}" target="_blank" class="medical-card bg-emerald-700 px-3 py-2 text-xs font-black text-white">
                                        طباعة Discharge
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-sm font-bold text-slate-500">
                                لا توجد ملفات علاجية محفوظة حتى الآن.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-5">
                <div class="mb-4">
                    <h2 class="text-lg font-black text-slate-950 dark:text-white">بدء خطة جديدة</h2>
                    <p class="mt-1 text-xs font-bold text-slate-500">
                        افتح ملف مستقل لكل إصابة، ثم بدّل بين الملفات لتسجيل جلسات الركبة أو الكتف أو أي منطقة أخرى.
                    </p>
                </div>

                <form wire:submit.prevent="startNewTreatmentPlan" class="grid grid-cols-1 gap-3">
                    <div>
                        <label class="mb-2 block text-xs font-black text-slate-500">مكان الإصابة الجديد</label>
                        <select wire:model="planForm.body_part" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                            <option value="">اختر منطقة الإصابة...</option>
                            @if($planForm['body_part'] && ! in_array($planForm['body_part'], $bodyPartOptionValues, true))
                                <option value="{{ $planForm['body_part'] }}">{{ $planForm['body_part'] }} - مسجلة سابقاً</option>
                            @endif
                            @foreach($bodyPartOptions as $group => $options)
                                <optgroup label="{{ $group }}">
                                    @foreach($options as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('planForm.body_part') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black text-slate-500">عدد الجلسات</label>
                        <input type="number" min="1" max="300" wire:model="planForm.total_sessions" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                        @error('planForm.total_sessions') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black text-slate-500">التشخيص / ملاحظات الإصابة</label>
                        <textarea rows="3" wire:model="planForm.diagnosis" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white"></textarea>
                        @error('planForm.diagnosis') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="medical-card bg-blue-700 px-5 py-3 text-sm font-black text-white transition hover:bg-blue-600">
                        إنشاء ملف علاجي جديد
                    </button>
                </form>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 xl:grid-cols-12">
            <aside class="space-y-5 xl:col-span-4">
                <div class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-black text-slate-950 dark:text-white">Clinical Overview</h2>
                            <p class="mt-1 text-xs font-bold text-slate-500">ملخص طبي سريع</p>
                        </div>
                        <span class="medical-card bg-slate-100 px-3 py-1 text-xs font-black text-slate-500 dark:bg-slate-950">Profile</span>
                    </div>

                    <div class="space-y-3">
                        <div class="medical-card border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                            <p class="mb-1 text-xs font-black text-slate-400">Diagnosis / Medical Condition</p>
                            <p class="text-sm font-bold leading-7 text-slate-700 dark:text-slate-200">
                                {{ $plan?->diagnosis ?: $patient->medical_condition ?: 'لا توجد ملاحظات تشخيصية مسجلة.' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="medical-card border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                                <p class="mb-1 text-xs font-black text-slate-400">آخر شيت</p>
                                <p class="text-sm font-black text-slate-950 dark:text-white">{{ $lastSheet?->created_at?->format('Y-m-d') ?? 'لا يوجد' }}</p>
                            </div>

                            <div class="medical-card border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                                <p class="mb-1 text-xs font-black text-slate-400">آخر جلسة</p>
                                <p class="text-sm font-black text-slate-950 dark:text-white">{{ optional($lastSession?->session_date)->format('Y-m-d') ?? 'لا يوجد' }}</p>
                            </div>
                        </div>

                        <div class="medical-card border p-4 {{ $outcome['class'] }}">
                            <p class="mb-1 text-xs font-black">Clinical Outcome</p>
                            <p class="text-lg font-black">{{ $outcome['label'] }}</p>
                            <p class="mt-2 text-sm font-bold leading-7 opacity-90">{{ $outcome['description'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-black text-slate-950 dark:text-white">Treatment Progress</h2>
                            <p class="mt-1 text-xs font-bold text-slate-500">ملخص التحسن السريري</p>
                        </div>
                        <span class="medical-card px-3 py-1 text-xs font-black {{ $summary['is_finished'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300' }}">
                            {{ $summary['is_finished'] ? 'Completed' : 'Active' }}
                        </span>
                    </div>

                    <div class="mb-5">
                        <div class="mb-2 flex justify-between text-xs font-black">
                            <span class="text-blue-700 dark:text-blue-300">{{ $summary['completed'] }}/{{ $summary['total'] ?: 0 }} Sessions</span>
                            <span class="text-slate-500">{{ $summary['percentage'] }}%</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                            <div class="h-full rounded-full {{ $summary['is_finished'] ? 'bg-emerald-600' : 'bg-blue-700' }}" style="width: {{ $summary['percentage'] }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="medical-card border border-rose-200 bg-rose-50 p-4 dark:border-rose-500/20 dark:bg-rose-500/10">
                            <p class="mb-1 text-xs font-black text-slate-500">Pain Outcome</p>
                            <p class="text-xl font-black text-rose-700 dark:text-rose-300">{{ $summary['initial_pain'] }} -> {{ $summary['last_pain'] }}</p>
                            <p class="mt-1 text-xs font-black text-rose-700 dark:text-rose-200">{{ $summary['pain_improvement_percentage'] }}% better</p>
                        </div>

                        <div class="medical-card border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-500/20 dark:bg-emerald-500/10">
                            <p class="mb-1 text-xs font-black text-slate-500">ROM Outcome</p>
                            <p class="text-xl font-black text-emerald-700 dark:text-emerald-300">{{ $summary['initial_rom'] }}° -> {{ $summary['last_rom'] }}°</p>
                            <p class="mt-1 text-xs font-black text-emerald-700 dark:text-emerald-200">+{{ $summary['rom_improvement'] }}°</p>
                        </div>
                    </div>

                    <div class="medical-card mt-4 border border-blue-200 bg-blue-50 p-4 dark:border-blue-500/20 dark:bg-blue-500/10">
                        <p class="mb-1 text-xs font-black text-blue-700 dark:text-blue-300">Doctor Clinical Summary</p>
                        <p class="text-sm font-bold leading-7 text-slate-700 dark:text-slate-200">{{ $summary['clinical_result'] }}</p>
                    </div>
                </div>

                <div wire:ignore class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900"
                    x-data="{
                        chart: null,
                        completed: @js($chartData['completed']),
                        remaining: @js($chartData['remaining']),
                        init() {
                            if (this.chart) this.chart.destroy();
                            this.chart = new ApexCharts(this.$refs.chart, {
                                chart: { type: 'donut', height: 240, toolbar: { show: false } },
                                series: [this.completed, this.remaining],
                                labels: ['Completed', 'Remaining'],
                                legend: { position: 'bottom', labels: { colors: '#64748b' } },
                                dataLabels: { enabled: true },
                                stroke: { width: 0 },
                                plotOptions: { pie: { donut: { size: '72%', labels: { show: true, total: { show: true, label: 'Sessions' } } } } }
                            });
                            this.chart.render();
                        }
                    }">
                    <div class="mb-4">
                        <h2 class="text-lg font-black text-slate-950 dark:text-white">Plan Completion</h2>
                        <p class="mt-1 text-xs font-bold text-slate-500">نسبة اكتمال الخطة العلاجية</p>
                    </div>
                    <div x-ref="chart"></div>
                </div>
            </aside>

            <main class="space-y-5 xl:col-span-8">
                <div class="grid grid-cols-1 gap-5 2xl:grid-cols-2">
                    <div wire:ignore class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900"
                        x-data="{
                            chart: null,
                            chartData: @js($chartData),
                            init() {
                                if (this.chart) this.chart.destroy();
                                this.chart = new ApexCharts(this.$refs.chart, {
                                    chart: { type: 'line', height: 280, toolbar: { show: false }, zoom: { enabled: false } },
                                    series: [
                                        { name: 'Pain Before', data: this.chartData.pain_before },
                                        { name: 'Pain After', data: this.chartData.pain_after }
                                    ],
                                    xaxis: { categories: this.chartData.labels, labels: { style: { colors: '#64748b' } } },
                                    yaxis: { min: 0, max: 10, tickAmount: 5, labels: { style: { colors: '#64748b' } } },
                                    stroke: { curve: 'smooth', width: 3 },
                                    markers: { size: 4 },
                                    legend: { position: 'top', labels: { colors: '#64748b' } },
                                    grid: { borderColor: '#e2e8f0' }
                                });
                                this.chart.render();
                            }
                        }">
                        <div class="mb-4">
                            <h2 class="text-lg font-black text-slate-950 dark:text-white">Pain Progress</h2>
                            <p class="mt-1 text-xs font-bold text-slate-500">مقارنة الألم قبل وبعد كل جلسة</p>
                        </div>
                        <div x-ref="chart"></div>
                    </div>

                    <div wire:ignore class="medical-card border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900"
                        x-data="{
                            chart: null,
                            chartData: @js($chartData),
                            init() {
                                if (this.chart) this.chart.destroy();
                                this.chart = new ApexCharts(this.$refs.chart, {
                                    chart: { type: 'area', height: 280, toolbar: { show: false }, zoom: { enabled: false } },
                                    series: [
                                        { name: 'ROM Before', data: this.chartData.rom_before },
                                        { name: 'ROM After', data: this.chartData.rom_after }
                                    ],
                                    xaxis: { categories: this.chartData.labels, labels: { style: { colors: '#64748b' } } },
                                    yaxis: { min: 0, labels: { style: { colors: '#64748b' } } },
                                    stroke: { curve: 'smooth', width: 3 },
                                    markers: { size: 4 },
                                    legend: { position: 'top', labels: { colors: '#64748b' } },
                                    grid: { borderColor: '#e2e8f0' }
                                });
                                this.chart.render();
                            }
                        }">
                        <div class="mb-4">
                            <h2 class="text-lg font-black text-slate-950 dark:text-white">ROM Progress</h2>
                            <p class="mt-1 text-xs font-bold text-slate-500">تطور المدى الحركي قبل وبعد العلاج</p>
                        </div>
                        <div x-ref="chart"></div>
                    </div>
                </div>

                <div class="medical-card overflow-hidden border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-col gap-3 border-b border-slate-200 p-5 dark:border-slate-800 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h2 class="text-lg font-black text-slate-950 dark:text-white">Clinical Sheets</h2>
                            <p class="mt-1 text-xs font-bold text-slate-500">آخر الشيتات المسجلة مع روابط التعديل والطباعة.</p>
                        </div>
                        <a href="{{ route('patients.sheets.index', $patient) }}"
                            class="medical-card border border-slate-200 bg-slate-50 px-4 py-2.5 text-center text-sm font-black text-amber-700 transition hover:bg-amber-50 dark:border-slate-800 dark:bg-slate-950 dark:text-amber-300">
                            عرض كل الشيتات
                        </a>
                    </div>

                    <div class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($sheets as $sheet)
                            @php
                                $selectedCount = collect($sheet->items ?? [])
                                    ->flatMap(fn ($section) => is_array($section) ? $section : [])
                                    ->filter(fn ($item) => is_array($item) && ($item['checked'] ?? false))
                                    ->count();
                            @endphp
                            <div class="flex flex-col gap-3 p-4 transition hover:bg-slate-50 dark:hover:bg-slate-950 lg:flex-row lg:items-center lg:justify-between">
                                <div>
                                    <p class="font-black text-slate-950 dark:text-white">{{ $sheetLabels[$sheet->sheet_type] ?? $sheet->sheet_type }}</p>
                                    <p class="mt-1 text-xs font-bold text-slate-500">{{ $sheet->created_at->format('Y-m-d h:i A') }} - {{ $selectedCount }} selected clinical items</p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('patients.sheets.edit', [$patient, $sheet]) }}" class="medical-card bg-blue-50 px-4 py-2 text-xs font-black text-blue-700 transition hover:bg-blue-700 hover:text-white dark:bg-blue-500/10 dark:text-blue-300">تعديل</a>
                                    <a href="{{ route('patients.sheets.print', [$patient, $sheet]) }}" target="_blank" class="medical-card bg-emerald-50 px-4 py-2 text-xs font-black text-emerald-700 transition hover:bg-emerald-700 hover:text-white dark:bg-emerald-500/10 dark:text-emerald-300">طباعة</a>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center">
                                <p class="font-bold text-slate-500">لا توجد شيتات لهذا المريض حتى الآن.</p>
                                <a href="{{ route('patients.sheets.create', $patient) }}" class="medical-card mt-4 inline-flex bg-blue-700 px-5 py-2.5 font-black text-white">إضافة أول شيت</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div id="patient-progress" class="medical-card scroll-mt-8 overflow-hidden border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div>
                                <h2 class="text-lg font-black text-slate-950 dark:text-white">New Treatment Session</h2>
                                <p class="mt-1 text-xs font-bold text-slate-500">سجل الألم، ROM، العلاج، البرنامج المنزلي، وملاحظات الطبيب.</p>
                            </div>
                            <span class="medical-card border px-3 py-1.5 text-xs font-black {{ $summary['is_finished'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300' : 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300' }}">
                                {{ $summary['is_finished'] ? 'اكتملت الخطة' : 'متبقي ' . $summary['remaining'] . ' جلسة' }}
                            </span>
                        </div>

                        @if($errors->any())
                            <div class="medical-card mt-4 border border-rose-200 bg-rose-50 p-3 text-sm font-black text-rose-700 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                                تأكد من إدخال بيانات الجلسة بشكل صحيح.
                            </div>
                        @endif

                        @if(! $summary['is_finished'])
                        <form wire:submit.prevent="saveSession" class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-12">
                            <div class="lg:col-span-12">
                                <div class="medical-card border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-800 dark:bg-slate-950">
                                    <p class="text-sm font-black text-slate-950 dark:text-white">بيانات الجلسة والقياسات</p>
                                    <p class="mt-1 text-xs font-bold text-slate-500">القيم تبدأ من آخر جلسة محفوظة لهذا الملف لتسهيل المتابعة.</p>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <label class="mb-2 block text-xs font-black text-slate-500">تاريخ الجلسة</label>
                                <input type="date" wire:model="sessionForm.session_date" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                @error('sessionForm.session_date') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-2">
                                <label class="mb-2 block text-xs font-black text-slate-500">Pain قبل</label>
                                @if($lastSession)
                                    <p class="mb-2 medical-card border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-black text-rose-700 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                                        آخر Pain بعد: {{ $lastSession->pain_after }}/10
                                    </p>
                                @endif
                                <select wire:model="sessionForm.pain_before" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                    @for($pain = 1; $pain <= 10; $pain++)
                                        <option value="{{ $pain }}">{{ $pain }}/10</option>
                                    @endfor
                                </select>
                                @error('sessionForm.pain_before') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-2">
                                <label class="mb-2 block text-xs font-black text-slate-500">Pain بعد</label>
                                <select wire:model="sessionForm.pain_after" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                    @for($pain = 1; $pain <= 10; $pain++)
                                        <option value="{{ $pain }}">{{ $pain }}/10</option>
                                    @endfor
                                </select>
                                @error('sessionForm.pain_after') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-2">
                                <label class="mb-2 block text-xs font-black text-slate-500">ROM قبل</label>
                                @if($lastSession)
                                    <p class="mb-2 medical-card border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-black text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                                        آخر ROM بعد: {{ $lastSession->rom_after }}%
                                    </p>
                                @endif
                                <select wire:model="sessionForm.rom_before" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                    @for($rom = 5; $rom <= 130; $rom += 5)
                                        <option value="{{ $rom }}">{{ $rom }}%</option>
                                    @endfor
                                </select>
                                @error('sessionForm.rom_before') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-2">
                                <label class="mb-2 block text-xs font-black text-slate-500">ROM بعد</label>
                                <select wire:model="sessionForm.rom_after" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                    @for($rom = 5; $rom <= 130; $rom += 5)
                                        <option value="{{ $rom }}">{{ $rom }}%</option>
                                    @endfor
                                </select>
                                @error('sessionForm.rom_after') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-1">
                                <label class="mb-2 block text-xs font-black text-slate-500">الجلسة</label>
                                <div class="clinical-input border border-blue-200 bg-blue-50 px-4 py-3 text-center font-black text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300">
                                    {{ $summary['is_finished'] ? '-' : $summary['completed'] + 1 }}
                                </div>
                            </div>

                            <div class="lg:col-span-12">
                                <div class="medical-card border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-800 dark:bg-slate-950">
                                    <p class="text-sm font-black text-slate-950 dark:text-white">العلاج والمتابعة المنزلية</p>
                                    <p class="mt-1 text-xs font-bold text-slate-500">يمكن تعديل البيانات المنسوخة من آخر جلسة أو إضافة قالب جاهز.</p>
                                </div>
                            </div>

                            <div class="lg:col-span-4">
                                <label class="mb-2 block text-xs font-black text-slate-500">المنطقة المصابة / Treated Area</label>
                                <select wire:model="sessionForm.treated_area" class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                    <option value="">اختر منطقة العلاج...</option>
                                    @if($sessionForm['treated_area'] && ! in_array($sessionForm['treated_area'], $bodyPartOptionValues, true))
                                        <option value="{{ $sessionForm['treated_area'] }}">{{ $sessionForm['treated_area'] }} - مسجلة سابقاً</option>
                                    @endif
                                    @foreach($bodyPartOptions as $group => $options)
                                        <optgroup label="{{ $group }}">
                                            @foreach($options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('sessionForm.treated_area') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-8">
                                <div class="mb-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <label class="block text-xs font-black text-slate-500">العلاج المنفذ</label>
                                    @if($treatmentTemplates->isNotEmpty())
                                        <div class="grid w-full grid-cols-1 gap-2 sm:max-w-xl sm:grid-cols-12">
                                            <select wire:model.live="selectedTreatmentTemplate" class="clinical-input sm:col-span-9 w-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                                <option value="">اختر علاج جاهز...</option>
                                                @foreach($treatmentTemplates as $template)
                                                    <option value="{{ $template->id }}">{{ $template->title }}{{ $template->body_part ? ' - ' . $template->body_part : '' }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" wire:click="applySelectedTreatmentTemplate" class="medical-card sm:col-span-3 bg-blue-700 px-3 py-2 text-xs font-black text-white transition hover:bg-blue-600">
                                                إضافة
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @error('selectedTreatmentTemplate') <p class="mb-2 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                                <textarea wire:model="sessionForm.treatment_done" rows="3" placeholder="Manual therapy, mobilization, stretching, strengthening, electrotherapy..." class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white"></textarea>
                                @error('sessionForm.treatment_done') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-6">
                                <div class="mb-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <label class="block text-xs font-black text-slate-500">Home Program</label>
                                    @if($homeExerciseTemplates->isNotEmpty())
                                        <div class="grid w-full grid-cols-1 gap-2 sm:max-w-lg sm:grid-cols-12">
                                            <select wire:model.live="selectedHomeExerciseTemplate" class="clinical-input sm:col-span-8 w-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                                                <option value="">اختر برنامج منزلي جاهز...</option>
                                                @foreach($homeExerciseTemplates as $template)
                                                    <option value="{{ $template->id }}">{{ $template->title }}{{ $template->body_part ? ' - ' . $template->body_part : '' }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" wire:click="applySelectedHomeExerciseTemplate" class="medical-card sm:col-span-4 bg-emerald-700 px-3 py-2 text-xs font-black text-white transition hover:bg-emerald-600">
                                                إضافة
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @error('selectedHomeExerciseTemplate') <p class="mb-2 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                                <textarea wire:model="sessionForm.home_program" rows="3" placeholder="تمارين منزلية، تكرارات، تعليمات، ممنوعات..." class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white"></textarea>
                                @error('sessionForm.home_program') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="lg:col-span-6">
                                <label class="mb-2 block text-xs font-black text-slate-500">ملاحظات الطبيب</label>
                                <textarea wire:model="sessionForm.doctor_notes" rows="3" placeholder="Clinical notes, red flags, response to treatment..." class="clinical-input w-full border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-slate-800 dark:bg-slate-950 dark:text-white"></textarea>
                                @error('sessionForm.doctor_notes') <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>
                            

                            <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 dark:border-slate-800 lg:col-span-12 sm:flex-row sm:justify-end">
                                @if(session('success'))
                                    <div class="medical-card border border-emerald-200 bg-emerald-50 p-4 text-sm font-black text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300 sm:me-auto">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <button type="button" wire:click="resetSessionForm" class="medical-card border border-slate-200 bg-slate-50 px-6 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300">
                                    آخر بيانات
                                </button>
                                <button type="submit" class="medical-card bg-blue-700 px-8 py-3 text-sm font-black text-white transition hover:bg-blue-600">
                                    حفظ تقييم الجلسة
                                </button>
                            </div>
                        </form>
                        @else
                            <div class="medical-card mt-5 border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold leading-7 text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                                هذا الملف العلاجي مكتمل ومحفوظ. لبدء تقييم جديد لنفس المريض، استخدم فورم “بدء خطة جديدة” بالأعلى.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="medical-card overflow-hidden border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 p-5 dark:border-slate-800">
                        <h2 class="text-lg font-black text-slate-950 dark:text-white">Treatment Timeline</h2>
                        <p class="mt-1 text-xs font-bold text-slate-500">سجل الجلسات مع قياسات الألم والمدى الحركي والملاحظات.</p>
                    </div>

                    <div class="hidden overflow-x-auto lg:block">
                        <table class="w-full min-w-[900px] text-right">
                            <thead class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950">
                                <tr>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">#</th>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">التاريخ</th>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">Pain</th>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">ROM</th>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">المنطقة</th>
                                    <th class="px-5 py-4 text-xs font-black text-slate-500">ملاحظات</th>
                                    <th class="px-5 py-4 text-left text-xs font-black text-slate-500">إجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                @forelse($progressSessions as $session)
                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-950">
                                        <td class="px-5 py-4 font-black text-slate-950 dark:text-white">{{ $session->session_number }}</td>
                                        <td class="px-5 py-4 font-bold text-slate-600 dark:text-slate-300">{{ optional($session->session_date)->format('Y-m-d') }}</td>
                                        <td class="px-5 py-4"><span class="medical-card bg-rose-50 px-3 py-2 text-sm font-black text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">{{ $session->pain_before }} -> {{ $session->pain_after }}</span></td>
                                        <td class="px-5 py-4"><span class="medical-card bg-emerald-50 px-3 py-2 text-sm font-black text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">{{ $session->rom_before }}° -> {{ $session->rom_after }}°</span></td>
                                        <td class="px-5 py-4 font-bold text-slate-600 dark:text-slate-300">{{ $session->treated_area ?: '-' }}</td>
                                        <td class="max-w-[320px] px-5 py-4 text-sm font-bold leading-7 text-slate-500 dark:text-slate-400">{{ $session->doctor_notes ?: $session->treatment_done ?: '-' }}</td>
                                        <td class="px-5 py-4 text-left">
                                            <button wire:click="deleteSession({{ $session->id }})" wire:confirm="هل تريد حذف هذه الجلسة؟" class="medical-card bg-rose-50 px-4 py-2 text-xs font-black text-rose-700 transition hover:bg-rose-700 hover:text-white dark:bg-rose-500/10 dark:text-rose-300">حذف</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-14 text-center font-bold text-slate-500">لا توجد جلسات تقدم مسجلة لهذا المريض حتى الآن.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="divide-y divide-slate-200 dark:divide-slate-800 lg:hidden">
                        @forelse($progressSessions as $session)
                            <div class="space-y-4 p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-lg font-black text-slate-950 dark:text-white">جلسة {{ $session->session_number }}</p>
                                        <p class="text-xs font-bold text-slate-500">{{ optional($session->session_date)->format('Y-m-d') }}</p>
                                    </div>
                                    <button wire:click="deleteSession({{ $session->id }})" wire:confirm="هل تريد حذف هذه الجلسة؟" class="medical-card bg-rose-50 px-4 py-2 text-xs font-black text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">حذف</button>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="medical-card border border-rose-200 bg-rose-50 p-4 dark:border-rose-500/20 dark:bg-rose-500/10">
                                        <p class="mb-1 text-xs font-black text-slate-500">Pain</p>
                                        <p class="text-lg font-black text-rose-700 dark:text-rose-300">{{ $session->pain_before }} -> {{ $session->pain_after }}</p>
                                    </div>
                                    <div class="medical-card border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-500/20 dark:bg-emerald-500/10">
                                        <p class="mb-1 text-xs font-black text-slate-500">ROM</p>
                                        <p class="text-lg font-black text-emerald-700 dark:text-emerald-300">{{ $session->rom_before }}° -> {{ $session->rom_after }}°</p>
                                    </div>
                                </div>

                                <div class="medical-card border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                                    <p class="mb-1 text-xs font-black text-slate-500">Clinical Notes</p>
                                    <p class="text-sm font-bold leading-7 text-slate-700 dark:text-slate-300">{{ $session->doctor_notes ?: $session->treatment_done ?: '-' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center">
                                <p class="font-bold text-slate-500">لا توجد جلسات تقدم مسجلة لهذا المريض حتى الآن.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>
        </section>
    </div>
</div>
