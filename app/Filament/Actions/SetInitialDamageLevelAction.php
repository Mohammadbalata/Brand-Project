<?php

namespace App\Filament\Actions;

use App\Enums\InitialDamageLevel;
use App\Services\AuditService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class SetInitialDamageLevelAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'setInitialDamageLevel';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.set_initial_damage_level'))
            ->visible(checkPermission('SetInitialDamageLevel:DamageReport'))
            ->icon('heroicon-o-scale')
            ->schema([
                Select::make('initial_damage_level')
                    ->label(__('app.initial_damage_level'))
                    ->options(InitialDamageLevel::options())
                    ->required()
                    ->default(fn($record) => $record->initial_damage_level?->value),
                Textarea::make('notes')
                    ->label(__('app.notes'))
                    ->placeholder(__('app.note')),
            ])
            ->action(function (array $data, $record): void {
                $oldValue = $record->initial_damage_level?->value;
                $newValue = $data['initial_damage_level'];

                $record->update(['initial_damage_level' => $newValue]);

                // Log audit
                AuditService::log(
                    logName: 'damage_report',
                    event: 'initial_damage_level_updated',
                    subject: $record,
                    properties: [
                        'old_level' => $oldValue,
                        'new_level' => $newValue,
                    ],
                    reason: $data['notes']
                );

                Notification::make()
                    ->title(__('app.initial_damage_level_updated_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.set_initial_damage_level'))
            ->modalWidth('md');
    }
}
