<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;

class Article extends Model
{
    use HasUuids;

    protected $fillable = [
        'author_id',
        'title',
        'content',
        'summary',
        'cover_image',
        'images',
        'category',
        'tags',
        'likes_count',
        'views_count',
        'read_time',
        'status',
        'published_at',
    ];

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
        'category' => ArticleCategory::class,
        'status' => ArticleStatus::class,
        'published_at' => 'datetime',
    ];

    /**
     * Relations
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->where('status', ArticleStatus::PUBLISHED);
    }

    public function scopeByCategory($query, ArticleCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByAuthor($query, int $authorId)
    {
        return $query->where('author_id', $authorId);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('published_at', '>=', now()->subDays($days));
    }

    /**
     * Accessors
     */
    public function getExcerptAttribute(): string
    {
        return substr(strip_tags($this->summary ?: $this->content), 0, 200) . '...';
    }

    public function getEstimatedReadTimeAttribute(): int
    {
        return $this->read_time ?: ceil(str_word_count(strip_tags($this->content)) / 200);
    }

    /**
     * Methods
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function publish(): bool
    {
        return $this->update([
            'status' => ArticleStatus::PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function archive(): bool
    {
        return $this->update(['status' => ArticleStatus::ARCHIVED]);
    }
}