<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Enums\ResolutionType;
use App\Models\Complaint;
use App\Models\ComplaintEscalation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ComplaintResponseService
{
    /**
     * Supervisor takes ownership of a pending complaint.
     */
    public function takeOwnership(Complaint $complaint, ?int $userId = null): Complaint
    {
        $this->assertStatus($complaint, [ComplaintStatus::PENDING]);

        $userId = $userId ?? Auth::id();

        return DB::transaction(function () use ($complaint, $userId) {
            $complaint->update([
                'status' => ComplaintStatus::IN_PROGRESS,
                'assigned_to_user_id' => $userId,
            ]);

            AuditService::log(
                logName: 'complaint',
                event: 'complaint_ownership_taken',
                subject: $complaint,
                properties: [
                    'old_status' => ComplaintStatus::PENDING->value,
                    'new_status' => ComplaintStatus::IN_PROGRESS->value,
                    'assigned_to' => $userId,
                ],
                reason: 'Supervisor took ownership of complaint',
            );

            return $complaint->fresh();
        });
    }

    /**
     * Supervisor responds to and resolves the complaint.
     */
    public function respond(
        Complaint $complaint,
        string $response,
        ResolutionType $resolutionType,
        ?string $internalNotes = null,
    ): Complaint {
        $this->assertStatus($complaint, [ComplaintStatus::IN_PROGRESS, ComplaintStatus::ESCALATED]);

        $userId = Auth::id();

        return DB::transaction(function () use ($complaint, $response, $resolutionType, $internalNotes, $userId) {
            $oldStatus = $complaint->status;

            $updateData = [
                'status' => ComplaintStatus::RESOLVED,
                'response' => $response,
                'resolution_type' => $resolutionType,
                'responded_by' => $userId,
                'responded_at' => now(),
                'resolved_at' => now(),
            ];

            if ($internalNotes) {
                $updateData['internal_notes'] = $this->appendInternalNote(
                    $complaint->internal_notes,
                    $internalNotes,
                    $userId
                );
            }

            $complaint->update($updateData);

            AuditService::log(
                logName: 'complaint',
                event: 'complaint_resolved',
                subject: $complaint,
                properties: [
                    'old_status' => $oldStatus->value,
                    'new_status' => ComplaintStatus::RESOLVED->value,
                    'resolution_type' => $resolutionType->value,
                ],
                reason: 'Supervisor resolved complaint',
            );

            return $complaint->fresh();
        });
    }

    /**
     * Supervisor rejects the complaint with justification.
     */
    public function reject(Complaint $complaint, string $reason, ?string $internalNotes = null): Complaint
    {
        $this->assertStatus($complaint, [ComplaintStatus::IN_PROGRESS, ComplaintStatus::ESCALATED]);

        $userId = Auth::id();

        return DB::transaction(function () use ($complaint, $reason, $internalNotes, $userId) {
            $oldStatus = $complaint->status;

            $updateData = [
                'status' => ComplaintStatus::REJECTED,
                'response' => $reason,
                'responded_by' => $userId,
                'responded_at' => now(),
            ];

            if ($internalNotes) {
                $updateData['internal_notes'] = $this->appendInternalNote(
                    $complaint->internal_notes,
                    $internalNotes,
                    $userId
                );
            }

            $complaint->update($updateData);

            AuditService::log(
                logName: 'complaint',
                event: 'complaint_rejected',
                subject: $complaint,
                properties: [
                    'old_status' => $oldStatus->value,
                    'new_status' => ComplaintStatus::REJECTED->value,
                ],
                reason: 'Supervisor rejected complaint: ' . $reason,
            );

            return $complaint->fresh();
        });
    }

    /**
     * Supervisor escalates the complaint manually.
     * Creates an escalation record and bumps the level.
     */
    public function escalate(Complaint $complaint, string $reason, ?int $escalateToUserId = null): Complaint
    {
        $this->assertStatus($complaint, [ComplaintStatus::PENDING, ComplaintStatus::IN_PROGRESS]);

        $userId = Auth::id();

        return DB::transaction(function () use ($complaint, $reason, $escalateToUserId, $userId) {
            $fromLevel = $complaint->current_level;
            $toLevel = min($fromLevel + 1, 3);

            // Create escalation record
            ComplaintEscalation::create([
                'complaint_id' => $complaint->id,
                'from_level' => $fromLevel,
                'to_level' => $toLevel,
                'from_user_id' => $complaint->assigned_to_user_id,
                'to_user_id' => $escalateToUserId,
                'reason' => $reason,
                'escalated_at' => now(),
            ]);

            // Update complaint
            $complaint->update([
                'status' => ComplaintStatus::ESCALATED,
                'current_level' => $toLevel,
                'assigned_to_user_id' => $escalateToUserId,
                'sla_deadline' => $toLevel < 3 ? now()->addHours(72) : null,
            ]);

            AuditService::logComplaintEscalation(
                complaint: $complaint,
                fromLevel: $fromLevel,
                toLevel: $toLevel,
                reason: "Manual escalation: {$reason}",
            );

            return $complaint->fresh();
        });
    }

    /**
     * General supervisor reopens a resolved/rejected/closed complaint.
     */
    public function reopen(Complaint $complaint, string $reason): Complaint
    {
        $this->assertStatus($complaint, [ComplaintStatus::RESOLVED, ComplaintStatus::REJECTED, ComplaintStatus::CLOSED]);

        $userId = Auth::id();

        return DB::transaction(function () use ($complaint, $reason, $userId) {
            $oldStatus = $complaint->status;

            $complaint->update([
                'status' => ComplaintStatus::IN_PROGRESS,
                'assigned_to_user_id' => $userId,
                'response' => null,
                'resolution_type' => null,
                'responded_by' => null,
                'responded_at' => null,
                'resolved_at' => null,
                'internal_notes' => $this->appendInternalNote(
                    $complaint->internal_notes,
                    "Reopened: {$reason}",
                    $userId
                ),
            ]);

            AuditService::log(
                logName: 'complaint',
                event: 'complaint_reopened',
                subject: $complaint,
                properties: [
                    'old_status' => $oldStatus->value,
                    'new_status' => ComplaintStatus::IN_PROGRESS->value,
                ],
                reason: "Complaint reopened: {$reason}",
            );

            return $complaint->fresh();
        });
    }

    /**
     * Add an internal note without changing status.
     */
    public function addInternalNote(Complaint $complaint, string $note): Complaint
    {
        $userId = Auth::id();

        $complaint->update([
            'internal_notes' => $this->appendInternalNote(
                $complaint->internal_notes,
                $note,
                $userId
            ),
        ]);

        AuditService::log(
            logName: 'complaint',
            event: 'complaint_internal_note_added',
            subject: $complaint,
            properties: ['action' => 'internal_note'],
            reason: 'Internal note added',
        );

        return $complaint->fresh();
    }

    // ── Private Helpers ──

    /**
     * Validate that the complaint is in one of the allowed statuses.
     */
    private function assertStatus(Complaint $complaint, array $allowedStatuses): void
    {
        if (!in_array($complaint->status, $allowedStatuses)) {
            $allowed = implode(', ', array_map(fn($s) => $s->value, $allowedStatuses));
            throw new InvalidArgumentException(
                "Complaint #{$complaint->id} is in status [{$complaint->status->value}]. Allowed: [{$allowed}]"
            );
        }
    }

    /**
     * Append a timestamped note to the internal notes field.
     */
    private function appendInternalNote(?string $existingNotes, string $newNote, int $userId): string
    {
        $user = User::find($userId);
        $userName = $user?->name ?? "User #{$userId}";
        $timestamp = now()->format('Y-m-d H:i');
        $entry = "[{$timestamp}] {$userName}: {$newNote}";

        if ($existingNotes) {
            return $existingNotes . "\n---\n" . $entry;
        }

        return $entry;
    }
}
