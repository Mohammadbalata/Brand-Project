<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use App\Enums\SpatialCorrectionStatus;
use App\Services\GisService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SpatialCorrectionRequestsRelationManager extends RelationManager
{
    protected static string $relationship = 'spatialCorrectionRequests';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.spatial_correction_requests');
    }
    public function getTableHeading(): string
    {
        return trans('app.spatial_correction_requests');
    }

    public static function getModelLabel(): string
    {
        return trans('app.spatial_correction_request');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.spatial_correction_requests');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge(),
                TextColumn::make('old_latitude')->label(__('app.old_latitude')),
                TextColumn::make('old_longitude')->label(__('app.old_longitude')),
                TextColumn::make('new_latitude')->label(__('app.new_latitude')),
                TextColumn::make('new_longitude')->label(__('app.new_longitude')),
                TextColumn::make('proposer.name')->label(__('app.proposed_by')),
            ])
            ->headerActions([
                Action::make('propose')
                    ->label(__('app.propose_correction'))
                    ->visible(
                    checkPermission('Propose:SpatialCorrection')
                       )
                    ->schema([
                        TextInput::make('new_latitude')
                            ->label(__('app.new_latitude'))
                            ->required()
                            ->numeric(),
                        TextInput::make('new_longitude')
                            ->label(__('app.new_longitude'))
                            ->required()
                            ->numeric(),
                    ])
                    ->action(function (array $data) {
                        app(GisService::class)->proposeSpatialCorrection(
                            $this->getOwnerRecord(),
                            authPanelUser(),
                            (float) $data['new_latitude'],
                            (float) $data['new_longitude']
                        );
                    })
            ])
            ->recordActions([
                Action::make('approve')
                    ->label(__('app.approve'))
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->visible(
                        fn($record) =>
                        checkPermission('Approve:SpatialCorrection')
                            && $record->status === SpatialCorrectionStatus::PENDING
                    )
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        app(GisService::class)->approveSpatialCorrection($record, authPanelUser());
                    }),
                Action::make('reject')
                    ->label(__('app.reject'))
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(
                        fn($record) =>
                        checkPermission('Reject:SpatialCorrection')
                            && $record->status === SpatialCorrectionStatus::PENDING
                    )
                    ->schema([
                        Textarea::make('reason')
                            ->label(__('app.reject_reason'))
                            ->required()
                            ->maxLength(500),
                    ])
                    ->action(function ($record, array $data) {
                        app(GisService::class)->rejectSpatialCorrection($record, authPanelUser(), $data['reason']);
                    }),
            ]);
    }
}
