<?php

namespace App\Enums;

enum PaymentType: string
{
    case CARD = 'card';
    case PAYPAL = 'paypal';
    case BANK_TRANSFER = 'bank_transfer';

    public function label(): string
    {
        return match($this) {
            self::CARD => 'Carte bancaire',
            self::PAYPAL => 'PayPal',
            self::BANK_TRANSFER => 'Virement bancaire',
        };
    }
}