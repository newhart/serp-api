<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PREPARING = 'preparing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'En attente',
            self::CONFIRMED => 'Confirmée',
            self::PREPARING => 'En préparation',
            self::SHIPPED => 'Expédiée',
            self::DELIVERED => 'Livrée',
            self::CANCELLED => 'Annulée',
        };
    }

    public function canTransitionTo(OrderStatus $status): bool
    {
        return match($this) {
            self::PENDING => in_array($status, [self::CONFIRMED, self::CANCELLED]),
            self::CONFIRMED => in_array($status, [self::PREPARING, self::CANCELLED]),
            self::PREPARING => in_array($status, [self::SHIPPED, self::CANCELLED]),
            self::SHIPPED => in_array($status, [self::DELIVERED]),
            self::DELIVERED => false,
            self::CANCELLED => false,
        };
    }
}