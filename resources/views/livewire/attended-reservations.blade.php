<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-emerald-400 uppercase tracking-widest mb-2">
                    Attended Appointments
                </p>

                <h2 class="text-2xl md:text-3xl font-black text-white">
                    مواعيد تم الحضور
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    إدارة المواعيد التي حضر فيها المريض وتحويل حالتها إلى مكتمل.
                </p>
            </div>

            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl px-6 py-4">
                <p class="text-xs font-bold text-emerald-400 mb-1">
                    إجمالي المواعيد
                </p>

                <h3 class="text-2xl font-black text-white leading-none">
                    {{ $appointments->count() }}
                </h3>
            </div>

        </div>
    </div>

    {{-- Success Message --}}
    @if (session()->has('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl px-5 py-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Appointments --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        <div class="p-6 md:p-8 border-b border-slate-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="text-xl font-black text-white">
                    قائمة المواعيد
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    اضغط إكمال لتغيير حالة الموعد إلى مكتمل.
                </p>
            </div>

            <span class="inline-flex px-4 py-2 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-black">
                {{ $appointments->count() }} موعد
            </span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">#</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">المريض</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">موعد الجلسة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الحالة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse ($appointments as $appointment)
                        <tr wire:key="appointment-{{ $appointment->id }}" class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5 text-slate-500 font-black">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-black text-white">
                                    {{ $appointment->patient?->name ?? 'غير محدد' }}
                                </p>

                                <div class="flex flex-wrap gap-2 mt-1">
                                    <span class="text-xs text-slate-500">
                                        ID: {{ $appointment->id }}
                                    </span>

                                    @if($appointment->patient?->phone)
                                        <a href="tel:{{ $appointment->patient->phone }}"
                                            class="text-xs text-blue-400 font-bold" dir="ltr">
                                            {{ $appointment->patient->phone }}
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-600">
                                            لا يوجد هاتف
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-sm font-bold text-slate-300">
                                    {{ $appointment->appointment_date?->format('Y-m-d h:i A') ?? 'غير محدد' }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-black">
                                    تم الحضور
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">

                                    @if ($appointment->patient)
                                        <a href="{{ route('patients.profile', $appointment->patient) }}"
                                            class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                            ملف المريض
                                        </a>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="completeAppointment({{ $appointment->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="completeAppointment({{ $appointment->id }})"
                                        onclick="return confirm('هل أنت متأكد من تغيير حالة الموعد إلى مكتمل؟')"
                                        class="px-4 py-2 rounded-xl bg-emerald-500/10 text-emerald-400 hover:bg-emerald-600 hover:text-white text-xs font-black transition disabled:opacity-50">

                                        <span wire:loading.remove wire:target="completeAppointment({{ $appointment->id }})">
                                            إكمال
                                        </span>

                                        <span wire:loading wire:target="completeAppointment({{ $appointment->id }})">
                                            جاري...
                                        </span>
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا توجد مواعيد بحالة تم الحضور حالياً
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse ($appointments as $appointment)
                <div wire:key="mobile-appointment-{{ $appointment->id }}" class="p-5 space-y-4">

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-black text-white">
                                {{ $appointment->patient?->name ?? 'غير محدد' }}
                            </h3>

                            <span class="px-3 py-1 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-black">
                                تم الحضور
                            </span>
                        </div>

                        <p class="text-xs text-slate-500 mt-1">
                            ID: {{ $appointment->id }}
                        </p>

                        @if($appointment->patient?->phone)
                            <a href="tel:{{ $appointment->patient->phone }}"
                                class="inline-block text-xs text-blue-400 font-bold mt-1" dir="ltr">
                                {{ $appointment->patient->phone }}
                            </a>
                        @else
                            <p class="text-xs text-slate-600 mt-1">
                                لا يوجد هاتف
                            </p>
                        @endif
                    </div>

                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                        <p class="text-xs text-slate-500 font-bold mb-1">
                            موعد الجلسة
                        </p>

                        <p class="text-sm text-slate-300 font-black">
                            {{ $appointment->appointment_date?->format('Y-m-d h:i A') ?? 'غير محدد' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        @if ($appointment->patient)
                            <a href="{{ route('patients.profile', $appointment->patient) }}"
                                class="px-4 py-3 rounded-2xl bg-blue-500/10 text-blue-400 text-center text-xs font-black">
                                ملف المريض
                            </a>
                        @endif

                        <button
                            type="button"
                            wire:click="completeAppointment({{ $appointment->id }})"
                            wire:loading.attr="disabled"
                            wire:target="completeAppointment({{ $appointment->id }})"
                            onclick="return confirm('هل أنت متأكد من تغيير حالة الموعد إلى مكتمل؟')"
                            class="px-4 py-3 rounded-2xl bg-emerald-500/10 text-emerald-400 text-xs font-black disabled:opacity-50 {{ $appointment->patient ? '' : 'col-span-2' }}">

                            <span wire:loading.remove wire:target="completeAppointment({{ $appointment->id }})">
                                إكمال
                            </span>

                            <span wire:loading wire:target="completeAppointment({{ $appointment->id }})">
                                جاري...
                            </span>
                        </button>
                    </div>

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا توجد مواعيد بحالة تم الحضور حالياً
                    </p>
                </div>
            @endforelse
        </div>

    </div>

</div>
