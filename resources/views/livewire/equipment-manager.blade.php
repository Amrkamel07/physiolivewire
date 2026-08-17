<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-slate-950 border border-emerald-500/20 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-emerald-400 mb-2">أجهزة صالحة</p>
            <h3 class="text-3xl font-black text-white">{{ number_format($stats['good']) }}</h3>
        </div>

        <div class="bg-slate-950 border border-amber-500/20 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-amber-400 mb-2">تحتاج صيانة</p>
            <h3 class="text-3xl font-black text-white">{{ number_format($stats['repair']) }}</h3>
        </div>

        <div class="bg-slate-950 border border-rose-500/20 rounded-3xl p-6 shadow-xl">
            <p class="text-xs font-bold text-rose-400 mb-2">تحتاج استبدال</p>
            <h3 class="text-3xl font-black text-white">{{ number_format($stats['replace']) }}</h3>
        </div>

    </div>

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-indigo-400 uppercase tracking-widest mb-2">
                    Equipment Inventory
                </p>
                <h2 class="text-2xl md:text-3xl font-black text-white">
                    إدارة الأجهزة
                </h2>
                <p class="text-sm text-slate-400 mt-2">
                    متابعة الأجهزة الصالحة، الأجهزة تحت الصيانة، والأجهزة التي تحتاج إلى استبدال.
                </p>
            </div>

            <button wire:click="toggleForm"
                class="w-full lg:w-auto px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-black transition">
                {{ $showForm ? 'إغلاق النموذج' : 'إضافة جهاز جديد' }}
            </button>

        </div>
    </div>

    {{-- Search --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-4 md:p-5">
        <input wire:model.live.debounce.300ms="search"
            type="text"
            placeholder="ابحث باسم الجهاز..."
            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-0 outline-none">
    </div>

    {{-- Form --}}
    <div id="equipment-form" class="scroll-mt-10">
        @if($showForm)
            <div class="bg-slate-950 border border-indigo-500/20 rounded-3xl p-6 md:p-8 shadow-xl">

                <div class="mb-6">
                    <h3 class="text-xl font-black text-white">
                        {{ $equipmentId ? 'تعديل بيانات الجهاز' : 'إضافة جهاز جديد' }}
                    </h3>
                    <p class="text-sm text-slate-400 mt-1">
                        أدخل اسم الجهاز وكميات الحالة الحالية.
                    </p>
                </div>

                <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div class="md:col-span-3 space-y-2">
                        <label class="text-xs font-bold text-slate-400">اسم الجهاز / المعدات</label>
                        <input wire:model="name"
                            type="text"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-0 outline-none">
                        @error('name')
                            <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-emerald-400">الكمية الصالحة</label>
                        <input wire:model="qty_good"
                            type="number"
                            min="0"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-amber-400">تحت الصيانة</label>
                        <input wire:model="qty_repair"
                            type="number"
                            min="0"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-amber-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-rose-400">تحتاج استبدال</label>
                        <input wire:model="qty_replace"
                            type="number"
                            min="0"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-rose-500 focus:ring-0 outline-none">
                    </div>

                    <div class="md:col-span-3 flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-800">
                        <button type="button"
                            wire:click="$set('showForm', false)"
                            class="px-6 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                            إلغاء
                        </button>

                        <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 text-white font-black transition">
                            {{ $equipmentId ? 'تحديث البيانات' : 'حفظ الجهاز' }}
                        </button>
                    </div>

                </form>
            </div>
        @endif
    </div>

    {{-- Equipment List --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">الجهاز</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">صالحة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">صيانة</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">استبدال</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($equipment as $item)
                        <tr class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <p class="font-black text-white">
                                    {{ $item->name }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    ID: EQ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex justify-center min-w-[48px] px-3 py-1 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-black">
                                    {{ $item->qty_good }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex justify-center min-w-[48px] px-3 py-1 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 font-black">
                                    {{ $item->qty_repair }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex justify-center min-w-[48px] px-3 py-1 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 font-black">
                                    {{ $item->qty_replace }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="toggleForm({{ $item->id }})"
                                        x-on:click="
                                            $wire.set('showForm', true);
                                            $nextTick(() => {
                                                const el = document.getElementById('equipment-form');
                                                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                            });
                                        "
                                        class="px-4 py-2 rounded-xl bg-indigo-500/10 text-indigo-400 hover:bg-indigo-600 hover:text-white text-xs font-black transition">
                                        تعديل
                                    </button>

                                    <button wire:click="delete({{ $item->id }})"
                                        wire:confirm="هل أنت متأكد من حذف هذا الجهاز؟"
                                        class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                        حذف
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا توجد أجهزة حالياً
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($equipment as $item)
                <div class="p-5 space-y-4">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-black text-white">
                                {{ $item->name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                ID: EQ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <button wire:click="toggleForm({{ $item->id }})"
                                x-on:click="
                                    $wire.set('showForm', true);
                                    $nextTick(() => {
                                        const el = document.getElementById('equipment-form');
                                        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                    });
                                "
                                class="px-3 py-2 rounded-xl bg-indigo-500/10 text-indigo-400 text-xs font-black">
                                تعديل
                            </button>

                            <button wire:click="delete({{ $item->id }})"
                                wire:confirm="هل أنت متأكد من حذف هذا الجهاز؟"
                                class="px-3 py-2 rounded-xl bg-rose-500/10 text-rose-400 text-xs font-black">
                                حذف
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-4 text-center">
                            <p class="text-xs text-emerald-400 font-bold mb-1">صالحة</p>
                            <p class="text-xl font-black text-white">{{ $item->qty_good }}</p>
                        </div>

                        <div class="bg-amber-500/10 border border-amber-500/20 rounded-2xl p-4 text-center">
                            <p class="text-xs text-amber-400 font-bold mb-1">صيانة</p>
                            <p class="text-xl font-black text-white">{{ $item->qty_repair }}</p>
                        </div>

                        <div class="bg-rose-500/10 border border-rose-500/20 rounded-2xl p-4 text-center">
                            <p class="text-xs text-rose-400 font-bold mb-1">استبدال</p>
                            <p class="text-xl font-black text-white">{{ $item->qty_replace }}</p>
                        </div>
                    </div>

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا توجد أجهزة حالياً
                    </p>
                </div>
            @endforelse
        </div>

        <div class="p-5 md:p-6 border-t border-slate-800 bg-slate-900/60">
            {{ $equipment->links() }}
        </div>

    </div>

</div>