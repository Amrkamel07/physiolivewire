<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    @can('view-profits')
        {{-- Lifetime Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="bg-slate-950 border border-emerald-500/20 rounded-3xl p-6 shadow-xl">
                <p class="text-xs font-bold text-emerald-400 mb-2">إجمالي الإيرادات</p>
                <h3 class="text-3xl font-black text-white">
                    {{ number_format($totalRevenue) }}
                    <span class="text-xs text-slate-500">EGP</span>
                </h3>
            </div>

            <div class="bg-slate-950 border border-rose-500/20 rounded-3xl p-6 shadow-xl">
                <p class="text-xs font-bold text-rose-400 mb-2">إجمالي المصروفات</p>
                <h3 class="text-3xl font-black text-white">
                    {{ number_format($totalExpense) }}
                    <span class="text-xs text-slate-500">EGP</span>
                </h3>
            </div>

            <div class="bg-slate-950 border border-blue-500/20 rounded-3xl p-6 shadow-xl">
                <p class="text-xs font-bold text-blue-400 mb-2">صافي الربح الكلي</p>
                <h3 class="text-3xl font-black text-white">
                    {{ number_format($totalLeft) }}
                    <span class="text-xs text-slate-500">EGP</span>
                </h3>
            </div>

        </div>
    @endcan

    {{-- Daily / Monthly Cash Flow --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">

        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8">

            <div class="flex-1">
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Cash Flow
                </p>
                <h2 class="text-2xl md:text-3xl font-black text-white">
                    حركة الخزينة
                </h2>
                <p class="text-sm text-slate-400 mt-2">
                    متابعة الإيرادات والمصروفات اليومية والشهرية بشكل واضح وسريع.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-[2]">

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">وارد اليوم</p>
                    <p class="text-2xl font-black text-emerald-400">
                        {{ number_format($revenueToday) }}
                    </p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">منصرف اليوم</p>
                    <p class="text-2xl font-black text-rose-400">
                        {{ number_format($expensesToday ?? 0) }}
                    </p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">صافي اليوم</p>
                    <p class="text-2xl font-black text-blue-400">
                        {{ number_format($revenueToday - ($expensesToday ?? 0)) }}
                    </p>
                </div>

            </div>

        </div>

        @can('view-profits')
            <div class="mt-6 pt-6 border-t border-slate-800 grid grid-cols-1 md:grid-cols-3 gap-3">

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">وارد الشهر</p>
                    <p class="text-xl font-black text-emerald-400">
                        {{ number_format($revenueMonth ?? 0) }}
                    </p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">منصرف الشهر</p>
                    <p class="text-xl font-black text-rose-400">
                        {{ number_format($expensesMonth ?? 0) }}
                    </p>
                </div>

                <div class="bg-slate-900 border border-blue-500/20 rounded-2xl p-5">
                    <p class="text-xs text-slate-500 font-bold mb-2">صافي الشهر</p>
                    <p class="text-xl font-black text-blue-400">
                        {{ number_format(($revenueMonth ?? 0) - ($expensesMonth ?? 0)) }}
                    </p>
                </div>

            </div>
        @endcan

    </div>

    {{-- Header + Add Button --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Financial Ledger
                </p>
                <h2 class="text-2xl md:text-3xl font-black text-white">
                    إدارة العمليات المالية
                </h2>
                <p class="text-sm text-slate-400 mt-2">
                    إضافة، تعديل، تصفية، ومراجعة جميع الإيرادات والمصروفات.
                </p>
            </div>

            <button wire:click="toggleForm"
                class="w-full md:w-auto px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                {{ $showForm ? 'إغلاق النموذج' : 'إضافة معاملة جديدة' }}
            </button>

        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-4 md:p-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

            <div class="md:col-span-5">
                <input wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="ابحث بالبيان أو الفئة..."
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
            </div>

            <div class="md:col-span-3">
                <select wire:model.live="filterType"
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
                    <option value="">كل الأنواع</option>
                    <option value="revenue">إيرادات فقط</option>
                    <option value="expense">مصروفات فقط</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <input wire:model.live="filterDate"
                    type="date"
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
            </div>

            <div class="md:col-span-1">
                @if($search || $filterType || $filterDate)
                    <button wire:click="resetFilters"
                        class="w-full h-full min-h-[48px] bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white rounded-2xl font-black transition">
                        مسح
                    </button>
                @endif
            </div>

        </div>
    </div>

    {{-- Transaction Form --}}
    <div id="transaction-form" class="scroll-mt-10">
        @if($showForm)
            <div class="bg-slate-950 border border-blue-500/20 rounded-3xl p-6 md:p-8 shadow-xl">

                <div class="mb-6">
                    <h3 class="text-xl font-black text-white">
                        {{ $isEditing ? 'تعديل المعاملة' : 'تسجيل معاملة جديدة' }}
                    </h3>
                    <p class="text-sm text-slate-400 mt-1">
                        أدخل نوع العملية، التصنيف، والمبلغ.
                    </p>
                </div>

                <form wire:submit.prevent="store" class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">البيان / الفئة</label>
                        <input wire:model="category"
                            type="text"
                            placeholder="مثلاً: صيانة، كشف، جلسة"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">المبلغ</label>
                        <input wire:model="amount"
                            type="number"
                            step="0.01"
                            placeholder="0.00"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">نوع العملية</label>
                        <select wire:model="type"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
                            <option value="">اختر النوع</option>
                            <option value="revenue">إيراد وارد</option>
                            <option value="expense">مصروف صادر</option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-800">
                        <button type="button"
                            wire:click="$set('showForm', false)"
                            class="px-6 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                            إلغاء
                        </button>

                        <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                            حفظ المعاملة
                        </button>
                    </div>

                </form>
            </div>
        @endif
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">النوع</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">التصنيف</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">التاريخ</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">المبلغ</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($transactions as $txn)
                        <tr class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <span class="inline-flex px-3 py-1 rounded-xl text-xs font-black border
                                    {{ $txn->type == 'revenue'
                                        ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                        : 'bg-rose-500/10 text-rose-400 border-rose-500/20' }}">
                                    {{ $txn->type == 'revenue' ? 'إيراد' : 'مصروف' }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-black text-white">
                                    {{ $txn->category }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-xs text-slate-500 font-bold whitespace-nowrap">
                                    {{ $txn->created_at->format('Y/m/d h:i A') }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-black whitespace-nowrap
                                    {{ $txn->type == 'revenue' ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $txn->type == 'revenue' ? '+' : '-' }}{{ number_format($txn->amount) }}
                                    <span class="text-xs text-slate-500">EGP</span>
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center gap-2">

                                    <button wire:click="edit({{ $txn->id }})"
                                        x-on:click="
                                            $wire.set('showForm', true);
                                            $nextTick(() => {
                                                const el = document.getElementById('transaction-form');
                                                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                            });
                                        "
                                        class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                        تعديل
                                    </button>

                                    <button onclick="confirm('هل أنت متأكد من حذف هذه العملية؟') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $txn->id }})"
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
                                    لا توجد معاملات مطابقة للبحث
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden space-y-4">
        @forelse($transactions as $txn)
            <div class="bg-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl space-y-4">

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="inline-flex px-3 py-1 rounded-xl text-xs font-black border mb-3
                            {{ $txn->type == 'revenue'
                                ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                : 'bg-rose-500/10 text-rose-400 border-rose-500/20' }}">
                            {{ $txn->type == 'revenue' ? 'إيراد' : 'مصروف' }}
                        </span>

                        <h3 class="text-lg font-black text-white">
                            {{ $txn->category }}
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $txn->created_at->format('Y/m/d h:i A') }}
                        </p>
                    </div>

                    <p class="text-xl font-black whitespace-nowrap
                        {{ $txn->type == 'revenue' ? 'text-emerald-400' : 'text-rose-400' }}">
                        {{ $txn->type == 'revenue' ? '+' : '-' }}{{ number_format($txn->amount) }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button wire:click="edit({{ $txn->id }})"
                        x-on:click="
                            $wire.set('showForm', true);
                            $nextTick(() => {
                                const el = document.getElementById('transaction-form');
                                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            });
                        "
                        class="px-4 py-3 rounded-2xl bg-blue-500/10 text-blue-400 text-xs font-black">
                        تعديل
                    </button>

                    <button onclick="confirm('هل أنت متأكد من حذف هذه العملية؟') || event.stopImmediatePropagation()"
                        wire:click="delete({{ $txn->id }})"
                        class="px-4 py-3 rounded-2xl bg-rose-500/10 text-rose-400 text-xs font-black">
                        حذف
                    </button>
                </div>

            </div>
        @empty
            <div class="bg-slate-950 border border-slate-800 rounded-3xl p-10 text-center">
                <p class="text-slate-400 font-bold">
                    لا توجد معاملات مطابقة للبحث
                </p>
            </div>
        @endforelse
    </div>

    <div class="p-5 md:p-6 flex justify-center">
        {{ $transactions->links() }}
    </div>

</div>