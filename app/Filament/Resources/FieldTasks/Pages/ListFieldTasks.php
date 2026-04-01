<?php

namespace App\Filament\Resources\FieldTasks\Pages;

use App\Filament\Resources\FieldTasks\FieldTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFieldTasks extends ListRecords
{
    protected static string $resource = FieldTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
