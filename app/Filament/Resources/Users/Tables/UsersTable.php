<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Notifications\Notification;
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

                TextColumn::make('role_string')
                    ->label(__('app.roles'))
                    ->getStateUsing(fn($record) => $record->roles?->pluck('name')->join(', ')),

                ToggleColumn::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn(User $record) =>
                        Auth::id() === $record->id
                            || ! checkPermission('Update:User')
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
                Action::make('customPermissions')
                    ->label(__('app.custom_permissions'))
                    ->icon('heroicon-o-key')
                    ->modalHeading(__('app.custom_permissions'))
                    ->modalDescription(__('app.additional_permissions_hint'))
                    ->visible(fn(User $record) => checkPermission('Update:User') && ! $record->is_super_admin)
                    ->schema([
                        UserForm::permissionsMatrix(),
                    ])
                    ->action(function (array $data, User $record): void {
                        $direct = EditUser::extractDirectPermissions($data, $record);

                        EditUser::syncDirectPermissions($record, $direct);

                        Notification::make()
                            ->success()
                            ->title(__('app.custom_permissions'))
                            ->send();
                    }),
            ])
            ->toolbarActions([
                // DeleteBulkAction::make()->visible(
                //     checkPermission('Delete:User')
                // ),
                // ExportBulkAction::make(),
            ]);
    }
}
