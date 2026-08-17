<!DOCTYPE html>
<html lang="ar" dir="rtl" x-data="{ 
        atTop: true, 
        lang: 'ar',
        mobileMenu: false,
        darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
    }" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))"
    :class="{ 'dark': darkMode }" @scroll.window="atTop = (window.pageYOffset > 50 ? false : true)">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HABEEB|CENTER</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#020617">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Habeeb Center">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="512x512" href="{{ asset('images/icons/icon-512x512.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lite-youtube-embed@0.3.3/src/lite-yt-embed.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Cairo:wght@400;700;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @livewireStyles

    <script>
        tailwind.config = {
            darkMode: 'class', // CRITICAL: This enables 'dark:' prefix
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Cairo', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            600: '#0284c7',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Update your existing .glass class and add dark variants */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: background 0.3s, border 0.3s;
        }

        .dark .glass {
            background: rgba(15, 23, 42, 0.6);
            /* Slate 900 with opacity */
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Ensure the body and sections transition smoothly */
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dark body {
            background-color: #020617;
            /* Slate 950 */
            color: #f8fafc;
        }

        /* Specific fix for your Home section which has a hardcoded bg-white */
        .dark #home {
            background-color: #020617 !important;
        }

        .dark #home .bg-brand-50 {
            background-color: rgba(2, 132, 199, 0.05);
            /* Very faint brand blue */
        }

        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .service-card:hover img {
            transform: scale(1.1);
        }
    </style>
</head>

<body class="bg-[#fcfdfe] text-slate-900 selection:bg-blue-100 selection:text-blue-900" x-init="
        $nextTick(() => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { 
                    if(entry.isIntersecting) entry.target.classList.add('active'); 
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
      " :dir="lang === 'ar' ? 'rtl' : 'ltr'">

    <nav class="fixed w-full z-[100] transition-all duration-500 px-4 lg:px-8" x-data="{ mobileMenu: false }"
        :class="atTop ? 'py-8' : 'py-4'">

        <div
            class="max-w-[1400px] mx-auto flex justify-between items-center glass rounded-[2rem] px-6 py-3 shadow-2xl shadow-blue-500/5">

            <div class="flex items-center gap-3 shrink-0">
    <div class="w-11 h-11 rounded-xl overflow-hidden bg-white flex items-center justify-center shadow-lg">
        <img src="{{ asset('images/logo.png') }}"
             alt="Habeeb Center Logo"
             class="w-full h-full object-contain p-1">
    </div>

    <span class="text-xl font-black tracking-tight uppercase text-slate-900 dark:text-white transition-colors">
        Habeeb<span class="text-brand-600 dark:text-sky-300 transition-colors"> Center</span>
    </span>
</div>

            <div
                class="hidden lg:flex items-center gap-5 xl:gap-8 font-bold text-[10px] uppercase tracking-widest text-slate-400">
                <a href="#home" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'الرئيسية' : 'Home'"></a>
                <a href="#news" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'الأخبار' : 'News'"></a>
                <a href="#services" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'الخدمات' : 'Services'"></a>
                <a href="#about" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'من انا' : 'About'"></a>
                <a href="#offers" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'عروض' : 'Offers'"></a>
                <a href="#location" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'الموقع' : 'Location'"></a>
                <a href="#reserve" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'احجز الآن' : 'Reserve Now'"></a>
                <a href="#social" class="hover:text-brand-600 transition whitespace-nowrap"
                    x-text="lang === 'ar' ? 'تواصل معنا' : 'Social'"></a>
               
            </div>

            <div class="hidden lg:flex items-center gap-4 border-l border-slate-700/50 pl-6 ml-2">
                <button @click="darkMode = !darkMode"
                    class="p-2 rounded-full transition-colors duration-200 hover:bg-slate-800 focus:outline-none">
                    <svg x-show="darkMode" class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 9h-1m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    <svg x-show="!darkMode" class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                        </path>
                    </svg>
                </button>

                <button @click="lang = (lang === 'ar' ? 'en' : 'ar')"
                    class="bg-slate-800 border border-slate-700 px-3 py-1.5 rounded-full text-[10px] font-bold text-slate-200 hover:bg-brand-600 hover:border-brand-600 transition uppercase tracking-tighter">
                    <span x-text="lang === 'ar' ? 'English' : 'العربية'"></span>
                </button>

                @auth
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <a href="{{ route('dashboard') }}"
                            class="text-brand-500 font-bold text-[10px] uppercase tracking-widest hover:text-brand-400 transition"
                            x-text="lang === 'ar' ? 'لوحة التحكم' : 'Dashboard'"></a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-full border border-rose-500/20 bg-rose-500/10 px-4 py-2 text-rose-600 dark:text-rose-300 hover:bg-rose-600 hover:text-white dark:hover:text-white font-bold text-[10px] uppercase tracking-widest transition">
                            <span x-text="lang === 'ar' ? 'خروج' : 'Logout'"></span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-full border border-brand-600/20 bg-brand-600/10 px-4 py-2 text-brand-900 dark:text-sky-200 hover:bg-brand-600 hover:text-white dark:hover:text-white font-bold text-[10px] uppercase tracking-widest transition"
                        x-text="lang === 'ar' ? 'دخول' : 'Login'"></a>
                @endauth


            </div>

            <div class="lg:hidden">
                <button @click="mobileMenu = !mobileMenu"
                    class="p-2 text-slate-400 hover:text-brand-600 focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7"></path>
                        <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="lg:hidden mt-3 mx-2 glass rounded-3xl p-4 shadow-xl border border-slate-200/60 dark:border-white/10" style="display: none;">

            <div class="flex flex-col gap-2 text-center font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest text-sm">
                <a href="#home" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'الرئيسية' : 'Home'"></a>
                <a href="#news" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'الأخبار' : 'News'"></a>
                <a href="#services" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'الخدمات' : 'Services'"></a>
                <a href="#about" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'من نحن' : 'About'"></a>
                <a href="#offers" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'العروض' : 'Offers'"></a>
                <a href="#location" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'الموقع' : 'Location'"></a>
                <a href="#reserve" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'احجز الآن' : 'Reserve Now'"></a>
                <a href="#social" @click="mobileMenu = false" class="rounded-2xl px-4 py-2.5 transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                    x-text="lang === 'ar' ? 'تواصل معنا' : 'Social'"></a>
                @if(auth()->user() && auth()->user()->role === 'user')
                    <a href="{{ route('profile') }}"
                        class="rounded-2xl px-4 py-2.5 text-slate-700 dark:text-slate-200 font-bold text-[10px] uppercase tracking-widest transition hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-white/10 dark:hover:text-sky-200"
                        x-text="lang === 'ar' ? 'صفحتي' : 'My Profile'"></a>
                @endif

                <div class="mt-2 rounded-[1.5rem] border border-slate-200/70 dark:border-white/10 bg-white/80 dark:bg-slate-950/40 p-2.5 shadow-inner shadow-slate-900/5">
                    <div class="flex items-center justify-between gap-3 rounded-2xl px-2.5 py-2">
                        <div class="flex items-center gap-3 text-start normal-case tracking-normal">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-sky-400/10 dark:text-sky-300">
                                <svg x-show="darkMode" x-cloak class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                <svg x-show="!darkMode" x-cloak class="h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                                    </path>
                                </svg>
                            </span>
                            <span>
                                <span class="block text-[11px] font-black uppercase tracking-[0.18em] text-slate-400"
                                    x-text="lang === 'ar' ? 'المظهر' : 'Appearance'"></span>
                                <span class="block text-[13px] font-black text-slate-900 dark:text-white"
                                    x-text="darkMode ? (lang === 'ar' ? 'الوضع الداكن' : 'Dark mode') : (lang === 'ar' ? 'الوضع الفاتح' : 'Light mode')"></span>
                            </span>
                        </div>

                        <button type="button" @click="darkMode = !darkMode"
                            class="relative h-8 w-16 shrink-0 rounded-full border border-slate-200 bg-slate-100 p-1 transition duration-300 focus:outline-none focus:ring-4 focus:ring-brand-600/15 dark:border-white/10 dark:bg-slate-800"
                            :aria-label="darkMode ? 'Switch to light mode' : 'Switch to dark mode'">
                            <span class="absolute inset-y-1 flex h-6 w-6 items-center justify-center rounded-full bg-white text-slate-500 shadow-lg shadow-slate-900/15 transition duration-300 dark:bg-sky-400 dark:text-slate-950"
                                :class="darkMode ? (lang === 'ar' ? 'right-9' : 'left-9') : (lang === 'ar' ? 'right-1' : 'left-1')">
                                <svg x-show="darkMode" x-cloak class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                <svg x-show="!darkMode" x-cloak class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                                    </path>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div class="mt-2 grid grid-cols-2 gap-1.5 rounded-2xl bg-slate-100/80 p-1 text-[11px] font-black uppercase tracking-widest text-slate-600 dark:bg-slate-900/80 dark:text-slate-300">
                        <button type="button" @click="lang = 'ar'"
                            class="rounded-xl px-3 py-2 transition"
                            :class="lang === 'ar' ? 'bg-white text-brand-900 shadow-sm dark:bg-slate-800 dark:text-sky-200' : 'hover:text-brand-600 dark:hover:text-sky-300'">
                            العربية
                        </button>
                        <button type="button" @click="lang = 'en'"
                            class="rounded-xl px-3 py-2 transition"
                            :class="lang === 'en' ? 'bg-white text-brand-900 shadow-sm dark:bg-slate-800 dark:text-sky-200' : 'hover:text-brand-600 dark:hover:text-sky-300'">
                            English
                        </button>
                    </div>
                </div>

                @auth
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist', 'doctor']))
                        <a href="{{ route('dashboard') }}" class="bg-brand-900 text-white py-3 rounded-2xl shadow-lg"
                            x-text="lang === 'ar' ? 'لوحة التحكم' : 'Dashboard'"></a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-2xl border border-rose-500/20 bg-rose-500/10 text-rose-600 dark:text-rose-300 hover:bg-rose-600 hover:text-white font-black flex items-center justify-center gap-2 transition">
                            <span x-text="lang === 'ar' ? 'تسجيل الخروج' : 'Logout'"></span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="py-3 rounded-2xl border border-brand-600/20 bg-brand-600/10 text-brand-900 dark:text-sky-200 hover:bg-brand-600 hover:text-white font-black transition"
                        x-text="lang === 'ar' ? 'تسجيل الدخول' : 'Login'"></a>
                @endauth
            </div>
        </div>
    </nav>

    <section id="home" class="relative min-h-screen overflow-hidden bg-white pt-24 md:pt-28">

    {{-- Background --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-brand-50/70"></div>
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-100 rounded-full blur-3xl opacity-70"></div>
        <div class="absolute bottom-0 right-1/3 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-60"></div>
    </div>

    <div class="container mx-auto px-6 lg:px-20 min-h-[calc(100vh-7rem)] grid lg:grid-cols-2 gap-16 lg:gap-20 items-center relative z-10">

        {{-- Content --}}
        <div class="reveal max-w-2xl">

            <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-white dark:bg-slate-900 border border-brand-100 dark:border-slate-800 shadow-lg shadow-brand-900/5 dark:shadow-none rounded-full mb-8">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-600 opacity-60"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-brand-600"></span>
                </span>

                <span class="text-[10px] md:text-xs font-black uppercase tracking-[0.25em] text-brand-900 dark:text-sky-200"
                    x-text="lang === 'ar'
                        ? 'الريادة في قلب شبرا الخلفاوي'
                        : 'Pioneering in Shoubra El-Khalifawy'">
                </span>
            </div>

            <h1 class="text-5xl sm:text-6xl lg:text-8xl xl:text-9xl font-black leading-[0.9] text-brand-900 dark:text-white tracking-tighter mb-8">
                <span x-text="lang === 'ar' ? 'استعد' : 'Reclaim'"></span>
                <br>
                <span class="relative inline-block text-brand-600 dark:text-sky-300">
                    <span x-text="lang === 'ar' ? 'قوتك.' : 'Your Edge.'"></span>
                    <span class="absolute -bottom-2 left-0 w-full h-4 bg-brand-100 dark:bg-sky-400/10 -z-10 rounded-full"></span>
                </span>
            </h1>

            <p class="text-lg md:text-xl text-slate-700 dark:text-slate-300 max-w-xl leading-8 font-medium mb-10"
                x-text="lang === 'ar'
                    ? 'في مركز حبيب، نقدم تجربة علاج طبيعي متقدمة تجمع بين التشخيص الدقيق، التقنيات الحديثة، وخطة علاج مصممة خصيصاً لاستعادة الحركة والثقة.'
                    : 'At Habeeb Center, we deliver an advanced physiotherapy experience combining precise assessment, modern techniques, and a tailored recovery plan to restore movement and confidence.'">
            </p>

            <div class="flex flex-col sm:flex-row gap-4 items-stretch sm:items-center">
                <a href="#reserve"
                    class="inline-flex items-center justify-center px-10 py-5 bg-brand-900 text-white rounded-[1.5rem] font-black text-lg shadow-2xl shadow-brand-900/20 hover:bg-brand-600 hover:-translate-y-1 transition duration-300"
                    x-text="lang === 'ar' ? 'احجز جلستك الآن' : 'Book Your Session'">
                </a>

                <a href="#about"
                    class="inline-flex items-center justify-center px-10 py-5 bg-white dark:bg-slate-900 text-brand-900 dark:text-sky-200 border border-brand-100 dark:border-slate-700 rounded-[1.5rem] font-black text-lg shadow-xl shadow-brand-900/5 hover:border-brand-600 hover:text-brand-600 dark:hover:border-sky-400 dark:hover:text-sky-300 transition duration-300"
                    x-text="lang === 'ar' ? 'تعرف على الدكتور' : 'Meet the Specialist'">
                </a>
            </div>

            {{-- Trust Stats --}}
            <div class="grid grid-cols-3 gap-4 mt-12 max-w-xl">
                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-5 shadow-xl shadow-slate-200/60 dark:shadow-none">
                    <p class="text-2xl md:text-3xl font-black text-brand-900 dark:text-white">+10</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-bold mt-1"
                        x-text="lang === 'ar' ? 'سنوات خبرة' : 'Years Experience'"></p>
                </div>

                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-5 shadow-xl shadow-slate-200/60 dark:shadow-none">
                    <p class="text-2xl md:text-3xl font-black text-brand-900 dark:text-white">+5K</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-bold mt-1"
                        x-text="lang === 'ar' ? 'جلسة علاجية' : 'Therapy Sessions'"></p>
                </div>

                <div class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl p-5 shadow-xl shadow-slate-200/60 dark:shadow-none">
                    <p class="text-2xl md:text-3xl font-black text-brand-900 dark:text-white">4.9</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-bold mt-1"
                        x-text="lang === 'ar' ? 'تقييم العملاء' : 'Client Rating'"></p>
                </div>
            </div>

        </div>

        {{-- Visual --}}
        <div class="reveal delay-300 relative">

            <div class="absolute -inset-6 bg-brand-600/10 rounded-[3rem] blur-3xl"></div>

            <div class="relative bg-white dark:bg-slate-900 rounded-[3rem] p-3 shadow-2xl shadow-brand-900/20 dark:shadow-black/30 border border-slate-100 dark:border-slate-800">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1000&auto=format&fit=crop"
                    class="w-full h-[420px] md:h-[560px] object-cover rounded-[2.5rem]"
                    alt="Elite Physical Therapy">

                {{-- Floating Card --}}
                <div class="absolute -bottom-6 right-6 left-6 md:left-auto md:w-80 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border border-slate-100 dark:border-slate-800 rounded-[2rem] p-5 shadow-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4M12 22a10 10 0 100-20 10 10 0 000 20z" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-black text-brand-900 dark:text-white"
                                x-text="lang === 'ar' ? 'خطة علاج مخصصة' : 'Personalized Recovery Plan'"></p>
                            <p class="text-sm text-slate-600 dark:text-slate-400 font-medium mt-1 transition-colors"
                                x-text="lang === 'ar' ? 'مصممة حسب حالتك وهدفك' : 'Built around your condition and goals'"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
    <section id="news" class="py-32 bg-[#fcfdfe] dark:bg-slate-950 transition-colors duration-500">
        <livewire:public.news-section />
    </section>

    <section id="services" class="py-32 bg-[#fcfdfe] dark:bg-slate-950 transition-colors duration-500">
        <div class="container mx-auto px-6 lg:px-20 text-center mb-24">
            <h2 class="reveal text-brand-600 font-black uppercase tracking-[0.4em] text-sm mb-6"
                x-text="lang === 'ar' ? 'التكنولوجيا العلاجية' : 'Therapeutic Tech'"></h2>
            <!-- Added dark:text-white -->
            <h3 class="reveal text-4xl lg:text-6xl font-black text-brand-900 dark:text-white"
                x-text="lang === 'ar' ? 'أجهزة متطورة لنتائج ملموسة' : 'Advanced Devices for Real Results'"></h3>
        </div>

        <div class="container mx-auto px-6 lg:px-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Service Card Template (Applied to all) -->
            <!-- Added: dark:bg-slate-900/50, dark:border-slate-800, dark:shadow-none -->
            <div
                class="reveal service-card bg-white dark:bg-slate-900/50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl dark:hover:shadow-brand-900/20 transition duration-500 group border border-slate-50 dark:border-slate-800">
                <div
                    class="h-64 rounded-[2rem] overflow-hidden mb-8 border border-transparent dark:border-slate-700/50">
                    <img src="https://physiotherapie-andrukonis.at/wp-content/uploads/2024/02/ultraschalltherapie-wien-cover.jpg"
                        class="w-full h-full object-cover transition duration-700" alt="Ultrasound">
                </div>
                <!-- Added: dark:text-slate-100 -->
                <h4 class="text-2xl font-bold mb-4 text-brand-900 dark:text-slate-100"
                    x-text="lang === 'ar' ? 'الموجات فوق الصوتية' : 'Ultrasound Therapy'"></h4>
                <!-- Added: dark:text-slate-400 -->
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed"
                    x-text="lang === 'ar' ? 'تخترق الأنسجة العميقة لتقليل الالتهاب وتسكين الآلام المزمنة.' : 'Penetrates deep tissues to reduce inflammation and soothe chronic pain.'">
                </p>
            </div>

            <div
                class="reveal service-card bg-white dark:bg-slate-900/50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl dark:hover:shadow-brand-900/20 transition duration-500 group border border-slate-50 dark:border-slate-800">
                <div
                    class="h-64 rounded-[2rem] overflow-hidden mb-8 border border-transparent dark:border-slate-700/50">
                    <img src="https://spinalandsportscare.com.au/wp-content/uploads/2024/09/shutterstock_2515146951-1.jpg"
                        class="w-full h-full object-cover transition duration-700" alt="Laser">
                </div>
                <h4 class="text-2xl font-bold mb-4 text-brand-900 dark:text-slate-100"
                    x-text="lang === 'ar' ? 'العلاج بالليزر' : 'Laser Therapy'"></h4>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed"
                    x-text="lang === 'ar' ? 'تقنية تسريع التئام الأنسجة وإعادة بناء الخلايا التالفة.' : 'Technology to accelerate tissue healing and rebuild damaged cells.'">
                </p>
            </div>

            <div
                class="reveal service-card bg-white dark:bg-slate-900/50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl dark:hover:shadow-brand-900/20 transition duration-500 group border border-slate-50 dark:border-slate-800">
                <div
                    class="h-64 rounded-[2rem] overflow-hidden mb-8 border border-transparent dark:border-slate-700/50">
                    <img src="https://cdn11.bigcommerce.com/s-13ttxa/product_images/uploaded_images/how-electrotherapy-treatment-is-applied-in-physical-therapy.jpg"
                        class="w-full h-full object-cover transition duration-700" alt="Electro">
                </div>
                <h4 class="text-2xl font-bold mb-4 text-brand-900 dark:text-slate-100"
                    x-text="lang === 'ar' ? 'العلاج الكهربائي' : 'Electrotherapy'"></h4>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed"
                    x-text="lang === 'ar' ? 'تنبيه العضلات والأعصاب لتخفيف التشنجات واستعادة القوة.' : 'Stimulates muscles and nerves to relieve spasms and restore strength.'">
                </p>
            </div>

            <div
                class="reveal service-card bg-white dark:bg-slate-900/50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl dark:hover:shadow-brand-900/20 transition duration-500 group border border-slate-50 dark:border-slate-800">
                <div
                    class="h-64 rounded-[2rem] overflow-hidden mb-8 border border-transparent dark:border-slate-700/50">
                    <img src="https://fit2functionclinic.co.uk/wp-content/uploads/2025/07/Fit-2-Function-76.webp"
                        class="w-full h-full object-cover transition duration-700" alt="Vibration">
                </div>
                <h4 class="text-2xl font-bold mb-4 text-brand-900 dark:text-slate-100"
                    x-text="lang === 'ar' ? 'اهتزاز الجسم' : 'Body Vibration'"></h4>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed"
                    x-text="lang === 'ar' ? 'تحسين الدورة الدموية وتقوية الهيكل العظمي والعضلي.' : 'Improve blood circulation and strengthen the skeletal and muscular structure.'">
                </p>
            </div>

            <div
                class="reveal service-card bg-white dark:bg-slate-900/50 p-6 rounded-[3rem] shadow-sm hover:shadow-2xl dark:hover:shadow-brand-900/20 transition duration-500 group border border-slate-50 dark:border-slate-800">
                <div
                    class="h-64 rounded-[2rem] overflow-hidden mb-8 border border-transparent dark:border-slate-700/50">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500"
                        class="w-full h-full object-cover transition duration-700" alt="Exercise">
                </div>
                <h4 class="text-2xl font-bold mb-4 text-brand-900 dark:text-slate-100"
                    x-text="lang === 'ar' ? 'تمارين علاجية' : 'Medical Exercises'"></h4>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed"
                    x-text="lang === 'ar' ? 'برامج حركة مخصصة مبنية على أسس طبية علمية.' : 'Customized movement programs built on scientific medical foundations.'">
                </p>
            </div>
        </div>
    </section>




    <section id="offers" class="py-32 bg-slate-50 dark:bg-slate-900 transition-colors duration-500">
        <div class="container mx-auto px-6 lg:px-20 text-center mb-16">
            <!-- Added dark:text-white -->
            <h2 class="text-5xl lg:text-7xl font-black text-brand-900 dark:text-white mb-6"
                x-text="lang === 'ar' ? 'أحدث العروض والخصومات' : 'Latest Offers & Deals'"></h2>
            <div class="w-24 h-2 bg-brand-600 mx-auto rounded-full"></div>
        </div>

        <div class="container mx-auto px-6 lg:px-20 grid md:grid-cols-3 gap-10">
            @foreach(\App\Models\Offer::where('is_active', true)->get() as $offer)
                <div
                    class="reveal bg-white dark:bg-slate-800 rounded-[4rem] shadow-2xl shadow-brand-900/5 dark:shadow-none border border-white dark:border-slate-700 p-4 group hover:-translate-y-4 transition duration-500">

                    <div class="relative overflow-hidden rounded-[3rem] mb-8">
                        <img src="{{ asset('storage/' . $offer->image) }}"
                            class="w-full h-72 object-cover group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute top-6 right-6 bg-brand-600 text-white px-6 py-2 rounded-full font-black text-sm">
                            OFFER
                        </div>
                    </div>

                    <div class="px-6 pb-8">
                        <!-- Added dark:text-slate-100 -->
                        <h4 class="text-2xl font-black text-brand-900 dark:text-slate-100 mb-4"
                            x-text="lang === 'ar' ? '{{ $offer->title_ar }}' : '{{ $offer->title_en }}'"></h4>

                        <!-- Added dark:text-slate-400 -->
                        <p class="text-slate-600 dark:text-slate-400 font-medium mb-8"
                            x-text="lang === 'ar' ? '{{ $offer->description_ar }}' : '{{ $offer->description_en }}'"></p>

                        <!-- Added dark:border-slate-700 -->
                        <div class="flex justify-between items-center border-t border-slate-50 dark:border-slate-700 pt-8">
                            <div>
                                <p class="text-slate-400 line-through text-sm font-bold">{{ $offer->price }} EGP</p>
                                <!-- Added dark:text-white -->
                                <p class="text-3xl font-black text-brand-900 dark:text-white">{{ $offer->discount_price }}
                                    <span class="text-xs">EGP</span></p>
                            </div>

                            <!-- The "Book Now" Button adjusted for dark mode visibility -->
                            <a href="#reserve"
                                class="px-8 py-4 bg-brand-50 dark:bg-brand-900/30 text-brand-900 dark:text-brand-400 rounded-2xl font-black hover:bg-brand-900 hover:text-white dark:hover:bg-brand-600 transition">
                                <span x-text="lang === 'ar' ? 'احجز الآن' : 'Book Now'"></span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

<section id="about" class="py-32 bg-white dark:bg-slate-950 transition-colors duration-500">
<div class="container mx-auto px-6 lg:px-20 grid lg:grid-cols-2 gap-24 items-center">
    <div class="reveal relative">
        <div class="absolute -bottom-10 -right-10 w-full h-full border-[10px] border-brand-50 rounded-[4rem] -z-10">
        </div>
        <img src="{{ asset('images/doctor.png') }}"
            class="rounded-[4rem] shadow-2xl" alt="Dr. Mohamed Habeeb">
    </div>
    <div class="reveal">
        <h2 class="text-brand-600 font-bold uppercase tracking-widest text-sm mb-6"
            x-text="lang === 'ar' ? 'أخصائي العلاج الطبيعي لحالات العظام' : 'Physical Therapy Specialist for Orthopedics'"></h2>
        <h3 class="text-5xl lg:text-7xl font-black text-brand-900 dark:text-white mb-10"
            x-text="lang === 'ar' ? 'دكتور محمد حبيب' : 'Dr. Mohamed Habeeb'"></h3>
        <p class="text-xl text-slate-600 dark:text-slate-400 leading-relaxed mb-8 font-medium"
            x-text="lang === 'ar' ? 'نحن لا نعالج الأعراض فحسب، بل نعيد تصميم ميكانيكا الجسد. بدمج الخبرة الطبية العميقة مع أحدث التقنيات العلاجية، نصمم لكل مريض رحلة شفاء تضمن استدامة النتائج.' : 'We don\'t just treat symptoms; we re-engineer body mechanics. By blending deep medical expertise with cutting-edge therapy, we design a recovery journey that guarantees lasting results.'">
        </p>

        <div
            class="bg-white dark:bg-slate-900 p-8 rounded-[3rem] shadow-2xl shadow-brand-900/5 dark:shadow-none border border-slate-50 dark:border-slate-800 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-2 h-full bg-brand-600"></div>
            <div class="flex items-start gap-5 mb-6">
                <div
                    class="w-12 h-12 bg-brand-50 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    🎓</div>
                <div>
                    <p class="font-black text-brand-900 dark:text-white text-lg"
                        x-text="lang === 'ar' ? 'ماجستير العلاج الطبيعي - جامعة القاهرة' : 'MSc. Physical Therapy - Cairo University'">
                    </p>
                    <p class="text-xs text-brand-600 font-bold uppercase tracking-tighter mt-1"
                        x-text="lang === 'ar' ? 'أعلى معايير الرعاية الأكاديمية' : 'Highest Academic Standards'">
                    </p>
                </div>
            </div>
            <div class="flex items-start gap-5">
                <div
                    class="w-12 h-12 bg-brand-50 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    📍</div>
                <div>
                    <p class="font-black text-slate-800 dark:text-slate-100 text-lg"
                        x-text="lang === 'ar' ? 'شبرا الخلفاوي - بجوار QNB - أمام إيتوال' : 'Shoubra El-Khalifawy - Beside QNB - Infront of Etoile'">
                    </p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 font-bold uppercase tracking-tighter mt-1"
                        x-text="lang === 'ar' ? 'سهولة الوصول من قلب القاهرة' : 'Accessible in the heart of Cairo'">
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

    <section id="location" class="py-20 bg-white dark:bg-slate-950 transition-colors duration-500" x-data="physioMap()"
        x-init="setupMap()">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <!-- Added dark:text-white -->
                <h2 class="text-4xl font-black mb-4 text-slate-900 dark:text-white" x-text="lang === 'ar' ? 'موقعنا' : 'Our Location'">
                </h2>
                <!-- Added dark:text-slate-400 -->
                <p class="text-slate-600 dark:text-slate-400"
                    x-text="lang === 'ar' ? 'تفضل بزيارتنا في عيادة شبرا' : 'Visit us at our Shobra clinic'"></p>
            </div>

            <!-- Added dark:border-slate-800 and the 'dark-map' class logic -->
            <div x-ref="mapContainer" :class="darkMode ? 'dark-map' : ''"
                class="w-full lg:w-1/2 h-[450px] mx-auto shadow-2xl rounded-[2rem] border-8 border-white dark:border-slate-800 overflow-hidden z-0 transition-all duration-500">
            </div>

            <div class="mt-8 flex justify-center">
                <a href="https://www.google.com/maps/place/%D9%85%D8%B1%D9%83%D8%B2+%D8%AD%D8%A8%D9%8A%D8%A8+%D9%84%D9%84%D8%B9%D9%84%D8%A7%D8%AC+%D8%A7%D9%84%D8%B7%D8%A8%D9%8A%D8%B9%D9%8A%E2%80%AD/@30.1003977,31.2424007,17z/data=!4m12!1m5!3m4!2zMzDCsDA2JzAxLjEiTiAzMcKwMTQnNDIuNCJF!8m2!3d30.100295!4d31.245118!3m5!1s0x145841006be09307:0xd5a51a5f24906c79!8m2!3d30.1003931!4d31.2449756!16s%2Fg%2F11z8w5_0dj?entry=ttu&amp;g_ep=EgoyMDI2MDYxNi4wIKXMDSoASAFQAw%3D%3D"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-3 rounded-2xl bg-brand-900 px-7 py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-brand-900/20 transition hover:-translate-y-0.5 hover:bg-brand-600 dark:bg-sky-400 dark:text-slate-950 dark:shadow-sky-400/10 dark:hover:bg-sky-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 21s7-4.35 7-11a7 7 0 10-14 0c0 6.65 7 11 7 11z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 10.5h.01" />
                    </svg>
                    <span x-text="lang === 'ar' ? 'افتح الموقع على خرائط جوجل' : 'Open in Google Maps'"></span>
                </a>
            </div>
        </div>

        <style>
            /* This filter mimics a dark map theme using standard OSM tiles */
            .dark-map .leaflet-tile-container {
                filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
            }

            /* Prevents images/markers from being inverted */
            .dark-map .leaflet-marker-icon,
            .dark-map .leaflet-marker-shadow,
            .dark-map .leaflet-popup-content-wrapper,
            .dark-map .leaflet-popup-tip {
                filter: invert(100%) hue-rotate(-180deg);
            }

            .dark .leaflet-popup-content-wrapper,
            .dark .leaflet-popup-tip {
                background-color: #1e293b;
                /* slate-800 */
                color: white;
            }
        </style>

        <script>
            function physioMap() {
                return {
                    map: null,
                    setupMap() {
                        const lat = 30.100296;
                        const lng = 31.245157;

                        this.map = L.map(this.$refs.mapContainer).setView([lat, lng], 16);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap contributors'
                        }).addTo(this.map);

                        L.marker([lat, lng]).addTo(this.map)
                            .bindPopup(`<b>${this.lang === 'ar' ? 'د. محمد حبيب' : 'Dr. Mohamed Habib'}</b><br>Shobra, El Sahel`)
                            .openPopup();

                        setTimeout(() => {
                            this.map.invalidateSize();
                        }, 500);

                        // Watch for darkMode changes to refresh map layout if needed
                        this.$watch('darkMode', () => {
                            setTimeout(() => this.map.invalidateSize(), 100);
                        });
                    }
                }
            }
        </script>
    </section>
    <section id="reserve" class="bg-slate-50 dark:bg-slate-950 transition-colors duration-500">
        <livewire:public.reservation-form />
    </section>



    <section id="social" :dir="lang === 'ar' ? 'rtl' : 'ltr'"
        class="py-24 px-6 lg:px-12 bg-[#f8fafc] dark:bg-[#030712] relative overflow-hidden transition-all duration-500">

        <!-- Decorative Glow: يظهر في الوضعين بتأثير مختلف -->
        <div
            class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-96 h-96 bg-blue-500/10 dark:bg-brand-600/5 blur-[120px] rounded-full pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-black tracking-tight text-slate-900 dark:text-white mb-4 transition-colors"
                    x-text="lang === 'ar' ? 'تابعنا على منصات التواصل' : 'Follow Our Journey'">
                </h2>
                <p class="text-blue-600 dark:text-sky-300 font-bold tracking-widest uppercase text-[10px] lg:text-xs"
                    x-text="lang === 'ar' ? 'ابق على تواصل معنا للحصول على نصائح صحية' : 'Stay connected for daily health tips'">
                </p>
            </div>

            <!-- Grid: 2 columns on mobile, 4 on desktop -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-8">

                <!-- Facebook -->
                <a href="https://www.facebook.com/profile.php?id=61569848590342"
                    class="group relative p-6 lg:p-10 bg-white/70 dark:bg-white/[0.02] backdrop-blur-md rounded-[2.5rem] border border-white dark:border-white/10 flex flex-col items-center justify-center gap-4 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-600/20 dark:hover:shadow-blue-600/10">
                    <div
                        class="w-14 h-14 lg:w-16 lg:h-16 bg-[#1877F2]/10 rounded-2xl flex items-center justify-center text-[#1877F2] group-hover:bg-[#1877F2] group-hover:text-white transition-all duration-500 shadow-lg shadow-[#1877F2]/5">
                        <svg class="w-7 h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </div>
                    <span class="font-black text-sm lg:text-base text-slate-900 dark:text-slate-200">Facebook</span>
                </a>

                <!-- Instagram -->
                <a href="#"
                    class="group relative p-6 lg:p-10 bg-white/70 dark:bg-white/[0.02] backdrop-blur-md rounded-[2.5rem] border border-white dark:border-white/10 flex flex-col items-center justify-center gap-4 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-pink-600/20 dark:hover:shadow-pink-600/10">
                    <div
                        class="w-14 h-14 lg:w-16 lg:h-16 bg-[#E4405F]/10 rounded-2xl flex items-center justify-center text-[#E4405F] group-hover:bg-gradient-to-tr group-hover:from-[#f9ce34] group-hover:via-[#ee2a7b] group-hover:to-[#6228d7] group-hover:text-white transition-all duration-500 shadow-lg shadow-[#E4405F]/5">
                        <svg class="w-7 h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </div>
                    <span class="font-black text-sm lg:text-base text-slate-900 dark:text-slate-200">Instagram</span>
                </a>

                <!-- WhatsApp -->
                <a href="#"
                    class="group relative p-6 lg:p-10 bg-white/70 dark:bg-white/[0.02] backdrop-blur-md rounded-[2.5rem] border border-white dark:border-white/10 flex flex-col items-center justify-center gap-4 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-600/20 dark:hover:shadow-emerald-600/10">
                    <div
                        class="w-14 h-14 lg:w-16 lg:h-16 bg-[#25D366]/10 rounded-2xl flex items-center justify-center text-[#25D366] group-hover:bg-[#25D366] group-hover:text-white transition-all duration-500 shadow-lg shadow-[#25D366]/5">
                        <svg class="w-7 h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.938 3.659 1.435 5.63 1.435h.008c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                    </div>
                    <span class="font-black text-sm lg:text-base text-slate-900 dark:text-slate-200">WhatsApp</span>
                </a>

                <!-- TikTok -->
                <a href="#"
                    class="group relative p-6 lg:p-10 bg-white/70 dark:bg-white/[0.02] backdrop-blur-md rounded-[2.5rem] border border-white dark:border-white/10 flex flex-col items-center justify-center gap-4 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-slate-900/20 dark:hover:shadow-slate-900/10">
                    <div
                        class="w-14 h-14 lg:w-16 lg:h-16 bg-slate-900/10 dark:bg-slate-800/50 rounded-2xl flex items-center justify-center text-slate-900 dark:text-white group-hover:bg-slate-900 group-hover:text-white dark:group-hover:bg-white dark:group-hover:text-black transition-all duration-500 shadow-lg shadow-slate-900/5">
                        <svg class="w-7 h-7 lg:w-8 lg:h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.9-.32-1.98-.23-2.81.33-.85.51-1.44 1.43-1.58 2.41-.16 1.11.23 2.27 1.03 3.07.81.85 2 1.25 3.17 1.06 1.19-.15 2.25-.94 2.74-2.04.22-.44.34-.93.35-1.43V.02z" />
                        </svg>
                    </div>
                    <span class="font-black text-sm lg:text-base text-slate-900 dark:text-slate-200">TikTok</span>
                </a>

            </div>
        </div>
    </section>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>

    <footer class="py-20 text-center bg-white dark:bg-slate-950 transition-colors duration-500">
        <div class="flex items-center justify-center gap-3 mb-8">
            <div class="w-8 h-8 bg-brand-900 rounded-lg flex items-center justify-center text-white text-xs">P</div>
            <span class="font-black tracking-tighter uppercase text-slate-800 dark:text-white">Habeeb Center.</span>
        </div>
        <p class="text-slate-400 text-xs font-bold tracking-[0.4em] uppercase"
            x-text="lang === 'ar' ? '© 2026 مركز حبيب - شبرا الخلفاوي' : '© 2026 Habeeb Center - Shoubra Branch'"></p>
    </footer>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/lite-youtube-embed@0.3.3/src/lite-yt-embed.js"></script>

</body>

</html>
