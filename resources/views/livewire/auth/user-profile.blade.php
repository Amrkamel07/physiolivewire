<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div>
            <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                Profile
            </p>

            <h2 class="text-2xl md:text-3xl font-black text-white">
                الملف الشخصي
            </h2>

            <p class="text-sm text-slate-400 mt-2">
                تعديل بيانات الحساب وتغيير كلمة المرور.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
            <h3 class="text-xl font-black text-white mb-5">
                بيانات الحساب
            </h3>

            <form wire:submit.prevent="updateBasicInfo" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">الاسم</label>
                    <input wire:model="name" type="text" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    @error('name') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">البريد الإلكتروني</label>
                    <input wire:model="email" type="email" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    @error('email') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">الهاتف</label>
                    <input wire:model="phone" type="text" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    @error('phone') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                    حفظ البيانات
                </button>
            </form>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
            <h3 class="text-xl font-black text-white mb-5">
                تغيير كلمة المرور
            </h3>

            <form wire:submit.prevent="updatePassword" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">كلمة المرور الحالية</label>
                    <input wire:model="current_password" type="password" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    @error('current_password') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">كلمة المرور الجديدة</label>
                    <input wire:model="new_password" type="password" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                    @error('new_password') <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400">تأكيد كلمة المرور الجديدة</label>
                    <input wire:model="new_password_confirmation" type="password" class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">
                </div>

                <button type="submit" class="w-full px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-black transition">
                    تغيير كلمة المرور
                </button>
            </form>
        </div>
    </div>
</div>
