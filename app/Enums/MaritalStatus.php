<?php

namespace App\Enums;

enum MaritalStatus: string
{
    case SINGLE = 'SINGLE';
    case MARRIED = 'MARRIED';
    case DIVORCED = 'DIVORCED';
    case WIDOWED = 'WIDOWED';


    public function getLabel(): ?string
    {
        return match ($this) {
            self::SINGLE => __('app.single'),
            self::MARRIED => __('app.married'),
            self::DIVORCED => __('app.divorced'),
            self::WIDOWED => __('app.widowed'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SINGLE => 'gray',
            self::MARRIED => 'success',
            self::DIVORCED => 'info',
            self::WIDOWED => 'warning',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}