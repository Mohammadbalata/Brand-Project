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
        return [
            'to_review' => Tab::make(__('app.pending_review'))
                ->modifyQueryUsing(function ($query) {

                    $user = authPanelUser();
                    // if ($user->hasRole('super_admin')) {
                    //     return $query;
                    // }
                    $map = [
                        'district_supervisor' => DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW,
                        'gis_reviewer' => DamageReportProcessStage::UNDER_GIS_REVIEW,
                        'general_supervisor' => DamageReportProcessStage::UNDER_GENERAL_SUPERVISOR_REVIEW,
                        'super_admin' => DamageReportProcessStage::UNDER_SYSTEM_ADMIN_REVIEW,
                    ];

                    $stage = collect($map)->get($user->getRoleNames()->first());

                    return $query->where('report_process_stage', $stage);
                }),

            'all' => Tab::make(__('app.all')),
        ];
    }
}
