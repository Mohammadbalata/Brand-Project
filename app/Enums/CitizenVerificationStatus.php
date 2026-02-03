<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum CitizenVerificationStatus: string implements HasLabel, HasColor
{
    case PENDING = 'PENDING';
    case NATIONAL_ID_VERIFIED = 'NATIONAL_ID_VERIFIED';
    case QUESTIONS_VERIFIED = 'QUESTIONS_VERIFIED';
    case VERIFIED = 'VERIFIED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => __('app.pending'),
            self::NATIONAL_ID_VERIFIED => __('app.national_id_verified'),
            self::QUESTIONS_VERIFIED => __('app.questions_verified'),
            self::VERIFIED => __('app.verified'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::NATIONAL_ID_VERIFIED => 'warning',
            self::QUESTIONS_VERIFIED => 'info',
            self::VERIFIED => 'success',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
