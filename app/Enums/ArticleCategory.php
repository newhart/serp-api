<?php

namespace App\Enums;

enum ArticleCategory: string
{
    case TUTORIAL = 'tutorial';
    case NEWS = 'news';
    case REVIEW = 'review';
    case MAINTENANCE = 'maintenance';
    case MODIFICATION = 'modification';

    public function label(): string
    {
        return match($this) {
            self::TUTORIAL => 'Tutoriel',
            self::NEWS => 'Actualités',
            self::REVIEW => 'Test',
            self::MAINTENANCE => 'Maintenance',
            self::MODIFICATION => 'Modification',
        };
    }
}