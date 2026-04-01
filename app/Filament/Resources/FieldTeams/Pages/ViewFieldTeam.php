<?php

namespace App\Filament\Resources\FieldTeams\Pages;

use App\Filament\Resources\FieldTeams\FieldTeamResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewFieldTeam extends ViewRecord
{
    protected static string $resource = FieldTeamResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('app.field_team'))
                ->components([
                    TextEntry::make('name')
                        ->label(__('app.feild_team_name')),
                    IconEntry::make('is_active')
                        ->label(__('app.is_active'))
                        ->boolean(),
                    TextEntry::make('members_count')
                    ->label(__('app.members'))
                    ->state(fn($record) => $record->members()->count()),
                    TextEntry::make('created_at')
                        ->label(__('app.created_at'))
                        ->dateTime(),
                    TextEntry::make('updated_at')
                        ->label(__('app.updated_at'))
                        ->dateTime(),
                ]),

            Section::make(__('app.members'))
                ->components([
                    RepeatableEntry::make('members')
                        ->hiddenLabel()
                        ->schema([
                            TextEntry::make('user.name')
                                ->label(__('app.name')),
                            TextEntry::make('role')
                                ->badge()
                                ->label(__('app.role')),
                        ])
                        ->columns(2),
                ]),
        ]);
    }
    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
