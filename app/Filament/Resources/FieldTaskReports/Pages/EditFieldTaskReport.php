<?php

namespace App\Filament\Resources\FieldTaskReports\Pages;

use App\Filament\Resources\FieldTaskReports\FieldTaskReportResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFieldTaskReport extends EditRecord
{
    protected static string $resource = FieldTaskReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
