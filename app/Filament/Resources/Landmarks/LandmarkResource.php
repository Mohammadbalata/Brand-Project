<?php

namespace App\Filament\Resources\Landmarks;

use App\Filament\Resources\Landmarks\Pages\CreateLandmark;
use App\Filament\Resources\Landmarks\Pages\EditLandmark;
use App\Filament\Resources\Landmarks\Pages\ListLandmarks;
use App\Filament\Resources\Landmarks\Schemas\LandmarkForm;
use App\Filament\Resources\Landmarks\Tables\LandmarksTable;
use App\Models\Landmark;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LandmarkResource extends Resource
{
    protected static ?string $model = Landmark::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $recordTitleAttribute = 'Landmark';

    public static function getNavigationGroup(): ?string
    {
        return __('app.locations');
    }
    
    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    public static function getModelLabel(): string
    {
        return __('app.landmark');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.landmarks');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.landmarks');
    }
    public static function form(Schema $schema): Schema
    {
        return LandmarkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LandmarksTable::configure($table);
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
            'index' => ListLandmarks::route('/'),
            // 'create' => CreateLandmark::route('/create'),
            // 'edit' => EditLandmark::route('/{record}/edit'),
        ];
    }
}
