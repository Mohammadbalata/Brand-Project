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
                TextColumn::make('id')->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role_string')
                    ->label('Roles')
                    ->getStateUsing(fn($record) => $record->roles?->pluck('name')->join(', ')),
                ToggleColumn::make('is_active')
                    ->disabled(fn(User $record) =>
                    Auth::id() === $record->id
                        || ! Auth::user()?->can('Update:User')
                        || $record->is_super_admin),
                TextColumn::make('created_at')->date(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
                SelectFilter::make('roles')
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
