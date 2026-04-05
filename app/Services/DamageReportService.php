<?php

namespace App\Services;

use App\Enums\DamageReportProcessStage;
use App\Enums\DamageReportStatus;
use App\Http\Requests\DamageReports\CreateDamageReportRequest;
use App\Http\Requests\DamageReports\UpdateDamageReportRequest;
use App\Http\Resources\DamageReportResource;
use App\Models\DamageAttachment;
use App\Models\DamageReport;
use App\Models\Governorate;
use App\Models\Landmark;
use App\Models\Municipality;
use App\Models\Neighborhood;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DamageReportService
{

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


    public function createDamageReport(CreateDamageReportRequest $request)
    {
        $validated = $request->validated();

        // extract damage_details (extra data)
        $damageDetails = [];
        if (!empty($validated['damage_details'])) {
            $damageDetails = is_array($validated['damage_details'])
                ? $validated['damage_details']
                : json_decode($validated['damage_details'], true) ?? [];
        }

        $isValidLocation = $this->isValidLocation(
            $validated['governorate_id'],
            $validated['municipality_id'],
            $validated['neighborhood_id'],
            $validated['landmark_id']
        );

        if (!$isValidLocation) {
            return jsonResponse(
                false,
                400,
                __('app.api.messages.invalid_location'),
                []
            );
        }


        // create damage report
        $damageReport = DB::transaction(function () use ($validated, $damageDetails) {
            return DamageReport::create([
                'citizen_id'           => authUser()->id,
                'neighborhood_id'      => $validated['neighborhood_id'] ?? null,
                'municipality_id'      => $validated['municipality_id'] ?? null,
                'governorate_id'       => $validated['governorate_id'] ?? null,
                'landmark_id'          => $validated['landmark_id'] ?? null,
                'latitude'             => $validated['latitude'] ?? null,
                'longitude'            => $validated['longitude'] ?? null,
                'address'              => $validated['address'] ?? null,
                'description'          => $validated['description'] ?? null,
                'initial_damage_level' => $validated['initial_damage_level'] ?? null,
                'status'               => DamageReportStatus::SUBMITTED->value,
                'report_process_stage' => DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW->value,
                'damage_details'       => $damageDetails,
            ]);
        });

        // before war image
        if ($request->hasFile('before_damage_image')) {
            $path = $request->file('before_damage_image')
                ->store('before_damage_images', config('filesystems.default'));


            DamageAttachment::create([
                'damage_report_id' => $damageReport->id,
                'file_path' => $path,
                'file_url' => url(Storage::url($path)),
                'file_type' => $request->file('before_damage_image')->getClientMimeType(),
                'category' => 'before_damage_image',
            ]);
        }

        // after war image
        if ($request->hasFile('after_damage_image')) {
            $path = $request->file('after_damage_image')
                ->store('after_damage_images', config('filesystems.default'));

            DamageAttachment::create([
                'damage_report_id' => $damageReport->id,
                'file_path' => $path,
                'file_url' => url(Storage::url($path)),
                'file_type' => $request->file('after_damage_image')->getClientMimeType(),
                'category' => 'after_damage_image',
            ]);
        }

        // ownership documents
        if ($request->hasFile('ownership_documents')) {
            foreach ($request->file('ownership_documents') as $file) {
                $path = $file->store('ownership_documents', config('filesystems.default'));

                DamageAttachment::create([
                    'damage_report_id' => $damageReport->id,
                    'file_path' => $path,
                    'file_url' => url(Storage::url($path)),
                    'file_type' => $file->getClientMimeType(),
                    'category' => 'ownership_documents',
                ]);
            }
        }

        $damageReport->load('damageAttachments');


        return jsonResponse(
            true,
            201,
            __('app.api.messages.damage_report_created_successfully'),
            ['damage_report' => $damageReport]
        );
    }



    public function updateDamageReport(UpdateDamageReportRequest $request, DamageReport $damageReport)
    {

        if ($damageReport->citizen_id !== authUser()->id) {
            return errorResponse(
                403,
                __('app.api.messages.unauthorized'),
            );
        }

        $validated = $request->validated();

        $damageDetails = is_array($damageReport->damage_details)
            ? $damageReport->damage_details
            : [];

        if (!empty($validated['damage_details'])) {
            $newDetails = is_array($validated['damage_details'])
                ? $validated['damage_details']
                : json_decode($validated['damage_details'], true) ?? [];

            $damageDetails = array_merge($damageDetails, $newDetails);
        }

        $isValidLocation = $this->isValidLocation(
            $validated['governorate_id'] ?? $damageReport->governorate_id,
            $validated['municipality_id'] ?? $damageReport->municipality_id,
            $validated['neighborhood_id'] ?? $damageReport->neighborhood_id,
            $validated['landmark_id'] ?? $damageReport->landmark_id
        );

        if (!$isValidLocation) {
            return jsonResponse(
                false,
                400,
                __('app.api.messages.invalid_location'),
                []
            );
        }

        if ($request->hasFile('before_damage_image')) {
            $path = $request->file('before_damage_image')
                ->store('before_damage_images', config('filesystems.default'));

            DamageAttachment::create([
                'damage_report_id' => $damageReport->id,
                'file_path' => $path,
                'file_url' => url(Storage::url($path)),
                'file_type' => $request->file('before_damage_image')->getClientMimeType(),
                'category' => 'before_damage_image',
            ]);

            $damageReport->damageAttachments()
                ->where('category', 'before_damage_image')
                ->where('file_path', '!=', $path)
                ->get()
                ->each(function ($oldAttachment) {
                    Storage::disk(config('filesystems.default'))->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                });
        }

        if ($request->hasFile('after_damage_image')) {
            $path = $request->file('after_damage_image')
                ->store('after_damage_images', config('filesystems.default'));

            DamageAttachment::create([
                'damage_report_id' => $damageReport->id,
                'file_path' => $path,
                'file_url' => url(Storage::url($path)),
                'file_type' => $request->file('after_damage_image')->getClientMimeType(),
                'category' => 'after_damage_image',
            ]);

            $damageReport->attachments()
                ->where('category', 'after_damage_image')
                ->where('file_path', '!=', $path)
                ->get()
                ->each(function ($oldAttachment) {
                    Storage::disk(config('filesystems.default'))->delete($oldAttachment->file_path);
                    $oldAttachment->delete();
                });
        }

        if ($request->hasFile('ownership_documentss')) {
            foreach ($request->file('ownership_documentss') as $file) {
                $path = $file->store('ownership_documentss', config('filesystems.default'));

                DamageAttachment::create([
                    'damage_report_id' => $damageReport->id,
                    'file_path' => $path,
                    'file_url' => url(Storage::url($path)),
                    'file_type' => $file->getClientMimeType(),
                    'category' => 'ownership_documents',
                ]);

                $damageReport->attachments()
                    ->where('category', 'ownership_documents')
                    ->where('file_path', '!=', $path)
                    ->get()
                    ->each(function ($oldAttachment) {
                        Storage::disk(config('filesystems.default'))->delete($oldAttachment->file_path);
                        $oldAttachment->delete();
                    });
            }
        }

        $damageReport = DB::transaction(function () use ($damageReport, $validated, $damageDetails) {
            $damageReport->update([
                'neighborhood_id'      => $validated['neighborhood_id'] ?? $damageReport->neighborhood_id,
                'municipality_id'      => $validated['municipality_id'] ?? $damageReport->municipality_id,
                'governorate_id'       => $validated['governorate_id'] ?? $damageReport->governorate_id,
                'landmark_id'          => $validated['landmark_id'] ?? $damageReport->landmark_id,
                'latitude'             => $validated['latitude'] ?? $damageReport->latitude,
                'longitude'            => $validated['longitude'] ?? $damageReport->longitude,
                'address'              => $validated['address'] ?? $damageReport->address,
                'description'          => $validated['description'] ?? $damageReport->description,
                'initial_damage_level' => $validated['initial_damage_level'] ?? $damageReport->initial_damage_level,
                'damage_details'       => $damageDetails,
            ]);

            return $damageReport->fresh();
        });


        $damageReport->load('damageAttachments');

        return jsonResponse(
            true,
            200,
            __('app.api.messages.damage_report_updated_successfully'),
            ['damage_report' => $damageReport]
        );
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

    private function isValidLocation($governorateId, $municipalityId, $neighborhoodId, $landmarkId)
    {
        if ($governorateId && !Governorate::where('id', $governorateId)->exists()) {
            return false;
        }

        if ($municipalityId && !Municipality::where('id', $municipalityId)
            ->when($governorateId, fn($q) => $q->where('governorate_id', $governorateId))
            ->exists()) {
            return false;
        }

        if ($neighborhoodId && !Neighborhood::where('id', $neighborhoodId)
            ->when($municipalityId, fn($q) => $q->where('municipality_id', $municipalityId))
            ->exists()) {
            return false;
        }

        if ($landmarkId && !Landmark::where('id', $landmarkId)
            ->when($neighborhoodId, fn($q) => $q->where('neighborhood_id', $neighborhoodId))
            ->exists()) {
            return false;
        }

        return true;
    }
}

/*

<?php

namespace App\Services;

use App\Enums\DamageReportProcessStage;
use App\Enums\DamageReportStatus;
use App\Models\DamageReport;
use Illuminate\Support\Facades\DB;

class DamageReportService
{
    public function __construct(
        protected DamageAttachmentService $attachmentService
    ) {}

    public function getMyDamageReports($citizen)
    {
        $reports = $citizen->damageReports()
            ->with(['notes.user:id,name,email', 'notes.replies', 'damageAttachments'])
            ->latest()
            ->get();

        return successResponse(
            __('app.api.messages.my_damage_reports_retrieved_successfully'),
            ['damage_reports' => $reports]
        );
    }

    public function getById(DamageReport $damageReport, $citizen)
    {
        if ($damageReport->citizen_id !== $citizen->id) {
            return errorResponse(__('app.api.messages.damage_report_not_found'), 403);
        }

        $damageReport->load(['notes.user:id,name,email', 'notes.replies', 'damageAttachments']);

        return successResponse(
            __('app.api.messages.damage_report_retrieved_successfully'),
            ['damage_report' => $damageReport]
        );
    }

    public function create(array $data, $files, $citizen)
    {
        return DB::transaction(function () use ($data, $files, $citizen) {

            $damageReport = DamageReport::create([
                ...$this->mapBasicFields($data),
                'citizen_id' => $citizen->id,
                'status' => DamageReportStatus::SUBMITTED->value,
                'report_process_stage' => DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW->value,
                'damage_details' => $this->parseDamageDetails($data),
            ]);

            $this->attachmentService->handleAll($damageReport, $files);

            return successResponse(
                __('app.api.messages.damage_report_created_successfully'),
                ['damage_report' => $damageReport->load('damageAttachments')],
                201
            );
        });
    }

    public function update(DamageReport $damageReport, array $data, $files, $citizen)
    {
        if ($damageReport->citizen_id !== $citizen->id) {
            abort(403);
        }

        return DB::transaction(function () use ($damageReport, $data, $files) {

            $damageReport->update([
                ...$this->mapBasicFields($data, $damageReport),
                'damage_details' => $this->mergeDamageDetails($damageReport, $data),
            ]);

            $this->attachmentService->handleAll($damageReport, $files, true);

            return successResponse(
                __('app.api.messages.damage_report_updated_successfully'),
                ['damage_report' => $damageReport->fresh()->load('damageAttachments')]
            );
        });
    }

    public function track(string $reportCode)
    {
        $report = DamageReport::where('report_code', $reportCode)
            ->with('neighborhood')
            ->first();

        if (!$report) {
            return errorResponse(__('app.api.messages.damage_report_not_found'), 404);
        }

        return successResponse(
            __('app.api.messages.damage_report_retrieved_successfully'),
            ['damage_report' => $report]
        );
    }

    // ========================
    // Helpers (SRP)
    // ========================

    private function mapBasicFields(array $data, ?DamageReport $report = null): array
    {
        return [
            'neighborhood_id' => $data['neighborhood_id'] ?? $report?->neighborhood_id,
            'latitude'        => $data['latitude'] ?? $report?->latitude,
            'longitude'       => $data['longitude'] ?? $report?->longitude,
            'address'         => $data['address'] ?? $report?->address,
            'landmark'        => $data['landmark'] ?? $report?->landmark,
            'description'     => $data['description'] ?? $report?->description,
            'initial_damage_level' => $data['initial_damage_level'] ?? $report?->initial_damage_level,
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
*/
