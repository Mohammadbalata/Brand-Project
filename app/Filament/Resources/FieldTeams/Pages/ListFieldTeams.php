<?php

namespace App\Filament\Resources\FieldTeams\Pages;

use App\Filament\Resources\FieldTeams\FieldTeamResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFieldTeams extends ListRecords
{
    protected static string $resource = FieldTeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
