@php
    $templates = \App\Livewire\PatientSheetForm::templates();
    $template = $templates[$sheet->sheet_type] ?? $templates['lumbar'];
    $items = $sheet->items ?? [];
    $colorNames = ['red'=>'Red','green'=>'Green','black'=>'Black','grey'=>'Grey','pink'=>'Pink','yellow'=>'Yellow'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $template['title'] }} - {{ $patient->name }}</title>
<style>
@page{size:A4;margin:4mm}
*{box-sizing:border-box}
html,body{min-height:100%;margin:0}
body{background:#e5e7eb;font-family:Arial,Helvetica,sans-serif;color:#111}
.actions{width:210mm;margin:14px auto;display:flex;justify-content:center;gap:10px}
.actions button,.actions a{border:0;padding:12px 24px;border-radius:12px;background:#111827;color:#fff;text-decoration:none;font-weight:900;cursor:pointer}
.actions button{background:#059669}
.page{width:202mm;height:289mm;min-height:289mm;margin:0 auto 20px;background:#fff;padding:8mm 8mm;border:4px double #111;box-shadow:0 12px 40px rgba(15,23,42,.18);print-color-adjust:exact;-webkit-print-color-adjust:exact;display:flex;flex-direction:column}
.header{display:grid;grid-template-columns:1fr .85fr 1fr;align-items:start;border-bottom:1.4px solid #111;padding:4mm 6mm 3mm;margin-bottom:3mm}
.left-head,.right-head{text-align:center;font-family:Georgia,serif;font-size:14.5px;line-height:1.45;font-weight:700}
.right-head{direction:rtl;font-family:Arial,sans-serif;font-size:14px}
.logo{text-align:center;line-height:1.05}
.logo-img{display:block;width:29mm;height:18mm;object-fit:contain;margin:0 auto 1mm}
.logo-icon{font-size:52px;font-weight:900;line-height:.75}
.logo-main{font-size:18px;font-weight:900}
.logo-sub{font-size:12px}
.title{display:table;margin:0 auto 5mm;padding:1px 8px;background:#e5e5e5;text-align:center;font-family:Georgia,serif;font-size:20px;font-weight:900;text-decoration:underline}
.patient-info{display:grid;grid-template-columns:.65fr 1fr 1fr;gap:4mm;font-size:16px;font-weight:900;line-height:1.35;margin-bottom:5mm}
.patient-info div{border:1px solid #d1d5db;background:#f9fafb;border-radius:5px;padding:2.2mm 3mm}
.sheet-body{flex:1;display:flex;flex-direction:column}
.sections{flex:1;display:block}
.section{margin-bottom:3mm;break-inside:avoid;page-break-inside:avoid}
.section-title{display:flex;align-items:center;gap:2mm;font-size:17px;font-weight:900;margin-bottom:1.8mm;border-bottom:1px solid #111;padding-bottom:1mm}
.section-title::before{content:"";width:2.5mm;height:2.5mm;background:#111;border-radius:50%;display:inline-block}
.items{padding-left:4mm;display:grid;column-gap:4.5mm;row-gap:1.8mm;align-items:start}
.cols-1{grid-template-columns:1fr}
.cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
.cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}
.cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}
.item{display:flex;align-items:flex-start;gap:3px;font-size:13.8px;line-height:1.12;min-height:5mm;white-space:normal;overflow-wrap:normal}
.item.small{font-size:12.8px}
.item.long{grid-column:span 2}
.cols-1 .item.long{grid-column:auto}
.inline-parent{grid-column:1 / -1;display:grid;grid-template-columns:max-content 1fr;gap:3mm 5mm;align-items:center}
.inline-main{display:inline-flex;align-items:center;gap:3px;white-space:nowrap;font-weight:900}
.inline-options{display:flex;flex-wrap:wrap;align-items:center;gap:2.5mm 5mm;min-width:0}
.inline-option{display:inline-flex;align-items:center;gap:3px;text-decoration:underline;text-underline-offset:2px;white-space:nowrap}
.inline-note{display:inline-block;min-width:24mm;border-bottom:1px dotted #111;text-decoration:none!important;white-space:nowrap}
.box{width:13px;height:13px;border:1.5px solid #111;display:inline-flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;line-height:1;flex:0 0 13px;margin-top:1px}
.color-text{font-size:11px;font-weight:900;border-bottom:1px solid #111;margin-left:3px;white-space:nowrap}
.notes{font-size:16px;font-weight:900;margin-top:auto;border-top:1px solid #d1d5db;padding-top:2mm}
.template-cervical_shoulder .section{margin-bottom:5mm}
.template-lumbar .section{margin-bottom:3.5mm}
.template-knee .section{margin-bottom:2.6mm}
@media print{
    html,body{width:210mm;min-height:297mm;background:#fff!important;overflow:visible!important}
    .actions{display:none!important}
    .page{display:flex!important;visibility:visible!important;width:202mm;height:289mm;min-height:289mm;margin:0!important;padding:8mm!important;border:4px double #111!important;box-shadow:none!important;background:#fff!important;overflow:visible!important}
    .header,.section,.items,.item{visibility:visible!important}
}
</style>
<script>
    function keepSheetVisible() {
        document.documentElement.classList.remove('is-printing');
        document.body.style.visibility = 'visible';
        const page = document.querySelector('.page');
        if (page) {
            page.style.visibility = 'visible';
            page.style.display = 'flex';
            page.style.opacity = '1';
        }
    }

    window.addEventListener('beforeprint', () => {
        document.documentElement.classList.add('is-printing');
        keepSheetVisible();
    });

    window.addEventListener('afterprint', keepSheetVisible);
    window.addEventListener('focus', keepSheetVisible);
    window.addEventListener('pageshow', keepSheetVisible);

    function printSheet() {
        keepSheetVisible();
        requestAnimationFrame(() => {
            window.print();
            setTimeout(keepSheetVisible, 250);
            setTimeout(keepSheetVisible, 1200);
            setTimeout(keepSheetVisible, 4500);
        });
    }
</script>
</head>
<body>
<div class="actions"><button type="button" onclick="printSheet()">Print</button><a href="{{ route('patients.sheets.index', $patient) }}">Back</a></div>
<div class="page template-{{ $sheet->sheet_type }}">
    <div class="header">
        <div class="left-head"><div>Dr.</div><div>Mohamed Habeeb</div><div>MSc. Physical therapy</div><div>Cairo University</div></div>
        <div class="logo">
            <img class="logo-img" src="{{ asset('images/logo.png') }}" alt="Habeeb logo">
            <div class="logo-main">HABEEB</div>
            <div class="logo-sub">Physical Therapy Center</div>
        </div>
        <div class="right-head"><div>دكتور محمد حبيب</div><div>أخصائي العلاج الطبيعي لحالات العظام</div><div>ماجستير العلاج الطبيعي</div><div>جامعة القاهرة</div></div>
    </div>
    <div class="sheet-body">
        <div class="title">{{ $template['title'] }}</div>
        <div class="patient-info">
            <div>• Phone: {{ $patient->phone }}</div>
            <div>• Patient name: {{ $patient->name }}</div>
            <div>• Diagnosis: {{ $patient->medical_condition ?? '................................' }}</div>
        </div>

        <div class="sections">
            @foreach($template['sections'] as $sectionKey => $section)
                <div class="section">
                    @if($section['title'])<div class="section-title">• {{ $section['title'] }}</div>@endif
                    <div class="items cols-{{ $section['columns'] }}">
                @foreach($section['items'] as $itemKey => $item)
                    @php
                        if ($item['inline_child'] ?? false) {
                            continue;
                        }

                        $checked = $items[$sectionKey][$itemKey]['checked'] ?? false;
                        $value = $items[$sectionKey][$itemKey]['value'] ?? '';
                        $text = $items[$sectionKey][$itemKey]['text'] ?? '';
                        $values = $items[$sectionKey][$itemKey]['values'] ?? [];
                        $color = $items[$sectionKey][$itemKey]['color'] ?? 'black';
                        $colorLabel = $colorNames[$color] ?? ucfirst($color);
                        $showColor = ($item['color_required'] ?? false) && $color !== '';
                        $isChoice = ($item['type'] ?? null) === 'choice';
                        $isText = ($item['type'] ?? null) === 'text';
                        $isMultiText = ($item['type'] ?? null) === 'multi_text';
                        $displayLabel = $item['label'];
                        $isLong = strlen($displayLabel) > 18 || $isText || $isMultiText || $isChoice;
                    @endphp
                    @if(!empty($item['inline_group']))
                        <div class="item inline-parent">
                            <span class="inline-main">
                                @if(!($item['no_box'] ?? false))
                                    <span class="box">@if($checked)✓@endif</span>
                                @endif
                                <span>{{ $item['label'] }}</span>
                                @if($isText)
                                    <span class="inline-note">{{ $text !== '' ? $text : '' }}</span>
                                @endif
                            </span>

                            <span class="inline-options">
                                @foreach($item['inline_group'] as $childKey)
                                    @php
                                        $child = $section['items'][$childKey];
                                        $childChecked = $items[$sectionKey][$childKey]['checked'] ?? false;
                                        $childText = $items[$sectionKey][$childKey]['text'] ?? '';
                                        $childColor = $items[$sectionKey][$childKey]['color'] ?? 'black';
                                        $childColorLabel = $colorNames[$childColor] ?? ucfirst($childColor);
                                        $showChildColor = ($child['color_required'] ?? false) && $childColor !== '';
                                    @endphp
                                    <span class="inline-option {{ ($child['small'] ?? false) ? 'small' : '' }}">
                                        <span class="box">@if($childChecked)✓@endif</span>
                                        <span>{{ $child['label'] }}</span>
                                        @if(($child['type'] ?? null) === 'text')
                                            <span class="inline-note">{{ $childText !== '' ? $childText : '' }}</span>
                                        @endif
                                        @if($showChildColor)<span class="color-text">{{ $childColorLabel }}</span>@endif
                                    </span>
                                @endforeach
                            </span>
                        </div>
                    @else
                        <div class="item {{ ($item['small'] ?? false) ? 'small' : '' }} {{ $isLong ? 'long' : '' }}">
                            @if($isChoice)
                                <span>{{ $item['label'] }}: {{ $item['options'][$value] ?? '........................' }}</span>
                            @elseif($isText)
                                @if(!($item['no_box'] ?? false))
                                    <span class="box">@if($checked)✓@endif</span>
                                @endif
                                <span>{{ $item['label'] }}: {{ $text !== '' ? $text : '........................' }}</span>
                                @if($showColor)<span class="color-text">{{ $colorLabel }}</span>@endif
                            @elseif($isMultiText)
                                @if(!($item['no_box'] ?? false))
                                    <span class="box">@if($checked)✓@endif</span>
                                @endif
                                <span>{{ $item['label'] }}</span>
                                @foreach($item['fields'] as $fieldKey => $fieldLabel)
                                    <span>{{ $values[$fieldKey] ?? '......' }} {{ $fieldLabel }}</span>
                                @endforeach
                                @if($showColor)<span class="color-text">{{ $colorLabel }}</span>@endif
                            @elseif(!($item['no_box'] ?? false))
                                <span class="box">@if($checked)✓@endif</span>
                                <span>{{ $item['label'] }}</span>
                                @if($showColor)<span class="color-text">{{ $colorLabel }}</span>@endif
                            @else
                                <span>{{ $item['label'] }}</span>
                            @endif
                        </div>
                    @endif
                @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @if($sheet->notes)<div class="notes">• Notes: {{ $sheet->notes }}</div>@endif
    </div>
</div>
</body>
</html>
