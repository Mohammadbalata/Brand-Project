<?php


namespace App\Http\Controllers\Api\DamageReports;

use App\Http\Requests\DamageReports\CreateDamageReportRequest;
use App\Http\Requests\DamageReports\UpdateDamageReportRequest;
use App\Models\DamageReport;
use App\Services\DamageReportService;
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
        return $this->service->createDamageReport($request);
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
            $request,
            $damageReport
        );
    }
}

/*
<?php


namespace App\Http\Controllers\Api\DamageReports;

use App\Http\Requests\DamageReports\CreateDamageReportRequest;
use App\Http\Requests\DamageReports\UpdateDamageReportRequest;
use App\Models\DamageReport;
use App\Services\DamageReportService;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

class DamageReportController
{
    public function __construct(private DamageReportService $service) {}

    public function getMyDamageReports(Request $request)
    {
        $citizen = authUser();
        return $this->service->getMyDamageReports($citizen);
    }

    public function getById(DamageReport $damageReport)
    {
        return $this->service->getById($damageReport, authUser());
    }

    public function create(CreateDamageReportRequest $request)
    {
        return $this->service->create($request->validated(), $request->files, authUser());
    }

    public function track(string $reportCode)
    {
        return $this->service->track($reportCode);
    }

    public function update(
        DamageReport $damageReport,
        UpdateDamageReportRequest $request
    ) {

        return $this->service->update(
            $damageReport,
            $request->validated(),
            $request->files,
            authUser()
        );
    }
}

*/
