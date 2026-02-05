<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum FieldTaskPriority: string implements HasLabel, HasColor
{
    case HIGH = 'HIGH';
    case MEDIUM = 'MEDIUM';
    case LOW = 'LOW';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::HIGH => __('app.high_priority'),
            self::MEDIUM => __('app.medium_priority'),
            self::LOW => __('app.low_priority'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::HIGH => 'danger',
            self::MEDIUM => 'warning',
            self::LOW => 'success',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
