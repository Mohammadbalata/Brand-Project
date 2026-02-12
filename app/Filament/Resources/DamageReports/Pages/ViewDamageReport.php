<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Models\DamageReport;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
// use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Model;

class ViewDamageReport extends ViewRecord
{
    protected static string $resource = DamageReportResource::class;

    
    public function infolist(Schema $schema): Schema
    {


        return $schema->columns(1)->components([
            Section::make(__('app.report_details'))
                ->schema([
                    TextEntry::make('report_code')
                        ->label(__('app.report_code'))
                        ->copyable(),

                    TextEntry::make('status')
                        ->label(__('app.status'))
                        ->badge(),

                    TextEntry::make('citizen.full_name')
                        ->label(__('app.citizen')),
                   

                    TextEntry::make('neighborhood.name')
                        ->label(__('app.neighborhood')),

                    TextEntry::make('address')
                        ->label(__('app.address')),

                    TextEntry::make('landmark')
                        ->label(__('app.landmark')),

                    TextEntry::make('initial_damage_level')
                        ->label(__('app.initial_damage_level')),

                    TextEntry::make('description')
                        ->label(__('app.description'))
                        ->columnSpanFull(),

                ])
                ->columns(2),


            Section::make(__('app.damage_details'))
                ->schema([
                    KeyValueEntry::make('damage_details')
                        ->getStateUsing(function ($record) {

                            $state = $record->damage_details;

                            if (empty($state)) {
                                return [];
                            }

                            $result = [];

                            foreach ($state as $key => $value) {
                                $label = __('app.' . $key);

                                // Text
                                if (is_string($value) || is_numeric($value)) {
                                    $result[$label] = $value;
                                }

                                // Nested object
                                elseif (is_array($value) && array_keys($value) !== range(0, count($value) - 1)) {
                                    foreach ($value as $subKey => $subValue) {
                                        $subLabel = __('app.' . $subKey);
                                        $result[$subLabel] = $subValue;
                                    }
                                }
                            }

                            return $result;
                        }),
                ]),

            Section::make(__('app.damage_attachments'))
                ->schema([
                    Grid::make(2)
                        ->schema(function ($record) {
                            $attachments = $record->damageAttachments ?? [];
                            return collect($attachments)->map(
                                fn($attachment) => Grid::make(1)
                                    ->schema([
                                        $attachment['file_url'] && preg_match('/\.(jpg|jpeg|png|gif)$/i', $attachment['file_url'])
                                            ? ImageEntry::make('file_url')
                                            ->label(__('app.' . $attachment['category']))
                                            ->default($attachment['file_url'] ?? '')
                                            ->imageHeight(250)
                                            : FileUpload::make('file_url')
                                            ->label(__('app.' . $attachment['category']))
                                            ->default($attachment['file_url'] ?? '')
                                            ->downloadable(),
                                    ])
                            )->toArray();
                        }),
                ])
                ->columns(1),





        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make()->visible(
            //     auth()->user()->can('Update:DamageReport')
            // ),
        ];
    }
}
