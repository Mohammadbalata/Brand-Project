<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum FieldVerificationResult: string implements HasLabel, HasColor
{
    case CORRECT = 'CORRECT';
    case PARTIAL = 'PARTIAL';
    case INCORRECT = 'INCORRECT';
    case DANGEROUS = 'DANGEROUS';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::CORRECT => __('app.correct'),
            self::PARTIAL => __('app.partial'),
            self::INCORRECT => __('app.incorrect'),
            self::DANGEROUS => __('app.dangerous'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::CORRECT => 'success',
            self::PARTIAL => 'warning',
            self::INCORRECT => 'danger',
            self::DANGEROUS => 'danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }

    


}
