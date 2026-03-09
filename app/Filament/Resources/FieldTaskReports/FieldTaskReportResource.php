<?php

namespace App\Filament\Resources\FieldTaskReports;

use App\Filament\Resources\FieldTaskReports\Pages\CreateFieldTaskReport;
use App\Filament\Resources\FieldTaskReports\Pages\EditFieldTaskReport;
use App\Filament\Resources\FieldTaskReports\Pages\ListFieldTaskReports;
use App\Filament\Resources\FieldTaskReports\Schemas\FieldTaskReportForm;
use App\Filament\Resources\FieldTaskReports\Tables\FieldTaskReportsTable;
use App\Models\FieldTaskReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FieldTaskReportResource extends Resource
{
    protected static ?string $model = FieldTaskReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'FieldTaskReport';

    // disable the resource and hide it 
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
    public static function canViewAny(): bool
    {
        return false;
    }




    


    public static function getNavigationGroup(): ?string
    {
        return __('app.field_teams');
    }

    public static function getModelLabel(): string
    {
        return __('app.field_task_report');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.field_task_reports');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.field_task_reports');
    }
    public static function form(Schema $schema): Schema
    {
        return FieldTaskReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldTaskReportsTable::configure($table);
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
            'index' => ListFieldTaskReports::route('/'),
            'create' => CreateFieldTaskReport::route('/create'),
            'edit' => EditFieldTaskReport::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
