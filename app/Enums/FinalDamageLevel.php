<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum FinalDamageLevel: string implements HasLabel, HasColor
{
    case MINIMAL = 'MINIMAL';
    case MODERATE = 'MODERATE';
    case SEVERE = 'SEVERE';
    case DESTROYED = 'DESTROYED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::MINIMAL => __('app.minimal'),
            self::MODERATE => __('app.moderate'),
            self::SEVERE => __('app.severe'),
            self::DESTROYED => __('app.destroyed'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::MINIMAL => 'success',
            self::MODERATE => 'warning',
            self::SEVERE => 'danger',
            self::DESTROYED => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }

    


}
