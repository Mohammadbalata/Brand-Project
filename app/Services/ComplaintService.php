<?php

namespace App\Services;

use App\Enums\AdminRoles;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\Citizen;
use App\Models\DamageReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ComplaintService
{
    private const SLA_HOURS = 72; // 3 days

    private const LEVEL_ROLES = [
        1 => AdminRoles::DISTRICT_SUPERVISOR->value,
        2 => AdminRoles::GENERAL_SUPERVISOR->value,
        3 => AdminRoles::SUPER_ADMIN->value,
    ];

    /**
     * Create a new complaint.
     */
    public function createComplaint(Citizen $citizen, array $data)
    {
        // Verify the citizen owns the damage report
        $damageReport = DamageReport::where('id', $data['damage_report_id'])
            ->where('citizen_id', $citizen->id)
            ->first();

        if (!$damageReport) {
            return jsonResponse(false, 404, __('app.damage_report_not_found'));
        }

        // Prevent duplicate complaints (1 active complaint per damage_report per citizen)
        // Objections are not restricted; complaints are blocked only if a non-closed one exists
        $type = $data['type'] ?? 'COMPLAINT';

        if ($type === 'COMPLAINT') {
            $existingComplaint = Complaint::where('citizen_id', $citizen->id)
                ->where('damage_report_id', $data['damage_report_id'])
                ->where('type', 'COMPLAINT')
                ->where('status', '!=', ComplaintStatus::CLOSED)
                ->first();

            if ($existingComplaint) {
                if (in_array($existingComplaint->status, [ComplaintStatus::RESOLVED, ComplaintStatus::REJECTED])) {
                    return jsonResponse(false, 409, __('app.complaint_close_previous_first'));
                }
                return jsonResponse(false, 409, __('app.complaint_already_exists'));
            }
        }

        $complaint = DB::transaction(function () use ($citizen, $data, $damageReport) {
            // Find supervisor for level 1 assignment
            $neighborhoodId = $damageReport->neighborhood_id;
            $assignee = $this->findAssignee(1, $neighborhoodId);

            $complaint = Complaint::create([
                'citizen_id' => $citizen->id,
                'damage_report_id' => $data['damage_report_id'],
                'neighborhood_id' => $neighborhoodId,
                'description' => $data['description'],
                'type' => $data['type'] ?? 'COMPLAINT',
                'status' => ComplaintStatus::PENDING->value,
                'current_level' => 1,
                'assigned_to_user_id' => $assignee?->id,
                'sla_deadline' => now()->addHours(self::SLA_HOURS),
            ]);

            // Audit log
            AuditService::log(
                logName: 'complaint',
                event: 'complaint_submitted',
                subject: $complaint,
                properties: [
                    'damage_report_id' => $complaint->damage_report_id,
                    'neighborhood_id' => $complaint->neighborhood_id,
                ],
                reason: 'Citizen submitted a complaint'
            );

            return $complaint;
        });

        $complaint->load(['assignedTo:id,name', 'damageReport:id,report_code', 'escalations']);

        return jsonResponse(true, 201, __('app.complaint_submitted_successfully'), [
            'complaint' => $complaint,
        ]);
    }

    /**
     * List complaints for a citizen (paginated).
     */
    public function getComplaintsForCitizen(Citizen $citizen)
    {
        $complaints = Complaint::where('citizen_id', $citizen->id)
            ->with(['damageReport:id,report_code'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return jsonResponse(true, 200, __('app.complaints_retrieved_successfully'), [
            'complaints' => $complaints,
        ]);
    }

    /**
     * Get a single complaint detail for a citizen.
     */
    public function getComplaintForCitizen(Citizen $citizen, int $complaintId)
    {
        $complaint = Complaint::where('id', $complaintId)
            ->where('citizen_id', $citizen->id)
            ->with([
                'assignedTo:id,name',
                'damageReport:id,report_code,status',
                'escalations.fromUser:id,name',
                'escalations.toUser:id,name',
            ])
            ->first();

        if (!$complaint) {
            return jsonResponse(false, 404, __('app.complaint_not_found'));
        }

        return jsonResponse(true, 200, __('app.complaint_retrieved_successfully'), [
            'complaint' => $complaint,
        ]);
    }

    /**
     * Close a resolved complaint (by citizen).
     */
    public function closeComplaint(Citizen $citizen, int $complaintId)
    {
        $complaint = Complaint::where('id', $complaintId)
            ->where('citizen_id', $citizen->id)
            ->first();

        if (!$complaint) {
            return jsonResponse(false, 404, __('app.complaint_not_found'));
        }

        if ($complaint->status !== ComplaintStatus::RESOLVED) {
            return jsonResponse(false, 422, __('app.complaint_cannot_close'));
        }

        $oldStatus = $complaint->status->value;

        $complaint->update([
            'status' => ComplaintStatus::CLOSED->value,
            'closed_at' => now(),
        ]);

        // Audit log
        AuditService::logStatusChange(
            subject: $complaint,
            oldStatus: $oldStatus,
            newStatus: ComplaintStatus::CLOSED->value,
            reason: 'Complaint closed by citizen',
            logName: 'complaint'
        );

        return jsonResponse(true, 200, __('app.complaint_closed_successfully'), [
            'complaint' => $complaint,
        ]);
    }

    /**
     * Find the appropriate user to assign the complaint to based on level.
     */
    private function findAssignee(int $level, ?int $neighborhoodId): ?User
    {
        $roleName = self::LEVEL_ROLES[$level] ?? null;

        if (!$roleName) {
            return null;
        }

        $query = User::role($roleName)->where('is_active', true);

        // Level 1 (district_supervisor): match by neighborhood via pivot table
        if ($level === 1 && $neighborhoodId) {
            $query->whereHas('neighborhoods', function ($q) use ($neighborhoodId) {
                $q->where('neighborhoods.id', $neighborhoodId);
            });
        }

        $assignee = $query->first();

        // Fallback: if no supervisor found at this level, try the next level up
        if (!$assignee && $level < 3) {
            return $this->findAssignee($level + 1, $neighborhoodId);
        }

        return $assignee;
    }
}
