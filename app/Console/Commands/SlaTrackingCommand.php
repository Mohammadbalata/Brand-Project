<?php

namespace App\Console\Commands;

use App\Enums\FieldTaskStatus;
use App\Models\FieldTask;
use App\Services\AuditService;
use Illuminate\Console\Command;

class SlaTrackingCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'sla:check';

    /**
     * The console command description.
     */
    protected $description = 'Check and flag overdue field tasks that have violated their SLA deadline';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $overdueTasks = FieldTask::whereNotNull('sla_deadline')
            ->where('sla_deadline', '<', now())
            ->where('sla_violated', false)
            ->whereNotIn('status', [
                FieldTaskStatus::COMPLETED->value,
                FieldTaskStatus::APPROVED->value,
            ])
            ->get();

        $count = 0;

        foreach ($overdueTasks as $task) {
            $task->update(['sla_violated' => true]);

            AuditService::log(
                logName: 'sla',
                event: 'sla_violated',
                subject: $task,
                properties: [
                    'sla_deadline' => $task->sla_deadline->toIso8601String(),
                    'current_status' => $task->status->value,
                    'damage_report_id' => $task->damage_report_id,
                ],
                reason: 'SLA deadline exceeded',
            );

            $count++;
        }

        $this->info("Flagged {$count} overdue field tasks with SLA violations.");

        return self::SUCCESS;
    }
}
