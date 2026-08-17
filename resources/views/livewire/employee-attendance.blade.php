<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Staff Attendance
                </p>

                <h1 class="text-2xl md:text-3xl font-black text-white">
                    إدارة الطاقم
                </h1>

                <p class="text-sm text-slate-400 mt-2">
                    متابعة حضور وانصراف الطاقم مع التحقق من الموقع الجغرافي.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:border-blue-500/50 font-bold transition">
                رجوع للوحة التحكم
            </a>

        </div>
    </div>

    {{-- Attendance Panel --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        {{-- Panel Header --}}
        <div class="p-6 md:p-8 border-b border-slate-800">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                <div>
                    <h2 class="text-xl md:text-2xl font-black text-white">
                        {{ auth()->user()->role === 'admin' ? 'حضور وانصراف الطاقم الطبي' : 'سجل الحضور الخاص بي' }}
                    </h2>

                    <p class="text-sm text-slate-400 mt-2">
                        {{ auth()->user()->role === 'admin'
                            ? 'يمكن متابعة حالة الحضور والتحقق من قرب الموظف من العيادة.'
                            : 'اضغط على زر تسجيل الموقع لتحديث حالة حضورك.' }}
                    </p>
                </div>

                <div class="inline-flex items-center justify-center px-4 py-2 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-black">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>

            </div>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">الموظف</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الحالة الجغرافية</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الإجراء</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">وقت الحضور</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($employees as $employee)
                        @php
                            $record = $employee->attendances()
                                ->where('attendance_date', now()->toDateString())
                                ->first();
                        @endphp

                        <tr class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                                        {{ mb_substr($employee->name, 0, 1) }}
                                    </div>

                                    <div>
                                        <p class="font-black text-white">
                                            {{ $employee->name }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $employee->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                @if($record)
                                    <span class="inline-flex px-3 py-1 rounded-xl text-xs font-black border
                                        {{ $record->is_near_clinic
                                            ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                            : 'bg-rose-500/10 text-rose-400 border-rose-500/20' }}">
                                        {{ $record->is_near_clinic ? 'داخل العيادة' : 'خارج العيادة' }}
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-xl bg-slate-900 border border-slate-800 text-xs font-bold text-slate-500">
                                        لم يتم التسجيل
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-5 text-center">
                                <button type="button"
                                    onclick="initLocationCheck({{ $employee->id }})"
                                    class="px-4 py-2 rounded-xl text-xs font-black transition
                                    {{ $record
                                        ? 'bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white'
                                        : 'bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white' }}">
                                    {{ $record ? 'تحديث الموقع' : 'تسجيل الحضور' }}
                                </button>
                            </td>

                            <td class="px-6 py-5 text-left">
                                @if($record)
                                    <p class="text-sm font-black text-blue-400 tabular-nums">
                                        {{ \Carbon\Carbon::parse($record->check_in_time)->format('h:i A') }}
                                    </p>
                                @else
                                    <p class="text-xs font-bold text-slate-600">
                                        --:--
                                    </p>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا يوجد موظفون حالياً
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($employees as $employee)
                @php
                    $record = $employee->attendances()
                        ->where('attendance_date', now()->toDateString())
                        ->first();
                @endphp

                <div class="p-5 space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                            {{ mb_substr($employee->name, 0, 1) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-black text-white truncate">
                                {{ $employee->name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 truncate">
                                {{ $employee->email }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">
                                الحالة الجغرافية
                            </p>

                            @if($record)
                                <p class="text-sm font-black {{ $record->is_near_clinic ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $record->is_near_clinic ? 'داخل العيادة' : 'خارج العيادة' }}
                                </p>
                            @else
                                <p class="text-sm font-bold text-slate-500">
                                    لم يتم التسجيل
                                </p>
                            @endif
                        </div>

                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">
                                وقت الحضور
                            </p>

                            @if($record)
                                <p class="text-sm font-black text-blue-400">
                                    {{ \Carbon\Carbon::parse($record->check_in_time)->format('h:i A') }}
                                </p>
                            @else
                                <p class="text-sm font-bold text-slate-600">
                                    --:--
                                </p>
                            @endif
                        </div>
                    </div>

                    <button type="button"
                        onclick="initLocationCheck({{ $employee->id }})"
                        class="w-full px-4 py-3 rounded-2xl text-sm font-black transition
                        {{ $record
                            ? 'bg-rose-500/10 text-rose-400'
                            : 'bg-blue-500/10 text-blue-400' }}">
                        {{ $record ? 'تحديث الموقع' : 'تسجيل الحضور' }}
                    </button>

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا يوجد موظفون حالياً
                    </p>
                </div>
            @endforelse
        </div>

    </div>

    @script
    <script>
        window.initLocationCheck = function(employeeId) {
            if (!navigator.geolocation) {
                alert("المتصفح لا يدعم تحديد الموقع");
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    $wire.toggleAttendance(
                        employeeId,
                        position.coords.latitude,
                        position.coords.longitude
                    );
                },
                () => {
                    alert("يرجى تفعيل صلاحية الموقع لتتمكن من تسجيل الحضور.");
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }
    </script>
    @endscript

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

</div>