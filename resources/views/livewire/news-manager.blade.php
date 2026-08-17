<div class="space-y-6 lg:space-y-8" dir="rtl">
    
    <!-- قسم الإدخال -->
    <div class="bg-white/[0.02] dark:bg-slate-900/40 backdrop-blur-xl p-6 lg:p-8 rounded-[2.5rem] lg:rounded-[3rem] border border-white/10 shadow-2xl transition-all">
        <h3 class="text-white font-black text-lg lg:text-xl mb-6 flex items-center gap-3">
            <span class="p-2 bg-blue-600 rounded-lg text-sm">🎥</span> 
            <span>إضافة فيديو جديد</span>
        </h3>
        
        <!-- الشبكة: عمود واحد للجوال، 3 للأجهزة الكبيرة -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6">
            <div class="space-y-2">
                <label class="text-[10px] text-slate-500 font-black uppercase pr-2">عنوان الفيديو</label>
                <input type="text" wire:model="title" placeholder="أدخل عنواناً جذاباً..." class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-white focus:border-blue-500 transition-all outline-none text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-slate-500 font-black uppercase pr-2">رابط الفيديو (يوتيوب أو فيسبوك)</label>
                <input type="text" wire:model="url" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-white focus:border-blue-500 transition-all outline-none text-sm" placeholder="انسخ الرابط هنا...">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-slate-500 font-black uppercase pr-2">منصة العرض</label>
                <select wire:model="type" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-white focus:border-blue-500 outline-none text-sm appearance-none">
                    <option value="youtube" class="bg-[#0f172a]">يوتيوب (YouTube)</option>
                    <option value="facebook" class="bg-[#0f172a]">فيسبوك (Facebook)</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-center mt-8 gap-6">
            <p class="text-[9px] text-slate-500 font-bold italic text-center sm:text-right font-mono tracking-tighter">
                * سيقوم النظام بمعالجة الرابط تلقائياً لضمان أفضل تجربة عرض
            </p>
            <button wire:click="save" class="w-full sm:w-auto px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-lg shadow-blue-600/30 transition-all active:scale-95">
                حفظ ونشر الآن
            </button>
        </div>
    </div>

    <!-- قسم قائمة المحتوى -->
    <div class="bg-white/[0.02] dark:bg-slate-900/40 backdrop-blur-xl rounded-[2.5rem] lg:rounded-[3rem] border border-white/10 overflow-hidden shadow-2xl">
        
        <!-- عرض الجدول (للأجهزة الكبيرة فقط) -->
        <div class="hidden md:block">
            <table class="w-full text-right">
                <thead class="bg-white/5 border-b border-white/5 text-slate-500 text-[10px] font-black uppercase tracking-widest">
                    <tr>
                        <th class="p-6">معاينة الخبر</th>
                        <th class="p-6">المنصة</th>
                        <th class="p-6 text-left">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($allNews as $news)
                    <tr class="group hover:bg-white/[0.01] transition-colors">
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-10 rounded-lg bg-black overflow-hidden border border-white/5 flex-shrink-0">
                                    <img src="https://img.youtube.com/vi/{{ Str::afterLast($news->video_url, '/') }}/mqdefault.jpg" class="w-full h-full object-cover opacity-50" onerror="this.src='https://placehold.co/600x400/0f172a/FFF?text=Video'">
                                </div>
                                <div>
                                    <p class="text-white font-bold text-sm leading-tight">{{ $news->title }}</p>
                                    <p class="text-[9px] text-blue-500 font-mono mt-1">{{ Str::limit($news->video_url, 40) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <span class="text-[10px] font-black uppercase bg-slate-800 text-slate-400 px-2 py-1 rounded">
                                {{ $news->type }}
                            </span>
                        </td>
                        <td class="p-6 text-left">
                            <button wire:click="delete({{ $news->id }})" class="p-3 bg-rose-600/10 text-rose-500 rounded-xl hover:bg-rose-600 hover:text-white transition-all">
                                🗑️
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center text-slate-500 italic">لا توجد فيديوهات مضافة حالياً</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- عرض الكروت (للجوال فقط) -->
        <div class="md:hidden divide-y divide-white/5">
            @forelse($allNews as $news)
                <div class="p-6 space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-20 h-14 rounded-xl bg-black overflow-hidden border border-white/10 flex-shrink-0 shadow-lg">
                            <img src="https://img.youtube.com/vi/{{ Str::afterLast($news->video_url, '/') }}/mqdefault.jpg" class="w-full h-full object-cover opacity-60">
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <span class="text-[9px] bg-blue-600/20 text-blue-400 px-2 py-0.5 rounded uppercase font-black tracking-widest">{{ $news->type }}</span>
                                <button wire:click="delete({{ $news->id }})" class="text-rose-500 p-1 active:scale-90 transition-transform">🗑️</button>
                            </div>
                            <p class="text-white font-bold text-sm mt-2 leading-snug">{{ $news->title }}</p>
                            <p class="text-[9px] text-slate-500 font-mono mt-1 break-all">{{ Str::limit($news->video_url, 35) }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-slate-500 italic text-sm">لم يتم إضافة أي محتوى بعد</div>
            @endforelse
        </div>
    </div>
</div>