<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\PromotionType;

class Promotion extends Model
{
    use HasUuids;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'type',
        'value',
        'min_amount',
        'max_discount',
        'code',
        'usage_limit',
        'used_count',
        'applies_to',
        'target_products',
        'target_categories',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'type' => PromotionType::class,
        'value' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'target_products' => 'array',
        'target_categories' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relations
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    public function scopeBySeller($query, int $sellerId)
    {
        return $query->where('seller_id', $sellerId);
    }

    public function scopeByCode($query, string $code)
    {
        return $query->where('code', $code);
    }

    /**
     * Accessors
     */
    public function getIsValidAttribute(): bool
    {
        return $this->is_active && 
               $this->start_date <= now() && 
               $this->end_date >= now() &&
               ($this->usage_limit === null || $this->used_count < $this->usage_limit);
    }

    public function getDiscountAmountAttribute(): string
    {
        return match($this->type) {
            PromotionType::PERCENTAGE => $this->value . '%',
            PromotionType::FIXED_AMOUNT => $this->value . '€',
            PromotionType::BUY_X_GET_Y => 'Achetez ' . $this->value . ' obtenez 1 gratuit',
        };
    }

    /**
     * Methods
     */
    public function calculateDiscount(float $amount, int $quantity = 1): float
    {
        if (!$this->is_valid) {
            return 0;
        }

        if ($this->min_amount && $amount < $this->min_amount) {
            return 0;
        }

        $discount = match($this->type) {
            PromotionType::PERCENTAGE => $amount * ($this->value / 100),
            PromotionType::FIXED_AMOUNT => $this->value,
            PromotionType::BUY_X_GET_Y => $quantity >= $this->value ? ($amount / $quantity) : 0,
        };

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return round($discount, 2);
    }

    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }

    public function canBeUsed(): bool
    {
        return $this->is_valid;
    }
}