<x-filament-panels::page>
    <div class="space-y-8">
        {{-- Top Statistics Row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Total Reports --}}
            <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex items-center gap-x-4">
                    <div class="rounded-lg bg-primary-50 p-3 dark:bg-primary-500/10">
                        <x-filament::icon icon="heroicon-o-document-text" class="h-6 w-6 text-primary-600 dark:text-primary-400" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('app.total_reports') }}</div>
                        <div class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $totalReports }}</div>
                    </div>
                </div>
            </div>

            {{-- Total Field Tasks --}}
            <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex items-center gap-x-4">
                    <div class="rounded-lg bg-warning-50 p-3 dark:bg-warning-500/10">
                        <x-filament::icon icon="heroicon-o-clipboard-document-check" class="h-6 w-6 text-warning-600 dark:text-warning-400" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('app.total_field_tasks') }}</div>
                        <div class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $totalFieldTasks }}</div>
                    </div>
                </div>
            </div>

            {{-- Overdue Tasks --}}
            <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex items-center gap-x-4">
                    <div class="rounded-lg bg-danger-50 p-3 dark:bg-danger-500/10">
                        <x-filament::icon icon="heroicon-o-exclamation-circle" class="h-6 w-6 text-danger-600 dark:text-danger-400" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('app.overdue_field_tasks') }}</div>
                        <div class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $overdueFieldTasks }}</div>
                    </div>
                </div>
            </div>

            {{-- QC Rate --}}
            <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="flex items-center gap-x-4">
                    <div class="rounded-lg bg-info-50 p-3 dark:bg-info-500/10">
                        <x-filament::icon icon="heroicon-o-magnifying-glass-circle" class="h-6 w-6 text-info-600 dark:text-info-400" />
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('app.qc_sampling_rate') }}</div>
                        <div class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $qcSamplingRate }}%</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reports by Status - Detailed Visual Section --}}
        <x-filament::section icon="heroicon-o-funnel" heading="{{ __('app.reports_by_status') }}">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($reportsByStatus as $status => $data)
                <div class="relative flex flex-col items-center justify-center p-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/50 transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <div class="text-3xl font-black mb-1" style="color: var(--{{ $data['color'] }}-600, #3b82f6)">
                        {{ $data['count'] }}
                    </div>
                    <div class="text-xs font-semibold text-center text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                        {{ $data['label'] }}
                    </div>

                    {{-- Small decorative dot --}}
                    <div class="absolute top-2 right-2 h-2 w-2 rounded-full" style="background-color: var(--{{ $data['color'] }}-500)"></div>
                </div>
                @endforeach
            </div>
        </x-filament::section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- SLA Performance Analysis --}}
            <div class="lg:col-span-2">
                <x-filament::section icon="heroicon-o-clock" heading="{{ __('app.sla_performance') }}" class="h-full">
                    <div class="space-y-6">
                        <div class="flex flex-col gap-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">{{ __('app.violation_rate') }}</span>
                                <span class="font-bold {{ $slaPerformance['violation_rate'] > 20 ? 'text-danger-600' : 'text-success-600' }}">
                                    {{ $slaPerformance['violation_rate'] }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-3 dark:bg-gray-700">
                                <div class="{{ $slaPerformance['violation_rate'] > 20 ? 'bg-danger-600 shadow-[0_0_8px_rgba(220,38,38,0.4)]' : 'bg-success-600 shadow-[0_0_8px_rgba(22,163,74,0.4)]' }} h-3 rounded-full transition-all duration-700"
                                    style="width: {{ 100 - $slaPerformance['violation_rate'] }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-center border border-gray-100 dark:border-white/5">
                                <div class="text-xl font-bold">{{ $slaPerformance['total'] }}</div>
                                <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">{{ __('app.total_tasks') }}</div>
                            </div>
                            <div class="p-4 rounded-lg bg-success-50/50 dark:bg-success-500/5 text-center border border-success-100 dark:border-success-500/10">
                                <div class="text-xl font-bold text-success-600">{{ $slaPerformance['on_time'] }}</div>
                                <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">{{ __('app.completed_on_time') }}</div>
                            </div>
                            <div class="p-4 rounded-lg bg-danger-50/50 dark:bg-danger-500/5 text-center border border-danger-100 dark:border-danger-500/10">
                                <div class="text-xl font-bold text-danger-600">{{ $slaPerformance['violated'] }}</div>
                                <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">{{ __('app.sla_violations') }}</div>
                            </div>
                        </div>
                    </div>
                </x-filament::section>
            </div>

            {{-- Escalation Hub --}}
            <div class="lg:col-span-1">
                <x-filament::section icon="heroicon-o-bolt" heading="{{ __('app.escalation_statistics') }}" class="h-full">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-x-4 p-5 rounded-xl bg-danger-50/50 dark:bg-danger-500/5 border border-danger-100 dark:border-danger-500/10">
                            <div class="rounded-full bg-danger-100 p-2.5 dark:bg-danger-500/20">
                                <x-filament::icon icon="heroicon-o-fire" class="h-6 w-6 text-danger-600" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-danger-700 dark:text-danger-400">{{ $escalationStats['total'] }}</div>
                                <div class="text-xs font-semibold text-danger-600/80">{{ __('app.total_escalated') }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-x-4 p-5 rounded-xl bg-warning-50/50 dark:bg-warning-500/5 border border-warning-100 dark:border-warning-500/10">
                            <div class="rounded-full bg-warning-100 p-2.5 dark:bg-warning-500/20">
                                <x-filament::icon icon="heroicon-o-pause-circle" class="h-6 w-6 text-warning-600" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-warning-700 dark:text-warning-400">{{ $escalationStats['pending'] }}</div>
                                <div class="text-xs font-semibold text-warning-600/80">{{ __('app.pending_escalations') }}</div>
                            </div>
                        </div>
                    </div>
                </x-filament::section>
            </div>
        </div>

        {{-- GIS Conflict Analysis --}}
        <x-filament::section icon="heroicon-o-globe-alt" heading="{{ __('app.gis_conflict_rate') }}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="flex flex-col gap-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 font-medium">{{ __('app.conflict_rate') }}</span>
                        <span class="font-bold text-warning-600">{{ $gisConflictRate['rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3 dark:bg-gray-700">
                        <div class="bg-warning-500 h-3 rounded-full transition-all duration-700 shadow-[0_0_8px_rgba(245,158,11,0.4)]"
                            style="width: {{ $gisConflictRate['rate'] }}%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-center border border-gray-100 dark:border-white/5">
                        <div class="text-xl font-bold text-gray-950 dark:text-white">{{ $gisConflictRate['total_reports'] }}</div>
                        <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">{{ __('app.total_reports') }}</div>
                    </div>
                    <div class="p-4 rounded-lg bg-warning-50/50 dark:bg-warning-500/5 text-center border border-warning-100 dark:border-warning-500/10">
                        <div class="text-xl font-bold text-warning-600">{{ $gisConflictRate['flagged_reports'] }}</div>
                        <div class="text-[10px] text-gray-500 uppercase font-bold tracking-tighter">{{ __('app.flagged_reports') }}</div>
                    </div>
                </div>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>