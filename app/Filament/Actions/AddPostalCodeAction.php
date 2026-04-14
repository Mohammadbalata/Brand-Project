<?php

namespace App\Filament\Actions;

use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Models\DamageReport;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class AddPostalCodeAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'add postal code';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.add_postal_code'))
            ->visible(checkPermission('AddPostalCode:DamageReport'))
            ->icon('heroicon-o-plus')
            ->color('info')
            ->schema([
                TextInput::make('postal_code')
                    ->label(__('app.postal_code'))
                    ->required(),
            ])
            ->action(function (array $data, DamageReport $record) {
                $postalCode = $data['postal_code'];

                $duplicateCount = DamageReport::where('postal_code', $postalCode)
                    ->where('id', '!=', $record->id)
                    ->count();

                if ($duplicateCount > 0) {
                    Notification::make()
                        ->title(__('app.postal_code_already_exists'))
                        ->body(__('app.damage_reports_with_same_postal_code', ['count' => $duplicateCount]))
                        ->danger()
                        ->persistent()
                        ->actions([
                            Action::make('view_damage_reports')
                                ->label(__('app.view_damage_reports'))
                                ->color('info')
                                ->url(
                                    DamageReportResource::getUrl('index') .
                                        '?filters[postal_code][postal_code]=' . $data['postal_code']
                                ),
                            Action::make('continue_anyway')
                                ->label(__('app.continue_anyway'))
                                ->color('warning')
                                ->close()
                                ->dispatch('forceUpdatePostalCode', [
                                    'recordId' => $record->id,
                                    'postalCode' => $postalCode,
                                ]),
                        ])
                        ->send();

                    return;
                }

                $record->update(['postal_code' => $postalCode]);

                Notification::make()
                    ->title(__('app.postal_code_added_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.add_postal_code_modal_heading'))
            ->modalSubmitActionLabel(__('app.add_postal_code_modal_submit_action_label'))
            ->modalWidth('md');
    }
}
