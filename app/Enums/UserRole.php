<?php

namespace App\Enums;

enum UserRole: string
{
    case CLIENT = 'CLIENT';
    case VENDEUR = 'VENDEUR';
    case TRANSPORTEUR = 'TRANSPORTEUR';
    case MECANICIEN = 'MECANICIEN';
    case GARAGE = 'GARAGE';
    case GROSSISTE = 'GROSSISTE';
    case PARTICULIER = 'PARTICULIER';

    public function label(): string
    {
        return match($this) {
            self::CLIENT => 'Client',
            self::VENDEUR => 'Vendeur',
            self::TRANSPORTEUR => 'Transporteur',
            self::MECANICIEN => 'Mécanicien',
            self::GARAGE => 'Garage',
            self::GROSSISTE => 'Grossiste',
            self::PARTICULIER => 'Particulier',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::CLIENT => ['order.create', 'order.view', 'product.view', 'review.create'],
            self::VENDEUR => ['product.create', 'product.update', 'product.delete', 'order.view', 'order.update'],
            self::TRANSPORTEUR => ['delivery.view', 'delivery.update', 'delivery.create'],
            self::MECANICIEN => ['service.create', 'service.update', 'advice.create'],
            self::GARAGE => ['service.create', 'service.update', 'staff.manage', 'inventory.manage'],
            self::GROSSISTE => ['product.wholesale', 'order.bulk', 'price.special'],
            self::PARTICULIER => ['product.sell', 'product.buy', 'social.interact'],
        };
    }
}