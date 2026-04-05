<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Infolists;
use Illuminate\Database\Eloquent\Model;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('app.interactive_window');
    }

    public function getTableHeading(): string
    {
        return trans('app.interactive_window');
    }

    public static function getModelLabel(): string
    {
        return trans('app.note');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.interactive_window');
    }

    // protected static ?string $relatedResource = DamageReportResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('note')
                    ->wrap()
                    ->label(__('app.note')),

                TextColumn::make('replies_count')
                    ->label(__('app.replies'))
                    ->badge()
                    ->action(
                        Action::make('view_replies')
                            ->disabled(fn($record) => $record->replies_count == 0)
                            ->modalHeading(__('app.replies'))
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel(__('app.close'))
                            ->schema([
                                Infolists\Components\RepeatableEntry::make('replies')
                                    ->label(__('app.replies'))
                                    ->schema([
                                        Infolists\Components\TextEntry::make('citizen.full_name')
                                            ->label(__('app.citizen')),
                                        Infolists\Components\TextEntry::make('content')
                                            ->label(__('app.content')),
                                        Infolists\Components\TextEntry::make('created_at')
                                            ->dateTime()
                                            ->label(__('app.created_at')),
                                    ])
                                    ->columns(1)
                            ])
                    ),

                TextColumn::make('user.name')
                    ->label(__('app.added_by')),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label(__('app.add'))
                    ->schema([
                        Textarea::make('note')
                            ->required()
                            ->rows(4),
                    ])

            ]);
    }
}
