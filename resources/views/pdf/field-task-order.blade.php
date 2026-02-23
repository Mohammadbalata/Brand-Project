<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Task Order #{{ $task->id }}</title>
    <style>
        @page {
            margin: 1cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a202c;
            line-height: 1.5;
            direction: rtl;
        }

        .container {
            width: 100%;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2d3748;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #2d3748;
        }

        .header h2 {
            font-size: 12px;
            margin: 5px 0;
            color: #718096;
            text-transform: uppercase;
        }

        .section {
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
        }

        .section-header {
            background-color: #edf2f7;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #2d3748;
        }

        .section-content {
            padding: 8px 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px 8px;
            vertical-align: top;
            border: 1px solid #edf2f7;
        }

        .label {
            font-weight: bold;
            width: 30%;
            background-color: #f7fafc;
        }

        .value {
            width: 70%;
        }

        .grid-2 {
            display: block;
        }

        .instruction-list {
            margin: 0;
            padding-right: 20px;
        }

        .fill-box {
            border: 1px dashed #a0aec0;
            height: 20px;
            margin: 2px 0;
        }

        .signature-table td {
            height: 60px;
            vertical-align: bottom;
            text-align: center;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-high {
            background: #fed7d7;
            color: #c53030;
        }

        .badge-medium {
            background: #fefcbf;
            color: #975a16;
        }

        .badge-low {
            background: #c6f6d5;
            color: #2f855a;
        }

        .qr-placeholder {
            width: 80px;
            height: 80px;
            border: 1px solid #cbd5e0;
            text-align: center;
            line-height: 80px;
            font-size: 8px;
            color: #a0aec0;
            float: left;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>أمر مهمة معاينة ميدانية (رسمي)</h1>
            <h2>Official Field Verification Task Assignment</h2>
            <div style="font-size: 9px; color: #718096; margin-top: 5px;">
                النظام الرقمي لحصر الأضرار - بلدية غزة
            </div>
        </div>

        {{-- A) Assignment Data --}}
        <div class="section">
            <div class="section-header">أ) بيانات التكليف | A) Assignment Data</div>
            <div class="section-content">
                <table>
                    <tr>
                        <td class="label">Task ID | رقم المهمة</td>
                        <td class="value">#{{ $task->id }}</td>
                        <td class="label">Issue Date | تاريخ الإصدار</td>
                        <td class="value">{{ now()->format('Y-m-d H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Priority | الأولوية</td>
                        <td class="value">
                            <span class="badge badge-{{ strtolower($task->priority->value) }}">
                                {{ $task->priority->getLabel() }}
                            </span>
                        </td>
                        <td class="label">SLA Deadline | الموعد النهائي</td>
                        <td class="value">{{ $task->sla_deadline ? $task->sla_deadline->format('Y-m-d H:i') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Source | مفعل المهمة</td>
                        <td class="value">{{ $activatedBy->name ?? 'System/Internal' }}</td>
                        <td class="label">Justification | مبرر التفعيل</td>
                        <td class="value">{{ $task->activation_reason }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- B) Report Data --}}
        <div class="section">
            <div class="section-header">ب) بيانات البلاغ | B) Report Data</div>
            <div class="section-content">
                <table>
                    <tr>
                        <td class="label">Report ID | رقم البلاغ</td>
                        <td class="value">{{ $report->report_code }}</td>
                        <td class="label">District | الحي / المنطقة</td>
                        <td class="value">{{ $report->neighborhood->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Reported Damage | نوع الضرر المبلغ</td>
                        <td class="value">{{ $report->initial_damage_level ?? 'Unspecified' }}</td>
                        <td class="label">Address/Landmark | العنوان / المعلم</td>
                        <td class="value">{{ $report->address }} {{ $report->landmark ? '('.$report->landmark.')' : '' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Description | وصف الضرر</td>
                        <td colspan="3" class="value">{{ $report->description }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- C) Spatial Data (GIS) --}}
        <div class="section">
            <div class="section-header">ج) البيانات المكانية (GIS) | C) Spatial Data</div>
            <div class="section-content">
                <div class="qr-placeholder">Mini-map/QR</div>
                <table style="width: calc(100% - 90px); float: right;">
                    <tr>
                        <td class="label">Coordinates | الإحداثيات</td>
                        <td class="value">{{ $report->latitude }}, {{ $report->longitude }}</td>
                    </tr>
                    <tr>
                        <td class="label">Boundary Status | مطابقة الحدود</td>
                        <td class="value">
                            @if($report->gisFlags->where('flag_type', \App\Enums\GisFlagType::OUT_OF_BOUNDARY)->count() > 0)
                            <span style="color: red;">Outside Boundaries | خارج الحدود التنظيمية</span>
                            @else
                            <span style="color: green;">Within Boundaries | ضمن الحدود التنظيمية</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">GIS Notes | ملاحظات الخرائط</td>
                        <td class="value">
                            {{ $report->gisFlags->pluck('comment')->implode('; ') ?: 'No GIS advisory flags.' }}
                        </td>
                    </tr>
                </table>
                <div style="clear: both;"></div>
            </div>
        </div>

        {{-- D) Team Assignment --}}
        <div class="section">
            <div class="section-header">د) تعيين الفريق الميداني | D) Team Assignment</div>
            <div class="section-content">
                <table>
                    <tr>
                        <td class="label">Team Name | اسم الفريق</td>
                        <td class="value">{{ $team->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Field Engineers | المهندسون المكلفون</td>
                        <td class="value">
                            @if($team && $team->members)
                            {{ $team->members->pluck('user.name')->implode(', ') }}
                            @else
                            __________________________________________________
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Required Equipment | المعدات المطلوبة</td>
                        <td class="value">نظام GPS الذكي، كاميرا توثيق، أدوات القياس الهندسية، أجهزة الحماية الشخصية.</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- E) Verification Instructions --}}
        <div class="section">
            <div class="section-header">هـ) تعليمات المعاينة | E) Verification Instructions</div>
            <div class="section-content">
                <ul class="instruction-list">
                    <li>تأكيد الوصول للموقع عبر نظام GPS حصراً.</li>
                    <li>تصوير الواجهات والأضرار الإنشائية (حد أدنى 4 صور شاملة).</li>
                    <li>تقدير نسبة الضرر الفني بناءً على الدليل المعتمد.</li>
                    <li>توثيق أي مخاطر سلامة عامة محيطة (انهيار، تسريب، إلخ).</li>
                    <li>رفع التقرير فوراً عبر النظام الرقمي قبل مغادرة الموقع.</li>
                </ul>
            </div>
        </div>

        {{-- F) Completion Fields (Filled Manually by Team) --}}
        <div class="section" style="border: 2px solid #a0aec0;">
            <div class="section-header" style="background-color: #f7fafc;">و) حقول الإكمال (تعبأ من قبل الفريق) | F) Completion Fields</div>
            <div class="section-content">
                <table>
                    <tr>
                        <td class="label">Arrival Time | وقت الوصول</td>
                        <td class="value">
                            <div class="fill-box"></div>
                        </td>
                        <td class="label">Departure Time | وقت المغادرة</td>
                        <td class="value">
                            <div class="fill-box"></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Actual Coordinates | الإحداثيات الفعلية</td>
                        <td colspan="3" class="value">
                            <div class="fill-box"></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Final Result | النتيجة الفنية</td>
                        <td colspan="3" class="value">
                            [ ] Valid (سليم) | [ ] Partial (جزئي) | [ ] Incorrect (غير مطابق) | [ ] Dangerous (خطير)
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Proposed Level | التصنيف المقترح</td>
                        <td colspan="3" class="value">
                            <div class="fill-box" style="height: 40px;"></div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- G) Approval --}}
        <div class="section">
            <div class="section-header">ز) الاعتماد الإداري | G) Approval</div>
            <div class="section-content">
                <table class="signature-table">
                    <tr>
                        <td style="width: 33%;">
                            <strong>Field Team Leader</strong><br>
                            قائد الفريق الميداني<br><br>
                            __________________
                        </td>
                        <td style="width: 33%;">
                            <strong>District Supervisor</strong><br>
                            مشرف الحي المختص<br><br>
                            __________________
                        </td>
                        <td style="width: 33%;">
                            <strong>General Supervisor</strong><br>
                            المشرف العام (اعتماد نهائي)<br><br>
                            __________________
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="text-align: center; font-size: 8px; color: #a0aec0; margin-top: 10px;">
            تنبيه: هذا المستند رسمي ويحمل قوة قانونية - التلاعب بالبيانات يعرض صاحبه للمسؤولية - ID: FTO-{{ $task->id }}-{{ now()->format('YmdHi') }}
        </div>
    </div>
</body>

</html>