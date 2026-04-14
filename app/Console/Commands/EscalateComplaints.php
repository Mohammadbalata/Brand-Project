<?php

namespace App\Console\Commands;

use App\Enums\AdminRoles;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\ComplaintEscalation;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class EscalateComplaints extends Command
{
    protected $signature = 'complaints:escalate';
    protected $description = 'Auto-escalate complaints that have exceeded their SLA deadline';

    private const SLA_HOURS = 72; // 3 days

    private const LEVEL_ROLES = [
        1 => AdminRoles::DISTRICT_SUPERVISOR->value,
        2 => AdminRoles::GENERAL_SUPERVISOR->value,
        3 => AdminRoles::SUPER_ADMIN->value,
    ];

    public function handle(): int
    {
        $complaints = Complaint::where('sla_deadline', '<=', now())
            ->whereIn('status', [
                ComplaintStatus::PENDING->value,
                ComplaintStatus::IN_PROGRESS->value,
            ])
            ->where('current_level', '<', 3)
            ->get();

        $escalatedCount = 0;

        foreach ($complaints as $complaint) {
            try {
                DB::transaction(function () use ($complaint, &$escalatedCount) {
                    // Lock the row to prevent double escalation
                    $locked = Complaint::where('id', $complaint->id)
                        ->where('sla_deadline', '<=', now())
                        ->where('current_level', '<', 3)
                        ->lockForUpdate()
                        ->first();

                    if (!$locked) {
                        return; // Already escalated by another process
                    }

                    $fromLevel = $locked->current_level;
                    $toLevel = $fromLevel + 1;
                    $previousAssignee = $locked->assigned_to_user_id;

                    // Find new assignee based on level
                    $newAssignee = $this->findAssignee($toLevel, $locked->neighborhood_id);

                    // Log escalation in complaint_escalations table
                    ComplaintEscalation::create([
                        'complaint_id' => $locked->id,
                        'from_level' => $fromLevel,
                        'to_level' => $toLevel,
                        'from_user_id' => $previousAssignee,
                        'to_user_id' => $newAssignee?->id,
                        'reason' => 'sla_deadline_exceeded',
                        'escalated_at' => now(),
                    ]);

                    // Update complaint
                    $locked->update([
                        'current_level' => $toLevel,
                        'assigned_to_user_id' => $newAssignee?->id,
                        'status' => ComplaintStatus::ESCALATED->value,
                        'sla_deadline' => $toLevel < 3
                            ? now()->addHours(self::SLA_HOURS)
                            : null, // No further escalation at level 3
                    ]);

                    // Audit log via AuditService
                    AuditService::logComplaintEscalation(
                        complaint: $locked,
                        fromLevel: $fromLevel,
                        toLevel: $toLevel,
                        reason: "SLA deadline exceeded — no response from level {$fromLevel}"
                    );

                    $escalatedCount++;
                });
            } catch (\Exception $e) {
                $this->error("Failed to escalate complaint #{$complaint->id}: {$e->getMessage()}");
            }
        }

        $this->info("Escalated {$escalatedCount} complaint(s).");
        return self::SUCCESS;
    }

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
