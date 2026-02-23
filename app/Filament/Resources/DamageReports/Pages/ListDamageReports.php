<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Enums\DamageReportStatus;
use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListDamageReports extends ListRecords
{
    protected static string $resource = DamageReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make()->visible(auth()->user()->can('Create:DamageReport')),
        ];
    }


    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('app.all')),
            'submitted' => Tab::make(__('app.submitted'))
                ->modifyQueryUsing(function ($query) {
                    $query->where('status', DamageReportStatus::SUBMITTED);
                }),
            'under_review' => Tab::make(__('app.under_review'))
                ->modifyQueryUsing(function ($query) {
                    // $query->whereHas('recommendations')->orWhereHas('notes');
                    $query->where('status', DamageReportStatus::UNDER_REVIEW);
                }),
            'need_completion' => Tab::make(__('app.need_completion'))
                ->modifyQueryUsing(function ($query) {
                    $query->where('status', DamageReportStatus::NEED_COMPLETION);
                }),
            'pre_approved' => Tab::make(__('app.pre_approved'))
                ->modifyQueryUsing(function ($query) {
                    $query->where('status', DamageReportStatus::PRE_APPROVED);
                }),
            'rejected' => Tab::make(__('app.rejected'))
                ->modifyQueryUsing(function ($query) {
                    $query->where('status', DamageReportStatus::REJECTED);
                }),


            // 'field_verification_required' => Tab::make(__('app.field_verification_required'))
            //     ->modifyQueryUsing(function ($query) {
            //         $query->where('status', DamageReportStatus::FIELD_VERIFICATION_REQUIRED);
            //     }),
            // 'field_verification_in_progress' => Tab::make(__('app.field_verification_in_progress'))
            //     ->modifyQueryUsing(function ($query) {
            //         $query->where('status', DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS);
            //     }),
            // 'field_verified' => Tab::make(__('app.field_verified'))
            //     ->modifyQueryUsing(function ($query) {
            //         $query->where('status', DamageReportStatus::FIELD_VERIFIED);
            //     }),
            // 'approved' => Tab::make(__('app.approved'))
            //     ->modifyQueryUsing(function ($query) {
            //         $query->where('status', DamageReportStatus::APPROVED);
            //     }),
            // 'escalated' => Tab::make(__('app.escalated'))
            //     ->modifyQueryUsing(function ($query) {
            //         $query->where('status', DamageReportStatus::ESCALATED);
            //     }),
        ];
    }
}
