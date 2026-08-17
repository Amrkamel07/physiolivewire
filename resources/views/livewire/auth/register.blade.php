<div class="min-h-screen overflow-hidden bg-slate-50 px-4 py-6 text-slate-900 transition-colors dark:bg-slate-950 dark:text-white sm:py-8">
    <div class="absolute inset-0 -z-10">
        <img src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&q=80&w=1974"
             alt=""
             class="h-full w-full object-cover opacity-[0.06] dark:opacity-[0.09]">
        <div class="absolute inset-0 bg-gradient-to-br from-white via-sky-50/80 to-slate-100/80 dark:from-slate-950 dark:via-slate-950/92 dark:to-sky-950/50"></div>
    </div>

    <div class="mx-auto flex min-h-[calc(100vh-3rem)] w-full max-w-4xl items-center justify-center">
        <div class="w-full overflow-hidden rounded-[1.75rem] border border-slate-200/80 bg-white shadow-2xl shadow-slate-300/40 transition-colors dark:border-white/10 dark:bg-slate-900 dark:shadow-black/30">
            <div class="flex flex-col gap-5 border-b border-slate-200 bg-slate-50/80 p-5 dark:border-white/10 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <a href="{{ route('home') }}"
                   class="group inline-flex w-max items-center gap-3 rounded-2xl border border-blue-950 bg-blue-950 px-4 py-3 text-xs font-black uppercase tracking-widest text-white shadow-lg shadow-blue-950/20 transition hover:-translate-y-0.5 hover:bg-blue-800 dark:border-sky-300 dark:bg-sky-300 dark:text-slate-950 dark:shadow-sky-300/10 dark:hover:bg-sky-200">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 transition group-hover:bg-white/20 dark:bg-slate-950/10">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 11.5 12 4l9 7.5M5.5 10.5V20h13v-9.5M9.5 20v-5h5v5" />
                        </svg>
                    </span>
                    <span>Home</span>
                </a>

                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-sm dark:bg-slate-950/50">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Habeeb Center Logo"
                             class="h-full w-full object-contain p-1.5">
                    </div>
                    <div>
                        <p class="text-sm font-black uppercase tracking-tight text-slate-950 dark:text-white">Habeeb Center</p>
                        <p class="text-[10px] font-black uppercase tracking-[0.22em] text-blue-700 dark:text-sky-300">Patient Account</p>
                    </div>
                </div>
            </div>

            <main class="p-5 sm:p-7 lg:p-9">
                <div class="mb-7 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-[0.3em] text-blue-700 dark:text-sky-300">New Account</p>
                        <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-950 dark:text-white sm:text-3xl">Create your profile</h2>
                        <p class="mt-2 max-w-xl text-sm font-semibold leading-6 text-slate-500 dark:text-slate-400">
                            Fill in your details once, then use your account for faster booking and follow-up.
                        </p>
                    </div>
                    <div class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-blue-950 dark:bg-sky-400/10 dark:text-sky-300 sm:flex">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                </div>

                <form wire:submit.prevent="register" class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300">Full Name</label>
                            <input wire:model="name" type="text" autocomplete="name" placeholder="Your full name"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3.5 font-bold text-black placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-900/10 dark:border-white/10 dark:bg-white dark:text-black dark:placeholder-slate-500 dark:focus:border-sky-400 dark:focus:ring-sky-400/10">
                            @error('name')
                                <span class="mt-2 block text-xs font-bold text-rose-600 dark:text-rose-300">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300">Phone</label>
                            <input wire:model="phone" type="text" autocomplete="tel" placeholder="01xxxxxxxxx"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3.5 font-bold text-black placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-900/10 dark:border-white/10 dark:bg-white dark:text-black dark:placeholder-slate-500 dark:focus:border-sky-400 dark:focus:ring-sky-400/10">
                            @error('phone')
                                <span class="mt-2 block text-xs font-bold text-rose-600 dark:text-rose-300">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300">Email Address</label>
                        <input wire:model="email" type="email" autocomplete="email" placeholder="name@example.com"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3.5 font-bold text-black placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-900/10 dark:border-white/10 dark:bg-white dark:text-black dark:placeholder-slate-500 dark:focus:border-sky-400 dark:focus:ring-sky-400/10">
                        @error('email')
                            <span class="mt-2 block text-xs font-bold text-rose-600 dark:text-rose-300">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300">Password</label>
                            <input wire:model="password" type="password" autocomplete="new-password" placeholder="Create password"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3.5 font-bold text-black placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-900/10 dark:border-white/10 dark:bg-white dark:text-black dark:placeholder-slate-500 dark:focus:border-sky-400 dark:focus:ring-sky-400/10">
                            @error('password')
                                <span class="mt-2 block text-xs font-bold text-rose-600 dark:text-rose-300">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300">Confirm</label>
                            <input wire:model="password_confirmation" type="password" autocomplete="new-password" placeholder="Repeat password"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3.5 font-bold text-black placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-900/10 dark:border-white/10 dark:bg-white dark:text-black dark:placeholder-slate-500 dark:focus:border-sky-400 dark:focus:ring-sky-400/10">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-blue-950 py-4 text-sm font-black uppercase tracking-widest text-white shadow-xl shadow-blue-950/20 transition hover:-translate-y-0.5 hover:bg-blue-800 active:scale-[0.98] dark:bg-sky-400 dark:text-slate-950 dark:shadow-sky-400/10 dark:hover:bg-sky-300">
                        Join the Clinic
                    </button>
                </form>

                <div class="my-6 flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200 dark:bg-white/10"></div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-slate-400">or</span>
                    <div class="h-px flex-1 bg-slate-200 dark:bg-white/10"></div>
                </div>

                <a href="{{ route('google.login') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-black text-slate-800 shadow-sm transition hover:border-blue-700 hover:bg-slate-50 dark:border-white/10 dark:bg-white dark:text-black">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-base font-black text-blue-700">G</span>
                    <span>Continue with Google</span>
                </a>

                <p class="mt-7 text-center text-sm font-bold text-slate-500 dark:text-slate-400">
                    Already a member?
                    <a href="{{ route('login') }}" class="font-black text-blue-800 underline underline-offset-4 transition hover:text-blue-600 dark:text-sky-300 dark:hover:text-sky-200">Sign In</a>
                </p>
            </main>
        </div>
    </div>
</div>
