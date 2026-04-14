<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum DamageReportProcessStage: string implements HasLabel, HasColor
{
    case UNDER_DISTRICT_SUPERVISOR_REVIEW = 'UNDER_DISTRICT_SUPERVISOR_REVIEW';
    case UNDER_GIS_REVIEW = 'UNDER_GIS_REVIEW';
    case UNDER_GENERAL_SUPERVISOR_REVIEW = 'UNDER_GENERAL_SUPERVISOR_REVIEW';
    case UNDER_SYSTEM_ADMIN_REVIEW = 'UNDER_SYSTEM_ADMIN_REVIEW';
    case APPROVED = 'APPROVED';

    /**
     * ✅ Labels (for UI)
     */
    public function getLabel(): ?string
    {
        return match ($this) {
            self::UNDER_DISTRICT_SUPERVISOR_REVIEW => __('app.under_district_supervisor_review'),
            self::UNDER_GIS_REVIEW => __('app.under_gis_review'),
            self::UNDER_GENERAL_SUPERVISOR_REVIEW => __('app.under_general_supervisor_review'),
            self::UNDER_SYSTEM_ADMIN_REVIEW => __('app.under_system_admin_review'),
            self::APPROVED => __('app.approved'),
        };
    }

    /**
     * ✅ Filament colors
     */
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::UNDER_DISTRICT_SUPERVISOR_REVIEW => 'info',
            self::UNDER_GIS_REVIEW => 'warning',
            self::UNDER_GENERAL_SUPERVISOR_REVIEW => 'primary',
            self::UNDER_SYSTEM_ADMIN_REVIEW => 'primary',
            self::APPROVED => 'success',
        };
    }

    /**
     * ✅ Ordered steps (for stepper UI)
     */
    public static function steps(): array
    {
        return [
            self::UNDER_DISTRICT_SUPERVISOR_REVIEW,
            self::UNDER_GIS_REVIEW,
            self::UNDER_GENERAL_SUPERVISOR_REVIEW,
            self::APPROVED,
        ];
    }

    /**
     * ✅ Dropdown options (Filament forms)
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $case) => [$case->value => $case->getLabel()])
            ->toArray();
    }

    /**
     * ✅ Get next step (for workflow transitions)
     */
    public function next(): ?self
    {
        $steps = self::steps();
        $index = array_search($this, $steps);

        return $steps[$index + 1] ?? null;
    }

    /**
     * ✅ Get previous step (optional)
     */
    public function previous(): ?self
    {
        $steps = self::steps();
        $index = array_search($this, $steps);

        return $steps[$index - 1] ?? null;
    }

    /**
     * ✅ Check if last step
     */
    public function isFinal(): bool
    {
        return $this === self::APPROVED;
    }

    /**
     * ✅ Map role to its corresponding process stage
     */
    public static function fromRole(string $role): ?self
    {
        return match ($role) {
            AdminRoles::DISTRICT_SUPERVISOR->value => self::UNDER_DISTRICT_SUPERVISOR_REVIEW,
            AdminRoles::GIS_REVIEWER->value => self::UNDER_GIS_REVIEW,
            AdminRoles::GENERAL_SUPERVISOR->value => self::UNDER_GENERAL_SUPERVISOR_REVIEW,
            default => null,
        };
    }

    /**
     * 🔥 OPTIONAL: Map to DamageReportStatus
     */
    public function toStatus(): DamageReportStatus
    {
        return match ($this) {
            self::UNDER_DISTRICT_SUPERVISOR_REVIEW => DamageReportStatus::UNDER_REVIEW,
            self::UNDER_GIS_REVIEW => DamageReportStatus::UNDER_REVIEW,
            self::UNDER_GENERAL_SUPERVISOR_REVIEW => DamageReportStatus::UNDER_REVIEW,
            self::UNDER_SYSTEM_ADMIN_REVIEW => DamageReportStatus::UNDER_REVIEW,
            self::APPROVED => DamageReportStatus::APPROVED,
        };
    }
}
