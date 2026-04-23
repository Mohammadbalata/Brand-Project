<?php

namespace App\Filament\Resources\Citizens\Pages;

use App\Filament\Resources\Citizens\CitizenResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewCitizen extends ViewRecord
{
    protected static string $resource = CitizenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(
                checkPermission('Update:Citizen')
            ),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make(__('app.personal_info'))
                ->icon('heroicon-o-user')
                ->columns(3)
                ->schema([
                    ImageEntry::make('avatar')
                        ->label(__('app.avatar'))
                        ->circular()
                        ->imageSize(80)
                        ->defaultImageUrl(fn () => null),
                    TextEntry::make('national_id')
                        ->label(__('app.national_id'))
                        ->copyable()
                        ->weight('bold'),
                    TextEntry::make('full_name')
                        ->label(__('app.full_name'))
                        ->weight('bold'),
                    TextEntry::make('gender')
                        ->label(__('app.gender'))
                        ->badge(),
                    TextEntry::make('marital_status')
                        ->label(__('app.marital_status'))
                        ->badge(),
                    TextEntry::make('date_of_birth')
                        ->label(__('app.date_of_birth'))
                        ->date()
                        ->placeholder('-'),
                    TextEntry::make('mother_name')
                        ->label(__('app.mother_name'))
                        ->placeholder('-'),
                    TextEntry::make('place_of_birth')
                        ->label(__('app.place_of_birth'))
                        ->placeholder('-'),
                    TextEntry::make('country')
                        ->label(__('app.country'))
                        ->placeholder('-'),
                    TextEntry::make('family_members_number')
                        ->label(__('app.family_members_number'))
                        ->placeholder('-'),
                    TextEntry::make('status')
                        ->label(__('app.status'))
                        ->badge(),
                    TextEntry::make('verification_status')
                        ->label(__('app.verification_status'))
                        ->badge(),
                ]),

            Section::make(__('app.contact_info'))
                ->icon('heroicon-o-phone')
                ->columns(3)
                ->schema([
                    TextEntry::make('phone_number')
                        ->label(__('app.phone_number'))
                        ->copyable()
                        ->placeholder('-'),
                    TextEntry::make('email')
                        ->label(__('app.email'))
                        ->copyable()
                        ->placeholder('-'),
                    TextEntry::make('whatsapp_number')
                        ->label(__('app.whatsapp_number'))
                        ->copyable()
                        ->placeholder('-'),
                    TextEntry::make('alternate_phone_number')
                        ->label(__('app.alternate_phone_number'))
                        ->placeholder('-'),
                    TextEntry::make('is_active')
                        ->label(__('app.is_active'))
                        ->badge()
                        ->formatStateUsing(fn (bool $state) => $state ? __('app.active') : __('app.inactive'))
                        ->color(fn (bool $state) => $state ? 'success' : 'danger'),
                    TextEntry::make('created_at')
                        ->label(__('app.created_at'))
                        ->since(),
                ]),

            Section::make(__('app.location_info'))
                ->icon('heroicon-o-map-pin')
                ->columns(3)
                ->schema([
                    TextEntry::make('governorate.name')
                        ->label(__('app.governorate'))
                        ->placeholder('-'),
                    TextEntry::make('municipality.name')
                        ->label(__('app.municipality'))
                        ->placeholder('-'),
                    TextEntry::make('neighborhood.name')
                        ->label(__('app.neighborhood'))
                        ->placeholder('-'),
                    TextEntry::make('landmark.name')
                        ->label(__('app.landmark'))
                        ->placeholder('-'),
                    TextEntry::make('accommodation_place')
                        ->label(__('app.accommodation_place'))
                        ->placeholder('-'),
                    TextEntry::make('address')
                        ->label(__('app.address'))
                        ->placeholder('-'),
                ]),
        ]);
    }
}
