<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#020617">
        <meta name="mobile-web-app-capable" content="yes">
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <title>{{ $title ?? config('app.name') }}</title>
        <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">
        <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
        <link rel="apple-touch-icon" sizes="512x512" href="{{ asset('images/icons/icon-512x512.png') }}">
        
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <meta name="apple-mobile-web-app-title" content="Habeeb Center">
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js');
                });
            }
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        <style>
            #global-toast-container {
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 12px;
                pointer-events: none;
            }
            .toast-card {
                pointer-events: auto;
                min-width: 320px;
                padding: 16px;
                border-radius: 20px; 
                color: white;
                display: flex;
                align-items: center;
                gap: 15px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                backdrop-filter: blur(10px); 
                border: 1px solid rgba(255,255,255,0.3);
                transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                transform: translateX(-150%); 
            }
            .toast-card.show { transform: translateX(0); }
            .toast-info { background-color: rgba(29, 78, 216, 0.9); } /* أزرق شفاف */
            .toast-warning { background-color: rgba(234, 88, 12, 0.9); } /* برتقالي شفاف */
        </style>
    </head>
    <body class="font-sans antialiased">
        
        <div id="global-toast-container"></div>

        <script>
            window.addEventListener('show-toast', event => {
                const container = document.getElementById('global-toast-container');
                const toast = document.createElement('div');
                
                const data = Array.isArray(event.detail) ? event.detail[0] : event.detail;
                const type = data.type || 'info';
                const message = data.message || '';

                toast.className = `toast-card toast-${type}`;
                toast.innerHTML = `
                    <div style="font-size: 24px">${type === 'info' ? '🔔' : '⏳'}</div>
                    <div style="flex: 1">
                        <div style="font-weight: 800; font-size: 14px">تنبيه النظام</div>
                        <div style="font-size: 13px; opacity: 0.9">${message}</div>
                    </div>
                `;

                container.appendChild(toast);
                
                setTimeout(() => toast.classList.add('show'), 50);

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-20px)';
                    setTimeout(() => toast.remove(), 1000);
                }, 6000);
            });
        </script>

        @php
            $isAuthPage = request()->routeIs('login', 'register');
            $showAppShell = auth()->check() && ! $isAuthPage;
        @endphp
        

        @if($showAppShell)
            @php
                $pageTitles = [
                    'dashboard' => 'أهلاً . ' . auth()->user()->name,
                    'patients.index' => 'إدارة قاعدة المرضى',
                    'appointments.index' => 'المواعيد والجلسات',
                    'reservation.index' => 'طلبات الحجز الجديدة',
                    'reservations.index' => 'طلبات الحجز الجديدة',
                    'reservations.attended' => 'مواعيد تم الحضور',
                    'staff.index' => 'إدارة الطاقم',
                    'attendance.index' => 'إدارة الطاقم',
                    'inventory.index' => 'إدارة المخزون',
                    'equipment.index' => 'إدارة المخزون',
                    'users.index' => 'إدارة المستخدمين',
                    'transactions.index' => 'إدارة المعاملات المالية',
                    'offers.index' => 'إدارة العروض',
                    'progress.index' => 'تقدم المرضى',
                    'news.index' => 'اخر الاخبار و التحديثات',
                    'profile' => 'الملف الشخصي',
                    'patients.sheets.index' => 'ملفات المريض',
                    'patients.sheets.create' => 'إضافة ملف علاجي',
                    'patients.sheets.edit' => 'تعديل ملف علاجي',
                    'clinical.settings' => 'إعدادات العلاج والتمارين',
                ];

                $currentRouteName = request()->route()?->getName();
                $pageTitle = $pageTitles[$currentRouteName] ?? ($title ?? config('app.name'));
                $pendingReservations = \App\Models\Reservation::where('status', 'pending')->count();
                $attendedReservations = \App\Models\Appointment::where('status', 'attended')->count();
            @endphp

            <div class="min-h-screen bg-[#020617] text-slate-100 flex flex-col md:flex-row w-full pb-24 md:pb-0 relative overflow-hidden" dir="rtl" x-data="{ sidebarOpen: true }">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-[-10%] left-[-5%] w-[600px] h-[600px] bg-blue-900/20 rounded-full blur-[120px]"></div>
                    <div class="absolute bottom-[10%] right-[5%] w-[500px] h-[500px] bg-indigo-900/10 rounded-full blur-[100px]"></div>
                    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#ffffff 0.5px, transparent 0.5px); background-size: 30px 30px;"></div>
                </div>

                <aside :class="sidebarOpen ? 'md:w-72' : 'md:w-24'"
                    class="fixed bottom-0 left-0 right-0 h-20 bg-slate-950/95 z-40 md:relative md:h-screen md:min-h-screen md:bg-slate-950/85 shadow-2xl flex md:flex-col border-t border-white/10 md:border-t-0 md:border-l md:border-white/10 overflow-x-auto md:overflow-x-hidden no-scrollbar transition-[width] duration-300 ease-in-out transform-gpu backdrop-blur-xl">
                    <div class="hidden md:flex h-24 items-center px-5 gap-3 border-b border-white/10 overflow-hidden shrink-0">
                        <button type="button" @click="sidebarOpen = !sidebarOpen"
                            class="cursor-pointer min-w-11 w-11 h-11 bg-white rounded-lg flex items-center justify-center shadow-lg shadow-blue-950/20 hover:bg-blue-50 transition-colors transform-gpu">
                            <img src="{{ asset('images/logo.png') }}"
                                alt="Habeeb Center Logo"
                                class="w-full h-full object-contain p-1.5">
                        </button>
                        <div x-show="sidebarOpen" x-transition:enter="transition opacity duration-300" x-transition:enter-start="opacity-0" class="whitespace-nowrap min-w-0">
                            <h1 class="text-white font-black text-base tracking-tight leading-none truncate">Habeeb Center</h1>
                            <p class="text-sky-400 text-[10px] font-bold tracking-[0.22em] uppercase opacity-80 mt-1">Expert Care</p>
                        </div>
                    </div>

                    @php
                        $navItems = [
                            ['route' => 'dashboard', 'label' => 'الرئيسية', 'icon' => 'home'],
                            ['route' => 'appointments.index', 'label' => 'المواعيد', 'icon' => 'calendar'],
                            ['route' => 'reservation.index', 'label' => 'حجوزات اونلاين', 'icon' => 'phone'],
                            ['route' => 'reservations.attended', 'label' => 'تم الحضور', 'icon' => 'check'],
                            ['route' => 'patients.index', 'label' => 'المرضى', 'icon' => 'users'],
                            ['route' => 'progress.index', 'label' => 'تقدم المرضى', 'icon' => 'chart'],
                            ['route' => 'clinical.settings', 'label' => 'إعدادات العلاج', 'icon' => 'settings'],
                            ['route' => 'staff.index', 'label' => 'الطاقم', 'icon' => 'stethoscope'],
                            ['route' => 'inventory.index', 'label' => 'المخزون', 'icon' => 'box'],
                            ['route' => 'transactions.index', 'label' => 'المالية', 'icon' => 'wallet'],
                            ['route' => 'offers.index', 'label' => 'العروض', 'icon' => 'badge'],
                            ['route' => 'news.index', 'label' => 'الأخبار', 'icon' => 'newspaper'],
                            ['route' => 'home', 'label' => 'عرض الموقع', 'icon' => 'external'],

                        ];

                        array_splice($navItems, 6, 0, [[
                            'route' => 'users.index',
                            'label' => 'المستخدمين',
                            'icon' => 'user',
                        ]]);
                    @endphp

                    <nav class="flex flex-row md:flex-col flex-1 justify-start md:justify-start gap-1.5 p-2 md:p-4 min-w-max md:min-w-0 items-stretch md:items-center overflow-y-auto no-scrollbar will-change-scroll">
                        @foreach($navItems as $item)
                            @php $isActive = request()->routeIs($item['route']); @endphp
                            <a href="{{ route($item['route']) }}"
                                aria-current="{{ $isActive ? 'page' : 'false' }}"
                                title="{{ $item['label'] }}"
                                class="relative flex flex-row items-center justify-center md:justify-start gap-1.5 md:gap-3 w-auto min-w-max md:min-w-0 md:w-full min-h-16 md:min-h-12 px-4 md:px-3.5 py-2.5 rounded-lg transition-all duration-200 group transform-gpu
                                    {{ $isActive ? 'bg-sky-500/15 text-white ring-1 ring-sky-400/25 shadow-lg shadow-sky-950/20' : 'text-slate-400 hover:text-white hover:bg-white/[0.06]' }}">
                                <span class="absolute right-1.5 top-2 bottom-2 hidden w-1 rounded-full bg-sky-400 md:block transition-opacity {{ $isActive ? 'opacity-100' : 'opacity-0' }}"></span>
                                <span class="hidden md:flex h-8 w-8 shrink-0 items-center justify-center rounded-md transition-colors {{ $isActive ? 'bg-sky-500 text-white' : 'bg-white/[0.04] text-slate-400 group-hover:bg-white/10 group-hover:text-white' }}">
                                    @switch($item['icon'])
                                        @case('home')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 11.5 12 4l9 7.5M5.5 10.5V20h13v-9.5M9.5 20v-5h5v5" /></svg>
                                            @break
                                        @case('calendar')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 3v3m10-3v3M4 9h16M6 5h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" /></svg>
                                            @break
                                        @case('users')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 19c0-2.2-1.8-4-4-4s-4 1.8-4 4M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6 1c1.7.4 3 1.9 3 3.8M18 5.3a3 3 0 0 1 0 5.4" /></svg>
                                            @break
                                        @case('stethoscope')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 4v5a4 4 0 0 0 8 0V4M4 4h4m4 0h4m-2 9v2a4 4 0 0 0 8 0v-1m0 0a2 2 0 1 0-2-2 2 2 0 0 0 2 2Z" /></svg>
                                            @break
                                        @case('box')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5M12 12v9" /></svg>
                                            @break
                                        @case('phone')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6.5 4.5 9 4l2 5-2 1.3a11 11 0 0 0 4.7 4.7L15 13l5 2-.5 2.5a2 2 0 0 1-2.2 1.6C10.7 18.3 5.7 13.3 4.9 6.7a2 2 0 0 1 1.6-2.2Z" /></svg>
                                            @break
                                        @case('check')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m5 13 4 4L19 7M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z" /></svg>
                                            @break
                                        @case('wallet')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 7.5A2.5 2.5 0 0 1 6.5 5H19v14H6.5A2.5 2.5 0 0 1 4 16.5v-9Zm0 0A2.5 2.5 0 0 0 6.5 10H20m-4 4h.01" /></svg>
                                            @break
                                        @case('badge')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m9 15 6-6M9.5 9.5h.01m5 5h.01M12 3l2.1 2.1 3-.4.4 3L20 10l-2.5 2.3.4 3-3-.4L12 17l-2.1-2.1-3 .4-.4-3L4 10l2.5-2.3-.4-3 3 .4L12 3Z" /></svg>
                                            @break
                                        @case('chart')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 19h16M7 16v-5m5 5V6m5 10v-8" /></svg>
                                            @break
                                        @case('settings')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8.5a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm7.2 4.8a7.8 7.8 0 0 0 0-2.6l2-1.5-2-3.5-2.4 1a8.4 8.4 0 0 0-2.2-1.3L14.3 3h-4.6l-.3 2.4a8.4 8.4 0 0 0-2.2 1.3l-2.4-1-2 3.5 2 1.5a7.8 7.8 0 0 0 0 2.6l-2 1.5 2 3.5 2.4-1a8.4 8.4 0 0 0 2.2 1.3l.3 2.4h4.6l.3-2.4a8.4 8.4 0 0 0 2.2-1.3l2.4 1 2-3.5-2-1.5Z" /></svg>
                                            @break
                                        @case('newspaper')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 5h12a2 2 0 0 1 2 2v12H7a2 2 0 0 1-2-2V5Zm4 4h6M9 13h6M9 17h4M19 9h1a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2" /></svg>
                                            @break
                                        @case('external')
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                            @break
                                        @default
                                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 8a7 7 0 0 0-14 0" /></svg>
                                    @endswitch
                                </span>
                                <span :class="sidebarOpen ? 'md:inline' : 'md:hidden'" class="max-w-full text-sm md:text-sm font-bold whitespace-nowrap tracking-wide">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    <form method="POST" action="{{ route('logout') }}" class="p-2 md:p-4 shrink-0 min-w-max md:min-w-0">
                        @csrf
                        <button type="submit"
                            class="flex flex-row items-center justify-center md:justify-start gap-1.5 md:gap-3 w-auto min-w-max md:min-w-0 md:w-full min-h-16 md:min-h-12 px-4 md:px-3.5 py-2.5 rounded-lg transition-all duration-200 group text-rose-300 hover:text-white hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transform-gpu">
                            <span class="hidden md:flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-rose-500/10 text-rose-300 group-hover:bg-rose-500 group-hover:text-white transition-colors">
                                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 7V5a2 2 0 0 0-2-2H6v18h7a2 2 0 0 0 2-2v-2M10 12h10m0 0-3-3m3 3-3 3" /></svg>
                            </span>
                            <span :class="sidebarOpen ? 'md:inline' : 'md:hidden'" class="max-w-full text-sm md:text-sm font-bold whitespace-nowrap tracking-wide">تسجيل الخروج</span>
                        </button>
                    </form>

                    <button type="button" @click="sidebarOpen = !sidebarOpen"
                        class="hidden md:flex items-center justify-center p-4 text-slate-500 hover:text-white transition-colors border-t border-white/10 shrink-0">
                        <div class="bg-white/[0.04] p-2 rounded-lg border border-white/10">
                            <svg :class="sidebarOpen ? '' : 'rotate-180'" class="w-5 h-5 transition-transform duration-500 transform-gpu" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                            </svg>
                        </div>
                    </button>
                </aside>
<main class="flex-1 min-w-0 relative z-10 overflow-y-auto h-screen bg-slate-950">

    {{-- Top Header --}}
    <header class="sticky top-0 z-40 bg-slate-950/95 border-b border-slate-800 px-4 md:px-10 h-20 md:h-24 flex items-center justify-between">

        {{-- Page Info --}}
        <div class="min-w-0">
            <h2 class="text-lg md:text-2xl font-black text-white tracking-tight truncate">
                {{ $pageTitle }}
            </h2>

            <p class="text-xs text-slate-500 font-bold mt-1">
                {{ now()->timezone('Africa/Cairo')->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 md:gap-4">

            {{-- Install App --}}
            <button type="button"
                id="install-app-button"
                class="hidden inline-flex items-center justify-center gap-2 px-3 md:px-4 py-2.5 rounded-xl md:rounded-2xl bg-blue-600 text-white hover:bg-blue-500 font-black text-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 3v11m0 0 4-4m-4 4-4-4M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2" />
                </svg>
                <span>تثبيت التطبيق</span>
            </button>

            {{-- View Website --}}
            <a href="{{ route('home') }}"
                class="hidden md:inline-flex items-center gap-2 px-3 md:px-4 py-2.5 rounded-xl md:rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:border-blue-500/50 font-bold text-xs transition">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>عرض الموقع</span>
            </a>

            {{-- Reservations Notification --}}
            <a href="{{ route('reservation.index') }}"
                class="relative inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:border-blue-500/50 transition">

                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2.2"
                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 10-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                </svg>

                @if($pendingReservations > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-rose-600 text-white text-[10px] flex items-center justify-center rounded-full border-2 border-slate-950 font-black">
                        {{ $pendingReservations }}
                    </span>
                @endif
            </a>

            <a href="{{ route('reservations.attended') }}"
                class="relative inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white hover:border-emerald-500/50 transition">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m5 13 4 4L19 7M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z" />
                </svg>

                @if($attendedReservations > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-emerald-600 text-white text-[10px] flex items-center justify-center rounded-full border-2 border-slate-950 font-black">
                        {{ $attendedReservations }}
                    </span>
                @endif
            </a>

            {{-- Divider --}}
            <div class="hidden md:block h-10 w-px bg-slate-800"></div>

            {{-- User Info --}}
            <div class="flex items-center gap-3 rounded-2xl bg-slate-900 border border-slate-800 px-3 py-2">

                <div class="hidden lg:block text-left">
                    <p class="text-xs font-black text-white leading-none">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[10px] text-blue-400 font-bold uppercase tracking-widest mt-1">
                        {{ auth()->user()->role }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black shadow-lg">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>

            </div>

        </div>
    </header>

    {{-- Page Content --}}
    <div class="px-4 py-6 md:px-10 md:py-8">
        {{ $slot }}
    </div>

</main>
            </div>
        @else
            <div class="min-h-screen bg-[#020617] text-slate-100">
                <main class="min-h-screen">
                    {{ $slot }}
                </main>
            </div>
        @endif

        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
      
    </body>
</html>
