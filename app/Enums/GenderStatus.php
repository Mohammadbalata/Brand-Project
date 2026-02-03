<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum GenderStatus: string implements HasLabel, HasColor
{
    case MALE = 'MALE';
    case FEMALE = 'FEMALE';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::MALE => __('app.male'),
            self::FEMALE => __('app.female'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::MALE => 'gray',
            self::FEMALE => 'warning',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
