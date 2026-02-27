<?php

namespace App\Filament\Resources\FieldTasks\RelationManagers;

use App\Enums\FieldVerificationResult;
use App\Enums\FinalDamageLevel;
use App\Models\FieldTask;
use App\Models\User;
use App\Services\FieldExecutionService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FieldTaskReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'reports';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.field_task_report');
    }
    public function getTableHeading(): string
    {
        return trans('app.field_task_report');
    }

    public static function getModelLabel(): string
    {
        return trans('app.field_task_report');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.field_task_reports');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('result')
                    ->label(__('app.result'))
                    ->badge(),
                TextColumn::make('final_damage_level')
                    ->label(__('app.final_damage_level'))
                    ->badge(),
                IconColumn::make('is_locked')
                    ->alignCenter()
                    ->boolean()
                    ->label(__('app.locked')),
                TextColumn::make('executor.name')
                    ->alignCenter()
                    ->label(__('app.executed_by')),
                TextColumn::make('created_at')
                    ->alignCenter()
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make('submit_report')
                    ->visible(fn() => $this->canUserSubmitReport($this->getOwnerRecord(), authPanelUser()))
                    ->schema([
                        Select::make('result')
                            ->label(__('app.result'))
                            ->options(FieldVerificationResult::options())
                            ->required(),
                        Select::make('final_damage_level')
                            ->label(__('app.final_damage_level'))
                            ->options(FinalDamageLevel::options())
                            ->required(),
                        Textarea::make('recommendations')
                            ->label(__('app.recommendations')),
                        FileUpload::make('photos')
                            ->multiple()
                            ->directory('field-reports-photos'),
                        TextInput::make('actual_latitude')
                            ->label(__('app.actual_latitude'))
                            ->numeric()->required(),
                        TextInput::make('actual_longitude')
                            ->label(__('app.actual_longitude'))
                            ->numeric()->required(),
                        DateTimePicker::make('arrived_at')
                            ->label(__('app.arrived_at'))
                            ->default(now())->required(),
                        DateTimePicker::make('left_at')
                            ->label(__('app.left_at'))
                            ->default(now())->required(),
                    ])
                    ->using(function (array $data, string $model): Model {
                        return app(FieldExecutionService::class)->submitFieldTaskReport(
                            $this->getOwnerRecord(),
                            authPanelUser(),
                            $data
                        );
                    })
            ])
            ->recordActions([
                Action::make('request_correction')
                    ->label(__('app.request_correction'))
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn($record) => $record->is_locked && checkPermission('Propose:SpatialCorrection'))
                    ->schema([
                        Textarea::make('reason')
                            ->label(__('app.correction_reason'))
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        app(FieldExecutionService::class)->requestCorrection($record, authPanelUser(), $data['reason']);

                        \Filament\Notifications\Notification::make()
                            ->title(__('app.correction_requested_successfully'))
                            ->success()
                            ->send();
                    })
            ]);
    }

    /**
     * Check if a user can submit a report for this task.
     * Rule: Must be the leader, must not have submitted a report already, and must have permission.
     */
    public function canUserSubmitReport(FieldTask $fieldTask, User $user): bool
    {
        $hasAlreadySubmitted = $fieldTask->reports()->where('submitted_by', $user->id)->exists();
        $isLeader = $fieldTask->leader?->id === $user->id;

        return !$hasAlreadySubmitted && checkPermission('Create:FieldTaskReport') && $isLeader;
    }
}
