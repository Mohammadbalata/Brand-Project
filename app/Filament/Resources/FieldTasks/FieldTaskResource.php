<?php

namespace App\Filament\Resources\FieldTasks;

use App\Filament\Resources\FieldTasks\Pages\CreateFieldTask;
use App\Filament\Resources\FieldTasks\Pages\EditFieldTask;
use App\Filament\Resources\FieldTasks\Pages\ListFieldTasks;
use App\Filament\Resources\FieldTasks\Pages\ViewFieldTask;
use App\Filament\Resources\FieldTasks\Schemas\FieldTaskForm;
use App\Filament\Resources\FieldTasks\Tables\FieldTasksTable;
use App\Models\FieldTask;
use BackedEnum, UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FieldTaskResource extends Resource
{
    protected static ?string $model = FieldTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    public static function getNavigationGroup(): ?string
    {
        return __('app.field_teams');
    }

    protected static ?string $recordTitleAttribute = 'FieldTask';
    public static function getModelLabel(): string
    {
        return __('app.field_task');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.field_tasks');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.field_tasks');
    }
    public static function form(Schema $schema): Schema
    {
        return FieldTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldTasksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\FieldTaskReportsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFieldTasks::route('/'),
            'create' => CreateFieldTask::route('/create'),
            // 'edit' => EditFieldTask::route('/{record}/edit'),
            'view' => ViewFieldTask::route('/{record}/view'),
        ];
    }
}
