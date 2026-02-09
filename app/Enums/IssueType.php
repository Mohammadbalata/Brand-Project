<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum IssueType: string implements HasLabel, HasColor
{
    case WRONG_LOCATION = 'WRONG_LOCATION';
    case WRONG_DAMAGE_TYPE = 'WRONG_DAMAGE_TYPE';
    case WRONG_DAMAGE_LEVEL = 'WRONG_DAMAGE_LEVEL';
    case WRONG_DAMAGE_DETAILS = 'WRONG_DAMAGE_DETAILS';
    case WRONG_DAMAGE_ATTACHMENTS = 'WRONG_DAMAGE_ATTACHMENTS';
    case WRONG_DAMAGE_NOTES = 'WRONG_DAMAGE_NOTES';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::WRONG_LOCATION => __('app.wrong_location'),
            self::WRONG_DAMAGE_TYPE => __('app.wrong_damage_type'),
            self::WRONG_DAMAGE_LEVEL => __('app.wrong_damage_level'),
            self::WRONG_DAMAGE_DETAILS => __('app.wrong_damage_details'),
            self::WRONG_DAMAGE_ATTACHMENTS => __('app.wrong_damage_attachments'),
            self::WRONG_DAMAGE_NOTES => __('app.wrong_damage_notes'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::WRONG_LOCATION => 'gray',
            self::WRONG_DAMAGE_TYPE => 'warning',
            self::WRONG_DAMAGE_LEVEL => 'warning',
            self::WRONG_DAMAGE_DETAILS => 'warning',
            self::WRONG_DAMAGE_ATTACHMENTS => 'warning',
            self::WRONG_DAMAGE_NOTES => 'warning',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
