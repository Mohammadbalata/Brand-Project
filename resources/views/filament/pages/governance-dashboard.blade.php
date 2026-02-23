<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Summary Cards --}}
        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-primary-600">{{ $totalReports }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.total_reports') }}</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-warning-600">{{ $totalFieldTasks }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.total_field_tasks') }}</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-danger-600">{{ $overdueFieldTasks }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.overdue_field_tasks') }}</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-info-600">{{ $qcSamplingRate }}%</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.qc_sampling_rate') }}</div>
            </div>
        </x-filament::section>
    </div>

    {{-- Reports by Status --}}
    <x-filament::section heading="{{ __('app.reports_by_status') }}" class="mb-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach ($reportsByStatus as $status => $data)
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3 text-center">
                <div class="text-2xl font-bold" style="color: var(--{{ $data['color'] }}-500, #6b7280)">
                    {{ $data['count'] }}
                </div>
                <div class="text-xs text-gray-500 mt-1">{{ $data['label'] }}</div>
            </div>
            @endforeach
        </div>
    </x-filament::section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- SLA Performance --}}
        <x-filament::section heading="{{ __('app.sla_performance') }}">
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('app.total_tasks') }}</span>
                    <span class="font-semibold">{{ $slaPerformance['total'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('app.completed_on_time') }}</span>
                    <span class="font-semibold text-success-600">{{ $slaPerformance['on_time'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('app.sla_violations') }}</span>
                    <span class="font-semibold text-danger-600">{{ $slaPerformance['violated'] }}</span>
                </div>
                <div class="pt-2 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium">{{ __('app.violation_rate') }}</span>
                        <span class="font-bold {{ $slaPerformance['violation_rate'] > 20 ? 'text-danger-600' : 'text-success-600' }}">
                            {{ $slaPerformance['violation_rate'] }}%
                        </span>
                    </div>
                </div>
            </div>
        </x-filament::section>

        {{-- GIS Conflict Rate --}}
        <x-filament::section heading="{{ __('app.gis_conflict_rate') }}">
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('app.total_reports') }}</span>
                    <span class="font-semibold">{{ $gisConflictRate['total_reports'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('app.flagged_reports') }}</span>
                    <span class="font-semibold text-warning-600">{{ $gisConflictRate['flagged_reports'] }}</span>
                </div>
                <div class="pt-2 border-t">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium">{{ __('app.conflict_rate') }}</span>
                        <span class="font-bold text-warning-600">{{ $gisConflictRate['rate'] }}%</span>
                    </div>
                </div>
            </div>
        </x-filament::section>
    </div>

    {{-- Escalation Statistics --}}
    <x-filament::section heading="{{ __('app.escalation_statistics') }}" class="mt-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-danger-50 dark:bg-danger-900/20 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-danger-600">{{ $escalationStats['total'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.total_escalated') }}</div>
            </div>
            <div class="bg-warning-50 dark:bg-warning-900/20 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-warning-600">{{ $escalationStats['pending'] }}</div>
                <div class="text-sm text-gray-500 mt-1">{{ __('app.pending_escalations') }}</div>
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>