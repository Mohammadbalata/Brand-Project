<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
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

                IconColumn::make('is_approved')
                    ->label(__('app.approved')),

                TextColumn::make('user.name')
                    ->label(__('app.recommended_by')),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([])
            ->recordActions([
                Action::make('approve')
                    ->label(__('app.approve'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => checkPermission('Approve:Recommendation') && !$record->is_approved)
                    ->requiresConfirmation()
                    ->schema(fn($record) => $record->type === \App\Enums\RecommendationTypes::ACTIVATE_FIELD_TASK ? [
                        \Filament\Forms\Components\Select::make('team_id')
                            ->label(__('app.field_team'))
                            ->options(function () use ($record) {
                                return \App\Models\FieldTeam::where('is_active', true)
                                    ->where('neighborhood_id', $record->damageReport->neighborhood_id)
                                    ->pluck('name', 'id');
                            })
                            ->required()
                            ->searchable(),
                        \Filament\Forms\Components\Select::make('priority')
                            ->label(__('app.priority'))
                            ->options(\App\Enums\FieldTaskPriority::options())
                            ->required()
                            ->default(\App\Enums\FieldTaskPriority::MEDIUM),
                        \Filament\Forms\Components\Textarea::make('reason')
                            ->label(__('app.reason'))
                            ->maxLength(500),
                    ] : [
                        \Filament\Forms\Components\Textarea::make('reason')
                            ->label(__('app.reason'))
                            ->maxLength(500),
                    ])
                    ->action(function ($record, array $data) {
                        app(\App\Services\RecommendationService::class)->approveRecommendation(
                            $record,
                            authPanelUser(),
                            $data['reason'] ?? '',
                            $data
                        );

                        \Filament\Notifications\Notification::make()
                            ->title(__('app.recommendation_approved_successfully'))
                            ->success()
                            ->send();
                    })
            ]);
    }
}
