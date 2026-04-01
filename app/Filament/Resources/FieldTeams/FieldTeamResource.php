<?php

namespace App\Filament\Resources\FieldTeams;

use App\Filament\Resources\FieldTeams\Pages\CreateFieldTeam;
use App\Filament\Resources\FieldTeams\Pages\EditFieldTeam;
use App\Filament\Resources\FieldTeams\Pages\ListFieldTeams;
use App\Filament\Resources\FieldTeams\Pages\ViewFieldTeam;
use App\Filament\Resources\FieldTeams\Schemas\FieldTeamForm;
use App\Filament\Resources\FieldTeams\Tables\FieldTeamsTable;
use App\Models\FieldTeam;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FieldTeamResource extends Resource
{
    protected static ?string $model = FieldTeam::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;
    protected static ?string $recordTitleAttribute = 'FieldTeam';

    public static function getNavigationGroup(): ?string
    {
        return __('app.field_teams');
    }

    public static function getModelLabel(): string
    {
        return __('app.field_team');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.field_teams');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.field_teams');
    }

    public static function form(Schema $schema): Schema
    {
        return FieldTeamForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldTeamsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFieldTeams::route('/'),
            'create' => CreateFieldTeam::route('/create'),
            'edit' => EditFieldTeam::route('/{record}/edit'),
            'view' => ViewFieldTeam::route('/{record}'),
        ];
    }
}
