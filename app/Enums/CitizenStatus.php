<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum CitizenStatus: string implements HasLabel, HasColor
{
    case DEAD = 'DEAD';
    case ALIVE = 'ALIVE';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DEAD => __('app.dead'),
            self::ALIVE => __('app.alive'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DEAD => 'gray',
            self::ALIVE => 'warning',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
