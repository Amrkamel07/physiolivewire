<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Patients
                </p>
                <h1 class="text-2xl md:text-3xl font-black text-white">
                    إدارة المرضى
                </h1>
                <p class="text-sm text-slate-400 mt-2">
                    إضافة المرضى، متابعة الجلسات، تعديل البيانات، وفتح الملف الطبي بسهولة.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:border-blue-500/50 font-bold transition">
                    رجوع للوحة التحكم
                </a>

                <button wire:click="toggleForm"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-2xl font-black transition
                    {{ $showForm && !$patientId ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-blue-600 hover:bg-blue-500 text-white' }}">
                    {{ $showForm && !$patientId ? 'إلغاء الإضافة' : 'إضافة مريض جديد' }}
                </button>
            </div>
        </div>
    </div>

    {{-- Search --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-4 md:p-5">
        <input wire:model.live.debounce.200ms="search"
            type="text"
            placeholder="ابحث باسم المريض أو رقم الهاتف..."
            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
    </div>

    {{-- Create Patient Form --}}
    <div id="patient-form" class="scroll-mt-10">
        @if($showForm && !$patientId)
            <div class="bg-slate-950 border border-blue-500/20 rounded-3xl p-6 md:p-8 shadow-xl">

                <div class="mb-6">
                    <h3 class="text-xl font-black text-white">
                        تسجيل مريض جديد
                    </h3>
                    <p class="text-sm text-slate-400 mt-1">
                        أدخل بيانات المريض الأساسية وخطة الجلسات.
                    </p>
                </div>

                <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">الاسم بالكامل</label>
                        <input wire:model="name"
                            type="text"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                        @error('name')
                            <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">رقم الهاتف</label>
                        <input wire:model="phone"
                            type="text"
                            dir="ltr"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white text-left focus:border-blue-500 focus:ring-0 outline-none">
                        @error('phone')
                            <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">العمر</label>
                        <input wire:model="age"
                            type="number"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">منطقة الإصابة</label>
                        <select wire:model="body_part"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                            <option value="">اختر منطقة الإصابة...</option>
                            @if($body_part && ! in_array($body_part, $bodyPartOptionValues, true))
                                <option value="{{ $body_part }}">{{ $body_part }} - مسجلة سابقاً</option>
                            @endif
                            @foreach($bodyPartOptions as $group => $options)
                                <optgroup label="{{ $group }}">
                                    @foreach($options as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">إجمالي الجلسات</label>
                        <input wire:model="total_sessions"
                            type="number"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">الجلسات المكتملة</label>
                        <input wire:model="completed_sessions"
                            type="number"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="md:col-span-3 space-y-2">
                        <label class="text-xs font-bold text-slate-400">التشخيص والملاحظات</label>
                        <textarea wire:model="medical_condition"
                            rows="3"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none"></textarea>
                    </div>

                    <div class="md:col-span-3 flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-800">
                        <button type="button"
                            wire:click="toggleForm"
                            class="px-6 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                            إلغاء
                        </button>

                        <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                            حفظ المريض
                        </button>
                    </div>

                </form>
            </div>
        @endif
    </div>

    {{-- Patients List --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">المريض</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">منطقة الإصابة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">تقدم الجلسات</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($patients as $patient)
                        @php
                            $progress = $patient->total_sessions > 0
                                ? round(($patient->completed_sessions / $patient->total_sessions) * 100)
                                : 0;
                        @endphp

                        <tr wire:key="p-{{ $patient->id }}"
                            class="hover:bg-white/[0.03] transition {{ $patientId == $patient->id ? 'bg-blue-500/5' : '' }}">

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                                        {{ mb_substr($patient->name, 0, 1) }}
                                    </div>

                                    <div>
                                        <p class="font-black text-white">
                                            {{ $patient->name }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1" dir="ltr">
                                            {{ $patient->phone }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1 rounded-xl bg-slate-900 border border-slate-800 text-xs font-bold text-slate-300">
                                    {{ $patient->body_part ?: 'غير محدد' }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="max-w-[180px] mx-auto">
                                    <div class="flex justify-between text-xs font-bold mb-2">
                                        <span class="text-blue-400">
                                            {{ $patient->completed_sessions }}/{{ $patient->total_sessions }}
                                        </span>
                                        <span class="text-slate-500">
                                            {{ $progress }}%
                                        </span>
                                    </div>

                                    <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-500 rounded-full transition-all duration-700"
                                            style="width: {{ min(100, max(0, $progress)) }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('patients.profile', $patient) }}"
                                        class="px-4 py-2 rounded-xl bg-emerald-500/10 text-emerald-400 hover:bg-emerald-600 hover:text-white text-xs font-black transition">
                                        الملف
                                    </a>

                                    <a href="{{ route('patients.sheets.index', $patient) }}"
                                        class="px-4 py-2 rounded-xl bg-amber-500/10 text-amber-300 hover:bg-amber-600 hover:text-white text-xs font-black transition">
                                        الشيتات
                                    </a>

                                    <a href="{{ route('patients.progress.show', $patient) }}"
                                        class="px-4 py-2 rounded-xl bg-cyan-500/10 text-cyan-300 hover:bg-cyan-600 hover:text-white text-xs font-black transition">
                                        التقدم
                                    </a>

                                    <button wire:click="toggleForm({{ $patient->id }})"
                                        class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                        {{ $patientId == $patient->id ? 'إغلاق' : 'تعديل' }}
                                    </button>

                                    <button onclick="confirm('هل أنت متأكد من حذف هذا المريض؟') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $patient->id }})"
                                        class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                        حذف
                                    </button>
                                </div>
                            </td>

                        </tr>

                        {{-- Inline Edit Form --}}
                        @if($showForm && $patientId == $patient->id)
                            <tr wire:key="p-edit-{{ $patient->id }}" class="bg-slate-900/70">
                                <td colspan="4" class="px-6 py-6">
                                    <form wire:submit.prevent="save"
                                        class="grid grid-cols-1 lg:grid-cols-12 gap-4 rounded-3xl border border-blue-500/20 bg-slate-950 p-5">

                                        <div class="lg:col-span-3 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">الاسم بالكامل</label>
                                            <input wire:model="name"
                                                type="text"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                            @error('name')
                                                <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="lg:col-span-2 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">رقم الهاتف</label>
                                            <input wire:model="phone"
                                                type="text"
                                                dir="ltr"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white text-left focus:border-blue-500 focus:ring-0 outline-none">
                                            @error('phone')
                                                <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="lg:col-span-1 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">العمر</label>
                                            <input wire:model="age"
                                                type="number"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                        </div>

                                        <div class="lg:col-span-2 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">منطقة الإصابة</label>
                                            <select wire:model="body_part"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                                <option value="">اختر منطقة الإصابة...</option>
                                                @if($body_part && ! in_array($body_part, $bodyPartOptionValues, true))
                                                    <option value="{{ $body_part }}">{{ $body_part }} - مسجلة سابقاً</option>
                                                @endif
                                                @foreach($bodyPartOptions as $group => $options)
                                                    <optgroup label="{{ $group }}">
                                                        @foreach($options as $option)
                                                            <option value="{{ $option }}">{{ $option }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="lg:col-span-2 grid grid-cols-2 gap-3">
                                            <div class="space-y-2">
                                                <label class="text-xs font-bold text-slate-400">إجمالي</label>
                                                <input wire:model="total_sessions"
                                                    type="number"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white text-center focus:border-blue-500 focus:ring-0 outline-none">
                                            </div>

                                            <div class="space-y-2">
                                                <label class="text-xs font-bold text-slate-400">مكتملة</label>
                                                <input wire:model="completed_sessions"
                                                    type="number"
                                                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white text-center focus:border-blue-500 focus:ring-0 outline-none">
                                            </div>
                                        </div>

                                        <div class="lg:col-span-2 flex items-end gap-2">
                                            <button type="button"
                                                wire:click="toggleForm({{ $patient->id }})"
                                                class="flex-1 px-4 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                                                إلغاء
                                            </button>

                                            <button type="submit"
                                                class="flex-1 px-4 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                                                حفظ
                                            </button>
                                        </div>

                                        <div class="lg:col-span-12 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">التشخيص والملاحظات</label>
                                            <textarea wire:model="medical_condition"
                                                rows="2"
                                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none"></textarea>
                                        </div>

                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا يوجد مرضى حالياً
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($patients as $patient)
                @php
                    $progress = $patient->total_sessions > 0
                        ? round(($patient->completed_sessions / $patient->total_sessions) * 100)
                        : 0;
                @endphp

                <div class="p-5 space-y-4 {{ $patientId == $patient->id ? 'bg-blue-500/5' : '' }}">

                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                                {{ mb_substr($patient->name, 0, 1) }}
                            </div>

                            <div>
                                <h3 class="text-base font-black text-white">
                                    {{ $patient->name }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-1" dir="ltr">
                                    {{ $patient->phone }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">منطقة الإصابة</p>
                            <p class="text-sm text-white font-black">
                                {{ $patient->body_part ?: 'غير محدد' }}
                            </p>
                        </div>

                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">الجلسات</p>
                            <p class="text-sm text-blue-400 font-black">
                                {{ $patient->completed_sessions }}/{{ $patient->total_sessions }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-bold mb-2">
                            <span class="text-slate-400">تقدم العلاج</span>
                            <span class="text-blue-400">{{ $progress }}%</span>
                        </div>

                        <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full"
                                style="width: {{ min(100, max(0, $progress)) }}%">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('patients.profile', $patient) }}"
                            class="px-3 py-2 rounded-xl bg-emerald-500/10 text-emerald-400 text-center text-xs font-black">
                            الملف
                        </a>

                        <a href="{{ route('patients.sheets.index', $patient) }}"
                            class="px-3 py-2 rounded-xl bg-amber-500/10 text-amber-300 text-center text-xs font-black">
                            الشيتات
                        </a>

                        <a href="{{ route('patients.progress.show', $patient) }}"
                            class="px-3 py-2 rounded-xl bg-cyan-500/10 text-cyan-300 text-center text-xs font-black">
                            التقدم
                        </a>

                        <button wire:click="toggleForm({{ $patient->id }})"
                            class="px-3 py-2 rounded-xl bg-blue-500/10 text-blue-400 text-xs font-black">
                            {{ $patientId == $patient->id ? 'إغلاق' : 'تعديل' }}
                        </button>

                        <button onclick="confirm('هل أنت متأكد من حذف هذا المريض؟') || event.stopImmediatePropagation()"
                            wire:click="delete({{ $patient->id }})"
                            class="px-3 py-2 rounded-xl bg-rose-500/10 text-rose-400 text-xs font-black">
                            حذف
                        </button>
                    </div>

                    @if($showForm && $patientId == $patient->id)
                        <form wire:submit.prevent="save"
                            class="grid grid-cols-1 gap-3 rounded-3xl border border-blue-500/20 bg-slate-900 p-4">

                            <input wire:model="name"
                                type="text"
                                placeholder="الاسم بالكامل"
                                class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white outline-none">

                            <input wire:model="phone"
                                type="text"
                                placeholder="رقم الهاتف"
                                dir="ltr"
                                class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white text-left outline-none">

                            <div class="grid grid-cols-2 gap-3">
                                <input wire:model="age"
                                    type="number"
                                    placeholder="العمر"
                                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white outline-none">

                                <select wire:model="body_part"
                                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white outline-none">
                                    <option value="">منطقة الإصابة...</option>
                                    @if($body_part && ! in_array($body_part, $bodyPartOptionValues, true))
                                        <option value="{{ $body_part }}">{{ $body_part }} - مسجلة سابقاً</option>
                                    @endif
                                    @foreach($bodyPartOptions as $group => $options)
                                        <optgroup label="{{ $group }}">
                                            @foreach($options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <input wire:model="total_sessions"
                                    type="number"
                                    placeholder="إجمالي الجلسات"
                                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white text-center outline-none">

                                <input wire:model="completed_sessions"
                                    type="number"
                                    placeholder="الجلسات المكتملة"
                                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white text-center outline-none">
                            </div>

                            <textarea wire:model="medical_condition"
                                rows="2"
                                placeholder="التشخيص والملاحظات"
                                class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-4 py-3 text-white outline-none"></textarea>

                            <div class="grid grid-cols-2 gap-3">
                                <button type="button"
                                    wire:click="toggleForm({{ $patient->id }})"
                                    class="px-4 py-3 rounded-2xl bg-slate-800 text-slate-300 font-bold">
                                    إلغاء
                                </button>

                                <button type="submit"
                                    class="px-4 py-3 rounded-2xl bg-blue-600 text-white font-black">
                                    حفظ
                                </button>
                            </div>

                        </form>
                    @endif

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا يوجد مرضى حالياً
                    </p>
                </div>
            @endforelse
        </div>

        <div class="p-5 md:p-6 border-t border-slate-800 bg-slate-900/60">
            {{ $patients->links() }}
        </div>

    </div>

</div>
