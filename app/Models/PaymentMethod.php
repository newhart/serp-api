<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\PaymentType;

class PaymentMethod extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'type',
        'card_holder',
        'card_last4',
        'card_brand',
        'expiry_month',
        'expiry_year',
        'paypal_email',
        'bank_name',
        'iban',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'type' => PaymentType::class,
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'iban',
    ];

    /**
     * Relations
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessors
     */
    public function getDisplayNameAttribute(): string
    {
        return match($this->type) {
            PaymentType::CARD => $this->card_brand . ' ****' . $this->card_last4,
            PaymentType::PAYPAL => 'PayPal - ' . $this->paypal_email,
            PaymentType::BANK_TRANSFER => $this->bank_name,
        };
    }

    public function getIsExpiredAttribute(): bool
    {
        if ($this->type !== PaymentType::CARD) {
            return false;
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');
        
        return ($this->expiry_year < $currentYear) || 
               ($this->expiry_year == $currentYear && $this->expiry_month < $currentMonth);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeByType($query, PaymentType $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Methods
     */
    public function setAsDefault(): void
    {
        // Retirer le statut default des autres méthodes
        $this->user->paymentMethods()->update(['is_default' => false]);
        
        // Définir cette méthode comme default
        $this->update(['is_default' => true]);
    }
}