<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Hero Header --}}
    <div class="relative overflow-hidden rounded-[2rem] bg-slate-950 border border-slate-800 shadow-2xl">

        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-80 h-80 bg-blue-600/25 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 p-6 md:p-8 lg:p-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>
                    <p class="text-xs font-black text-blue-400 uppercase tracking-[0.25em] mb-3">
                        Patient Clinical Sheets
                    </p>

                    <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight">
                        شيتات المريض
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-white/5 border border-white/10 text-white font-black">
                            {{ $patient->name }}
                        </span>

                        <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 font-bold" dir="ltr">
                            {{ $patient->phone }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('patients.profile', $patient) }}"
                        class="inline-flex justify-center items-center px-6 py-3 rounded-2xl bg-slate-900 border border-slate-700 text-slate-300 hover:text-white hover:border-blue-500/50 font-black transition">
                        رجوع
                    </a>

                    <a href="{{ route('patients.sheets.create', $patient) }}"
                        class="inline-flex justify-center items-center px-7 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black shadow-xl transition">
                        إضافة شيت جديد
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl px-5 py-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-slate-500 mb-2">إجمالي الشيتات</p>
            <h3 class="text-4xl font-black text-white">
                {{ $patient->sheets()->count() }}
            </h3>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-slate-500 mb-2">آخر تحديث</p>
            <h3 class="text-lg md:text-xl font-black text-white">
                {{ optional($patient->sheets()->latest()->first())->updated_at?->format('Y-m-d h:i A') ?? 'لا يوجد' }}
            </h3>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-slate-500 mb-2">منطقة الإصابة</p>
            <h3 class="text-2xl font-black text-white">
                {{ $patient->body_part ?? '-' }}
            </h3>
        </div>

    </div>

    {{-- Sheets List --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        <div class="p-6 md:p-8 border-b border-slate-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-black text-white">
                    سجل الشيتات
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    عرض، تعديل، طباعة، أو حذف الشيتات الخاصة بالمريض.
                </p>
            </div>

            <span class="inline-flex px-4 py-2 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-black">
                {{ $patient->sheets()->count() }} Sheets
            </span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">#</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">نوع الشيت</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الاختيارات</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">تاريخ الإنشاء</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($sheets as $sheet)
                        @php
                            $count = collect($sheet->items ?? [])
                                ->flatMap(fn($section) => is_array($section) ? $section : [])
                                ->filter(fn($item) => is_array($item) && ($item['checked'] ?? false))
                                ->count();

                            $label = [
                                'lumbar' => 'Lumbar Sheet',
                                'knee' => 'Knee Sheet',
                                'cervical_shoulder' => 'Cervical & Shoulder Sheet'
                            ][$sheet->sheet_type] ?? $sheet->sheet_type;
                        @endphp

                        <tr class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <span class="text-slate-500 font-black">
                                    #{{ $sheet->id }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div>
                                    <p class="font-black text-white">
                                        {{ $label }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        Clinical assessment sheet
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-black">
                                    {{ $count }} selected
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-xs text-slate-500 font-bold">
                                    {{ $sheet->created_at->format('Y-m-d h:i A') }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('patients.sheets.edit', [$patient, $sheet]) }}"
                                        class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                        تعديل
                                    </a>

                                    <a href="{{ route('patients.sheets.print', [$patient, $sheet]) }}"
                                        target="_blank"
                                        class="px-4 py-2 rounded-xl bg-emerald-500/10 text-emerald-400 hover:bg-emerald-600 hover:text-white text-xs font-black transition">
                                        طباعة
                                    </a>

                                    <button onclick="confirm('هل أنت متأكد من حذف هذا الشيت؟') || event.stopImmediatePropagation()"
                                        wire:click="deleteSheet({{ $sheet->id }})"
                                        class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                        حذف
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا يوجد شيتات لهذا المريض حتى الآن
                                </p>

                                <a href="{{ route('patients.sheets.create', $patient) }}"
                                    class="inline-flex mt-5 px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                                    إضافة أول شيت
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($sheets as $sheet)
                @php
                    $count = collect($sheet->items ?? [])
                        ->flatMap(fn($section) => is_array($section) ? $section : [])
                        ->filter(fn($item) => is_array($item) && ($item['checked'] ?? false))
                        ->count();

                    $label = [
                        'lumbar' => 'Lumbar Sheet',
                        'knee' => 'Knee Sheet',
                        'cervical_shoulder' => 'Cervical & Shoulder Sheet'
                    ][$sheet->sheet_type] ?? $sheet->sheet_type;
                @endphp

                <div class="p-5 space-y-4">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-500 font-black mb-1">
                                #{{ $sheet->id }}
                            </p>

                            <h3 class="text-lg font-black text-white">
                                {{ $label }}
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                {{ $sheet->created_at->format('Y-m-d h:i A') }}
                            </p>
                        </div>

                        <span class="inline-flex px-3 py-1 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-black">
                            {{ $count }} selected
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-2">

                        <a href="{{ route('patients.sheets.edit', [$patient, $sheet]) }}"
                            class="px-3 py-3 rounded-2xl bg-blue-500/10 text-blue-400 text-center text-xs font-black">
                            تعديل
                        </a>

                        <a href="{{ route('patients.sheets.print', [$patient, $sheet]) }}"
                            target="_blank"
                            class="px-3 py-3 rounded-2xl bg-emerald-500/10 text-emerald-400 text-center text-xs font-black">
                            طباعة
                        </a>

                        <button onclick="confirm('هل أنت متأكد من حذف هذا الشيت؟') || event.stopImmediatePropagation()"
                            wire:click="deleteSheet({{ $sheet->id }})"
                            class="px-3 py-3 rounded-2xl bg-rose-500/10 text-rose-400 text-xs font-black">
                            حذف
                        </button>

                    </div>

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا يوجد شيتات لهذا المريض حتى الآن
                    </p>

                    <a href="{{ route('patients.sheets.create', $patient) }}"
                        class="inline-flex mt-5 px-6 py-3 rounded-2xl bg-blue-600 text-white font-black">
                        إضافة أول شيت
                    </a>
                </div>
            @endforelse
        </div>

        <div class="p-5 md:p-6 border-t border-slate-800 bg-slate-900/60">
            {{ $sheets->links() }}
        </div>

    </div>

</div>
