<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDamageReport extends EditRecord
{
    protected static string $resource = DamageReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(
                auth()->user()->can('Delete:DamageReport')
            ),
            ForceDeleteAction::make()->visible(
                auth()->user()->can('ForceDelete:DamageReport')
            ),
            RestoreAction::make()->visible(
                auth()->user()->can('Restore:DamageReport')
            ),
        ];
    }
}
