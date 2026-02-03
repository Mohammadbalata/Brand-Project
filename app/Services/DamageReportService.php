<?php

namespace App\Services;

use App\Enums\DamageReportStatus;
use App\Http\Requests\DamageReports\CreateDamageReportRequest;
use App\Http\Requests\DamageReports\UpdateDamageReportRequest;
use App\Models\DamageReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DamageReportService
{

    public function getMyDamageReports($citizen)
    {
        $reports = authUser()
            ->damageReports()->with('notes')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Damage reports retrieved successfully',
            'data'    => $reports,
        ], 200);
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

        // before war image
        if ($request->hasFile('before_war_image')) {
            $path = $request->file('before_war_image')
                ->store('before_war_images', 'public');

            $damageDetails['before_war_images'] = [
                'path' => $path,
                'url'  => url(Storage::url($path)),
            ];
        }

        // after war image
        if ($request->hasFile('after_war_image')) {
            $path = $request->file('after_war_image')
                ->store('after_war_images', 'public');

            $damageDetails['after_war_image'] = [
                'path' => $path,
                'url'  => url(Storage::url($path)),
            ];
        }

        // ownership documents (keep same name)
        if ($request->hasFile('owner_ship_documents')) {
            $documents = [];

            foreach ($request->file('owner_ship_documents') as $file) {
                $path = $file->store('owner_ship_documents', 'public');

                $documents[] = [
                    'path' => $path,
                    'url'  => url(Storage::url($path)),
                ];
            }

            $damageDetails['owner_ship_documents'] = $documents;
        }

        // create damage report
        $damageReport = DB::transaction(function () use ($validated, $damageDetails) {
            return DamageReport::create([
                'citizen_id'           => authUser()->id,
                'neighborhood_id'      => $validated['neighborhood_id'] ?? null,
                'latitude'             => $validated['latitude'] ?? null,
                'longitude'            => $validated['longitude'] ?? null,
                'address'              => $validated['address'] ?? null,
                'landmark'             => $validated['landmark'] ?? null,
                'description'          => $validated['description'] ?? null,
                'initial_damage_level' => $validated['initial_damage_level'] ?? null,
                'status'               => DamageReportStatus::SUBMITTED->value,
                'damage_details'       => $damageDetails,
            ]);
        });

        return response()->json([
            'message' => 'Damage report created successfully',
            'data'    => $damageReport,
        ], 201);
    }



    public function updateDamageReport(UpdateDamageReportRequest $request, DamageReport $damageReport)
    {
        if ($damageReport->citizen_id !== authUser()->id) {
            abort(403, 'Unauthorized');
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

        if ($request->hasFile('before_war_image')) {
            $path = $request->file('before_war_image')
                ->store('before_war_images', 'public');

            $damageDetails['before_war_images'] = [
                'path' => $path,
                'url'  => url(Storage::url($path)),
            ];
        }

        if ($request->hasFile('after_war_image')) {
            $path = $request->file('after_war_image')
                ->store('after_war_images', 'public');

            $damageDetails['after_war_image'] = [
                'path' => $path,
                'url'  => url(Storage::url($path)),
            ];
        }

        if ($request->hasFile('owner_ship_documents')) {
            $documents = $damageDetails['owner_ship_documents'] ?? [];

            foreach ($request->file('owner_ship_documents') as $file) {
                $path = $file->store('owner_ship_documents', 'public');

                $documents[] = [
                    'path' => $path,
                    'url'  => url(Storage::url($path)),
                ];
            }

            $damageDetails['owner_ship_documents'] = $documents;
        }

        $damageReport = DB::transaction(function () use ($damageReport, $validated, $damageDetails) {
            $damageReport->update([
                'neighborhood_id'      => $validated['neighborhood_id'] ?? $damageReport->neighborhood_id,
                'latitude'             => $validated['latitude'] ?? $damageReport->latitude,
                'longitude'            => $validated['longitude'] ?? $damageReport->longitude,
                'address'              => $validated['address'] ?? $damageReport->address,
                'landmark'             => $validated['landmark'] ?? $damageReport->landmark,
                'description'          => $validated['description'] ?? $damageReport->description,
                'initial_damage_level' => $validated['initial_damage_level'] ?? $damageReport->initial_damage_level,
                'damage_details'       => $damageDetails,
            ]);

            return $damageReport->fresh();
        });

        return response()->json([
            'message' => 'Damage report updated successfully',
            'data'    => $damageReport,
        ]);
    }



    public function trackDamageReport(string $reportCode)
    {
        $damageReport = DamageReport::where('report_code', $reportCode)
            ->with('neighborhood')
            ->first();

        if (!$damageReport) {
            return response()->json([
                'message' => 'Damage report not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Damage report retrieved successfully',
            'data'    => $damageReport,
        ], 200);
    }
}
