<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Discharge Sheet - {{ $patient->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e5e7eb;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .actions {
            width: 210mm;
            max-width: calc(100vw - 24px);
            margin: 16px auto;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .actions a,
        .actions button {
            border: 0;
            border-radius: 10px;
            padding: 11px 18px;
            color: #fff;
            background: #111827;
            text-decoration: none;
            font-weight: 900;
            cursor: pointer;
        }

        .actions button {
            background: #2563eb;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 20px;
            padding: 8mm;
            background: #fff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 20px 55px rgba(15, 23, 42, .18);
        }

        .header {
            display: grid;
            grid-template-columns: 1fr 1.1fr 1fr;
            gap: 6mm;
            align-items: start;
            padding-bottom: 4mm;
            border-bottom: 2px solid #0f172a;
        }

        .doctor {
            font-size: 10px;
            line-height: 1.45;
            font-weight: 700;
        }

        .doctor strong {
            display: block;
            font-size: 13px;
            color: #020617;
            margin-bottom: 1mm;
        }

        .brand {
            text-align: center;
        }

        .brand img {
            width: 28mm;
            height: 18mm;
            object-fit: contain;
            margin: 0 auto 1mm;
        }

        .brand-name {
            font-size: 18px;
            line-height: 1;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .brand-sub {
            margin-top: 1mm;
            color: #475569;
            font-size: 9px;
            font-weight: 700;
        }

        .report-title {
            margin-top: 3mm;
            font-size: 20px;
            line-height: 1;
            font-weight: 900;
            color: #020617;
        }

        .report-subtitle {
            margin-top: 1.5mm;
            font-size: 10px;
            font-weight: 800;
            color: #475569;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 3mm;
            align-items: center;
            margin-top: 3mm;
            padding: 2mm 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10px;
            font-weight: 800;
            color: #334155;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 1.5mm 3mm;
            background: #dcfce7;
            color: #166534;
            font-size: 9px;
            font-weight: 900;
        }

        .badge.warn {
            background: #fef3c7;
            color: #92400e;
        }

        .section {
            margin-top: 4mm;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            gap: 4mm;
            align-items: end;
            padding-bottom: 1.5mm;
            border-bottom: 1px solid #cbd5e1;
            color: #020617;
            font-size: 12px;
            font-weight: 900;
        }

        .section-title span {
            color: #64748b;
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2mm;
            margin-top: 2mm;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 2mm;
            margin-top: 2mm;
        }

        .box {
            min-height: 13mm;
            padding: 2mm;
            border: 1px solid #dbe3ef;
            border-radius: 5px;
            background: #f8fafc;
        }

        .box.blue {
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .box.green {
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .box.red {
            border-color: #fecdd3;
            background: #fff1f2;
        }

        .label {
            margin-bottom: 1mm;
            color: #64748b;
            font-size: 8px;
            font-weight: 900;
        }

        .value {
            color: #020617;
            font-size: 11px;
            line-height: 1.25;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .metric .value {
            font-size: 14px;
        }

        .clinical-box {
            margin-top: 2mm;
            padding: 2.5mm;
            border: 1px solid #bfdbfe;
            border-right: 4px solid #2563eb;
            border-radius: 6px;
            background: #eff6ff;
        }

        .clinical-title {
            margin-bottom: 1mm;
            color: #1e3a8a;
            font-size: 11px;
            font-weight: 900;
        }

        .clinical-text {
            color: #172554;
            font-size: 10px;
            line-height: 1.55;
            font-weight: 800;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2mm;
            margin-top: 2mm;
        }

        .detail-box {
            min-height: 22mm;
            padding: 2mm;
            border: 1px solid #dbe3ef;
            border-radius: 5px;
        }

        .detail-box h3 {
            margin: 0 0 1mm;
            color: #0f172a;
            font-size: 9px;
            font-weight: 900;
        }

        .detail-box p {
            margin: 0;
            color: #334155;
            font-size: 8.5px;
            line-height: 1.45;
            font-weight: 800;
        }

        .recommendations {
            margin-top: 2mm;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2mm;
        }

        .recommendations div {
            padding: 2mm;
            border: 1px solid #dbe3ef;
            border-radius: 5px;
            background: #f8fafc;
            color: #334155;
            font-size: 8.5px;
            line-height: 1.45;
            font-weight: 800;
        }

        .note {
            margin-top: 3mm;
            padding: 2mm;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            background: #fafafa;
            color: #475569;
            font-size: 8px;
            line-height: 1.45;
            font-weight: 800;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20mm;
            margin-top: 8mm;
        }

        .signature {
            padding-top: 3mm;
            border-top: 1px solid #0f172a;
            text-align: center;
            color: #334155;
            font-size: 9px;
            font-weight: 900;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html,
            body {
                width: 210mm;
                height: 297mm;
                overflow: hidden;
                background: #fff !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .actions {
                display: none !important;
            }

            .page {
                width: 210mm;
                height: 297mm;
                min-height: 297mm;
                margin: 0;
                padding: 7mm;
                border: 0;
                box-shadow: none;
                overflow: hidden;
            }
        }
    </style>
</head>

<body>
    <div class="actions">
        <a href="javascript:history.back()">رجوع</a>
        <button onclick="window.print()">طباعة / حفظ PDF</button>
    </div>

    <main class="page">
        <header class="header">
            <div class="doctor" dir="ltr">
                <strong>Dr. Mohamed Habeeb</strong>
                MSc. Physical Therapy<br>
                Cairo University<br>
                Orthopedic Physical Therapy Specialist
            </div>

            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Habeeb Center Logo">
                <div class="brand-name">HABEEB</div>
                <div class="brand-sub">Physical Therapy Center</div>
                <div class="report-title">Discharge Sheet</div>
                <div class="report-subtitle">تقرير خروج العلاج الطبيعي</div>
            </div>

            <div class="doctor">
                <strong>دكتور محمد حبيب</strong>
                أخصائي العلاج الطبيعي لحالات العظام<br>
                ماجستير العلاج الطبيعي<br>
                جامعة القاهرة
            </div>
        </header>

        <div class="meta-row">
            <div>
                Date: {{ now()->format('Y-m-d') }}
                @if($summary['file_number'] ?? null)
                    | File No: {{ $summary['file_number'] }}
                @endif
            </div>

            <div>
                @if($summary['is_finished'])
                    <span class="badge">Completed Treatment Plan</span>
                @else
                    <span class="badge warn">Active Treatment Plan</span>
                @endif

                @if($summary['clinical_outcome_badge'] ?? null)
                    <span class="badge">{{ $summary['clinical_outcome_badge'] }}</span>
                @endif
            </div>
        </div>

        <section class="section">
            <div class="section-title">
                <strong>بيانات المريض</strong>
                <span>Patient Information</span>
            </div>

            <div class="info-grid">
                <div class="box">
                    <div class="label">اسم المريض</div>
                    <div class="value">{{ $patient->name }}</div>
                </div>

                <div class="box">
                    <div class="label">رقم الهاتف</div>
                    <div class="value" dir="ltr">{{ $patient->phone ?: '-' }}</div>
                </div>

                <div class="box">
                    <div class="label">العمر</div>
                    <div class="value">{{ $patient->age ?: '-' }}</div>
                </div>

                <div class="box">
                    <div class="label">المنطقة المصابة</div>
                    <div class="value">{{ $summary['plan_body_part'] ?: ($patient->body_part ?: '-') }}</div>
                </div>
            </div>

            @if($summary['plan_diagnosis'] ?? null)
                <div class="clinical-box">
                    <div class="clinical-title">Diagnosis / التشخيص</div>
                    <div class="clinical-text">{{ $summary['plan_diagnosis'] }}</div>
                </div>
            @endif
        </section>

        <section class="section">
            <div class="section-title">
                <strong>ملخص الخطة العلاجية</strong>
                <span>Treatment Plan Summary</span>
            </div>

            <div class="metric-grid">
                <div class="box blue metric">
                    <div class="label">الجلسات</div>
                    <div class="value">{{ $summary['completed'] }}/{{ $summary['total'] }}</div>
                </div>

                <div class="box blue metric">
                    <div class="label">الإكمال</div>
                    <div class="value">{{ $summary['completion_percentage'] ?? 0 }}%</div>
                </div>

                <div class="box red metric">
                    <div class="label">Pain</div>
                    <div class="value">{{ $summary['initial_pain'] }} -> {{ $summary['last_pain'] }}</div>
                </div>

                <div class="box green metric">
                    <div class="label">Pain Improvement</div>
                    <div class="value">{{ $summary['pain_improvement'] }}</div>
                </div>

                <div class="box metric">
                    <div class="label">ROM</div>
                    <div class="value">{{ $summary['initial_rom'] }} -> {{ $summary['last_rom'] }}°</div>
                </div>

                <div class="box green metric">
                    <div class="label">ROM Improvement</div>
                    <div class="value">+{{ $summary['rom_improvement'] }}°</div>
                </div>
            </div>

            <div class="info-grid">
                <div class="box">
                    <div class="label">تاريخ البداية</div>
                    <div class="value">{{ $summary['first_date'] ?: '-' }}</div>
                </div>

                <div class="box">
                    <div class="label">تاريخ آخر جلسة</div>
                    <div class="value">{{ $summary['last_date'] ?: '-' }}</div>
                </div>

                <div class="box">
                    <div class="label">رقم آخر جلسة</div>
                    <div class="value">{{ $summary['last_session_number'] ?: '-' }}</div>
                </div>

                <div class="box">
                    <div class="label">المنطقة المعالجة</div>
                    <div class="value">{{ $summary['last_treated_area'] ?: '-' }}</div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">
                <strong>التقييم الطبي عند الخروج</strong>
                <span>Clinical Discharge Summary</span>
            </div>

            <div class="clinical-box">
                <div class="clinical-title">
                    {{ $summary['clinical_outcome_title'] ?? 'Clinical Outcome' }}
                </div>
                <div class="clinical-text">
                    {{ $summary['clinical_outcome_text'] ?? 'تم توثيق حالة المريض عند الخروج بناءً على قياسات الألم والمدى الحركي المسجلة أثناء جلسات العلاج الطبيعي.' }}
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">
                <strong>آخر جلسة علاجية</strong>
                <span>Last Treatment Session</span>
            </div>

            <div class="detail-grid">
                <div class="detail-box">
                    <h3>العلاج المنفذ / Treatment</h3>
                    <p>{{ $summary['last_treatment_done'] }}</p>
                </div>

                <div class="detail-box">
                    <h3>Home Program</h3>
                    <p>{{ $summary['last_home_program'] }}</p>
                </div>

                <div class="detail-box">
                    <h3>ملاحظات الطبيب / Doctor Notes</h3>
                    <p>{{ $summary['last_doctor_notes'] }}</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">
                <strong>توصيات الخروج</strong>
                <span>Discharge Recommendations</span>
            </div>

            <div class="recommendations">
                <div>
                    <strong>Home Exercise Program:</strong>
                    الالتزام بالبرنامج المنزلي الموضح في آخر جلسة، مع أداء التمارين بانتظام وبدون زيادة الألم.
                </div>

                <div>
                    <strong>Activity Modification:</strong>
                    تجنب الحركات أو الأحمال التي تزيد الألم، والعودة للنشاط اليومي والرياضي بشكل تدريجي.
                </div>

                <div>
                    <strong>Follow-Up Advice:</strong>
                    يوصى بالمراجعة في حالة عودة الألم، نقص المدى الحركي، التنميل، الضعف، أو زيادة الأعراض.
                </div>
            </div>
        </section>

        <div class="note">
            <strong>Medical Note / ملاحظة طبية:</strong>
            هذا التقرير مبني على القياسات المسجلة أثناء جلسات العلاج الطبيعي، ويستخدم لتوثيق حالة المريض عند الخروج. يجب الرجوع للطبيب أو أخصائي العلاج الطبيعي عند ظهور أعراض جديدة أو زيادة الألم.
        </div>

        <section class="signatures">
            <div class="signature">توقيع أخصائي العلاج الطبيعي</div>
            <div class="signature">توقيع المريض</div>
        </section>
    </main>
</body>
</html>
