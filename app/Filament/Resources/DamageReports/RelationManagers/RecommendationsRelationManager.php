<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class RecommendationsRelationManager extends RelationManager
{
    protected static string $relationship = 'recommendations';
    public function isReadOnly(): bool
    {
        return false;
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.recommendations');
    }
    public function getTableHeading(): string
    {
        return trans('app.recommendations');
    }

    public static function getModelLabel(): string
    {
        return trans('app.recommendation');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.recommendations');
    }

    // protected static ?string $relatedResource = DamageReportResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->badge()
                    ->label(__('app.recommendation_type')),

                TextColumn::make('notes')
                    ->wrap()
                    ->label(__('app.notes')),

                TextColumn::make('user.name')
                    ->label(__('app.recommended_by')),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([]);
    }
}
