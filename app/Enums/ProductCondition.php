<?php

namespace App\Enums;

enum ProductCondition: string
{
    case NEUF = 'neuf';
    case OCCASION = 'occasion';
    case RECONDITIONNE = 'reconditionné';
    case ENDOMMAGE = 'endommage';

    public function label(): string
    {
        return match($this) {
            self::NEUF => 'Neuf',
            self::OCCASION => 'Occasion',
            self::RECONDITIONNE => 'Reconditionné',
            self::ENDOMMAGE => 'Endommagé',
        };
    }
}