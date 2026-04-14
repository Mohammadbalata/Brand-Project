<?php


namespace App\Http\Controllers\Api\DamageReports;

use App\Http\Requests\DamageReports\CreateDamageReportRequest;
use App\Http\Requests\DamageReports\UpdateDamageReportRequest;
use App\Models\DamageReport;
use App\Services\DamageReports\DamageReportService;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

class DamageReportController
{
    public function __construct(private DamageReportService $service) {}

    public function getMyDamageReports(Request $request)
    {
        $citizen = Auth::guard('sanctum')->user();
        return $this->service->getMyDamageReports($citizen);
    }

    public function getDamageReportById(DamageReport $damageReport)
    {
        return $this->service->getDamageReportById($damageReport);
    }

    public function createDamageReport(CreateDamageReportRequest $request)
    {
        return $this->service->createDamageReport(
            $request,
            authUser()
        );
    }

    public function trackDamageReport(string $reportCode)
    {
        return $this->service->trackDamageReport($reportCode);
    }

    public function updateDamageReport(
        DamageReport $damageReport,
        UpdateDamageReportRequest $request
    ) {

        return $this->service->updateDamageReport(
            $damageReport,
            $request,
            authUser()
        );
    }
}