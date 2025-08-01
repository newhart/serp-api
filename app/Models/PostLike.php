<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PostLike extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'post_id',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Relations
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Events
     */
    protected static function booted()
    {
        static::created(function ($like) {
            $like->post->incrementLikes();
        });

        static::deleted(function ($like) {
            $like->post->decrementLikes();
        });
    }
}