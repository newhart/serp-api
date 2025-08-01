<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ShippingAddress extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'company',
        'address',
        'city',
        'postal_code',
        'country',
        'phone',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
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
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->full_name,
            $this->company,
            $this->address,
            $this->postal_code . ' ' . $this->city,
            $this->country
        ])->filter()->implode(', ');
    }

    /**
     * Scopes
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Methods
     */
    public function setAsDefault(): void
    {
        // Retirer le statut default des autres adresses
        $this->user->shippingAddresses()->update(['is_default' => false]);
        
        // Définir cette adresse comme default
        $this->update(['is_default' => true]);
    }
}