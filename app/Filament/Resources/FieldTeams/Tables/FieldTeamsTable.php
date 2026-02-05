<?php

namespace App\Filament\Resources\FieldTeams\Tables;

use App\Filament\Actions\AddMemberAction;
use App\Filament\Actions\RemoveMemberAction;
use Dom\Text;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FieldTeamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label(__('app.feild_team_name'))
                    ->searchable(),
                IconColumn::make('is_active')
                ->label(__('app.is_active'))

                    ->boolean(),
                TextColumn::make('members_count')
                    ->label(__('app.members'))
                    ->counts('members')
                    ->sortable(),
                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood')),
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('app.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    AddMemberAction::make(),
                    RemoveMemberAction::make(),
                ]),

                // EditAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
