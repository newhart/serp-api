<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\DeliveryStatus;

class Delivery extends Model
{
    use HasUuids;

    protected $fillable = [
        'order_id',
        'transporter_id',
        'status',
        'tracking_number',
        'pickup_address',
        'pickup_date',
        'estimated_delivery',
        'actual_delivery',
        'delivery_notes',
        'signature_image',
    ];

    protected $casts = [
        'status' => DeliveryStatus::class,
        'pickup_date' => 'datetime',
        'estimated_delivery' => 'datetime',
        'actual_delivery' => 'datetime',
    ];

    /**
     * Relations
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function transporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transporter_id');
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, DeliveryStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByTransporter($query, int $transporterId)
    {
        return $query->where('transporter_id', $transporterId);
    }

    public function scopePending($query)
    {
        return $query->where('status', DeliveryStatus::ASSIGNED);
    }

    public function scopeInProgress($query)
    {
        return $query->whereIn('status', [DeliveryStatus::PICKED_UP, DeliveryStatus::IN_TRANSIT]);
    }

    /**
     * Accessors
     */
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === DeliveryStatus::DELIVERED;
    }

    public function getIsFailedAttribute(): bool
    {
        return $this->status === DeliveryStatus::FAILED;
    }

    public function getDeliveryTimeAttribute(): ?int
    {
        if ($this->pickup_date && $this->actual_delivery) {
            return $this->pickup_date->diffInHours($this->actual_delivery);
        }
        return null;
    }

    /**
     * Methods
     */
    public function generateTrackingNumber(): string
    {
        return 'TRK-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -8));
    }

    public function updateStatus(DeliveryStatus $status): bool
    {
        $this->status = $status;

        if ($status === DeliveryStatus::DELIVERED) {
            $this->actual_delivery = now();
        }

        return $this->save();
    }

    public function assignToTransporter(int $transporterId): bool
    {
        return $this->update([
            'transporter_id' => $transporterId,
            'status' => DeliveryStatus::ASSIGNED,
        ]);
    }
}