<?php

namespace App\Filament\Resources\ContactUs;

use App\Filament\Resources\ContactUs\Pages\ManageContactUs;
use App\Models\ContactUsMessage;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUsMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $recordTitleAttribute = 'ContactUsMessage';

    public static function getModelLabel(): string
    {
        return __('app.contact_us_messages');
    }
    public static function getPluralModelLabel(): string
    {
        return __('app.contact_us_messages');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.contact_us_messages');
    }


    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('message')
                    ->label(__('app.message'))
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')->label(__('app.id')),
                TextEntry::make('name')->label(__('app.name')),
                TextEntry::make('email')->label(__('app.email')),
                TextEntry::make('phone')->label(__('app.phone_number')),
                TextEntry::make('message')->label(__('app.message')),
                TextEntry::make('created_at')->label(__('app.created_at')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('ContactUsMessage')
            ->columns([
                TextColumn::make('id')->label(__('app.id')),
                TextColumn::make('name')->label(__('app.name')),
                TextColumn::make('email')->label(__('app.email')),
                TextColumn::make('phone')->label(__('app.phone_number')),
                TextColumn::make('created_at')->label(__('app.created_at')),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                // EditAction::make(),
                // DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactUs::route('/'),
        ];
    }
}
