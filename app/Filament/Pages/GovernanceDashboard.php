<?php

namespace App\Filament\Pages;

use App\Enums\DamageReportStatus;
use App\Enums\FieldTaskStatus;
use App\Models\DamageReport;
use App\Models\FieldTask;
use App\Models\GisFlag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class GovernanceDashboard extends BaseDashboard
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';



    protected string $view = 'filament.pages.governance-dashboard';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadReport')
                ->label(__('app.download_report'))
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->url(route('dashboard.report.pdf'))
                ->openUrlInNewTab()
                ->visible(fn() => checkPermission('View:GovernanceDashboard')),
        ];
    }

    protected function baseReportQuery(): Builder
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->is_super_admin) {
            return DamageReport::query();
        }

        return DamageReport::visibleTo($user);
    }

    protected function baseFieldTaskQuery(): Builder
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->is_super_admin) {
            return FieldTask::query();
        }

        $neighborhoodIds = $user->getAssignedNeighborhoodIds();

        if ($neighborhoodIds->isEmpty()) {
            return FieldTask::whereRaw('1 = 0');
        }

        return FieldTask::whereHas('damageReport', fn (Builder $q) =>
            $q->whereIn('neighborhood_id', $neighborhoodIds)
        );
    }

    public function getViewData(): array
    {
        return [
            'reportsByStatus' => $this->getReportsByStatus(),
            'slaPerformance' => $this->getSlaPerformance(),
            'gisConflictRate' => $this->getGisConflictRate(),
            'escalationStats' => $this->getEscalationStats(),
            'qcSamplingRate' => config('governance.qc_sampling_rate', 7),
            'totalReports' => $this->baseReportQuery()->count(),
            'totalFieldTasks' => $this->baseFieldTaskQuery()->count(),
            'overdueFieldTasks' => $this->baseFieldTaskQuery()->where('sla_violated', true)->count(),
            'reportsTrend' => $this->getReportsTrend(),
            'damageLevelDistribution' => $this->getDamageLevelDistribution(),
            'neighborhoodDistribution' => $this->getNeighborhoodDistribution(),
        ];
    }

    protected function getReportsByStatus(): array
    {
        $counts = [];
        foreach (DamageReportStatus::cases() as $status) {
            $counts[$status->value] = [
                'label' => $status->getLabel(),
                'count' => $this->baseReportQuery()->where('status', $status->value)->count(),
                'color' => $status->getColor(),
            ];
        }
        return $counts;
    }

    protected function getSlaPerformance(): array
    {
        $totalTasks = $this->baseFieldTaskQuery()->count();
        $violatedTasks = $this->baseFieldTaskQuery()->where('sla_violated', true)->count();
        $completedOnTime = $this->baseFieldTaskQuery()->whereIn('status', [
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
        $totalReports = $this->baseReportQuery()->count();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $flaggedQuery = GisFlag::query();

        if (!$user->is_super_admin) {
            $neighborhoodIds = $user->getAssignedNeighborhoodIds();
            if ($neighborhoodIds->isEmpty()) {
                return ['total_reports' => 0, 'flagged_reports' => 0, 'rate' => 0];
            }
            $flaggedQuery->whereHas('damageReport', fn (Builder $q) =>
                $q->whereIn('neighborhood_id', $neighborhoodIds)
            );
        }

        $flaggedReports = $flaggedQuery->distinct('damage_report_id')->count('damage_report_id');

        return [
            'total_reports' => $totalReports,
            'flagged_reports' => $flaggedReports,
            'rate' => $totalReports > 0 ? round(($flaggedReports / $totalReports) * 100, 1) : 0,
        ];
    }

    protected function getEscalationStats(): array
    {
        $escalatedTotal = $this->baseReportQuery()->where('status', DamageReportStatus::ESCALATED->value)->count();

        return [
            'total' => $escalatedTotal,
            'pending' => $escalatedTotal,
        ];
    }

    protected function getReportsTrend(): array
    {
        $days = 7;
        $trend = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = $this->baseReportQuery()->whereDate('created_at', $date)->count();
            $trend[] = [
                'date' => now()->subDays($i)->format('M d'),
                'count' => $count,
            ];
        }
        return $trend;
    }

    protected function getDamageLevelDistribution(): array
    {
        return $this->baseReportQuery()
            ->groupBy('initial_damage_level')
            ->select('initial_damage_level', DB::raw('count(*) as count'))
            ->get()
            ->map(fn($item) => [
                'label' => $item->initial_damage_level?->getLabel() ?? 'Unknown',
                'count' => $item->count,
                'color' => $item->initial_damage_level?->getColor() ?? 'gray',
            ])
            ->toArray();
    }

    protected function getNeighborhoodDistribution(): array
    {
        return $this->baseReportQuery()
            ->join('neighborhoods', 'damage_reports.neighborhood_id', '=', 'neighborhoods.id')
            ->groupBy("neighborhoods.name")
            ->select("neighborhoods.name as label", DB::raw('count(*) as count'))
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->toArray();
    }
}
