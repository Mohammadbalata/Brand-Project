<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum ResolutionType: string implements HasLabel, HasColor, HasIcon
{
    case INFORMATION_PROVIDED = 'INFORMATION_PROVIDED';
    case ACTION_TAKEN = 'ACTION_TAKEN';
    case REFERRED_TO_FIELD = 'REFERRED_TO_FIELD';
    case NO_ACTION_NEEDED = 'NO_ACTION_NEEDED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::INFORMATION_PROVIDED => __('app.resolution_type_information_provided'),
            self::ACTION_TAKEN => __('app.resolution_type_action_taken'),
            self::REFERRED_TO_FIELD => __('app.resolution_type_referred_to_field'),
            self::NO_ACTION_NEEDED => __('app.resolution_type_no_action_needed'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::INFORMATION_PROVIDED => 'info',
            self::ACTION_TAKEN => 'success',
            self::REFERRED_TO_FIELD => 'warning',
            self::NO_ACTION_NEEDED => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::INFORMATION_PROVIDED => 'heroicon-o-information-circle',
            self::ACTION_TAKEN => 'heroicon-o-wrench-screwdriver',
            self::REFERRED_TO_FIELD => 'heroicon-o-map-pin',
            self::NO_ACTION_NEEDED => 'heroicon-o-minus-circle',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
