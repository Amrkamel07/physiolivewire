<section id="reserve" class="py-32 relative overflow-hidden bg-white dark:bg-slate-950 transition-colors duration-500">
    <!-- Background Decorative Elements -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-600/5 rounded-full blur-[120px] -z-0 pointer-events-none"></div>
    
    <div class="container mx-auto px-6 lg:px-20 relative z-10">
        <div class="max-w-5xl mx-auto bg-brand-900 rounded-[3rem] lg:rounded-[4rem] shadow-2xl overflow-hidden flex flex-col lg:flex-row border-[8px] border-brand-50/50 dark:border-slate-800 transition-all duration-500" style="transform: translateZ(0);">
            
            <!-- Left Column: Branding & Info -->
            <div class="lg:w-1/2 p-12 lg:p-20 text-white flex flex-col justify-center relative">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-600/30 to-transparent opacity-60"></div>
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
                <div class="absolute inset-0 opacity-[0.15] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'2\' cy=\'2\' r=\'0.6\'/%3E%3C/g%3E%3C/svg%3E');"></div>
                
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 mb-6 backdrop-blur-md">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase tracking-widest" x-text="lang === 'ar' ? 'متاح الآن' : 'Available Now'"></span>
                    </div>
                    <h3 class="text-4xl lg:text-5xl font-black mb-8 leading-tight" x-text="lang === 'ar' ? 'احجز جلستك الأولى الآن' : 'Book Your First Session'"></h3>
                    <p class="text-brand-100 text-lg font-medium opacity-90 mb-12 leading-relaxed" x-text="lang === 'ar' ? 'سيتواصل معك موظف الاستقبال خلال 15 دقيقة لتأكيد الموعد.' : 'Our receptionist will contact you within 15 minutes to confirm the appointment.'"></p>
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-5 group cursor-pointer">
                            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-xl group-hover:bg-white group-hover:text-brand-900 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-brand-300 font-bold uppercase tracking-widest" x-text="lang === 'ar' ? 'للاتصال السريع' : 'Quick Call'"></p>
                                <span class="font-bold text-2xl tracking-tight">01149254586</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="lg:w-1/2 bg-white dark:bg-slate-900 p-12 lg:p-20 relative transition-colors duration-500">
                @if (session()->has('message'))
                    <div class="absolute inset-0 z-50 bg-white dark:bg-slate-900 flex flex-col items-center justify-center text-center p-10 transition-all" x-transition>
                        <div class="w-24 h-24 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center text-5xl mb-8 animate-bounce">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 dark:text-white mb-2">{{ session('message') }}</h4>
                        <button type="button" @click="window.location.reload()" class="mt-8 px-8 py-3 bg-slate-100 dark:bg-slate-800 rounded-xl text-slate-600 dark:text-slate-300 font-black text-xs uppercase tracking-widest hover:bg-brand-600 hover:text-white transition-all">
                            <span x-text="lang === 'ar' ? 'إرسال طلب آخر' : 'Send Another Request'"></span>
                        </button>
                    </div>
                @endif

                <form wire:submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-2 px-1" x-text="lang === 'ar' ? 'الاسم بالكامل' : 'Full Name'"></label>
                        <div class="relative">
                            <input type="text" wire:model="name" class="w-full bg-slate-50 dark:bg-slate-800/50 border-2 @error('name') border-rose-500 @else border-slate-100 dark:border-slate-800 @enderror rounded-2xl px-6 py-4 font-bold text-slate-900 dark:text-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition-all" placeholder="John Doe">
                            <div class="absolute inset-y-0 right-4 flex items-center opacity-40 pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        </div>
                        @error('name') 
                            <span class="text-[10px] font-bold text-rose-500 mt-1 block px-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-2 px-1" x-text="lang === 'ar' ? 'رقم الهاتف' : 'Phone Number'"></label>
                        <input type="tel" wire:model="phone" class="w-full bg-slate-50 dark:bg-slate-800/50 border-2 @error('phone') border-rose-500 @else border-slate-100 dark:border-slate-800 @enderror rounded-2xl px-6 py-4 font-bold text-slate-900 dark:text-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition-all" placeholder="01xxxxxxxxx">
                        @error('phone') 
                            <span class="text-[10px] font-bold text-rose-500 mt-1 block px-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-2 px-1" x-text="lang === 'ar' ? 'اختر يوم الحجز' : 'Select Reservation Day'"></label>
                        <input type="date" wire:model.live="reservation_date" min="{{ now()->toDateString() }}"
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border-2 @error('reservation_date') border-rose-500 @else border-slate-100 dark:border-slate-800 @enderror rounded-2xl px-6 py-4 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition-all font-bold dark:text-white">
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 mt-2 px-1" x-text="lang === 'ar' ? 'المتاح: السبت، الاثنين، الأربعاء من 2 مساءً إلى 8 مساءً. الأحد، الثلاثاء، الخميس من 2 مساءً إلى 5 مساءً.' : 'Available: Sat, Mon, Wed 2 PM-8 PM. Sun, Tue, Thu 2 PM-5 PM.'"></p>
                        @error('reservation_date') 
                            <span class="text-[10px] font-bold text-rose-500 mt-1 block px-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-2 px-1" x-text="lang === 'ar' ? 'اختر الساعة المتاحة' : 'Select Available Time'"></label>
                        <select wire:model="reservation_time"
                                @disabled(empty($availableTimes))
                                class="w-full bg-slate-50 dark:bg-slate-800/50 border-2 @error('reservation_time') border-rose-500 @else border-slate-100 dark:border-slate-800 @enderror rounded-2xl px-6 py-4 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none font-bold dark:text-white appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="">{{ empty($availableTimes) ? 'اختر يومًا متاحًا أولًا' : 'اختر الساعة' }}</option>
                            @foreach($availableTimes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @if($reservation_date && empty($availableTimes))
                            <span class="text-[10px] font-bold text-amber-500 mt-2 block px-1">هذا اليوم غير متاح للحجز. من فضلك اختر السبت أو الأحد أو الاثنين أو الثلاثاء أو الأربعاء أو الخميس حسب المواعيد المحددة.</span>
                        @endif
                        @error('reservation_time') 
                            <span class="text-[10px] font-bold text-rose-500 mt-1 block px-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 mb-2 px-1" x-text="lang === 'ar' ? 'منطقة الألم' : 'Pain Area'"></label>
                        <select wire:model="pain_area" 
                                class="w-full bg-slate-50 dark:bg-slate-800/50 border-2 @error('pain_area') border-rose-500 @else border-slate-100 dark:border-slate-800 @enderror rounded-2xl px-6 py-4 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none font-bold dark:text-white appearance-none cursor-pointer">
                            <option value="">{{ __('Select Area') }}</option>
                            <option value="Spine">Spine (العمود الفقري)</option>
                            <option value="Knee">Knee (الركبة)</option>
                            <option value="Neck">Neck (الرقبة)</option>
                            <option value="Shoulder">Shoulder (الكتف)</option>
                            <option value="Other">Other (آخر)</option>
                        </select>
                        @error('pain_area') 
                            <span class="text-[10px] font-bold text-rose-500 mt-1 block px-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" 
                            wire:loading.attr="disabled" 
                            class="w-full py-6 bg-brand-900 dark:bg-brand-600 text-white rounded-2xl font-black text-xl shadow-xl hover:bg-brand-600 hover:-translate-y-1 active:translate-y-0 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed group">
                        
                        <div class="flex items-center justify-center gap-3">
                            <span wire:loading.remove x-text="lang === 'ar' ? 'تأكيد الحجز' : 'Confirm Reservation'"></span>
                            
                            <div wire:loading class="flex items-center gap-3">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="lang === 'ar' ? 'جاري الإرسال...' : 'Sending...'"></span>
                            </div>

                            <svg wire:loading.remove class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
