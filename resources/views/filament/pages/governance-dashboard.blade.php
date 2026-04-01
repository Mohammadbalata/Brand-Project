<x-filament-panels::page>

    @if (checkPermission('View:GovernanceDashboard'))
        <div style="display:flex; flex-direction:column; gap:32px;">

        {{-- Top Statistics Row --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:24px;">

            {{-- Total Reports --}}
            <div style="position:relative; border-radius:12px; background:#fff; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid rgba(0,0,0,0.05);">
                <div style="display:flex; align-items:center; gap:16px;">
                    <div style="border-radius:8px; background:#eff6ff; padding:12px;">
                        <x-filament::icon icon="heroicon-o-document-text" style="height:24px; width:24px; color:#2563eb;" />
                    </div>
                    <div>
                        <div style="font-size:14px; font-weight:500; color:#6b7280;">
                            {{ __('app.total_reports') }}
                        </div>
                        <div style="font-size:24px; font-weight:bold; color:#111827;">
                            {{ $totalReports }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Field Tasks --}}
            <div style="position:relative; border-radius:12px; background:#fff; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid rgba(0,0,0,0.05);">
                <div style="display:flex; align-items:center; gap:16px;">
                    <div style="border-radius:8px; background:#fef3c7; padding:12px;">
                        <x-filament::icon icon="heroicon-o-clipboard-document-check" style="height:24px; width:24px; color:#d97706;" />
                    </div>
                    <div>
                        <div style="font-size:14px; font-weight:500; color:#6b7280;">
                            {{ __('app.total_field_tasks') }}
                        </div>
                        <div style="font-size:24px; font-weight:bold; color:#111827;">
                            {{ $totalFieldTasks }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Overdue Tasks --}}
            <div style="position:relative; border-radius:12px; background:#fff; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid rgba(0,0,0,0.05);">
                <div style="display:flex; align-items:center; gap:16px;">
                    <div style="border-radius:8px; background:#fee2e2; padding:12px;">
                        <x-filament::icon icon="heroicon-o-exclamation-circle" style="height:24px; width:24px; color:#dc2626;" />
                    </div>
                    <div>
                        <div style="font-size:14px; font-weight:500; color:#6b7280;">
                            {{ __('app.overdue_field_tasks') }}
                        </div>
                        <div style="font-size:24px; font-weight:bold; color:#111827;">
                            {{ $overdueFieldTasks }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- QC Rate --}}
            <div style="position:relative; border-radius:12px; background:#fff; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid rgba(0,0,0,0.05);">
                <div style="display:flex; align-items:center; gap:16px;">
                    <div style="border-radius:8px; background:#e0f2fe; padding:12px;">
                        <x-filament::icon icon="heroicon-o-magnifying-glass-circle" style="height:24px; width:24px; color:#0284c7;" />
                    </div>
                    <div>
                        <div style="font-size:14px; font-weight:500; color:#6b7280;">
                            {{ __('app.qc_sampling_rate') }}
                        </div>
                        <div style="font-size:24px; font-weight:bold; color:#111827;">
                            {{ $qcSamplingRate }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(350px, 1fr)); gap:24px;">
            <x-filament::section icon="heroicon-o-presentation-chart-line" heading="{{ __('app.reports_trend') }}">
                <div style="height: 300px;">
                    <canvas id="reportsTrendChart"></canvas>
                </div>
            </x-filament::section>

            <x-filament::section icon="heroicon-o-presentation-chart-bar" heading="{{ __('app.damage_level_distribution') }}">
                <div style="height: 300px; display: flex; justify-content: center;">
                    <canvas id="damageLevelChart"></canvas>
                </div>
            </x-filament::section>
        </div>

        <x-filament::section icon="heroicon-o-map" heading="{{ __('app.neighborhood_distribution') }}">
            <div style="height: 300px;">
                <canvas id="neighborhoodChart"></canvas>
            </div>
        </x-filament::section>

        {{-- Reports by Status --}}
        <x-filament::section icon="heroicon-o-funnel" heading="{{ __('app.reports_by_status') }}">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:16px;">
                @foreach ($reportsByStatus as $status => $data)
                <div style="position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:16px; border-radius:12px; border:1px solid #f3f4f6; background:rgba(249,250,251,0.5);">

                    <div style="font-size:30px; font-weight:900; margin-bottom:4px; color: var(--{{ $data['color'] }}-600, #3b82f6);">
                        {{ $data['count'] }}
                    </div>

                    <div style="font-size:12px; font-weight:600; text-align:center; color:#4b5563; text-transform:uppercase;">
                        {{ $data['label'] }}
                    </div>

                    <div style="position:absolute; top:8px; right:8px; height:8px; width:8px; border-radius:50%; background-color: var(--{{ $data['color'] }}-500);"></div>
                </div>
                @endforeach
            </div>
        </x-filament::section>

        {{-- Performance & GIS --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:24px;">
            {{-- SLA --}}
            <x-filament::section icon="heroicon-o-clock" heading="{{ __('app.sla_performance') }}">
                <div style="display:flex; flex-direction:column; gap:24px;">
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:14px;">
                            <span style="color:#6b7280;">{{ __('app.violation_rate') }}</span>
                            <span style="font-weight:bold; color:{{ $slaPerformance['violation_rate'] > 20 ? '#dc2626' : '#16a34a' }};">
                                {{ $slaPerformance['violation_rate'] }}%
                            </span>
                        </div>
                        <div style="width:100%; background:#f3f4f6; border-radius:9999px; height:12px; margin-top:8px;">
                            <div style="height:12px; border-radius:9999px; width:{{ 100 - $slaPerformance['violation_rate'] }}%; background:{{ $slaPerformance['violation_rate'] > 20 ? '#dc2626' : '#16a34a' }};"></div>
                        </div>
                    </div>
                </div>
            </x-filament::section>

            {{-- GIS --}}
            <x-filament::section icon="heroicon-o-globe-alt" heading="{{ __('app.gis_conflict_rate') }}">
                <div style="display:grid; grid-template-columns:repeat(1,1fr); gap:32px;">
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:14px;">
                            <span style="color:#6b7280;">{{ __('app.conflict_rate') }}</span>
                            <span style="font-weight:bold; color:#d97706;">
                                {{ $gisConflictRate['rate'] }}%
                            </span>
                        </div>
                        <div style="width:100%; background:#f3f4f6; border-radius:9999px; height:12px; margin-top:8px;">
                            <div style="background:#f59e0b; height:12px; border-radius:9999px; width:{{ $gisConflictRate['rate'] }}%;"></div>
                        </div>
                    </div>
                </div>
            </x-filament::section>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Reports Trend Chart
            const trendData = @json($reportsTrend);
            new Chart(document.getElementById('reportsTrendChart'), {
                type: 'line',
                data: {
                    labels: trendData.map(d => d.date),
                    datasets: [{
                        label: "{{ __('app.damage_reports') }}",
                        data: trendData.map(d => d.count),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Damage Level Distribution Chart
            const levelData = @json($damageLevelDistribution);
            const colors = {
                'gray': '#94a3b8',
                'info': '#3b82f6',
                'success': '#22c55e',
                'warning': '#f59e0b',
                'danger': '#ef4444',
                'primary': '#f59e0b'
            };

            new Chart(document.getElementById('damageLevelChart'), {
                type: 'doughnut',
                data: {
                    labels: levelData.map(d => d.label),
                    datasets: [{
                        data: levelData.map(d => d.count),
                        backgroundColor: levelData.map(d => colors[d.color] || colors.gray),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    cutout: '70%'
                }
            });

            // Neighborhood Distribution Chart
            const areaData = @json($neighborhoodDistribution);
            new Chart(document.getElementById('neighborhoodChart'), {
                type: 'bar',
                data: {
                    labels: areaData.map(d => d.label),
                    datasets: [{
                        label: "{{ __('app.damage_reports') }}",
                        data: areaData.map(d => d.count),
                        backgroundColor: '#3b82f6',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endif
   
</x-filament-panels::page>