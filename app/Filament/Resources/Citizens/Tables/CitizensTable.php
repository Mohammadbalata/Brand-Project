<?php

namespace App\Filament\Resources\Citizens\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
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
                TextColumn::make('gender')
                    ->label(__('app.gender'))
                    ->badge(),
                TextColumn::make('verification_status')
                    ->label(__('app.verification_status'))
                    ->badge(),
                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    // EditAction::make(),
                    // ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
