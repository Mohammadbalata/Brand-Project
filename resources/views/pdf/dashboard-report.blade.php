<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Dashboard Report</title>
    <style>
        @page {
            margin: 1.5cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1a202c;
            line-height: 1.6;
            direction: rtl;
            text-align: right;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2d3748;
            margin-bottom: 20px;
            padding-bottom: 12px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0 0 4px 0;
            color: #1a202c;
        }

        .header .subtitle {
            font-size: 11px;
            color: #718096;
            margin: 0;
        }

        .header .date {
            font-size: 9px;
            color: #a0aec0;
            margin-top: 6px;
        }

        .section {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #2d3748;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 4px;
            margin-bottom: 10px;
            text-align: right;
        }

        .stats-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .stats-grid td {
            width: 33.33%;
            padding: 10px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background: #f7fafc;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
            color: #2d3748;
        }

        .stat-label {
            font-size: 9px;
            color: #718096;
            margin-top: 2px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .data-table th {
            background: #edf2f7;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: bold;
            color: #2d3748;
            border: 1px solid #e2e8f0;
            text-align: right;
        }

        .data-table td {
            padding: 5px 10px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
            text-align: right;
        }

        .data-table tr:nth-child(even) {
            background: #f7fafc;
        }

        .progress-container {
            margin: 8px 0;
        }

        .progress-bar-bg {
            width: 100%;
            height: 10px;
            background: #e2e8f0;
            border-radius: 5px;
        }

        .progress-bar-fill {
            height: 10px;
            border-radius: 5px;
        }

        .progress-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .progress-row td {
            padding: 0;
            border: none;
            font-size: 10px;
        }

        .progress-row .progress-label-cell {
            text-align: right;
        }

        .progress-row .progress-value-cell {
            text-align: left;
            font-weight: bold;
            width: 60px;
        }

        .text-success { color: #22543d; }
        .text-danger { color: #c53030; }
        .text-warning { color: #975a16; }

        .footer {
            text-align: center;
            font-size: 8px;
            color: #a0aec0;
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }

        .two-col {
            width: 100%;
            border-collapse: collapse;
        }

        .two-col > tbody > tr > td {
            width: 50%;
            vertical-align: top;
            padding: 0 6px;
        }

        .two-col > tbody > tr > td:first-child {
            padding-left: 8px;
            padding-right: 0;
        }

        .two-col > tbody > tr > td:last-child {
            padding-right: 8px;
            padding-left: 0;
        }
    </style>
</head>

<body>
    {{-- HEADER --}}
    <div class="header">
        <h1>{!! $labels['dashboard_report_title'] !!}</h1>
        <p class="subtitle">{!! $labels['dashboard_report_subtitle'] !!}</p>
        <p class="date">{!! $labels['generated_at'] !!}: {{ $generatedAt }}</p>
    </div>

    {{-- KEY STATISTICS --}}
    <div class="section">
        <div class="section-title">{!! $labels['key_statistics'] !!}</div>
        <table class="stats-grid">
            <tr>
                <td>
                    <div class="stat-value">{{ $totalReports }}</div>
                    <div class="stat-label">{!! $labels['total_reports'] !!}</div>
                </td>
                <td>
                    <div class="stat-value">{{ $totalCitizens }}</div>
                    <div class="stat-label">{!! $labels['total_citizens'] !!}</div>
                </td>
                <td>
                    <div class="stat-value">{{ $totalComplaints }}</div>
                    <div class="stat-label">{!! $labels['total_complaints'] !!}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="stat-value">{{ $totalFieldTasks }}</div>
                    <div class="stat-label">{!! $labels['total_field_tasks'] !!}</div>
                </td>
                <td>
                    <div class="stat-value text-danger">{{ $overdueFieldTasks }}</div>
                    <div class="stat-label">{!! $labels['overdue_field_tasks'] !!}</div>
                </td>
                <td>
                    <div class="stat-value">{{ $gisConflictRate['flagged_reports'] }}</div>
                    <div class="stat-label">{!! $labels['flagged_reports'] !!}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- REPORTS BY STATUS --}}
    <div class="section">
        <div class="section-title">{!! $labels['reports_by_status'] !!}</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>{!! $labels['status'] !!}</th>
                    <th>{!! $labels['count'] !!}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportsByStatus as $item)
                <tr>
                    <td>{!! $item['label'] !!}</td>
                    <td>{{ $item['count'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- TWO-COLUMN: DAMAGE LEVELS + SLA --}}
    <table class="two-col">
        <tr>
            <td>
                <div class="section">
                    <div class="section-title">{!! $labels['damage_level_distribution'] !!}</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{!! $labels['level'] !!}</th>
                                <th>{!! $labels['count'] !!}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($damageLevelDistribution as $item)
                            <tr>
                                <td>{!! $item['label'] !!}</td>
                                <td>{{ $item['count'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </td>

            <td>
                <div class="section">
                    <div class="section-title">{!! $labels['sla_performance'] !!}</div>

                    <div class="progress-container">
                        <table class="progress-row"><tr>
                            <td class="progress-label-cell">{!! $labels['violation_rate'] !!}</td>
                            <td class="progress-value-cell {{ $slaPerformance['violation_rate'] > 20 ? 'text-danger' : 'text-success' }}">{{ $slaPerformance['violation_rate'] }}%</td>
                        </tr></table>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: {{ min($slaPerformance['violation_rate'], 100) }}%; background: {{ $slaPerformance['violation_rate'] > 20 ? '#e53e3e' : '#38a169' }};"></div>
                        </div>
                    </div>

                    <table class="data-table" style="margin-top: 8px;">
                        <tr>
                            <td><strong>{!! $labels['total_tasks'] !!}</strong></td>
                            <td>{{ $slaPerformance['total'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>{!! $labels['completed_on_time'] !!}</strong></td>
                            <td>{{ $slaPerformance['on_time'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>{!! $labels['sla_violations'] !!}</strong></td>
                            <td>{{ $slaPerformance['violated'] }}</td>
                        </tr>
                    </table>
                </div>

                <div class="section">
                    <div class="section-title">{!! $labels['gis_conflict_rate'] !!}</div>
                    <div class="progress-container">
                        <table class="progress-row"><tr>
                            <td class="progress-label-cell">{!! $labels['conflict_rate'] !!}</td>
                            <td class="progress-value-cell text-warning">{{ $gisConflictRate['rate'] }}%</td>
                        </tr></table>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: {{ min($gisConflictRate['rate'], 100) }}%; background: #d69e2e;"></div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- TOP 10 MOST AFFECTED NEIGHBORHOODS --}}
    <div class="section">
        <div class="section-title">{!! $labels['neighborhood_distribution'] !!}</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{!! $labels['neighborhood'] !!}</th>
                    <th>{!! $labels['count'] !!}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($neighborhoodDistribution as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{!! $item['label'] !!}</td>
                    <td>{{ $item['count'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- COMPLAINTS OVERVIEW --}}
    <table class="two-col">
        <tr>
            <td>
                <div class="section">
                    <div class="section-title">{!! $labels['complaints_by_status'] !!}</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{!! $labels['status'] !!}</th>
                                <th>{!! $labels['count'] !!}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaintsByStatus as $item)
                            <tr>
                                <td>{!! $item['label'] !!}</td>
                                <td>{{ $item['count'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </td>

            <td>
                <div class="section">
                    <div class="section-title">{!! $labels['complaints_by_type'] !!}</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{!! $labels['complaint_type'] !!}</th>
                                <th>{!! $labels['count'] !!}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaintsByType as $item)
                            <tr>
                                <td>{!! $item['label'] !!}</td>
                                <td>{{ $item['count'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        {!! $labels['dashboard_report_footer'] !!} &mdash; {{ $generatedAt }}
    </div>
</body>

</html>
