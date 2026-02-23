<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum DamageReportStatus: string implements HasLabel, HasColor
{

    case SUBMITTED = 'SUBMITTED';
    case UNDER_REVIEW = 'UNDER_REVIEW';
    case NEED_COMPLETION = 'NEED_COMPLETION';
    case PRE_APPROVED = 'PRE_APPROVED';
    case REJECTED = 'REJECTED';
    case FIELD_VERIFICATION_REQUIRED = 'FIELD_VERIFICATION_REQUIRED';
    case FIELD_VERIFICATION_IN_PROGRESS = 'FIELD_VERIFICATION_IN_PROGRESS';
    case FIELD_VERIFIED = 'FIELD_VERIFIED';
    case APPROVED = 'APPROVED';
    case ESCALATED = 'ESCALATED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SUBMITTED   => __('app.submitted'),
            self::UNDER_REVIEW   => __('app.under_review'),
            self::NEED_COMPLETION => __('app.need_completion'),
            self::PRE_APPROVED   => __('app.pre_approved'),
            self::REJECTED   => __('app.rejected'),
            self::FIELD_VERIFICATION_REQUIRED   => __('app.field_verification_required'),
            self::FIELD_VERIFICATION_IN_PROGRESS   => __('app.field_verification_in_progress'),
            self::FIELD_VERIFIED   => __('app.field_verified'),
            self::APPROVED   => __('app.approved'),
            self::ESCALATED   => __('app.escalated'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SUBMITTED => 'gray',
            self::UNDER_REVIEW => 'info',
            self::NEED_COMPLETION => 'warning',
            self::PRE_APPROVED => 'success',
            self::REJECTED => 'danger',
            self::FIELD_VERIFICATION_REQUIRED => 'warning',
            self::FIELD_VERIFICATION_IN_PROGRESS => 'warning',
            self::FIELD_VERIFIED => 'success',
            self::APPROVED => 'success',
            self::ESCALATED => 'danger',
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
