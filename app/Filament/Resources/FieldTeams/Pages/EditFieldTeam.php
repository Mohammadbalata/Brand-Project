<?php

namespace App\Filament\Resources\FieldTeams\Pages;

use App\Filament\Resources\FieldTeams\FieldTeamResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFieldTeam extends EditRecord
{
    protected static string $resource = FieldTeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }
}
