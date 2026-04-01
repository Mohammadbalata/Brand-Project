<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Enums\DamageReportProcessStage;
use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListDamageReports extends ListRecords
{
    protected static string $resource = DamageReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make()->visible(checkPermission('Create:DamageReport')),
        ];
    }


    public function getTabs(): array
    {
        if (authPanelUser()->is_super_admin) {
            return [];
        }
        return [
            'to_review' => Tab::make(__('app.pending_review'))
                ->modifyQueryUsing(function ($query) {
                    $user = authPanelUser();

                    if ($user->is_field_team_member) {
                        $team = $user->fieldTeam;
                        if ($team) {
                            return $query->whereHas('fieldTask', function ($q) use ($team) {
                                $q->where('field_tasks.assigned_team_id', $team->id);
                            });
                        }
                        return $query->whereRaw('1=0');
                    }

                    $map = [
                        'district_supervisor' => DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW,
                        'gis_reviewer' => DamageReportProcessStage::UNDER_GIS_REVIEW,
                        'general_supervisor' => DamageReportProcessStage::UNDER_GENERAL_SUPERVISOR_REVIEW,
                    ];

                    $stage = collect($map)->get($user->getRoleNames()->first());

                    if ($stage) {
                        return $query->where('report_process_stage', $stage);
                    }

                    return $query;
                }),

            'all' => Tab::make(__('app.all')),
        ];
    }
}
