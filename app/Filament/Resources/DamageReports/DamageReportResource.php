<?php

namespace App\Filament\Resources\DamageReports;

use App\Enums\DamageReportStatus;
use App\Filament\Resources\DamageReports\Pages\ListDamageReports;
use App\Filament\Resources\DamageReports\Pages\ViewDamageReport;
use App\Filament\Resources\DamageReports\RelationManagers\GisFlagsRelationManager;
use App\Filament\Resources\DamageReports\RelationManagers\NotesRelationManager;
use App\Filament\Resources\DamageReports\RelationManagers\RecommendationsRelationManager;
use App\Filament\Resources\DamageReports\RelationManagers\SpatialCorrectionRequestsRelationManager;
use App\Filament\Resources\DamageReports\Schemas\DamageReportForm;
use App\Filament\Resources\DamageReports\Tables\DamageReportsTable;
use App\Models\DamageReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class DamageReportResource extends Resource
{
    protected static ?string $model = DamageReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $recordTitleAttribute = 'DamageReport';

    public static function getModelLabel(): string
    {
        return __('app.damage_report');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.damage_reports');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.damage_reports');
    }






    public static function getEloquentQuery(): Builder
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // High-level roles and Super Admin see everything across all neighborhoods
        if ($user->is_super_admin) {
            return parent::getEloquentQuery();
        }

        // Default: filter by neighborhood
        return parent::getEloquentQuery()
            ->where('neighborhood_id', $user->neighborhood_id);
    }



    public static function form(Schema $schema): Schema
    {
        return DamageReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DamageReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ActivitiesRelationManager::class,
            RelationManagers\NotesRelationManager::class,
            RelationManagers\RecommendationsRelationManager::class,
            RelationManagers\GisFlagsRelationManager::class,
            RelationManagers\SpatialCorrectionRequestsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDamageReports::route('/'),
            // 'create' => CreateDamageReport::route('/create'),
            'view' => ViewDamageReport::route('/{record}'),
            // 'edit' => EditDamageReport::route('/{record}/edit'),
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
