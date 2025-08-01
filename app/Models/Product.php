<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\ProductCategory;
use App\Enums\ProductCondition;

class Product extends Model
{
    use HasUuids;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'price',
        'original_price',
        'category',
        'brand',
        'condition_type',
        'in_stock',
        'min_stock',
        'rating',
        'reviews_count',
        'vehicle_compatibility',
        'features',
        'specifications',
        'images',
        'sku',
        'weight',
        'dimensions',
        'is_active',
        'is_promo',
        'promo_percent',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'rating' => 'decimal:2',
        'weight' => 'decimal:3',
        'vehicle_compatibility' => 'array',
        'features' => 'array',
        'specifications' => 'array',
        'images' => 'array',
        'dimensions' => 'array',
        'category' => ProductCategory::class,
        'condition_type' => ProductCondition::class,
        'is_active' => 'boolean',
        'is_promo' => 'boolean',
    ];

    /**
     * Relations
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', '>', 0);
    }

    public function scopeByCategory($query, ProductCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByBrand($query, string $brand)
    {
        return $query->where('brand', 'like', '%' . $brand . '%');
    }

    public function scopePriceRange($query, float $min = null, float $max = null)
    {
        if ($min !== null) {
            $query->where('price', '>=', $min);
        }
        if ($max !== null) {
            $query->where('price', '<=', $max);
        }
        return $query;
    }

    public function scopePromo($query)
    {
        return $query->where('is_promo', true);
    }

    /**
     * Accessors
     */
    public function getDiscountedPriceAttribute(): float
    {
        if ($this->is_promo && $this->promo_percent) {
            return $this->price * (1 - $this->promo_percent / 100);
        }
        return $this->price;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->in_stock <= $this->min_stock;
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->images[0] ?? null;
    }

    /**
     * Methods
     */
    public function updateRating(): void
    {
        $avgRating = $this->reviews()->avg('rating');
        $reviewsCount = $this->reviews()->count();
        
        $this->update([
            'rating' => round($avgRating, 2),
            'reviews_count' => $reviewsCount,
        ]);
    }

    public function decreaseStock(int $quantity): bool
    {
        if ($this->in_stock < $quantity) {
            return false;
        }
        
        $this->decrement('in_stock', $quantity);
        return true;
    }

    public function increaseStock(int $quantity): void
    {
        $this->increment('in_stock', $quantity);
    }
}