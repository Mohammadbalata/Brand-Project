<?php

namespace App\Http\Controllers;

use App\Enums\ComplaintStatus;
use App\Enums\ComplaintType;
use App\Enums\DamageReportStatus;
use App\Enums\FieldTaskStatus;
use App\Models\Citizen;
use App\Models\Complaint;
use App\Models\DamageReport;
use App\Models\FieldTask;
use App\Models\GisFlag;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class DashboardReportController extends Controller
{
    private Arabic $arabic;

    public function __construct()
    {
        $this->arabic = new Arabic();
    }

    public function download()
    {
        if (!checkPermission('View:GovernanceDashboard')) {
            abort(403);
        }

        // Force Arabic for PDF report
        $originalLocale = app()->getLocale();
        app()->setLocale('ar');

        $data = [
            'generatedAt' => now()->format('Y-m-d H:i'),
            'totalReports' => DamageReport::count(),
            'totalCitizens' => Citizen::count(),
            'totalFieldTasks' => FieldTask::count(),
            'totalComplaints' => Complaint::count(),
            'overdueFieldTasks' => FieldTask::where('sla_violated', true)->count(),
            'reportsByStatus' => $this->getReportsByStatus(),
            'slaPerformance' => $this->getSlaPerformance(),
            'gisConflictRate' => $this->getGisConflictRate(),
            'damageLevelDistribution' => $this->getDamageLevelDistribution(),
            'neighborhoodDistribution' => $this->getNeighborhoodDistribution(),
            'complaintsByStatus' => $this->getComplaintsByStatus(),
            'complaintsByType' => $this->getComplaintsByType(),
            'labels' => $this->getShapedLabels(),
        ];

        $pdf = Pdf::loadView('pdf.dashboard-report', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'تقرير_لوحة_المعلومات_' . now()->format('Y-m-d') . '.pdf';

        // Restore original locale
        app()->setLocale($originalLocale);

        return $pdf->download($filename);
    }

    /**
     * Process text for PDF rendering. Reshapes Arabic glyphs when in Arabic locale.
     */
    /**
     * Reshape Arabic text for proper DomPDF rendering.
     */
    private function shapeArabic(string $text): string
    {
        return $this->arabic->utf8Glyphs($text);
    }

    /**
     * Get all UI labels for the PDF, shaped for Arabic if needed.
     */
    private function getShapedLabels(): array
    {
        $keys = [
            'dashboard_report_title',
            'dashboard_report_subtitle',
            'dashboard_report_footer',
            'generated_at',
            'key_statistics',
            'total_reports',
            'total_citizens',
            'total_complaints',
            'total_field_tasks',
            'overdue_field_tasks',
            'flagged_reports',
            'reports_by_status',
            'status',
            'count',
            'damage_level_distribution',
            'level',
            'sla_performance',
            'violation_rate',
            'total_tasks',
            'completed_on_time',
            'sla_violations',
            'gis_conflict_rate',
            'conflict_rate',
            'neighborhood_distribution',
            'neighborhood',
            'complaints_by_status',
            'complaints_by_type',
            'complaint_type',
            'unknown',
        ];

        $labels = [];
        foreach ($keys as $key) {
            $labels[$key] = $this->shapeArabic(__('app.' . $key));
        }
        return $labels;
    }

    protected function getReportsByStatus(): array
    {
        $counts = [];
        foreach (DamageReportStatus::cases() as $status) {
            $counts[] = [
                'label' => $this->shapeArabic($status->getLabel()),
                'count' => DamageReport::where('status', $status->value)->count(),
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

    protected function getDamageLevelDistribution(): array
    {
        return DamageReport::groupBy('initial_damage_level')
            ->select('initial_damage_level', DB::raw('count(*) as count'))
            ->get()
            ->map(fn($item) => [
                'label' => $this->shapeArabic($item->initial_damage_level?->getLabel() ?? __('app.unknown')),
                'count' => $item->count,
            ])
            ->toArray();
    }

    protected function getNeighborhoodDistribution(): array
    {
        return DamageReport::join('neighborhoods', 'damage_reports.neighborhood_id', '=', 'neighborhoods.id')
            ->groupBy('neighborhoods.name')
            ->select('neighborhoods.name as label', DB::raw('count(*) as count'))
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(fn($item) => [
                'label' => $this->shapeArabic($item->label),
                'count' => $item->count,
            ])
            ->toArray();
    }

    protected function getComplaintsByStatus(): array
    {
        $counts = [];
        foreach (ComplaintStatus::cases() as $status) {
            $counts[] = [
                'label' => $this->shapeArabic($status->getLabel()),
                'count' => Complaint::where('status', $status->value)->count(),
            ];
        }
        return $counts;
    }

    protected function getComplaintsByType(): array
    {
        $counts = [];
        foreach (ComplaintType::cases() as $type) {
            $counts[] = [
                'label' => $this->shapeArabic($type->getLabel()),
                'count' => Complaint::where('type', $type->value)->count(),
            ];
        }
        return $counts;
    }
}
