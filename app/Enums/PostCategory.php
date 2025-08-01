<?php

namespace App\Enums;

enum PostCategory: string
{
    case AUTO = 'auto';
    case MOTO = 'moto';
    case TRUCK = 'truck';
    case GENERAL = 'general';

    public function label(): string
    {
        return match($this) {
            self::AUTO => 'Automobile',
            self::MOTO => 'Moto',
            self::TRUCK => 'Poids lourd',
            self::GENERAL => 'Général',
        };
    }
}