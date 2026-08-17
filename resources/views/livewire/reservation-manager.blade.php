<div class="space-y-8" dir="rtl">
    <!-- Header Section: Premium Sticky Design -->
    <div class="sticky top-0 z-50 custom-dark-card p-6 md:p-8 rounded-[2.5rem] border border-white/10 shadow-2xl flex flex-col lg:flex-row justify-between items-center gap-6 transition-all duration-300">
        <div class="flex flex-row items-center gap-5 w-full lg:w-auto">
            <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20 shrink-0">
                <span class="text-2xl text-white">📋</span>
            </div>
            <div class="text-right">
                <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight m-0">طلبات الحجز</h2>
                <div class="flex gap-2 mt-2 justify-start">
                    <div class="bg-blue-500/10 border border-blue-500/20 px-3 py-1 rounded-xl">
                        <span class="text-[10px] font-black text-blue-400 uppercase tracking-tighter">الإجمالي: {{ $reservations->total() }}</span>
                    </div>
                    <div class="bg-amber-500/10 border border-yellow-500 px-3 py-1 rounded-xl">
                        <span class="text-[10px] font-black text-yellow-400 uppercase tracking-tighter">انتظار: {{ $reservations->where('status', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
            <!-- Filter Date -->
            <div class="relative flex-1 group">
                <input wire:model.live="dateFilter" type="date"
                    class="w-full custom-input rounded-2xl pr-12 pl-4 py-4 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none">
                <span class="absolute inset-y-0 right-4 flex items-center text-slate-500 pointer-events-none group-focus-within:text-blue-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </span>
            </div>

            <!-- Search Field -->
            <div class="relative flex-[2] group">
                <input wire:model.live="search" type="text" placeholder="بحث باسم المريض..."
                    class="w-full custom-input rounded-2xl pr-12 pl-4 py-4 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 transition-all outline-none">
                <span class="absolute inset-y-0 right-4 flex items-center text-slate-500 group-focus-within:text-blue-400">🔍</span>
            </div>

            @if($search || $dateFilter)
                <button wire:click="resetFilters" type="button"
                    class="px-5 py-4 text-sm font-black text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 rounded-2xl transition-all border border-rose-500/20 active:scale-95">
                    ✕
                </button>
            @endif
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-8 py-5 rounded-[1.5rem] font-black shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Cards Container -->
<div class="hidden md:block custom-dark-card rounded-[2rem] border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-right">
            <thead class="bg-slate-900/70 text-slate-400 text-[11px] font-black">
                <tr>
                    <th class="p-4">المريض</th>
                    <th class="p-4">الهاتف</th>
                    <th class="p-4">الشكوى / المنطقة</th>
                    <th class="p-4">موعد الحجز</th>
                    <th class="p-4">منذ</th>
                    <th class="p-4">الحالة</th>
                    <th class="p-4 text-center">الإجراءات</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/5 text-sm font-bold">
                @forelse($reservations as $res)
                    @php
                        $statusMap = [
                            'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                            'called' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                            'converted' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                            'cancelled' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                        ];
                    @endphp

                    <tr class="hover:bg-white/[0.03] transition">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 bg-slate-700/50 border border-white/10 rounded-xl flex items-center justify-center text-lg font-black text-blue-400 shrink-0">
                                    {{ mb_substr($res->name, 0, 1) }}
                                </div>
                                <span class="font-black text-slate-100 whitespace-nowrap">
                                    {{ $res->name }}
                                </span>
                            </div>
                        </td>

                        <td class="p-4">
                            <span class="text-blue-400 text-xs font-black bg-blue-500/10 px-3 py-1 rounded-xl border border-blue-500/20" dir="ltr">
                                {{ $res->phone }}
                            </span>
                        </td>

                        <td class="p-4 text-slate-300">
                            {{ $res->pain_area ?: '-' }}
                        </td>

                        <td class="p-4 text-slate-300 whitespace-nowrap">
                            {{ $res->reservation_date ? \Carbon\Carbon::parse($res->reservation_date)->format('Y-m-d') : 'غير محدد' }}

                            @if($res->reservation_time)
                                <span class="text-blue-400" dir="ltr">
                                    {{ \Carbon\Carbon::parse($res->reservation_time)->format('g:i A') }}
                                </span>
                            @endif
                        </td>

                        <td class="p-4 text-slate-500 text-xs whitespace-nowrap">
                            {{ $res->created_at->diffForHumans() }}
                        </td>

                        <td class="p-4">
                            <select wire:change="updateStatus({{ $res->id }}, $event.target.value)"
                                class="appearance-none w-full min-w-[145px] {{ $statusMap[$res->status] ?? $statusMap['pending'] }} border rounded-xl px-3 py-2 text-[11px] font-black cursor-pointer focus:outline-none text-center">
                                <option value="pending" {{ $res->status == 'pending' ? 'selected' : '' }}>⏳ انتظار</option>
                                <option value="called" {{ $res->status == 'called' ? 'selected' : '' }}>📞 تم التواصل</option>
                                <option value="converted" {{ $res->status == 'converted' ? 'selected' : '' }}>✅ تم التحويل</option>
                                <option value="cancelled" {{ $res->status == 'cancelled' ? 'selected' : '' }}>❌ ملغي</option>
                            </select>
                        </td>

                        <td class="p-4">
                            <div class="flex items-center justify-center gap-2">
                                @if($res->status != 'converted')
                                    <button wire:click="convertToPatient({{ $res->id }})"
                                        class="px-4 py-2 {{ in_array($res->phone, $existingPhones) ? 'bg-slate-700 text-slate-300' : 'bg-blue-600 text-white' }} rounded-xl text-[11px] font-black hover:opacity-90 transition whitespace-nowrap">
                                        {{ in_array($res->phone, $existingPhones) ? 'مسجل بالفعل' : 'تحويل لمريض +' }}
                                    </button>
                                @endif

                                <button onclick="confirm('حذف هذا الطلب؟') || event.stopImmediatePropagation()"
                                    wire:click="delete({{ $res->id }})"
                                    class="w-10 h-10 bg-rose-500/10 text-rose-400 rounded-xl flex items-center justify-center border border-rose-500/20 hover:bg-rose-500 hover:text-white transition">
                                    🗑
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-500 font-black">
                            🔍 لا توجد طلبات حجز
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{-- Desktop Table --}}
<div class="hidden md:block custom-dark-card rounded-[2rem] border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-right">
            {{-- keep the table code here --}}
        </table>
    </div>
</div>

{{-- Mobile Cards --}}
<div class="md:hidden grid grid-cols-1 gap-4">
    @forelse($reservations as $res)
        @php
            $statusMap = [
                'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                'called' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                'converted' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                'cancelled' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
            ];
        @endphp

        <div class="custom-dark-card rounded-3xl border border-white/5 p-5 space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-slate-700/50 border border-white/10 rounded-2xl flex items-center justify-center text-xl font-black text-blue-400 shrink-0">
                    {{ mb_substr($res->name, 0, 1) }}
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-black text-slate-100 truncate">
                        {{ $res->name }}
                    </h3>

                    <span class="inline-block mt-1 text-blue-400 text-[11px] font-black bg-blue-500/10 px-3 py-1 rounded-xl border border-blue-500/20" dir="ltr">
                        {{ $res->phone }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3">
                <div class="bg-slate-900/50 p-4 rounded-2xl border border-white/5">
                    <p class="text-[10px] font-black text-slate-500 mb-1">نوع الشكوى / المنطقة</p>
                    <p class="text-sm font-black text-slate-200">
                        {{ $res->pain_area ?: '-' }}
                    </p>
                </div>

                <div class="bg-slate-900/50 p-4 rounded-2xl border border-white/5">
                    <p class="text-[10px] font-black text-slate-500 mb-1">موعد الحجز</p>
                    <p class="text-sm font-black text-slate-200">
                        {{ $res->reservation_date ? \Carbon\Carbon::parse($res->reservation_date)->format('Y-m-d') : 'غير محدد' }}

                        @if($res->reservation_time)
                            <span class="text-blue-400" dir="ltr">
                                {{ \Carbon\Carbon::parse($res->reservation_time)->format('g:i A') }}
                            </span>
                        @endif
                    </p>
                </div>
            </div>

            <select wire:change="updateStatus({{ $res->id }}, $event.target.value)"
                class="appearance-none w-full {{ $statusMap[$res->status] ?? $statusMap['pending'] }} border-2 rounded-2xl px-4 py-3 text-[12px] font-black cursor-pointer focus:outline-none text-center">
                <option value="pending" {{ $res->status == 'pending' ? 'selected' : '' }}>⏳ انتظار</option>
                <option value="called" {{ $res->status == 'called' ? 'selected' : '' }}>📞 تم التواصل</option>
                <option value="converted" {{ $res->status == 'converted' ? 'selected' : '' }}>✅ تم التحويل</option>
                <option value="cancelled" {{ $res->status == 'cancelled' ? 'selected' : '' }}>❌ ملغي</option>
            </select>

            <div class="flex gap-3">
                @if($res->status != 'converted')
                    <button wire:click="convertToPatient({{ $res->id }})"
                        class="flex-1 px-4 py-3 {{ in_array($res->phone, $existingPhones) ? 'bg-slate-700 text-slate-300' : 'bg-blue-600 text-white' }} rounded-2xl text-[11px] font-black">
                        {{ in_array($res->phone, $existingPhones) ? 'مريض مسجل بالفعل' : 'تحويل لمريض جديد +' }}
                    </button>
                @endif

                <button onclick="confirm('حذف هذا الطلب؟') || event.stopImmediatePropagation()"
                    wire:click="delete({{ $res->id }})"
                    class="w-12 h-12 bg-rose-500/10 text-rose-400 rounded-2xl flex items-center justify-center border border-rose-500/20">
                    🗑
                </button>
            </div>

            <p class="text-[11px] text-slate-500 font-bold text-center">
                {{ $res->created_at->diffForHumans() }}
            </p>
        </div>
    @empty
        <div class="custom-dark-card p-14 rounded-[2rem] text-center border-2 border-dashed border-white/10">
            <div class="text-4xl mb-4 opacity-50">🔍</div>
            <h4 class="text-lg font-black text-slate-100">لا توجد طلبات حجز</h4>
            <p class="text-slate-500 font-bold mt-2 text-sm">جرب تغيير معايير البحث أو تصفية التاريخ</p>
        </div>
    @endforelse
</div>

    <!-- Pagination -->
    @if($reservations->hasPages())
        <div class="pt-10 flex justify-center">
            <div class="custom-dark-card px-6 py-3 rounded-2xl border border-white/5">
                {{ $reservations->links() }}
            </div>
        </div>
    @endif
</div>
