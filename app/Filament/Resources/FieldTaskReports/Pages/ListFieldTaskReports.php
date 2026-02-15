<?php

namespace App\Filament\Resources\FieldTaskReports\Pages;

use App\Filament\Resources\FieldTaskReports\FieldTaskReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFieldTaskReports extends ListRecords
{
    protected static string $resource = FieldTaskReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
