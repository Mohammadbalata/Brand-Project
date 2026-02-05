<?php

namespace App\Filament\Resources\FieldTasks\Pages;

use App\Filament\Resources\FieldTasks\FieldTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFieldTask extends EditRecord
{
    protected static string $resource = FieldTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
