<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id')) // New translation key
                    ->sortable(),

                TextColumn::make('name')
                    ->label(__('app.name'))
                    ->searchable(),

                TextColumn::make('email')
                    ->label(__('app.email'))
                    ->searchable(),
                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role_string')
                    ->label(__('app.roles'))
                    ->getStateUsing(fn($record) => $record->roles?->pluck('name')->join(', ')),

                ToggleColumn::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn(User $record) =>
                        Auth::id() === $record->id
                            || ! Auth::user()?->can('Update:User')
                            || $record->is_super_admin
                    ),

                TextColumn::make('created_at')
                    ->label(__('app.created_at')) // New translation key
                    ->date(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label(__('app.is_active'))
                    ->options([
                        1 => __('app.active'),   // New translation key
                        0 => __('app.inactive'), // New translation key
                    ]),

                SelectFilter::make('roles')
                    ->label(__('app.roles'))
                    ->relationship('roles', 'name')
                    ->multiple(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()->visible(
                    auth()->user()->can('Delete:User')
                ),
                ExportBulkAction::make(),
            ]);
    }
}
