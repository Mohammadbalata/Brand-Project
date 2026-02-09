<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Actions\CreateAction;
use App\Enums\IssueType;
use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class GisReviewRelationManager extends RelationManager
{
    protected static string $relationship = 'gisReviews';
    public function isReadOnly(): bool
    {
        return false;
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.gis_reviews');
    }
    public function getTableHeading(): string
    {
        return trans('app.gis_reviews');
    }

    public static function getModelLabel(): string
    {
        return trans('app.gis_review');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.gis_reviews');
    }



    // protected static ?string $relatedResource = DamageReportResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id')),
                TextColumn::make('issue_type')
                    ->badge(),

                TextColumn::make('suggested_latitude')
                    ->label(__('app.suggested_latitude')),

                TextColumn::make('suggested_longitude')
                    ->label(__('app.suggested_longitude')),

                TextColumn::make('notes')
                    ->label(__('app.notes')),

                TextColumn::make('user.name')
                    ->label(__('app.added_by')),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()->visible(fn() => auth()->user()->hasRole('gis_reviewer'))
                    ->schema([
                        Select::make('issue_type')
                            ->label(__('app.issue_type'))
                            ->options(IssueType::options())
                            ->required(),
                        TextInput::make('suggested_latitude')
                            ->label(__('app.suggested_latitude'))
                            ->numeric()
                            ->required(),
                        TextInput::make('suggested_longitude')
                            ->label(__('app.suggested_longitude'))
                            ->numeric()
                            ->required(),
                        Textarea::make('notes')
                            ->label(__('app.notes'))
                            ->required(),
                    ])

            ]);
    }
}
