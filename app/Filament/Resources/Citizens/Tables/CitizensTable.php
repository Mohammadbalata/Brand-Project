<?php

namespace App\Filament\Resources\Citizens\Tables;

use App\Filament\Filters\LocationFilter;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CitizensTable
{
    public static function configure(Table $table): Table
    {

        return $table
            ->columns([
                TextColumn::make('national_id')
                    ->label(__('app.national_id'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label(__('app.full_name'))
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('avatar')
                    ->label(__('app.avatar'))
                    ->circular(),
                TextColumn::make('phone_number')
                    ->label(__('app.phone_number'))
                    ->searchable(),

                TextColumn::make('email')
                    ->label(__('app.email'))
                    ->searchable(),
                ToggleColumn::make('is_active')
                    ->label(__('app.is_active')),
                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('gender')
                    ->label(__('app.gender'))
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('verification_status')
                    ->label(__('app.verification_status'))
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                LocationFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                ]),
            ]);
    }
}
