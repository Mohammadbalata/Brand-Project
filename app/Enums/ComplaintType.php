<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum ComplaintType: string implements HasLabel, HasColor, HasIcon
{
    case COMPLAINT = 'COMPLAINT';
    case OBJECTION = 'OBJECTION';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::COMPLAINT => __('app.complaint_type_complaint'),
            self::OBJECTION => __('app.complaint_type_objection'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::COMPLAINT => 'danger',
            self::OBJECTION => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::COMPLAINT => 'heroicon-o-exclamation-triangle',
            self::OBJECTION => 'heroicon-o-hand-raised',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
