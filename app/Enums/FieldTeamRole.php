<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum FieldTeamRole: string implements HasLabel, HasColor
{
    case LEADER = 'LEADER';
    case MEMBER = 'MEMBER';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LEADER => __('app.leader_role'),
            self::MEMBER => __('app.member_role'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::LEADER => 'warning',
            self::MEMBER => 'gray',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
