<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum EscalationTrigger: string implements HasLabel, HasColor
{
    case LEGAL_IMPACT = 'LEGAL_IMPACT';
    case FINANCIAL_IMPACT = 'FINANCIAL_IMPACT';
    case REPORT_CONFLICT = 'REPORT_CONFLICT';
    case DANGEROUS_CONDITION = 'DANGEROUS_CONDITION';
    case OFFICIAL_OBJECTION = 'OFFICIAL_OBJECTION';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LEGAL_IMPACT => __('app.legal_impact'),
            self::FINANCIAL_IMPACT => __('app.financial_impact'),
            self::REPORT_CONFLICT => __('app.report_conflict'),
            self::DANGEROUS_CONDITION => __('app.dangerous_condition'),
            self::OFFICIAL_OBJECTION => __('app.official_objection'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::LEGAL_IMPACT => 'danger',
            self::FINANCIAL_IMPACT => 'danger',
            self::REPORT_CONFLICT => 'warning',
            self::DANGEROUS_CONDITION => 'danger',
            self::OFFICIAL_OBJECTION => 'warning',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
