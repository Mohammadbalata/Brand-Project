<?php

namespace App\Filament\Resources\DamageReports\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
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
        return trans('app.notes');
    }
    public function getTableHeading(): string
    {
        return trans('app.notes');
    }

    public static function getModelLabel(): string
    {
        return trans('app.note');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('app.notes');
    }

    // protected static ?string $relatedResource = DamageReportResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('note')
                    ->wrap()
                    ->label(__('app.note')),

                TextColumn::make('user.name')
                    ->label(__('app.added_by')),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema([
                        Textarea::make('note')
                            ->required()
                            ->rows(4),
                    ])

            ]);
    }
}
