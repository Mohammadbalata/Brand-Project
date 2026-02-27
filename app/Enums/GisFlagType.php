<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum GisFlagType: string implements HasLabel, HasColor
{
    case LOCATION_INACCURATE = 'LOCATION_INACCURATE';
    case OUT_OF_BOUNDARY = 'OUT_OF_BOUNDARY';
    case SPATIAL_DUPLICATE = 'SPATIAL_DUPLICATE';
    case NEEDS_FIELD_CONFIRMATION = 'NEEDS_FIELD_CONFIRMATION';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LOCATION_INACCURATE => __('app.location_inaccurate'),
            self::OUT_OF_BOUNDARY => __('app.out_of_boundary'),
            self::SPATIAL_DUPLICATE => __('app.spatial_duplicate'),
            self::NEEDS_FIELD_CONFIRMATION => __('app.needs_field_confirmation'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::LOCATION_INACCURATE => 'danger',
            self::OUT_OF_BOUNDARY => 'warning',
            self::SPATIAL_DUPLICATE => 'danger',
            self::NEEDS_FIELD_CONFIRMATION => 'info',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
