<?php

namespace App\Filament\Resources\Complaints\Pages;

use App\Filament\Actions\ComplaintEscalationActions;
use App\Filament\Actions\ComplaintSupervisorActions;
use App\Filament\Resources\Complaints\ComplaintResource;
use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Models\Complaint;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\HtmlString;

class ViewComplaint extends ViewRecord
{
    protected static string $resource = ComplaintResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ComplaintSupervisorActions::takeOwnership(),
            ComplaintSupervisorActions::respond(),
            ComplaintSupervisorActions::reject(),
            ComplaintSupervisorActions::addInternalNote(),
            ComplaintEscalationActions::escalate(),
            ComplaintEscalationActions::reopen(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ── Complaint Details ──
                Section::make(__('app.complaint_details'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('code')
                                ->label(__('app.complaint_code'))
                                ->copyable(),

                            TextEntry::make('status')
                                ->label(__('app.status'))
                                ->badge(),

                            TextEntry::make('type')
                                ->label(__('app.complaint_type'))
                                ->badge(),

                            TextEntry::make('current_level')
                                ->label(__('app.complaint_current_level'))
                                ->formatStateUsing(fn($state) => match ($state) {
                                    1 => __('app.district_supervisor'),
                                    2 => __('app.general_supervisor'),
                                    3 => __('app.system_admin'),
                                    default => $state,
                                }),
                        ]),

                        Grid::make(2)->schema([
                            TextEntry::make('created_at')
                                ->label(__('app.created_at'))
                                ->dateTime('Y-m-d H:i'),

                            TextEntry::make('sla_deadline')
                                ->label(__('app.complaint_sla_deadline'))
                                ->dateTime('Y-m-d H:i'),
                        ]),

                        TextEntry::make('description')
                            ->label(__('app.complaint_description'))
                            ->columnSpanFull(),
                    ]),

                // ── Citizen Info ──
                Section::make(__('app.citizen_information'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('citizen.full_name')
                                ->label(__('app.full_name')),

                            TextEntry::make('citizen.national_id')
                                ->label(__('app.national_id')),

                            TextEntry::make('citizen.phone_number')
                                ->label(__('app.phone_number')),
                        ]),
                    ])
                    ->collapsible(),

                // ── Linked Damage Report ──
                Section::make(__('app.linked_damage_report'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('damageReport.report_code')
                                ->label(__('app.report_code')),

                            TextEntry::make('damageReport.status')
                                ->label(__('app.status'))
                                ->badge(),

                            TextEntry::make('damageReport.address')
                                ->label(__('app.address')),
                        ]),
                    ])
                    ->collapsible()
                    ->visible(fn($record) => $record->damage_report_id !== null),

                // ── Assignment Info ──
                Section::make(__('app.complaint_assigned_to'))
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('assignedTo.name')
                                ->label(__('app.complaint_assigned_to')),

                            TextEntry::make('current_level')
                                ->label(__('app.complaint_current_level'))
                                ->formatStateUsing(fn($state) => match ($state) {
                                    1 => __('app.district_supervisor'),
                                    2 => __('app.general_supervisor'),
                                    3 => __('app.system_admin'),
                                    default => $state,
                                }),
                        ]),
                    ])
                    ->visible(fn($record) => $record->assigned_to_user_id !== null),

                // ── Supervisor Response ──
                Section::make(__('app.complaint_response_section'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('respondedBy.name')
                                ->label(__('app.complaint_responded_by')),

                            TextEntry::make('responded_at')
                                ->label(__('app.complaint_responded_at'))
                                ->dateTime('Y-m-d H:i'),

                            TextEntry::make('resolution_type')
                                ->label(__('app.complaint_resolution_type'))
                                ->badge(),
                        ]),

                        TextEntry::make('response')
                            ->label(__('app.complaint_response'))
                            ->columnSpanFull(),
                    ])
                    ->visible(fn($record) => $record->response !== null),

                // ── Escalation History ──
                Section::make(__('app.complaint_escalation_history'))
                    ->schema(function ($record) {
                        $escalations = $record->escalations;

                        if ($escalations->isEmpty()) {
                            return [
                                TextEntry::make('no_escalations')
                                    ->hiddenLabel()
                                    ->state(__('app.complaint_no_escalations')),
                            ];
                        }

                        $components = [];
                        foreach ($escalations as $i => $escalation) {
                            $components[] = Grid::make(4)->schema([
                                TextEntry::make("escalation_{$i}_from")
                                    ->label(__('app.complaint_from_level'))
                                    ->state("Level {$escalation->from_level}")
                                    ->hiddenLabel($i > 0),

                                TextEntry::make("escalation_{$i}_to")
                                    ->label(__('app.complaint_to_level'))
                                    ->state("Level {$escalation->to_level}")
                                    ->hiddenLabel($i > 0),

                                TextEntry::make("escalation_{$i}_reason")
                                    ->label(__('app.reason'))
                                    ->state($escalation->reason)
                                    ->hiddenLabel($i > 0),

                                TextEntry::make("escalation_{$i}_date")
                                    ->label(__('app.date'))
                                    ->state($escalation->escalated_at?->format('Y-m-d H:i'))
                                    ->hiddenLabel($i > 0),
                            ]);
                        }

                        return $components;
                    })
                    ->collapsible()
                    ->visible(fn($record) => $record->escalations()->exists()),

                // ── Internal Notes (Supervisor Only) ──
                Section::make(__('app.complaint_internal_notes'))
                    ->schema([
                        TextEntry::make('internal_notes')
                            ->label(__('app.complaint_internal_notes'))
                            ->columnSpanFull()
                            ->placeholder(__('app.complaint_no_internal_notes'))
                            ->formatStateUsing(fn($state) => new HtmlString(
                                nl2br(e($state ?? __('app.complaint_no_internal_notes')))
                            )),
                    ])
                    ->collapsible()
                    ->visible(fn() => checkPermission('ViewInternalNotes:Complaint')),
            ]);
    }
}
