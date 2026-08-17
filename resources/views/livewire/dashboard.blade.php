<div class="min-h-screen space-y-8" dir="rtl" wire:poll.30s="checkNotifications">

    @if($view === 'stats')

        {{-- Premium Header --}}
        <section class="relative overflow-hidden rounded-[2rem] border border-slate-800 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-8 shadow-2xl">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-600/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-28 -right-24 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-500/20 bg-blue-500/10 px-4 py-2 mb-5">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        <span class="text-[11px] font-black text-blue-300 uppercase tracking-[0.25em]">
                            Executive Command Center
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                        لوحة التحكم التشغيلية
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-400">
                        نظرة تنفيذية شاملة على الأداء المالي، النشاط السريري، الحجوزات، المرضى، وحالة الأجهزة الطبية.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 min-w-[260px]">
                    <div class="rounded-2xl border border-slate-800 bg-white/[0.03] p-4">
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Today</p>
                        <p class="mt-1 text-lg font-black text-white">{{ now()->format('d M Y') }}</p>
                    </div>

                    <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4">
                        <p class="text-[10px] font-black text-emerald-300 uppercase tracking-widest">Status</p>
                        <p class="mt-1 text-lg font-black text-emerald-300">Live</p>
                    </div>
                </div>
            </div>
        </section>

        @can('view-profits')

            {{-- Hero Financial Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="group relative overflow-hidden rounded-[2rem] border border-emerald-500/20 bg-gradient-to-br from-slate-950 to-emerald-950/40 p-7 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-emerald-400/40">
                    <div class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-400 to-emerald-600"></div>

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-black text-emerald-300 uppercase tracking-[0.22em]">
                                إجمالي الإيرادات التشغيلية
                            </p>
                            <div class="mt-4 overflow-x-auto no-scrollbar" dir="ltr">
                                <h3 class="text-3xl font-black text-white tabular-nums whitespace-nowrap">
                                    {{ number_format($totalRevenueAll) }}
                                    <span class="text-sm text-slate-400 font-bold">EGP</span>
                                </h3>
                            </div>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-400/20 text-emerald-300 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v-1m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-7 flex items-center justify-between">
                        <span class="text-xs text-slate-400 font-bold">All-time revenue</span>
                        <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-black text-emerald-300 border border-emerald-500/20">
                            Revenue
                        </span>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-[2rem] border border-rose-500/20 bg-gradient-to-br from-slate-950 to-rose-950/40 p-7 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-rose-400/40">
                    <div class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-rose-400 to-rose-600"></div>

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-black text-rose-300 uppercase tracking-[0.22em]">
                                إجمالي النفقات التشغيلية
                            </p>
                            <div class="mt-4 overflow-x-auto no-scrollbar" dir="ltr">
                                <h3 class="text-3xl font-black text-white tabular-nums whitespace-nowrap">
                                    {{ number_format($totalExpenseAll) }}
                                    <span class="text-sm text-slate-400 font-bold">EGP</span>
                                </h3>
                            </div>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-rose-500/10 border border-rose-400/20 text-rose-300 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-7 flex items-center justify-between">
                        <span class="text-xs text-slate-400 font-bold">All-time expenses</span>
                        <span class="rounded-full bg-rose-500/10 px-3 py-1 text-xs font-black text-rose-300 border border-rose-500/20">
                            Expenses
                        </span>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-[2rem] border border-blue-500/20 bg-gradient-to-br from-slate-950 to-blue-950/50 p-7 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:border-blue-400/40">
                    <div class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-blue-400 to-indigo-500"></div>

                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-black text-blue-300 uppercase tracking-[0.22em]">
                                صافي الربح التشغيلي
                            </p>
                            <div class="mt-4 overflow-x-auto no-scrollbar" dir="ltr">
                                <h3 class="text-3xl font-black text-white tabular-nums whitespace-nowrap">
                                    {{ number_format($totalRevenueAll - $totalExpenseAll) }}
                                    <span class="text-sm text-slate-400 font-bold">EGP</span>
                                </h3>
                            </div>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-400/20 text-blue-300 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 17v-6m4 6V7m4 10v-3M5 19h14"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-7 flex items-center justify-between">
                        <span class="text-xs text-slate-400 font-bold">Net operating profit</span>
                        <span class="rounded-full bg-blue-500/10 px-3 py-1 text-xs font-black text-blue-300 border border-blue-500/20">
                            Net Profit
                        </span>
                    </div>
                </div>

            </section>

        @endcan

        {{-- Operational Cards --}}
        @php
            $smallCards = [
                ['view' => 'reservation', 'label' => 'حجوزات أونلاين', 'val' => $pendingReservations, 'sub' => 'بانتظار المراجعة', 'icon' => 'phone'],
                ['view' => 'appointments', 'label' => 'مواعيد اليوم', 'val' => $appointmentsToday, 'sub' => 'جدول الحالات', 'icon' => 'calendar'],
                ['route' => route('patients.index'), 'label' => 'إجمالي المرضى', 'val' => $totalPatients, 'sub' => "+$newPatientsToday اليوم", 'icon' => 'users'],
                ['view' => 'offers', 'label' => 'إجمالي العروض', 'val' => $offerscount, 'sub' => 'العروض النشطة', 'icon' => 'megaphone'],
            ];
        @endphp

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach($smallCards as $card)
                @php
                    $classes = "group relative overflow-hidden rounded-[1.75rem] border border-slate-800 bg-slate-950/80 p-6 shadow-lg transition-all duration-300 hover:-translate-y-1 hover:border-blue-500/40 hover:bg-slate-900";
                @endphp

                @if(isset($card['route']))
                    <a href="{{ $card['route'] }}" class="{{ $classes }}">
                @else
                    <div wire:click="setView('{{ $card['view'] }}')" class="{{ $classes }}">
                @endif

                    <div class="absolute -top-10 -left-10 w-28 h-28 rounded-full bg-blue-500/5 blur-2xl"></div>

                    <div class="relative z-10 flex items-start justify-between mb-6">
                        <p class="text-[11px] text-slate-400 font-black uppercase tracking-widest">
                            {{ $card['label'] }}
                        </p>

                        <div class="w-11 h-11 rounded-2xl bg-slate-900 border border-slate-800 text-blue-300 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            @if($card['icon'] === 'phone')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.1 3.3a1 1 0 01-.27 1.05l-1.7 1.7a16 16 0 006.9 6.9l1.7-1.7a1 1 0 011.05-.27l3.3 1.1a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C10.16 21 3 13.84 3 5z"/></svg>
                            @elseif($card['icon'] === 'calendar')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
                            @elseif($card['icon'] === 'users')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.88V18a1 1 0 001.45.9L20 15V9l-7.55-3.9A1 1 0 0011 5.88zM5 9v6h4V9H5z"/></svg>
                            @endif
                        </div>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-3xl font-black text-white tabular-nums">
                            {{ $card['val'] }}
                        </h3>
                        <p class="mt-3 text-xs text-slate-500 font-bold">
                            {{ $card['sub'] }}
                        </p>
                    </div>

                @if(isset($card['route']))
                    </a>
                @else
                    </div>
                @endif
            @endforeach

            {{-- Daily Summary --}}
            <div class="rounded-[1.75rem] border border-blue-500/20 bg-gradient-to-br from-slate-950 to-blue-950/40 p-6 shadow-lg">
                <p class="text-[11px] font-black text-blue-300 uppercase tracking-widest mb-5">
                    ملخص اليوم
                </p>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div>
                        <p class="text-[10px] text-slate-500 font-black mb-1">الدخل</p>
                        <p class="text-sm text-emerald-300 font-black tabular-nums">{{ number_format($revenueToday) }}</p>
                    </div>

                    <div class="border-x border-slate-800">
                        <p class="text-[10px] text-slate-500 font-black mb-1">الصرف</p>
                        <p class="text-sm text-rose-300 font-black tabular-nums">{{ number_format($expensesToday ?? 0) }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] text-slate-500 font-black mb-1">الصافي</p>
                        <p class="text-sm text-blue-300 font-black tabular-nums">
                            {{ number_format($revenueToday - ($expensesToday ?? 0)) }}
                        </p>
                    </div>
                </div>

                @can('view-profits')
                    <div class="mt-6 pt-5 border-t border-slate-800 grid grid-cols-3 gap-3 text-center">
                        <div>
                            <p class="text-[10px] text-slate-500 font-black mb-1">الشهر</p>
                            <p class="text-xs text-white font-bold">{{ number_format($revenueMonth ?? 0) }}</p>
                        </div>

                        <div class="border-x border-slate-800">
                            <p class="text-[10px] text-slate-500 font-black mb-1">صرف</p>
                            <p class="text-xs text-rose-300 font-bold">{{ number_format($expensesMonth ?? 0) }}</p>
                        </div>

                        <div>
                            <p class="text-[10px] text-slate-500 font-black mb-1">ربح</p>
                            <p class="text-xs text-blue-300 font-bold">
                                {{ number_format(($revenueMonth ?? 0) - ($expensesMonth ?? 0)) }}
                            </p>
                        </div>
                    </div>
                @endcan
            </div>
        </section>

        {{-- Lower Section --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Appointments Table --}}
            <div class="lg:col-span-2 overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-950 shadow-2xl">
                <div class="p-7 border-b border-slate-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xl font-black text-white">العمليات السريرية الحالية</h4>
                        <p class="mt-1 text-xs text-slate-500 font-bold">
                            أحدث المواعيد النشطة مع الحالة والقيمة المالية
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-500/20 bg-blue-500/10 px-4 py-2 text-xs font-black text-blue-300">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        Real-time Updates
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px]">
                        <thead>
                            <tr class="border-b border-slate-800 bg-slate-900/70">
                                <th class="px-7 py-4 text-right text-[11px] font-black text-slate-400 uppercase tracking-widest">المريض</th>
                                <th class="px-7 py-4 text-right text-[11px] font-black text-slate-400 uppercase tracking-widest">الحالة</th>
                                <th class="px-7 py-4 text-right text-[11px] font-black text-slate-400 uppercase tracking-widest">القيمة</th>
                                <th class="px-7 py-4 text-right text-[11px] font-black text-slate-400 uppercase tracking-widest">آخر تحديث</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">
                            @forelse($recentAppointments as $app)
                                <tr class="transition-colors hover:bg-white/[0.03]">
                                    <td class="px-7 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center font-black shadow-lg">
                                                {{ mb_substr($app->patient->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-white">{{ $app->patient->name }}</p>
                                                <p class="mt-1 text-xs text-slate-500 font-bold">Patient Profile</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-7 py-5">
                                        <span class="inline-flex rounded-full border border-slate-700 bg-slate-900 px-3 py-1 text-xs font-black text-slate-300">
                                            {{ $app->status }}
                                        </span>
                                    </td>

                                    <td class="px-7 py-5">
                                        <p class="font-black text-white tabular-nums">
                                            {{ number_format($app->amount) }}
                                            <span class="text-xs text-slate-500">EGP</span>
                                        </p>
                                    </td>

                                    <td class="px-7 py-5">
                                        <p class="text-xs text-slate-500 font-bold">
                                            {{ $app->created_at->diffForHumans() }}
                                        </p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-7 py-20 text-center">
                                        <p class="text-slate-500 font-bold">لا توجد مواعيد نشطة حالياً</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Equipment Performance --}}
            <div class="relative overflow-hidden rounded-[2rem] border border-slate-800 bg-gradient-to-br from-slate-950 to-slate-900 p-7 shadow-2xl">
                <div class="absolute -top-20 -left-20 w-56 h-56 rounded-full bg-blue-500/10 blur-3xl"></div>

                <div class="relative z-10">
                    <h4 class="text-xl font-black text-white">مؤشرات أداء الأجهزة الطبية</h4>
                    <p class="mt-1 text-xs text-slate-500 font-bold">Equipment Performance Index</p>

                    <div class="mt-10 flex justify-center">
                        <div class="relative inline-flex items-center justify-center">
                            <svg class="w-48 h-48 -rotate-90">
                                <circle cx="96" cy="96" r="82" stroke="currentColor" stroke-width="12" fill="transparent" class="text-slate-800"/>
                                <circle cx="96" cy="96" r="82" stroke="currentColor" stroke-width="12" fill="transparent"
                                        stroke-dasharray="515"
                                        stroke-dashoffset="{{ 515 - (515 * $healthPercent) / 100 }}"
                                        class="text-blue-500 transition-all duration-1000"
                                        stroke-linecap="round"/>
                            </svg>

                            <div class="absolute text-center">
                                <span class="text-5xl font-black text-white">
                                    {{ $healthPercent }}<span class="text-xl text-blue-400">%</span>
                                </span>
                                <p class="mt-2 text-[10px] text-slate-500 font-black uppercase tracking-widest">
                                    Performance
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 space-y-4">
                        <div class="flex items-center justify-between rounded-2xl border border-emerald-500/10 bg-emerald-500/5 p-4">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                <span class="text-xs font-black text-slate-300 uppercase tracking-widest">Operational</span>
                            </div>
                            <span class="text-lg font-black text-white">{{ $qtyGood }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-amber-500/10 bg-amber-500/5 p-4">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                <span class="text-xs font-black text-slate-300 uppercase tracking-widest">Maintenance</span>
                            </div>
                            <span class="text-lg font-black text-white">{{ $qtyRepair }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-rose-500/10 bg-rose-500/5 p-4">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                <span class="text-xs font-black text-slate-300 uppercase tracking-widest">Replacement</span>
                            </div>
                            <span class="text-lg font-black text-white">{{ $qtyReplace }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    @endif

    {{-- Livewire Views Components --}}
    <div class="mt-4">
        @if($view === 'appointments') <livewire:appointment-manager /> @endif
        @if($view === 'staff') <livewire:employee-attendance /> @endif
        @if($view === 'inventory') <livewire:equipment-manager /> @endif
        @if($view === 'users') <livewire:user-manager /> @endif
        @if($view === 'reservation') <livewire:reservation-manager /> @endif
        @if($view === 'transactions') <livewire:transactions-manager /> @endif
        @if($view === 'offers') <livewire:offers-manager /> @endif
        @if($view === 'progress') <livewire:patient-progress /> @endif
        @if($view === 'news') <livewire:news-manager /> @endif
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        [x-cloak] {
            display: none !important;
        }

        table th,
        table td {
            white-space: nowrap;
        }
    </style>

</div>