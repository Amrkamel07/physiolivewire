<div class="min-h-screen bg-[#020617] px-4 py-6 md:px-10 md:py-10" dir="rtl">
    <style>
        .sheet-preview {
            background: linear-gradient(180deg, #ffffff 0%, #fbfbf8 100%);
            color: #111827;
            border: 5px double #111827;
            box-shadow: 0 28px 80px rgba(0, 0, 0, .35);
        }

        .sheet-header-preview {
            display: grid;
            grid-template-columns: 1fr .9fr 1fr;
            gap: 24px;
            align-items: start;
            border-bottom: 1.5px solid #111827;
            padding: 18px 20px 16px;
        }

        .sheet-doctor {
            text-align: center;
            font-weight: 800;
            line-height: 1.55;
            font-size: 15px;
        }

        .sheet-section {
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 16px;
            padding: 16px;
            break-inside: avoid;
        }

        .sheet-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 14px;
        }

        .sheet-section-title::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #111827;
        }

        .sheet-item-control {
            min-width: 0;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            border-radius: 14px;
            padding: 10px 12px;
        }

        .sheet-inline-option {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding-bottom: 1px;
            border-bottom: 1px solid #111827;
            white-space: nowrap;
        }

        .sheet-field {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #111827;
            border-radius: 12px;
            padding: 8px 10px;
            font-size: 13px;
            font-weight: 800;
            outline: none;
            min-width: 130px;
        }

        .sheet-field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .14);
        }
    </style>

    <div class="max-w-[1600px] mx-auto space-y-8">
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">
            <div>
                <p class="text-blue-400 font-black text-xs uppercase tracking-[.25em]">Clinical Sheet Builder</p>
                <h1 class="text-3xl md:text-4xl font-black text-slate-100 mt-2">{{ $sheetModel ? 'تعديل شيت علاجي' : 'إضافة شيت علاجي جديد' }}</h1>
                <p class="text-slate-500 font-bold mt-2">{{ $patient->name }} <span dir="ltr">- {{ $patient->phone }}</span></p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('patients.sheets.index', $patient) }}" class="px-6 py-4 bg-slate-800 text-white rounded-2xl font-black hover:bg-slate-700 transition">رجوع</a>
                <a href="{{ route('patients.profile', $patient) }}" class="px-6 py-4 bg-emerald-600 text-white rounded-2xl font-black hover:bg-emerald-500 transition">الملف</a>
                @if($sheetModel)
                    <a href="{{ route('patients.sheets.print', [$patient, $sheetModel]) }}" target="_blank" class="px-6 py-4 bg-emerald-600 text-white rounded-2xl font-black hover:bg-emerald-500 transition">طباعة</a>
                @endif
                <button wire:click="save" class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black shadow-xl shadow-blue-600/20 hover:bg-blue-500 active:scale-95 transition">حفظ الشيت</button>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
            <aside class="xl:col-span-4 space-y-5">
                <div class="custom-dark-card rounded-[2rem] border border-white/10 p-6 shadow-2xl sticky top-6">
                    <label class="block text-slate-300 font-black mb-4">نوع الشيت</label>

                    <div class="grid gap-3">
                        @foreach($sheetTypes as $key => $name)
                            <button type="button" wire:click="$set('sheetType', '{{ $key }}')" class="text-right rounded-2xl border px-5 py-4 transition-all {{ $sheetType === $key ? 'bg-blue-600 border-blue-400 text-white shadow-lg shadow-blue-600/20' : 'bg-slate-950/70 border-white/10 text-slate-400 hover:text-white hover:border-blue-500/50' }}">
                                <span class="block font-black">{{ $name }}</span>
                                <span class="block text-[10px] font-bold opacity-70 mt-1">قالب قابل للحفظ والطباعة</span>
                            </button>
                        @endforeach
                    </div>

                    <select wire:model.live="sheetType" class="mt-4 w-full bg-slate-900 text-white border border-white/10 rounded-2xl p-4 font-black outline-none focus:ring-4 focus:ring-blue-600/20">
                        @foreach($sheetTypes as $key => $name)
                            <option value="{{ $key }}">{{ $name }}</option>
                        @endforeach
                    </select>

                    <div class="mt-6 p-5 rounded-2xl bg-blue-600/10 border border-blue-500/20">
                        <p class="text-blue-300 font-black text-sm">طريقة الاستخدام</p>
                        <p class="text-slate-400 text-sm font-bold mt-2 leading-7">اختار العناصر المطلوبة، واكتب الملاحظات داخل الحقول. اللون يظهر فقط للعناصر المحددة: SLR وTheraBand 3D وSupine وStanding وSitting وUpward.</p>
                    </div>

                    <div class="mt-6 p-5 rounded-2xl bg-white/[0.03] border border-white/10">
                        <p class="text-slate-300 font-black text-sm mb-3">ألوان العلاج</p>
                        <div class="grid grid-cols-2 gap-2 text-xs font-black text-slate-400">
                            @foreach($colors as $colorKey => $colorName)
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full border border-white/20 {{ $colorKey === 'red' ? 'bg-red-500' : '' }} {{ $colorKey === 'green' ? 'bg-emerald-500' : '' }} {{ $colorKey === 'black' ? 'bg-black' : '' }} {{ $colorKey === 'grey' ? 'bg-slate-500' : '' }} {{ $colorKey === 'pink' ? 'bg-pink-500' : '' }} {{ $colorKey === 'yellow' ? 'bg-yellow-400' : '' }}"></span>
                                    {{ $colorName }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-slate-300 font-black mb-3">ملاحظات إضافية</label>
                        <textarea wire:model="notes" rows="5" class="w-full bg-slate-900 text-white border border-white/10 rounded-2xl p-4 font-bold outline-none focus:ring-4 focus:ring-blue-600/20" placeholder="ملاحظات الطبيب العامة..."></textarea>
                    </div>
                </div>
            </aside>

            <main class="xl:col-span-8">
                <div class="custom-dark-card rounded-[2.5rem] border border-white/10 p-3 md:p-6 shadow-2xl" dir="ltr">
                    <div class="sheet-preview rounded-[1.5rem] p-5 md:p-8">
                        <div class="sheet-header-preview">
                            <div class="sheet-doctor font-serif">
                                <div>Dr.</div>
                                <div>Mohamed Habeeb</div>
                                <div>MSc. Physical therapy</div>
                                <div>Cairo University</div>
                            </div>

                            <div class="text-center">
                                <img src="{{ asset('images/logo.png') }}" alt="Habeeb logo" class="w-28 h-20 object-contain mx-auto mb-1">
                                <div class="font-black text-2xl leading-none">HABEEB</div>
                                <div class="text-sm font-bold mt-1">Physical Therapy Center</div>
                            </div>

                            <div class="sheet-doctor" dir="rtl">
                                <div>دكتور محمد حبيب</div>
                                <div>أخصائي العلاج الطبيعي لحالات العظام</div>
                                <div>ماجستير العلاج الطبيعي</div>
                                <div>جامعة القاهرة</div>
                            </div>
                        </div>

                        <div class="flex justify-center my-6">
                            <h2 class="inline-flex px-5 py-1 bg-slate-200 text-2xl font-black underline font-serif">{{ $sheets[$sheetType]['title'] }}</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-7 text-lg font-black">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">• Phone: {{ $patient->phone }}</div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">• Patient name: {{ $patient->name }}</div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">• Diagnosis: {{ $patient->medical_condition ?? '................................' }}</div>
                        </div>

                        <div class="space-y-4">
                            @foreach($sheets[$sheetType]['sections'] as $sectionKey => $section)
                                <section class="sheet-section">
                                    @if($section['title'])
                                        <div class="sheet-section-title">{{ $section['title'] }}</div>
                                    @endif

                                    <div class="grid gap-3" style="grid-template-columns: repeat({{ $section['columns'] }}, minmax(0, 1fr));">
                                        @foreach($section['items'] as $itemKey => $item)
                                            @php
                                                if ($item['inline_child'] ?? false) {
                                                    continue;
                                                }

                                                $needsColor = $item['color_required'] ?? false;
                                                $isChoice = ($item['type'] ?? null) === 'choice';
                                                $isText = ($item['type'] ?? null) === 'text';
                                                $isMultiText = ($item['type'] ?? null) === 'multi_text';
                                                $wide = !empty($item['inline_group']) || $isText || $isMultiText || $isChoice;
                                            @endphp

                                            <div class="sheet-item-control flex flex-wrap items-center gap-2 {{ $wide ? 'col-span-full' : '' }}">
                                                @if($isChoice)
                                                    <span class="font-black">{{ $item['label'] }}:</span>
                                                    <select wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.value" class="sheet-field">
                                                        <option value="">Choose</option>
                                                        @foreach($item['options'] as $optionKey => $optionLabel)
                                                            <option value="{{ $optionKey }}">{{ $optionLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                @elseif($isText)
                                                    @if(!($item['no_box'] ?? false))
                                                        <input type="checkbox" wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.checked" class="w-5 h-5 rounded border-slate-500 text-blue-600 focus:ring-blue-500">
                                                    @endif
                                                    <span class="font-black">{{ $item['label'] }}:</span>
                                                    <input type="text" wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.text" placeholder="{{ $item['placeholder'] ?? 'Write note' }}" class="sheet-field flex-1">
                                                @elseif($isMultiText)
                                                    @if(!($item['no_box'] ?? false))
                                                        <input type="checkbox" wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.checked" class="w-5 h-5 rounded border-slate-500 text-blue-600 focus:ring-blue-500">
                                                    @endif
                                                    <span class="font-black">{{ $item['label'] }}</span>
                                                    @foreach($item['fields'] as $fieldKey => $fieldLabel)
                                                        <input type="text" wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.values.{{ $fieldKey }}" placeholder="{{ $fieldLabel }}" class="sheet-field w-28">
                                                        <span class="text-sm font-black text-slate-600">{{ $fieldLabel }}</span>
                                                    @endforeach
                                                @elseif(!($item['no_box'] ?? false))
                                                    <input type="checkbox" wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.checked" class="w-5 h-5 rounded border-slate-500 text-blue-600 focus:ring-blue-500">
                                                    <span class="font-black {{ ($item['small'] ?? false) ? 'text-sm' : '' }}">{{ $item['label'] }}</span>
                                                @else
                                                    <span class="font-black {{ ($item['small'] ?? false) ? 'text-sm' : '' }}">{{ $item['label'] }}</span>
                                                @endif

                                                @if($needsColor)
                                                    <select wire:model.live="items.{{ $sectionKey }}.{{ $itemKey }}.color" class="sheet-field w-28">
                                                        @foreach($colors as $colorKey => $colorName)
                                                            <option value="{{ $colorKey }}">{{ $colorName }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif

                                                @if(!empty($item['inline_group']))
                                                    <div class="flex flex-wrap items-center gap-3">
                                                        @foreach($item['inline_group'] as $childKey)
                                                            @php $child = $section['items'][$childKey]; @endphp
                                                            <label class="sheet-inline-option">
                                                                <input type="checkbox" wire:model.live="items.{{ $sectionKey }}.{{ $childKey }}.checked" class="w-4 h-4 rounded border-slate-500 text-blue-600 focus:ring-blue-500">
                                                                <span class="font-black {{ ($child['small'] ?? false) ? 'text-sm' : '' }}">{{ $child['label'] }}</span>
                                                            </label>

                                                            @if(($child['type'] ?? null) === 'text')
                                                                <input type="text" wire:model.live="items.{{ $sectionKey }}.{{ $childKey }}.text" placeholder="{{ $child['placeholder'] ?? 'Write note' }}" class="sheet-field w-36">
                                                            @endif

                                                            @if($child['color_required'] ?? false)
                                                                <select wire:model.live="items.{{ $sectionKey }}.{{ $childKey }}.color" class="sheet-field w-28">
                                                                    @foreach($colors as $colorKey => $colorName)
                                                                        <option value="{{ $colorKey }}">{{ $colorName }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
