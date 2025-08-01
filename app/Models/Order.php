<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\OrderStatus;
use App\Enums\PaymentType;
use App\Enums\PaymentStatus;

class Order extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'subtotal',
        'shipping_cost',
        'tax_amount',
        'total_amount',
        'currency',
        'tracking_number',
        'estimated_delivery',
        'delivered_at',
        'shipping_first_name',
        'shipping_last_name',
        'shipping_company',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_country',
        'shipping_phone',
        'payment_type',
        'payment_status',
        'payment_reference',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'estimated_delivery' => 'date',
        'delivered_at' => 'datetime',
        'status' => OrderStatus::class,
        'payment_type' => PaymentType::class,
        'payment_status' => PaymentStatus::class,
    ];

    /**
     * Relations
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, OrderStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', OrderStatus::DELIVERED);
    }

    /**
     * Accessors
     */
    public function getFullShippingAddressAttribute(): string
    {
        return collect([
            $this->shipping_first_name . ' ' . $this->shipping_last_name,
            $this->shipping_company,
            $this->shipping_address,
            $this->shipping_postal_code . ' ' . $this->shipping_city,
            $this->shipping_country
        ])->filter()->implode(', ');
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->status === OrderStatus::DELIVERED;
    }

    public function getIsCancellableAttribute(): bool
    {
        return in_array($this->status, [OrderStatus::PENDING, OrderStatus::CONFIRMED]);
    }

    /**
     * Methods
     */
    public function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        return $this->status->canTransitionTo($newStatus);
    }

    public function updateStatus(OrderStatus $newStatus): bool
    {
        if (!$this->canTransitionTo($newStatus)) {
            return false;
        }

        $this->status = $newStatus;
        
        if ($newStatus === OrderStatus::DELIVERED) {
            $this->delivered_at = now();
        }
        
        return $this->save();
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items->sum('total_price');
        $this->tax_amount = $this->subtotal * 0.20; // TVA 20%
        $this->total_amount = $this->subtotal + $this->shipping_cost + $this->tax_amount;
        $this->save();
    }
}