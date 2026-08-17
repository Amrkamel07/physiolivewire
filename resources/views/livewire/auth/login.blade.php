<div class="min-h-screen flex items-center justify-center bg-slate-100 relative overflow-hidden px-4 py-10">

    {{-- Background --}}
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=2070"
             class="w-full h-full object-cover opacity-[0.08]">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-950/20 via-white/80 to-emerald-50/70"></div>
    </div>

    {{-- Login Card --}}
    <div class="max-w-md w-full bg-white p-8 md:p-10 rounded-[2rem] shadow-2xl shadow-slate-300/60 border border-slate-200 relative z-10">
        <a href="{{ route('home') }}"
           class="absolute top-5 left-5 inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-black uppercase tracking-widest text-slate-700 hover:border-blue-700 hover:bg-blue-950 hover:text-white transition-all">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 11.5 12 4l9 7.5M5.5 10.5V20h13v-9.5M9.5 20v-5h5v5" />
            </svg>
            <span>Home</span>
        </a>

        {{-- Header --}}
        <div class="text-center mb-8 pt-10">
            <div class="mx-auto w-20 h-20 bg-blue-950 rounded-3xl flex items-center justify-center text-white shadow-xl shadow-blue-950/25 mb-6">
                      <img src="{{ asset('images/logo.png') }}"
             alt="Habeeb Center Logo"
             class="w-full h-full object-contain p-1">
            </div>


            <h2 class="text-3xl font-black text-slate-900 tracking-tight">
    HABEEB<span class="text-blue-700"> Center</span>
</h2>

            <p class="text-slate-500 font-bold text-xs uppercase tracking-[0.25em] mt-3">
                Welcome Back
            </p>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="login" class="space-y-5">

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase tracking-widest mb-2">
                    Email Address
                </label>

                <input wire:model="email" type="email" required
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-300 rounded-2xl text-slate-900 placeholder-slate-400 font-bold focus:ring-4 focus:ring-blue-900/10 focus:border-blue-700 transition-all outline-none"
                    placeholder="name@example.com">

                @error('email')
                    <span class="text-red-600 text-xs font-bold mt-2 block">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase tracking-widest mb-2">
                    Password
                </label>

                <input wire:model="password" type="password" required
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-300 rounded-2xl text-slate-900 placeholder-slate-400 font-bold focus:ring-4 focus:ring-blue-900/10 focus:border-blue-700 transition-all outline-none"
                    placeholder="Enter your password">
            </div>

            <button type="submit"
                class="w-full bg-blue-950 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-950/25 hover:bg-blue-800 hover:-translate-y-0.5 active:scale-[0.98] transition-all uppercase tracking-widest text-sm">
                Login
            </button>
        </form>

        <div class="my-6 flex items-center gap-3">
            <div class="h-px flex-1 bg-slate-200"></div>
            <span class="text-[11px] font-black uppercase tracking-widest text-slate-400">or</span>
            <div class="h-px flex-1 bg-slate-200"></div>
        </div>

        <a href="{{ route('google.login') }}"
            class="flex w-full items-center justify-center gap-3 rounded-2xl border border-slate-300 bg-white px-5 py-4 text-sm font-black text-slate-800 shadow-sm transition hover:border-blue-700 hover:bg-slate-50">
            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-base font-black text-blue-700">G</span>
            <span>Continue with Google</span>
        </a>

        {{-- Footer --}}
        <div class="mt-8 text-center">
            <a href="{{ route('register') }}"
               class="text-slate-600 text-sm font-bold hover:text-blue-800 transition-colors">
                Need an account?
                <span class="text-blue-700 font-black">Create one</span>
            </a>
        </div>
    </div>
</div>
