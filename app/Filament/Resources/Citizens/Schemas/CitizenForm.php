<?php

namespace App\Filament\Resources\Citizens\Schemas;

use App\Enums\CitizenStatus;
use App\Enums\CitizenVerificationStatus;
use App\Enums\GenderStatus;
use App\Enums\MaritalStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CitizenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('national_id')
                    ->label(__('app.national_id'))
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('full_name')
                    ->label(__('app.full_name'))
                    ->required(),

                FileUpload::make('avatar')
                    ->label(__('app.avatar'))
                    ->image() // Optional: restricts to images and shows a preview
                    ->directory('avatars') // Good practice: organize files in a folder
                    ->nullable()
                    ->deletable(),
                    
                TextInput::make('phone_number')
                    ->label(__('app.phone_number'))
                    ->nullable()
                    ->unique(ignoreRecord: true),

                TextInput::make('email')
                    ->label(__('app.email'))
                    ->nullable()
                    ->unique(ignoreRecord: true),

                TextInput::make('whatsapp_number')
                    ->label(__('app.whatsapp_number'))
                    ->nullable()
                    ->unique(ignoreRecord: true),

                TextInput::make('mother_name')
                    ->label(__('app.mother_name'))
                    ->nullable(),

                TextInput::make('family_members_number')
                    ->label(__('app.family_members_number'))
                    ->nullable()
                    ->numeric(),

                TextInput::make('place_of_birth')
                    ->label(__('app.place_of_birth'))
                    ->nullable(),

                TextInput::make('country')
                    ->label(__('app.country'))
                    ->nullable(),

                DatePicker::make('date_of_birth')
                    ->label(__('app.date_of_birth'))
                    ->nullable(),

                Select::make('gender')
                    ->options(GenderStatus::options())
                    ->label(__('app.gender'))
                    ->nullable(),

                Select::make('marital_status')
                    ->options(MaritalStatus::options())
                    ->label(__('app.marital_status'))
                    ->nullable(),

                Select::make('status')
                    ->options(CitizenStatus::options())
                    ->label(__('app.status'))
                    ->default(CitizenStatus::ALIVE->value),

                Select::make('verification_status')
                    ->options(CitizenVerificationStatus::options())
                    ->label(__('app.verification_status'))
                    ->default('PENDING'),

                // Json::make('current_location')
                //     ->label(__('app.current_location'))
                //     ->nullable(),
            ]);
    }
}
