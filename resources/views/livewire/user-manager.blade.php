<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Users & Permissions
                </p>

                <h2 class="text-2xl md:text-3xl font-black text-white">
                    إدارة المستخدمين والصلاحيات
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    {{ $isAdmin ? 'البحث عن المستخدمين، تعديل الأدوار، والتحكم في صلاحيات الوصول.' : 'عرض حسابك وتغيير كلمة المرور الخاصة بك.' }}
                </p>
            </div>

            <div class="bg-blue-600 rounded-2xl px-6 py-4 text-white">
                <p class="text-xs font-bold text-blue-100 mb-1">
                    إجمالي الكادر
                </p>

                <h3 class="text-2xl font-black leading-none">
                    {{ $users->total() }}
                </h3>
            </div>

        </div>
    </div>

    @if($isAdmin)
        {{-- Search --}}
        <div class="bg-slate-950 border border-slate-800 rounded-3xl p-4 md:p-5">
            <div class="relative">
                <input wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="ابحث بالاسم، البريد الإلكتروني، أو الدور..."
                    class="w-full bg-slate-900 border border-slate-800 rounded-2xl pr-12 pl-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">

                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2.2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    @endif

    {{-- Success Message --}}
    @if (session()->has('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl px-5 py-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl px-5 py-4 font-bold">
            {{ session('error') }}
        </div>
    @endif

    {{-- Users Table --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">

        <div class="p-6 md:p-8 border-b border-slate-800">
            <h3 class="text-xl font-black text-white">
                قائمة المستخدمين
            </h3>

            <p class="text-sm text-slate-400 mt-1">
                تعديل الأدوار وإدارة حسابات النظام.
            </p>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-900 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4 text-xs font-black text-slate-400">
                            المستخدم
                        </th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">
                            الدور الحالي
                        </th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-center">
                            تغيير الدور
                        </th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 text-left">
                            التحكم
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse($users as $user)
                        @php
                            $badgeStyle = match($user->role) {
                                'admin' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                'doctor' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                'receptionist' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                default => 'bg-slate-500/10 text-slate-400 border-slate-500/20'
                            };

                            $roleLabel = match($user->role) {
                                'admin' => 'مدير النظام',
                                'doctor' => 'دكتور',
                                'receptionist' => 'استقبال',
                                default => 'مستخدم عام'
                            };
                        @endphp

                        <tr wire:key="user-{{ $user->id }}" class="hover:bg-white/[0.03] transition">

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>

                                    <div>
                                        <p class="font-black text-white">
                                            {{ $user->name }}
                                        </p>

                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1 rounded-xl text-xs font-black border {{ $badgeStyle }}">
                                    {{ $roleLabel }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-center">
                                @if($isAdmin && $user->id !== auth()->id())
                                    <select wire:change="updateRole({{ $user->id }}, $event.target.value)"
                                        class="w-44 bg-slate-900 border border-slate-800 rounded-2xl px-4 py-2.5 text-xs font-black text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>مستخدم عام</option>
                                        <option value="receptionist" {{ $user->role == 'receptionist' ? 'selected' : '' }}>استقبال</option>
                                        <option value="doctor" {{ $user->role == 'doctor' ? 'selected' : '' }}>دكتور</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>مدير نظام</option>
                                    </select>
                                @else
                                    <span class="text-xs font-bold text-slate-500">غير متاح</span>
                                @endif
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="editUser({{ $user->id }})"
                                        class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                        تعديل
                                    </button>

                                    @if($isAdmin && $user->id !== auth()->id())
                                        <button wire:click="deleteUser({{ $user->id }})"
                                            wire:confirm="هل أنت متأكد من حذف هذا المستخدم نهائياً؟"
                                            class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                            حذف
                                        </button>
                                    @else
                                        <span class="text-xs font-bold text-slate-500">حسابك</span>
                                    @endif
                                </div>
                            </td>

                        </tr>

                        @if($editingUserId === $user->id)
                            <tr wire:key="edit-user-{{ $user->id }}" class="bg-slate-900/50">
                                <td colspan="4" class="px-6 py-6">
                                    <form wire:submit.prevent="saveUser({{ $user->id }})" class="grid grid-cols-1 lg:grid-cols-12 gap-4 rounded-2xl border border-blue-500/20 bg-slate-950 p-5">
                                        <div class="lg:col-span-3 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">الاسم</label>
                                            <input type="text" wire:model.defer="names.{{ $user->id }}" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none @error('names.' . $user->id) border-rose-500 @enderror">
                                            @error('names.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="lg:col-span-3 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">البريد الإلكتروني</label>
                                            <input type="email" wire:model.defer="emails.{{ $user->id }}" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none @error('emails.' . $user->id) border-rose-500 @enderror">
                                            @error('emails.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="lg:col-span-2 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">كلمة مرور جديدة</label>
                                            <input type="password" wire:model.defer="passwords.{{ $user->id }}" placeholder="اختياري" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none @error('passwords.' . $user->id) border-rose-500 @enderror">
                                            @error('passwords.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="lg:col-span-2 space-y-2">
                                            <label class="text-xs font-bold text-slate-400">تأكيد كلمة المرور</label>
                                            <input type="password" wire:model.defer="passwordConfirmations.{{ $user->id }}" placeholder="اختياري" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
                                        </div>

                                        <div class="lg:col-span-2 flex items-end gap-2">
                                            <button type="button" wire:click="cancelEdit" class="flex-1 px-4 py-3 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold transition">إلغاء</button>
                                            <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">حفظ</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-slate-400 font-bold">
                                    لا توجد بيانات مطابقة للبحث
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-800">
            @forelse($users as $user)
                @php
                    $badgeStyle = match($user->role) {
                        'admin' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                        'doctor' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        'receptionist' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                        default => 'bg-slate-500/10 text-slate-400 border-slate-500/20'
                    };

                    $roleLabel = match($user->role) {
                        'admin' => 'مدير النظام',
                        'doctor' => 'دكتور',
                        'receptionist' => 'استقبال',
                        default => 'مستخدم عام'
                    };
                @endphp

                <div wire:key="mobile-user-{{ $user->id }}" class="p-5 space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-black">
                            {{ mb_substr($user->name, 0, 1) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-black text-white truncate">
                                {{ $user->name }}
                            </h3>

                            <p class="text-xs text-slate-500 mt-1 truncate">
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="editUser({{ $user->id }})"
                        class="w-full px-4 py-3 rounded-2xl bg-blue-500/10 text-blue-400 text-sm font-black">
                        تعديل
                    </button>

                    @if($editingUserId === $user->id)
                        <form wire:submit.prevent="saveUser({{ $user->id }})" class="grid grid-cols-1 gap-3 rounded-2xl border border-blue-500/20 bg-slate-900/70 p-4">
                            <input type="text" wire:model.defer="names.{{ $user->id }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none @error('names.' . $user->id) border-rose-500 @enderror">
                            @error('names.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror

                            <input type="email" wire:model.defer="emails.{{ $user->id }}" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none @error('emails.' . $user->id) border-rose-500 @enderror">
                            @error('emails.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror

                            <input type="password" wire:model.defer="passwords.{{ $user->id }}" placeholder="كلمة مرور جديدة - اختياري" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none @error('passwords.' . $user->id) border-rose-500 @enderror">
                            @error('passwords.' . $user->id) <p class="text-rose-400 text-xs font-bold">{{ $message }}</p> @enderror

                            <input type="password" wire:model.defer="passwordConfirmations.{{ $user->id }}" placeholder="تأكيد كلمة المرور" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">

                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" wire:click="cancelEdit" class="px-4 py-3 rounded-xl bg-slate-800 text-slate-300 font-bold">إلغاء</button>
                                <button type="submit" class="px-4 py-3 rounded-xl bg-blue-600 text-white font-black">حفظ</button>
                            </div>
                        </form>
                    @endif

                    <div class="flex items-center justify-between bg-slate-900 border border-slate-800 rounded-2xl p-4">
                        <span class="text-xs text-slate-500 font-bold">
                            الدور الحالي
                        </span>

                        <span class="inline-flex px-3 py-1 rounded-xl text-xs font-black border {{ $badgeStyle }}">
                            {{ $roleLabel }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs text-slate-500 font-bold">
                            تغيير الدور
                        </label>

                        @if($isAdmin && $user->id !== auth()->id())
                            <select wire:change="updateRole({{ $user->id }}, $event.target.value)"
                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-sm font-black text-slate-300 focus:border-blue-500 focus:ring-0 outline-none">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>مستخدم عام</option>
                                <option value="receptionist" {{ $user->role == 'receptionist' ? 'selected' : '' }}>استقبال</option>
                                <option value="doctor" {{ $user->role == 'doctor' ? 'selected' : '' }}>دكتور</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>مدير نظام</option>
                            </select>
                        @else
                            <div class="bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-sm font-bold text-slate-500">
                                غير متاح
                            </div>
                        @endif
                    </div>

                    @if($isAdmin && $user->id !== auth()->id())
                        <button wire:click="deleteUser({{ $user->id }})"
                            wire:confirm="هل أنت متأكد من حذف هذا المستخدم نهائياً؟"
                            class="w-full px-4 py-3 rounded-2xl bg-rose-500/10 text-rose-400 text-sm font-black">
                            حذف المستخدم
                        </button>
                    @endif

                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="text-slate-400 font-bold">
                        لا توجد بيانات مطابقة للبحث
                    </p>
                </div>
            @endforelse
        </div>

        <div class="p-5 md:p-6 border-t border-slate-800 bg-slate-900/60">
            {{ $users->links() }}
        </div>

    </div>

</div>
