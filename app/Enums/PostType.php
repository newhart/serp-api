<?php

namespace App\Enums;

enum PostType: string
{
    case QUESTION = 'question';
    case RECOMMENDATION = 'recommendation';
    case SHOWCASE = 'showcase';
    case DEAL = 'deal';
    case TUTORIAL = 'tutorial';

    public function label(): string
    {
        return match($this) {
            self::QUESTION => 'Question',
            self::RECOMMENDATION => 'Recommandation',
            self::SHOWCASE => 'Présentation',
            self::DEAL => 'Bon plan',
            self::TUTORIAL => 'Tutoriel',
        };
    }
}