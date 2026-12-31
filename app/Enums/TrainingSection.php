<?php

namespace App\Enums;

enum TrainingSection: string
{
    case RecentMff = 'recent_mff';
    case RecentPartner = 'recent_partner';
    case LongProgramme = 'long_programme';
    case IsoiInternship = 'isoi_internship';
    case EarlyWorkshop = 'early_workshop';
    case OnlineSession = 'online_session';

    public function label(): string
    {
        return match ($this) {
            self::RecentMff => 'Recent Sessions — Led by MFF Team',
            self::RecentPartner => 'Recent Sessions — Guest Experts & Partners',
            self::LongProgramme => 'Long Training Programmes (9–12 Months)',
            self::IsoiInternship => "Teachers' Experiences — ISOI Internships",
            self::EarlyWorkshop => 'Early Training & Local Workshops',
            self::OnlineSession => 'Online Trainings & Sessions',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::RecentMff => 'MFF Team Session',
            self::RecentPartner => 'Guest & Partner',
            self::LongProgramme => 'Long Programme',
            self::IsoiInternship => 'ISOI Internship',
            self::EarlyWorkshop => 'Early Workshop',
            self::OnlineSession => 'Online Session',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::RecentMff => 'warning',
            self::RecentPartner => 'success',
            self::LongProgramme => 'info',
            self::IsoiInternship => 'primary',
            self::EarlyWorkshop => 'gray',
            self::OnlineSession => 'danger',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
