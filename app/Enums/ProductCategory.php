<?php

namespace App\Enums;

enum ProductCategory: string
{
    case FREINAGE = 'freinage';
    case MOTEUR = 'moteur';
    case SUSPENSION = 'suspension';
    case CARROSSERIE = 'carrosserie';
    case PNEUMATIQUES = 'pneumatiques';
    case ELECTRICITE = 'electricite';
    case TRANSMISSION = 'transmission';
    case ECLAIRAGE = 'eclairage';
    case ACCESSOIRES = 'accessoires';
    case OUTILLAGE = 'outillage';

    public function label(): string
    {
        return match($this) {
            self::FREINAGE => 'Freinage',
            self::MOTEUR => 'Moteur',
            self::SUSPENSION => 'Suspension',
            self::CARROSSERIE => 'Carrosserie',
            self::PNEUMATIQUES => 'Pneumatiques',
            self::ELECTRICITE => 'Électricité',
            self::TRANSMISSION => 'Transmission',
            self::ECLAIRAGE => 'Éclairage',
            self::ACCESSOIRES => 'Accessoires',
            self::OUTILLAGE => 'Outillage',
        };
    }
}