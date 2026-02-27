<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use App\Enums\GisFlagType;
use App\Services\GisService;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class GisFlagsRelationManager extends RelationManager
{
    protected static string $relationship = 'gisFlags';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.gis_flags');
    }
    public function getTableHeading(): string
    {
        return trans('app.gis_flags');
    }

    public static function getModelLabel(): string
    {
        return trans('app.gis_flag');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.gis_flags');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('flag_type')
                    ->badge()
                    ->label(__('app.flag_type')),
                TextColumn::make('comment')
                    ->wrap()
                    ->label(__('app.notes')),
                TextColumn::make('flaggedBy.name')
                    ->label(__('app.added_by')),
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->visible(checkPermission('Create:GisFlag'))
                    ->schema([
                        Select::make('flag_type')
                            ->label(__('app.flag_type'))
                            ->options(GisFlagType::options())
                            ->required(),
                        Textarea::make('comment')
                            ->label(__('app.notes'))
                            ->required(),
                    ])
                    ->using(function (array $data, string $model): Model {
                        return app(GisService::class)->createFlag(
                            $this->getOwnerRecord(),
                            authPanelUser(),
                            GisFlagType::from($data['flag_type']),
                            $data['comment']
                        );
                    })
            ]);
    }
}
