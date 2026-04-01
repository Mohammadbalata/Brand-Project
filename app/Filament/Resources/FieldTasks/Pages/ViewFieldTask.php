<?php

namespace App\Filament\Resources\FieldTasks\Pages;

use App\Filament\Resources\FieldTasks\FieldTaskResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewFieldTask extends ViewRecord
{
    protected static string $resource = FieldTaskResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('app.field_task'))
                ->components([
                    TextEntry::make('damage_report_id')
                        ->label(__('app.damage_report'))
                        ->state(fn($record) => $record->damageReport->report_code),
                    TextEntry::make('priority')
                        ->label(__('app.priority'))
                        ->state(fn($record) => $record->priority->getLabel()),
                    TextEntry::make('status')
                        ->label(__('app.status'))
                        ->state(fn($record) => $record->status->getLabel()),
                    TextEntry::make('activation_reason')
                        ->label(__('app.activation_reason'))
                        ->state(fn($record) => $record->activation_reason),
                    TextEntry::make('completed_at')
                        ->label(__('app.completed_at'))
                        ->state(fn($record) => $record->completed_at ? $record->completed_at->toDayDateTimeString() : __('app.not_completed')),
                    
                    TextEntry::make('sla_deadline')
                        ->label(__('app.sla_deadline'))
                        ->state(fn($record) => $record->sla_deadline->toDayDateTimeString()),
                    TextEntry::make('sla_violated')
                        ->label(__('app.sla_violated'))
                        ->state(fn($record) => $record->sla_violated ? __('app.yes') : __('app.no')),
                ])
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
