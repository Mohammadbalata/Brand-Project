<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Enums\DamageReportStatus;
use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Support\Facades\Auth;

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
            'pending_review' => Tab::make(__('app.pending_review'))
                ->modifyQueryUsing(function ($query) {
                    $query->whereDoesntHave('reviews', function ($query) {
                        $query->where('reviewed_by', authPanelUser()->id);
                    });
                }),

            'damage_reports_under_review' => Tab::make(__('app.damage_reports_under_review'))
                ->modifyQueryUsing(function ($query) {
                    $query->whereHas('reviews', function ($query) {
                        $query->where('reviewed_by', authPanelUser()->id);
                    });
                }),
            'has_unapproved_recommendations' => Tab::make(__('app.has_unapproved_recommendations'))
                ->modifyQueryUsing(function ($query) {
                    $query->whereHas('recommendations', function ($query) {
                        $query->where('is_approved', false);
                    });
                }),
            'all' => Tab::make(__('app.all')),
        ];
    }
}
