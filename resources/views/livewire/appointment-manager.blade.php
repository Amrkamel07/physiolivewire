<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Appointments
                </p>
                <h2 class="text-2xl md:text-3xl font-black text-white">
                    إدارة المواعيد
                </h2>
                <p class="text-sm text-slate-400 mt-2">
                    إنشاء، تعديل، متابعة، وتحديث حالة مواعيد المرضى بسهولة.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full md:w-auto">
                <button wire:click="toggleAmountSetting"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500/10 hover:bg-emerald-600 text-emerald-400 hover:text-white border border-emerald-500/20 px-6 py-3 rounded-2xl font-black transition">
                    <span>تحديد مبلغ الجلسة</span>
                </button>

                <button wire:click="toggleForm"
                    class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl font-black transition">
                    <span>{{ $showForm ? 'إغلاق النموذج' : 'إضافة موعد جديد' }}</span>
                </button>
            </div>
        </div>
    </div>

    @if($showAmountSetting)
        <div class="bg-slate-950 border border-emerald-500/20 rounded-3xl p-5 md:p-6 shadow-xl">
            <form wire:submit.prevent="saveAmountSetting" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-7 space-y-2">
                    <label class="text-xs font-bold text-slate-400">مبلغ الجلسة للمواعيد الجديدة</label>
                    <input wire:model="defaultAppointmentAmount"
                        type="number"
                        min="0"
                        step="0.01"
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-0 outline-none">
                    @error('defaultAppointmentAmount')
                        <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-5 grid grid-cols-2 gap-3">
                    <button type="button"
                        wire:click="toggleAmountSetting"
                        class="px-5 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                        إلغاء
                    </button>

                    <button type="submit"
                        wire:confirm="سيتم استخدام هذا المبلغ للمواعيد الجديدة فقط. هل أنت متأكد؟"
                        class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-black transition">
                        حفظ المبلغ
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Status Statistics --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach([
            ['label' => 'الإجمالي', 'value' => $statusStats['total'], 'class' => 'text-white border-slate-700 bg-slate-900'],
            ['label' => 'انتظار', 'value' => $statusStats['reserved'], 'class' => 'text-amber-400 border-amber-500/20 bg-amber-500/10'],
            ['label' => 'مؤكد', 'value' => $statusStats['confirmed'], 'class' => 'text-blue-400 border-blue-500/20 bg-blue-500/10'],
            ['label' => 'تم الحضور', 'value' => $statusStats['attended'], 'class' => 'text-teal-400 border-teal-500/20 bg-teal-500/10'],
            ['label' => 'مكتمل', 'value' => $statusStats['completed'], 'class' => 'text-emerald-400 border-emerald-500/20 bg-emerald-500/10'],
            ['label' => 'ملغي', 'value' => $statusStats['cancelled'], 'class' => 'text-rose-400 border-rose-500/20 bg-rose-500/10'],
        ] as $stat)
            <div class="rounded-2xl border p-4 {{ $stat['class'] }}">
                <p class="text-[11px] font-black opacity-80">
                    {{ $stat['label'] }}
                </p>

                <p class="text-2xl font-black leading-none mt-2">
                    {{ $stat['value'] }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-4 md:p-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

            <div class="md:col-span-5">
                <input wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="ابحث باسم المريض أو رقم الهاتف..."
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
            </div>

            <div class="md:col-span-3">
                <select wire:model.live="filterStatus"
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
                    <option value="">جميع الحالات</option>
                    <option value="reserved">انتظار</option>
                    <option value="confirmed">مؤكد</option>
                    <option value="attended">تم الحضور</option>
                    <option value="completed">مكتمل</option>
                    <option value="cancelled">ملغي</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <input wire:model.live="filterDate"
                    type="date"
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
            </div>

            <div class="md:col-span-1">
                <button type="button"
                    wire:click="filterToday"
                    class="w-full min-h-[48px] bg-blue-500/10 hover:bg-blue-600 text-blue-400 hover:text-white rounded-2xl font-black transition">
                    اليوم
                </button>
            </div>

            <div class="md:col-span-1">
                @if($search || $filterStatus || $filterDate)
                    <button wire:click="resetFilters"
                        class="w-full h-full min-h-[48px] bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white rounded-2xl font-black transition">
                        مسح
                    </button>
                @endif
            </div>

        </div>
    </div>

    {{-- Form --}}
    <div id="appointment-form">
        @if($showForm && !$appointmentId)
            <div class="bg-slate-950 border border-blue-500/20 rounded-3xl p-6 md:p-8 shadow-xl">
                <div class="mb-6">
                    <h3 class="text-xl font-black text-white">
                        {{ $editingId ?? false ? 'تعديل الموعد' : 'إضافة موعد جديد' }}
                    </h3>
                    <p class="text-sm text-slate-400 mt-1">
                        أدخل بيانات الموعد ثم اضغط حفظ.
                    </p>
                </div>

                <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    {{-- Patient --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-xs font-bold text-slate-400">المريض</label>

                        <input type="text"
                            list="patients-list"
                            placeholder="اختر مريض أو اكتب اسمه..."
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none"
                            x-data="{
                                patients: {{ json_encode($patients->pluck('id', 'name')) }},
                                selectedId: @entangle('patient_id')
                            }"
                            @change="selectedId = patients[$el.value] || ''">

                        <datalist id="patients-list">
                            @foreach($patients as $p)
                                <option value="{{ $p->name }}"></option>
                            @endforeach
                        </datalist>

                        @error('patient_id')
                            <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">المبلغ</label>
                        <input wire:model="amount"
                            type="number"
                            placeholder="0"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-0 outline-none">
                    </div>

                    {{-- Date --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">تاريخ ووقت الموعد</label>
                        <input wire:model="appointment_date"
                            type="datetime-local"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    {{-- Status --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-xs font-bold text-slate-400">حالة الموعد</label>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @foreach([
                                'reserved' => 'انتظار',
                                'confirmed' => 'مؤكد',
                                'attended' => 'تم الحضور',
                                'completed' => 'مكتمل',
                                'cancelled' => 'ملغي'
                            ] as $key => $label)
                                <button type="button"
                                    wire:click="$set('status', '{{ $key }}')"
                                    class="px-4 py-3 rounded-2xl border text-sm font-black transition
                                    {{ $status === $key
                                        ? 'bg-blue-600 border-blue-500 text-white'
                                        : 'bg-slate-900 border-slate-800 text-slate-400 hover:text-white hover:border-slate-600' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="md:col-span-3 flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-800">
                        <button type="button"
                            wire:click="resetInput"
                            class="px-6 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                            إلغاء
                        </button>

                        <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                            حفظ الموعد
                        </button>
                    </div>

                </form>
            </div>
        @endif
    </div>

    {{-- Appointments List --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">المريض</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">التوقيت</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الحالة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">المبلغ</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($appointments as $app)
                        <tr wire:key="desktop-{{ $app->id }}" class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <p class="font-black text-white">
                                    {{ $app->patient->name }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $app->patient->phone }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <p class="text-sm font-bold text-white">
                                    {{ $app->appointment_date->format('Y-m-d') }}
                                </p>
                                <p class="text-xs font-bold text-blue-400 mt-1">
                                    {{ $app->appointment_date->format('h:i A') }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <select wire:change="updateStatus({{ $app->id }}, $event.target.value)"
                                    class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs font-black outline-none
                                    @if($app->status == 'completed') text-emerald-400
                                    @elseif($app->status == 'cancelled') text-rose-400
                                    @elseif($app->status == 'attended') text-teal-400
                                    @elseif($app->status == 'confirmed') text-blue-400
                                    @else text-amber-400
                                    @endif">
                                    <option value="reserved" {{ $app->status == 'reserved' ? 'selected' : '' }}>انتظار</option>
                                    <option value="confirmed" {{ $app->status == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                                    <option value="attended" {{ $app->status == 'attended' ? 'selected' : '' }}>تم الحضور</option>
                                    <option value="completed" {{ $app->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                                    <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                </select>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <p class="font-black text-white">
                                    {{ number_format($app->amount) }}
                                    <span class="text-xs text-slate-500">EGP</span>
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="toggleForm({{ $app->id }})"
                                        class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                        {{ $appointmentId == $app->id ? 'إغلاق' : 'تعديل' }}
                                    </button>

                                    <button wire:click="delete({{ $app->id }})"
                                        wire:confirm="هل أنت متأكد من حذف هذا الموعد؟"
                                        class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                        حذف
                                    </button>
                                </div>
                            </td>

                        </tr>
                        @if($showForm && $appointmentId == $app->id)
                            <tr wire:key="desktop-edit-{{ $app->id }}" class="bg-slate-900/50">
                                <td colspan="5" class="px-6 py-6">
                                    <form wire:submit.prevent="save" class="grid grid-cols-1 lg:grid-cols-12 gap-4 rounded-2xl border border-blue-500/20 bg-slate-950 p-5">
                                        <div class="lg:col-span-4 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">المريض</label>
                                            <select wire:model="patient_id" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                                @foreach($patients as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('patient_id') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="lg:col-span-3 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">التاريخ والوقت</label>
                                            <input wire:model="appointment_date" type="datetime-local" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                        </div>

                                        <div class="lg:col-span-2 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">الحالة</label>
                                            <select wire:model="status" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                                <option value="reserved">انتظار</option>
                                                <option value="confirmed">مؤكد</option>
                                                <option value="attended">تم الحضور</option>
                                                <option value="completed">مكتمل</option>
                                                <option value="cancelled">ملغي</option>
                                            </select>
                                        </div>

                                        <div class="lg:col-span-1 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">المبلغ</label>
                                            <input wire:model="amount" type="number" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-0 outline-none">
                                        </div>

                                        <div class="lg:col-span-2 flex items-end gap-2">
                                            <button type="button" wire:click="resetInput" class="flex-1 px-4 py-3 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold transition">إلغاء</button>
                                            <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">حفظ</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">لا توجد مواعيد حالياً</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($appointments as $app)
                <div wire:key="mobile-{{ $app->id }}" class="p-5 space-y-4">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-black text-white">
                                {{ $app->patient->name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $app->patient->phone }}
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <button wire:click="toggleForm({{ $app->id }})"
                                class="px-3 py-2 rounded-xl bg-blue-500/10 text-blue-400 text-xs font-black">
                                {{ $appointmentId == $app->id ? 'إغلاق' : 'تعديل' }}
                            </button>

                            <button wire:click="delete({{ $app->id }})"
                                wire:confirm="هل أنت متأكد من حذف هذا الموعد؟"
                                class="px-3 py-2 rounded-xl bg-rose-500/10 text-rose-400 text-xs font-black">
                                حذف
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">التوقيت</p>
                            <p class="text-sm text-white font-black">
                                {{ $app->appointment_date->format('Y-m-d') }}
                            </p>
                            <p class="text-xs text-blue-400 font-bold mt-1">
                                {{ $app->appointment_date->format('h:i A') }}
                            </p>
                        </div>

                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 font-bold mb-1">المبلغ</p>
                            <p class="text-sm text-emerald-400 font-black">
                                {{ number_format($app->amount) }}
                                <span class="text-xs">EGP</span>
                            </p>
                        </div>
                    </div>

                    <select wire:change="updateStatus({{ $app->id }}, $event.target.value)"
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-sm font-black outline-none
                        @if($app->status == 'completed') text-emerald-400
                        @elseif($app->status == 'cancelled') text-rose-400
                        @elseif($app->status == 'attended') text-teal-400
                        @elseif($app->status == 'confirmed') text-blue-400
                        @else text-amber-400
                        @endif">
                        <option value="reserved" {{ $app->status == 'reserved' ? 'selected' : '' }}>انتظار</option>
                        <option value="confirmed" {{ $app->status == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                        <option value="attended" {{ $app->status == 'attended' ? 'selected' : '' }}>تم الحضور</option>
                        <option value="completed" {{ $app->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                        <option value="cancelled" {{ $app->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                    </select>

                    @if($showForm && $appointmentId == $app->id)
                        <form wire:submit.prevent="save" class="grid grid-cols-1 gap-3 rounded-2xl border border-blue-500/20 bg-slate-900/70 p-4">
                            <select wire:model="patient_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                @foreach($patients as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                            <input wire:model="appointment_date" type="datetime-local" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                            <div class="grid grid-cols-2 gap-3">
                                <select wire:model="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                                    <option value="reserved">انتظار</option>
                                    <option value="confirmed">مؤكد</option>
                                    <option value="attended">تم الحضور</option>
                                    <option value="completed">مكتمل</option>
                                    <option value="cancelled">ملغي</option>
                                </select>
                                <input wire:model="amount" type="number" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-0 outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" wire:click="resetInput" class="px-4 py-3 rounded-xl bg-slate-800 text-slate-300 font-bold">إلغاء</button>
                                <button type="submit" class="px-4 py-3 rounded-xl bg-blue-600 text-white font-black">حفظ</button>
                            </div>
                        </form>
                    @endif

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">لا توجد مواعيد حالياً</p>
                </div>
            @endforelse
        </div>

        <div class="p-5 md:p-6 border-t border-slate-800 bg-slate-900/60">
            {{ $appointments->links() }}
        </div>

    </div>
</div>
