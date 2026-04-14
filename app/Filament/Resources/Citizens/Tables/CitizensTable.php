<?php

namespace App\Filament\Resources\Citizens\Tables;

use App\Models\Neighborhood;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
                SelectFilter::make('neighborhood_id')
                    ->label(__('app.neighborhood'))
                    ->options(
                        Neighborhood::all()->pluck('name', 'id')->toArray(),
                    )
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn(Builder $query, $value): Builder => $query->where('current_location->neighborhood->id', $value)
                        );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                //    EditAction::make(),
                    // ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                  //  DeleteBulkAction::make(),
                ]),
            ]);
    }
}
