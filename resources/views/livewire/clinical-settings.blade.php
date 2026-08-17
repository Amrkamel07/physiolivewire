<div class="min-h-screen bg-slate-100 p-4 text-right text-slate-900 dark:bg-slate-950 dark:text-white md:p-8" dir="rtl">

    <div class="mx-auto max-w-[1500px] space-y-6">

        {{-- Header --}}
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-900">
            <div class="grid grid-cols-1 gap-6 p-5 md:p-6 xl:grid-cols-12 xl:items-center">
                <div class="xl:col-span-8">
                    <p class="mb-2 text-xs font-black uppercase text-blue-600 dark:text-blue-300">
                        Clinical Settings
                    </p>

                    <h1 class="text-2xl font-black tracking-tight text-slate-950 dark:text-white md:text-3xl">
                        مكتبة القوالب العلاجية
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm font-bold leading-7 text-slate-500 dark:text-slate-400">
                        جهز جمل العلاج والبرنامج المنزلي مرة واحدة، ثم استخدمها مباشرة داخل جلسة المريض حسب منطقة الإصابة.
                    </p>
                </div>

                <div class="xl:col-span-4">
                    <div class="grid grid-cols-3 gap-2">
                        <div class="rounded-lg border border-blue-500/20 bg-blue-500/10 p-4 text-center">
                            <p class="text-xs font-black text-slate-500 dark:text-slate-400">Treatment</p>
                            <p class="mt-1 text-2xl font-black text-blue-600 dark:text-blue-300">
                                {{ $treatmentCount }}
                            </p>
                        </div>

                        <div class="rounded-lg border border-emerald-500/20 bg-emerald-500/10 p-4 text-center">
                            <p class="text-xs font-black text-slate-500 dark:text-slate-400">Exercise</p>
                            <p class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-300">
                                {{ $exerciseCount }}
                            </p>
                        </div>

                        <div class="rounded-lg border border-amber-500/20 bg-amber-500/10 p-4 text-center">
                            <p class="text-xs font-black text-slate-500 dark:text-slate-400">Inactive</p>
                            <p class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-300">
                                {{ $inactiveCount }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Flash --}}
        @if(session('success'))
            <div class="rounded-lg border border-emerald-500/20 bg-emerald-500/10 p-4 font-black text-emerald-700 dark:text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-12">

            {{-- Form --}}
            <div class="xl:col-span-4">
                <div class="sticky top-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-slate-900">

                    <div class="mb-6 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-950 dark:text-white">
                                {{ $editingId ? 'تعديل قالب' : 'إضافة قالب جديد' }}
                            </h2>

                            <p class="mt-1 text-sm font-bold text-slate-500">
                                اختصر كتابة الجلسات المتكررة.
                            </p>
                        </div>

                        @if($editingId)
                            <button
                                type="button"
                                wire:click="resetForm"
                                class="rounded-lg bg-slate-100 px-4 py-2 text-xs font-black text-slate-700 transition hover:bg-slate-200 dark:bg-white/5 dark:text-slate-300">
                                جديد
                            </button>
                        @endif
                    </div>

                    <form wire:submit.prevent="save" class="space-y-4">

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">نوع القالب</label>

                            <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1 dark:bg-slate-950">
                                <button
                                    type="button"
                                    wire:click="setTemplateType('treatment')"
                                    class="rounded-md px-3 py-2 text-xs font-black transition {{ $form['type'] === 'treatment' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-white/5' }}"
                                >
                                    علاج منفذ
                                </button>

                                <button
                                    type="button"
                                    wire:click="setTemplateType('home_exercise')"
                                    class="rounded-md px-3 py-2 text-xs font-black transition {{ $form['type'] === 'home_exercise' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-white/5' }}"
                                >
                                    برنامج منزلي
                                </button>
                            </div>

                            @error('form.type')
                                <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">العنوان</label>

                            <input
                                type="text"
                                wire:model="form.title"
                                placeholder="مثال: Knee Strengthening - مرحلة أولى"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >

                            @error('form.title')
                                <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">منطقة الجسم</label>

                            <select
                                wire:model="form.body_part"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="">عام لكل المناطق</option>
                                @if($form['body_part'] && ! in_array($form['body_part'], $bodyPartOptionValues, true))
                                    <option value="{{ $form['body_part'] }}">{{ $form['body_part'] }} - مسجلة سابقاً</option>
                                @endif
                                @foreach($bodyPartOptions as $group => $options)
                                    <optgroup label="{{ $group }}">
                                        @foreach($options as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>

                            @error('form.body_part')
                                <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">المحتوى</label>

                            <textarea
                                wire:model="form.description"
                                rows="7"
                                placeholder="مثال:
- Mobilization grade II-III
- Strengthening 3 sets x 10 reps
- Ice 10 minutes after exercise"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold leading-7 text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            ></textarea>

                            @error('form.description')
                                <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-2 block text-xs font-black text-slate-500">الترتيب</label>

                                <input
                                    type="number"
                                    min="0"
                                    wire:model="form.sort_order"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                                >

                                @error('form.sort_order')
                                    <p class="mt-1 text-xs font-bold text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-xs font-black text-slate-500">الحالة</label>

                                <select
                                    wire:model="form.is_active"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                                >
                                    <option value="1">Active / ظاهر</option>
                                    <option value="0">Inactive / مخفي</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 pt-3 sm:flex-row">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-blue-600 px-6 py-3 text-sm font-black text-white shadow-sm transition hover:bg-blue-500"
                            >
                                {{ $editingId ? 'تحديث القالب' : 'حفظ القالب' }}
                            </button>

                            <button
                                type="button"
                                wire:click="resetForm"
                                class="rounded-lg border border-slate-200 bg-slate-50 px-6 py-3 text-sm font-black text-slate-700 transition hover:bg-slate-100 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                            >
                                تفريغ
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- List --}}
            <div class="space-y-6 xl:col-span-8">

                {{-- Filters --}}
                <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-slate-900">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-xs font-black text-slate-500">بحث</label>

                            <input
                                type="text"
                                wire:model.live.debounce.300ms="search"
                                placeholder="ابحث بالعنوان أو المنطقة أو المحتوى..."
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">النوع</label>

                            <select
                                wire:model.live="typeFilter"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="">كل الأنواع</option>
                                <option value="treatment">العلاج المنفذ</option>
                                <option value="home_exercise">البرنامج المنزلي</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black text-slate-500">الحالة</label>

                            <select
                                wire:model.live="statusFilter"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 font-bold text-slate-900 outline-none focus:border-blue-500 focus:ring-0 dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="">كل الحالات</option>
                                <option value="active">Active / ظاهر</option>
                                <option value="inactive">Inactive / مخفي</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Templates Cards --}}
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-900">

                    <div class="flex flex-col gap-3 border-b border-slate-200 p-5 dark:border-white/10 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h2 class="text-xl font-black text-slate-950 dark:text-white">
                                القوالب الطبية
                            </h2>

                            <p class="mt-1 text-sm font-bold text-slate-500">
                                اختر، عدل، انسخ، أو عطّل أي قالب.
                            </p>
                        </div>

                        <div wire:loading class="text-sm font-black text-blue-600 dark:text-blue-300">
                            Loading...
                        </div>
                    </div>

                    <div class="divide-y divide-slate-200 dark:divide-white/10">
                        @forelse($templates as $template)
                            <div wire:key="clinical-template-{{ $template->id }}" class="p-4 transition hover:bg-slate-50 dark:hover:bg-white/[0.03]">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                                    <div class="min-w-0 flex-1">
                                        <div class="mb-2 flex flex-wrap items-center gap-2">
                                            <span class="rounded-md px-2.5 py-1 text-xs font-black
                                                {{ $template->type === 'treatment'
                                                    ? 'bg-blue-500/10 text-blue-700 dark:text-blue-300'
                                                    : 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' }}">
                                                {{ $template->type_label }}
                                            </span>

                                            <span class="rounded-md px-2.5 py-1 text-xs font-black
                                                {{ $template->is_active
                                                    ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                                                    : 'bg-rose-500/10 text-rose-700 dark:text-rose-300' }}">
                                                {{ $template->is_active ? 'Active' : 'Inactive' }}
                                            </span>

                                            @if($template->body_part)
                                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-600 dark:bg-white/5 dark:text-slate-300">
                                                    {{ $template->body_part }}
                                                </span>
                                            @endif

                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-500 dark:bg-white/5">
                                                Order: {{ $template->sort_order }}
                                            </span>
                                        </div>

                                        <h3 class="text-lg font-black text-slate-950 dark:text-white">
                                            {{ $template->title }}
                                        </h3>

                                        <p class="mt-2 line-clamp-4 whitespace-pre-line text-sm font-bold leading-7 text-slate-600 dark:text-slate-300">
                                            {{ $template->description }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap gap-2 lg:justify-end">
                                        <button
                                            wire:click="edit({{ $template->id }})"
                                            class="rounded-lg bg-blue-500/10 px-4 py-2 text-xs font-black text-blue-700 transition hover:bg-blue-600 hover:text-white dark:text-blue-300"
                                        >
                                            تعديل
                                        </button>

                                        <button
                                            wire:click="duplicate({{ $template->id }})"
                                            class="rounded-lg bg-slate-500/10 px-4 py-2 text-xs font-black text-slate-700 transition hover:bg-slate-700 hover:text-white dark:text-slate-300"
                                        >
                                            نسخ
                                        </button>

                                        <button
                                            wire:click="toggleStatus({{ $template->id }})"
                                            class="rounded-lg bg-amber-500/10 px-4 py-2 text-xs font-black text-amber-700 transition hover:bg-amber-600 hover:text-white dark:text-amber-300"
                                        >
                                            {{ $template->is_active ? 'تعطيل' : 'تفعيل' }}
                                        </button>

                                        <button
                                            wire:click="delete({{ $template->id }})"
                                            wire:confirm="هل تريد حذف هذا القالب؟"
                                            class="rounded-lg bg-rose-500/10 px-4 py-2 text-xs font-black text-rose-700 transition hover:bg-rose-600 hover:text-white dark:text-rose-300"
                                        >
                                            حذف
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-500/10 text-3xl">
                                    🩺
                                </div>

                                <p class="text-xl font-black text-slate-950 dark:text-white">
                                    لا توجد قوالب حتى الآن
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-500">
                                    ابدأ بإضافة Treatment أو Home Exercise Template.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    @if($templates->hasPages())
                        <div class="border-t border-slate-200 p-5 dark:border-white/10">
                            {{ $templates->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
</div>
