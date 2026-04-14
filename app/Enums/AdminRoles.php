<?php

namespace App\Enums;

enum AdminRoles: string
{
    case DISTRICT_SUPERVISOR = 'district_supervisor';
    case GENERAL_SUPERVISOR = 'general_supervisor';
    case SUPER_ADMIN = 'super_admin';
    case GIS_REVIEWER = 'gis_reviewer';
    case FIELD_TEAM_MEMBER = 'field_team_member';

    public function label(): string
    {
        return match ($this) {
            self::DISTRICT_SUPERVISOR => 'مشرف حي',
            self::GENERAL_SUPERVISOR => 'مشرف عام',
            self::SUPER_ADMIN => 'مشرف نظام',
            self::GIS_REVIEWER => 'مقيّم نظم المعلومات الجغرافية',
            self::FIELD_TEAM_MEMBER => 'عضو فريق ميداني',
        };
    }
}