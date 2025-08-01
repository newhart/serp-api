<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\PostType;
use App\Enums\PostCategory;
use App\Enums\ProductCondition;

class Post extends Model
{
    use HasUuids;

    protected $fillable = [
        'author_id',
        'content',
        'type',
        'category',
        'images',
        'tags',
        'likes_count',
        'comments_count',
        'shares_count',
        'location',
        'product_name',
        'product_brand',
        'product_model',
        'product_year',
        'product_price',
        'product_condition',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
        'product_price' => 'decimal:2',
        'type' => PostType::class,
        'category' => PostCategory::class,
        'product_condition' => ProductCondition::class,
        'is_active' => 'boolean',
    ];

    /**
     * Relations
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, PostType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCategory($query, PostCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByAuthor($query, int $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopePopular($query, int $minLikes = 5)
    {
        return $query->where('likes_count', '>=', $minLikes);
    }

    /**
     * Accessors
     */
    public function getMainImageAttribute(): ?string
    {
        return $this->images[0] ?? null;
    }

    public function getExcerptAttribute(): string
    {
        return substr(strip_tags($this->content), 0, 150) . '...';
    }

    /**
     * Methods
     */
    public function incrementLikes(): void
    {
        $this->increment('likes_count');
    }

    public function decrementLikes(): void
    {
        $this->decrement('likes_count');
    }

    public function incrementComments(): void
    {
        $this->increment('comments_count');
    }

    public function decrementComments(): void
    {
        $this->decrement('comments_count');
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}