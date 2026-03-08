<?php

namespace App\Filament\Resources\Complaints\Pages;

use App\Enums\ComplaintStatus;
use App\Filament\Resources\Complaints\ComplaintResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListComplaints extends ListRecords
{
    protected static string $resource = ComplaintResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make(__('app.complaint_pending'))
                ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::PENDING)),

            // 'in_progress' => Tab::make(__('app.complaint_in_progress'))
            //     ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::IN_PROGRESS)),

            'escalated' => Tab::make(__('app.complaint_escalated'))
                ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::ESCALATED)),

            // 'resolved' => Tab::make(__('app.complaint_resolved'))
            //     ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::RESOLVED)),

            // 'rejected' => Tab::make(__('app.complaint_rejected'))
            //     ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::REJECTED)),

            // 'closed' => Tab::make(__('app.complaint_closed'))
            //     ->modifyQueryUsing(fn($query) => $query->where('status', ComplaintStatus::CLOSED)),

            'all' => Tab::make(__('app.all')),
        ];
    }
}
