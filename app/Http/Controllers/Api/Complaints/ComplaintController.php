<?php

namespace App\Http\Controllers\Api\Complaints;

use App\Http\Controllers\Controller;
use App\Http\Requests\Complaints\CreateComplaintRequest;
use App\Services\ComplaintService;
use Illuminate\Http\JsonResponse;

class ComplaintController extends Controller
{
    public function __construct(
        protected ComplaintService $complaintService
    ) {
    }

    /**
     * POST /api/complaints — Submit a new complaint.
     */
    public function store(CreateComplaintRequest $request): JsonResponse
    {
        $citizen = authUser();
        if ($citizen instanceof JsonResponse) {
            return $citizen;
        }

        return $this->complaintService->createComplaint($citizen, $request->validated());
    }

    /**
     * GET /api/complaints — List citizen's own complaints.
     */
    public function index(): JsonResponse
    {
        $citizen = authUser();
        if ($citizen instanceof JsonResponse) {
            return $citizen;
        }

        return $this->complaintService->getComplaintsForCitizen($citizen);
    }

    /**
     * GET /api/complaints/{complaint} — View complaint detail.
     */
    public function show(int $complaint): JsonResponse
    {
        $citizen = authUser();
        if ($citizen instanceof JsonResponse) {
            return $citizen;
        }

        return $this->complaintService->getComplaintForCitizen($citizen, $complaint);
    }

    /**
     * PUT /api/complaints/{complaint}/close — Close a resolved complaint.
     */
    public function close(int $complaint): JsonResponse
    {
        $citizen = authUser();
        if ($citizen instanceof JsonResponse) {
            return $citizen;
        }

        return $this->complaintService->closeComplaint($citizen, $complaint);
    }
}
