<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum RecommendationTypes: string implements HasLabel, HasColor
{
    case PREAPPROVAL = 'PREAPPROVAL';
    case REJECTION = 'REJECTION';
    case ACTIVATE_FIELD_TASK = 'ACTIVATE_FIELD_TASK';
    case REQUEST_COMPLETION = 'REQUEST_COMPLETION';
    case GIS_CORRECTION = 'GIS_CORRECTION';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PREAPPROVAL => __('app.preapproval'),
            self::REJECTION => __('app.rejection'),
            self::ACTIVATE_FIELD_TASK => __('app.activate_field_task'),
            self::REQUEST_COMPLETION => __('app.request_completion'),
            self::GIS_CORRECTION => __('app.gis_correction'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PREAPPROVAL => 'success',
            self::REJECTION => 'danger',
            self::ACTIVATE_FIELD_TASK => 'warning',
            self::REQUEST_COMPLETION => 'info',
            self::GIS_CORRECTION => 'gray',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
