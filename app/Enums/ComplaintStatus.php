<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum ComplaintStatus: string implements HasLabel, HasColor, HasIcon
{
    case PENDING = 'PENDING';
    case IN_PROGRESS = 'IN_PROGRESS';
    case ESCALATED = 'ESCALATED';
    case RESOLVED = 'RESOLVED';
    case REJECTED = 'REJECTED';
    case CLOSED = 'CLOSED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => __('app.complaint_pending'),
            self::IN_PROGRESS => __('app.complaint_in_progress'),
            self::ESCALATED => __('app.complaint_escalated'),
            self::RESOLVED => __('app.complaint_resolved'),
            self::REJECTED => __('app.complaint_rejected'),
            self::CLOSED => __('app.complaint_closed'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::IN_PROGRESS => 'info',
            self::ESCALATED => 'warning',
            self::RESOLVED => 'success',
            self::REJECTED => 'danger',
            self::CLOSED => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PENDING => 'heroicon-o-clock',
            self::IN_PROGRESS => 'heroicon-o-arrow-path',
            self::ESCALATED => 'heroicon-o-arrow-up-circle',
            self::RESOLVED => 'heroicon-o-check-circle',
            self::REJECTED => 'heroicon-o-x-circle',
            self::CLOSED => 'heroicon-o-lock-closed',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}
