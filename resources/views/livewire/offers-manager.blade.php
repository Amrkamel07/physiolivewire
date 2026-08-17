<div class="p-4 md:p-8 space-y-6 text-right" dir="rtl">

    {{-- Header --}}
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <p class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-2">
                    Offers & Promotions
                </p>

                <h2 class="text-2xl md:text-3xl font-black text-white">
                    إدارة الحملات والعروض
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    إنشاء وتعديل العروض الترويجية المعروضة للعملاء.
                </p>
            </div>

            <button wire:click="$toggle('showForm')"
                class="w-full md:w-auto px-6 py-3 rounded-2xl font-black transition
                {{ $showForm ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-blue-600 hover:bg-blue-500 text-white' }}">
                {{ $showForm ? 'إلغاء العرض' : 'إضافة عرض جديد' }}
            </button>

        </div>
    </div>

    {{-- Form --}}
    @if($showForm)
        <div class="bg-slate-950 border border-blue-500/20 rounded-3xl p-6 md:p-8 shadow-xl">

            <div class="mb-6">
                <h3 class="text-xl font-black text-white">
                    {{ isset($offerId) && $offerId ? 'تعديل العرض' : 'إضافة عرض جديد' }}
                </h3>
                <p class="text-sm text-slate-400 mt-1">
                    أضف صورة العرض، العنوان، الوصف، والسعر قبل وبعد الخصم.
                </p>
            </div>

            <form wire:submit.prevent="store" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Image Upload --}}
                <div class="lg:col-span-4 space-y-2">
                    <label class="text-xs font-bold text-slate-400">
                        صورة العرض
                    </label>

                    <div class="relative aspect-video lg:aspect-square bg-slate-900 border-2 border-dashed border-slate-700 rounded-3xl overflow-hidden flex items-center justify-center hover:border-blue-500/50 transition">
                        <input type="file"
                            wire:model="image"
                            class="absolute inset-0 opacity-0 cursor-pointer z-20">

                        @if ($image)
                            <img src="{{ is_string($image) ? asset('storage/'.$image) : $image->temporaryUrl() }}"
                                class="w-full h-full object-cover">

                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                <span class="text-white text-xs font-black">
                                    تغيير الصورة
                                </span>
                            </div>
                        @else
                            <div class="text-center px-6">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M4 16l4-4a3 3 0 014 0l4 4m-2-2l1-1a3 3 0 014 0l1 1M4 6h16M4 6v12a2 2 0 002 2h12a2 2 0 002-2V6M4 6l2-2h12l2 2" />
                                    </svg>
                                </div>

                                <p class="text-sm font-black text-white">
                                    ارفع صورة العرض
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    PNG أو JPG
                                </p>
                            </div>
                        @endif
                    </div>

                    @error('image')
                        <p class="text-rose-400 text-xs font-bold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Inputs --}}
                <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">
                            العنوان بالعربية
                        </label>

                        <input type="text"
                            wire:model="title_ar"
                            placeholder="مثال: باقة العناية الفائقة"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">
                            English Title
                        </label>

                        <input type="text"
                            wire:model="title_en"
                            dir="ltr"
                            placeholder="e.g. Premium Care Package"
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none">
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="text-xs font-bold text-slate-400">
                            الوصف
                        </label>

                        <textarea wire:model="description_ar"
                            rows="4"
                            placeholder="اكتب تفاصيل العرض..."
                            class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-4 py-3 text-white placeholder-slate-500 focus:border-blue-500 focus:ring-0 outline-none"></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400">
                            السعر الأصلي
                        </label>

                        <div class="relative">
                            <input type="number"
                                wire:model="price"
                                placeholder="0"
                                class="w-full bg-slate-900 border border-slate-800 rounded-2xl pr-4 pl-14 py-3 text-white focus:border-blue-500 focus:ring-0 outline-none">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs text-slate-500 font-black">
                                EGP
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-emerald-400">
                            سعر العرض
                        </label>

                        <div class="relative">
                            <input type="number"
                                wire:model="discount_price"
                                placeholder="0"
                                class="w-full bg-emerald-500/5 border border-emerald-500/20 rounded-2xl pr-4 pl-14 py-3 text-emerald-400 font-black focus:border-emerald-500 focus:ring-0 outline-none">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs text-emerald-500 font-black">
                                EGP
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="lg:col-span-12 flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-800">
                    <button type="button"
                        wire:click="$set('showForm', false)"
                        class="px-6 py-3 rounded-2xl bg-slate-900 text-slate-300 hover:text-white font-bold transition">
                        إلغاء
                    </button>

                    <button type="submit"
                        class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-black transition">
                        حفظ العرض
                    </button>
                </div>

            </form>
        </div>
    @endif

    {{-- Offers Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

        @forelse($offers as $offer)
            @php
                $percent = ($offer->price > 0 && $offer->price > $offer->discount_price)
                    ? round((($offer->price - $offer->discount_price) / $offer->price) * 100)
                    : null;
            @endphp

            <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl flex flex-col">

                {{-- Image --}}
                <div class="relative h-52 bg-slate-900 overflow-hidden">
                    <img src="{{ asset('storage/'.$offer->image) }}"
                        class="w-full h-full object-cover">

                    @if($percent)
                        <span class="absolute top-4 right-4 bg-emerald-500 text-slate-950 px-3 py-1 rounded-xl text-xs font-black">
                            خصم {{ $percent }}%
                        </span>
                    @endif
                </div>

                {{-- Content --}}
                <div class="p-5 flex-1 flex flex-col">

                    <h3 class="text-lg font-black text-white leading-tight">
                        {{ $offer->title_ar }}
                    </h3>

                    @if($offer->title_en)
                        <p class="text-xs text-blue-400 font-bold mt-1" dir="ltr">
                            {{ $offer->title_en }}
                        </p>
                    @endif

                    <p class="text-sm text-slate-400 leading-6 mt-3 line-clamp-2">
                        {{ $offer->description_ar }}
                    </p>

                    <div class="mt-5 pt-5 border-t border-slate-800 flex items-end justify-between gap-4">

                        <div>
                            @if($offer->price)
                                <p class="text-xs text-slate-500 line-through font-bold">
                                    {{ number_format($offer->price) }} EGP
                                </p>
                            @endif

                            <p class="text-2xl font-black text-emerald-400">
                                {{ number_format($offer->discount_price) }}
                                <span class="text-xs text-emerald-500">EGP</span>
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <button wire:click="edit({{ $offer->id }})"
                                class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 hover:bg-blue-600 hover:text-white text-xs font-black transition">
                                تعديل
                            </button>

                            <button wire:click="delete({{ $offer->id }})"
                                wire:confirm="هل أنت متأكد من حذف هذا العرض؟"
                                class="px-4 py-2 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-600 hover:text-white text-xs font-black transition">
                                حذف
                            </button>
                        </div>

                    </div>

                </div>
            </div>

        @empty
            <div class="col-span-full bg-slate-950 border border-dashed border-slate-700 rounded-3xl p-10 text-center">
                <p class="text-lg font-black text-white">
                    لا توجد عروض حالياً
                </p>

                <p class="text-sm text-slate-500 mt-2">
                    يمكنك إضافة أول عرض ترويجي من زر إضافة عرض جديد.
                </p>
            </div>
        @endforelse

    </div>

    {{-- Pagination --}}
    @if($offers->hasPages())
        <div class="p-5 md:p-6 flex justify-center">
            {{ $offers->links() }}
        </div>
    @endif

</div>