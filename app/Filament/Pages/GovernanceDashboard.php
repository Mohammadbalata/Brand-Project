<?php

namespace App\Filament\Pages;

use App\Enums\DamageReportStatus;
use App\Enums\FieldTaskStatus;
use App\Models\DamageReport;
use App\Models\FieldTask;
use App\Models\GisFlag;
use Filament\Pages\Page;

class GovernanceDashboard extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar';

    protected string $view = 'filament.pages.governance-dashboard';

    protected static string | \UnitEnum | null $navigationGroup = 'Governance';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return false;
        // return auth()->user()?->can('View:GovernanceDashboard') ?? false;
    }

    public function getTitle(): string
    {
        return __('app.governance_dashboard');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.governance_dashboard');
    }

    public function getViewData(): array
    {
        return [
            'reportsByStatus' => $this->getReportsByStatus(),
            'slaPerformance' => $this->getSlaPerformance(),
            'gisConflictRate' => $this->getGisConflictRate(),
            'escalationStats' => $this->getEscalationStats(),
            'qcSamplingRate' => config('governance.qc_sampling_rate', 7),
            'totalReports' => DamageReport::count(),
            'totalFieldTasks' => FieldTask::count(),
            'overdueFieldTasks' => FieldTask::where('sla_violated', true)->count(),
        ];
    }

    protected function getReportsByStatus(): array
    {
        $counts = [];
        foreach (DamageReportStatus::cases() as $status) {
            $counts[$status->value] = [
                'label' => $status->getLabel(),
                'count' => DamageReport::where('status', $status->value)->count(),
                'color' => $status->getColor(),
            ];
        }
        return $counts;
    }

    protected function getSlaPerformance(): array
    {
        $totalTasks = FieldTask::count();
        $violatedTasks = FieldTask::where('sla_violated', true)->count();
        $completedOnTime = FieldTask::whereIn('status', [
            FieldTaskStatus::COMPLETED->value,
            FieldTaskStatus::APPROVED->value,
        ])->where('sla_violated', false)->count();

        return [
            'total' => $totalTasks,
            'violated' => $violatedTasks,
            'on_time' => $completedOnTime,
            'violation_rate' => $totalTasks > 0 ? round(($violatedTasks / $totalTasks) * 100, 1) : 0,
        ];
    }

    protected function getGisConflictRate(): array
    {
        $totalReports = DamageReport::count();
        $flaggedReports = GisFlag::distinct('damage_report_id')->count('damage_report_id');

        return [
            'total_reports' => $totalReports,
            'flagged_reports' => $flaggedReports,
            'rate' => $totalReports > 0 ? round(($flaggedReports / $totalReports) * 100, 1) : 0,
        ];
    }

    protected function getEscalationStats(): array
    {
        $escalatedTotal = DamageReport::where('status', DamageReportStatus::ESCALATED->value)->count();
        $escalatedResolved = DamageReport::withTrashed()
            ->whereHas('reviews', function ($q) {
                // Check activity log for escalation events
            })
            ->count();

        return [
            'total' => $escalatedTotal,
            'pending' => $escalatedTotal,
        ];
    }
}
