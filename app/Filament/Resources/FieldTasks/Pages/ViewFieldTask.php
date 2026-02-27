<?php

namespace App\Filament\Resources\FieldTasks\Pages;

use App\Filament\Resources\FieldTasks\FieldTaskResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFieldTask extends ViewRecord
{
    protected static string $resource = FieldTaskResource::class;

    
    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
