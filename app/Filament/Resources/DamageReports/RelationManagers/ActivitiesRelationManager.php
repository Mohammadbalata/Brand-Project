<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Log';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.activity_log');
    }

    public function getTableHeading(): string
    {
        return trans('app.activity_log');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('description')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('app.date'))
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('causer.name')
                    ->label(__('app.user'))
                    ->default('System')
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label(__('app.action'))
                    ->formatStateUsing(function (string $state) {
                        $translationKey = "app.{$state}";
                        $translated = __($translationKey);
                        return $translated === $translationKey ? $state : $translated;
                    })
                    ->searchable(),

                Tables\Columns\TextColumn::make('properties.reason')
                    ->label(__('app.reason'))
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('properties')
                    ->label(__('app.details'))
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return null;
                        // dd($state);
                        // Ensure we have an array, handling Spatie Collections or JSON strings
                        $properties = $state;
                        if ($properties instanceof \Illuminate\Support\Collection) {
                            $properties = $properties->toArray();
                        } elseif (is_string($properties)) {
                            $properties = json_decode($properties, true);
                        }

                        if (!is_array($properties) || empty($properties)) return null;

                        $items = [];
                        foreach ($properties as $key => $value) {
                            // Skip plumbing fields already shown in other columns
                            if (in_array($key, ['reason', 'ip_address'])) continue;

                            // Handle nested automatic logs (attributes/old)
                            if (in_array($key, ['attributes', 'old']) && is_array($value)) {
                                $subItems = [];
                                foreach ($value as $subKey => $subVal) {
                                    $subLabel = __("app.{$subKey}");
                                    $subLabel = ($subLabel === "app.{$subKey}") ? $subKey : $subLabel;
                                    $subValDisplay = is_array($subVal) ? json_encode($subVal, JSON_UNESCAPED_UNICODE) : $subVal;
                                    $subItems[] = "<span class='text-gray-500'>{$subLabel}:</span> " . e($subValDisplay);
                                }
                                $displayValue = implode(', ', $subItems);
                            } else {
                                $displayValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
                            }

                            $label = __("app.{$key}");
                            $label = ($label === "app.{$key}") ? $key : $label;

                            $items[] = "<li><small class='font-bold uppercase text-[10px] text-gray-400'>{$label}:</small> <span class='text-xs'>{$displayValue}</span></li>";
                        }

                        if (empty($items)) return null;

                        return new HtmlString('<ul class="list-none p-0 m-0">' . implode('', $items) . '</ul>');
                    }),

                Tables\Columns\TextColumn::make('properties.ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}
