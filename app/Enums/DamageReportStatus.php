<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum DamageReportStatus: string implements HasLabel, HasColor
{
    case SUBMITTED = 'SUBMITTED';
    case IN_PROGRESS = 'IN_PROGRESS';
    case COMPLETED = 'COMPLETED';
    case REJECTED = 'REJECTED';

    public function getLabel(): ?string // Rename label() to getLabel()
    {
        return match ($this) {
            self::SUBMITTED   => __('app.submitted'),
            self::IN_PROGRESS => __('app.in_progress'),
            self::COMPLETED   => __('app.completed'),
            self::REJECTED   => __('app.rejected'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SUBMITTED => 'gray',
            self::IN_PROGRESS => 'warning',
            self::COMPLETED => 'success',
            self::REJECTED => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }

    public static function optionsWithoutRejected(): array
    {
        return collect(self::cases())
            ->filter(fn(self $case) => $case !== self::REJECTED)
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
