<?php

namespace App\Services\DamageReports;

use App\Enums\DamageReportProcessStage;
use App\Enums\DamageReportStatus;
use App\Http\Resources\DamageReportResource;
use App\Models\DamageReport;
use Illuminate\Support\Facades\DB;

class DamageReportService
{
    public function __construct(
        private readonly DamageAttachmentService $attachmentService,
    ) {}
    public function getMyDamageReports($citizen)
    {
        $reports = authUser()
            ->damageReports()
            ->with('notes', 'notes.user:id,name,email', 'notes.replies', 'damageAttachments')
            ->orderBy('created_at', 'desc')
            ->get();

        return jsonResponse(
            true,
            200,
            __('app.api.messages.my_damage_reports_retrieved_successfully'),
            ['damage_reports' => DamageReportResource::collection($reports)]
        );
    }

    public function getDamageReportById(DamageReport $damageReport)
    {
        $citizen = authUser();

        if ($damageReport->citizen_id !== $citizen->id) {
            return jsonResponse(
                false,
                403,
                __('app.api.messages.unauthorized'),
                []
            );
        }

        return jsonResponse(
            true,
            200,
            __('app.api.messages.damage_report_retrieved_successfully'),
            ['damage_report' => new DamageReportResource($damageReport)]
        );
    }

    public function createDamageReport($request, $citizen)
    {

        $data = $request->validated();

        $isValidLocation = isValidLocation(
            $data['governorate_id'] ?? null,
            $data['municipality_id'] ?? null,
            $data['neighborhood_id'] ?? null,
            $data['landmark_id'] ?? null
        );

        if (!$isValidLocation) {
            return errorResponse(
                __('app.api.messages.invalid_location'),
                400
            );
        }

        return DB::transaction(function () use ($data, $request, $citizen) {

            $damageReport = DamageReport::create([
                ...$this->mapBasicFields($data),
                'citizen_id' => $citizen->id,
                'status' => DamageReportStatus::SUBMITTED->value,
                'report_process_stage' => DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW->value,
                'damage_details' => $this->parseDamageDetails($data),
            ]);

            $this->attachmentService->handleAll($damageReport, $request);

            return successResponse(
                __('app.api.messages.damage_report_created_successfully'),
                ['damage_report' => $damageReport->load('damageAttachments')],
                201
            );
        });
    }


    public function updateDamageReport(DamageReport $damageReport, $request, $citizen)
    {
        if ($damageReport->citizen_id !== $citizen->id) {
            return errorResponse(
                __('app.api.messages.unauthorized'),
                403
            );
        }

        $data = $request->validated();

        $isValidLocation = isValidLocation(
            $data['governorate_id'] ?? $damageReport->governorate_id,
            $data['municipality_id'] ?? $damageReport->municipality_id,
            $data['neighborhood_id'] ?? $damageReport->neighborhood_id,
            $data['landmark_id'] ?? $damageReport->landmark_id
        );

        if (!$isValidLocation) {
            return errorResponse(
                __('app.api.messages.invalid_location'),
                400
            );
        }

        return DB::transaction(function () use ($damageReport, $data, $request) {

            $damageReport->update([
                ...$this->mapBasicFields($data, $damageReport),
                'damage_details' => $this->mergeDamageDetails($damageReport, $data),
            ]);


            $this->attachmentService->handleAll($damageReport, $request, true);

            return successResponse(
                __('app.api.messages.damage_report_updated_successfully'),
                ['damage_report' => $damageReport->fresh()->load('damageAttachments')]
            );
        });
    }


    public function trackDamageReport(string $reportCode)
    {
        $damageReport = DamageReport::where('report_code', $reportCode)
            ->with('neighborhood')
            ->first();

        if (!$damageReport) {
            return jsonResponse(
                false,
                404,
                __('app.api.messages.damage_report_not_found'),
            );
        }

        return jsonResponse(
            true,
            200,
            __('app.api.messages.damage_report_retrieved_successfully'),
            ['damage_report' => $damageReport]
        );
    }


    private function mapBasicFields(array $data, ?DamageReport $report = null): array
    {
        return [
            'latitude'        => $data['latitude'] ?? $report?->latitude,
            'longitude'       => $data['longitude'] ?? $report?->longitude,
            'neighborhood_id' => $data['neighborhood_id'] ?? $report?->neighborhood_id,
            'landmark_id'     => $data['landmark_id'] ?? $report?->landmark_id,
            'municipality_id' => $data['municipality_id'] ?? $report?->municipality_id,
            'governorate_id'  => $data['governorate_id'] ?? $report?->governorate_id,
            'address'         => $data['address'] ?? $report?->address,
        ];
    }

    private function parseDamageDetails(array $data): array
    {
        if (empty($data['damage_details'])) return [];

        return is_array($data['damage_details'])
            ? $data['damage_details']
            : json_decode($data['damage_details'], true) ?? [];
    }

    private function mergeDamageDetails(DamageReport $report, array $data): array
    {
        return array_merge(
            $report->damage_details ?? [],
            $this->parseDamageDetails($data)
        );
    }
}